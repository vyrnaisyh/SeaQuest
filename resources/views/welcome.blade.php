
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SeaQuest - Dive Into The Ocean</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f2fbff;
            color: #16445c;
            overflow-x: hidden;
        }

        :root {
            --navy: #104b68;
            --blue: #168bb5;
            --cyan: #59c8d8;
            --light: #e6f8fc;
            --white: #ffffff;
        }

        /* NAVBAR */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            background: white;
        }

        .logo {
            font-size: 27px;
            font-weight: 900;
            color: var(--navy);
        }

        .logo span {
            color: var(--cyan);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 35px;
        }

        .nav-links a {
            text-decoration: none;
            color: #557487;
            font-size: 14px;
            font-weight: 700;
            transition: .3s;
        }

        .nav-links a:hover {
            color: var(--blue);
        }

        .nav-button {
            background: var(--blue);
            color: white !important;
            padding: 11px 23px;
            border-radius: 30px;
        }

        /* HERO */
        .hero {
            min-height: 570px;
            padding: 80px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            background: linear-gradient(135deg, #e4f9ff, #b9edf5);
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 550px;
            position: relative;
            z-index: 2;
        }

        .tagline {
            display: inline-block;
            background: white;
            color: var(--blue);
            padding: 9px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(42px, 5vw, 65px);
            line-height: 1.13;
            color: var(--navy);
            font-weight: 900;
        }

        .hero h1 span {
            color: #159fc0;
        }

        .hero p {
            margin-top: 22px;
            line-height: 1.8;
            color: #52788b;
            font-size: 16px;
            max-width: 450px;
        }

        .hero-button {
            display: inline-block;
            margin-top: 30px;
            padding: 15px 30px;
            background: var(--blue);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 800;
            box-shadow: 0 8px 20px #168bb533;
            transition: .3s;
        }

        .hero-button:hover {
            transform: translateY(-4px);
            background: var(--navy);
        }

        .hero-art {
            width: 390px;
            height: 390px;
            border-radius: 50%;
            background: linear-gradient(145deg, #75d8e2, #219fbd);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 155px;
            position: relative;
            box-shadow: 0 20px 50px #168bb52b;
            flex-shrink: 0;
        }

        .bubble {
            position: absolute;
            border: 3px solid #ffffff99;
            border-radius: 50%;
        }

        .bubble.one {
            width: 35px;
            height: 35px;
            top: 15%;
            right: 5%;
        }

        .bubble.two {
            width: 20px;
            height: 20px;
            bottom: 18%;
            left: 5%;
        }

        .bubble.three {
            width: 14px;
            height: 14px;
            top: 5%;
            left: 22%;
        }

        /* SECTION */
        section {
            padding: 85px 8%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-heading small {
            color: var(--blue);
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-size: 36px;
            color: var(--navy);
            margin-top: 10px;
            font-weight: 900;
        }

        .section-heading p {
            color: #6a8998;
            margin-top: 12px;
        }

        /* ABOUT */
        .about {
            background: white;
        }

        .about-content {
            max-width: 800px;
            margin: auto;
            text-align: center;
            line-height: 1.9;
            color: #607f90;
            font-size: 16px;
        }

        /* FEATURES */
        .features {
            background: #f2fbff;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .feature-card {
            background: white;
            padding: 35px 28px;
            border-radius: 22px;
            text-align: center;
            box-shadow: 0 8px 30px #104b680c;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
        }

        .feature-icon {
            width: 85px;
            height: 85px;
            border-radius: 24px;
            background: #e3f8fc;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 42px;
            margin: 0 auto 22px;
        }

        .feature-card h3 {
            color: var(--navy);
            font-size: 20px;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #718d9b;
            line-height: 1.7;
            font-size: 14px;
        }

        /* CTA */
        .cta {
            text-align: center;
            background: linear-gradient(135deg, #126b91, #159fbd);
            color: white;
            padding: 75px 8%;
        }

        .cta h2 {
            font-size: 35px;
            font-weight: 900;
        }

        .cta p {
            margin-top: 15px;
            color: #d8f5fa;
        }

        .cta a {
            display: inline-block;
            margin-top: 25px;
            background: white;
            color: var(--navy);
            padding: 13px 28px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 900;
        }

        /* FOOTER */
        footer {
            background: #103d55;
            padding: 28px 8%;
            text-align: center;
            color: #c4e3ed;
            font-size: 13px;
        }

        @media(max-width: 850px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero p {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-art {
                width: 280px;
                height: 280px;
                font-size: 110px;
            }

            .nav-links {
                gap: 12px;
            }

            .nav-links a:not(.nav-button) {
                display: none;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <div class="logo">Sea<span>Quest.</span></div>

        <div class="nav-links">
            <a href="#">Home</a>
            <a href="#about">About</a>
            <a href="#features">Features</a>
            <a href="#explore">Explore</a>
            <a href="#" class="nav-button">Get Started</a>
        </div>
    </nav>

    <!-- HERO -->
    <div class="hero">
        <div class="hero-content">
            <div class="tagline">🐚 Let's Explore The Ocean!</div>

            <h1>
                Dive Into The
                <span>Ocean Adventure!</span>
            </h1>

            <p>
                Discover the amazing underwater world with SeaQuest.
                Learn about marine life through an exciting book
                and interactive Augmented Reality experience.
            </p>

            <a href="#about" class="hero-button">
                Explore SeaQuest →
            </a>
        </div>

        <div class="hero-art">
            🐬
            <div class="bubble one"></div>
            <div class="bubble two"></div>
            <div class="bubble three"></div>
        </div>
    </div>

    <!-- ABOUT -->
    <section class="about" id="about">
        <div class="section-heading">
            <small>Welcome to SeaQuest</small>
            <h2>An Ocean Full of Wonders</h2>
        </div>

        <div class="about-content">
            SeaQuest is an educational experience that invites
            children to discover the fascinating world of marine
            animals. Combining an interactive learning book with
            Augmented Reality technology, SeaQuest makes learning
            more exciting, imaginative, and memorable.
        </div>
    </section>

    <!-- FEATURES -->
    <section class="features" id="features">
        <div class="section-heading">
            <small>Discover More</small>
            <h2>Your Adventure Starts Here</h2>
            <p>Explore, learn, and discover the underwater world!</p>
        </div>

        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">📖</div>
                <h3>Explore the Book</h3>
                <p>
                    Discover interesting information about marine
                    animals through an engaging educational book.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🫧</div>
                <h3>Experience AR</h3>
                <p>
                    Bring marine animals to life through interactive
                    3D Augmented Reality experiences.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🧩</div>
                <h3>Play & Learn</h3>
                <p>
                    Test your knowledge with fun quizzes and
                    discover more as you complete each challenge.
                </p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta" id="explore">
        <h2>Ready for Your Ocean Adventure?</h2>
        <p>There is always something new to discover beneath the sea!</p>
        <a href="#about">Let's Explore!</a>
    </section>

    <!-- FOOTER -->
    <footer>
        © 2026 SeaQuest. Explore the Ocean, Discover the Wonder.
    </footer>

</body>
</html>
