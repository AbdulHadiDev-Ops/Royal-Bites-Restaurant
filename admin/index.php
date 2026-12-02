
<?php
require_once "auth.php";
require_once "../config/db.php";

$totalOrders = 0;
$pendingOrders = 0;
$completedOrders = 0;
$totalRevenue = 0;
$totalReservations = 0;
$pendingReservations = 0;
$unreadMessages = 0;

$queries = [
    "totalOrders" => "SELECT COUNT(*) AS total FROM orders",
    "pendingOrders" => "SELECT COUNT(*) AS total FROM orders WHERE order_status='Pending'",
    "completedOrders" => "SELECT COUNT(*) AS total FROM orders WHERE order_status='Completed'",
    "totalReservations" => "SELECT COUNT(*) AS total FROM reservations",
    "pendingReservations" => "SELECT COUNT(*) AS total FROM reservations WHERE reservation_status='Pending'",
    "unreadMessages" => "SELECT COUNT(*) AS total FROM contact_messages WHERE message_status='Unread'"
];

foreach ($queries as $key => $sql) {
    $result = $conn->query($sql);
    if ($result) {
        $$key = (int)$result->fetch_assoc()["total"];
    }
}

$result = $conn->query(
    "SELECT SUM(total_amount) AS revenue FROM orders WHERE order_status='Completed'"
);
if ($result) {
    $totalRevenue = (float)($result->fetch_assoc()["revenue"] ?? 0);
}

$recentOrders = $conn->query(
    "SELECT id, customer_name, total_amount, order_status, created_at
     FROM orders ORDER BY created_at DESC LIMIT 5"
);

$recentReservations = $conn->query(
    "SELECT id, customer_name, phone, reservation_date,
    reservation_time, guests, reservation_status
    FROM reservations ORDER BY created_at DESC LIMIT 5"
);

$recentMessages = $conn->query(
    "SELECT id, customer_name, email, subject, message,
    message_status, created_at
    FROM contact_messages ORDER BY created_at DESC LIMIT 5"
);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function statusBadge($status) {
    $classes = [
        "Completed" => "success",
        "Confirmed" => "success",
        "Pending" => "warning",
        "Processing" => "info",
        "Read" => "success",
        "Unread" => "warning",
        "Cancelled" => "danger"
    ];

    $class = $classes[$status] ?? "secondary";
    return '<span class="badge text-bg-' . $class . '">' . e($status) . '</span>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Royal Bites | Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root {
    --gold: #d4af37;
    --background: #101010;
    --panel: #1b1b1b;
    --border: #333;
    --muted: #aaa;
}

body {
    background: var(--background);
    color: #fff;
    font-family: Arial, sans-serif;
}

.sidebar {
    min-height: 100vh;
    background: #080808;
    border-right: 1px solid var(--border);
    padding: 28px 18px;
}

.brand {
    color: var(--gold);
    font-size: 25px;
    font-weight: 800;
    margin-bottom: 35px;
}

.sidebar a {
    display: block;
    text-decoration: none;
    color: #bbb;
    padding: 13px 15px;
    border-radius: 9px;
    margin-bottom: 9px;
    transition: .2s;
}

.sidebar a:hover,
.sidebar a.active {
    background: var(--gold);
    color: #111;
}

.sidebar .logout {
    border: 1px solid #663333;
    color: #ff8585;
    margin-top: 30px;
}

.sidebar .logout:hover {
    background: #dc3545;
    color: white;
}

.main-content {
    padding: 32px;
}

.welcome {
    color: var(--gold);
    font-weight: 700;
}

.muted {
    color: var(--muted);
}

.section-heading {
    color: var(--gold);
    font-weight: 700;
    margin: 35px 0 18px;
}

.stat-card,
.table-panel {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 23px;
    height: 100%;
    transition: .25s;
}

.stat-card:hover {
    border-color: var(--gold);
    transform: translateY(-4px);
}

.stat-card h6 {
    color: var(--muted);
    font-size: 14px;
}

.stat-card h2 {
    color: var(--gold);
    font-weight: 800;
    margin: 13px 0 0;
    overflow-wrap: anywhere;
}

.stat-icon {
    font-size: 25px;
    margin-bottom: 12px;
}

.table-panel {
    overflow-x: auto;
}

.table {
    min-width: 650px;
    margin: 0;
}

.table th {
    color: var(--gold);
    white-space: nowrap;
}

.table td {
    color: #ddd;
    vertical-align: middle;
}

.table-dark {
    --bs-table-bg: transparent;
    --bs-table-hover-bg: #292929;
}

.message-text {
    max-width: 240px;
    overflow-wrap: anywhere;
}

.btn-gold {
    background: var(--gold);
    color: #111;
    font-weight: 700;
}

.btn-gold:hover {
    background: #f0cf58;
    color: #111;
}

.quick-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

@media(max-width: 767px) {
    .sidebar {
        min-height: auto;
        padding: 20px;
    }

    .brand {
        margin-bottom: 20px;
    }

    .main-content {
        padding: 20px 14px;
    }

    .welcome {
        font-size: 23px;
    }

    .stat-card {
        padding: 18px;
    }
}
</style>
</head>

