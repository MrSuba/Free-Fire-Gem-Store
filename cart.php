<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

// Handle cart actions
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
    header("Location: cart.php");
    exit();
}

if (isset($_POST['update_quantity'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    header("Location: cart.php");
    exit();
}

// Get cart items
$cart_items = [];
$total = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = implode(',', array_keys($_SESSION['cart']));
    $sql = "SELECT * FROM products WHERE id IN ($product_ids)";
    $result = $conn->query($sql);
    
    while ($product = $result->fetch_assoc()) {
        $quantity = $_SESSION['cart'][$product['id']];
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;
        
        $cart_items[] = [
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}

include 'header.php';
?>

<div class="container py-5">
    <h2 class="text-center display-4 fw-bold mb-5 text-white">Shopping Cart</h2>
    
    <?php if (empty($cart_items)): ?>
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <h3>Your cart is empty</h3>
                <p class="text-muted">Add some diamonds to get started!</p>
                <a href="index.php" class="btn btn-primary">Shop Now</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-8">
                <?php foreach ($cart_items as $item): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <i class="fas fa-gem fa-2x text-primary"></i>
                                </div>
                                <div class="col-md-4">
                                    <h5><?php echo $item['product']['name']; ?></h5>
                                    <p class="text-muted"><?php echo $item['product']['gems_count']; ?> Diamonds</p>
                                </div>
                                <div class="col-md-3">
                                    <form method="POST" class="d-flex">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="form-control">
                                        <button type="submit" name="update_quantity" class="btn btn-sm btn-primary ms-2">Update</button>
                                    </form>
                                </div>
                                <div class="col-md-2">
                                    <strong>$<?php echo number_format($item['subtotal'], 2); ?></strong>
                                </div>
                                <div class="col-md-1">
                                    <a href="cart.php?remove=<?php echo $item['product']['id']; ?>" class="btn btn-danger btn-sm">×</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>$<?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong>$<?php echo number_format($total, 2); ?></strong>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Game ID:</label>
                            <input type="text" class="form-control" value="<?php echo $_SESSION['game_id']; ?>" readonly>
                        </div>
                        <button class="btn btn-success w-100" onclick="checkout()">Checkout</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function checkout() {
    if (confirm('Confirm purchase?')) {
        alert('Order placed! Diamonds will be delivered soon.');
        window.location.href = 'clear_cart.php';
    }
}
</script>

<?php include 'footer.php'; ?>