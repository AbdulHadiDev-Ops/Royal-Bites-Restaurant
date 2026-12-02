
<?php
session_start();

$adminUsername = "admin";
$adminPasswordHash = password_hash("RoyalBites@2026", PASSWORD_DEFAULT);

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $username === $adminUsername &&
        password_verify($password, $adminPasswordHash)
    ) {
        session_regenerate_id(true);
        $_SESSION["admin_logged_in"] = true;

        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Royal Bites</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #111;
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-box {
            background: #1c1c1c;
            border: 1px solid #d4af37;
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
        }

        h2 {
            color: #d4af37;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-control {
            background: #333;
            color: white;
            border: 1px solid #555;
            padding: 12px;
        }

        .form-control:focus {
            background: #333;
            color: white;
        }

        .btn-login {
            background: #d4af37;
            color: black;
            width: 100%;
            font-weight: bold;
            padding: 12px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>Royal Bites Admin</h2>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-login">
            Login
        </button>

    </form>

</div>

</body>
</html>
