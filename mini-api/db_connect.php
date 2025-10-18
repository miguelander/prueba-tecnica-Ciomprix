<?php
declare(strict_types=1);

function connectDB(string $dbPath): PDO {
    try {
        $pdo = new PDO('sqlite:' . $dbPath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => ' Connection error: ' . $e->getMessage()]);
        exit;
    }
}
