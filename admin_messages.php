
<?php
require_once __DIR__ . '/config.php';

require_role(['admin']);
header('Cache-Control: no-store');

$pdo = db();
$admin = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_verify();

    $id = filter_var(
        $_POST['message_id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $action = $_POST['action'] ?? '';

    $reply = is_string($_POST['reply'] ?? null)
        ? trim($_POST['reply'])
        : '';

    try {

        if (!$id || !in_array($action, ['reply', 'read', 'unread'], true)) {
            throw new InvalidArgumentException('Invalid request.');
        }

        if ($action === 'reply' &&
            ($reply === '' || mb_strlen($reply, 'UTF-8') > 5000)) {
            throw new InvalidArgumentException(
                'Enter a reply of 1–5000 characters.'
            );
        }

        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'SELECT id FROM contact_messages WHERE id = ? FOR UPDATE'
        );

        $stmt->execute([$id]);

        if (!$stmt->fetchColumn()) {
            throw new InvalidArgumentException(
                'Message no longer exists.'
            );
        }

        if ($action === 'reply') {

            $stmt = $pdo->prepare(
                'INSERT INTO contact_replies
                (message_id, admin_id, reply)
                VALUES (?, ?, ?)'
            );

            $stmt->execute([
                $id,
                (int)$admin['id'],
                $reply
            ]);
        }

        $stmt = $pdo->prepare(
            'UPDATE contact_messages SET status = ? WHERE id = ?'
        );

        $stmt->execute([
            $action === 'unread' ? 'unread' : 'read',
            $id
        ]);

        $pdo->commit();

        $_SESSION['admin_message_notice'] = [
            'ok' => true,
            'text' => $action === 'reply'
                ? 'Reply saved successfully.'
                : 'Message status updated.'
        ];

    } catch (InvalidArgumentException $ex) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $_SESSION['admin_message_notice'] = [
            'ok' => false,
            'text' => $ex->getMessage()
        ];

    } catch (PDOException $ex) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($ex->getMessage());

        $_SESSION['admin_message_notice'] = [
            'ok' => false,
            'text' => 'Unable to save your changes. Please try again.'
        ];
    }

    header('Location: admin_messages.php');
    exit;
}

$notice = $_SESSION['admin_message_notice'] ?? null;

unset($_SESSION['admin_message_notice']);

$filter = ($_GET['status'] ?? '') === 'unread'
    ? 'unread'
    : 'all';

try {

    $unread = (int)$pdo->query(
        "SELECT COUNT(*) FROM contact_messages
         WHERE status = 'unread'"
    )->fetchColumn();

    $sql = 'SELECT id, name, email, message, status, created_at
            FROM contact_messages';

    if ($filter === 'unread') {
        $sql .= " WHERE status = 'unread'";
    }

    $sql .= ' ORDER BY created_at DESC, id DESC';

    $messages = $pdo->query($sql)->fetchAll();

    $replies = [];

    if ($messages) {

        $ids = array_map(
            'intval',
            array_column($messages, 'id')
        );

        $marks = implode(
            ',',
            array_fill(0, count($ids), '?')
        );

        $stmt = $pdo->prepare(
            "SELECT r.message_id,
                    r.reply,
                    r.created_at,
                    u.name AS admin_name
             FROM contact_replies r
             LEFT JOIN users u ON u.id = r.admin_id
             WHERE r.message_id IN ($marks)
             ORDER BY r.id ASC"
        );

        $stmt->execute($ids);

        foreach ($stmt->fetchAll() as $row) {

            $replies[(int)$row['message_id']][] = $row;
        }
    }

} catch (PDOException $ex) {

    error_log($ex->getMessage());

    http_response_code(500);

    exit('Unable to load contact messages.');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Manage Messages - The Event House</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .am-page {
            max-width: 1050px;
            margin: 40px auto;
            padding: 0 20px;
            color: #264636;
        }

        .am-top {
            margin-bottom: 24px;
        }

        .am-card {
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 12px;
            padding: 22px;
            margin: 18px 0;
        }

        .am-meta {
            color: #62594e;
            font-size: .9rem;
            overflow-wrap: anywhere;
        }

        .am-body {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            line-height: 1.6;
        }

        .am-reply {
            background: #e8f0e8;
            padding: 14px;
            margin: 12px 0;
            border-radius: 8px;
        }

        .am-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 14px 0;
        }

        .am-btn {
            display: inline-block;
            background: #264636;
            color: white;
            border: 0;
            border-radius: 6px;
            padding: 10px 15px;
            cursor: pointer;
            text-decoration: none;
            font: inherit;
        }

        .am-btn-light {
            background: #eee7dc;
            color: #264636;
        }

        .am-page textarea {
            width: 100%;
            box-sizing: border-box;
            min-height: 105px;
            border: 1px solid #b9b1a3;
            border-radius: 6px;
            padding: 12px;
            font: inherit;
            resize: vertical;
        }

        .am-status {
            display: inline-block;
            background: #eae4d9;
            border-radius: 20px;
            padding: 4px 10px;
            font-size: .8rem;
        }

        .am-unread {
            background: #f6e4b4;
        }

        .am-notice {
            padding: 12px;
            border: 1px solid #92ad98;
            border-radius: 8px;
            background: #e8f0e8;
        }

        .am-error {
            border-color: #bd7777;
            background: #fbe8e8;
            color: #842626;
        }

        .am-card h2 {
            margin: 10px 0;
        }

        .am-page label {
            display: block;
            margin: 10px 0;
        }

        .am-page a:focus-visible,
        .am-page button:focus-visible,
        .am-page textarea:focus-visible {
            outline: 2px solid #8a6d2f;
            outline-offset: 3px;
        }

    </style>

