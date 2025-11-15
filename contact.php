<?php
$host = "127.0.0.1";       // Changed to IP for Windows compatibility
$username = "root";        // Your DB username
$password = "";            // Your DB password
$dbname = "portfolio_db";  // Your database name

// Create connection
$conn = new mysqli($host, $username, $password, $dbname, 3306); // Specify port 3306

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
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
    max-width: 600px;           /* Increase width for more breathing space */
    width: 100%;                /* Responsive width */
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    padding: 50px 40px;         /* Balanced padding */
    border-radius: 30px;        /* Slightly smaller radius for cleaner look */
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.3);
    transition: all 0.3s ease-in-out;
    text-align: center;
    box-sizing: border-box;
}

/* Hover effect */
.content:hover {
    transform: translateY(-5px);
}

/* Headings */
h1 {
    font-size: 32px;           /* Slightly larger */
    margin-bottom: 15px;
}

h1 span {
    color: #ffe760;
}

.subtitle {
    font-size: 18px;
    font-weight: 500;
    opacity: 0.9;
    margin-bottom: 35px;
}

/* Success Message */
.success-message {
    background: rgba(255, 255, 255, 0.25);
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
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
    gap: 20px;                 /* More spacing between inputs */
    width: 100%;
}

.contact-form label {
    text-align: left;
    font-weight: 600;
    font-size: 14px;
}

.contact-form input,
.contact-form textarea {
    padding: 14px;              /* Slightly bigger inputs */
    border-radius: 10px;
    border: none;
    font-size: 16px;
    width: 100%;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
    outline: none;
    resize: none;
}

/* Buttons */
.btn {
    display: inline-block;
    margin-top: 10px;
    padding: 12px 28px;        /* Slightly wider buttons */
    background: #d8d7d7;
    color: #050505;
    text-decoration: none;
    border-radius: 12px;
    font-weight: bold;
    font-size: 15px;
    transition: 0.3s ease-in-out;
    box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.2);
    cursor: pointer;
    outline: none;
}

.btn:hover {
    background: #ffe600;
    color: black;
    transform: scale(1.05);
}

/* Back Button */
.back-btn {
    margin-top: 15px;
}

/* Responsive */
@media (max-width: 768px) {
    .content {
        padding: 40px 30px;
    }

    h1 {
        font-size: 28px;
    }

    .contact-form {
        gap: 15px;
    }
}

@media (max-width: 480px) {
    .content {
        padding: 30px 20px;
    }

    h1 {
        font-size: 24px;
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
 