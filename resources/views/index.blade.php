<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wedding Invitation of Hapid & Febby</title>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
</head>
<body class="no-scroll">

    <div id="cover-undangan" class="cover-section">
        <div class="cover-content">
            <img src="{{ asset('assets/mawar_tengah.png') }}" alt="Rose" class="mawar-satu" style="margin-bottom: 20px; display: block; margin-left: auto; margin-right: auto;">
            <h1 style="font-family: 'island moment', cursive; font-size: 70px; color: #c9a650; margin-bottom: 10px;">Hapid & Febby</h1>
            <p style="font-family: 'jersey', serif; font-size: 20px; color: #c9a650;">To the Honorable, Mr./Mrs./Family</p>
            <button class="btn-buka-cover" onclick="bukaUndangan()">
                Open invitation
            </button>
        </div>
    </div>

    <div class="music-control" id="musicBtn" onclick="toggleMusic()">
        <span id="musicIcon"> </span>
    </div>
    
    <audio id="myAudio" loop>
        <source src="{{ asset('assets/wedding2.m4a') }}" type="audio/mp4">
        Your browser tidak support audio.
    </audio>

    <div class="mobile-container">
        <nav class="ig-nav">
            <div class="nav-left">
                <a href="#home" class="nav-title-logo">Febby & Hapid</a>
            </div>
            <div class="nav-right">
                <a href="#home">HOME</a>
                <a href="#schedule">DATE</a>
                <a href="#location">MAP</a>
                <a href="#rsvp" style="font-size: 18px; text-shadow: 0 0 8px rgba(201,166,80,0.5);">💌</a>
            </div>
        </nav>
        
        <section class="section hero-section" id="home">
            <div class="inisial">
                <span class="huruf huruf-l">H</span>
                <img src="{{ asset('assets/mawar_tengah.png') }}" alt="Rose" class="mawar-dua">
                <span class="huruf huruf-s">F</span>
            </div>
            <img src="{{ asset('assets/bunga_bulat.png') }}" alt="Flower Border" class="border-bunga">
            <div class="nama-pasangan">
                <h1>Hapid</h1>
                <h2 class="dan">&</h2>
                <h1>Febby</h1>
            </div>
            <img src="{{ asset('assets/kissing.png') }}" alt="Bride and Groom Illustration" class="hero-image">
        </section>

        <section class="section formal-invitation reveal" style="position: relative; text-align: center; padding: 50px 20px; border-top: 1px solid #c9a650; border-bottom: 1px solid #c9a650; margin: 20px 0; overflow: hidden;">
            <div style="position: absolute; top: -10px; left: -10px; right: -10px; bottom: -10px; background-image: url('{{ asset('assets/cupid_bg.png') }}'); background-size: cover; background-position: center; filter: blur(4px) brightness(0.4); z-index: 1;"></div>
            
            <div style="position: relative; z-index: 2;">
                <p style="font-family: 'Lora', serif; font-size: 16px; color: #efcf83; line-height: 2.2; margin: 0;">
                    Together with their families<br><br>
                    <span style="font-family: 'island moment', cursive; font-size: 60px; color: #c9a650; text-shadow: 0 0 10px rgba(201, 166, 80, 0.5);">Hapid & Febby</span><br><br>
                    request the honor of your presence<br>
                    to celebrate their wedding ceremony<br><br>
                    Tuesday, 19TH May 2026<br>
                    At 2.00 PM<br>
                    at two o'clock in the afternoon<br><br>
                    Kampus SMK Informatika Sumedang<br>
                    Sumedang, West Java<br><br>
                    <span style="font-style: italic; font-size: 14px; border-top: 1px solid #c9a650; padding-top: 10px; display: inline-block;">
                        Dress Code: Formal Attire
                    </span>
                </p>
            </div>
        </section>

        <section class="section photo-section">
            <img src="{{ asset('assets/serasi.jpeg') }}" alt="Couple Photo" class="full-image reveal">
        </section>

        <section class="section torn-section">
            <div class="inisial-simple reveal">
                <img src="{{ asset('assets/mawar_tengah.png') }}" class="mawar-tengah">
                <p>Hapid & Febby</p>
            </div>
            
            <video class="full-image photo-danau reveal" autoplay loop muted playsinline>
                <source src="{{ asset('assets/fix-final.mp4') }}" type="video/mp4">
            </video>
            
            <div style="text-align: center; margin-top: 20px; padding-bottom: 20px;" class="reveal">
                <div id="story-expandable" class="story-collapse" style="background-image: url('{{ asset('assets/cupid_bg.png') }}'); background-size: cover; background-position: center;">
                    <div class="story-content-inner">
                        <h1 class="story-title-inline">Our Story</h1>
                        <p class="story-text-inline">
                            It all started with a serendipitous meeting at a local coffee shop. He accidentally spilled his coffee, and she gently offered him a napkin. What began as an awkward apology quickly turned into hours of endless conversation. 
                            <br><br>
                            Through years of shared laughter, supporting each other's dreams, and unforgettable adventures, we realized we couldn't imagine life without one another.
                        </p>
                    </div>
                </div>
                <button id="btn-story" onclick="toggleStory(event)" class="btn-lokasi">Read Our Story</button>
            </div> 
        </section>

        <section class="section schedule-section" id="schedule">
            <h3 class="title-acara reveal">Event Schedule</h3>
            <ul class="list-acara reveal">
                <li>Wedding Ceremony - 2.00 PM</li>
                <li>Reception - 4.00 PM</li>
                <li>Dinner - 5.00 PM</li>
                <li>Photo Session - 6.00 PM</li>
            </ul>
            <video class="full-image reveal" autoplay loop muted playsinline>
                <source src="{{ asset('assets/fix-final2.mp4') }}" type="video/mp4">
            </video>
            <p class="quote reveal">
                "Two different hearts now share one destination. May this love always grow, strengthen, and lead us to endless happiness."
            </p>
        </section>

        <section class="section location-section" id="location">
            <p class="intro-lokasi reveal">
                We eagerly await the joy of your company.<br>
                Your presence and prayers will add profound meaning<br>
                to our special day.   
            </p>
            <h3 class="subtitle reveal">Our Wedding Location:</h3>
            <img src="{{ asset('assets/map.jpeg') }}" alt="Location Map" class="map-image reveal">
            <p class="pesan-hati reveal">Drive Safely<br>&<br>Have a Safe Trip</p>
            <a href="https://maps.app.goo.gl/y56fK" target="_blank" class="btn-lokasi reveal">Get Directions</a>
        </section>

        <section class="section rsvp-section" id="rsvp">
            <img src="{{ asset('assets/bunga.png') }}" alt="Flower Decoration" class="bunga-dekorasi-bawah" style="transform: rotate(180deg); margin-top: 0; margin-bottom: 25px;">
            <p class="reveal" style="font-family: 'Lora', serif; font-size: 15px; color: #887040; font-style: italic; margin-top: 10px; margin-bottom: 20px; letter-spacing: 1px; text-align: center;">
                "Your prayers and blessings are the most beautiful gifts on our new journey."
            </p>
            <h2 class="reveal">WEDDING WISHES<br>FOR THE COUPLE</h2>

            <div class="form-container reveal" style="position: relative;"> 
                <img src="{{ asset('assets/bunga3.png') }}" class="corner-flower flower-tl" alt="flower">
                <img src="{{ asset('assets/bunga3.png') }}" class="corner-flower flower-tr" alt="flower">
                <img src="{{ asset('assets/bunga3.png') }}" class="corner-flower flower-bl" alt="flower">
                <img src="{{ asset('assets/bunga3.png') }}" class="corner-flower flower-br" alt="flower">

                <form id="rsvpForm" action="{{ url('/simpan-tamu') }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <label>Your Name:</label>
                        <input type="text" name="nama" placeholder="John Doe" required>
                    </div>
                    <div class="input-group">
                        <label>Address:</label>
                        <input type="text" name="alamat" placeholder="Your City" required>
                    </div>
                    <div class="input-group">
                        <label>Wishes:</label>
                        <textarea name="ucapan" rows="4" placeholder="Write your wishes..." required></textarea>
                    </div>
                    <div class="btn-gift-container">
                        <a href="{{ url('/qr-code') }}" class="btn-custom-elegant">Unable to attend? Send your gifts here</a>
                    </div>
                    <div class="button-group">
                        <button type="reset" class="btn-reset">Reset</button>
                        <button type="submit" class="btn-kirim" id="submitBtn">Submit</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <div id="custom-alert-overlay">
        <div class="alert-premium-box" id="alertPremiumBox">
            <div class="alert-gold-icon">   </div>
            <div class="alert-premium-text">Pesan Bercahayamu<br>Berhasil Dikirimkan!</div>
        </div>
    </div>
    
    <script src="{{ asset('js/sweetalert2.js') }}"></script>
<script src="{{ asset('js/script2.js') }}"></script>
</body>
</html>
