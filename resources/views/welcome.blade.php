<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solar Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        /* Navbar */
        .navbar {
            background: rgba(0, 0, 0, 0.85);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 22px;
            color: #ffc107 !important;
        }

        /* HERO SECTION */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                        url('https://images.unsplash.com/photo-1508514177221-188b1cf16e9d');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            text-align: center;
            color: white;
        }
        .hero h1 { font-size: 55px; font-weight: bold; }
        .hero p { font-size: 20px; }

        /* FEATURES SECTION */
        .feature-section { background: #f8f9fa; }
        .feature-card {
            transition: 0.4s;
            border-radius: 15px;
            border: none;
        }
        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        /* ABOUT SECTION */
        .about-section {
            background: linear-gradient(rgba(255,193,7,0.9), rgba(255,193,7,0.9)),
                        url('https://images.unsplash.com/photo-1581092580497-e0d23cbdf1dc');
            background-size: cover;
            background-position: center;
            color: black;
        }

        /* STATS SECTION */
        .stats-section h3 { font-size: 35px; font-weight: bold; }
        .stats-section p { font-size: 16px; }

        /* TESTIMONIALS */
        .testimonial-card { border-radius: 15px; transition: 0.4s; }
        .testimonial-card:hover { transform: scale(1.05); }

        /* PRICING */
        .pricing-card { border-radius: 15px; transition: 0.4s; }
        .pricing-card:hover { transform: translateY(-10px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }

        /* FOOTER */
        .footer { background: #111; color: #ffc107; padding: 20px; }

        /* Buttons */
        .btn-custom { transition: 0.3s; }
        .btn-custom:hover { transform: scale(1.1); }
    </style>
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark shadow fixed-top">
    <div class="container">
        <a class="navbar-brand" href="/">☀ Solar Management</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active text-warning" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">About</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Services</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Contact</a></li>
                <li class="nav-item ms-2"><a href="{{ route('login') }}" class="btn btn-warning btn-custom">Login</a></li>
                <li class="nav-item ms-2"><a href="{{ route('register') }}" class="btn btn-outline-warning btn-custom">Register</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">
            Powering the Future with Solar Energy
        </h1>
        <p class="mt-4 animate__animated animate__fadeInUp">
            Efficiently manage solar panels, track performance, and monitor energy production.
        </p>
        <a href="{{ route('register') }}" 
           class="btn btn-warning btn-lg mt-4 btn-custom animate__animated animate__zoomIn">
            Get Started
        </a>
    </div>
</section>

<!-- ================= FEATURES ================= -->
<section class="feature-section py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-5">Our Key Features</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow feature-card">
                    <h4 class="text-warning">Panel Monitoring</h4>
                    <p>Monitor real-time solar panel performance and maintenance status.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow feature-card">
                    <h4 class="text-warning">Customer Management</h4>
                    <p>Maintain secure records of customers and installations.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow feature-card">
                    <h4 class="text-warning">Energy Analytics</h4>
                    <p>Analyze solar energy production with detailed reports.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= ABOUT ================= -->
<section class="about-section py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Why Choose Our Solar System?</h2>
        <p class="lead">
            Our Solar Management System provides real-time insights,
            automated tracking, and secure role-based dashboards
            for Admin, Accountant, and Users.
        </p>
    </div>
</section>

<!-- ================= STATS/COUNTERS ================= -->
<section class="py-5 text-center stats-section">
    <div class="container">
        <h2 class="fw-bold mb-5">Our Achievements</h2>
        <div class="row">
            <div class="col-md-3 mb-4">
                <h3 class="text-warning" data-count="1200">0</h3>
                <p>Panels Installed</p>
            </div>
            <div class="col-md-3 mb-4">
                <h3 class="text-warning" data-count="850">0</h3>
                <p>Active Customers</p>
            </div>
            <div class="col-md-3 mb-4">
                <h3 class="text-warning" data-count="5000">0</h3>
                <p>kWh Energy Produced</p>
            </div>
            <div class="col-md-3 mb-4">
                <h3 class="text-warning" data-count="15">0</h3>
                <p>Years of Service</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= TESTIMONIALS ================= -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-5">What Our Customers Say</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow testimonial-card">
                    <p>"Excellent service! My energy bills dropped drastically."</p>
                    <h6 class="fw-bold mt-3">Ganesh Raut</h6>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow testimonial-card">
                    <p>"The dashboard is user-friendly and gives real-time updates."</p>
                    <h6 class="fw-bold mt-3">Sanjana Deshmukh</h6>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow testimonial-card">
                    <p>"Highly recommend this system for managing multiple solar panels."</p>
                    <h6 class="fw-bold mt-3">Abhijit Kathale</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= PRICING ================= -->
<section class="py-5 text-center">
    <div class="container">
        <h2 class="fw-bold mb-5">Our Pricing Plans</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow pricing-card">
                    <h4 class="text-warning">Basic</h4>
                    <p>$49/month</p>
                    <ul class="list-unstyled">
                        <li>Panel Monitoring</li>
                        <li>Customer Support</li>
                    </ul>
                    <a href="#" class="btn btn-warning btn-custom mt-3">Choose Plan</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow pricing-card">
                    <h4 class="text-warning">Pro</h4>
                    <p>$99/month</p>
                    <ul class="list-unstyled">
                        <li>All Basic Features</li>
                        <li>Energy Analytics</li>
                        <li>Custom Reports</li>
                    </ul>
                    <a href="#" class="btn btn-warning btn-custom mt-3">Choose Plan</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow pricing-card">
                    <h4 class="text-warning">Enterprise</h4>
                    <p>$199/month</p>
                    <ul class="list-unstyled">
                        <li>All Pro Features</li>
                        <li>Multi-User Access</li>
                        <li>Priority Support</li>
                    </ul>
                    <a href="#" class="btn btn-warning btn-custom mt-3">Choose Plan</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= NEWSLETTER ================= -->
<section class="py-5 text-center">
    <div class="container">
        <h2 class="fw-bold mb-4">Subscribe to Our Newsletter</h2>
        <form class="row justify-content-center g-2">
            <div class="col-md-4">
                <input type="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-warning btn-custom w-100">Subscribe</button>
            </div>
        </form>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="footer text-center">
    <p>© 2026 Solar Management System | All Rights Reserved</p>
</footer>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Stats Counter JS -->
<script>
    const counters = document.querySelectorAll('[data-count]');
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-count');
            const count = +counter.innerText;
            const increment = target / 200;
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 10);
            } else {
                counter.innerText = target;
            }
        }
        updateCount();
    });
</script>

</body>
</html>
