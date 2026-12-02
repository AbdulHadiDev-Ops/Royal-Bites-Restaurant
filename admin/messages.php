
<?php
require_once "auth.php";
require_once "../config/db.php";

// Search and status filter
$search = trim($_GET["search"] ?? "");
$status = trim($_GET["status"] ?? "");

$allowedStatuses = ["Unread", "Read"];

$sql = "SELECT * FROM contact_messages WHERE 1=1";

$params = [];
$types = "";

if ($search !== "") {

    $sql .= " AND (
        CAST(id AS CHAR) LIKE ?
        OR customer_name LIKE ?
        OR email LIKE ?
        OR subject LIKE ?
        OR message LIKE ?
    )";

    $searchTerm = "%" . $search . "%";

    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;

    $types .= "sssss";
}

if (in_array($status, $allowedStatuses, true)) {
    $sql .= " AND message_status = ?";
    $params[] = $status;
    $types .= "s";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Messages | Royal Bites</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #111;
            color: white;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #080808;
            padding: 30px 20px;
            border-right: 1px solid #333;
        }

        .brand {
            color: #d4af37;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: #bbb;
            text-decoration: none;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #d4af37;
            color: black;
        }

        .sidebar a.logout {
            color: #ff7777;
            border: 1px solid #663333;
            margin-top: 30px;
        }

        .sidebar a.logout:hover {
            background: #dc3545;
            color: white;
        }

        .main-content {
            padding: 35px;
        }

        h2 {
            color: #d4af37;
            margin-bottom: 25px;
        }

        .table-container {
            background: #1c1c1c;
            padding: 20px;
            border: 1px solid #333;
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            min-width: 1100px;
        }

        .table {
            color: white;
            vertical-align: middle;
        }

        .table th {
            color: #d4af37;
            white-space: nowrap;
        }

        .table td {
            color: #ddd;
        }

        .message-text {
            min-width: 250px;
            max-width: 350px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .status-form {
            display: flex;
            gap: 8px;
            min-width: 180px;
        }

        /* Search Design */
        .search-heading {
            color: #d4af37;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .search-box {
            background: #222 !important;
            color: white !important;
            border: 2px solid #d4af37 !important;
            min-height: 48px;
        }

        .search-box::placeholder {
            color: #ccc !important;
        }

        .search-box:focus {
            box-shadow: 0 0 8px #d4af37 !important;
        }

        .filter-box {
            background: #222;
            color: white;
            border: 2px solid #d4af37;
            min-height: 48px;
        }

        .filter-box option {
            background: #222;
            color: white;
        }

        .search-button {
            min-height: 48px;
            font-weight: bold;
        }

        .clear-link {
            color: #d4af37;
            display: inline-block;
            margin-top: 12px;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 20px 12px;
            }
        }
    </style>

</head>

<body>

<div class="container-fluid">

    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar">

            <div class="brand">Royal Bites</div>

            <a href="index.php">Dashboard</a>

            <a href="orders.php">Manage Orders</a>

            <a href="reservations.php">Reservations</a>

            <a href="messages.php" class="active">Messages</a>

            <a href="../index.php">View Website</a>

            <a href="logout.php" class="logout"
               onclick="return confirm('Are you sure you want to logout?');">
                Logout
            </a>

        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 main-content">

            <h2>Customer Messages</h2>

            <!-- Search Section -->
            <div class="mb-4">

                <div class="search-heading">
                    Search Customer Messages
                </div>

                <form method="GET" action="messages.php">

                    <div class="row g-3">

                        <div class="col-md-7">

                            <input
                                type="text"
                                name="search"
                                class="form-control search-box"
                                placeholder="Search by Name, Email, Subject or Message..."
                                value="<?php echo htmlspecialchars($search); ?>"
                            >

                        </div>

                        <div class="col-md-3">

                            <select name="status" class="form-select filter-box">

                                <option value="">All Messages</option>

                                <?php foreach ($allowedStatuses as $option): ?>

                                    <option
                                        value="<?php echo $option; ?>"
                                        <?php echo ($status === $option) ? "selected" : ""; ?>
                                    >
                                        <?php echo $option; ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="col-md-2">

                            <button type="submit" class="btn btn-warning w-100 search-button">
                                Search
                            </button>

                        </div>

                    </div>

                </form>

                <a href="messages.php" class="clear-link">
                    Clear Search / Show All Messages
                </a>

            </div>

            <!-- Messages Table -->
            <div class="table-container">

                <table class="table table-dark table-hover">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?php echo (int)$row["id"]; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["customer_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["email"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["subject"]); ?>
                                </td>

                                <td>
                                    <div class="message-text"><?php echo htmlspecialchars($row["message"]); ?></div>
                                </td>

                                <td>

                                    <form action="update_message.php"
                                          method="POST"
                                          class="status-form">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?php echo (int)$row["id"]; ?>"
                                        >

                                        <select
                                            name="status"
                                            class="form-select form-select-sm"
                                        >

                                            <?php foreach ($allowedStatuses as $option): ?>

                                                <option
                                                    value="<?php echo $option; ?>"
                                                    <?php echo ($row["message_status"] === $option) ? "selected" : ""; ?>
                                                >
                                                    <?php echo $option; ?>
                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                        <button type="submit" class="btn btn-warning btn-sm">
                                            Update
                                        </button>

                                    </form>

                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["created_at"]); ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center text-warning">
                                No messages found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php
$stmt->close();
$conn->close();
?>

</body>
</html>
