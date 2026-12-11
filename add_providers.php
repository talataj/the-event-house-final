<?php
/**
 * One-time script: adds providers and their services to the database.
 *
 * 1. Put this file in the project folder (the-event-house-final).
 * 2. Put the provider images in:  images/providers/
 * 3. Open: localhost/the-event-house-final/add_providers.php
 * 4. Check the printed result, then DELETE this file.
 *
 * Safe to run twice: existing records are skipped.
 */

require_once __DIR__ . '/config.php';

// Only allow running from your own computer
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Local access only.');
}

header('Content-Type: text/plain; charset=utf-8');

// Temporary password for these provider accounts
$default_password = 'EventHouse#2026';

// service_type: photography, music, decoration, catering, planning
// image: path inside the project (leave '' to use the category image)
$providers = [
    [
        'name'         => 'Darwazeh Studio',
        'email'        => 'darwazeh@example.com',
        'service_name' => 'Wedding & Event Photography',
        'service_type' => 'photography',
        'description'  => 'Professional wedding and event photography in Nablus. We capture every detail, from the bride\'s preparations to the final moments of your celebration.',
        'price'        => 2000.00,
        'image'        => 'images/providers/darwazeh.jpg',
    ],
    [
        'name'         => 'Studio 97',
        'email'        => 'studio97@example.com',
        'service_name' => 'Wedding Photography',
        'service_type' => 'photography',
        'description'  => 'Professional wedding photography in Nablus, from couple portraits to full event coverage.',
        'price'        => 2000.00,
        'image'        => 'images/providers/studio97.jpg',
    ],
    [
        'name'         => 'Arab Studio',
        'email'        => 'arabstudio@example.com',
        'service_name' => 'Portrait & Event Photography',
        'service_type' => 'photography',
        'description'  => 'Professional portrait and event photography with an authentic Arabic style.',
        'price'        => 1500.00,
        'image'        => 'images/providers/arab-studio.jpg',
    ],
];

try {

    $pdo = db();
    $hash = password_hash($default_password, PASSWORD_DEFAULT);

    foreach ($providers as $p) {

        // The image file must exist in the project
        if ($p['image'] !== '' && !is_file(__DIR__ . '/' . $p['image'])) {
            echo "WARNING: image not found: {$p['image']}\n";
        }

        // 1) Provider account
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$p['email']]);
        $user_id = $stmt->fetchColumn();

        if ($user_id) {
            echo "SKIP user (exists): {$p['email']}\n";
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO users (name, email, password, role)
                 VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$p['name'], $p['email'], $hash, 'provider']);
            $user_id = $pdo->lastInsertId();
            echo "ADDED user: {$p['name']} ({$p['email']})\n";
        }

        // 2) Their service
        $stmt = $pdo->prepare(
            'SELECT id FROM services
             WHERE provider_id = ? AND service_name = ?'
        );
        $stmt->execute([$user_id, $p['service_name']]);

        if ($stmt->fetchColumn()) {
            echo "SKIP service (exists): {$p['service_name']}\n";
            continue;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO services
                (provider_id, service_name, service_type,
                 description, price, service_image)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $user_id,
            $p['service_name'],
            $p['service_type'],
            $p['description'],
            $p['price'],
            $p['image'],
        ]);

        echo "ADDED service: {$p['service_name']}\n";
    }

    echo "\nDone. Temporary password for these accounts: {$default_password}\n";
    echo "IMPORTANT: delete add_providers.php now.\n";

} catch (PDOException $ex) {

    echo 'Database error: ' . $ex->getMessage() . "\n";

}
