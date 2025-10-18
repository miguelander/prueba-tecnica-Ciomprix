<?php
declare(strict_types=1);

require_once __DIR__ . '/db_connect.php';

echo (is_dir(__DIR__ . '/db')
? "Carpeta existente </br>"
:( mkdir(__DIR__ . '/db')));


$dbPath = __DIR__ . '/db/data.sqlite';

    $pdo = connectDB($dbPath);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            category TEXT NOT NULL,
            active INTEGER DEFAULT 1
        );
    ");


    $pdo->exec("DELETE FROM items;");
    $pdo->exec("DELETE FROM sqlite_sequence WHERE name='items';");

    $stmt = $pdo->prepare("INSERT INTO items (name, category, active) VALUES (:name, :category, :active)");
    $data = [
        ['escoba', 'aseo', 0],
        ['blanqueador', 'aseo', 0],
        ['recogedor', 'aseo', 0],
        ['arroz', 'grano', 1],
        ['lenteja', 'grano', 1],
        ['azucar', 'grano', 1],
        ['cafe molido', 'grano', 1],
        ['cuchara', 'utensilio', 0],
        ['tenedor', 'utensilio', 1],

    ];

    foreach ($data as [$name, $category, $active]) {
        $stmt->execute([
            ':name'     => $name,
            ':category' => $category,
            ':active'   => $active
        ]);
    }

    echo "Base de datos creada con éxito en: $dbPath";

