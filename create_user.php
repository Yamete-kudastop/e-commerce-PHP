<?php
// create_user.php - À placer à la RACINE du projet
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un utilisateur - TechShop</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .container { max-width: 500px; width: 100%; }
        .card { background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.1); padding: 40px; }
        h1 { color: #4361ee; margin-bottom: 10px; text-align: center; }
        .subtitle { color: #666; text-align: center; margin-bottom: 30px; }
        .alert { padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid; }
        .alert-success { background: #d4edda; border-color: #28a745; color: #155724; }
        .alert-info { background: #d1ecf1; border-color: #17a2b8; color: #0c5460; }
        .form-group { margin-bottom: 20px; }
        label { display: block; color: #333; font-weight: 500; margin-bottom: 8px; }
        input { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px; }
        input:focus { outline: none; border-color: #4361ee; }
        .btn { background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%); color: white; border: none; padding: 14px; border-radius: 8px; font-size: 16px; font-weight: 600; width: 100%; cursor: pointer; transition: all 0.3s; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(67,97,238,0.3); }
        .links { margin-top: 25px; text-align: center; padding-top: 20px; border-top: 1px solid #eee; }
        .links a { color: #4361ee; text-decoration: none; font-weight: 500; }
        .links a:hover { text-decoration: underline; }
        .users-list { margin-top: 30px; background: #f8f9ff; border-radius: 10px; padding: 20px; }
        .users-list h3 { color: #4361ee; margin-bottom: 15px; }
        .user-item { padding: 10px; background: white; border-radius: 8px; margin-bottom: 10px; border: 1px solid #e8eaff; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>📝 Créer un utilisateur TechShop</h1>
            <p class="subtitle">Créez manuellement des comptes utilisateurs</p>
            
            <?php
            // Chemin du fichier des utilisateurs
            $usersFile = __DIR__ . '/data/users.json';
            
            // Initialiser le fichier s'il n'existe pas
            if (!file_exists($usersFile)) {
                $initialUsers = [
                    'admin@techshop.fr' => [
                        'name' => 'Administrateur TechShop',
                        'password' => password_hash('Admin123!', PASSWORD_DEFAULT),
                        'role' => 'admin',
                        'created_at' => date('Y-m-d H:i:s')
                    ]
                ];
                // Créer le dossier data s'il n'existe pas
                if (!is_dir(dirname($usersFile))) {
                    mkdir(dirname($usersFile), 0755, true);
                }
                file_put_contents($usersFile, json_encode($initialUsers, JSON_PRETTY_PRINT));
                
                echo '<div class="alert alert-info">
                    ✅ Fichier users.json créé avec un compte admin par défaut<br>
                    Email: <strong>admin@techshop.fr</strong><br>
                    Mot de passe: <strong>Admin123!</strong>
                </div>';
            }
            
            // Traitement du formulaire
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $name = trim($_POST['name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                $role = $_POST['role'] ?? 'customer';
                
                // Validation basique
                $errors = [];
                if (strlen($name) < 2) $errors[] = 'Le nom est trop court';
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide';
                if (strlen($password) < 6) $errors[] = 'Le mot de passe doit faire au moins 6 caractères';
                
                // Charger les utilisateurs existants
                $users = json_decode(file_get_contents($usersFile), true);
                
                // Vérifier si l'email existe déjà
                if (isset($users[$email])) {
                    $errors[] = 'Cet email est déjà utilisé';
                }
                
                if (empty($errors)) {
                    // Ajouter le nouvel utilisateur
                    $users[$email] = [
                        'name' => $name,
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'role' => $role,
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                    
                    // Sauvegarder
                    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
                    
                    echo '<div class="alert alert-success">
                        ✅ Utilisateur créé avec succès !<br>
                        <strong>' . htmlspecialchars($name) . '</strong> (' . htmlspecialchars($email) . ')<br>
                        Rôle: ' . htmlspecialchars($role) . '
                    </div>';
                    
                    // Recharger les utilisateurs
                    $users = json_decode(file_get_contents($usersFile), true);
                } else {
                    echo '<div class="alert alert-danger">
                        <strong>Erreurs:</strong><br>';
                    foreach ($errors as $error) {
                        echo '• ' . htmlspecialchars($error) . '<br>';
                    }
                    echo '</div>';
                }
            }
            
            // Charger les utilisateurs pour affichage
            $users = json_decode(file_get_contents($usersFile), true);
            ?>
            
            <!-- Formulaire de création -->
            <form method="post">
                <div class="form-group">
                    <label>Nom complet *</label>
                    <input type="text" name="name" required placeholder="John Doe">
                </div>
                
                <div class="form-group">
                    <label>Adresse email *</label>
                    <input type="email" name="email" required placeholder="utilisateur@example.com">
                </div>
                
                <div class="form-group">
                    <label>Mot de passe *</label>
                    <input type="password" name="password" required placeholder="Au moins 6 caractères">
                    <small style="color:#666; font-size:0.9em;">Le mot de passe sera hashé automatiquement</small>
                </div>
                
                <div class="form-group">
                    <label>Rôle</label>
                    <select name="role" style="width:100%; padding:12px; border:2px solid #ddd; border-radius:8px; font-size:16px;">
                        <option value="customer">Client</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>
                
                <button type="submit" class="btn">Créer l'utilisateur</button>
            </form>
            
            <!-- Liste des utilisateurs existants -->
            <div class="users-list">
                <h3>👥 Utilisateurs existants (<?php echo count($users); ?>)</h3>
                <?php foreach ($users as $email => $user): ?>
                    <div class="user-item">
                        <strong><?php echo htmlspecialchars($user['name']); ?></strong><br>
                        <small><?php echo htmlspecialchars($email); ?></small><br>
                        <small>Rôle: <?php echo htmlspecialchars($user['role']); ?> • Créé le: <?php echo htmlspecialchars($user['created_at']); ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="links">
                <a href="public/register.php">📋 Aller au formulaire d'inscription public</a> |
                <a href="public/login.php">🔐 Aller à la page de connexion</a> |
                <a href="public/index.php">🏠 Aller à l'accueil</a>
            </div>
        </div>
    </div>
</body>
</html>