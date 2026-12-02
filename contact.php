
<?php
require_once "config/db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "" || $email === "" || $subject === "" || $message === "") {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO contact_messages
            (customer_name, email, subject, message)
            VALUES (?, ?, ?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param("ssss", $name, $email, $subject, $message);

            if ($stmt->execute()) {
                $success = "Your message has been sent successfully!";
            } else {
                $error = "Message could not be sent. Please try again.";
            }

            $stmt->close();
        } else {
            $error = "Database error. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Royal Bites</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #111;
            color: white;
            font-family: Arial, sans-serif;
        }

        .contact-section {
            max-width: 750px;
            margin: 60px auto;
            padding: 35px;
            background: #1c1c1c;
            border: 1px solid #444;
            border-radius: 15px;
        }

        h1 {
            color: #d4af37;
            text-align: center;
            margin-bottom: 15px;
        }

        .subtitle {
            color: #bbb;
            text-align: center;
            margin-bottom: 30px;
        }

        label {
            color: #d4af37;
            margin-bottom: 8px;
        }

        .form-control {
            background: #292929;
            color: white;
            border: 1px solid #555;
            padding: 12px;
        }

        .form-control:focus {
            background: #292929;
            color: white;
            border-color: #d4af37;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #aaa;
        }

        .btn-contact {
            background: #d4af37;
            color: black;
            font-weight: bold;
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
        }

        .btn-contact:hover {
            background: #b8962e;
        }
    </style>
</head>

<body>

<?php include "includes/navbar.php"; ?>

<div class="container">
    <div class="contact-section">

        <h1>Contact Royal Bites</h1>
        <p class="subtitle">We would love to hear from you!</p>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control"
                       placeholder="Enter your name" required>
            </div>

            <div class="mb-3">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control"
                       placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label>Subject</label>
                <input type="text" name="subject" class="form-control"
                       placeholder="Enter subject" required>
            </div>

            <div class="mb-3">
                <label>Your Message</label>
                <textarea name="message" class="form-control"
                          rows="5" placeholder="Write your message..."
                          required></textarea>
            </div>

            <button type="submit" class="btn-contact">
                Send Message
            </button>

        </form>

    </div>
</div>

<?php include "includes/footer.php"; ?>

</body>
</html>

<?php $conn->close(); ?>
