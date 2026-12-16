<?php
require_once __DIR__ . '/content.php';

require_role(['admin']);
header('Cache-Control: no-store');

$admin = current_user();
$flash = $_SESSION['msg_flash'] ?? '';
unset($_SESSION['msg_flash']);

/* ---------- Save reply ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_verify();

    $mid   = (int) ($_POST['message_id'] ?? 0);
    $reply = trim((string) ($_POST['reply'] ?? ''));

    if ($mid < 1 || mb_strlen($reply) < 2 || mb_strlen($reply) > 5000) {
        $_SESSION['msg_flash'] = 'invalid';
    } else {
        try {
            $pdo = db();

            $stmt = $pdo->prepare(
                    "INSERT INTO contact_replies (message_id, admin_id, reply)
                 VALUES (?, ?, ?)"
            );
            $stmt->execute([$mid, (int) $admin['id'], $reply]);

            $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?")
                    ->execute([$mid]);

            $_SESSION['msg_flash'] = 'success';
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $_SESSION['msg_flash'] = 'error';
        }
    }

    header('Location: admin_messages.php?id=' . $mid, true, 303);
    exit;
}

/* ---------- Helpers ---------- */
function am_url($id, $filter)
{
    $q = [];
    if ($id) {
        $q['id'] = (int) $id;
    }
    if ($filter !== 'all') {
        $q['filter'] = $filter;
    }
    return 'admin_messages.php' . ($q ? '?' . http_build_query($q) : '');
}

function am_initial($name)
{
    $name = trim((string) $name);
    return $name === '' ? '?' : mb_strtoupper(mb_substr($name, 0, 1));
}

/* ---------- Load data ---------- */
$filter = $_GET['filter'] ?? 'all';
if (!in_array($filter, ['all', 'unread', 'replied'], true)) {
    $filter = 'all';
}

$selected = null;
$replies  = [];
$id = (int) ($_GET['id'] ?? 0);

try {
    if ($id > 0) {
        $stmt = db()->prepare("SELECT * FROM contact_messages WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $selected = $stmt->fetch() ?: null;

        if ($selected) {
            if ($selected['status'] === 'unread') {
                db()->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?")
                        ->execute([$id]);
                $selected['status'] = 'read';
            }

            $stmt = db()->prepare(
                    "SELECT r.reply, r.created_at, u.name AS admin_name
                 FROM contact_replies r
                 LEFT JOIN users u ON u.id = r.admin_id
                 WHERE r.message_id = ?
                 ORDER BY r.created_at ASC, r.id ASC"
            );
            $stmt->execute([$id]);
            $replies = $stmt->fetchAll();
        }
    }

    $messages = db()->query(
            "SELECT m.id, m.name, m.email, m.message, m.status, m.created_at,
                COUNT(r.id) AS reply_count
         FROM contact_messages m
         LEFT JOIN contact_replies r ON r.message_id = m.id
         GROUP BY m.id
         ORDER BY m.created_at DESC, m.id DESC"
    )->fetchAll();

} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    exit('Unable to load messages.');
}

$total_all = count($messages);
$total_unread = count(array_filter($messages, function ($m) {
    return $m['status'] === 'unread';
}));
$total_replied = count(array_filter($messages, function ($m) {
    return (int) $m['reply_count'] > 0;
}));

$visible = array_filter($messages, function ($m) use ($filter) {
    if ($filter === 'unread') {
        return $m['status'] === 'unread';
    }
    if ($filter === 'replied') {
        return (int) $m['reply_count'] > 0;
    }
    return true;
});

$flashes = [
        'success' => 'Reply sent successfully.',
        'invalid' => 'Reply must be between 2 and 5000 characters.',
        'error'   => 'Could not save the reply. Please try again.',
];

