
<?php
require_once "auth.php";
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: reservations.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";

$allowedStatuses = ["Pending", "Confirmed", "Cancelled"];

if (!$id || !in_array($status, $allowedStatuses, true)) {
    header("Location: reservations.php?error=invalid");
    exit;
}

$stmt = $conn->prepare(
    "UPDATE reservations SET reservation_status = ? WHERE id = ?"
);

if ($stmt) {
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();

header("Location: reservations.php?updated=1");
exit;
?>
