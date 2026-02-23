<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Capturra Coffee</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="formal-page">
        <div class="page-shell">
            <header class="topbar">
                <a class="brand" href="#" aria-label="Capturra Home">
                    <span class="brand-mark">C</span>
                    <span class="brand-name">capturra</span>
                </a>

                <div class="nav-area">
                    <nav class="main-nav" aria-label="Primary Navigation">
                        <a href="#">Home</a>
                        <a href="#">Menu</a>
                        <a href="#">Contact Us</a>
                    </nav>
                    <p class="address">Jl. Pramuka 3A, Samarinda</p>
                    <a href="#" class="btn btn-primary btn-small">Visit Us</a>
                </div>
            </header>

            <main class="content-stack">
                <section class="section-card hero" aria-labelledby="hero-title">
                    <div class="hero-copy">
                        <p class="eyebrow">Welcome To</p>
                        <h1 id="hero-title">Capturra</h1>
                        <p class="subtitle">Specialty Coffee &amp; Pastries in Samarinda</p>
                        <p class="lead">
                            Enjoy premium coffee, fresh pastries, and a calm space to work or relax.
                            Visit us today for a more productive break.
                        </p>
                        <div class="cta-row">
                            <a href="#" class="btn btn-primary">View Our Menu</a>
                            <a href="#" class="btn btn-secondary">Get Directions</a>
                        </div>
                    </div>

                    <figure class="hero-media">
                        <img
                            src="https://images.pexels.com/photos/302899/pexels-photo-302899.jpeg?auto=compress&cs=tinysrgb&w=1280"
                            alt="Coffee and pastries served on a wooden table"
                        >
                    </figure>
                </section>

                <section class="section-card feature" aria-labelledby="about-title">
                    <div class="feature-copy">
                        <p class="tag">About Capturra</p>
                        <h2 id="about-title">Where Comfort &amp; Productivity Meet</h2>
                        <p>Looking for a comfortable place to work or study?</p>
                        <ul>
                            <li>Free Wi-Fi and plenty of power outlets</li>
                            <li>Quiet and cozy environment</li>
                            <li>Dedicated non-smoking indoor area</li>
                        </ul>
                        <a href="#" class="btn btn-primary">Bring Your Friends</a>
                    </div>

                    <figure class="feature-media">
                        <img
                            src="https://images.pexels.com/photos/4145190/pexels-photo-4145190.jpeg?auto=compress&cs=tinysrgb&w=900"
                            alt="Woman studying with a laptop in a cafe"
                        >
                    </figure>
                </section>

                <section class="section-card feature" aria-labelledby="library-title">
                    <div class="feature-copy">
                        <p class="tag">Read &amp; Relax</p>
                        <h2 id="library-title">Capturra Mini Library</h2>
                        <p>Take a break and enrich your mind between meetings or study sessions.</p>
                        <p>
                            Explore our growing collection of books and enjoy a calm corner designed
                            for focused reading.
                        </p>
                        <a href="#" class="btn btn-primary">Visit Our Mini Library</a>
                    </div>

                    <figure class="feature-media">
                        <img
                            src="https://images.pexels.com/photos/159711/books-bookstore-book-reading-159711.jpeg?auto=compress&cs=tinysrgb&w=900"
                            alt="Simple bookshelf with a selection of books"
                        >
                    </figure>
                </section>
            </main>

            <footer class="footer-note">
                <p>Capturra Coffee House</p>
                <p>Open Daily 08:00 - 22:00</p>
            </footer>
        </div>
    </body>
</html>
