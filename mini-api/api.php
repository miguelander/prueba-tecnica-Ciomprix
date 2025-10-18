<?php
declare(strict_types=1);

require_once __DIR__ . '/db_connect.php';



header('Content-Type: application/json; charset=utf-8');


$dbPath = __DIR__ . '/db/data.sqlite';
$pdo = connectDB($dbPath);


$category = isset($_GET['category']) ? trim($_GET['category']) : null;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;


if ($limit < 1) $limit = 1;
if ($limit > 100) $limit = 100;


$sql = "SELECT id, name, category, active FROM items";
$params = [];

if ($category) {
    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $category)) {
        http_response_code(400);
        echo json_encode(['error' => 'Parámetro category inválido']);
        exit;
    }
    $sql .= " WHERE category = :category";
    $params[':category'] = $category;
}

$sql .= " ORDER BY id ASC LIMIT :limit";

try {
    $stmt = $pdo->prepare($sql);

    if ($category) {
        $stmt->bindValue(':category', $category, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);

    $stmt->execute();
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode([
        'count' => count($items),
        'data' => $items
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error en la consulta']);
}

