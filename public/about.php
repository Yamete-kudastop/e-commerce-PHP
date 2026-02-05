<!-- public/about.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - TechShop</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* On reprend les mêmes styles que index.php */
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #4cc9f0;
            --dark-color: #212529;
            --light-color: #f8f9fa;
        }
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: #f8fafc;
            color: #333;
        }
        
        /* Hero Section About */
        .hero-about {
            background: linear-gradient(135deg, #3a0ca3, #7209b7);
            color: white;
            padding: 120px 0 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-about::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.05" d="M0,192L48,197.3C96,203,192,213,288,229.3C384,245,480,267,576,250.7C672,235,768,181,864,181.3C960,181,1056,235,1152,234.7C1248,235,1344,181,1392,154.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
        }
        
        .hero-about-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-about-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .hero-about-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* Section Styles */
        .section-padding {
            padding: 80px 0;
        }
        
        .about-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
            height: 100%;
        }
        
        .about-card:hover {
            transform: translateY(-5px);
        }
        
        .about-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: white;
            font-size: 2rem;
        }
        
        /* Team Section */
        .team-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .team-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-top: -75px;
        }
        
        /* Timeline */
        .timeline {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 100%;
            background: var(--primary-color);
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 50px;
        }
        
        .timeline-content {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            width: 45%;
        }
        
        .timeline-item:nth-child(odd) .timeline-content {
            margin-left: auto;
        }
        
        .timeline-item:nth-child(even) .timeline-content {
            margin-right: auto;
        }
        
        .timeline-dot {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 20px;
            background: var(--primary-color);
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 0 0 3px var(--primary-color);
        }
        
        /* Stats */
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-color);
            display: block;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: #666;
        }
        
        /* Navbar (identique à index.php) */
        .navbar-tech {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
        }
        
        .btn-tech {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-tech:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        /* Footer spacing */
        .content-wrapper {
            min-height: calc(100vh - 400px);
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-tech sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-cpu me-2"></i>TechShop
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="items.php">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="cart.php">
                        <i class="bi bi-cart"></i> Cart
                        <span class="cart-badge badge bg-danger rounded-pill ms-1">0</span>
                    </a>
                </li>
            </ul>
            
            <div class="d-flex ms-lg-3">
                <a href="login.php" class="btn btn-outline-primary me-2">Login</a>
                <a href="register.php" class="btn btn-primary">Register</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-about">
    <div class="container hero-about-content">
        <h1 class="hero-about-title">About TechShop</h1>
        <p class="hero-about-subtitle">
            This project was made by students passionate about technology, innovation, and e-commerce.
            We believe in making cutting-edge technology accessible to everyone.
        </p>
    </div>
</section>

<!-- Our Story -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h2 class="mb-4">Our Story</h2>
                <p class="lead mb-4">
                    Founded in 2024 by a group of computer science students, TechShop started as a university project 
                    and quickly evolved into a passion-driven e-commerce platform.
                </p>
                <p class="mb-4">
                    We noticed that many tech products were either too expensive or lacked proper customer support. 
                    Our mission became clear: create an online store that offers high-quality tech products at 
                    reasonable prices, backed by exceptional customer service.
                </p>
                <p>
                    Today, TechShop serves thousands of customers across Europe, offering everything from smartphones 
                    and laptops to smart home devices and accessories.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="about-card">
                    <div class="about-icon">
                        <i class="bi bi-rocket-takeoff"></i>
                    </div>
                    <h3 class="text-center mb-3">Our Mission</h3>
                    <p class="text-center">
                        To democratize access to technology by providing affordable, high-quality products 
                        with transparent pricing and outstanding customer support.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Timeline -->
<section class="section-padding bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Our Journey</h2>
        
        <div class="timeline">
            <!-- 2024 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h4>2024 - The Beginning</h4>
                    <p>TechShop is founded as a university project by 5 computer science students.</p>
                    <span class="badge bg-primary">Startup</span>
                </div>
            </div>
            
            <!-- 2025 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h4>2025 - First 1000 Customers</h4>
                    <p>We reach our first major milestone: 1000 satisfied customers and expand our product range.</p>
                    <span class="badge bg-success">Growth</span>
                </div>
            </div>
            
            <!-- 2026 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <h4>2026 - European Expansion</h4>
                    <p>TechShop starts shipping to all European countries and launches a mobile app.</p>
                    <span class="badge bg-info">Expansion</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="section-padding">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4">
                <span class="stat-number">5,000+</span>
                <span class="stat-label">Happy Customers</span>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <span class="stat-number">200+</span>
                <span class="stat-label">Products</span>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <span class="stat-number">24/7</span>
                <span class="stat-label">Support</span>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <span class="stat-number">15</span>
                <span class="stat-label">Countries</span>
            </div>
        </div>
    </div>
</section>

<!-- Team -->
<section class="section-padding bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Meet Our Team</h2>
        
        <div class="row g-4">
            <!-- Team Member 1 -->
            <div class="col-md-4">
                <div class="team-card p-4">
                    <img src="https://media.licdn.com/dms/image/v2/D4E03AQFZX4IL_HusyQ/profile-displayphoto-scale_400_400/B4EZnWH1f_IIAg-/0/1760234003475?e=1772064000&v=beta&t=8LJigF6wY9LdKNp8XwCoVyVFtbjmhnu155ssBFg6K8o" 
                         class="team-img mb-3" alt="Theo Veret">
                    <h4>Theo Veret</h4>
                    <p class="text-muted">CEO & COFounder</p>
                    <p>Computer Science graduate passionate about IT.</p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-primary me-3"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-primary me-3"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-primary"><i class="bi bi-github"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 2 -->
            <div class="col-md-4">
                <div class="team-card p-4">
                    <img src="https://media.licdn.com/dms/image/v2/D4E03AQG07F-A7vRlgw/profile-displayphoto-shrink_400_400/profile-displayphoto-shrink_400_400/0/1664975587079?e=1772064000&v=beta&t=HNOqmupj3AAKBzioVqczIFROdPm28BMz2AgjtRdXNc0" 
                         class="team-img mb-3" alt="Jon-André Siong">
                    <h4>Jon-André Siong
                    </h4>
                    <p class="text-muted">Head of Product and CEO & COFounder</p>
                    <p>Computer Science graduate passionate about IT.</p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-primary me-3"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-primary me-3"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-primary"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 3 -->
            <div class="col-md-4">
                <div class="team-card p-4">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/1/13/ChatGPT-Logo.png" 
                         class="team-img mb-3" alt="Chat GPT">
                    <h4>Chat GPT</h4>
                    <p class="text-muted">THE GOAT</p>
                    <p>Full-stack developer with 8+ years of experience in e-commerce platforms.</p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-primary me-3"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-primary me-3"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-primary"><i class="bi bi-github"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="section-padding">
    <div class="container">
        <h2 class="text-center mb-5">Our Values</h2>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="about-card text-center">
                    <div class="about-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4>Trust & Transparency</h4>
                    <p>No hidden fees, honest product descriptions, and clear pricing.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="about-card text-center">
                    <div class="about-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h4>Customer First</h4>
                    <p>Your satisfaction is our priority. 30-day return policy on all products.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="about-card text-center">
                    <div class="about-icon">
                        <i class="bi bi-lightbulb"></i>
                    </div>
                    <h4>Innovation</h4>
                    <p>Constantly updating our catalog with the latest tech innovations.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
    <div class="container text-center text-white">
        <h2 class="mb-4">Ready to Experience TechShop?</h2>
        <p class="mb-4 lead">Join thousands of satisfied customers who trust us for their tech needs.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="items.php" class="btn btn-light btn-lg">
                <i class="bi bi-cart me-2"></i>Shop Now
            </a>
            <a href="contact.php" class="btn btn-outline-light btn-lg">
                <i class="bi bi-chat-dots me-2"></i>Contact Us
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<?php include('../include/footer.php'); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation for stats counter
    const stats = document.querySelectorAll('.stat-number');
    
    stats.forEach(stat => {
        const target = parseInt(stat.textContent);
        let current = 0;
        const increment = target / 50;
        
        const updateCounter = () => {
            if (current < target) {
                current += increment;
                stat.textContent = Math.ceil(current) + (stat.textContent.includes('+') ? '+' : '');
                setTimeout(updateCounter, 30);
            } else {
                stat.textContent = target + (stat.textContent.includes('+') ? '+' : '');
            }
        };
        
        // Start counter when in viewport
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                updateCounter();
                observer.unobserve(stat);
            }
        });
        
        observer.observe(stat);
    });
    
    // Team card hover effect
    document.querySelectorAll('.team-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>

</body>
</html>