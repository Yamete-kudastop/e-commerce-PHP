<?php
// public/cart.php
session_start();

$page_title = 'Panier - TechShop';
require_once '../include/header.php';

// Données de produits simulées (MÊMES que dans items.php)
$products = [
    1 => [
        'id' => 1,
        'name' => 'iPhone 15 Pro',
        'price' => 999.99,
        'image' => 'iphone15pro.jpg',
        'category' => 'Smartphones'
    ],
    2 => [
        'id' => 2,
        'name' => 'Samsung Galaxy S23 Ultra',
        'price' => 849.99,
        'image' => 's23ultra.jpg',
        'category' => 'Smartphones'
    ],
    3 => [
        'id' => 3,
        'name' => 'MacBook Pro 14"',
        'price' => 1999.99,
        'image' => 'macbookpro.jpg',
        'category' => 'Laptops'
    ],
    4 => [
        'id' => 4,
        'name' => 'Sony WH-1000XM5',
        'price' => 349.99,
        'image' => 'sonyheadphones.jpg',
        'category' => 'Audio'
    ]
];
?>

<style>
/* GARDE TOUT TON STYLE CSS EXISTANT - ne change rien ici */
/* STYLES DU PANIER */
.cart-wrapper {
    min-height: calc(100vh - 200px);
    padding: 40px 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.cart-container {
    max-width: 1200px;
    margin: 0 auto;
    animation: fadeIn 0.8s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.cart-header {
    text-align: center;
    margin-bottom: 40px;
}

.cart-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 10px;
}

.cart-subtitle {
    color: #666;
    font-size: 1.1rem;
}

.cart-content {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 30px;
}

@media (max-width: 992px) {
    .cart-content {
        grid-template-columns: 1fr;
    }
}

/* CARTE DES ARTICLES */
.cart-items-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    padding: 30px;
}

.cart-items-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
}

.cart-items-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1a1a2e;
}

.cart-items-count {
    color: #4361ee;
    font-weight: 600;
    background: rgba(67, 97, 238, 0.1);
    padding: 5px 15px;
    border-radius: 20px;
}

/* ARTICLE DU PANIER */
.cart-item {
    display: grid;
    grid-template-columns: auto 1fr auto;
    gap: 20px;
    padding: 25px 0;
    border-bottom: 1px solid #f0f0f0;
    align-items: center;
    transition: transform 0.3s ease;
}

.cart-item:hover {
    transform: translateX(10px);
}

.cart-item:last-child {
    border-bottom: none;
}

.cart-item-image {
    width: 100px;
    height: 100px;
    border-radius: 12px;
    overflow: hidden;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-item-image img {
    width: 80%;
    height: 80%;
    object-fit: contain;
}

.cart-item-details {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.cart-item-name {
    font-size: 1.2rem;
    font-weight: 600;
    color: #1a1a2e;
    margin-bottom: 5px;
    text-decoration: none;
    transition: color 0.3s ease;
}

.cart-item-name:hover {
    color: #4361ee;
}

.cart-item-category {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 10px;
}

.cart-item-price {
    color: #4361ee;
    font-weight: 600;
    font-size: 1.1rem;
}

.cart-item-actions {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 15px;
}

.quantity-control {
    display: flex;
    align-items: center;
    gap: 10px;
}

.quantity-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 2px solid #e0e0e0;
    background: white;
    color: #666;
    font-size: 1.2rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.quantity-btn:hover {
    border-color: #4361ee;
    color: #4361ee;
    transform: scale(1.1);
}

.quantity-input {
    width: 60px;
    text-align: center;
    padding: 8px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
}

.remove-btn {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 0.9rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
}

.remove-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(238, 90, 82, 0.3);
}

.cart-item-subtotal {
    text-align: right;
    font-size: 1.2rem;
    font-weight: 600;
    color: #1a1a2e;
}

/* PANIER VIDÉ */
.empty-cart {
    text-align: center;
    padding: 60px 20px;
}

.empty-cart-icon {
    font-size: 4rem;
    color: #e0e0e0;
    margin-bottom: 20px;
}

.empty-cart-title {
    font-size: 1.5rem;
    color: #666;
    margin-bottom: 10px;
}

.empty-cart-message {
    color: #888;
    margin-bottom: 30px;
}

/* RÉSUMÉ DU PANIER */
.cart-summary-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    padding: 30px;
    height: fit-content;
    position: sticky;
    top: 30px;
}

.summary-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1a1a2e;
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
}

