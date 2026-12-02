
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | Royal Bites</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/Restaurant_Website/assets/css/style.css">

    <style>
        body {
            background: #101010;
            color: #fff;
            font-family: Arial, sans-serif;
        }

        .about-hero {
            min-height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background:
                linear-gradient(rgba(0,0,0,.75), rgba(0,0,0,.8)),
                url("https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1400");
            background-size: cover;
            background-position: center;
            padding: 60px 20px;
        }

        .about-hero h1 {
            color: #d4af37;
            font-size: 48px;
            font-weight: bold;
        }

        .about-section {
            padding: 75px 0;
        }

        .about-section h2 {
            color: #d4af37;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .about-section p {
            color: #bbb;
            line-height: 1.9;
            font-size: 16px;
        }

        .about-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 12px;
        }

        .feature-card {
            background: #1c1c1c;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 30px 20px;
            text-align: center;
            height: 100%;
            transition: .3s;
        }

        .feature-card:hover {
            border-color: #d4af37;
            transform: translateY(-5px);
        }

        .feature-card h4 {
            color: #d4af37;
            margin: 15px 0;
        }

        .feature-icon {
            font-size: 42px;
        }

        .about-cta {
            background: #1c1c1c;
            padding: 60px 20px;
            text-align: center;
            border-top: 1px solid #333;
        }

        .about-cta h2 {
            color: #d4af37;
        }

        .gold-btn {
            display: inline-block;
            background: #d4af37;
            color: #111;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 6px;
            font-weight: bold;
            margin-top: 15px;
        }

        .gold-btn:hover {
            background: #f0c94d;
            color: #111;
        }

        @media (max-width: 768px) {
            .about-hero h1 {
                font-size: 34px;
            }

            .about-section {
                padding: 45px 0;
            }

            .about-image {
                height: 250px;
            }
        }
    </style>
</head>

<body>

<?php include "includes/navbar.php"; ?>

<!-- HERO SECTION -->
<section class="about-hero">
    <div>
        <h1>About Royal Bites</h1>
        <p class="text-light mt-3">
            Bringing delicious food and unforgettable experiences to your table.
        </p>
    </div>
</section>

<!-- OUR STORY -->
<section class="about-section">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <img
                    src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=900"
                    class="about-image"
                    alt="Restaurant interior">
            </div>

            <div class="col-lg-6">
                <h2>Our Story</h2>

                <p>
                    Welcome to Royal Bites, where great food meets a
                    memorable dining experience.
                </p>

                <p>
                    We believe that food is more than just a meal.
                    It brings people together, creates memories and
                    makes every moment special.
                </p>

                <p>
                    Our menu offers a variety of delicious dishes,
                    including BBQ, burgers, pizza, Pakistani food,
                    Chinese cuisine and desserts.
                </p>

                <p>
                    Whether you are dining with family, enjoying
                    a meal with friends or ordering at home,
                    Royal Bites welcomes you.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- OUR MISSION -->
<section class="about-section" style="background:#181818;">
    <div class="container text-center">

        <h2>Our Mission</h2>

        <p class="mx-auto" style="max-width:750px;">
            Our mission is to provide delicious food, friendly service
            and a comfortable experience for every customer.
            We aim to make every visit and every order special.
        </p>

    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="about-section">
    <div class="container">

        <div class="text-center mb-5">
            <h2>Why Choose Royal Bites?</h2>
            <p>What makes our restaurant special?</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🍽️</div>
                    <h4>Delicious Food</h4>
                    <p>
                        A variety of tasty dishes prepared
                        with care and attention.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">👨‍🍳</div>
                    <h4>Quality Service</h4>
                    <p>
                        We aim to provide friendly and
                        helpful customer service.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🚚</div>
                    <h4>Easy Ordering</h4>
                    <p>
                        Browse our menu and place your
                        order conveniently online.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CALL TO ACTION -->
<section class="about-cta">
    <div class="container">

        <h2>Ready to Taste Something Special?</h2>

        <p class="text-secondary mt-3">
            Explore our delicious menu and find your favourite food.
        </p>

        <a href="menu.php" class="gold-btn">
            Explore Our Menu
        </a>

    </div>
</section>

<!-- FOOTER -->
<?php include "includes/footer.php"; ?>

</body>
</html>
