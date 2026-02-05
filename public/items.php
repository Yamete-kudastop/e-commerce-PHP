<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - TechShop</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Notre CSS personnalisé -->
    <link rel="stylesheet" href="../assets/style.css">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Header styles */
        .header-tech {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-tech a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: 500;
            transition: color 0.3s;
            cursor: pointer;
        }
        
        .header-tech a:hover {
            color: #4cc9f0;
            transform: translateY(-1px);
        }
        
        /* Footer styles */
        .footer-tech {
            background: #212529;
            color: white;
            padding: 40px 0 20px;
            margin-top: 50px;
        }
        
        .footer-tech a {
            color: #adb5bd;
            text-decoration: none;
            transition: color 0.3s;
            cursor: pointer;
        }
        
        .footer-tech a:hover {
            color: white;
            padding-left: 5px;
        }
        
        /* Product Card */
        .product-card {
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
            cursor: pointer;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
            border-color: #4361ee;
        }
        
        /* Clickable elements */
        .clickable {
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .clickable:hover {
            opacity: 0.8;
            transform: scale(1.02);
        }
        
        .btn-clickable {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-clickable:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* Notification */
        .notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 9999;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        /* Quick View Modal */
        .modal-product-img {
            max-height: 300px;
            object-fit: contain;
        }
        
        /* Pagination active */
        .page-item.active .page-link {
            background: #4361ee;
            border-color: #4361ee;
        }
        
        /* Cart badge animation */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        .cart-pulse {
            animation: pulse 0.5s ease;
        }
        
        /* Search highlight */
        .highlight {
            background-color: #fff3cd;
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: bold;
        }
        
        /* No results message */
        .no-results {
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Boutons panier désactivés */
        .btn.disabled {
            opacity: 0.6;
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="header-tech">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <a href="../public/index.php" class="clickable" style="font-size: 24px; font-weight: bold;">
                    <i class="bi bi-cpu me-2"></i>TechShop
                </a>
            </div>
            <div class="d-flex align-items-center">
                <a href="../public/index.php" class="clickable">Home</a>
                <a href="../public/items.php" class="clickable" style="font-weight: bold; color: #4cc9f0;">Products</a>
                <a href="../public/about.php" class="clickable">About</a>
                
                <!-- Cart with counter -->
                <div class="dropdown ms-4">
                    <a href="#" class="clickable position-relative dropdown-toggle" data-bs-toggle="dropdown" id="cartDropdown">
                        <i class="bi bi-cart3 fs-5"></i>
                        <span id="cartBadge" class="badge bg-danger rounded-pill" style="position: absolute; top: -8px; right: -8px; font-size: 0.7rem; padding: 2px 6px; display: none;">0</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end p-3" style="min-width: 300px;">
                        <h6 class="dropdown-header">Your Cart</h6>
                        <div id="cartItems">
                            <p class="text-muted text-center mb-2">Your cart is empty</p>
                        </div>
                        <div class="dropdown-divider"></div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total:</span>
                            <strong id="cartTotal">0.00 €</strong>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="cart.php" class="btn btn-primary btn-sm" id="viewCartBtn">View Cart</a>
                            <a href="cart.php" class="btn btn-success btn-sm" id="checkoutBtn">Checkout</a>
                        </div>
                    </div>
                </div>
                
                <a href="#" class="ms-3 btn btn-outline-light btn-sm clickable" id="loginBtn">
                    <i class="bi bi-person me-1"></i>Login
                </a>
            </div>
        </div>
    </div>
</header>

<!-- QUICK VIEW MODAL (caché par défaut) -->
<div class="modal fade" id="quickViewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalTitle">Product Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <img id="productModalImage" src="" class="img-fluid rounded modal-product-img" alt="">
                    </div>
                    <div class="col-md-6">
                        <h4 id="productModalName"></h4>
                        <div class="mb-3">
                            <span class="h3 text-primary fw-bold" id="productModalPrice"></span>
                            <del class="text-muted ms-2" id="productModalOldPrice"></del>
                        </div>
                        <div class="mb-3">
                            <span class="badge" id="productModalStock"></span>
                            <span class="text-warning ms-3" id="productModalRating"></span>
                        </div>
                        <p id="productModalDescription" class="text-muted"></p>
                        
                        <div class="mb-3">
                            <label class="form-label">Quantity:</label>
                            <div class="input-group" style="max-width: 150px;">
                                <button class="btn btn-outline-secondary" type="button" id="decreaseQty">-</button>
                                <input type="number" class="form-control text-center" value="1" min="1" max="10" id="productQty">
                                <button class="btn btn-outline-secondary" type="button" id="increaseQty">+</button>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary btn-lg" id="modalAddToCart">
                                <i class="bi bi-cart-plus me-2"></i>Add to Cart
                            </button>
                            <button class="btn btn-outline-primary">
                                <i class="bi bi-heart me-2"></i>Add to Wishlist
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CONTENU PRINCIPAL -->
<div class="main-content">
    <!-- Hero Products -->
    <section class="py-5" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3 clickable" id="heroTitle">Our Electronic Products</h1>
            <p class="lead text-muted mb-4">Discover our wide range of tech products. From smartphones to accessories, we have everything you need.</p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-lg" id="searchInput" placeholder="Search products...">
                        <button class="btn btn-primary btn-lg clickable" type="button" id="searchButton">
                            <i class="bi bi-search"></i> Search
                        </button>
                        <button class="btn btn-outline-secondary btn-lg clickable" type="button" id="clearSearch" style="display: none;">
                            <i class="bi bi-x-circle"></i> Clear
                        </button>
                    </div>
                    <div id="searchResultsInfo" class="mt-3" style="display: none;"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filters & Sorting -->
    <section class="py-4 bg-white border-bottom">
        <div class="container">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-outline-primary active clickable filter-btn" data-filter="all">All Products</button>
                        <button class="btn btn-outline-primary clickable filter-btn" data-filter="smartphone">
                            <i class="bi bi-phone me-1"></i>Smartphones
                        </button>
                        <button class="btn btn-outline-primary clickable filter-btn" data-filter="laptop">
                            <i class="bi bi-laptop me-1"></i>Laptops
                        </button>
                        <button class="btn btn-outline-primary clickable filter-btn" data-filter="tablet">
                            <i class="bi bi-tablet me-1"></i>Tablets
                        </button>
                        <button class="btn btn-outline-primary clickable filter-btn" data-filter="audio">
                            <i class="bi bi-headphones me-1"></i>Audio
                        </button>
                        <button class="btn btn-outline-primary clickable filter-btn" data-filter="gaming">
                            <i class="bi bi-controller me-1"></i>Gaming
                        </button>
                        <button class="btn btn-outline-primary clickable filter-btn" data-filter="accessory">
                            <i class="bi bi-watch me-1"></i>Accessories
                        </button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <select class="form-select clickable" id="sortProducts">
                            <option value="default">Sort by: Featured</option>
                            <option value="price-low">Price: Low to High</option>
                            <option value="price-high">Price: High to Low</option>
                            <option value="name">Name: A to Z</option>
                            <option value="newest">Newest First</option>
                            <option value="rating">Highest Rated</option>
                        </select>
                        <button class="btn btn-outline-secondary clickable" id="gridView">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </button>
                        <button class="btn btn-outline-secondary clickable" id="listView">
                            <i class="bi bi-list"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4" id="productsGrid">
                <!-- Produits seront générés par JavaScript -->
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation" class="mt-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item">
                        <a class="page-link clickable" href="#" id="prevPage">Previous</a>
                    </li>
                    <li class="page-item active"><a class="page-link clickable page-link-btn" href="#" data-page="1">1</a></li>
                    <li class="page-item"><a class="page-link clickable page-link-btn" href="#" data-page="2">2</a></li>
                    <li class="page-item"><a class="page-link clickable page-link-btn" href="#" data-page="3">3</a></li>
                    <li class="page-item">
                        <a class="page-link clickable" href="#" id="nextPage">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h3 class="mb-3 clickable" id="newsletterTitle">Stay Updated</h3>
            <p class="text-muted mb-4">Subscribe to our newsletter for the latest deals and product announcements.</p>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="email" class="form-control" id="newsletterEmail" placeholder="Your email address">
                        <button class="btn btn-primary clickable" type="button" onclick="subscribeNewsletter()">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- FOOTER -->
<footer class="footer-tech">
    <div class="container">
        <div class="row py-4">
            <div class="col-md-4">
                <h5 class="clickable" onclick="scrollToTop()"><i class="bi bi-cpu text-primary me-2"></i>TechShop</h5>
                <p class="text-light">Your favorite high-tech store since 2024.</p>
                <div class="mt-3">
                    <a href="#" class="me-3 clickable"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="me-3 clickable"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="me-3 clickable"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="clickable"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="../public/index.php" class="clickable">Home</a></li>
                    <li><a href="../public/items.php" class="clickable">Products</a></li>
                    <li><a href="../public/about.php" class="clickable">About Us</a></li>
                    <li><a href="../public/contact.php" class="clickable">Contact</a></li>
                    <li><a href="#" class="clickable" data-bs-toggle="modal" data-bs-target="#shippingModal">Shipping Info</a></li>
                    <li><a href="#" class="clickable" data-bs-toggle="modal" data-bs-target="#returnsModal">Returns Policy</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Contact Info</h5>
                <p class="mb-2"><i class="bi bi-geo-alt me-2"></i>123 Tech Street, Paris</p>
                <p class="mb-2"><i class="bi bi-telephone me-2"></i>+33 1 23 45 67 89</p>
                <p class="mb-0"><i class="bi bi-envelope me-2"></i>contact@techshop.fr</p>
                <button class="btn btn-outline-light btn-sm mt-3 clickable" onclick="openContactForm()">
                    <i class="bi bi-chat-left-text me-1"></i>Live Chat
                </button>
            </div>
        </div>
        <div class="text-center pt-3 border-top border-secondary">
            <p class="text-light mb-0">&copy; 2024 TechShop. All rights reserved. | 
                <a href="#" class="clickable" data-bs-toggle="modal" data-bs-target="#privacyModal">Privacy Policy</a> | 
                <a href="#" class="clickable" data-bs-toggle="modal" data-bs-target="#termsModal">Terms of Service</a>
            </p>
        </div>
    </div>
</footer>

<!-- Modal for Policies (simples) -->
<div class="modal fade" id="privacyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Privacy Policy</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>We value your privacy. Your data is secure with us.</p>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Main JavaScript -->
<script>
// ==================== DONNÉES DES PRODUITS ====================
const products = [
    {
        id: 1,
        name: "iPhone 15 Pro",
        category: "smartphone",
        price: 999.99,
        oldPrice: 1199.99,
        rating: 4.8,
        stock: "In Stock",
        description: "A17 Pro chip, Titanium design, 48MP camera with 5x optical zoom",
        image: "https://images.unsplash.com/photo-1695048133142-1a20484d2569?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "New",
        badgeColor: "primary"
    },
    {
        id: 2,
        name: "Samsung Galaxy S23 Ultra",
        category: "smartphone",
        price: 849.99,
        rating: 4.7,
        stock: "In Stock",
        description: "200MP camera, S Pen, Snapdragon 8 Gen 2, 8K video recording",
        image: "https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "Best Seller",
        badgeColor: "danger"
    },
    {
        id: 3,
        name: "MacBook Pro 16\" M2 Max",
        category: "laptop",
        price: 1999.99,
        rating: 4.9,
        stock: "Low Stock",
        description: "M2 Max chip, 32GB RAM, 1TB SSD, Liquid Retina XDR display",
        image: "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "Pro",
        badgeColor: "success"
    },
    {
        id: 4,
        name: "Sony WH-1000XM5",
        category: "audio",
        price: 349.99,
        rating: 4.8,
        stock: "In Stock",
        description: "Industry-leading noise cancellation, 30h battery life, Hi-Res Audio",
        image: "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "Noise Cancelling",
        badgeColor: "info"
    },
    {
        id: 5,
        name: "iPad Pro 12.9\" M2",
        category: "tablet",
        price: 1099.99,
        rating: 4.7,
        stock: "In Stock",
        description: "M2 chip, Liquid Retina XDR, 5G compatible, Magic Keyboard support",
        image: "https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "M2 Chip",
        badgeColor: "primary"
    },
    {
        id: 6,
        name: "Apple Watch Ultra 2",
        category: "accessory",
        price: 799.99,
        rating: 4.6,
        stock: "In Stock",
        description: "49mm Titanium case, Depth gauge, Dual-frequency GPS, 36h battery",
        image: "https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "Ultra",
        badgeColor: "dark"
    },
    {
        id: 7,
        name: "ASUS ROG Zephyrus G14",
        category: "gaming",
        price: 1799.99,
        rating: 4.8,
        stock: "In Stock",
        description: "RTX 4090, Ryzen 9 7940HS, 32GB RAM, 2TB SSD, 14\" 165Hz display",
        image: "https://images.unsplash.com/photo-1603302576837-37561b2e2302?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "RTX 4090",
        badgeColor: "danger"
    },
    {
        id: 8,
        name: "AirPods Pro 2",
        category: "audio",
        price: 249.99,
        rating: 4.5,
        stock: "In Stock",
        description: "Active Noise Cancellation, Spatial Audio, MagSafe charging case",
        image: "https://images.unsplash.com/photo-1590658165737-15a047b8b5e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "H2 Chip",
        badgeColor: "primary"
    },
    {
        id: 9,
        name: "DJI Mini 4 Pro Drone",
        category: "accessory",
        price: 899.99,
        rating: 4.9,
        stock: "In Stock",
        description: "4K/60fps video, 34min flight time, 249g, 360° obstacle sensing",
        image: "https://images.unsplash.com/photo-1473968512647-3e447244af8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "4K",
        badgeColor: "success"
    },
    {
        id: 10,
        name: "Samsung 65\" QLED 4K TV",
        category: "home",
        price: 1299.99,
        rating: 4.7,
        stock: "In Stock",
        description: "Quantum HDR, Smart TV with Alexa/Google Assistant, 120Hz refresh",
        image: "https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "QLED",
        badgeColor: "info"
    },
    {
        id: 11,
        name: "Nintendo Switch OLED",
        category: "gaming",
        price: 349.99,
        rating: 4.8,
        stock: "In Stock",
        description: "7-inch OLED screen, 64GB storage, Dock with wired LAN port",
        image: "https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "OLED",
        badgeColor: "primary"
    },
    {
        id: 12,
        name: "Logitech MX Master 3S",
        category: "accessory",
        price: 99.99,
        rating: 4.6,
        stock: "In Stock",
        description: "8K DPI sensor, 70 days battery, Flow cross-computer control",
        image: "https://images.unsplash.com/photo-1527814050087-3793815479db?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "Wireless",
        badgeColor: "dark"
    },
    {
        id: 13,
        name: "GoPro HERO12 Black",
        category: "accessory",
        price: 399.99,
        rating: 4.7,
        stock: "In Stock",
        description: "5.3K60 video, HyperSmooth 6.0, 27MP photos, Waterproof to 10m",
        image: "https://images.unsplash.com/photo-1516035069371-29a1b244cc32?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "5.3K",
        badgeColor: "danger"
    },
    {
        id: 14,
        name: "PlayStation 5 Digital Edition",
        category: "gaming",
        price: 399.99,
        rating: 4.8,
        stock: "In Stock",
        description: "825GB SSD, 4K/120fps gaming, Ray tracing, DualSense controller",
        image: "https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "Digital",
        badgeColor: "primary"
    },
    {
        id: 15,
        name: "Xbox Series X",
        category: "gaming",
        price: 499.99,
        rating: 4.7,
        stock: "Low Stock",
        description: "1TB SSD, 4K/120fps, Ray tracing, Backward compatibility",
        image: "https://images.unsplash.com/photo-1621259182978-fbf83232d62c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "4K Gaming",
        badgeColor: "success"
    },
    {
        id: 16,
        name: "Meta Quest 3",
        category: "gaming",
        price: 549.99,
        rating: 4.6,
        stock: "In Stock",
        description: "Mixed reality, 128GB, Snapdragon XR2 Gen 2, Touch Plus controllers",
        image: "https://images.unsplash.com/photo-1633265486064-086b219458ec?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "VR",
        badgeColor: "info"
    },
    {
        id: 17,
        name: "Google Pixel 8 Pro",
        category: "smartphone",
        price: 899.99,
        rating: 4.5,
        stock: "In Stock",
        description: "Tensor G3 chip, 50MP camera, 7 years of updates, Magic Editor",
        image: "https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "AI Powered",
        badgeColor: "success"
    },
    {
        id: 18,
        name: "Dell XPS 13 Plus",
        category: "laptop",
        price: 1499.99,
        rating: 4.7,
        stock: "In Stock",
        description: "13th Gen Intel i7, 16GB RAM, 1TB SSD, 13.4\" 4K+ touch display",
        image: "https://images.unsplash.com/photo-1496181133206-80ce9b88a853?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "Ultrabook",
        badgeColor: "dark"
    },
    {
        id: 19,
        name: "Samsung Galaxy Tab S9 Ultra",
        category: "tablet",
        price: 1199.99,
        rating: 4.8,
        stock: "In Stock",
        description: "14.6\" AMOLED, Snapdragon 8 Gen 2, S Pen included, 5G",
        image: "https://images.unsplash.com/photo-1546054452-c5f0d8234f8a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "AMOLED",
        badgeColor: "info"
    },
    {
        id: 20,
        name: "Bose QuietComfort Ultra",
        category: "audio",
        price: 429.99,
        rating: 4.8,
        stock: "In Stock",
        description: "Immersive Audio, World-class noise cancellation, 24h battery",
        image: "https://images.unsplash.com/photo-1484704849700-f032a568e944?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "Immersive Audio",
        badgeColor: "warning"
    },
    {
        id: 21,
        name: "LG UltraGear OLED Monitor",
        category: "accessory",
        price: 899.99,
        rating: 4.9,
        stock: "In Stock",
        description: "45\" OLED, 240Hz, 0.03ms response, NVIDIA G-Sync",
        image: "https://images.unsplash.com/photo-1593640408182-31c70c8268f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "OLED 240Hz",
        badgeColor: "danger"
    },
    {
        id: 22,
        name: "Razer Blade 15",
        category: "gaming",
        price: 2299.99,
        rating: 4.7,
        stock: "Low Stock",
        description: "RTX 4070, Intel i9-13950HX, 32GB RAM, 1TB SSD, 15.6\" QHD 240Hz",
        image: "https://images.unsplash.com/photo-1600003263720-95b45a4035d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "Gaming",
        badgeColor: "success"
    },
    {
        id: 23,
        name: "Apple Mac Mini M2 Pro",
        category: "computer",
        price: 1299.99,
        rating: 4.8,
        stock: "In Stock",
        description: "M2 Pro chip, 16GB RAM, 512GB SSD, ProRes acceleration",
        image: "https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "M2 Pro",
        badgeColor: "primary"
    },
    {
        id: 24,
        name: "Sonos Era 300",
        category: "audio",
        price: 449.99,
        rating: 4.6,
        stock: "In Stock",
        description: "Spatial Audio, 6 drivers, Trueplay tuning, Voice control",
        image: "https://images.unsplash.com/photo-1546435770-a3e426bf472b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "Spatial Audio",
        badgeColor: "info"
    },
    {
        id: 25,
        name: "Garmin Fenix 7X",
        category: "accessory",
        price: 799.99,
        rating: 4.7,
        stock: "In Stock",
        description: "Solar charging, Multi-band GPS, 28 days battery, Topo maps",
        image: "https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "Solar",
        badgeColor: "warning"
    },
    {
        id: 26,
        name: "Microsoft Surface Laptop Studio",
        category: "laptop",
        price: 1899.99,
        rating: 4.6,
        stock: "In Stock",
        description: "14.4\" touchscreen, Intel i7, RTX 4050, Convertible design",
        image: "https://images.unsplash.com/photo-1499951360447-b19be8fe80f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "Convertible",
        badgeColor: "dark"
    },
    {
        id: 27,
        name: "Canon EOS R6 Mark II",
        category: "camera",
        price: 2499.99,
        rating: 4.9,
        stock: "In Stock",
        description: "24.2MP, 40fps continuous shooting, 6K RAW video, IBIS",
        image: "https://images.unsplash.com/photo-1516035069371-29a1b244cc32?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "6K Video",
        badgeColor: "danger"
    },
    {
        id: 28,
        name: "Steam Deck OLED",
        category: "gaming",
        price: 549.99,
        rating: 4.8,
        stock: "In Stock",
        description: "7.4\" OLED, 90Hz, 512GB, AMD APU, Handheld PC gaming",
        image: "https://images.unsplash.com/photo-1552820728-8b83bb6b773f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        badge: "OLED 90Hz",
        badgeColor: "primary"
    }
];

// ==================== VARIABLES GLOBALES ====================
let cart = [];
let currentPage = 1;
const productsPerPage = 8;
let currentFilter = 'all';
let currentSort = 'default';
let currentSearchTerm = '';
let searchResults = [];

// ==================== INITIALISATION ====================
document.addEventListener('DOMContentLoaded', function() {
    renderProducts();
    setupEventListeners();
    loadCartFromStorage();
});

// ==================== RENDU DES PRODUITS ====================
function renderProducts() {
    const grid = document.getElementById('productsGrid');
    grid.innerHTML = '';
    
    // Déterminer quels produits afficher
    let productsToDisplay = products;
    
    // Si on a une recherche active
    if (currentSearchTerm) {
        productsToDisplay = searchResults;
        document.getElementById('searchResultsInfo').style.display = 'block';
        document.getElementById('searchResultsInfo').innerHTML = `
            Showing ${productsToDisplay.length} results for "<strong>${currentSearchTerm}</strong>"
            <button class="btn btn-sm btn-outline-secondary ms-3" onclick="clearSearch()">
                <i class="bi bi-x"></i> Clear search
            </button>
        `;
        document.getElementById('clearSearch').style.display = 'inline-block';
    } else {
        document.getElementById('searchResultsInfo').style.display = 'none';
        document.getElementById('clearSearch').style.display = 'none';
        
        // Appliquer le filtre normal
        if (currentFilter !== 'all') {
            productsToDisplay = products.filter(p => p.category === currentFilter);
        }
    }
    
    // Trier les produits
    productsToDisplay = sortProducts(productsToDisplay, currentSort);
    
    // Vérifier si aucun produit
    if (productsToDisplay.length === 0) {
        grid.innerHTML = `
            <div class="col-12 no-results">
                <div class="text-center py-5">
                    <i class="bi bi-search display-1 text-muted"></i>
                    <h4 class="mt-3">No products found</h4>
                    <p class="text-muted">
                        ${currentSearchTerm ? `No results for "${currentSearchTerm}"` : 'Try selecting a different category'}
                    </p>
                    <button class="btn btn-primary mt-3" onclick="clearSearch()">
                        <i class="bi bi-arrow-left me-2"></i>Show All Products
                    </button>
                </div>
            </div>
        `;
        updatePagination(0);
        return;
    }
    
    // Pagination
    const startIndex = (currentPage - 1) * productsPerPage;
    const endIndex = startIndex + productsPerPage;
    const pageProducts = productsToDisplay.slice(startIndex, endIndex);
    
    // Générer le HTML pour chaque produit
    pageProducts.forEach(product => {
        const name = highlightSearchTerm(product.name, currentSearchTerm);
        const description = highlightSearchTerm(product.description.substring(0, 80) + '...', currentSearchTerm);
        
        const productHTML = `
            <div class="col-xl-3 col-lg-4 col-md-6 product-item" data-category="${product.category}" data-id="${product.id}">
                <div class="card product-card h-100 border-0 shadow-sm clickable" onclick="quickView(${product.id})">
                    <div class="position-relative overflow-hidden" style="background: #f8f9fa; padding: 20px;">
                        <img src="${product.image}" 
                             class="card-img-top" alt="${product.name}" style="height: 180px; object-fit: contain;">
                        ${product.badge ? `<span class="badge bg-${product.badgeColor} position-absolute top-0 start-0 m-2">${product.badge}</span>` : ''}
                        ${product.oldPrice ? `<span class="badge bg-danger position-absolute top-0 end-0 m-2">-${Math.round((1 - product.price/product.oldPrice) * 100)}%</span>` : ''}
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title fw-bold mb-0">${name}</h5>
                            <span class="badge ${product.stock === 'In Stock' ? 'bg-success' : 'bg-warning text-dark'}">${product.stock}</span>
                        </div>
                        <p class="card-text text-muted small mb-3">${description}</p>
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="h4 text-primary fw-bold">${product.price.toFixed(2)} €</span>
                                ${product.oldPrice ? `<del class="text-muted small ms-2">${product.oldPrice.toFixed(2)} €</del>` : ''}
                            </div>
                            <span class="text-warning">
                                <i class="bi bi-star-fill"></i> ${product.rating}
                            </span>
                        </div>
                        
                        <div class="d-grid gap-2 mt-auto">
                            <button class="btn btn-outline-primary btn-sm clickable" onclick="event.stopPropagation(); quickView(${product.id})">
                                <i class="bi bi-eye me-1"></i>Quick View
                            </button>
                            <button class="btn btn-primary clickable btn-clickable" onclick="event.stopPropagation(); addToCart(${product.id})">
                                <i class="bi bi-cart-plus me-1"></i>Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        grid.innerHTML += productHTML;
    });
    
    updatePagination(productsToDisplay.length);
}

// ==================== FONCTION DE RECHERCHE ====================
function performSearch() {
    const searchInput = document.getElementById('searchInput');
    currentSearchTerm = searchInput.value.trim().toLowerCase();
    
    if (!currentSearchTerm) {
        clearSearch();
        return;
    }
    
    // Filtrer les produits selon le terme de recherche
    searchResults = products.filter(product => 
        product.name.toLowerCase().includes(currentSearchTerm) || 
        product.description.toLowerCase().includes(currentSearchTerm) ||
        product.category.toLowerCase().includes(currentSearchTerm)
    );
    
    // Réinitialiser la pagination
    currentPage = 1;
    
    // Mettre à jour l'affichage
    renderProducts();
    
    // Afficher le bouton Clear
    document.getElementById('clearSearch').style.display = 'inline-block';
}

function clearSearch() {
    document.getElementById('searchInput').value = '';
    currentSearchTerm = '';
    searchResults = [];
    currentPage = 1;
    renderProducts();
}

function highlightSearchTerm(text, term) {
    if (!term) return text;
    
    const regex = new RegExp(`(${term})`, 'gi');
    return text.replace(regex, '<span class="highlight">$1</span>');
}

// ==================== TRI DES PRODUITS ====================
function sortProducts(productsArray, sortType) {
    const sorted = [...productsArray];
    
    switch(sortType) {
        case 'price-low':
            return sorted.sort((a, b) => a.price - b.price);
        case 'price-high':
            return sorted.sort((a, b) => b.price - a.price);
        case 'name':
            return sorted.sort((a, b) => a.name.localeCompare(b.name));
        case 'newest':
            return sorted.sort((a, b) => b.id - a.id);
        case 'rating':
            return sorted.sort((a, b) => b.rating - a.rating);
        default:
            return sorted;
    }
}

// ==================== PAGINATION ====================
function updatePagination(totalProducts) {
    const totalPages = Math.ceil(totalProducts / productsPerPage);
    const pagination = document.querySelector('.pagination');
    
    // Masquer les pages au-delà de 3
    document.querySelectorAll('.page-link-btn').forEach((link, index) => {
        const pageNum = index + 1;
        if (pageNum <= totalPages && pageNum <= 3) {
            link.parentElement.style.display = 'block';
            link.textContent = pageNum;
            link.dataset.page = pageNum;
            
            if (pageNum === currentPage) {
                link.parentElement.classList.add('active');
            } else {
                link.parentElement.classList.remove('active');
            }
        } else {
            link.parentElement.style.display = 'none';
        }
    });
    
    // Gérer les boutons Previous/Next
    document.getElementById('prevPage').parentElement.classList.toggle('disabled', currentPage === 1);
    document.getElementById('nextPage').parentElement.classList.toggle('disabled', currentPage === totalPages || currentPage >= 3);
}

// ==================== QUICK VIEW MODAL ====================
function quickView(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    
    const modal = new bootstrap.Modal(document.getElementById('quickViewModal'));
    
    // Remplir les données du modal
    document.getElementById('productModalTitle').textContent = product.name;
    document.getElementById('productModalImage').src = product.image;
    document.getElementById('productModalName').textContent = product.name;
    document.getElementById('productModalPrice').textContent = `${product.price.toFixed(2)} €`;
    document.getElementById('productModalOldPrice').textContent = product.oldPrice ? `${product.oldPrice.toFixed(2)} €` : '';
    document.getElementById('productModalStock').textContent = product.stock;
    document.getElementById('productModalStock').className = `badge ${product.stock === 'In Stock' ? 'bg-success' : 'bg-warning text-dark'}`;
    document.getElementById('productModalRating').innerHTML = `<i class="bi bi-star-fill"></i> ${product.rating}`;
    document.getElementById('productModalDescription').textContent = product.description;
    
    // Gérer le bouton Add to Cart du modal
    document.getElementById('modalAddToCart').onclick = () => {
        const quantity = parseInt(document.getElementById('productQty').value);
        addToCart(productId, quantity);
        modal.hide();
    };
    
    modal.show();
}

// ==================== PANIER ====================
function addToCart(productId, quantity = 1) {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += quantity;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: product.price,
            image: product.image,
            quantity: quantity
        });
    }
    
    updateCart();
    saveCartToStorage();
    showNotification(`${product.name} added to cart!`);
}

function updateCart() {
    const cartBadge = document.getElementById('cartBadge');
    const cartTotal = document.getElementById('cartTotal');
    const cartItems = document.getElementById('cartItems');
    
    // Calculer le total
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    
    // Mettre à jour le badge
    cartBadge.textContent = totalItems;
    cartBadge.style.display = totalItems > 0 ? 'inline-block' : 'none';
    cartBadge.classList.add('cart-pulse');
    setTimeout(() => cartBadge.classList.remove('cart-pulse'), 500);
    
    // Mettre à jour le total
    cartTotal.textContent = `${totalPrice.toFixed(2)} €`;
    
    // Mettre à jour la liste des items
    if (cart.length === 0) {
        cartItems.innerHTML = '<p class="text-muted text-center mb-2">Your cart is empty</p>';
    } else {
        let itemsHTML = '';
        cart.slice(0, 3).forEach(item => {
            itemsHTML += `
                <div class="d-flex align-items-center mb-2">
                    <img src="${item.image}" alt="${item.name}" style="width: 40px; height: 40px; object-fit: cover;" class="rounded me-2">
                    <div class="flex-grow-1">
                        <small class="d-block">${item.name}</small>
                        <small class="text-muted">${item.quantity} × ${item.price.toFixed(2)} €</small>
                    </div>
                    <small class="fw-bold">${(item.quantity * item.price).toFixed(2)} €</small>
                </div>
            `;
        });
        if (cart.length > 3) {
            itemsHTML += `<small class="text-muted d-block text-center">+${cart.length - 3} more items</small>`;
        }
        cartItems.innerHTML = itemsHTML;
    }
    
    // SAUVEGARDER le panier dans localStorage
    localStorage.setItem('techshop_cart', JSON.stringify(cart));
}

function loadCartFromStorage() {
    const savedCart = localStorage.getItem('techshop_cart');
    if (savedCart) {
        cart = JSON.parse(savedCart);
        updateCart();
    }
}

function saveCartToStorage() {
    localStorage.setItem('techshop_cart', JSON.stringify(cart));
}

// ==================== NOTIFICATIONS ====================
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.style.background = type === 'success' ? '#28a745' : '#dc3545';
    notification.innerHTML = `
        <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
        ${message}
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        notification.style.transform = 'translateY(20px)';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ==================== ÉVÉNEMENTS ====================
function setupEventListeners() {
    // Recherche
    document.getElementById('searchButton').addEventListener('click', performSearch);
    document.getElementById('clearSearch').addEventListener('click', clearSearch);
    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') performSearch();
    });
    
    // Filtres
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (currentSearchTerm) clearSearch();
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.dataset.filter;
            currentPage = 1;
            renderProducts();
        });
    });
    
    // Tri
    document.getElementById('sortProducts').addEventListener('change', function() {
        currentSort = this.value;
        renderProducts();
    });
    
    // Pagination
    document.getElementById('prevPage').addEventListener('click', function(e) {
        e.preventDefault();
        if (currentPage > 1) {
            currentPage--;
            renderProducts();
            window.scrollTo({ top: 400, behavior: 'smooth' });
        }
    });
    
    document.getElementById('nextPage').addEventListener('click', function(e) {
        e.preventDefault();
        const totalProducts = currentSearchTerm ? searchResults.length : 
                              (currentFilter === 'all' ? products.length : 
                              products.filter(p => p.category === currentFilter).length);
        const totalPages = Math.ceil(totalProducts / productsPerPage);
        
        if (currentPage < totalPages && currentPage < 3) {
            currentPage++;
            renderProducts();
            window.scrollTo({ top: 400, behavior: 'smooth' });
        }
    });
    
    document.querySelectorAll('.page-link-btn').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            currentPage = parseInt(this.dataset.page);
            renderProducts();
            window.scrollTo({ top: 400, behavior: 'smooth' });
        });
    });
    
    // Vue grille/liste
    document.getElementById('gridView').addEventListener('click', function() {
        document.getElementById('productsGrid').classList.remove('row-cols-1');
        document.getElementById('productsGrid').classList.add('row-cols-1', 'row-cols-md-2', 'row-cols-lg-3', 'row-cols-xl-4');
        this.classList.add('active');
        document.getElementById('listView').classList.remove('active');
    });
    
    document.getElementById('listView').addEventListener('click', function() {
        document.getElementById('productsGrid').classList.remove('row-cols-1', 'row-cols-md-2', 'row-cols-lg-3', 'row-cols-xl-4');
        document.getElementById('productsGrid').classList.add('row-cols-1');
        this.classList.add('active');
        document.getElementById('gridView').classList.remove('active');
    });
    
    // Quantité dans le modal
    document.getElementById('increaseQty').addEventListener('click', () => {
        const input = document.getElementById('productQty');
        if (parseInt(input.value) < 10) input.value = parseInt(input.value) + 1;
    });
    
    document.getElementById('decreaseQty').addEventListener('click', () => {
        const input = document.getElementById('productQty');
        if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
    });
    
    // Login button
    document.getElementById('loginBtn').addEventListener('click', function(e) {
        e.preventDefault();
        showNotification('Login feature coming soon!', 'info');
    });
}

// ==================== FONCTIONS UTILITAIRES ====================
function subscribeNewsletter() {
    const email = document.getElementById('newsletterEmail').value;
    if (!email || !email.includes('@')) {
        showNotification('Please enter a valid email address', 'info');
        return;
    }
    
    document.getElementById('newsletterEmail').value = '';
    showNotification('Thank you for subscribing to our newsletter!', 'success');
}

function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function openContactForm() {
    showNotification('Live chat will open in a new window', 'info');
}

// ==================== CLIC SUR LE HEADER HERO ====================
document.getElementById('heroTitle').addEventListener('click', function() {
    this.style.color = this.style.color === 'rgb(76, 201, 240)' ? '' : '#4cc9f0';
});

document.getElementById('newsletterTitle').addEventListener('click', function() {
    this.classList.toggle('text-primary');
});
</script>
</body>
</html>