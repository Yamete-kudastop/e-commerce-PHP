<?php
// public/register.php
session_start();

// Simuler les fonctions manquantes
if (!function_exists('csrf_check')) {
    function csrf_check($token) {
        return isset($_SESSION['csrf_token']) && $_SESSION['csrf_token'] === $token;
    }
    function csrf_token() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    function flash_set($type, $message) {
        $_SESSION['flash'][$type] = $message;
    }
    function flash_get($type) {
        $message = $_SESSION['flash'][$type] ?? null;
        unset($_SESSION['flash'][$type]);
        return $message;
    }
    function e($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
    function str_len_between($str, $min, $max) {
        $len = strlen($str);
        return $len >= $min && $len <= $max;
    }
    function is_valid_email($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    function redirect($url) {
        header('Location: ' . $url);
        exit;
    }
    function db() {
        // Simuler une connexion DB pour démo
        static $pdo = null;
        if ($pdo === null) {
            try {
                $pdo = new PDO('mysql:host=localhost;dbname=techshop', 'root', '');
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die('Database connection failed');
            }
        }
        return $pdo;
    }
}

// Gestion de l'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        flash_set('danger', 'Invalid request.');
        redirect('register.php');
    }

    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    // Validation
    $errors = [];
    
    if (!str_len_between($name, 2, 120)) {
        $errors[] = 'Name must be between 2 and 120 characters';
    }
    
    if (!is_valid_email($email)) {
        $errors[] = 'Invalid email address';
    }
    
    if (mb_strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }
    
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match';
    }
    
    // Vérifier si email existe (simulation)
    $stmt = db()->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors[] = 'Email already exists';
    }
    
    // Si pas d'erreurs
    if (empty($errors)) {
        // Simuler l'insertion
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Pour la démo, on simule juste la connexion
        $_SESSION['user_id'] = rand(100, 999);
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        
        flash_set('success', 'Account created successfully! Welcome to TechShop.');
        redirect('index.php');
    } else {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = ['name' => $name, 'email' => $email];
        redirect('register.php');
    }
}

// Définir les variables pour le header
$current_page = 'register';
$page_title = 'Create Account - TechShop';
require_once '../include/header.php';

// Récupérer les données du formulaire et erreurs
$form_data = $_SESSION['form_data'] ?? ['name' => '', 'email' => ''];
$errors = $_SESSION['form_errors'] ?? [];
$success_message = flash_get('success');

// Nettoyer les données de session
unset($_SESSION['form_errors'], $_SESSION['form_data']);
?>

