
<?php
require_once "config/db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $date = $_POST["date"] ?? "";
    $time = $_POST["time"] ?? "";
    $guests = (int)($_POST["guests"] ?? 0);
    $occasion = trim($_POST["occasion"] ?? "");
    $requests = trim($_POST["requests"] ?? "");

    if ($name === "" || $phone === "" || $date === "" || $time === "" || $guests < 1) {
        $error = "Please fill in all required fields.";
    } elseif ($date < date("Y-m-d")) {
        $error = "Please select a valid future date.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO reservations
            (customer_name, phone, reservation_date, reservation_time, guests, occasion, special_requests)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param(
                "ssssiss",
                $name,
                $phone,
                $date,
                $time,
                $guests,
                $occasion,
                $requests
            );

            if ($stmt->execute()) {
                $success = "Your table reservation has been submitted successfully!";
            } else {
                $error = "Reservation could not be saved. Please try again.";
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
    <title>Reserve a Table | Royal Bites</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #111;
            color: white;
            font-family: Arial, sans-serif;
        }

        .reservation-section {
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

        .form-control,
        .form-select {
            background: #292929;
            color: white;
            border: 1px solid #555;
            padding: 12px;
        }

        .form-control:focus,
        .form-select:focus {
            background: #292929;
            color: white;
            border-color: #d4af37;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #aaa;
        }

        .btn-reserve {
            background: #d4af37;
            color: black;
            font-weight: bold;
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
        }

        .btn-reserve:hover {
            background: #b8962e;
        }
    </style>
</head>

<body>

<?php include "includes/navbar.php"; ?>

<div class="container">
    <div class="reservation-section">

        <h1>Reserve Your Table</h1>
        <p class="subtitle">Book your table at Royal Bites</p>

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

            <div class="row g-3">

                <div class="col-md-6">
                    <label>Full Name *</label>
                    <input type="text" name="name" class="form-control"
                           placeholder="Enter your name" required>
                </div>

                <div class="col-md-6">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" class="form-control"
                           placeholder="Enter phone number" required>
                </div>

                <div class="col-md-6">
                    <label>Reservation Date *</label>
                    <input type="date" name="date" id="reservationDate"
                           class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Reservation Time *</label>
                    <input type="time" name="time" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Number of Guests *</label>
                    <select name="guests" class="form-select" required>
                        <option value="">Select Guests</option>
                        <?php for ($i = 1; $i <= 20; $i++): ?>
                            <option value="<?php echo $i; ?>">
                                <?php echo $i; ?> Guest<?php echo $i > 1 ? "s" : ""; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Occasion</label>
                    <select name="occasion" class="form-select">
                        <option value="">Select Occasion</option>
                        <option value="Birthday">Birthday</option>
                        <option value="Anniversary">Anniversary</option>
                        <option value="Business Meeting">Business Meeting</option>
                        <option value="Family Dinner">Family Dinner</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="col-12">
                    <label>Special Requests</label>
                    <textarea name="requests" class="form-control"
                              rows="4"
                              placeholder="Any special requests?"></textarea>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn-reserve">
                        Confirm Reservation
                    </button>
                </div>

            </div>

        </form>

    </div>
</div>

<?php include "includes/footer.php"; ?>

<script>
    const dateInput = document.getElementById("reservationDate");
    const today = new Date();
    const localToday = new Date(
        today.getTime() - today.getTimezoneOffset() * 60000
    ).toISOString().split("T")[0];

    dateInput.min = localToday;
</script>

</body>
</html>

<?php $conn->close(); ?>
