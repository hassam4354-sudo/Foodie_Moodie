<?php
session_start();
include 'php/config.php';

// Create table if not exists
$create_table = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $create_table);

// Redirect if already logged in
if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit();
}

$error = '';
$success = '';

// Handle Registration
if(isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if($password !== $confirm_password) {
        $error = "❌ Passwords do not match!";
    } elseif(strlen($password) < 6) {
        $error = "❌ Password must be at least 6 characters!";
    } else {
        $check_email = "SELECT id FROM admins WHERE email = '$email'";
        $email_check = mysqli_query($conn, $check_email);
        
        if($email_check && mysqli_num_rows($email_check) > 0) {
            $error = "❌ Email already registered!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert = "INSERT INTO admins (name, email, password) VALUES ('$name', '$email', '$hashed_password')";
            
            if(mysqli_query($conn, $insert)) {
                // Success - redirect to login with message
                header("Location: admin_login.php?registered=1");
                exit();
            } else {
                $error = "❌ Registration failed: " . mysqli_error($conn);
            }
        }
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
</style>

<div class="container">
    <div class="auth-container">
        <h2>📝 Admin <span class="accent">Registration</span></h2>
        
        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password (min 6 characters)" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit" name="register" class="btn-primary">Register Account</button>
        </form>
        
        <div class="auth-link">
            Already have an account? <a href="admin_login.php">Login here</a>
        </div>
        <div class="auth-link">
            <a href="index.php">← Back to Website</a>
        </div>
    </div>
</div>

<?php include 'php/footer.php'; ?>