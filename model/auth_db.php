<?php
// Shared auth helpers (uses model DB files)
require_once __DIR__ . '/../model/admin_db.php';
require_once __DIR__ . '/../model/customer_db.php';
require_once __DIR__ . '/../model/manager_db.php';
require_once __DIR__ . '/../model/delivery_staff_db.php';

function db_find_user_for_login(string $userType, string $nameOrEmail): ?array
{
    switch ($userType) {
        case 'admin':
            $row = db_find_admin_by_name($nameOrEmail);
            if ($row) { $row['_role'] = 'admin'; }
            return $row;
        case 'customer':
            $row = db_find_customer_by_name_or_email($nameOrEmail);
            if ($row) { $row['_role'] = 'customer'; }
            return $row;
        case 'manager':
            $row = db_find_manager_by_name_or_email($nameOrEmail);
            if ($row) { $row['_role'] = 'manager'; }
            return $row;
        case 'deliverystaff':
            $row = db_find_delivery_staff_by_name($nameOrEmail);
            if ($row) { $row['_role'] = 'deliverystaff'; }
            return $row;
        default:
            return null;
    }
}
