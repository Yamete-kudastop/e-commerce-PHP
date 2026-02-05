<?php
// public/login.php
session_start();

// Si déjà connecté, rediriger
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Charger les utilisateurs
    $usersFile = __DIR__ . '/../data/users.json';
    if (file_exists($usersFile)) {
        $users = json_decode(file_get_contents($usersFile), true);
        
        if (isset($users[$email])) {
            $user = $users[$email];
            
            if (password_verify($password, $user['password'])) {
                // Connexion réussie
                $_SESSION['user_id'] = array_search($email, array_keys($users)) + 1;
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = $user['role'];
                
                header('Location: index.php');
                exit;
            } else {
                $error = 'Mot de passe incorrect';
            }
        } else {
            $error = 'Email non trouvé';
        }
    } else {
        $error = 'Aucun utilisateur enregistré';
    }
}

// Définir les variables pour le header
$current_page = 'login';
$page_title = 'Connexion - TechShop';
require_once '../include/header.php';
?>

<style>
    /* STRUCTURE PRINCIPALE */
    .login-wrapper {
        min-height: calc(100vh - 200px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }
    
    /* CARTE PRINCIPALE */
    .login-card {
        width: 100%;
        max-width: 900px;
        background: white;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr 1fr;
        min-height: 600px;
        animation: fadeIn 0.8s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* SECTION GAUCHE - HERO */
    .login-hero {
        background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
        color: white;
        padding: 60px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    
    .login-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
        background-size: cover;
    }
    
    .hero-content {
        position: relative;
        z-index: 1;
    }
    
    .hero-icon {
        font-size: 4rem;
        margin-bottom: 30px;
        text-align: center;
    }
    
    .hero-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        line-height: 1.2;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 40px;
        line-height: 1.6;
    }
    
    .hero-features {
        list-style: none;
        padding: 0;
        margin: 30px 0;
    }
    
    .hero-features li {
        padding: 12px 0;
        font-size: 1rem;
        display: flex;
        align-items: center;
    }
    
    .hero-features li i {
        margin-right: 12px;
        font-size: 1.2rem;
        color: #4cc9f0;
    }
    
    /* SECTION DROITE - FORMULAIRE */
    .login-form-section {
        padding: 50px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    
    .form-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .form-title {
        color: #1a1a2e;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .form-subtitle {
        color: #666;
        font-size: 1rem;
    }
    
    /* FORMULAIRE */
    .form-group {
        margin-bottom: 25px;
    }
    
    .form-label {
        display: block;
        color: #1a1a2e;
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }
    
    .input-group {
        position: relative;
        display: flex;
        align-items: center;
    }
    
    .input-icon {
        position: absolute;
        left: 15px;
        color: #666;
        font-size: 1.1rem;
    }
    
    .form-control {
        width: 100%;
        padding: 15px 15px 15px 45px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #4361ee;
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
    }
    
    .input-hint {
        font-size: 0.85rem;
        color: #888;
        margin-top: 5px;
    }
    
    /* BOUTON */
    .btn-login {
        background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
        color: white;
        border: none;
        padding: 16px;
        border-radius: 10px;
        font-size: 1.1rem;
        font-weight: 600;
        width: 100%;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(67, 97, 238, 0.3);
    }
    
    .btn-login:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
        background: #ccc;
    }
    
    /* LIEN D'INSCRIPTION */
    .register-link {
        text-align: center;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #eee;
        color: #666;
    }
    
    .register-link a {
        color: #4361ee;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .register-link a:hover {
        color: #3a0ca3;
        text-decoration: underline;
    }
    
    /* ALERTES */
    .alert {
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 25px;
        border: none;
        display: flex;
        align-items: flex-start;
    }
    
    .alert-danger {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(220, 53, 69, 0.05) 100%);
        color: #dc3545;
        border-left: 4px solid #dc3545;
    }
    
    .alert-success {
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.1) 0%, rgba(40, 167, 69, 0.05) 100%);
        color: #28a745;
        border-left: 4px solid #28a745;
    }
    
    .alert i {
        margin-right: 12px;
        font-size: 1.2rem;
        margin-top: 2px;
    }
    
    /* LIEN MOT DE PASSE OUBLIÉ */
    .forgot-password {
        text-align: right;
        margin-top: 10px;
    }
    
    .forgot-password a {
        color: #4361ee;
        font-size: 0.9rem;
        text-decoration: none;
        transition: color 0.3s ease;
        font-weight: 500;
    }
    
    .forgot-password a:hover {
        color: #3a0ca3;
        text-decoration: underline;
    }
    
    /* TOGGLE PASSWORD */
    .password-toggle {
        position: absolute;
        right: 15px;
        background: none;
        border: none;
        color: #666;
        cursor: pointer;
        font-size: 1.1rem;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
    }
    
    /* RESPONSIVE */
    @media (max-width: 768px) {
        .login-card {
            grid-template-columns: 1fr;
            max-width: 500px;
        }
        
        .login-hero {
            padding: 40px 30px;
        }
        
        .login-form-section {
            padding: 40px 30px;
        }
        
        .hero-title {
            font-size: 2rem;
        }
    }
    
    @media (max-width: 480px) {
        .login-wrapper {
            padding: 20px 15px;
        }
        
        .login-hero,
        .login-form-section {
            padding: 30px 20px;
        }
        
        .hero-title {
            font-size: 1.8rem;
        }
        
        .form-title {
            font-size: 1.6rem;
        }
    }
    
    /* ANIMATION DU FORMULAIRE */
    .form-group {
        animation: slideIn 0.5s ease-out forwards;
        opacity: 0;
        transform: translateX(20px);
    }
    
    .form-group:nth-child(1) { animation-delay: 0.1s; }
    .form-group:nth-child(2) { animation-delay: 0.2s; }
    .btn-login { animation: slideIn 0.5s ease-out 0.3s forwards; opacity: 0; transform: translateX(20px); }
    .register-link { animation: fadeIn 0.5s ease-out 0.4s forwards; opacity: 0; }
    
    @keyframes slideIn {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    /* LOADER D'ANIMATION */
    .loader {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>

<div class="login-wrapper">
    <div class="login-card">
        <!-- SECTION GAUCHE - HERO -->
        <div class="login-hero">
            <div class="hero-content">
                <div class="hero-icon">
                    <i class="bi bi-shop-window"></i>
                </div>
                <h1 class="hero-title">Bienvenue sur TechShop</h1>
                <p class="hero-subtitle">
                    Connectez-vous à votre compte pour accéder à toutes les fonctionnalités exclusives. Découvrez les dernières innovations technologiques au meilleur prix.
                </p>
                
                <ul class="hero-features">
                    <li><i class="bi bi-check-circle"></i> Accès à votre historique d'achats</li>
                    <li><i class="bi bi-check-circle"></i> Offres exclusives membres</li>
                    <li><i class="bi bi-check-circle"></i> Suivi de commande en temps réel</li>
                    <li><i class="bi check-circle"></i> Support prioritaire 24/7</li>
                    <li><i class="bi bi-check-circle"></i> Liste de souhaits personnalisée</li>
                </ul>
            </div>
        </div>
        
        <!-- SECTION DROITE - FORMULAIRE -->
        <div class="login-form-section">
            <!-- En-tête formulaire -->
            <div class="form-header">
                <h2 class="form-title">Connexion</h2>
                <p class="form-subtitle">Entrez vos identifiants pour accéder à votre compte</p>
            </div>
            
            <!-- Messages d'erreur -->
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                    <div>
                        <strong>Erreur de connexion</strong><br>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Formulaire -->
            <form method="post" id="loginForm">
                <!-- Email -->
                <div class="form-group">
                    <label class="form-label">Adresse Email</label>
                    <div class="input-group">
                        <i class="bi bi-envelope input-icon"></i>
                        <input class="form-control" 
                               name="email" 
                               type="email" 
                               required 
                               placeholder="vous@example.com"
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    <div class="input-hint">Utilisez l'email avec lequel vous vous êtes inscrit</div>
                </div>
                
                <!-- Mot de passe -->
                <div class="form-group">
                    <label class="form-label">Mot de passe</label>
                    <div class="input-group">
                        <i class="bi bi-lock input-icon"></i>
                        <input class="form-control" 
                               id="password"
                               name="password" 
                               type="password" 
                               required 
                               placeholder="Votre mot de passe">
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="forgot-password">
                        <a href="forgot-password.php">Mot de passe oublié ?</a>
                    </div>
                </div>
                
                <!-- Bouton de connexion -->
                <button class="btn-login" type="submit" id="submitBtn">
                    <i class="bi bi-box-arrow-in-right"></i> Se connecter
                </button>
                
                <!-- Lien d'inscription -->
                <div class="register-link">
                    Pas encore de compte ? 
                    <a href="register.php" class="text-decoration-none">Créer un compte</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const submitBtn = document.getElementById('submitBtn');
    const loginForm = document.getElementById('loginForm');
    
    // Toggle password visibility
    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.innerHTML = type === 'password' ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
    });
    
    // Validation du formulaire
    loginForm.addEventListener('submit', function(e) {
        // Animation du bouton
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<div class="loader"></div> Connexion en cours...';
        submitBtn.disabled = true;
        
        // Réinitialiser après 5 secondes (au cas où la soumission échoue)
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 5000);
    });
    
    // Effet de focus sur les champs
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.querySelector('.input-icon').style.color = '#4361ee';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.querySelector('.input-icon').style.color = '#666';
        });
    });
    
    // Pré-remplir l'email depuis les cookies si disponible
    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
    }
    
    const rememberedEmail = getCookie('remembered_email');
    if (rememberedEmail && !document.querySelector('input[name="email"]').value) {
        document.querySelector('input[name="email"]').value = rememberedEmail;
    }
});
</script>

<?php
require_once '../include/footer.php';
?>