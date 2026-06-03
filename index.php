<?php
include 'php/config.php';
include 'php/header.php';

// Featured dishes (4 random ya specific)
$featured_query = "SELECT * FROM menu_items LIMIT 4";
$featured_result = mysqli_query($conn, $featured_query);

// Top selling items (jo zyada bike hain)
$top_query = "SELECT mi.*, COUNT(oi.id) as total_sold 
              FROM menu_items mi 
              LEFT JOIN order_items oi ON mi.id = oi.item_id 
              GROUP BY mi.id 
              ORDER BY total_sold DESC 
              LIMIT 4";
$top_result = mysqli_query($conn, $top_query);
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Craving Something <span class="accent">Delicious?</span></h1>
        <p>Experience authentic flavors from around the world — served with love & spice.</p>
        <a href="order.php" class="btn-primary">Order Now <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<!-- Categories Preview -->
<section class="categories-preview">
    <div class="container">
        <h2 class="section-title">Explore <span class="accent">Cuisines</span></h2>
        <div class="category-grid">
            <div class="category-card"><i class="fas fa-utensils"></i><h3>Pakistani</h3><p>Spicy & aromatic</p></div>
            <div class="category-card"><i class="fas fa-mask"></i><h3>Indian</h3><p>Rich curries</p></div>
            <div class="category-card"><i class="fas fa-dragon"></i><h3>Chinese</h3><p>Wok tossed</p></div>
            <div class="category-card"><i class="fas fa-pizza-slice"></i><h3>Italian</h3><p>Pasta & pizza</p></div>
            <div class="category-card"><i class="fas fa-coffee"></i><h3>Drinks</h3><p>Refreshing sips</p></div>
            <div class="category-card"><i class="fas fa-cake-candles"></i><h3>Sweets</h3><p>Sweet treats</p></div>
            <div class="category-card"><i class="fas fa-birthday-cake"></i><h3>Cakes</h3><p>Celebrations</p></div>
        </div>
    </div>
</section>

<!-- Featured Dishes -->
<section class="featured-dishes">
    <div class="container">
        <h2 class="section-title">🔥 Featured <span class="accent">Dishes</span></h2>
        <div class="dishes-grid">
            <?php while($item = mysqli_fetch_assoc($featured_result)): ?>
            <div class="food-card">
                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                <div class="card-content">
                    <h3><?php echo $item['name']; ?></h3>
                    <p><?php echo substr($item['description'], 0, 80); ?>...</p>
                    <div class="price">$<?php echo $item['price']; ?></div>
                    <a href="order.php?add=<?php echo $item['id']; ?>" class="btn-small">Order Now</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Top Selling -->
<section class="top-selling">
    <div class="container">
        <h2 class="section-title">🏆 Top <span class="accent">Selling</span></h2>
        <div class="dishes-grid">
            <?php while($item = mysqli_fetch_assoc($top_result)): ?>
            <div class="food-card">
                <span class="badge">Best Seller</span>
                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                <div class="card-content">
                    <h3><?php echo $item['name']; ?></h3>
                    <p><?php echo substr($item['description'], 0, 80); ?></p>
                    <div class="price">$<?php echo $item['price']; ?></div>
                    <a href="order.php?add=<?php echo $item['id']; ?>" class="btn-small">Order Now</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Offers Banner -->
<section class="offers-banner">
    <div class="container">
        <div class="offer-content">
            <h3>Limited Time Deal!</h3>
            <p>Get 20% OFF on orders above $35. Use code: <strong>MOODIE20</strong></p>
            <a href="order.php" class="btn-secondary">Order Now</a>
        </div>
    </div>
</section>

<?php include 'php/footer.php'; ?>