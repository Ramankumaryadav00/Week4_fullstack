
<?php

require __DIR__ . '/config.php';

try {

    $pdo = new PDO($dsn, $user, $pass);

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    echo "Database Connected Successfully!";

} catch (PDOException $e) {

    die("ERROR: " . $e->getMessage());

}