</head>

<body>

<?php require __DIR__ . '/header.php'; ?>

<main class="am-page">

    <div class="am-top">

        <a href="admindashboard.php">
            &larr; Back to Admin Dashboard
        </a>

        <h1>Contact Messages</h1>

        <p>
            Read customer inquiries and send replies.
            Unread messages:
            <strong><?= $unread ?></strong>
        </p>

        <div class="am-actions">

            <a class="am-btn <?= $filter === 'all' ? '' : 'am-btn-light' ?>"
               href="admin_messages.php">
                All messages
            </a>

            <a class="am-btn <?= $filter === 'unread' ? '' : 'am-btn-light' ?>"
               href="admin_messages.php?status=unread">
                Unread
            </a>

        </div>

    </div>

    <?php if ($notice): ?>

        <p role="status"
           class="am-notice <?= $notice['ok'] ? '' : 'am-error' ?>">

            <?= e($notice['text']) ?>

        </p>

    <?php endif; ?>

    <?php if (!$messages): ?>

        <p>No messages found.</p>

    <?php endif; ?>

    <?php foreach ($messages as $message):

        $id = (int)$message['id'];

        ?>

        <article class="am-card">

            <span class="am-status <?= $message['status'] === 'unread' ? 'am-unread' : '' ?>">

                <?= e(ucfirst($message['status'])) ?>

            </span>

            <h2><?= e($message['name']) ?></h2>

            <p class="am-meta">

                <?= e($message['email']) ?>

                &middot;

                <?= e($message['created_at']) ?>

            </p>

            <p class="am-body">

                <?= e($message['message']) ?>

            </p>

            <?php foreach ($replies[$id] ?? [] as $row): ?>

                <div class="am-reply">

                    <strong>
                        Reply by
                        <?= e($row['admin_name'] ?? 'Administrator') ?>
                    </strong>

                    <p class="am-body">

                        <?= e($row['reply']) ?>

                    </p>

                    <small>

                        <?= e($row['created_at']) ?>

                    </small>

                </div>

            <?php endforeach; ?>

            <form method="post" action="admin_messages.php">

                <?= csrf_field() ?>

                <input type="hidden"
                       name="message_id"
                       value="<?= $id ?>">

                <input type="hidden"
                       name="action"
                       value="reply">

                <label for="reply-<?= $id ?>">
                    Write a reply
                </label>

                <textarea
                    id="reply-<?= $id ?>"
                    name="reply"
                    maxlength="5000"
                    required
                    placeholder="Type your reply..."
                ></textarea>

                <div class="am-actions">

                    <button class="am-btn" type="submit">
                        Send Reply
                    </button>

                </div>

            </form>

            <form method="post" action="admin_messages.php">

                <?= csrf_field() ?>

                <input type="hidden"
                       name="message_id"
                       value="<?= $id ?>">

                <input type="hidden"
                       name="action"
                       value="<?= $message['status'] === 'unread' ? 'read' : 'unread' ?>">

                <button class="am-btn am-btn-light" type="submit">

                    <?= $message['status'] === 'unread'
                        ? 'Mark as Read'
                        : 'Mark as Unread' ?>

                </button>

            </form>

        </article>

    <?php endforeach; ?>

</main>

</body>

</html>
