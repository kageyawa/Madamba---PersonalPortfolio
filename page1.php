<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css.style/stylepage1.css">
    <title>Personal Background | Ljayy Madamba</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    
</head>
<body>
    <header>
        <h1>Personal Background</h1>
    </header>

    <section class="intro">
        <div class="text">
            <p>Hello, I'm <strong>Lebron James Madamba</strong>, also known as <strong>Ljayy</strong>, a 21-year-old creative with a lifelong passion for art and design.</p>
            <p>From participating in poster-making contests as a child to studying art in college, my love for creativity has only grown stronger.</p>
            <p>Today, I am a working student, deeply passionate about transforming creative ideas into captivating artworks.</p>
            <p>My goal is to collaborate with brands to elevate their marketing campaigns and strategies, ensuring their messages connect meaningfully with their target audiences.</p>
        </div>

        <div class="image-container">
    <img src="image/pfp.jpg" alt="Image">
</div>

<!-- Overlay for viewing -->
<div id="image-viewer">
    <span id="close-viewer">&times;</span>
    <img id="viewer-img" src="" alt="Full Image">
</div>


    </section>

    <section class="navigation">
    <button onclick="navigatePage(1)">
        <i class="fa-solid fa-house"></i> Homepage
    </button>
    <button onclick="navigatePage(2)">
        <i class="fa-solid fa-folder-open"></i> Portfolio
    </button>
    <button onclick="navigatePage(3)">
        <i class="fa-solid fa-envelope"></i> Contact
    </button>
</section>


    <script>
        function navigatePage(pageNumber) {
            if (pageNumber === 1) {
                window.location.href = 'index.php';
            } else if (pageNumber === 2) {
                window.location.href = 'page2.php';
            } else if (pageNumber === 3) {
                window.location.href = 'contact.php';
            }
        }

    const containers = document.querySelectorAll('.image-container');
const viewer = document.getElementById('image-viewer');
const viewerImg = document.getElementById('viewer-img');
const closeBtn = document.getElementById('close-viewer');

containers.forEach(container => {
    container.addEventListener('click', () => {
        const imgSrc = container.querySelector('img').src;
        viewerImg.src = imgSrc;
        viewer.style.display = 'flex'; // show overlay
    });
});

// Close viewer
closeBtn.addEventListener('click', () => {
    viewer.style.display = 'none';
});

// Also click outside image closes
viewer.addEventListener('click', e => {
    if (e.target === viewer) viewer.style.display = 'none';
});

    </script>
</body>
</html>
