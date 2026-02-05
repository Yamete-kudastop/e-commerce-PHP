<?php
// Début du fichier index.php
ob_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechShop - Your Tech Store</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* STYLE POUR FOOTER EN BAS */
        html, body {
            height: 100%;
            margin: 0;
        }
        
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .main-content {
            flex: 1;
            padding-bottom: 300px !important; /* AJOUTÉ ICI POUR ESPACE FOOTER */
        }
        
        .footer {
            margin-top: auto;
        }
        
        /* TES AUTRES STYLES RESTENT */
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
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 100px 0;
            margin-bottom: 60px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,186.7C384,213,480,235,576,213.3C672,192,768,128,864,122.7C960,117,1056,171,1152,197.3C1248,224,1344,224,1392,224L1440,224L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: center;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 30px;
        }
        
        /* Product Cards */
        .product-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .product-card .card-img-top {
            height: 200px;
            object-fit: cover;
            padding: 20px;
            background: linear-gradient(to bottom right, #f8fafc, #e2e8f0);
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--accent-color);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .product-price {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .product-stock {
            color: #28a745;
            font-weight: 500;
        }
        
        /* Buttons */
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
        
        .btn-outline-tech {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-outline-tech:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Features Section */
        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 1.8rem;
        }
        
        /* Navbar */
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
        
        /* Section Titles */
        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 40px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--primary-color), var(--accent-color));
            border-radius: 2px;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease forwards;
        }
    </style>
</head>
<body>

<!-- Wrap tout ton contenu dans une div -->
<div class="main-content">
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
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="items.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            <i class="bi bi-cart"></i> Cart
                            <span class="cart-badge badge bg-danger rounded-pill ms-1">0</span>
                        </a>
                    </li>
                </ul>
                
                <div class="d-flex ms-lg-3">
                    <a href="login.php" class="btn btn-outline-tech me-2">Login</a>
                    <a href="register.php" class="btn btn-tech">Register</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container hero-content animate-fade-in-up">
            <h1 class="hero-title">Welcome to TechShop</h1>
            <p class="hero-subtitle">This is a simple ecommerce website where you can find the latest tech products at the best prices. Quality, innovation, and satisfaction guaranteed.</p>
            <a href="items.php" class="btn btn-tech btn-lg">
                <i class="bi bi-arrow-right me-2"></i>Shop Now
            </a>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center section-title">Featured Products</h2>
            
            <div class="row g-4">
                <!-- iPhone 15 -->
                <div class="col-lg-4 col-md-6 animate-fade-in-up" style="animation-delay: 0.1s;">
                    <div class="product-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1695048133142-1a20484d2569?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                 class="card-img-top" alt="iPhone 15">
                            <span class="product-badge">New</span>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold">iPhone 15</h5>
                            <p class="card-text text-muted">Latest iPhone with A16 Bionic chip, Dynamic Island, and 48MP camera.</p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="product-price">999.99 €</span>
                                <span class="product-stock">
                                    <i class="bi bi-check-circle me-1"></i>In Stock: 10
                                </span>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="product.php?id=1" class="btn btn-outline-tech">
                                    <i class="bi bi-eye me-2"></i>View Details
                                </a>
                                <button class="btn btn-tech add-to-cart" data-id="1">
                                    <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Samsung Galaxy -->
                <div class="col-lg-4 col-md-6 animate-fade-in-up" style="animation-delay: 0.2s;">
                    <div class="product-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                 class="card-img-top" alt="Samsung Galaxy">
                            <span class="product-badge" style="background: #ff6b6b;">Popular</span>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold">Samsung Galaxy S23</h5>
                            <p class="card-text text-muted">Powerful Android smartphone with Snapdragon 8 Gen 2 and 200MP camera.</p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="product-price">799.99 €</span>
                                <span class="product-stock">
                                    <i class="bi bi-check-circle me-1"></i>In Stock: 15
                                </span>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="product.php?id=2" class="btn btn-outline-tech">
                                    <i class="bi bi-eye me-2"></i>View Details
                                </a>
                                <button class="btn btn-tech add-to-cart" data-id="2">
                                    <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Wireless Headphones -->
                <div class="col-lg-4 col-md-6 animate-fade-in-up" style="animation-delay: 0.3s;">
                    <div class="product-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                 class="card-img-top" alt="Wireless Headphones">
                            <span class="product-badge" style="background: #20c997;">Best Value</span>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold">Premium Wireless Headphones</h5>
                            <p class="card-text text-muted">Noise-cancelling wireless headphones with 30h battery life.</p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="product-price">199.99 €</span>
                                <span class="product-stock">
                                    <i class="bi bi-check-circle me-1"></i>In Stock: 20
                                </span>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="product.php?id=3" class="btn btn-outline-tech">
                                    <i class="bi bi-eye me-2"></i>View Details
                                </a>
                                <button class="btn btn-tech add-to-cart" data-id="3">
                                    <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="items.php" class="btn btn-outline-tech btn-lg">
                    <i class="bi bi-grid-3x3-gap me-2"></i>View All Products
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center section-title">Why Choose TechShop?</h2>
            
            <div class="row g-4">
                <div class="col-md-4 text-center animate-fade-in-up" style="animation-delay: 0.1s;">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4>Secure Shopping</h4>
                    <p class="text-muted">Your security is our priority. SSL encryption and secure payment processing.</p>
                </div>
                
                <div class="col-md-4 text-center animate-fade-in-up" style="animation-delay: 0.2s;">
                    <div class="feature-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h4>Fast Delivery</h4>
                    <p class="text-muted">Free shipping on orders over 100€. Delivery within 2-3 business days.</p>
                </div>
                
                <div class="col-md-4 text-center animate-fade-in-up" style="animation-delay: 0.3s;">
                    <div class="feature-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h4>24/7 Support</h4>
                    <p class="text-muted">Our customer support team is available 24/7 to help you with any questions.</p>
                </div>
            </div>
        </div>
    </section>
</div> <!-- Ferme .main-content -->

<!-- Footer -->
<?php include('../include/footer.php'); ?> <!-- MODIFICATION ICI -->

<!-- Custom JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add to cart functionality
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const productName = this.closest('.card-body').querySelector('.card-title').textContent;
            
            // Animation feedback
            this.innerHTML = '<i class="bi bi-check2 me-2"></i>Added!';
            this.classList.remove('btn-tech');
            this.classList.add('btn-success');
            
            setTimeout(() => {
                this.innerHTML = '<i class="bi bi-cart-plus me-2"></i>Add to Cart';
                this.classList.remove('btn-success');
                this.classList.add('btn-tech');
            }, 2000);
            
            // Update cart badge
            updateCartBadge();
            
            // Show notification
            showNotification(`${productName} added to cart!`);
        });
    });
    
    // Update cart badge
    function updateCartBadge() {
        const badge = document.querySelector('.cart-badge');
        if (badge) {
            let current = parseInt(badge.textContent) || 0;
            badge.textContent = current + 1;
            badge.style.display = 'inline-block';
        }
    }
    
    // Show notification
    function showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'position-fixed bottom-0 end-0 m-3 p-3 bg-success text-white rounded shadow-lg';
        notification.style.zIndex = '9999';
        notification.innerHTML = `
            <i class="bi bi-check-circle me-2"></i>
            ${message}
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
    
    // Animation on scroll
    const observerOptions = {
        threshold: 0.1
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe all animate elements
    document.querySelectorAll('.animate-fade-in-up').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});
</script>

</body>
</html>