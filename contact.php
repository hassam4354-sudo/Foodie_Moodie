<?php
include 'php/config.php';

$msg_sent = false;
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    $insert = "INSERT INTO contacts (name, email, message, submitted_at) VALUES ('$name', '$email', '$message', NOW())";
    if(mysqli_query($conn, $insert)) {
        $msg_sent = true;
    }
}

include 'php/header.php';
?>

<div class="container contact-page">
    <h1 class="page-title">📞 Contact <span class="accent">Us</span></h1>
    
    <div class="contact-grid">
        <div class="contact-form">
            <?php if($msg_sent): ?>
                <div class="success-message" style="background:#2e7d32; padding:10px; border-radius:8px; margin-bottom:15px;">
                    ✅ Message sent! We'll get back to you soon.
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                <button type="submit" class="btn-primary">Send Message</button>
            </form>
        </div>
        
        <div class="contact-info">
            <h3>📍 Our Location</h3>
            <p><i class="fas fa-map-marker-alt"></i> 123 Food Street, Lahore, Pakistan</p>
            <p><i class="fas fa-phone"></i> +92 300 1234567</p>
            <p><i class="fas fa-envelope"></i> hello@foodiemoodie.com</p>
            <p><i class="fas fa-clock"></i> Mon-Sun: 11:00 AM - 11:00 PM</p>
            
            <div class="map-container">
                <iframe src="https://maps.google.com/maps?q=lahore+food+street&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%" height="250" style="border:0; border-radius:12px;" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

<?php include 'php/footer.php'; ?>