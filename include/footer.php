<?php
// include/footer.php - AMÉLIORÉ POUR ÊTRE COHÉRENT AVEC LE HEADER
?>
<!-- Début Footer -->
<footer class="footer-tech mt-auto">
    <div class="container py-5">
        <div class="row gy-4">
            <!-- Colonne 1: À propos -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="footer-brand">
                    <h4 class="mb-3">
                        <i class="bi bi-cpu text-primary me-2"></i>TechShop
                    </h4>
                    <p class="text-muted mb-4">
                        Votre destination high-tech préférée depuis 2024. 
                        Nous proposons les dernières innovations technologiques 
                        au meilleur prix.
                    </p>
                </div>
                <div class="social-icons">
                    <a href="#" class="social-icon facebook" title="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" class="social-icon twitter" title="Twitter">
                        <i class="bi bi-twitter"></i>
                    </a>
                    <a href="#" class="social-icon instagram" title="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="#" class="social-icon linkedin" title="LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="#" class="social-icon youtube" title="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>
                </div>
            </div>
            
            <!-- Colonne 2: Liens rapides -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="mb-4 text-uppercase fw-bold">Liens Rapides</h5>
                <ul class="list-unstyled footer-links">
                    <li class="mb-2">
                        <a href="../public/index.php" class="text-decoration-none footer-link">
                            <i class="bi bi-chevron-right me-2 small"></i>Accueil
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="../public/items.php" class="text-decoration-none footer-link">
                            <i class="bi bi-chevron-right me-2 small"></i>Produits
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="../public/about.php" class="text-decoration-none footer-link">
                            <i class="bi bi-chevron-right me-2 small"></i>À propos
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="../public/contact.php" class="text-decoration-none footer-link">
                            <i class="bi bi-chevron-right me-2 small"></i>Contact
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="../public/cart.php" class="text-decoration-none footer-link">
                            <i class="bi bi-chevron-right me-2 small"></i>Panier
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Colonne 3: Catégories -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="mb-4 text-uppercase fw-bold">Catégories</h5>
                <ul class="list-unstyled footer-links">
                    <li class="mb-2">
                        <a href="#" class="text-decoration-none footer-link">
                            <i class="bi bi-laptop me-2"></i>Ordinateurs
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="text-decoration-none footer-link">
                            <i class="bi bi-phone me-2"></i>Téléphones
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="text-decoration-none footer-link">
                            <i class="bi bi-headphones me-2"></i>Audio
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="text-decoration-none footer-link">
                            <i class="bi bi-smartwatch me-2"></i>Wearables
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="text-decoration-none footer-link">
                            <i class="bi bi-hdd-stack me-2"></i>Accessoires
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Colonne 4: Contact -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h5 class="mb-4 text-uppercase fw-bold">Contactez-nous</h5>
                <ul class="list-unstyled contact-info">
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-geo-alt me-3 text-primary fs-5"></i>
                        <div>
                            <strong>Adresse</strong>
                            <p class="mb-0 text-muted">123 Rue de la Tech, 75000 Paris</p>
                        </div>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-telephone me-3 text-primary fs-5"></i>
                        <div>
                            <strong>Téléphone</strong>
                            <p class="mb-0 text-muted">+33 1 23 45 67 89</p>
                        </div>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-envelope me-3 text-primary fs-5"></i>
                        <div>
                            <strong>Email</strong>
                            <p class="mb-0 text-muted">contact@techshop.fr</p>
                        </div>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-clock me-3 text-primary fs-5"></i>
                        <div>
                            <strong>Horaires</strong>
                            <p class="mb-0 text-muted">Lun-Ven: 9h-19h<br>Samedi: 10h-18h</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        
        <hr class="my-4 border-light">
        
        <div class="row">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <p class="mb-0 text-muted">
                    &copy; <?php echo date('Y'); ?> TechShop. Tous droits réservés.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0 text-muted">
                    <a href="#" class="text-decoration-none text-muted me-3">Politique de confidentialité</a>
                    <a href="#" class="text-decoration-none text-muted">Conditions d'utilisation</a>
                </p>
            </div>
        </div>
    </div>
</footer>
<!-- Fin Footer -->

<style>
    /* Style spécifique pour le footer */
    .footer-tech {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        color: #f8f9fa;
        position: relative;
        overflow: hidden;
    }
    
    .footer-tech::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #4361ee, #4cc9f0, #4361ee);
        background-size: 200% 100%;
        animation: gradientMove 3s ease infinite;
    }
    
    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    
    .footer-tech h4, 
    .footer-tech h5 {
        color: #ffffff;
        font-weight: 600;
    }
    
    .footer-brand h4 {
        font-size: 1.8rem;
        font-weight: 700;
        background: linear-gradient(90deg, #4361ee, #4cc9f0);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .footer-links .footer-link {
        color: #adb5bd;
        transition: all 0.3s ease;
        display: inline-block;
        padding: 3px 0;
    }
    
    .footer-links .footer-link:hover {
        color: #4cc9f0;
        transform: translateX(5px);
        text-decoration: none;
    }
    
    .contact-info li {
        transition: transform 0.3s ease;
    }
    
    .contact-info li:hover {
        transform: translateX(5px);
    }
    
    .contact-info i {
        margin-top: 3px;
    }
    
    .social-icons {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }
    
    .social-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        color: #fff;
        font-size: 1.2rem;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .social-icon:hover {
        transform: translateY(-5px);
        text-decoration: none;
    }
    
    .social-icon.facebook:hover {
        background: #1877f2;
        color: white;
    }
    
    .social-icon.twitter:hover {
        background: #1da1f2;
        color: white;
    }
    
    .social-icon.instagram:hover {
        background: linear-gradient(45deg, #405de6, #5851db, #833ab4, #c13584, #e1306c, #fd1d1d);
        color: white;
    }
    
    .social-icon.linkedin:hover {
        background: #0077b5;
        color: white;
    }
    
    .social-icon.youtube:hover {
        background: #ff0000;
        color: white;
    }
    
    .footer-tech hr {
        border-color: rgba(255, 255, 255, 0.1);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .footer-tech .text-md-end {
            text-align: center !important;
        }
        
        .footer-tech .text-md-start {
            text-align: center !important;
        }
        
        .social-icons {
            justify-content: center;
        }
    }
</style>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>