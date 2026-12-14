
@extends('layouts.app')

@section('title', 'About SeaQuest - Ocean Adventure')

@section('content')

<!-- =========================
     ABOUT HERO
========================= -->

<section class="about-hero">
    <div class="about-hero-content">
        <span class="section-label">GET TO KNOW SEAQUEST</span>

        <h1>
            A JOURNEY BEGINS
            <span>BENEATH THE WAVES</span>
        </h1>

        <p>
            Mengenal SeaQuest lebih dekat, sebuah media
            pembelajaran untuk menjelajahi kehidupan
            hewan dalam ekosistem terumbu karang.
        </p>

        <a href="#our-story" class="hero-button">
            OUR STORY →
        </a>
    </div>

    <div class="about-hero-image">
        <img src="{{ asset('images/ocean-world.jpg') }}"
             alt="SeaQuest Underwater World">
    </div>
</section>


<!-- =========================
     OUR STORY
========================= -->

<section class="about-introduction" id="our-story">
    <div class="about-intro-container">

        <div class="about-intro-image">
            <img src="{{ asset('images/cover-seaquest.png') }}"
                 alt="Buku edukasi SeaQuest">
        </div>

        <div class="about-intro-content">
            <span class="section-label">01 — OUR STORY</span>

            <h2>A Little Introduction to SeaQuest</h2>

            <p>
                SeaQuest merupakan media pembelajaran yang
                dirancang untuk membantu anak-anak mengenal
                kehidupan laut, khususnya hewan-hewan yang
                hidup di ekosistem terumbu karang.
            </p>

            <p>
                Melalui perpaduan buku edukasi dan aplikasi
                berbasis Augmented Reality (AR), SeaQuest
                menghadirkan cara belajar yang lebih menarik
                dan interaktif.
            </p>
        </div>

    </div>
</section>


<!-- =========================
     WHY SEAQUEST
========================= -->

<section class="why-seaquest-section">
    <div class="why-seaquest-container">

        <span class="section-label">02 — WHY SEAQUEST?</span>

        <h2>Learning About Marine Life</h2>

        <p>
            Kehidupan laut memiliki beragam jenis hewan
            dengan karakteristik dan keunikan masing-masing.
            Melalui SeaQuest, anak-anak diajak mengenal
            berbagai hewan tersebut dengan cara yang
            sederhana dan menyenangkan.
        </p>

        <p>
            SeaQuest dikembangkan dengan menggabungkan
            media pembelajaran cetak dan teknologi digital
            agar proses mengenal kehidupan bawah laut
            menjadi lebih menarik.
        </p>

    </div>
</section>


<!-- =========================
     OUR VALUES
========================= -->

<section class="our-values-section">
    <div class="our-values-container">

        <span class="section-label">03 — OUR VALUES</span>

        <h2>Explore, Learn, and Discover</h2>

        <p class="values-description">
            Tiga hal sederhana yang menjadi bagian dari
            pengalaman belajar bersama SeaQuest.
        </p>

        <div class="values-grid">

            <div class="values-card">
                <div class="values-icon">🔎</div>

                <h3>Explore</h3>

                <p>
                    Mengenal berbagai jenis hewan
                    yang hidup di ekosistem terumbu karang.
                </p>
            </div>

            <div class="values-card">
                <div class="values-icon">📚</div>

                <h3>Learn</h3>

                <p>
                    Mempelajari ciri fisik, habitat,
                    makanan, dan peran hewan laut.
                </p>
            </div>

            <div class="values-card">
                <div class="values-icon">🐠</div>

                <h3>Discover</h3>

                <p>
                    Menemukan berbagai fakta menarik
                    tentang kehidupan hewan laut.
                </p>
            </div>

        </div>
    </div>
</section>


<!-- =========================
     OUR LEARNING GOALS
========================= -->

<section class="objectives-section">
    <div class="objectives-container">

        <div class="objectives-content">

            <span class="section-label">04 — OUR LEARNING GOALS</span>

            <h2>What We Want to Introduce</h2>

            <p>
                Melalui SeaQuest, anak-anak diharapkan
                dapat memperoleh pengetahuan dasar
                mengenai sembilan hewan dalam ekosistem
                terumbu karang.
            </p>

            <ul>
                <li>Mengenal sembilan jenis hewan laut.</li>

                <li>Mengetahui ciri fisik dan habitat setiap hewan.</li>

                <li>Memahami makanan dan peran hewan dalam ekosistem.</li>

                <li>Menemukan fakta menarik tentang kehidupan hewan laut.</li>
            </ul>

        </div>

    </div>
</section>


<!-- =========================
     CLOSING
========================= -->

<section class="about-closing-section">

    <div class="about-closing-content">

        <span class="section-label">A LITTLE MESSAGE FROM SEAQUEST</span>

        <h2>Let's Explore the Ocean!</h2>

        <p>
            The ocean is full of amazing creatures waiting
            to be discovered. Start your journey and learn
            something new with SeaQuest.
        </p>

        <a href="{{ route('home') }}#discovery" class="hero-button">
            EXPLORE DISCOVERY →
        </a>

    </div>

</section>

@endsection
