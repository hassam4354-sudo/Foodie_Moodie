<?php
include 'php/config.php';
include 'php/header.php';

$categories = ['Pakistani', 'Indian', 'Chinese', 'Italian', 'Drinks', 'Sweets', 'Cakes'];
?>

<div class="container">
    <h1 class="page-title">Our <span class="accent">Menu</span></h1>
    
    <?php foreach($categories as $category): ?>
        <?php 
        $query = "SELECT * FROM menu_items WHERE category = '$category'";
        $result = mysqli_query($conn, $query);
        $count = mysqli_num_rows($result);
        ?>
        
        <?php if($count > 0): ?>
        <section class="menu-category">
            <h2 class="category-heading"><?php echo $category; ?> Cuisine</h2>
            <div class="dishes-grid">
                <?php while($item = mysqli_fetch_assoc($result)): ?>
                <div class="food-card">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                    <div class="card-content">
                        <h3><?php echo $item['name']; ?></h3>
                        <p><?php echo $item['description']; ?></p>
                        <div class="price">$<?php echo number_format($item['price'], 2); ?></div>
                        <a href="order.php?add=<?php echo $item['id']; ?>" class="btn-small">Add to Cart</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </section>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<?php include 'php/footer.php'; ?>