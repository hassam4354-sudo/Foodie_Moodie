<?php
include 'php/config.php';

// New items array
$new_items = [
    // Pakistani
    ['name' => 'Chicken Karahi', 'description' => 'Fresh chicken cooked in traditional karahi with spices', 'price' => 15.99, 'category' => 'Pakistani', 'image' => 'images/karahi.jpg'],
    ['name' => 'Chapli Kabab', 'description' => 'Spicy flattened beef kabab', 'price' => 11.99, 'category' => 'Pakistani', 'image' => 'images/chapli.jpg'],
    ['name' => 'Aloo Gosht', 'description' => 'Tender meat with potatoes in rich gravy', 'price' => 13.99, 'category' => 'Pakistani', 'image' => 'images/aloo_gosht.jpg'],
    
    // Indian
    ['name' => 'Chicken Tikka Masala', 'description' => 'Grilled chicken in creamy spiced tomato gravy', 'price' => 14.99, 'category' => 'Indian', 'image' => 'images/tikka_masala.jpg'],
    ['name' => 'Palak Paneer', 'description' => 'Fresh spinach with cottage cheese', 'price' => 11.99, 'category' => 'Indian', 'image' => 'images/palak_paneer.jpg'],
    ['name' => 'Samosa', 'description' => 'Crispy pastry filled with spiced potatoes', 'price' => 4.99, 'category' => 'Indian', 'image' => 'images/samosa.jpg'],
    
    // Chinese
    ['name' => 'Sweet & Sour Chicken', 'description' => 'Crispy chicken with tangy sauce', 'price' => 13.99, 'category' => 'Chinese', 'image' => 'images/sweet_sour.jpg'],
    ['name' => 'Egg Fried Rice', 'description' => 'Fried rice with egg and vegetables', 'price' => 9.99, 'category' => 'Chinese', 'image' => 'images/fried_rice.jpg'],
    ['name' => 'Hot & Sour Soup', 'description' => 'Spicy and tangy vegetable soup', 'price' => 5.99, 'category' => 'Chinese', 'image' => 'images/hot_sour.jpg'],
    
    // Italian
    ['name' => 'Fettuccine Alfredo', 'description' => 'Creamy parmesan cheese pasta', 'price' => 16.99, 'category' => 'Italian', 'image' => 'images/alfredo.jpg'],
    ['name' => 'Tiramisu', 'description' => 'Classic Italian coffee dessert', 'price' => 7.99, 'category' => 'Italian', 'image' => 'images/tiramisu.jpg'],
    ['name' => 'Lasagna', 'description' => 'Layered pasta with meat sauce and cheese', 'price' => 17.99, 'category' => 'Italian', 'image' => 'images/lasagna.jpg'],
    
    // Drinks
    ['name' => 'Strawberry Shake', 'description' => 'Fresh strawberry milkshake', 'price' => 5.99, 'category' => 'Drinks', 'image' => 'images/strawberry_shake.jpg'],
    ['name' => 'Green Tea', 'description' => 'Healthy jasmine green tea', 'price' => 3.49, 'category' => 'Drinks', 'image' => 'images/green_tea.jpg'],
    ['name' => 'Mint Margarita', 'description' => 'Refreshing mint lemonade', 'price' => 4.49, 'category' => 'Drinks', 'image' => 'images/mint_margarita.jpg'],
    
    // Sweets
    ['name' => 'Kheer', 'description' => 'Traditional rice pudding with nuts', 'price' => 4.99, 'category' => 'Sweets', 'image' => 'images/kheer.jpg'],
    ['name' => 'Barfi', 'description' => 'Milk powder sweet with cardamom', 'price' => 5.49, 'category' => 'Sweets', 'image' => 'images/barfi.jpg'],
    ['name' => 'Ladoo', 'description' => 'Sweet round gram flour balls', 'price' => 4.49, 'category' => 'Sweets', 'image' => 'images/ladoo.jpg'],
    
    // Cakes
    ['name' => 'Cheesecake', 'description' => 'New York style creamy cheesecake', 'price' => 6.99, 'category' => 'Cakes', 'image' => 'images/cheesecake.jpg'],
    ['name' => 'Black Forest', 'description' => 'Chocolate cake with cherries', 'price' => 8.49, 'category' => 'Cakes', 'image' => 'images/black_forest.jpg'],
    ['name' => 'Vanilla Sponge', 'description' => 'Light vanilla cake with buttercream', 'price' => 7.49, 'category' => 'Cakes', 'image' => 'images/vanilla.jpg'],
];

// Insert items
foreach ($new_items as $item) {
    $name = mysqli_real_escape_string($conn, $item['name']);
    $description = mysqli_real_escape_string($conn, $item['description']);
    $price = $item['price'];
    $category = mysqli_real_escape_string($conn, $item['category']);
    $image = mysqli_real_escape_string($conn, $item['image']);
    
    $query = "INSERT INTO menu_items (name, description, price, category, image) 
              VALUES ('$name', '$description', '$price', '$category', '$image')";
    
    if (mysqli_query($conn, $query)) {
        echo "✓ Added: $name <br>";
    } else {
        echo "✗ Error adding $name: " . mysqli_error($conn) . "<br>";
    }
}

mysqli_close($conn);
echo "<br><br>✅ All items added successfully!";
?>