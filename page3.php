<?php
// ---------------------------
// Database connection
// ---------------------------
$host = "localhost";
$dbname = "madamba_db"; // ✅ Make sure this matches your phpMyAdmin DB
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// ---------------------------
// Handle form submission
// ---------------------------
$successMessage = "";

if(isset($_POST['submit'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // ✅ Insert message into contact_messages table
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':message', $message);
    $stmt->execute();

    $successMessage = "Thank you, $name! Your message has been sent successfully. We'll get back to you soon.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact | Ljayy Madamba</title>
<link rel="stylesheet" href="../css.style/style-login.css">
<style>
/* --------------------------- General --------------------------- */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    text-align: center;
    background-color: #f4f4f4;
}

/* Banner Section */
.banner {
    background: linear-gradient(135deg, #d3d3d3, #000000);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

/* Content Box */
.content {
    max-width: 500px;
    width: 90%; /* Make it responsive */
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    padding: 60px 30px;
    border-radius: 50px;
    box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease-in-out; /* animate height and transform */
    text-align: center;
    box-sizing: border-box; /* ensures padding is included in width */
}


.content:hover {
    transform: translateY(-5px);
}

/* Headings */
h1 {
    font-size: 28px;
    margin-bottom: 10px;
}

h1 span {
    color: #ffe760;
}

.subtitle {
    font-size: 18px;
    font-weight: 500;
    opacity: 0.8;
    margin-bottom: 30px;
}

/* Success Message */
.success-message {
    background: rgba(255, 255, 255, 0.2);
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    color: #ffe760;
    font-weight: 600;
    box-shadow: 0px 3px 10px rgba(0,0,0,0.2);
    opacity: 0;
    transform: translateY(-10px);
    animation: fadeIn 0.5s forwards;
}

@keyframes fadeIn {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Contact Form */
.contact-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    width: 100%;
}

.contact-form label {
    text-align: left;
    font-weight: 600;
}

.contact-form input,
.contact-form textarea {
    padding: 12px;
    border-radius: 12px;
    border: none;
    font-size: 16px;
    width: 100%;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
    outline: none; /* Remove outline */
    resize: none; /* Disable textarea resizing */
}

/* Buttons */
.btn {
    display: inline-block;
    margin-top: 15px;
    padding: 12px 24px;
    background: #d8d7d7;
    color: #050505;
    text-decoration: none;
    border-radius: 12px;
    font-weight: bold;
    font-size: 15px;
    transition: 0.3s ease-in-out;
    box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.2);
    cursor: pointer;
    outline: none; /* Remove outline */
}

.btn:hover {
    background: #ffe600;
    color: black;
    transform: scale(1.05);
}

/* Back Button */
.back-btn {
    margin-top: 20px;
}

/* Responsive */
@media (max-width: 600px) {
    .content {
        padding: 40px 20px;
    }
}
</style>
</head>
<body>

<section class="banner">
    <div class="content">
        <h1>Get in <span>Touch!</span></h1>
        <p class="subtitle">I'd love to hear from you. Fill out the form below!</p>

        <?php if($successMessage): ?>
            <div class="success-message"><?php echo $successMessage; ?></div>
        <?php endif; ?>

        <form class="contact-form" method="POST" action="contact.php">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Your full name" required>

            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" placeholder="Your email address" required>

            <label for="message">Your Message:</label>
            <textarea id="message" name="message" rows="5" placeholder="Type your message here..." required></textarea>

            <button type="submit" name="submit" class="btn">Send Message</button>
        </form>

        <button onclick="goBack()" class="btn back-btn"> Back to Portfolio</button>
        <button onclick="goAdmin()" class="btn admin-btn">Admin Login</button>

    </div>
</section>

<script>
function goBack() {
    window.location.href = 'index.php';
}
function goAdmin() {
    window.location.href = 'admin/login.php';
}
</script>


</body>
</html>