$detail_view = $id > 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Messages - The Event House</title>
    <link rel="stylesheet" href="style.css?v=26">
    <style>
        /* Everything is scoped under .am-page and uses plain divs so the
           site's global style.css cannot rearrange it. */

        .am-page { display: block !important; max-width: 1000px !important; width: 100% !important; margin: 0 auto !important; padding: 34px 24px 80px !important; color: #493427; text-align: left; font-size: 17px; }
        .am-page *, .am-page *::before, .am-page *::after { box-sizing: border-box; }
        .am-page div, .am-page form, .am-page a, .am-page span { float: none; }
        .am-page h1, .am-page h2, .am-page p { text-align: left; margin: 0; padding: 0; }

        .am-page .am-back { display: inline-block !important; margin-bottom: 22px; color: #294333; text-decoration: none; font-size: 16px; font-weight: 600; }
        .am-page .am-back:hover { text-decoration: underline; }

        .am-page .am-head { display: block !important; margin-bottom: 26px; }
        .am-page .am-head h1 { font-size: 40px; line-height: 1.2; color: #254333; }
        .am-page .am-head p { color: #897567; font-size: 16px; margin-top: 8px; }

        .am-page .am-stats { display: grid !important; grid-template-columns: repeat(3, 1fr) !important; gap: 16px; margin-bottom: 24px; }
        .am-page .am-stat { display: block !important; background: #fffdf8; border: 1px solid #ded6c8; border-radius: 16px; padding: 18px 22px; }
        .am-page .am-stat span { display: block !important; font-size: 14px; color: #897567; }
        .am-page .am-stat strong { display: block !important; font-size: 34px; color: #254333; margin-top: 4px; }
        .am-page .am-stat.am-stat-new strong { color: #987332; }

        .am-page .am-flash { display: block !important; padding: 15px 20px; border-radius: 12px; margin-bottom: 22px; font-size: 16px; }
        .am-page .am-flash-ok { background: #e1eee3; color: #28563b; }
        .am-page .am-flash-bad { background: #f8e7e5; color: #a83232; }

        .am-page .am-tabs { display: flex !important; gap: 10px; flex-wrap: wrap; margin-bottom: 22px; }
        .am-page .am-tab { display: inline-block !important; padding: 11px 26px; border-radius: 30px; font-size: 16px; text-decoration: none; color: #6b5a4d; background: #f1ebdd; }
        .am-page .am-tab:hover { background: #e7dfcb; }
        .am-page .am-tab.active { background: #254333; color: #fff; }

        /* ===== Messages list ===== */
        .am-page .am-items { display: flex !important; flex-direction: column !important; gap: 16px; }
        .am-page .am-item { display: flex !important; flex-direction: row !important; align-items: center; gap: 20px; padding: 22px 26px; background: #fffdf8; border: 1px solid #ded6c8; border-radius: 18px; text-decoration: none; color: inherit; transition: box-shadow .15s ease, transform .15s ease; }
        .am-page .am-item:hover { box-shadow: 0 8px 24px rgba(73, 52, 39, .12); transform: translateY(-2px); }
        .am-page .am-item.am-unread { border: 2px solid #c5a35e; background: #fffaf0; }
        .am-page .am-item.am-unread .am-name { font-weight: 700; }

        .am-page .am-avatar { display: flex !important; flex: 0 0 58px; width: 58px; height: 58px; border-radius: 50%; background: #254333; color: #f3e5c6; align-items: center; justify-content: center; font-weight: 700; font-size: 23px; }
        .am-page .am-item-body { display: block !important; min-width: 0; flex: 1 1 auto; }
        .am-page .am-item-top { display: flex !important; justify-content: space-between; align-items: baseline; gap: 12px; }
        .am-page .am-name { display: block !important; font-size: 20px; color: #254333; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .am-page .am-date { font-size: 14px; color: #897567; white-space: nowrap; }
        .am-page .am-email { display: block !important; font-size: 14px; color: #a09283; margin-top: 2px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .am-page .am-preview { display: block !important; font-size: 16px; color: #6b5a4d; margin-top: 8px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .am-page .am-badges { display: flex !important; gap: 8px; margin-top: 10px; }
        .am-page .am-badge { display: inline-block !important; padding: 4px 13px; border-radius: 12px; font-size: 13px; }
        .am-page .am-badge-new { background: #c5a35e; color: #254333; font-weight: 700; }
        .am-page .am-badge-replied { background: #e1eee3; color: #28563b; }
        .am-page .am-badge-wait { background: #f3e5c6; color: #987332; }
        .am-page .am-open { flex: 0 0 auto; font-size: 16px; font-weight: 700; color: #294333; white-space: nowrap; }
        .am-page .am-empty { display: block !important; padding: 60px 20px; text-align: center !important; color: #897567; background: #fffdf8; border: 1px dashed #ded6c8; border-radius: 18px; }

        /* ===== Conversation ===== */
        .am-page .am-detail { display: block !important; width: 100% !important; background: #fffdf8; border: 1px solid #ded6c8; border-radius: 20px; overflow: hidden; box-shadow: none; }
        .am-page .am-detail-head { display: flex !important; flex-direction: row !important; align-items: center; gap: 18px; width: 100% !important; padding: 28px 34px; background: #faf6ec; border: 0; border-bottom: 1px solid #eee8df; border-radius: 0; box-shadow: none; }
        .am-page .am-detail-head .am-avatar { flex: 0 0 66px; width: 66px; height: 66px; font-size: 27px; }
        .am-page .am-detail-head h2 { font-size: 27px; line-height: 1.25; color: #254333; }
        .am-page .am-detail-head p { font-size: 16px; color: #897567; margin-top: 4px; word-break: break-all; }

        .am-page .am-thread { display: flex !important; flex-direction: column !important; gap: 20px; width: 100% !important; padding: 34px; background: transparent; border: 0; border-radius: 0; box-shadow: none; }
        .am-page .am-bubble { display: block !important; max-width: 80%; padding: 20px 26px; border-radius: 20px; line-height: 1.8; overflow-wrap: anywhere; font-size: 18px; box-shadow: none; }
        .am-page .am-bubble small { display: block !important; margin-top: 12px; font-size: 14px; opacity: .65; }
        .am-page .am-bubble-client { align-self: flex-start; background: #f3ede0; border-bottom-left-radius: 6px; }
        .am-page .am-bubble-admin { align-self: flex-end; background: #e1eee3; color: #1f3d2c; border-bottom-right-radius: 6px; }
        .am-page .am-who { display: block !important; font-size: 14px; font-weight: 700; margin-bottom: 6px; opacity: .75; }

        .am-page .am-reply-box { display: block !important; width: 100% !important; padding: 28px 34px 34px; background: transparent; border: 0; border-top: 1px solid #eee8df; border-radius: 0; box-shadow: none; }
        .am-page .am-reply-box label { display: block !important; font-size: 18px; font-weight: 700; color: #254333; margin-bottom: 12px; }
        .am-page .am-reply-box textarea { display: block !important; width: 100% !important; min-height: 190px; padding: 18px 20px; border: 1px solid #d9cfbd; border-radius: 14px; font: inherit; font-size: 18px; line-height: 1.7; background: #fff; resize: vertical; }
        .am-page .am-reply-box textarea:focus { outline: 3px solid #c5a35e; outline-offset: 1px; }
        .am-page .am-reply-actions { display: flex !important; justify-content: flex-end; margin-top: 18px; }
        .am-page .am-send { display: inline-block !important; width: auto !important; padding: 15px 44px !important; border: none !important; border-radius: 12px !important; background: #c5a35e !important; color: #254333 !important; font: inherit; font-size: 18px !important; font-weight: 700 !important; cursor: pointer !important; opacity: 1 !important; }
        .am-page .am-send:hover { background: #b79550 !important; }

        @media (max-width: 700px) {
            .am-page { padding: 22px 14px 60px !important; font-size: 16px; }
            .am-page .am-head h1 { font-size: 30px; }
            .am-page .am-open { display: none !important; }
            .am-page .am-bubble { max-width: 94%; font-size: 17px; }
            .am-page .am-detail-head, .am-page .am-thread, .am-page .am-reply-box { padding-left: 18px; padding-right: 18px; }
            .am-page .am-stat strong { font-size: 26px; }
        }
    </style>
</head>
<body>
<div class="am-page">

    <?php if ($detail_view): ?>

        <!-- ============ Conversation page ============ -->

        <a class="am-back" href="<?= e(am_url(0, $filter)) ?>">&larr; All messages</a>

        <?php if (isset($flashes[$flash])): ?>
            <p role="status" class="am-flash <?= $flash === 'success' ? 'am-flash-ok' : 'am-flash-bad' ?>">
                <?= e($flashes[$flash]) ?>
            </p>
        <?php endif; ?>

        <?php if ($selected): ?>

            <div class="am-detail">

                <div class="am-detail-head">
                    <span class="am-avatar" aria-hidden="true"><?= e(am_initial($selected['name'])) ?></span>
                    <div>
                        <h2><?= e($selected['name']) ?></h2>
                        <p><?= e($selected['email']) ?></p>
                    </div>
                </div>

                <div class="am-thread">

                    <div class="am-bubble am-bubble-client" dir="auto">
                        <span class="am-who"><?= e($selected['name']) ?></span>
                        <?= nl2br(e($selected['message'])) ?>
                        <small><?= e(substr($selected['created_at'], 0, 16)) ?></small>
                    </div>

                    <?php foreach ($replies as $r): ?>
                        <div class="am-bubble am-bubble-admin" dir="auto">
                            <span class="am-who"><?= e($r['admin_name'] ?: 'Admin') ?></span>
                            <?= nl2br(e($r['reply'])) ?>
                            <small><?= e(substr($r['created_at'], 0, 16)) ?></small>
                        </div>
                    <?php endforeach; ?>

                </div>

                <form class="am-reply-box" method="post" action="admin_messages.php">
                    <?= csrf_field() ?>
                    <input type="hidden" name="message_id" value="<?= (int) $selected['id'] ?>">

                    <label for="am-reply">Your reply</label>
                    <textarea id="am-reply" name="reply" dir="auto" minlength="2" maxlength="5000"
                              placeholder="Write your reply to <?= e($selected['name']) ?>..." required></textarea>

                    <div class="am-reply-actions">
                        <button type="submit" class="am-send">Send Reply</button>
                    </div>
                </form>

            </div>

        <?php else: ?>

            <p class="am-empty">Message not found.</p>

        <?php endif; ?>

    <?php else: ?>

        <!-- ============ Messages list page ============ -->

        <a class="am-back" href="admindashboard.php">&larr; Back to dashboard</a>

        <div class="am-head">
            <h1>Client Messages</h1>
            <p>Messages sent from the Contact page. Open one to read it and reply.</p>
        </div>

        <div class="am-stats">
            <div class="am-stat"><span>Total</span><strong><?= $total_all ?></strong></div>
            <div class="am-stat am-stat-new"><span>Unread</span><strong><?= $total_unread ?></strong></div>
            <div class="am-stat"><span>Replied</span><strong><?= $total_replied ?></strong></div>
        </div>

        <div class="am-tabs">
            <a class="am-tab <?= $filter === 'all' ? 'active' : '' ?>" href="<?= e(am_url(0, 'all')) ?>">All</a>
            <a class="am-tab <?= $filter === 'unread' ? 'active' : '' ?>" href="<?= e(am_url(0, 'unread')) ?>">Unread</a>
            <a class="am-tab <?= $filter === 'replied' ? 'active' : '' ?>" href="<?= e(am_url(0, 'replied')) ?>">Replied</a>
        </div>

        <div class="am-items">

            <?php if (!$visible): ?>
                <p class="am-empty">No messages here.</p>
            <?php endif; ?>

            <?php foreach ($visible as $m): ?>
                <?php $is_unread = $m['status'] === 'unread'; ?>

                <a class="am-item <?= $is_unread ? 'am-unread' : '' ?>"
                   href="<?= e(am_url($m['id'], $filter)) ?>">

                    <span class="am-avatar" aria-hidden="true"><?= e(am_initial($m['name'])) ?></span>

                    <span class="am-item-body">
                    <span class="am-item-top">
                        <span class="am-name"><?= e($m['name']) ?></span>
                        <span class="am-date"><?= e(substr($m['created_at'], 0, 10)) ?></span>
                    </span>

                    <span class="am-email"><?= e($m['email']) ?></span>

                    <span class="am-preview" dir="auto"><?= e(mb_strimwidth($m['message'], 0, 90, '...')) ?></span>

                    <span class="am-badges">
                        <?php if ($is_unread): ?>
                            <span class="am-badge am-badge-new">New</span>
                        <?php endif; ?>
                        <?php if ((int) $m['reply_count'] > 0): ?>
                            <span class="am-badge am-badge-replied">Replied (<?= (int) $m['reply_count'] ?>)</span>
                        <?php else: ?>
                            <span class="am-badge am-badge-wait">Needs reply</span>
                        <?php endif; ?>
                    </span>
                </span>

                    <span class="am-open">Open &rarr;</span>
                </a>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>
</body>
</html>