.summary-items {
    margin-bottom: 25px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    padding: 10px 0;
    border-bottom: 1px dashed #f0f0f0;
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-label {
    color: #666;
}

.summary-value {
    font-weight: 600;
    color: #1a1a2e;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    padding: 20px 0;
    border-top: 2px solid #f0f0f0;
    margin-top: 10px;
    font-size: 1.3rem;
}

.total-label {
    color: #1a1a2e;
    font-weight: 700;
}

.total-value {
    color: #4361ee;
    font-weight: 700;
}

/* BOUTONS D'ACTION */
.cart-actions {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-top: 30px;
}

.btn-continue-shopping,
.btn-checkout {
    padding: 16px;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn-continue-shopping {
    background: #f8f9fa;
    color: #4361ee;
    border: 2px solid #4361ee;
}

.btn-continue-shopping:hover {
    background: rgba(67, 97, 238, 0.1);
    transform: translateY(-2px);
}

.btn-checkout {
    background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
    color: white;
    border: none;
}

.btn-checkout:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(67, 97, 238, 0.3);
}

/* INDICATEUR DE PROMOTION */
.promo-badge {
    background: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
    text-align: center;
    margin-top: 20px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .cart-wrapper {
        padding: 20px 15px;
    }
    
    .cart-title {
        font-size: 2rem;
    }
    
    .cart-item {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 15px;
    }
    
    .cart-item-actions {
        align-items: center;
    }
    
    .cart-item-image {
        margin: 0 auto;
    }
}
</style>

<div class="cart-wrapper">
    <div class="cart-container">
        <div class="cart-header">
            <h1 class="cart-title">Votre Panier</h1>
            <p class="cart-subtitle">Gérez vos produits avant de passer commande</p>
        </div>
        
        <div class="cart-content">
            <!-- SECTION DES ARTICLES -->
            <div class="cart-items-card">
                <div class="cart-items-header">
                    <h2 class="cart-items-title">Articles dans votre panier</h2>
                    <span class="cart-items-count" id="cartItemsCount">0 article(s)</span>
                </div>
                
                <div id="cartItemsContainer">
                    <!-- Le panier sera chargé par JavaScript -->
                </div>
            </div>
            
            <!-- RÉSUMÉ DU PANIER -->
            <div class="cart-summary-card">
                <h2 class="summary-title">Résumé de la commande</h2>
                
                <div class="summary-items" id="summaryItems">
                    <!-- Les articles du résumé seront chargés ici -->
                </div>
                
                <div class="summary-total">
                    <span class="total-label">Total :</span>
                    <span class="total-value" id="cartTotalValue">0.00 €</span>
                </div>
                
                <div class="promo-badge" id="promoBadge" style="display: none;">
                    <i class="bi bi-truck"></i> Livraison gratuite incluse !
                </div>
                
                <div class="cart-actions">
                    <a href="items.php" class="btn-continue-shopping">
                        <i class="bi bi-arrow-left"></i> Continuer mes achats
                    </a>
                    
                    <a href="cart.php" class="btn-checkout" id="checkoutBtn">
                        <i class="bi bi-credit-card"></i> Procéder au paiement
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Données des produits (DOIT ÊTRE LES MÊMES que dans items.php)
const products = {
    1: {
        id: 1,
        name: "iPhone 15 Pro",
        price: 999.99,
        image: "iphone15pro.jpg",
        category: "Smartphones"
    },
    2: {
        id: 2,
        name: "Samsung Galaxy S23 Ultra",
        price: 849.99,
        image: "s23ultra.jpg",
        category: "Smartphones"
    },
    3: {
        id: 3,
        name: "MacBook Pro 14\"",
        price: 1999.99,
        image: "macbookpro.jpg",
        category: "Laptops"
    },
    4: {
        id: 4,
        name: "Sony WH-1000XM5",
        price: 349.99,
        image: "sonyheadphones.jpg",
        category: "Audio"
    }
};

// Variables globales
let cart = [];

// Charger le panier depuis localStorage
function loadCart() {
    const savedCart = localStorage.getItem('techshop_cart');
    if (savedCart) {
        cart = JSON.parse(savedCart);
        renderCart();
    } else {
        showEmptyCart();
    }
}

// Afficher le panier vide
function showEmptyCart() {
    document.getElementById('cartItemsCount').textContent = '0 article(s)';
    document.getElementById('cartTotalValue').textContent = '0.00 €';
    document.getElementById('promoBadge').style.display = 'none';
    document.getElementById('checkoutBtn').style.display = 'none';
    
    document.getElementById('cartItemsContainer').innerHTML = `
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="bi bi-cart-x"></i>
            </div>
            <h3 class="empty-cart-title">Votre panier est vide</h3>
            <p class="empty-cart-message">Ajoutez des produits pour commencer vos achats</p>
            <a href="items.php" class="btn-checkout">
                <i class="bi bi-bag-plus"></i> Découvrir nos produits
            </a>
        </div>
    `;
    
    document.getElementById('summaryItems').innerHTML = '';
}

// Afficher le panier
function renderCart() {
    if (cart.length === 0) {
        showEmptyCart();
        return;
    }
    
    let cartHTML = '';
    let summaryHTML = '';
    let total = 0;
    let totalItems = 0;
    
    cart.forEach((item, index) => {
        const product = products[item.id];
        if (!product) return;
        
        const subtotal = product.price * item.quantity;
        total += subtotal;
        totalItems += item.quantity;
        
        // HTML pour l'article
        cartHTML += `
            <div class="cart-item" data-product-id="${item.id}" data-index="${index}">
                <div class="cart-item-image">
                    <img src="../images/products/${product.image}" alt="${product.name}">
                </div>
                
                <div class="cart-item-details">
                    <a href="product.php?id=${item.id}" class="cart-item-name">
                        ${product.name}
                    </a>
                    <span class="cart-item-category">${product.category}</span>
                    <span class="cart-item-price">${product.price.toFixed(2).replace('.', ',')} €</span>
                </div>
                
                <div class="cart-item-actions">
                    <div class="quantity-control">
                        <button type="button" class="quantity-btn minus-btn" onclick="updateQuantity(${index}, -1)">-</button>
                        <input type="number" 
                               class="quantity-input" 
                               value="${item.quantity}" 
                               min="1" 
                               max="10"
                               id="qty-${index}">
                        <button type="button" class="quantity-btn plus-btn" onclick="updateQuantity(${index}, 1)">+</button>
                    </div>
                    
                    <button class="remove-btn" onclick="removeFromCart(${index})">
                        <i class="bi bi-trash"></i> Retirer
                    </button>
                    
                    <div class="cart-item-subtotal">
                        ${subtotal.toFixed(2).replace('.', ',')} €
                    </div>
                </div>
            </div>
        `;
        
        // HTML pour le résumé
        summaryHTML += `
            <div class="summary-item">
                <span class="summary-label">${product.name} (x${item.quantity})</span>
                <span class="summary-value">${subtotal.toFixed(2).replace('.', ',')} €</span>
            </div>
        `;
    });
    
    // Mettre à jour l'affichage
    document.getElementById('cartItemsCount').textContent = `${totalItems} article(s)`;
    document.getElementById('cartTotalValue').textContent = `${total.toFixed(2).replace('.', ',')} €`;
    document.getElementById('cartItemsContainer').innerHTML = cartHTML;
    document.getElementById('summaryItems').innerHTML = summaryHTML;
    document.getElementById('checkoutBtn').style.display = 'block';
    
    // Afficher la promo si total > 100
    if (total > 100) {
        document.getElementById('promoBadge').style.display = 'block';
    } else {
        document.getElementById('promoBadge').style.display = 'none';
    }
}

// Mettre à jour la quantité
function updateQuantity(index, change) {
    let newQty = cart[index].quantity + change;
    
    if (newQty < 1) newQty = 1;
    if (newQty > 10) newQty = 10;
    
    cart[index].quantity = newQty;
    document.getElementById(`qty-${index}`).value = newQty;
    
    // Sauvegarder et mettre à jour
    saveCart();
    renderCart();
}

// Retirer un article
function removeFromCart(index) {
    if (confirm('Êtes-vous sûr de vouloir retirer cet article de votre panier ?')) {
        cart.splice(index, 1);
        saveCart();
        renderCart();
    }
}

// Sauvegarder le panier dans localStorage
function saveCart() {
    localStorage.setItem('techshop_cart', JSON.stringify(cart));
}

// Initialiser
document.addEventListener('DOMContentLoaded', function() {
    loadCart();
    
    // Gérer les changements de quantité via input
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('quantity-input')) {
            const index = parseInt(e.target.id.split('-')[1]);
            let newQty = parseInt(e.target.value);
            
            if (isNaN(newQty) || newQty < 1) newQty = 1;
            if (newQty > 10) newQty = 10;
            
            cart[index].quantity = newQty;
            e.target.value = newQty;
            saveCart();
            renderCart();
        }
    });
});
</script>

<?php
require_once '../include/footer.php';
?>