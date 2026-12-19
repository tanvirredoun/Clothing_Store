<?php
require_once __DIR__ . '/db.php';

function db_create_customer(array $data): int
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("INSERT INTO customers (name, phone, address, email, password_hash) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $data['name'], $data['phone'], $data['address'], $data['email'], $data['password_hash']);
    $stmt->execute();
    $id = $stmt->insert_id;
    $stmt->close();
    return $id;
}

function db_find_customer_by_name_or_email(string $value): ?array
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("SELECT * FROM customers WHERE name = ? OR email = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("ss", $value, $value);
    $stmt->execute();
    $row = db_fetch_one($stmt);
    $stmt->close();
    return $row;
}

function db_find_customer_by_id(int $id): ?array
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("SELECT * FROM customers WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = db_fetch_one($stmt);
    $stmt->close();
    return $row;
}

function db_customer_email_used_by_other(string $email, int $id): bool
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM customers WHERE email = ? AND id <> ?");
    $stmt->bind_param("si", $email, $id);
    $stmt->execute();
    $row = db_fetch_one($stmt);
    $stmt->close();
    return (int) ($row["total"] ?? 0) > 0;
}

function db_update_customer_profile(int $id, array $data): bool
{
    $conn = get_db_connection();
    if (!empty($data['password_hash'])) {
        $stmt = $conn->prepare("UPDATE customers SET name=?, phone=?, address=?, email=?, password_hash=? WHERE id=?");
        $stmt->bind_param("sssssi", $data['name'], $data['phone'], $data['address'], $data['email'], $data['password_hash'], $id);
    } else {
        $stmt = $conn->prepare("UPDATE customers SET name=?, phone=?, address=?, email=? WHERE id=?");
        $stmt->bind_param("ssssi", $data['name'], $data['phone'], $data['address'], $data['email'], $id);
    }
    $stmt->execute();
    $ok = $stmt->affected_rows >= 0;
    $stmt->close();
    return $ok;
}

/* Customer extra part: orders */
function db_create_order(array $order): int
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("INSERT INTO orders (order_code, customer_id, customer_name, subtotal, discount, delivery_fee, total, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sisdddds",
        $order['order_code'],
        $order['customer_id'],
        $order['customer_name'],
        $order['subtotal'],
        $order['discount'],
        $order['delivery_fee'],
        $order['total'],
        $order['status']
    );
    $stmt->execute();
    $orderId = $stmt->insert_id;
    $stmt->close();

    $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, price, qty, line_total) VALUES (?, ?, ?, ?, ?)");
    foreach (($order['items'] ?? []) as $item) {
        $name = (string) ($item['name'] ?? '');
        $price = (float) ($item['price'] ?? 0);
        $qty = (int) ($item['qty'] ?? 0);
        $lineTotal = $price * $qty;
        $itemStmt->bind_param("isdid", $orderId, $name, $price, $qty, $lineTotal);
        $itemStmt->execute();
    }
    $itemStmt->close();
    return $orderId;
}

function db_get_orders_by_customer_id(int $customerId): array
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC");
    $stmt->bind_param("i", $customerId);
    $stmt->execute();
    $orders = db_fetch_all($stmt);
    $stmt->close();
    foreach ($orders as &$order) {
        $order['items'] = db_get_order_items((int)$order['id']);
    }
    return $orders;
}

function db_get_order_items(int $orderId): array
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("SELECT product_name AS name, price, qty, line_total FROM order_items WHERE order_id = ? ORDER BY id ASC");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $items = db_fetch_all($stmt);
    $stmt->close();
    return $items;
}

function db_update_order_status_for_customer(int $customerId, string $orderCode, string $status, ?string $returnReason = null): bool
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("UPDATE orders SET status = ?, return_reason = ? WHERE customer_id = ? AND order_code = ?");
    $stmt->bind_param("ssis", $status, $returnReason, $customerId, $orderCode);
    $stmt->execute();
    $ok = $stmt->affected_rows > 0;
    $stmt->close();
    return $ok;
}
