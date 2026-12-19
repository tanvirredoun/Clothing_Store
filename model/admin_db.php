<?php
require_once __DIR__ . '/db.php';

function db_create_admin(array $data): int
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("INSERT INTO admins (name, dob, phone, nid, gender, experience, skills, picture, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sssssssss",
        $data['name'],
        $data['dob'],
        $data['phone'],
        $data['nid'],
        $data['gender'],
        $data['experience'],
        $data['skills'],
        $data['picture'],
        $data['password_hash']
    );
    $stmt->execute();
    $id = $stmt->insert_id;
    $stmt->close();
    return $id;
}

function db_find_admin_by_name(string $name): ?array
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("SELECT * FROM admins WHERE name = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $row = db_fetch_one($stmt);
    $stmt->close();
    return $row;
}

function db_get_all_admins(): array
{
    $conn = get_db_connection();
    $res = $conn->query("SELECT id, name, phone, nid, gender, created_at FROM admins ORDER BY id DESC");
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

/* Admin extra part: products */
function db_add_product(array $data): int
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("INSERT INTO products (category, name, price, stock, created_by_admin) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdis", $data['category'], $data['name'], $data['price'], $data['stock'], $data['created_by_admin']);
    $stmt->execute();
    $id = $stmt->insert_id;
    $stmt->close();
    return $id;
}

function db_get_products(): array
{
    $conn = get_db_connection();
    $res = $conn->query("SELECT * FROM products ORDER BY id DESC");
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

/* Admin extra part: orders/users management */
function db_get_orders(): array
{
    $conn = get_db_connection();
    $sql = "SELECT o.*, 
            (SELECT GROUP_CONCAT(CONCAT(oi.product_name, ' x', oi.qty) SEPARATOR ', ') FROM order_items oi WHERE oi.order_id = o.id) AS items_summary,
            (SELECT COALESCE(SUM(oi.qty),0) FROM order_items oi WHERE oi.order_id = o.id) AS total_qty
            FROM orders o ORDER BY o.id DESC";
    $res = $conn->query($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

function db_cancel_order(int $orderId): bool
{
    $conn = get_db_connection();
    $stmt = $conn->prepare("UPDATE orders SET status = 'Cancelled by Admin' WHERE id = ? AND status <> 'Cancelled by Admin'");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $ok = $stmt->affected_rows >= 0;
    $stmt->close();
    return $ok;
}

function db_get_managed_users(): array
{
    $conn = get_db_connection();
    $users = [];
    $queries = [
        "SELECT id, name, email, 'Manager' AS role, created_at FROM managers",
        "SELECT id, name, email, 'Customer' AS role, created_at FROM customers",
        "SELECT id, name, '' AS email, 'Delivery Staff' AS role, created_at FROM delivery_staff"
    ];
    foreach ($queries as $sql) {
        $res = $conn->query($sql);
        if ($res) {
            while ($row = $res->fetch_assoc()) { $users[] = $row; }
        }
    }
    usort($users, function ($a, $b) { return strcmp(($b['role'].$b['id']), ($a['role'].$a['id'])); });
    return $users;
}

function db_delete_user(string $role, int $id): bool
{
    $conn = get_db_connection();
    $map = [
        'Manager' => 'managers',
        'Customer' => 'customers',
        'Delivery Staff' => 'delivery_staff',
    ];
    if (!isset($map[$role])) return false;
    $table = $map[$role];
    $stmt = $conn->prepare("DELETE FROM `$table` WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $ok = $stmt->affected_rows > 0;
    $stmt->close();
    return $ok;
}
