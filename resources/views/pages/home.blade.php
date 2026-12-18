
@extends('layouts.app')

@section('title', 'SeaQuest - Ocean Adventure')

@section('content')

<!-- =========================
     HERO SECTION
========================= -->

<section class="hero">
    <div class="hero-content">
        <span class="hero-label">
            YOUR UNDERWATER ADVENTURE
        </span>

        <h1>
            EXPLORE THE
            <span>OCEAN WORLD</span>
        </h1>

        <p>
            Jelajahi dunia bawah laut, kenali berbagai
            hewan laut yang menakjubkan, dan mulai
            petualangan belajar bersama SeaQuest!
        </p>

        <a href="#about" class="hero-button">
            START EXPLORING →
        </a>
    </div>

    <div class="hero-art">
        <img
            src="{{ asset('images/ocean-world.jpg') }}"
            alt="SeaQuest Underwater World"
            class="ocean-illustration"
        >
    </div>
</section>


<!-- =========================
     ABOUT SECTION
========================= -->

<section class="about-section" id="about">
    <div class="container">
        <span class="section-label">DISCOVER SEAQUEST</span>

        <h2>Learn, Explore, and Discover!</h2>

        <p>
            SeaQuest merupakan media pembelajaran interaktif
            yang mengajak anak-anak mengenal 9 hewan laut
            penghuni terumbu karang melalui buku dan teknologi
            Augmented Reality (AR). Jelajahi keunikan setiap
            hewan, temukan fakta menarik, dan dapatkan
            pengalaman belajar yang menyenangkan!
        </p>
    </div>
</section>


<!-- =========================
     HOW TO PLAY SECTION
========================= -->

<section class="how-section" id="how-to-play">
    <div class="how-container">

        <span class="section-label">
            YOUR ADVENTURE STARTS HERE
        </span>

        <h2>How to Play?</h2>

        <p class="how-description">
            Ikuti langkah-langkah berikut untuk memulai petualangan
            belajar dan menjelajahi dunia bawah laut bersama SeaQuest.
        </p>

        <div class="how-steps">

            <div class="how-card">
                <div class="step-number">01</div>
                <div class="step-icon">📖</div>

                <h3>Buka Buku</h3>

                <p>
                    Buka buku SeaQuest dan pilih halaman
                    yang ingin kamu pelajari.
                </p>
            </div>

            <div class="how-card">
                <div class="step-number">02</div>
                <div class="step-icon">📱</div>

                <h3>Pindai Marker</h3>

                <p>
                    Arahkan kamera aplikasi ke marker pada
                    buku untuk menampilkan objek 3D melalui AR.
                </p>
            </div>

            <div class="how-card">
                <div class="step-number">03</div>
                <div class="step-icon">🐬</div>

                <h3>Jelajahi dan Pelajari</h3>

                <p>
                    Amati objek 3D, baca informasi menarik,
                    dan kerjakan kuis untuk menguji pengetahuanmu.
                </p>
            </div>

        </div>
    </div>
</section>


<!-- =========================
     FEATURES SECTION
========================= -->

<section class="features-section" id="features">
    <div class="features-container">

        <span class="section-label">
            DISCOVER THE FEATURES
        </span>

        <h2>Explore SeaQuest Features</h2>

        <p class="features-description">
            Nikmati pengalaman belajar yang lebih menyenangkan
            melalui berbagai fitur interaktif SeaQuest.
        </p>

        <div class="features-grid">

            <div class="feature-card">
                <div class="feature-icon">🐬</div>

                <h3>Augmented Reality</h3>

                <p>
                    Saksikan hewan laut dalam bentuk objek 3D
                    melalui teknologi Augmented Reality (AR).
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🌊</div>

                <h3>Ocean Encyclopedia</h3>

                <p>
                    Kenali 9 hewan laut penghuni terumbu karang
                    dan temukan berbagai fakta menarik tentang
                    kehidupan mereka.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📖</div>

                <h3>Interactive Learning</h3>

                <p>
                    Padukan pengalaman membaca buku dengan
                    aplikasi untuk menjelajahi materi pembelajaran
                    secara interaktif.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🧩</div>

                <h3>Fun Quiz</h3>

                <p>
                    Uji pengetahuanmu melalui kuis interaktif
                    dan lanjutkan petualangan belajarmu bersama SeaQuest.
                </p>
            </div>

        </div>
    </div>
</section>


<!-- =========================
     OCEAN DISCOVERY SECTION
========================= -->

