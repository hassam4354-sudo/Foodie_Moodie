<?php
session_start();
include 'php/config.php';

// Check if admins table exists
$check_table = "SHOW TABLES LIKE 'admins'";
$table_check = mysqli_query($conn, $check_table);

if(mysqli_num_rows($table_check) == 0) {
    header("Location: admin_register.php");
    exit();
}

// Redirect if already logged in
if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit();
}

$error = '';

// Handle Login
if(isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM admins WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if($result && mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        if(password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header("Location: admin.php");
            exit();
        } else {
            $error = "❌ Invalid password!";
        }
    } else {
        $error = "❌ Email not found!";
    }
}

include 'php/header.php';
?>

<style>
    .auth-container {
        max-width: 500px;
        margin: 60px auto;
        background: #1e1e1e;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    }
    .auth-container h2 {
        text-align: center;
        margin-bottom: 30px;
        font-size: 28px;
    }
    .auth-container h2 .accent {
        color: #ff6b35;
    }
    .auth-container input {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        background: #2a2a2a;
        border: 1px solid #444;
        border-radius: 8px;
        color: white;
        font-size: 16px;
    }
    .auth-container input:focus {
        outline: none;
        border-color: #ff6b35;
    }
    .auth-container button {
        width: 100%;
        padding: 12px;
        margin-top: 20px;
        font-size: 18px;
    }
    .auth-link {
        text-align: center;
        margin-top: 20px;
        color: #aaa;
    }
    .auth-link a {
        color: #ff6b35;
        text-decoration: none;
    }
    .auth-link a:hover {
        text-decoration: underline;
    }
    .error-msg {
        background: #c62828;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
    }
    .success-msg {
        background: #2e7d32;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: bold;
    }
</style>

<div class="container">
    <div class="auth-container">
        <h2>🔐 Admin <span class="accent">Login</span></h2>
        
        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if(isset($_GET['registered']) && $_GET['registered'] == 1): ?>
            <div class="success-msg">
                ✅ Registration Successful! <br>
                Your account has been created. Please login below.
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['error']) && $_GET['error'] == 'login_required'): ?>
            <div class="error-msg">
                ⚠️ Please login first to access admin panel.
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn-primary">Login to Admin Panel</button>
        </form>
        
        <div class="auth-link">
            Don't have an account? <a href="admin_register.php">Register here</a>
        </div>
        <div class="auth-link">
            <a href="index.php">← Back to Website</a>
        </div>
    </div>
</div>

<?php include 'php/footer.php'; ?>