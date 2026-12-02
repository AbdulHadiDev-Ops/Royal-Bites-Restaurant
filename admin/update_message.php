
<?php
require_once "auth.php";
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int)($_POST["id"] ?? 0);
    $status = $_POST["status"] ?? "";

    $allowedStatuses = ["Read", "Unread"];

    if ($id > 0 && in_array($status, $allowedStatuses, true)) {

        $stmt = $conn->prepare(
            "UPDATE contact_messages SET message_status = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }
}

$conn->close();

header("Location: messages.php");
exit;