<section class="discovery-section" id="discovery">
    <div class="discovery-container">

        <span class="section-label">
            MEET THE OCEAN CREATURES
        </span>

        <h2>Ocean Discovery</h2>

        <p class="discovery-description">
            Selamat datang di dunia terumbu karang!
            Kenali sembilan penghuni bawah laut dan temukan
            keunikan mereka melalui petualangan SeaQuest.
        </p>


        <!-- CORAL REEF INTRODUCTION -->

        <div class="reef-intro">

            <div class="reef-intro-image">
                <img
                    src="{{ asset('images/terumbu-karang.png') }}"
                    alt="Ekosistem Terumbu Karang"
                >
            </div>

            <div class="reef-intro-content">

                <span>INTRODUCTION</span>

                <h3>Coral Reef Ecosystem</h3>

                <p>
                    Terumbu karang adalah bangunan alami yang terbentuk
                    dari kerangka kapur hewan kecil bernama polip karang.
                    Ekosistem ini menjadi rumah bagi berbagai kehidupan
                    laut dan memiliki peran penting dalam menjaga
                    keseimbangan lingkungan.
                </p>

                <p class="reef-fun-fact">
                    <strong>Tahukah Kamu?</strong>
                    Terumbu karang menutupi kurang dari 1% dasar laut,
                    tetapi menjadi rumah bagi sekitar 25% kehidupan laut!
                </p>

            </div>
        </div>


        <!-- ANIMAL HEADING -->

        <div class="discovery-heading">

            <span>OCEAN CREATURES</span>

            <h3>Meet the Creatures</h3>

            <p>
                Yuk, kenalan dengan penghuni dunia bawah laut!
            </p>

        </div>


        <!-- ANIMAL CARDS GRID -->

        <div class="discovery-grid">


            @foreach (\App\Models\Hewan::orderBy('urutan')->get() as $hewan)
            <div class="discovery-card">

                <div class="discovery-image">
                    <img
                        src="{{ asset(str_starts_with($hewan->gambar, 'uploads/') ? $hewan->gambar : 'images/' . $hewan->gambar) }}"
                        alt="{{ $hewan->nama }}"
                    >
                </div>

                <div class="discovery-content">

                    <span class="animal-number">{{ sprintf('%02d', $loop->iteration + 1) }} / {{ sprintf('%02d', $loop->count + 1) }}</span>

                    <h3>{{ $hewan->nama }}</h3>

                    <p class="scientific-name">{{ $hewan->nama_latin }}</p>

                    <p>{{ $hewan->tagline }}</p>

                    <details>
                        <summary>Explore More</summary>

                        <div class="animal-details">

                            <h4>Ciri Fisik</h4>
                            <p>{{ $hewan->ciri_fisik }}</p>

                            <h4>Rumahnya (Habitat)</h4>
                            <p>{{ $hewan->habitat }}</p>

                            <h4>Makanan Favorit</h4>
                            <p>{{ $hewan->makanan }}</p>

                            <h4>Peran di Ekosistem</h4>
                            <p>{{ $hewan->peran }}</p>

                            <div class="animal-fact">
                                <strong>💡 Tahukah Kamu?</strong>
                                <p>{{ $hewan->fakta }}</p>
                            </div>

                        </div>
                    </details>

                </div>
            </div>
            @endforeach

        </div>
        <!-- END ANIMAL CARDS GRID -->


        <!-- =========================
             THREATS TO CORAL REEFS
        ========================= -->

        <div class="threats-section">

            <div class="extra-heading">

                <span>PROTECT OUR OCEAN</span>

                <h3>Threats to Coral Reefs</h3>

                <p>
                    Terumbu karang lagi nggak baik-baik aja.
                    Yuk, kenali berbagai hal yang dapat mengancam
                    kehidupan terumbu karang!
                </p>

            </div>

            <div class="threats-grid">

                <div class="threat-card">
                    <div class="extra-icon">🌡️</div>

                    <h4>Coral Bleaching</h4>

                    <p>
                        Suhu laut yang naik membuat karang melepas
                        alga pemberi warnanya. Akibatnya, karang
                        memutih dan bisa mati.
                    </p>
                </div>

                <div class="threat-card">
                    <div class="extra-icon">🗑️</div>

                    <h4>Sampah & Polusi</h4>

                    <p>
                        Sampah plastik dan limbah dapat menutupi
                        karang, mencemari air, serta membahayakan
                        hewan laut.
                    </p>
                </div>

                <div class="threat-card">
                    <div class="extra-icon">🎣</div>

                    <h4>Penangkapan Merusak</h4>

                    <p>
                        Bom ikan, racun, dan jaring yang diseret
                        dapat menghancurkan terumbu karang
                        yang tumbuh dengan lambat.
                    </p>
                </div>

                <div class="threat-card">
                    <div class="extra-icon">🏗️</div>

                    <h4>Pembangunan Pesisir</h4>

                    <p>
                        Pengerukan, penambangan karang, dan
                        lumpur dari daratan dapat menghalangi
                        cahaya matahari yang dibutuhkan karang.
                    </p>
                </div>

            </div>

            <div class="extra-fact">

                <strong>💡 Fakta Penting!</strong>

                <p>
                    Karang tumbuh sangat lambat, hanya beberapa
                    sentimeter per tahun. Karang yang rusak
                    membutuhkan waktu puluhan tahun untuk pulih.
                </p>

            </div>

        </div>


        <!-- =========================
             PROTECT THE CORAL REEFS
        ========================= -->

        <div class="protect-section">

            <div class="extra-heading">

                <span>BE AN OCEAN HERO</span>

                <h3>Protect the Coral Reefs</h3>

                <p>
                    Mulai dari hal kecil, mulai dari kita.
                    Yuk, jadi pahlawan laut dengan melakukan
                    hal-hal sederhana berikut!
                </p>

            </div>

            <div class="protect-grid">

                <div class="protect-card">
                    <div class="extra-icon">🤿</div>

                    <h4>Jangan Sentuh</h4>

                    <p>
                        Saat menyelam atau snorkeling, jangan
                        menginjak, memegang, atau mengambil
                        karang dan hewan laut.
                    </p>
                </div>

                <div class="protect-card">
                    <div class="extra-icon">♻️</div>

                    <h4>Kurangi Sampah</h4>

                    <p>
                        Buang sampah pada tempatnya, kurangi
                        plastik sekali pakai, dan ikut
                        kegiatan bersih-bersih pantai.
                    </p>
                </div>

                <div class="protect-card">
                    <div class="extra-icon">🌱</div>

                    <h4>Pilih Ramah Laut</h4>

                    <p>
                        Gunakan tabir surya yang ramah karang
                        dan pilih makanan laut dari
                        penangkapan yang berkelanjutan.
                    </p>
                </div>

                <div class="protect-card">
                    <div class="extra-icon">💙</div>

                    <h4>Ajak Teman</h4>

                    <p>
                        Ceritakan kepada keluarga dan teman,
                        dukung kegiatan penanaman karang,
                        dan jaga laut bersama-sama.
                    </p>
                </div>

            </div>

            <div class="protect-message">

                <div class="protect-message-icon">🌊</div>

                <div>
                    <h4>Let's Protect Our Ocean!</h4>

                    <p>
                        Setiap tindakan kecil berarti!
                        Karang yang kita jaga hari ini akan
                        menjadi rumah bagi hewan laut dan
                        generasi mendatang.
                    </p>
                </div>

            </div>

        </div>

    </div>