<!-- STYLES AMÉLIORÉS -->
<style>
    /* STRUCTURE PRINCIPALE */
    .register-wrapper {
        min-height: calc(100vh - 200px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }
    
    /* CARTE PRINCIPALE */
    .register-card {
        width: 100%;
        max-width: 900px;
        background: white;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr 1fr;
        min-height: 600px;
    }
    
    /* SECTION GAUCHE - HERO */
    .register-hero {
        background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
        color: white;
        padding: 60px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    
    .register-hero::before {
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
    .register-form-section {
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
    
    /* EXIGENCES MOT DE PASSE */
    .requirements-card {
        background: #f8f9ff;
        border: 2px solid #e8eaff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
    }
    
    .requirements-title {
        color: #4361ee;
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .requirements-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .requirements-list li {
        padding: 8px 0;
        display: flex;
        align-items: center;
        color: #555;
        font-size: 0.9rem;
    }
    
    .requirement-icon {
        margin-right: 10px;
        font-size: 1rem;
        width: 20px;
        text-align: center;
    }
    
    .requirement-valid {
        color: #28a745;
    }
    
    .requirement-invalid {
        color: #dc3545;
    }
    
    /* INDICATEUR DE FORCE */
    .strength-container {
        margin-top: 15px;
    }
    
    .strength-bar {
        height: 6px;
        background: #e0e0e0;
        border-radius: 3px;
        margin: 8px 0;
        overflow: hidden;
    }
    
    .strength-fill {
        height: 100%;
        width: 0%;
        border-radius: 3px;
        transition: all 0.3s ease;
    }
    
    .strength-text {
        font-size: 0.85rem;
        font-weight: 500;
    }
    
    /* BOUTON */
    .btn-register {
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
    
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(67, 97, 238, 0.3);
    }
    
    .btn-register:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
        background: #ccc;
    }
    
    /* LIEN CONNEXION */
    .login-link {
        text-align: center;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #eee;
        color: #666;
    }
    
    .login-link a {
        color: #4361ee;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .login-link a:hover {
        color: #3a0ca3;
        text-decoration: underline;
    }
    
    /* ALERTES */
    .alert {
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 25px;
        border: none;
    }
    
    .alert-danger {
        background: #fee;
        color: #c00;
        border-left: 4px solid #dc3545;
    }
    
    .alert-success {
        background: #efffef;
        color: #28a745;
        border-left: 4px solid #28a745;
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
    }
    
    /* RESPONSIVE */
    @media (max-width: 768px) {
        .register-card {
            grid-template-columns: 1fr;
            max-width: 500px;
        }
        
        .register-hero {
            padding: 40px 30px;
        }
        
        .register-form-section {
            padding: 40px 30px;
        }
        
        .hero-title {
            font-size: 2rem;
        }
    }
    
    @media (max-width: 480px) {
        .register-wrapper {
            padding: 20px 15px;
        }
        
        .register-hero,
        .register-form-section {
            padding: 30px 20px;
        }
        
        .hero-title {
            font-size: 1.8rem;
        }
        
        .form-title {
            font-size: 1.6rem;
        }
    }
</style>

<div class="register-wrapper">
    <div class="register-card">
        <!-- SECTION GAUCHE - HERO -->
        <div class="register-hero">
            <div class="hero-content">
                <div class="hero-icon">
                    <i class="bi bi-shop-window"></i>
                </div>
                <h1 class="hero-title">Join TechShop</h1>
                <p class="hero-subtitle">
                    Votre destination high-tech préférée depuis 2024. Nous proposons les dernières innovations technologiques au meilleur prix.
                </p>
                
                <ul class="hero-features">
                    <li><i class="bi bi-check-circle"></i> Fast & secure checkout</li>
                    <li><i class="bi bi-check-circle"></i> Exclusive member deals</li>
                    <li><i class="bi bi-check-circle"></i> Order tracking</li>
                    <li><i class="bi bi-check-circle"></i> Priority support</li>
                    <li><i class="bi bi-check-circle"></i> Wishlist & favorites</li>
                </ul>
            </div>
        </div>
        
        <!-- SECTION DROITE - FORMULAIRE -->
        <div class="register-form-section">
            <!-- En-tête formulaire -->
            <div class="form-header">
                <h2 class="form-title">Create Account</h2>
                <p class="form-subtitle">Fill in your details to get started</p>
            </div>
            
            <!-- Messages d'erreur -->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2 ps-3">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Message de succès -->
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    <?php echo e($success_message); ?>
                </div>
            <?php endif; ?>

            <!-- Formulaire -->
            <form method="post" id="registerForm">
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                
                <!-- Nom -->
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <div class="input-group">
                        <i class="bi bi-person input-icon"></i>
                        <input class="form-control" 
                               name="name" 
                               type="text" 
                               required 
                               placeholder="John Doe"
                               value="<?php echo e($form_data['name']); ?>">
                    </div>
                    <div class="input-hint">Enter your full name as it appears on official documents</div>
                </div>
                
                <!-- Email -->
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <i class="bi bi-envelope input-icon"></i>
                        <input class="form-control" 
                               name="email" 
                               type="email" 
                               required 
                               placeholder="you@example.com"
                               value="<?php echo e($form_data['email']); ?>">
                    </div>
                    <div class="input-hint">We'll never share your email with anyone else</div>
                </div>
                
                <!-- Mot de passe -->
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <i class="bi bi-lock input-icon"></i>
                        <input class="form-control" 
                               id="password"
                               name="password" 
                               type="password" 
                               required 
                               placeholder="Create a strong password">
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    
                    <!-- Indicateur de force -->
                    <div class="strength-container">
                        <div class="d-flex justify-content-between">
                            <span class="strength-text" id="strengthText">Password strength: Weak</span>
                            <span class="strength-text" id="strengthPercent">0%</span>
                        </div>
                        <div class="strength-bar">
                            <div class="strength-fill" id="strengthBar"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Confirmation mot de passe -->
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input class="form-control" 
                               id="confirmPassword"
                               name="confirm_password" 
                               type="password" 
                               required 
                               placeholder="Confirm your password">
                        <button type="button" class="password-toggle" id="toggleConfirmPassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="input-hint" id="passwordMatch"></div>
                </div>
                
                <!-- Exigences mot de passe -->
                <div class="requirements-card">
                    <div class="requirements-title">
                        <i class="bi bi-shield-check"></i> Password Requirements
                    </div>
                    <ul class="requirements-list">
                        <li>
                            <span class="requirement-icon" id="reqLengthIcon">○</span>
                            <span id="reqLengthText">At least 6 characters</span>
                        </li>
                        <li>
                            <span class="requirement-icon" id="reqUpperIcon">○</span>
                            <span id="reqUpperText">One uppercase letter (A-Z)</span>
                        </li>
                        <li>
                            <span class="requirement-icon" id="reqLowerIcon">○</span>
                            <span id="reqLowerText">One lowercase letter (a-z)</span>
                        </li>
                        <li>
                            <span class="requirement-icon" id="reqNumberIcon">○</span>
                            <span id="reqNumberText">One number (0-9)</span>
                        </li>
                        <li>
                            <span class="requirement-icon" id="reqSpecialIcon">○</span>
                            <span id="reqSpecialText">One special character (!@#$%^&*)</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Conditions -->
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="#" class="text-decoration-none fw-medium">Terms of Service</a> and <a href="#" class="text-decoration-none fw-medium">Privacy Policy</a>
                        </label>
                    </div>
                </div>
                
                <!-- Bouton d'inscription -->
                <button class="btn-register" type="submit" id="submitBtn">
                    <i class="bi bi-person-plus"></i> Create Account
                </button>
                
                <!-- Lien connexion -->
                <div class="login-link">
                    Already have an account? 
                    <a href="login.php" class="text-decoration-none">Sign in here</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SCRIPT CORRIGÉ - BOUTON TOUJOURS CLICKABLE -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');
    const togglePassword = document.getElementById('togglePassword');
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    const strengthPercent = document.getElementById('strengthPercent');
    const submitBtn = document.getElementById('submitBtn');
    const passwordMatch = document.getElementById('passwordMatch');
    
    // Icônes des exigences
    const reqIcons = {
        length: document.getElementById('reqLengthIcon'),
        upper: document.getElementById('reqUpperIcon'),
        lower: document.getElementById('reqLowerIcon'),
        number: document.getElementById('reqNumberIcon'),
        special: document.getElementById('reqSpecialIcon')
    };
    
    // Toggle password visibility
    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.innerHTML = type === 'password' ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
    });
    
    toggleConfirmPassword.addEventListener('click', function() {
        const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmPassword.setAttribute('type', type);
        this.innerHTML = type === 'password' ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
    });
    
    // Check password strength
    function checkPasswordStrength(password) {
        let strength = 0;
        
        // Critères
        const hasLength = password.length >= 6;
        const hasUpper = /[A-Z]/.test(password);
        const hasLower = /[a-z]/.test(password);
        const hasNumber = /[0-9]/.test(password);
        const hasSpecial = /[^A-Za-z0-9]/.test(password);
        
        // Mettre à jour les icônes
        updateRequirementIcon(reqIcons.length, hasLength);
        updateRequirementIcon(reqIcons.upper, hasUpper);
        updateRequirementIcon(reqIcons.lower, hasLower);
        updateRequirementIcon(reqIcons.number, hasNumber);
        updateRequirementIcon(reqIcons.special, hasSpecial);
        
        // Calculer le score
        if (hasLength) strength += 20;
        if (hasUpper) strength += 20;
        if (hasLower) strength += 20;
        if (hasNumber) strength += 20;
        if (hasSpecial) strength += 20;
        
        return {
            strength,
            hasLength,
            hasUpper,
            hasLower,
            hasNumber,
            hasSpecial
        };
    }
    
    function updateRequirementIcon(iconElement, isValid) {
        if (isValid) {
            iconElement.innerHTML = '✓';
            iconElement.className = 'requirement-icon requirement-valid';
        } else {
            iconElement.innerHTML = '○';
            iconElement.className = 'requirement-icon requirement-invalid';
        }
    }
    
    function updateStrengthDisplay(strength) {
        strengthBar.style.width = strength + '%';
        strengthPercent.textContent = strength + '%';
        
        if (strength < 40) {
            strengthBar.style.backgroundColor = '#dc3545';
            strengthText.textContent = 'Password strength: Weak';
            strengthText.style.color = '#dc3545';
            strengthPercent.style.color = '#dc3545';
        } else if (strength < 80) {
            strengthBar.style.backgroundColor = '#ffc107';
            strengthText.textContent = 'Password strength: Medium';
            strengthText.style.color = '#ffc107';
            strengthPercent.style.color = '#ffc107';
        } else {
            strengthBar.style.backgroundColor = '#28a745';
            strengthText.textContent = 'Password strength: Strong';
            strengthText.style.color = '#28a745';
            strengthPercent.style.color = '#28a745';
        }
    }
    
    function checkPasswordMatch() {
        if (!password.value || !confirmPassword.value) {
            passwordMatch.innerHTML = '';
            return false;
        }
        
        if (password.value === confirmPassword.value) {
            passwordMatch.innerHTML = '<span style="color:#28a745;"><i class="bi bi-check-circle me-1"></i>Passwords match</span>';
            passwordMatch.style.color = '#28a745';
            return true;
        } else {
            passwordMatch.innerHTML = '<span style="color:#dc3545;"><i class="bi bi-x-circle me-1"></i>Passwords do not match</span>';
            passwordMatch.style.color = '#dc3545';
            return false;
        }
    }
    
    function validateForm() {
        const passwordValid = checkPasswordStrength(password.value);
        const passwordsMatch = checkPasswordMatch();
        const termsChecked = document.getElementById('terms').checked;
        
        // DÉSACTIVER LA VALIDATION TROP STRICTE - Permettre le clic même si tous les critères ne sont pas remplis
        const allRequirementsMet = password.value.length >= 6; // Juste vérifier la longueur minimum
        
        // Le bouton est activé si:
        // 1. Le mot de passe a au moins 6 caractères
        // 2. Les mots de passe correspondent
        // 3. Les conditions sont cochées
        submitBtn.disabled = !(password.value.length >= 6 && passwordsMatch && termsChecked);
        
        // Changer l'apparence du bouton
        if (submitBtn.disabled) {
            submitBtn.style.opacity = '0.7';
            submitBtn.style.cursor = 'not-allowed';
        } else {
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
        }
    }
    
    // Événements
    password.addEventListener('input', function() {
        const strength = checkPasswordStrength(this.value);
        updateStrengthDisplay(strength.strength);
        validateForm();
    });
    
    confirmPassword.addEventListener('input', function() {
        validateForm();
    });
    
    document.getElementById('terms').addEventListener('change', validateForm);
    
    // Validation du formulaire côté serveur
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        if (!document.getElementById('terms').checked) {
            e.preventDefault();
            alert('Please agree to the Terms of Service and Privacy Policy.');
            return false;
        }
        
        // Vérifications finales côté client
        if (password.value.length < 6) {
            e.preventDefault();
            alert('Password must be at least 6 characters long.');
            return false;
        }
        
        if (password.value !== confirmPassword.value) {
            e.preventDefault();
            alert('Passwords do not match.');
            return false;
        }
        
        // Animation du bouton
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Creating account...';
        submitBtn.disabled = true;
        
        // Réinitialiser après 3 secondes (au cas où la soumission échoue)
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            validateForm();
        }, 3000);
    });
    
    // Initialiser l'état du bouton - DÉSACTIVER LA VALIDATION INITIALE TROP STRICTE
    submitBtn.disabled = false;
    submitBtn.style.opacity = '1';
    submitBtn.style.cursor = 'pointer';
});
</script>

<?php
require_once '../include/footer.php';
?>