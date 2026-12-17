<?php

    $topRatedMovies = [
    [
        "title" => "Jaari",
        "year" => 2023,
        "rating" => 8.4,
        "poster" => "assets/images/jaari.png",
        "trailer" => ""
    ],
    [
        "title" => "Purna Bahadurko Sarangi",
        "year" => 2024,
        "rating" => 8.7,
        "poster" => "assets/images/purna-bahadurko-sarangi.png",
        "trailer" => ""
    ],
    [
        "title" => "Kabaddi 4",
        "year" => 2022,
        "rating" => 8.1,
        "poster" => "assets/images/kabbadi4.png",
        "trailer" => ""
    ],
    [
        "title" => "Jerry on Top",
        "year" => 2024,
        "rating" => 8.5,
        "poster" => "assets/images/jerry.png",
        "trailer" => ""
    ],
    [
        "title" => "Unko Sweater",
        "year" => 2014,
        "rating" => 8.9,
        "poster" => "assets/images/kafle.png",
        "trailer" => ""
    ],
    [
        "title" => "Kusma",
        "year" => 2024,
        "rating" => 8.6,
        "poster" => "assets/images/kusma.png",
        "trailer" => ""
    ]
];

$latestTrailers = [
    [
        "title" => "Batulo Jun",
        "year" => 2026,
        "type" => "Official Trailer",
        "image" => "assets/images/f2.png",
        "trailer" => ""
    ],
    [
        "title" => "Tunnel 26",
        "year" => 2025,
        "type" => "Official Trailer",
        "image" => "assets/images/featured.png",
        "trailer" => ""
    ],
    [
        "title" => "Aankha",
        "year" => 2024,
        "type" => "Official Trailer",
        "image" => "assets/images/jerry.png",
        "trailer" => ""
    ],
    [
        "title" => "Degree Maila",
        "year" => 2024,
        "type" => "Official Trailer",
        "image" => "assets/images/kusma.png",
        "trailer" => ""
    ]
];


?>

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

<!-- Top Picks Section -->
<section class="movies">

    <!-- Section Heading -->
    <div class="heading">
        <div>
            <h2>
                <span class="line"></span>
                Top Picks
                <i class="fa-solid fa-chevron-right"></i>
            </h2>

            <p>Movies worth adding to your watchlist.</p>
        </div>

        <a href="#" class="view">
            View all <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>


    <!-- Movie Carousel -->
    <div class="slider">

        <button class="arrow prev" id="prevBtn" aria-label="Previous movies">
            <i class="fa-solid fa-chevron-left"></i>
        </button>

        <div class="movie-list" id="movieTrack">

            <?php foreach ($topRatedMovies as $movie): ?>

                <article class="card">

                    <!-- Movie Poster -->
                    <div class="poster">

                        <img
                            src="<?php echo htmlspecialchars($movie['poster']); ?>"
                            alt="<?php echo htmlspecialchars($movie['title']); ?> poster"
                            loading="lazy"
                        >

                        <!-- Add to Watchlist -->
                        <button
                            class="add"
                            type="button"
                            aria-label="Add to watchlist"
                            title="Add to watchlist"
                        >
                            <i class="fa-solid fa-plus"></i>
                        </button>

                        <span class="overlay"></span>

                    </div>


                    <!-- Movie Information -->
                    <div class="details">

                        <div class="rating">
                            <span>
                                <i class="fa-solid fa-star"></i>
                                <?php echo htmlspecialchars($movie['rating']); ?>
                            </span>

                            <span class="rating-text">NepFlix Rating</span>
                        </div>

                        <h3>
                            <?php echo htmlspecialchars($movie['title']); ?>
                        </h3>

                        <p class="year">
                            <?php echo htmlspecialchars($movie['year']); ?>
                        </p>


                        <!-- Watchlist Button -->
                        <button class="watchlist" type="button">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add to Watchlist</span>
                        </button>


                        <!-- Movie Actions -->
                        <div class="actions">

                            <button
                                class="trailer"
                                type="button"
                                data-trailer="<?php echo htmlspecialchars($movie['trailer']); ?>"
                            >
                                <i class="fa-solid fa-play"></i>
                                Trailer
                            </button>

                            <a href="#" class="info" title="Movie details">
                                <i class="fa-solid fa-circle-info"></i>
                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>


        <button class="arrow next" id="nextBtn" aria-label="Next movies">
            <i class="fa-solid fa-chevron-right"></i>
        </button>

    </div>

</section>

<!-- Latest Trailers Section -->
<section class="latest-trailers">

    <!-- Section Heading -->
    <div class="trailer-heading">

        <div>
            <h2>
                <span class="line"></span>
                Latest Trailers
            </h2>

            <p>Watch the latest trailers from Nepali cinema.</p>
        </div>

        <a href="#" class="view">
            View all <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>


    <!-- Trailer Grid -->
    <div class="trailer-grid">

        <?php foreach ($latestTrailers as $trailer): ?>

            <article class="trailer-card">

                <!-- Background Image -->
                <img
                    src="<?php echo htmlspecialchars($trailer['image']); ?>"
                    alt="<?php echo htmlspecialchars($trailer['title']); ?> trailer"
                    class="trailer-bg"
                    loading="lazy"
                >

                <!-- Dark Overlay -->
                <div class="trailer-overlay"></div>


                <!-- Play Button -->
                <a
                    href="<?php echo htmlspecialchars($trailer['trailer']); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="play-btn"
                    aria-label="Watch <?php echo htmlspecialchars($trailer['title']); ?> trailer"
                >
                    <i class="fa-solid fa-play"></i>
                </a>


                <!-- Trailer Information -->
                <div class="trailer-info">

                    <span class="trailer-type">
                        <i class="fa-solid fa-circle-play"></i>
                        <?php echo htmlspecialchars($trailer['type']); ?>
                    </span>

                    <h3>
                        <?php echo htmlspecialchars($trailer['title']); ?>
                    </h3>

                    <p>
                        <?php echo htmlspecialchars($trailer['year']); ?>
                    </p>

                </div>

            </article>

        <?php endforeach; ?>





    </div>

</section>






    </main>

    <!-- Footer -->


    <script>
        const trailerSection = document.querySelector('.latest-trailers');

        const trailerCards = document.querySelectorAll('.trailer-card');

        trailerCards.forEach(card => {

            card.addEventListener('mouseenter', function() {

                const image = this.querySelector('.trailer-bg');

                trailerSection.style.setProperty(
                    '--active-trailer-bg',
                    `url("${image.src}")`
                );

                trailerSection.classList.add('show-background');

            });

            card.addEventListener('mouseleave', function() {

                trailerSection.classList.remove('show-background');

            });

        });
</script>

</body>

</html>