<body>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<aside class="col-md-3 col-lg-2 sidebar">
    <div class="brand">♛ Royal Bites</div>

    <a href="index.php" class="active">▦ Dashboard</a>
    <a href="orders.php">🛒 Manage Orders</a>
    <a href="reservations.php">📅 Reservations</a>
    <a href="messages.php">✉ Customer Messages</a>
    <a href="../index.php">🌐 View Website</a>

    <a href="logout.php" class="logout"
       onclick="return confirm('Are you sure you want to logout?');">
       ↪ Logout
    </a>
</aside>

<!-- MAIN CONTENT -->
<main class="col-md-9 col-lg-10 main-content">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="welcome">Welcome to Royal Bites</h2>
            <p class="muted mb-0">Restaurant Management Dashboard</p>
        </div>

        <a href="../index.php" class="btn btn-outline-warning">
            View Website ↗
        </a>
    </div>

    <!-- ORDER STATISTICS -->
    <h4 class="section-heading">Order Statistics</h4>

    <div class="row g-3">

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">🛒</div>
                <h6>Total Orders</h6>
                <h2><?php echo $totalOrders; ?></h2>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <h6>Pending Orders</h6>
                <h2><?php echo $pendingOrders; ?></h2>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <h6>Completed Orders</h6>
                <h2><?php echo $completedOrders; ?></h2>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <h6>Completed Revenue</h6>
                <h2>Rs. <?php echo number_format($totalRevenue, 2); ?></h2>
            </div>
        </div>

    </div>

    <!-- RESERVATIONS AND MESSAGES -->
    <h4 class="section-heading">Reservations & Messages</h4>

    <div class="row g-3">

        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <h6>Total Reservations</h6>
                <h2><?php echo $totalReservations; ?></h2>
            </div>
        </div>

        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon">🕒</div>
                <h6>Pending Reservations</h6>
                <h2><?php echo $pendingReservations; ?></h2>
            </div>
        </div>

        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon">✉</div>
                <h6>Unread Messages</h6>
                <h2><?php echo $unreadMessages; ?></h2>
            </div>
        </div>

    </div>

    <?php if ($unreadMessages > 0): ?>
        <div class="alert alert-warning mt-4">
            <strong>New Messages!</strong>
            You have <?php echo $unreadMessages; ?> unread message(s).
            <a href="messages.php" class="alert-link">View Messages</a>
        </div>
    <?php endif; ?>

    <!-- QUICK ACTIONS -->
    <h4 class="section-heading">Quick Actions</h4>

    <div class="quick-actions">
        <a href="orders.php" class="btn btn-gold">Manage Orders</a>
        <a href="reservations.php" class="btn btn-outline-warning">Manage Reservations</a>
        <a href="messages.php" class="btn btn-outline-warning">View Messages</a>
    </div>

    <!-- RECENT ORDERS -->
    <h4 class="section-heading">Recent Orders</h4>

    <div class="table-panel">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($recentOrders && $recentOrders->num_rows > 0): ?>
                <?php while ($order = $recentOrders->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo (int)$order["id"]; ?></td>
                        <td><?php echo e($order["customer_name"]); ?></td>
                        <td>Rs. <?php echo number_format((float)$order["total_amount"], 2); ?></td>
                        <td><?php echo statusBadge($order["order_status"]); ?></td>
                        <td><?php echo e($order["created_at"]); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No orders found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- RECENT RESERVATIONS -->
    <h4 class="section-heading">Recent Reservations</h4>

    <div class="table-panel">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Guests</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($recentReservations && $recentReservations->num_rows > 0): ?>
                <?php while ($reservation = $recentReservations->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo (int)$reservation["id"]; ?></td>
                        <td><?php echo e($reservation["customer_name"]); ?></td>
                        <td><?php echo e($reservation["phone"]); ?></td>
                        <td><?php echo e($reservation["reservation_date"]); ?></td>
                        <td><?php echo e($reservation["reservation_time"]); ?></td>
                        <td><?php echo (int)$reservation["guests"]; ?></td>
                        <td><?php echo statusBadge($reservation["reservation_status"]); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">No reservations found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- RECENT MESSAGES -->
    <h4 class="section-heading">Recent Customer Messages</h4>

    <div class="table-panel">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($recentMessages && $recentMessages->num_rows > 0): ?>
                <?php while ($message = $recentMessages->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo (int)$message["id"]; ?></td>
                        <td><?php echo e($message["customer_name"]); ?></td>
                        <td><?php echo e($message["email"]); ?></td>
                        <td><?php echo e($message["subject"]); ?></td>
                        <td><div class="message-text"><?php echo e($message["message"]); ?></div></td>
                        <td><?php echo statusBadge($message["message_status"]); ?></td>
                        <td><?php echo e($message["created_at"]); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">No messages found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="text-center muted mt-5 mb-3">
        © <?php echo date("Y"); ?> Royal Bites Admin Panel
    </div>

</main>
</div>
</div>

</body>
</html>

<?php $conn->close(); ?>
