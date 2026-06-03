<?php
session_start();
include 'php/config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Add item
if(isset($_POST['add_item'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = floatval($_POST['price']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    
    $query = "INSERT INTO menu_items (name, category, price, description, image) 
              VALUES ('$name', '$category', $price, '$desc', '$image')";
    mysqli_query($conn, $query);
    header("Location: admin.php");
    exit();
}

// Delete item
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM menu_items WHERE id = $id");
    header("Location: admin.php");
    exit();
}

// Edit item
if(isset($_POST['edit_item'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = floatval($_POST['price']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    
    $query = "UPDATE menu_items SET name='$name', category='$category', price=$price, description='$desc', image='$image' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: admin.php");
    exit();
}

// Get all items
$items = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY id DESC");

include 'php/header.php';
?>

<div class="container admin-panel">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>🔧 Admin Panel - Manage Menu</h1>
        <div>
            <span style="color: #ff6b35; margin-right: 15px;">👋 Welcome, <?php echo $_SESSION['admin_name']; ?></span>
            <a href="admin_logout.php" style="background: #c62828; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none;">Logout</a>
        </div>
    </div>
    
    <!-- Add New Item Form -->
    <div style="background:#1e1e1e; padding:20px; border-radius:12px; margin-bottom:30px;">
        <h3>➕ Add New Item</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="Item Name" required style="width:100%; padding:8px; margin:5px 0;">
            <select name="category" required style="width:100%; padding:8px; margin:5px 0;">
                <option>Pakistani</option><option>Indian</option><option>Chinese</option>
                <option>Italian</option><option>Drinks</option><option>Sweets</option><option>Cakes</option>
            </select>
            <input type="number" step="0.01" name="price" placeholder="Price" required style="width:100%; padding:8px; margin:5px 0;">
            <textarea name="description" placeholder="Description" rows="3" style="width:100%; padding:8px; margin:5px 0;"></textarea>
            <input type="text" name="image" placeholder="Image URL" value="https://via.placeholder.com/300x200" style="width:100%; padding:8px; margin:5px 0;">
            <button type="submit" name="add_item" class="btn-primary" style="margin-top:10px;">Add Item</button>
        </form>
    </div>
    
    <!-- Existing Items Table -->
    <h3>📋 Existing Menu Items</h3>
    <div style="overflow-x: auto;">
        <table style="width:100%; border-collapse:collapse; background:#1e1e1e; border-radius:12px; overflow:hidden;">
            <thead style="background:#ff6b35;">
                <tr>
                    <th style="padding:10px;">ID</th>
                    <th style="padding:10px;">Name</th>
                    <th style="padding:10px;">Category</th>
                    <th style="padding:10px;">Price</th>
                    <th style="padding:10px;">Image</th>
                    <th style="padding:10px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($items)): ?>
                <tr style="border-bottom:1px solid #333;">
                    <td style="padding:10px;"><?php echo $row['id']; ?></td>
                    <td style="padding:10px;"><?php echo htmlspecialchars($row['name']); ?></td>
                    <td style="padding:10px;"><?php echo $row['category']; ?></td>
                    <td style="padding:10px;">$<?php echo $row['price']; ?></td>
                    <td style="padding:10px;">
                        <img src="<?php echo $row['image']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                    </td>
                    <td style="padding:10px;">
                        <a href="admin.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this item?')" style="color:#ff6b35; text-decoration:none;">🗑️ Delete</a>
                        <button onclick="toggleEdit(<?php echo $row['id']; ?>)" style="background:#ff6b35; border:none; padding:5px 10px; border-radius:5px; margin-left:10px; cursor:pointer;">✏️ Edit</button>
                        
                        <!-- Edit Form (hidden by default) -->
                        <div id="edit-<?php echo $row['id']; ?>" style="display:none; margin-top:10px; padding:10px; background:#2a2a2a; border-radius:8px;">
                            <form method="POST" style="display:flex; flex-wrap:wrap; gap:10px;">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" placeholder="Name" style="padding:5px;">
                                <select name="category" style="padding:5px;">
                                    <option <?php echo $row['category']=='Pakistani'?'selected':''; ?>>Pakistani</option>
                                    <option <?php echo $row['category']=='Indian'?'selected':''; ?>>Indian</option>
                                    <option <?php echo $row['category']=='Chinese'?'selected':''; ?>>Chinese</option>
                                    <option <?php echo $row['category']=='Italian'?'selected':''; ?>>Italian</option>
                                    <option <?php echo $row['category']=='Drinks'?'selected':''; ?>>Drinks</option>
                                    <option <?php echo $row['category']=='Sweets'?'selected':''; ?>>Sweets</option>
                                    <option <?php echo $row['category']=='Cakes'?'selected':''; ?>>Cakes</option>
                                </select>
                                <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" placeholder="Price" style="width:80px; padding:5px;">
                                <input type="text" name="description" value="<?php echo htmlspecialchars($row['description']); ?>" placeholder="Description" style="width:200px; padding:5px;">
                                <input type="text" name="image" value="<?php echo $row['image']; ?>" placeholder="Image URL" style="width:150px; padding:5px;">
                                <button type="submit" name="edit_item" style="background:#4caf50; border:none; padding:5px 15px; border-radius:5px;">Save</button>
                                <button type="button" onclick="toggleEdit(<?php echo $row['id']; ?>)" style="background:#666; border:none; padding:5px 15px; border-radius:5px;">Cancel</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleEdit(id) {
    var editDiv = document.getElementById('edit-' + id);
    if(editDiv.style.display === 'none') {
        editDiv.style.display = 'block';
    } else {
        editDiv.style.display = 'none';
    }
}
</script>

<?php include 'php/footer.php'; ?>