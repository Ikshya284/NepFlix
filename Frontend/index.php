
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NepFlix | Nepali Movie Reviews</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/navbar.css">

</head>

<body>

    <!-- Navigation Bar -->
    <?php include 'navbar.php'; ?>

    <!-- Main Content -->
    <main>


<!-- Hero Section -->
<section class="hero">

    <!-- Background Image -->
    <figure class="hero-image">
        <img src="assets/images/f2.png" alt="Featured Movie">
    </figure>

    <!-- Dark Overlay -->
    <div class="hero-overlay"></div>

    <!-- Hero Content -->
    <article class="hero-content">
        <h1>Welcome to NepFlix</h1>

        <h2>
            Discover Nepali cinema, explore international movies
            and share your reviews.
        </h2>
    </article>

    <!-- Movie Slider -->
    <div class="movie-slider">

        <button class="slider-btn" id="prevBtn">
            <i class="fa-solid fa-chevron-left"></i>
        </button>

        <p id="movie-title">Featured Movie</p>

        <button class="slider-btn" id="nextBtn">
            <i class="fa-solid fa-chevron-right"></i>
        </button>

    </div>

</section>



    </main>

    <!-- Footer -->

</body>

</html>
