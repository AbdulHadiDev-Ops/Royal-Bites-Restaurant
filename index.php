
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/128/891/891024.png" type="image/x-icon">
    <title>Royal Bites</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

   <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            ROYAL BITES<span>.</span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu"
            aria-controls="navbarMenu"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="menu.php">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a class="btn book-btn" href="reservation.php">
                        Book A Table
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>


<!-- Hero Section -->

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">

            <span class="hero-label">WELCOME TO ROYAL BITES</span>

            <h1>
                Taste The Art Of
                <span>Fine Dining</span>
            </h1>

            <p>
                Discover exceptional flavors, handcrafted dishes
                and unforgettable dining experiences.
            </p>

            <div class="hero-buttons">
                <a href="menu.php" class="hero-btn">Explore Menu</a>
                <a href="reservation.php" class="hero-outline-btn">
                    Book A Table
                </a>
            </div>

        </div>
    </div>
</section>

<!-- FEATURED DISHES -->
<section class="featured-section">
    <div class="container">

        <div class="section-heading text-center">
            <span>OUR SPECIALTIES</span>
            <h2>Our Featured Dishes</h2>
            <p>Discover the taste of our chef's special creations.</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=700" alt="Steak">
                    <div class="food-info">
                        <h3>Grilled Steak</h3>
                        <p>Premium grilled steak with special herbs.</p>
                        <strong>Rs. 2,499</strong>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=700" alt="Pizza">
                    <div class="food-info">
                        <h3>Italian Pizza</h3>
                        <p>Fresh cheese pizza with delicious toppings.</p>
                        <strong>Rs. 1,799</strong>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="food-card">
                    <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58bd?w=700" alt="Burger">
                    <div class="food-info">
                        <h3>Classic Burger</h3>
                        <p>Juicy burger with fresh vegetables.</p>
                        <strong>Rs. 1,299</strong>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="about-section">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=900"
                         alt="Royal Bites Restaurant">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-content">

                    <span class="about-label">OUR STORY</span>

                    <h2>More Than Just A <span>Restaurant</span></h2>

                    <p>
                        Welcome to Royal Bites, where passion meets
                        exceptional taste. We believe every meal
                        should be a memorable experience.
                    </p>

                    <p>
                        Our chefs prepare delicious dishes using
                        carefully selected ingredients, bringing
                        quality and flavor to every plate.
                    </p>

                    <div class="about-stats">
                        <div>
                            <h3>10+</h3>
                            <span>Years Experience</span>
                        </div>

                        <div>
                            <h3>50+</h3>
                            <span>Special Dishes</span>
                        </div>

                        <div>
                            <h3>5K+</h3>
                            <span>Happy Customers</span>
                        </div>
                    </div>

                    <a href="about.php" class="about-btn">Discover More</a>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- CUSTOMER REVIEWS -->
<section class="reviews-section">
    <div class="container">

        <div class="reviews-heading text-center">
            <span>TESTIMONIALS</span>
            <h2>What Our Customers Say</h2>
            <p>Real experiences from our valued guests.</p>
        </div>

        <div class="row g-4 mt-4">

            <!-- Review 1 -->
            <div class="col-md-4">
                <div class="review-card">
                    <div class="stars">★★★★★</div>
                    <p>
                        "Amazing food and wonderful atmosphere.
                        Every dish was full of flavor!"
                    </p>
                    <div class="customer">
                        <div class="customer-avatar">A</div>
                        <div>
                            <h5>Ahmed Khan</h5>
                            <span>Regular Customer</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="col-md-4">
                <div class="review-card">
                    <div class="stars">★★★★★</div>
                    <p>
                        "Excellent service and beautiful presentation.
                        Definitely one of my favorite restaurants."
                    </p>
                    <div class="customer">
                        <div class="customer-avatar">S</div>
                        <div>
                            <h5>Sara Ali</h5>
                            <span>Food Lover</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="col-md-4">
                <div class="review-card">
                    <div class="stars">★★★★★</div>
                    <p>
                        "The food quality was outstanding.
                        I really enjoyed the complete experience."
                    </p>
                    <div class="customer">
                        <div class="customer-avatar">U</div>
                        <div>
                            <h5>Usman Malik</h5>
                            <span>Happy Customer</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- RESERVATION SECTION -->
<section class="reservation-section">
    <div class="container">

        <div class="reservation-wrapper">

            <div class="reservation-info">
                <span>BOOK YOUR TABLE</span>

                <h2>Make A Reservation</h2>

                <p>
                    Reserve your table and enjoy an unforgettable
                    dining experience at Royal Bites.
                </p>

                <div class="reservation-detail">
                    <h5>Opening Hours</h5>
                    <p>Monday - Sunday</p>
                    <p>12:00 PM - 11:00 PM</p>
                </div>

                <div class="reservation-detail">
                    <h5>Location</h5>
                    <p>Karachi, Pakistan</p>
                </div>
            </div>

            <div class="reservation-form">

                <h3>Book Your Table</h3>

                <form action="reservation.php" method="POST">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label>Your Name</label>
                            <input type="text" name="name"
                                   class="form-control"
                                   placeholder="Enter your name" required>
                        </div>

                        <div class="col-md-6">
                            <label>Email Address</label>
                            <input type="email" name="email"
                                   class="form-control"
                                   placeholder="Enter your email" required>
                        </div>

                        <div class="col-md-6">
                            <label>Phone Number</label>
                            <input type="tel" name="phone"
                                   class="form-control"
                                   placeholder="Phone number" required>
                        </div>

                        <div class="col-md-6">
                            <label>Guests</label>
                            <select name="guests" class="form-select" required>
                                <option value="">Select guests</option>
                                <option value="1">1 Person</option>
                                <option value="2">2 Persons</option>
                                <option value="3">3 Persons</option>
                                <option value="4">4 Persons</option>
                                <option value="5">5 Persons</option>
                                <option value="6">6 Persons</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label>Reservation Date</label>
                            <input type="date" name="date"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label>Reservation Time</label>
                            <input type="time" name="time"
                                   class="form-control" required>
                        </div>

                        <div class="col-12">
                            <label>Special Request</label>
                            <textarea name="message"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Any special request?"></textarea>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="reservation-btn">
                                Book My Table
                            </button>
                        </div>

                    </div>

                </form>
            </div>

        </div>
    </div>
</section>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>
