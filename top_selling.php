<?php
include 'php/config.php';
include 'php/header.php';

$query = "SELECT mi.*, COUNT(oi.id) as total_sold 
          FROM menu_items mi 
          LEFT JOIN order_items oi ON mi.id = oi.item_id 
          GROUP BY mi.id 
          ORDER BY total_sold DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container">
    <h1 class="page-title">⭐ Top Selling & <span class="accent">Hot Deals</span></h1>
    <div class="dishes-grid">
        <?php 
        $count = 0;
        while($item = mysqli_fetch_assoc($result)): 
            $count++;
        ?>
        <div class="food-card <?php echo ($count <= 3) ? 'hot-deal' : ''; ?>">
            <?php if($count <= 3): ?>
                <span class="badge hot">🔥 Hot Deal</span>
            <?php elseif($item['total_sold'] > 0): ?>
                <span class="badge">Best Seller</span>
            <?php endif; ?>
            
            <?php if($count == 1): ?>
                <span class="discount-tag">-15%</span>
            <?php endif; ?>
            
            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
            <div class="card-content">
                <h3><?php echo $item['name']; ?></h3>
                <p><?php echo substr($item['description'], 0, 100); ?></p>
                <div class="price">
                    <?php if($count == 1): ?>
                        <span class="old-price">$<?php echo number_format($item['price'], 2); ?></span>
                        <span class="new-price">$<?php echo number_format($item['price'] * 0.85, 2); ?></span>
                    <?php else: ?>
                        $<?php echo number_format($item['price'], 2); ?>
                    <?php endif; ?>
                </div>
                <a href="order.php?add=<?php echo $item['id']; ?>" class="btn-small">Order Now</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'php/footer.php'; ?>