<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/database.php';

try {
    $connection = db();

    $statement = $connection->query(
        'SELECT VERSION() AS version,
                DATABASE() AS database_name,
                CURRENT_USER() AS database_user'
    );

    $databaseInfo = $statement->fetch();

} catch (PDOException $exception) {
    error_log($exception->getMessage());

    http_response_code(500);
    $error = 'Database connection failed.';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMFST CTF Platform</title>
</head>
<body>

    <h1>UMFST CTF Challenges Platform</h1>

    <?php if (isset($databaseInfo)): ?>

        <h2>Database connection successful!</h2>

        <p>MySQL: <?= htmlspecialchars($databaseInfo['version']) ?></p>
        <p>Database: <?= htmlspecialchars($databaseInfo['database_name']) ?></p>
        <p>User: <?= htmlspecialchars($databaseInfo['database_user']) ?></p>

    <?php else: ?>

        <h2><?= htmlspecialchars($error) ?></h2>

    <?php endif; ?>

</body>
</html>
