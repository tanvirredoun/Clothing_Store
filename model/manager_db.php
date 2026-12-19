<?php
require_once __DIR__ . '/db.php';

function db_create_manager(array $data): int
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("INSERT INTO managers (name, phone, email, dob, gender, nid, address, department, joining_date, experience, salary, picture, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "ssssssssssdss",
        $data['name'],
        $data['phone'],
        $data['email'],
        $data['dob'],
        $data['gender'],
        $data['nid'],
        $data['address'],
        $data['department'],
        $data['joining_date'],
        $data['experience'],
        $data['salary'],
        $data['picture'],
        $data['password_hash']
    );
    $stmt->execute();
    $id = $stmt->insert_id;
    $stmt->close();
    return $id;
}

function db_find_manager_by_name_or_email(string $value): ?array
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("SELECT * FROM managers WHERE name = ? OR email = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("ss", $value, $value);
    $stmt->execute();
    $row = db_fetch_one($stmt);
    $stmt->close();
    return $row;
}

function db_get_managers(): array
{
    $conn = get_db_connection();
    $res = $conn->query("SELECT id, name, phone, email, department, created_at FROM managers ORDER BY id DESC");
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}
