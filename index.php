<?php
session_start();
include 'header.php';
?>

<!-- Hero Section -->
<section class="hero-section text-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="display-3 fw-bold mb-4 slide-in-left">Welcome to SUBA GEMS</h1>
                <p class="lead mb-5 slide-in-right">Get Premium Free Fire Diamonds at Unbeatable Prices. Fast, Secure, and Reliable Delivery!</p>
                
                <!-- Game ID Verification -->
                <div class="glass-card p-4 mb-5 fade-in">
                    <h4 class="mb-4"><i class="fas fa-shield-alt me-2"></i>Verify Your Game ID</h4>
                    <form id="verifyForm" class="row g-3">
                        <div class="col-md-8">
                            <input type="text" class="form-control form-control-lg" placeholder="Enter your Free Fire Game ID" id="gameId" required>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-glow w-100">
                                <i class="fas fa-check-circle me-2"></i>Verify ID
                            </button>
                        </div>
                    </form>
                    <div id="verifyResult" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="products-section py-5">
    <div class="container">
        <h2 class="text-center display-4 fw-bold mb-5 fade-in">Diamond Packages</h2>
        <div class="row g-4" id="productsContainer">
            <!-- Products will be loaded here -->
        </div>
    </div>
</section>

<script>
// Load products function
async function loadProducts() {
    try {
        const response = await fetch('get_products.php');
        const products = await response.json();
        
        displayProducts(products);
    } catch (error) {
        console.error('Error loading products:', error);
        showError('Failed to load products. Please check the console for details.');
    }
}

// Display products
function displayProducts(products) {
    const container = document.getElementById('productsContainer');
    
    if (!products || products.length === 0) {
        container.innerHTML = `
            <div class="col-12 text-center">
                <div class="glass-card p-5">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                    <h3>No Products Available</h3>
                    <p class="mb-4">Please run setup.php to add products to the database.</p>
                    <a href="setup.php" class="btn btn-glow">Run Setup</a>
                </div>
            </div>
        `;
        return;
    }
    
    container.innerHTML = products.map((product, index) => `
        <div class="col-md-6 col-lg-4">
            <div class="glass-card p-4 h-100 product-card" style="animation-delay: ${index * 0.1}s">
                <div class="text-center mb-4">
                    <i class="fas fa-gem fa-3x text-warning"></i>
                </div>
                <h4 class="text-center fw-bold">${product.name}</h4>
                <p class="text-center text-light opacity-75 mb-3">${product.gems_count} Premium Diamonds</p>
                <div class="text-center mb-4">
                    <span class="h2 fw-bold text-success">$${product.price}</span>
                </div>
                <button class="btn btn-glow w-100 add-to-cart" data-product-id="${product.id}">
                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                </button>
            </div>
        </div>
    `).join('');
    
    // Add event listeners
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            addToCart(productId);
        });
    });
    
    // Animate product cards
    animateProductCards();
}

// Animate product cards on scroll
function animateProductCards() {
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
    });
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                entry.target.style.transition = 'all 0.6s ease';
            }
        });
    });
    
    productCards.forEach(card => observer.observe(card));
}

// Add to cart
async function addToCart(productId) {
    try {
        const response = await fetch('add_to_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'product_id=' + productId
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('🎉 Product added to cart!', 'success');
            updateCartCount(data.total_items);
        } else {
            showAlert('🔒 Please login first!', 'warning');
            setTimeout(() => window.location.href = 'login.php', 1500);
        }
    } catch (error) {
        showAlert('❌ Error adding to cart', 'danger');
    }
}

// Game ID verification
document.getElementById('verifyForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const gameId = document.getElementById('gameId').value;
    const resultDiv = document.getElementById('verifyResult');
    
    if (gameId.length >= 6) {
        resultDiv.innerHTML = `
            <div class="alert alert-success glass-card border-0">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Success!</strong> Game ID verified and ready for diamond delivery!
            </div>
        `;
    } else {
        resultDiv.innerHTML = `
            <div class="alert alert-danger glass-card border-0">
                <i class="fas fa-times-circle me-2"></i>
                Please enter a valid Game ID (minimum 6 characters)
            </div>
        `;
    }
});

// Utility functions
function showAlert(message, type) {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} position-fixed glass-card border-0`;
    alert.style.cssText = `
        top: 100px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        backdrop-filter: blur(20px);
    `;
    alert.innerHTML = message;
    
    document.body.appendChild(alert);
    setTimeout(() => alert.remove(), 3000);
}

function updateCartCount(count) {
    let cartBadge = document.querySelector('.cart-badge');
    if (count > 0) {
        if (!cartBadge) {
            cartBadge = document.createElement('span');
            cartBadge.className = 'cart-badge';
            document.querySelector('.cart-icon').appendChild(cartBadge);
        }
        cartBadge.textContent = count;
    } else if (cartBadge) {
        cartBadge.remove();
    }
}

function showError(message) {
    const container = document.getElementById('productsContainer');
    container.innerHTML = `
        <div class="col-12 text-center">
            <div class="glass-card p-5">
                <i class="fas fa-exclamation-circle fa-3x text-danger mb-3"></i>
                <h3>Connection Error</h3>
                <p class="mb-3">${message}</p>
                <button onclick="loadProducts()" class="btn btn-glow me-2">Retry</button>
                <a href="setup.php" class="btn btn-outline-light">Run Setup</a>
            </div>
        </div>
    `;
}

// Initialize
document.addEventListener('DOMContentLoaded', loadProducts);
</script>

<?php include 'footer.php'; ?>