</section>



<!-- =========================
     FAQ SECTION
========================= -->

<section class="faq-section" id="faq">

    <div class="faq-container">

        <span class="section-label">GOT QUESTIONS?</span>

        <h2>Frequently Asked Questions</h2>

        <p class="faq-description">
            Punya pertanyaan tentang SeaQuest?
            Temukan jawaban dari beberapa pertanyaan
            yang sering ditanyakan di sini!
        </p>

        <div class="faq-list">

            <details class="faq-item">
                <summary>Apa itu SeaQuest?</summary>
                <p>
                    SeaQuest merupakan media pembelajaran interaktif
                    yang menggabungkan buku dan aplikasi berbasis
                    Augmented Reality (AR) untuk mengenalkan 9 hewan
                    laut penghuni ekosistem terumbu karang.
                </p>
            </details>

            <details class="faq-item">
                <summary>Apa saja yang bisa dipelajari di SeaQuest?</summary>
                <p>
                    Kamu dapat mempelajari 9 hewan laut melalui informasi
                    mengenai ciri fisik, habitat, makanan,
                    peran di ekosistem, dan fakta menarik dari setiap hewan.
                </p>
            </details>

            <details class="faq-item">
                <summary>Apakah SeaQuest menyediakan model hewan 3D?</summary>
                <p>
                    Ya! SeaQuest menyediakan tampilan model 3D untuk
                    hewan yang memiliki prefab tersedia. Kamu juga
                    dapat memutar dan memperbesar model untuk
                    mengamatinya lebih dekat.
                </p>
            </details>

            <details class="faq-item">
                <summary>Apa itu Memory Quiz?</summary>
                <p>
                    Memory Quiz merupakan pertanyaan singkat pada
                    halaman setiap hewan untuk menguji pemahamanmu
                    setelah membaca informasi yang diberikan.
                </p>
            </details>


            <details class="faq-item">
                <summary>Bagaimana cara mendapatkan stempel hewan?</summary>
                <p>
                    Jawab pertanyaan uji ingatan pada halaman hewan
                    dengan benar. Setelah berhasil, stempel akan
                    muncul pada kartu hewan sebagai tanda bahwa
                    kamu sudah mengenalnya.
                </p>
            </details>

            <details class="faq-item">
                <summary>Apakah progress belajar dapat dilihat?</summary>
                <p>
                    Ya! SeaQuest menampilkan jumlah hewan yang sudah
                    berhasil kamu kenali melalui indikator progress
                    pada halaman Jelajah.
                </p>
            </details>

            <details class="faq-item">
                <summary>Bagaimana cara menggunakan fitur AR?</summary>
                <p>
                    Pilih fitur Scan AR, kemudian arahkan kamera
                    aplikasi ke marker yang terdapat pada halaman
                    buku SeaQuest untuk memulai pengalaman
                    Augmented Reality.
                </p>
            </details>

        </div>

    </div>

</section>


@endsection
