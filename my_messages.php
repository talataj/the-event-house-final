<?php
require_once __DIR__ . '/content.php';

require_role(['client', 'provider']);
header('Cache-Control: no-store');

$user  = current_user();
$email = $user['email'];

$messages = [];
$repliesByMessage = [];

try {

    // Messages sent with this account's email
    $stmt = db()->prepare(
            "SELECT id, message, status, created_at
         FROM contact_messages
         WHERE LOWER(email) = LOWER(?)
         ORDER BY created_at DESC, id DESC"
    );
    $stmt->execute([$email]);
    $messages = $stmt->fetchAll();

    // Replies for those messages
    if ($messages) {

        $ids = array_map('intval', array_column($messages, 'id'));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $replyStmt = db()->prepare(
                "SELECT r.message_id, r.reply, r.created_at
             FROM contact_replies r
             INNER JOIN contact_messages m ON m.id = r.message_id
             WHERE r.message_id IN ($placeholders)
               AND LOWER(m.email) = LOWER(?)
             ORDER BY r.id ASC"
        );
        $replyStmt->execute(array_merge($ids, [$email]));

        foreach ($replyStmt->fetchAll(PDO::FETCH_ASSOC) as $reply) {
            $repliesByMessage[(int) $reply['message_id']][] = $reply;
        }
    }

} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    exit('Unable to load your messages.');
}

$back_link = $user['role'] === 'provider' ? 'index.php' : 'clientdashboard.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Messages - The Event House</title>
    <link rel="stylesheet" href="style.css?v=26">
    <style>
        .my-messages-page{max-width:1000px;margin:50px auto;padding:0 20px}
        .my-message-card{background:#fffdf8;border:1px solid #ded6c8;border-radius:12px;padding:22px;margin:20px 0}
        .my-message-date{color:#897567;font-size:13px}
        .my-message-body{white-space:normal;overflow-wrap:anywhere;line-height:1.7}
        .my-reply{background:#e1eee3;border-left:4px solid #7b9e87;padding:15px;margin-top:16px;border-radius:7px}
        .my-no-reply{color:#897567;font-style:italic}
        .my-back{display:inline-block;margin-bottom:20px;color:#294333}
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<main class="my-messages-page">
    <a class="my-back" href="<?= e($back_link) ?>">&larr; Back to Dashboard</a>
    <h1>My Contact Messages</h1>
    <p>Messages you sent through Contact Us and replies from the administration.</p>

    <?php if (!$messages): ?>
        <p>You have not sent any Contact Us messages using this account's email address.</p>
    <?php else: ?>
        <?php foreach ($messages as $item): ?>
            <article class="my-message-card">
                <p class="my-message-date">Your message &middot; <?= e($item['created_at']) ?></p>
                <div class="my-message-body"><?= nl2br(e($item['message'])) ?></div>

                <?php $messageReplies = $repliesByMessage[(int) $item['id']] ?? []; ?>

                <?php if ($messageReplies): ?>
                    <?php foreach ($messageReplies as $reply): ?>
                        <div class="my-reply">
                            <strong>Reply from The Event House Administration</strong>
                            <p class="my-message-body"><?= nl2br(e($reply['reply'])) ?></p>
                            <small><?= e($reply['created_at']) ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="my-no-reply">No reply yet. The administration will respond here.</p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>

    <p><a href="contact.php">Send a new message &rarr;</a></p>
</main>
</body>
</html>