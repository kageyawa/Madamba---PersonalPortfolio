<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | Ljayy Madamba</title>
    <link rel="stylesheet" href="css.style/style2.css">
    <script src="script.js" defer></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <section class="banner">
        <div class="content">
            <img src="image/xd.jpg" alt="Ljayy Madamba" class="profile-img">
            <h1>Hi, I'm <span>Lebron James Madamba</span></h1>
            <p class="subtitle">IT Specialist & Digital Artist</p>

            <div class="info">
                <p><i class="fas fa-envelope"></i> <strong>Email:</strong> ljayy.madambax3@gmail.com</p>
                <p><i class="fas fa-map-marker-alt"></i> <strong>Address:</strong> Phase 5 Package 1 Block 27 Lot 4, Bagong Silang Caloocan City, Barangay 176</p>
                <p><i class="fas fa-phone"></i> <strong>Contact:</strong> +63 985 2711 939</p>
            </div>


<!-- Buttons -->
<div class="buttons">
    <a href="page1.php" class="btn"><i class="fas fa-user"></i> About</a>
    <a href="page2.php" class="btn"><i class="fas fa-folder-open"></i> Enter Portfolio</a>
    <a href="contact.php" class="btn"><i class="fas fa-envelope"></i> Contact</a>
    <a href="admin/login.php" class="btn"><i class="fas fa-user-shield"></i> Admin Login</a>
</div>


    </section>

    <script>
        function navigatePage(pageNumber) {
            const pages = ["index.php", "page2.php", "page3.php"];
            if (pageNumber >= 1 && pageNumber <= 3) {
                window.location.href = pages[pageNumber - 1];
            }
        }
        

    </script>
</body>
</html>
