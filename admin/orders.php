
<?php
require_once "auth.php";
require_once "../config/db.php";

$search = trim($_GET["search"] ?? "");
$status = trim($_GET["status"] ?? "");

$allowedStatuses = ["Pending", "Processing", "Completed", "Cancelled"];

$sql = "SELECT * FROM orders WHERE 1=1";
$params = [];
$types = "";

if ($search !== "") {
    $sql .= " AND (
        CAST(id AS CHAR) LIKE ?
        OR customer_name LIKE ?
        OR phone LIKE ?
        OR address LIKE ?
    )";

    $term = "%" . $search . "%";

    $params = [$term, $term, $term, $term];
    $types = "ssss";
}

if (in_array($status, $allowedStatuses, true)) {
    $sql .= " AND order_status = ?";
    $params[] = $status;
    $types .= "s";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Query error: " . $conn->error);
}

if ($params) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Orders | Royal Bites</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root {
    --gold: #d4af37;
    --background: #101010;
    --panel: #1c1c1c;
    --border: #333;
}

body {
    background: var(--background);
    color: white;
    font-family: Arial, sans-serif;
}

.container {
    max-width: 1500px;
    padding-top: 35px;
    padding-bottom: 45px;
}

.page-title {
    color: var(--gold);
    font-weight: 800;
}

.subtitle {
    color: #aaa;
}

.panel {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 22px;
}

.panel-title {
    color: var(--gold);
    font-weight: bold;
    margin-bottom: 18px;
}

.form-control,
.form-select {
    background-color: #111;
    color: white;
    border: 1px solid #555;
    min-height: 46px;
}

.form-control::placeholder {
    color: #aaa;
}

.form-control:focus,
.form-select:focus {
    background: #111;
    color: white;
    border-color: var(--gold);
    box-shadow: 0 0 0 .2rem rgba(212,175,55,.15);
}

.form-select option {
    background: #111;
    color: white;
}

.btn-gold {
    background: var(--gold);
    color: #111;
    font-weight: bold;
    border: none;
}

.btn-gold:hover {
    background: #f0cf58;
    color: #111;
}

.table-panel {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 15px;
    overflow-x: auto;
}

.table {
    min-width: 1100px;
    margin-bottom: 0;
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

.order-items {
    min-width: 140px;
    font-size: 13px;
    line-height: 1.8;
}

.order-address {
    min-width: 150px;
    max-width: 220px;
    overflow-wrap: anywhere;
}

.status-select {
    min-width: 125px;
    min-height: 36px;
    font-size: 13px;
}

.no-results {
    color: var(--gold) !important;
    padding: 30px !important;
    text-align: center;
}

.result-info {
    color: #aaa;
    font-size: 14px;
}

@media(max-width: 767px) {
    .container {
        padding: 20px 12px;
    }

    .page-title {
        font-size: 23px;
    }

    .panel {
        padding: 16px;
    }
}
</style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="page-title">Manage Customer Orders</h2>
            <p class="subtitle mb-0">View, search and manage restaurant orders.</p>
        </div>

        <a href="index.php" class="btn btn-outline-warning">
            ← Dashboard
        </a>

    </div>

    <!-- SEARCH AND FILTER -->
    <div class="panel mb-4">

        <h5 class="panel-title">Search & Filter Orders</h5>

        <form method="GET" action="orders.php">

            <div class="row g-3">

                <div class="col-lg-7">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search Order ID, Customer, Phone or Address..."
                        value="<?php echo e($search); ?>"
                    >
                </div>

                <div class="col-lg-3">
                    <select name="status" class="form-select">

                        <option value="">All Orders</option>

                        <?php foreach ($allowedStatuses as $option): ?>
                            <option
                                value="<?php echo e($option); ?>"
                                <?php echo $status === $option ? "selected" : ""; ?>
                            >
                                <?php echo e($option); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-lg-2">
                    <button type="submit" class="btn btn-gold w-100">
                        Search
                    </button>
                </div>

            </div>

        </form>

        <div class="mt-3">
            <a href="orders.php" class="text-warning">
                Clear Search / Show All Orders
            </a>
        </div>

    </div>

    <!-- ORDERS TABLE -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h5 class="page-title mb-0">All Customer Orders</h5>
        <span class="result-info">
            <?php echo $result->num_rows; ?> order(s) found
        </span>
    </div>

    <div class="table-panel">

        <table class="table table-dark table-hover align-middle">

            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Update Status</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($result->num_rows > 0): ?>

                <?php while ($order = $result->fetch_assoc()): ?>

                    <tr>

                        <td>#<?php echo (int)$order["id"]; ?></td>

                        <td><?php echo e($order["customer_name"]); ?></td>

                        <td><?php echo e($order["phone"]); ?></td>

                        <td>
                            <div class="order-address">
                                <?php echo e($order["address"]); ?>
                            </div>
                        </td>

                        <td class="order-items">
                            <?php
                            $items = json_decode($order["cart_data"], true);

                            if (is_array($items) && count($items) > 0) {
                                foreach ($items as $item) {
                                    echo e($item["name"] ?? "Item");
                                    echo " × ";
                                    echo (int)($item["quantity"] ?? 0);
                                    echo "<br>";
                                }
                            } else {
                                echo "No item details";
                            }
                            ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format((float)$order["total_amount"], 2); ?>
                        </td>

                        <td><?php echo e($order["payment_method"]); ?></td>

                        <td>
                            <?php
                            $currentStatus = $order["order_status"];

                            $badgeClasses = [
                                "Pending" => "warning text-dark",
                                "Processing" => "info text-dark",
                                "Completed" => "success",
                                "Cancelled" => "danger"
                            ];

                            $badge = $badgeClasses[$currentStatus] ?? "secondary";
                            ?>
                            <span class="badge bg-<?php echo $badge; ?>">
                                <?php echo e($currentStatus); ?>
                            </span>
                        </td>

                        <td><?php echo e($order["created_at"]); ?></td>

                        <td>
                            <form action="update_status.php" method="POST">

                                <input
                                    type="hidden"
                                    name="order_id"
                                    value="<?php echo (int)$order["id"]; ?>"
                                >

                                <select
                                    name="order_status"
                                    class="form-select status-select mb-2"
                                >
                                    <?php foreach ($allowedStatuses as $option): ?>
                                        <option
                                            value="<?php echo e($option); ?>"
                                            <?php echo $currentStatus === $option ? "selected" : ""; ?>
                                        >
                                            <?php echo e($option); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <button type="submit" class="btn btn-gold btn-sm w-100">
                                    Update
                                </button>

                            </form>
                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="10" class="no-results">
                        No matching orders found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

    </div>

    <div class="text-center text-secondary mt-4">
        © <?php echo date("Y"); ?> Royal Bites
    </div>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
