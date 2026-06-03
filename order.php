<?php
session_start();
include 'php/config.php';

// Cart initialize
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if(isset($_GET['add'])) {
    $id = intval($_GET['add']);
    if(isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
    header("Location: order.php");
    exit();
}

// Remove from cart
if(isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    unset($_SESSION['cart'][$id]);
    header("Location: order.php");
    exit();
}

// Update quantities
if(isset($_POST['update_cart'])) {
    foreach($_POST['qty'] as $id => $qty) {
        if($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = intval($qty);
        }
    }
    header("Location: order.php");
    exit();
}

// Place order
if(isset($_POST['place_order'])) {
    $total = floatval($_POST['total']);
    $order_query = "INSERT INTO orders (total_price, created_at) VALUES ($total, NOW())";
    mysqli_query($conn, $order_query);
    $order_id = mysqli_insert_id($conn);
    
    foreach($_SESSION['cart'] as $item_id => $qty) {
        $ins = "INSERT INTO order_items (order_id, item_id, quantity) VALUES ($order_id, $item_id, $qty)";
        mysqli_query($conn, $ins);
    }
    $_SESSION['cart'] = [];
    $success_msg = "✅ Order placed! Your order ID: #$order_id";
}

// Get all menu items
$menu_query = "SELECT * FROM menu_items";
$menu_result = mysqli_query($conn, $menu_query);

// Get cart details
$cart_items = [];
$total = 0;
foreach($_SESSION['cart'] as $id => $qty) {
    $item_query = "SELECT * FROM menu_items WHERE id = $id";
    $res = mysqli_query($conn, $item_query);
    $item = mysqli_fetch_assoc($res);
    if($item) {
        $item['quantity'] = $qty;
        $item['subtotal'] = $item['price'] * $qty;
        $total += $item['subtotal'];
        $cart_items[] = $item;
    }
}

include 'php/header.php';
?>

<div class="container order-page">
    <h1 class="page-title">🛒 Place Your <span class="accent">Order</span></h1>
    
    <?php if(isset($success_msg)): ?>
        <div class="success-message" style="background:#2e7d32; color:white; padding:15px; border-radius:10px; margin-bottom:20px;">
            <?php echo $success_msg; ?>
        </div>
    <?php endif; ?>
    
    <div class="order-container">
        <!-- Menu Items -->
        <div class="menu-section">
            <input type="text" id="searchInput" placeholder="🔍 Search food..." class="search-bar">
            <div class="category-filters" id="categoryFilters">
                <button class="filter-btn active" data-cat="all">All</button>
                <?php 
                $cats = ['Pakistani','Indian','Chinese','Italian','Drinks','Sweets','Cakes'];
                foreach($cats as $cat): ?>
                    <button class="filter-btn" data-cat="<?php echo $cat; ?>"><?php echo $cat; ?></button>
                <?php endforeach; ?>
            </div>
            
            <div class="dishes-grid" id="menuGrid">
                <?php while($item = mysqli_fetch_assoc($menu_result)): ?>
                <div class="food-card menu-item" data-name="<?php echo strtolower($item['name']); ?>" data-cat="<?php echo $item['category']; ?>">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                    <div class="card-content">
                        <h3><?php echo $item['name']; ?></h3>
                        <p><?php echo substr($item['description'], 0, 60); ?></p>
                        <div class="price">$<?php echo number_format($item['price'], 2); ?></div>
                        <a href="order.php?add=<?php echo $item['id']; ?>" class="btn-small">➕ Add to Cart</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        
        <!-- Cart -->
        <div class="cart-section">
            <h2>🛒 Your Cart</h2>
            <?php if(empty($cart_items)): ?>
                <p>Cart is empty. Add some delicious items!</p>
            <?php else: ?>
                <form method="POST">
                    <?php foreach($cart_items as $item): ?>
                    <div class="cart-item">
                        <span><?php echo $item['name']; ?></span>
                        <input type="number" name="qty[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="0" style="width:60px;">
                        <span>$<?php echo number_format($item['subtotal'], 2); ?></span>
                        <a href="order.php?remove=<?php echo $item['id']; ?>" style="color:red;">🗑️</a>
                    </div>
                    <?php endforeach; ?>
                    <div class="cart-total"><strong>Total: $<?php echo number_format($total, 2); ?></strong></div>
                    <button type="submit" name="update_cart" class="btn-small">Update Cart</button>
                    <button type="submit" name="place_order" class="btn-primary" style="margin-top:10px;">Confirm Order</button>
                    <input type="hidden" name="total" value="<?php echo $total; ?>">
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Search filter
document.getElementById('searchInput')?.addEventListener('keyup', function() {
    let val = this.value.toLowerCase();
    document.querySelectorAll('.menu-item').forEach(el => {
        let name = el.getAttribute('data-name');
        el.style.display = name.includes(val) ? 'block' : 'none';
    });
});

// Category filter
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        let cat = this.getAttribute('data-cat');
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        document.querySelectorAll('.menu-item').forEach(el => {
            let itemCat = el.getAttribute('data-cat');
            if(cat === 'all' || itemCat === cat) el.style.display = 'block';
            else el.style.display = 'none';
        });
    });
});
</script>

<?php include 'php/footer.php'; ?>