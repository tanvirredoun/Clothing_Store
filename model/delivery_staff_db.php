<?php
require_once __DIR__ . '/db.php';

function db_create_delivery_staff(array $data): int
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("INSERT INTO delivery_staff (name, phone, dob, gender, nid, vehicle, area, availability, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sssssssss",
        $data['name'],
        $data['phone'],
        $data['dob'],
        $data['gender'],
        $data['nid'],
        $data['vehicle'],
        $data['area'],
        $data['availability'],
        $data['password_hash']
    );
    $stmt->execute();
    $id = $stmt->insert_id;
    $stmt->close();
    return $id;
}

function db_find_delivery_staff_by_name(string $name): ?array
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("SELECT * FROM delivery_staff WHERE name = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $row = db_fetch_one($stmt);
    $stmt->close();
    return $row;
}

function db_get_delivery_staff(): array
{
    $conn = get_db_connection();
    $res = $conn->query("SELECT id, name, phone, area, vehicle, availability, created_at FROM delivery_staff ORDER BY id DESC");
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}
