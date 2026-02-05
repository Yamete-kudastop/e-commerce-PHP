<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Connexion avec mot de passe root
    $pdo = new PDO('mysql:host=localhost', 'root', 'root');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Création de la base de données...</h2>";
    
    // Créer la base
    $pdo->exec("DROP DATABASE IF EXISTS ecommerce_app");
    $pdo->exec("CREATE DATABASE ecommerce_app CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    echo "✅ Base 'ecommerce_app' créée<br>";
    
    // Utiliser la base
    $pdo->exec("USE ecommerce_app");
    echo "✅ Base sélectionnée<br>";
    
    // Créer la table users (SIMPLIFIÉE)
    $pdo->exec("
        CREATE TABLE users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(190) UNIQUE NOT NULL,  -- 190 au lieu de 255 pour l'index
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('user', 'admin') DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "✅ Table 'users' créée<br>";
    
    // Créer la table items
    $pdo->exec("
        CREATE TABLE items (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(150) NOT NULL,
            description TEXT,
            price DECIMAL(10,2) NOT NULL,
            stock INT DEFAULT 0,
            image_path VARCHAR(255),
            published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "✅ Table 'items' créée<br>";
    
    // Créer la table invoices
    $pdo->exec("
        CREATE TABLE invoices (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            billing_address TEXT NOT NULL,
            city VARCHAR(100) NOT NULL,
            postal_code VARCHAR(20) NOT NULL,
            transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "✅ Table 'invoices' créée<br>";
    
    // Créer la table orders
    $pdo->exec("
        CREATE TABLE orders (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            item_id INT NOT NULL,
            invoice_id INT NOT NULL,
            quantity INT NOT NULL,
            unit_price DECIMAL(10,2) NOT NULL,
            order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
            FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "✅ Table 'orders' créée<br>";
    
    // Insérer un admin (mot de passe: admin123)
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute(['Admin', 'admin@example.com', $hashedPassword]);
    echo "✅ Utilisateur admin créé (email: admin@example.com, mdp: admin123)<br>";
    
    // Insérer un utilisateur test
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'user')");
    $stmt->execute(['Test User', 'user@example.com', $hashedPassword]);
    echo "✅ Utilisateur test créé<br>";
    
    // Insérer des produits de test
    $products = [
        ['iPhone 15', 'Smartphone Apple', 999.99, 10],
        ['Samsung Galaxy', 'Smartphone Android', 799.99, 15],
        ['Casque Audio', 'Casque sans fil', 199.99, 20]
    ];
    
    foreach ($products as $product) {
        $stmt = $pdo->prepare("INSERT INTO items (name, description, price, stock) VALUES (?, ?, ?, ?)");
        $stmt->execute($product);
    }
    echo "✅ Produits de test créés<br>";
    
    echo "<h2 style='color: green;'>✅ BASE DE DONNÉES CRÉÉE AVEC SUCCÈS !</h2>";
    echo "<p><a href='../public/index.php'>Accéder au site</a></p>";
    
} catch (PDOException $e) {
    echo "<h2 style='color: red;'>❌ ERREUR :</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
?>