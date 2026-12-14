<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ketut Bali: Private Guide and Driver in Bali</title>
  <meta name="description" content="Private Bali guide and driver for custom day trips, airport transfers, temple visits, and regional routes. Request a quote for your date.">
  <meta name="keywords" content="Bali private driver, Bali guide, Bali tour, private guide Bali, driver in Bali">
  <meta property="og:title" content="Ketut Bali: Private Guide and Driver">
  <meta property="og:description" content="Plan a private Bali day with a local guide and driver.">
  <meta property="og:type" content="website">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="business-whatsapp" content="{{ config('business.contact.whatsapp') }}">
  <meta name="business-email" content="{{ config('business.contact.email') }}">
  <link rel="icon" type="image/jpeg" href="{{ asset('images/ketut-logo.jpeg') }}">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a class="skip-link" href="#main-content">Skip to content</a>

<!-- NAVBAR -->
<nav class="navbar" id="navbar" aria-label="Main navigation">
  <div class="container nav-inner">
    <a href="#home" class="brand" aria-label="Ketut Bali home">
      <span class="brand-mark">
        <img src="{{ asset('images/ketut-logo.jpeg') }}" alt="Ketut Bali logo">
      </span>
      <span class="brand-text">
        <strong>Ketut Bali</strong>
        <span>Private driver &amp; local guide</span>
      </span>
    </a>

    <div class="nav-links" id="navLinks">
      <a href="#home" class="active">Home</a>
      <a href="#about">About</a>
      <a href="#destinations">Destinations</a>
      <a href="#cars">Vehicles</a>
      <a href="#gallery">Gallery</a>
      <a href="#contact">Contact</a>
    </div>

    <div class="nav-cta">
      <a href="https://wa.me/{{ config('business.contact.whatsapp') }}" class="nav-whatsapp" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">WhatsApp</a>
      <a href="#booking" class="btn btn-primary nav-book">Plan a trip</a>
      <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false" aria-controls="mobilePanel"><span></span></button>
    </div>
  </div>
</nav>

<div class="mobile-panel" id="mobilePanel" aria-hidden="true">
  <div class="mobile-panel-head">
    <span class="mobile-panel-title">Menu</span>
    <span class="mobile-panel-note">Denpasar, Bali</span>
  </div>
  <a href="#home">Home</a>
  <a href="#about">About Ketut</a>
  <a href="#destinations">Destinations</a>
  <a href="#cars">Vehicles</a>
  <a href="#gallery">Gallery</a>
  <a href="#booking">Booking</a>
  <a href="#contact">Contact</a>
  <a href="#booking" class="btn btn-primary mobile-panel-cta">Plan a trip</a>
</div>

<main id="main-content">
<!-- HERO -->
<section id="home" class="hero">
  <div class="hero-bg" aria-hidden="true">
    <video id="heroVideo" class="hero-video" autoplay muted loop playsinline preload="metadata"
      poster="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1920&q=80"
      title="Bali landscape background video">
      <source src="{{ asset('videos/hero-bali.mp4') }}" type="video/mp4">
    </video>
    <img class="hero-fallback" src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1920&q=80" alt="" aria-hidden="true" />
  </div>
  <div class="hero-overlay"></div>

  <div class="hero-content">
    <div class="hero-copy">
      <p class="hero-eyebrow">Denpasar, Bali <span class="hero-eyebrow-line" aria-hidden="true"></span> Private driver &amp; local guide</p>
      <h1 class="hero-title">A good day in Bali<br><span class="hero-title-soft">starts with the right guide.</span></h1>
      <p class="hero-desc">I’m Ketut. I help you plan comfortable private trips around Bali, from airport pickups to quiet temples, rice terraces, and the places you’d miss on your own.</p>
      <div class="hero-actions">
        <a href="#booking" class="btn btn-primary btn-lg">Plan my trip</a>
        <a href="#destinations" class="btn btn-ghost btn-lg hero-btn-secondary">See destinations</a>
      </div>
      <div class="hero-notes" aria-label="Service highlights">
        <div class="hero-note">
          <span class="hero-note-label">Private</span>
          <span class="hero-note-text">Your own car, your own pace.</span>
        </div>
        <div class="hero-note">
          <span class="hero-note-label">Local</span>
          <span class="hero-note-text">Honest tips from someone who lives here.</span>
        </div>
        <div class="hero-note">
          <span class="hero-note-label">Flexible</span>
          <span class="hero-note-text">Plans can change with weather and mood.</span>
        </div>
      </div>
    </div>

    <div class="hero-aside" aria-label="Featured destinations">
      <div class="hero-aside-head">
        <span class="hero-aside-label">Popular routes</span>
        <button class="hero-video-toggle" id="heroVideoToggle" type="button" aria-label="Pause background video" title="Pause video">Pause video</button>
      </div>

      <div class="hero-cards" id="heroSlider" aria-label="Featured destinations slider">
        <div class="hero-slider-viewport" id="heroViewport" aria-live="polite">
          <div class="hero-slider-track" id="heroSliderTrack" role="list">
            <!-- slides injected by JS from DEST_DATA -->
          </div>
        </div>
        <div class="hero-slider-controls" aria-label="Slider controls">
          <div class="hero-dots" id="heroDots" role="group" aria-label="Choose a destination"></div>
        </div>
      </div>
      <p class="hero-slider-hint">Choose a route, then ask for price and availability.</p>
    </div>
  </div>

  <a href="#about" class="scroll-indicator" aria-label="Scroll to about section">
    <span class="scroll-line" aria-hidden="true"></span>
    <span>Scroll</span>
  </a>
</section>

<!-- ABOUT ME -->
<section id="about" class="section">
  <div class="container">
    <div class="about-grid">
      <div class="about-media reveal reveal--left">
        <div class="about-img-wrap">
          <img src="{{ asset('images/ketut-about.jpeg') }}" alt="Ketut Bali Private Guide">
        </div>
        <div class="about-badge about-badge--exp reveal reveal--pop reveal-delay-5">
          <i>★</i>
          <div><div style="font-weight:800;font-size:18px;line-height:1">Private service</div><div style="color:#64748B;font-size:12px">Local guide and driver</div></div>
        </div>
        <div class="about-badge about-badge--lang reveal reveal--pop reveal-delay-4">
          <i>◐</i>
          <div><div style="font-weight:700;font-size:13px">English • Indonesian</div><div style="color:#64748B;font-size:12px">Japanese : basic</div></div>
        </div>
      </div>
      <div>
        <span class="eyebrow reveal reveal--right">About Me</span>
        <h2 class="section-title reveal reveal--right reveal-delay-1">Meet Your Bali <span>Travel Companion</span></h2>
        <p class="reveal reveal--right reveal-delay-2" style="color:#475569;line-height:1.8;margin-top:10px">Om Swastiastu. I'm <strong style="color:#0F172A">Ketut</strong>, a private guide and driver based in Denpasar. I can help you plan a day around local places, temple visits, food stops, and the pace that feels right for you.</p>
        <p class="reveal reveal--right reveal-delay-3" style="color:#64748B;line-height:1.8;margin-top:12px">I know the routes, warungs, and temple customs that make a visit easier to understand. Tell me what you want to see, and I will help shape a practical itinerary.</p>

        <ul class="about-list">
          <li class="reveal reveal--right reveal-delay-3"><i>✓</i><div><strong>Base & Service Area</strong>: Based at <strong>{{ config('business.contact.address') }}</strong> and serving destinations across Bali.</div></li>
          <li class="reveal reveal--right reveal-delay-4"><i>♥</i><div><strong>Philosophy</strong>: “Tamu adalah keluarga”, or guests are family. Warm, honest, and on time.</div></li>
          <li class="reveal reveal--right reveal-delay-5"><i>✦</i><div><strong>Experience</strong>: temple etiquette, nature routes, photography stops, and food recommendations.</div></li>
        </ul>

        <div class="stats-grid reveal reveal--right reveal-delay-6" aria-label="Ketut Bali experience in numbers">
          <div class="stat-card"><b class="stat-value" data-count-to="500" data-suffix="++" aria-label="500 plus">0</b><span>Happy guests</span></div>
          <div class="stat-card"><b class="stat-value" data-count-to="50" data-suffix="++" aria-label="50 plus">0</b><span>Destinations explored</span></div>
          <div class="stat-card"><b class="stat-value" data-count-to="25" data-suffix="+" aria-label="25 plus">0</b><span>Years of experience</span></div>
          <div class="stat-card"><b class="stat-value" data-count-to="100" data-suffix="%" aria-label="100 percent trustworthy">0</b><span>Trustworthy service</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CAMERA KIT -->
<section id="cameraKit" class="section section--soft">
  <div class="container">
    <div class="heading-center reveal">
      <span class="eyebrow">Camera Kit</span>
      <h2 class="section-title">Keep the <span>moment</span></h2>
      <p class="section-desc">Two ways to keep the feeling of your Bali day, from the road to the air.</p>
    </div>

    <div class="camera-kit-grid">
      <article class="camera-card camera-card--gopro reveal">
        <div class="camera-card-head">
          <div>
            <span class="camera-label">Action camera</span>
            <h3>GoPro</h3>
          </div>
          <span class="camera-number" aria-hidden="true">01</span>
        </div>
        <p>GoPro menangkap perjalanan dari sudut yang lebih dekat: jalan menuju temple, tikungan pegunungan, dan aktivitas di dekat air. Wide angle footage membuat perjalanan terasa lebih hidup.</p>
        <div class="camera-product-shot">
          <img src="https://images.pexels.com/photos/19065585/pexels-photo-19065585.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1200" alt="GoPro action camera placed on the sand in Bali" loading="lazy">
          <span>GoPro action camera</span>
        </div>
        <div class="camera-gallery" aria-label="GoPro documentation gallery">
          <figure><img src="https://images.pexels.com/photos/10740491/pexels-photo-10740491.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=900" alt="Traveler riding a scooter along a Bali beach road" loading="lazy"><figcaption>POV road moment</figcaption></figure>
          <figure><img src="https://images.pexels.com/photos/8289874/pexels-photo-8289874.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=900" alt="Travel moment captured while riding through a tropical landscape" loading="lazy"><figcaption>On the way</figcaption></figure>
          <figure><img src="https://images.pexels.com/photos/739671/pexels-photo-739671.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=900" alt="Action travel moment with people moving through the air" loading="lazy"><figcaption>Wide angle action</figcaption></figure>
        </div>
        <ul class="camera-list"><li>Wide and immersive footage</li><li>Useful for beaches, roads, and active stops</li><li>Shareable clips from your day</li></ul>
      </article>

      <article class="camera-card camera-card--drone reveal reveal-delay-1">
        <div class="camera-card-head">
          <div>
            <span class="camera-label">Compact drone</span>
            <h3>DJI Neo 2</h3>
          </div>
          <span class="camera-number" aria-hidden="true">02</span>
        </div>
        <p>DJI Neo 2 dipakai untuk sudut pandang dari atas, seperti pesisir, sawah, dan tata kota Bali. Pesawat ini ringan, mudah dibawa, dan cocok untuk follow shot yang singkat.</p>
        <div class="camera-product-shot">
          <img src="https://cdn.shopify.com/s/files/1/0657/0023/3325/files/H-3.webp?v=1765966595" alt="DJI Neo 2 compact follow me camera drone product photo" loading="lazy">
          <span>DJI Neo 2 drone</span>
        </div>
        <div class="camera-gallery" aria-label="DJI Neo 2 documentation gallery">
          <figure><img src="https://images.pexels.com/photos/6407829/pexels-photo-6407829.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=900" alt="Aerial view of Angel Billabong on Nusa Penida" loading="lazy"><figcaption>Nusa Penida from above</figcaption></figure>
          <figure><img src="https://images.pexels.com/photos/11186280/pexels-photo-11186280.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=900" alt="Aerial view of a turquoise Bali beach" loading="lazy"><figcaption>Coastline</figcaption></figure>
          <figure><img src="https://images.pexels.com/photos/17053168/pexels-photo-17053168.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=900" alt="Bali countryside with Mount Agung in the distance" loading="lazy"><figcaption>Mount Agung view</figcaption></figure>
        </div>
        <div class="camera-video">
          <video controls preload="metadata" playsinline poster="https://images.pexels.com/photos/6407829/pexels-photo-6407829.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1200" aria-label="Preview of Bali aerial drone footage">
            <source src="https://videos.pexels.com/video-files/17729046/17729046-sd_640_360_30fps.mp4" type="video/mp4">
            Browser Anda tidak mendukung video HTML5.
          </video>
          <p>Preview footage aerial untuk demonstrasi. Video ini dapat diganti dengan rekaman flight asli guide.</p>
        </div>
        <ul class="camera-list"><li>4K style aerial perspectives</li><li>Lightweight and easy to carry</li><li>Best for coastline and landscape views</li></ul>
      </article>
    </div>
  </div>
</section>

<!-- ABOUT BALI -->
<section id="aboutBali" class="section section--soft">
  <div class="container">
    <div class="heading-center reveal">
      <span class="eyebrow">Island of Gods</span>
      <h2 class="section-title">Discover the <span>Island of the Gods</span></h2>
      <p class="section-desc">Bali is more than beaches. Temples, daily offerings, food, and local neighborhoods shape how a visit feels.</p>
    </div>

    <div class="bali-grid">
      <div class="bali-card reveal"><i>◈</i><h4>Culture</h4><p style="color:#64748B;font-size:14px;margin-top:8px;line-height:1.6">Daily offerings (canang sari), temple anniversaries, and gamelan : spirituality woven into everyday life.</p></div>
      <div class="bali-card reveal reveal-delay-1"><i>⛰</i><h4>Nature</h4><p style="color:#64748B;font-size:14px;margin-top:8px;line-height:1.6">Volcanoes, terraced rice fields, waterfalls and black sand beaches within a two hour drive.</p></div>
      <div class="bali-card reveal reveal-delay-2"><i>✦</i><h4>Adventure</h4><p style="color:#64748B;font-size:14px;margin-top:8px;line-height:1.6">Sunrise treks, snorkeling, white water rafting, and hidden canyon swings for every pace.</p></div>
      <div class="bali-card reveal reveal-delay-3"><i>☾</i><h4>Spiritual Journey</h4><p style="color:#64748B;font-size:14px;margin-top:8px;line-height:1.6">Purification at Tirta Empul, meditation in Ubud, and sunset blessings at Tanah Lot.</p></div>
    </div>

    <div class="bali-feature reveal">
      <img loading="lazy" decoding="async" src="https://i.pinimg.com/1200x/fd/8e/3c/fd8e3c11d39c24580e0a08615570b3f0.jpg" alt="Bali temple Island of Gods" referrerpolicy="no-referrer" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=900&q=80'">
      <div class="bali-feature-content">
        <span style="color:#7DD3FC;font-weight:700;letter-spacing:.14em;text-transform:uppercase;font-size:12px">Why Bali Captivates</span>
        <h3>Where Every Day Feels Like a Ceremony</h3>
        <p>From the incense of a morning offering to the echo of Kecak at cliffside sunset, Bali invites you to slow down and feel. Let me show you the Bali that guidebooks miss : family compounds, local markets, and the forest temples where time stands still.</p>
        <div class="bali-tags"><span>Temples &amp; Rituals</span><span>Beach Clubs &amp; Surf</span><span>Rice Terraces</span><span>Balinese Cuisine</span></div>
      </div>
    </div>
  </div>
</section>

<!-- DESTINATIONS -->
<section id="destinations" class="section">
  <div class="container">
    <div class="heading-center reveal">
      <span class="eyebrow">BEAUTIFUL DESTINATIONS</span>
      <h2 class="section-title">See the beautiful <span>destinations</span></h2>
      <p class="section-desc">See the beautiful destinations : handpicked beaches, temples, nature and culture for your perfect day in Bali.</p>
    </div>

    <div class="filter-bar reveal" role="group" aria-label="Destination filters">
      <button class="filter-btn active" data-filter="all" aria-pressed="true">All</button>
      <button class="filter-btn" data-filter="beach" aria-pressed="false">Beach</button>
      <button class="filter-btn" data-filter="temple" aria-pressed="false">Temple</button>
      <button class="filter-btn" data-filter="nature" aria-pressed="false">Nature</button>
      <button class="filter-btn" data-filter="culture" aria-pressed="false">Culture</button>
      <button class="filter-btn" data-filter="adventure" aria-pressed="false">Adventure</button>
    </div>

    <div class="dest-grid" id="destGrid">
      <article class="dest-card reveal" data-category="temple" data-slug="uluwatu">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/c/c6/Kuta_Bali_Indonesia_Pura-Luhur-Uluwatu-04.jpg/1280px-Kuta_Bali_Indonesia_Pura-Luhur-Uluwatu-04.jpg" alt="Uluwatu"><span class="dest-badge">Temple • Beach</span></div>
        <div class="dest-body"><h4>Uluwatu Temple</h4><div class="loc">📍 Bukit Peninsula, South Bali</div><p>Dramatic cliff temple with ocean panorama and iconic Kecak fire dance at sunset.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="uluwatu">View route</button><span class="dest-meta">Ask about this route</span></div></div>
      </article>
      <article class="dest-card reveal reveal-delay-1" data-category="temple" data-slug="tanah-lot">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/6/64/Tanah-Lot_Bali_Indonesia_Pura-Tanah-Lot-01.jpg/1280px-Tanah-Lot_Bali_Indonesia_Pura-Tanah-Lot-01.jpg" alt="Tanah Lot"><span class="dest-badge">Temple</span></div>
        <div class="dest-body"><h4>Tanah Lot</h4><div class="loc">📍 Tabanan, West Bali</div><p>Iconic sea temple perched on a rock : best visited for sunset silhouettes.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="tanah-lot">View route</button><span style="color:#64748B;font-size:12px">★ 4.8</span></div></div>
      </article>
      <article class="dest-card reveal reveal-delay-2" data-category="nature" data-slug="tegallalang">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/8/8a/Rice_terraces%2C_Bali.jpg/1280px-Rice_terraces%2C_Bali.jpg" alt="Tegallalang"><span class="dest-badge">Nature • Culture</span></div>
        <div class="dest-body"><h4>Tegallalang Rice Terrace</h4><div class="loc">📍 Ubud, Central Bali</div><p>Emerald terraces, palm swings and local warungs with valley views.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="tegallalang">View route</button><span class="dest-meta">Ask about this route</span></div></div>
      </article>
      <article class="dest-card reveal reveal-delay-3" data-category="nature" data-slug="kintamani">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/3/36/Mount_batur_and_lake.jpg/1280px-Mount_batur_and_lake.jpg" alt="Kintamani"><span class="dest-badge">Nature</span></div>
        <div class="dest-body"><h4>Kintamani</h4><div class="loc">📍 Bangli, North East</div><p>Volcano & lake panorama with cool mountain air and hot springs nearby.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="kintamani">View route</button><span style="color:#64748B;font-size:12px">★ 4.7</span></div></div>
      </article>
      <article class="dest-card reveal" data-category="adventure" data-slug="nusa-penida">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/1/19/Kelingking_Beach_%28T-Rex_Bay%29_of_Nusa_Penida%2C_Bali_%282025%29_-_img_02.jpg/1280px-Kelingking_Beach_%28T-Rex_Bay%29_of_Nusa_Penida%2C_Bali_%282025%29_-_img_02.jpg" alt="Nusa Penida"><span class="dest-badge">Adventure • Beach</span></div>
        <div class="dest-body"><h4>Nusa Penida</h4><div class="loc">📍 Nusa Islands</div><p>Kelingking cliffs, Diamond Beach and snorkeling with manta rays.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="nusa-penida">View route</button><span class="dest-meta">Ask about this route</span></div></div>
      </article>
      <article class="dest-card reveal reveal-delay-1" data-category="culture" data-slug="tirta-empul">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/b/bd/Tirta_Empul_Temple.jpg/1280px-Tirta_Empul_Temple.jpg" alt="Tirta Empul"><span class="dest-badge">Culture • Temple</span></div>
        <div class="dest-body"><h4>Tirta Empul</h4><div class="loc">📍 Tampaksiring, Gianyar</div><p>Sacred spring temple for melukat purification : a moving spiritual ritual.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="tirta-empul">View route</button><span style="color:#64748B;font-size:12px">★ 4.8</span></div></div>
      </article>
      <article class="dest-card reveal reveal-delay-2" data-category="beach" data-slug="seminyak">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/f/f4/Seminyak_Beach_at_sunset.jpg/1280px-Seminyak_Beach_at_sunset.jpg" alt="Seminyak"><span class="dest-badge">Beach</span></div>
        <div class="dest-body"><h4>Seminyak</h4><div class="loc">📍 Badung, South Bali</div><p>Stylish beach clubs, boutique shopping and sunset cocktails.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="seminyak">View route</button><span style="color:#64748B;font-size:12px">★ 4.6</span></div></div>
      </article>
      <article class="dest-card reveal reveal-delay-3" data-category="culture" data-slug="ubud">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/8/89/Houses_over_Tukad_Ubud_river_ravine_in_Ubud%2C_Bali%2C_20220823_0920_0270.jpg/1280px-Houses_over_Tukad_Ubud_river_ravine_in_Ubud%2C_Bali%2C_20220823_0920_0270.jpg" alt="Ubud"><span class="dest-badge">Culture</span></div>
        <div class="dest-body"><h4>Ubud</h4><div class="loc">📍 Gianyar, Central Bali</div><p>Heart of arts: Monkey Forest, markets, galleries and jungle retreats.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="ubud">View route</button><span class="dest-meta">Ask about this route</span></div></div>
      </article>
      <article class="dest-card reveal" data-category="beach" data-slug="gili-trawangan">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://upload.wikimedia.org/wikipedia/commons/0/0a/Gili_Trawangan_from_Gili_Meno.jpg" alt="Gili Trawangan"><span class="dest-badge">Beach • Island</span></div>
        <div class="dest-body"><h4>Gili Trawangan</h4><div class="loc">📍 Gili Islands, Lombok</div><p>Largest of the Gilis : vibrant, car free island with turtle snorkeling, sunset swings & beachfront nightlife.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="gili-trawangan">View route</button><span class="dest-meta">Ask about this route</span></div></div>
      </article>
      <article class="dest-card reveal reveal-delay-1" data-category="beach" data-slug="gili-air">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/0/05/Gili_Air_banner_Harbour_area.jpg/1280px-Gili_Air_banner_Harbour_area.jpg" alt="Gili Air"><span class="dest-badge">Beach • Honeymoon</span></div>
        <div class="dest-body"><h4>Gili Air</h4><div class="loc">📍 Gili Islands, Lombok</div><p>The peaceful middle Gili : perfect for couples. White sand, crystal water & slow island life. Fast boat arranged.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="gili-air">View route</button><span style="color:#64748B;font-size:12px">★ 4.8</span></div></div>
      </article>
      <article class="dest-card reveal reveal-delay-2" data-category="temple" data-slug="lempuyang">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/f/fa/Bali_Pura_Lempuyang_Luhur.jpg/1280px-Bali_Pura_Lempuyang_Luhur.jpg" alt="Lempuyang Temple Gate of Heaven" style="object-position:center 30%" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1573790387438-4da905039392?auto=format&fit=crop&w=700&q=80'"><span class="dest-badge">Temple • Iconic</span></div>
        <div class="dest-body"><h4>Lempuyang Temple</h4><div class="loc">📍 Karangasem, East Bali</div><p>Gate of Heaven : the Instagram famous split gate framing Mount Agung. Best at sunrise before the crowds.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="lempuyang">View route</button><span class="dest-meta">Ask about this route</span></div></div>
      </article>
      <article class="dest-card reveal reveal-delay-3" data-category="temple" data-slug="besakih">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://upload.wikimedia.org/wikipedia/commons/0/02/Mother_Temple_of_Besakih.jpg" alt="Besakih Temple"><span class="dest-badge">Temple • Mother Temple</span></div>
        <div class="dest-body"><h4>Besakih Temple</h4><div class="loc">📍 Karangasem, on Mt. Agung slopes</div><p>Bali's Mother Temple : largest & holiest complex with 23 temples. Majestic, sacred, and centuries old.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="besakih">View route</button><span class="dest-meta">Ask about this route</span></div></div>
      </article>
      <!-- JEEP SUNRISE - NEW -->
      <article class="dest-card reveal" data-category="adventure" data-slug="jeep-sunrise" style="border:1.5px solid #B45309; box-shadow: 0 8px 32px rgba(245,158,11,.18)">
        <div class="dest-img">
          <img loading="lazy" decoding="async" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/4/48/Sunrise_at_Mt_Batur%2C_Bali.jpg/1280px-Sunrise_at_Mt_Batur%2C_Bali.jpg" alt="Jeep Sunrise Mount Batur" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1486938069211-58238e8b4ab3?auto=format&fit=crop&w=700&q=80'">
          <span class="dest-badge" style="background:linear-gradient(135deg,#B45309,#EF4444);color:#fff;border:none">🔥 Adventure • Sunrise</span>
          <span style="position:absolute;top:12px;right:12px;background:#fff;color:#92400E;font-weight:800;font-size:11px;padding:5px 10px;border-radius:999px;letter-spacing:.06em;box-shadow:0 4px 12px rgba(0,0,0,.15)">Featured route</span>
        </div>
        <div class="dest-body">
          <h4>Jeep Sunrise : Mount Batur</h4>
          <div class="loc">📍 Kintamani, Mount Batur Caldera • 04:00 AM Pickup</div>
          <p>No hiking needed! Ride a 4×4 Jeep to the sunrise point, enjoy volcanic panorama, black lava fields & hot springs : perfect for families & beginners.</p>
          <div style="display:flex;gap:6px;flex-wrap:wrap;margin:10px 0 12px">
            <span style="font-size:11px;font-weight:700;padding:4px 8px;border-radius:999px;background:#FFFBEB;color:#92400E;border:1px solid #FDE68A">4WD Jeep</span>
            <span style="font-size:11px;font-weight:700;padding:4px 8px;border-radius:999px;background:#FFF7ED;color:#9A3412;border:1px solid #FED7AA">+ Breakfast</span>
            <span style="font-size:11px;font-weight:700;padding:4px 8px;border-radius:999px;background:#F0FDF4;color:#166534;border:1px solid #BBF7D0">No Trekking</span>
          </div>
          <div class="dest-foot"><button class="dest-link js-open-dest" data-slug="jeep-sunrise" style="color:#D97706">View Jeep route</button><span class="dest-meta">Ask about this route</span></div>
        </div>
      </article>
      <!-- BATUR TRACKING - NEW -->
      <article class="dest-card reveal reveal-delay-1" data-category="adventure" data-slug="batur-tracking" style="border:1.5px solid #0369A1; box-shadow: 0 8px 32px rgba(14,165,233,.18)">
        <div class="dest-img">
          <img loading="lazy" decoding="async" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/2/2f/Sunrise_from_Mount_Batur.jpg/1280px-Sunrise_from_Mount_Batur.jpg" alt="Batur Tracking Sunrise Trek" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1501554728187-ce583db33af7?auto=format&fit=crop&w=700&q=80'">
          <span class="dest-badge" style="background:linear-gradient(135deg,#0369A1,#6366F1);color:#fff;border:none">⛰ Adventure • Trekking</span>
          <span style="position:absolute;top:12px;right:12px;background:#0F172A;color:#fff;font-weight:800;font-size:11px;padding:5px 10px;border-radius:999px;letter-spacing:.06em">SUNRISE TREK</span>
        </div>
        <div class="dest-body">
          <h4>Batur Tracking : Sunrise Trek</h4>
          <div class="loc">📍 Mount Batur 1.717 mdpl • Start 02:30 AM</div>
          <p>Trek to the summit for a legendary sunrise above the clouds. Guided hike, headlamp, breakfast on the volcano & natural hot spring after.</p>
          <div style="display:flex;gap:6px;flex-wrap:wrap;margin:10px 0 12px">
            <span style="font-size:11px;font-weight:700;padding:4px 8px;border-radius:999px;background:#EFF6FF;color:#1E40AF;border:1px solid #BFDBFE">Guide License</span>
            <span style="font-size:11px;font-weight:700;padding:4px 8px;border-radius:999px;background:#FEF2F2;color:#991B1B;border:1px solid #FECACA">Medium Trek</span>
            <span style="font-size:11px;font-weight:700;padding:4px 8px;border-radius:999px;background:#FFFBEB;color:#92400E;border:1px solid #FDE68A">Sunrise View</span>
          </div>
          <div class="dest-foot"><button class="dest-link js-open-dest" data-slug="batur-tracking" style="color:#0369A1">View trekking route</button><span class="dest-meta">Ask about this route</span></div>
        </div>
      </article>
      <!-- SNORKELING -->
      <article class="dest-card reveal reveal-delay-2" data-category="adventure" data-slug="snorkeling">
        <div class="dest-img"><img src="https://upload.wikimedia.org/wikipedia/commons/6/6e/Snorkeling_Pemuteran_Bali_1.jpg" alt="Snorkeling Bali" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1583212292454-1fe6229603b7?auto=format&fit=crop&w=700&q=80'"><span class="dest-badge">Adventure • Beach</span></div>
        <div class="dest-body"><h4>Snorkeling</h4><div class="loc">📍 Blue Lagoon & Tanjung Jepun, East Bali</div><p>Crystal clear water, vibrant coral reefs & tropical fish : snorkel with an expert guide, all gear included. Perfect for beginners & families.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="snorkeling">View route</button><span class="dest-meta">Ask about this route</span></div></div>
      </article>
      <!-- UBUD SWING -->
      <article class="dest-card reveal reveal-delay-3" data-category="adventure" data-slug="ubud-swing">
        <div class="dest-img"><img loading="lazy" decoding="async" src="https://upload.wikimedia.org/wikipedia/commons/0/0f/Terrace_River_Pool_Swing_Bali.jpg" alt="Ubud Swing" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=700&q=80'"><span class="dest-badge">Adventure • Nature</span></div>
        <div class="dest-body"><h4>Ubud Swing</h4><div class="loc">📍 Ubud, Central Bali</div><p>Soar high above the lush jungle valley on Bali's iconic swing : breathtaking rice terrace views & unforgettable photo moments.</p><div class="dest-foot"><button class="dest-link js-open-dest" data-slug="ubud-swing">View route</button><span class="dest-meta">Ask about this route</span></div></div>
      </article>
    </div>
      <div class="dest-more-wrap reveal" id="destMoreWrap">
        <button class="btn btn-ghost dest-more-btn" id="destShowMoreBtn" type="button"><span id="destShowMoreLabel">Lihat Selengkapnya</span> <span class="dest-more-count" id="destShowMoreCount">+8 lagi</span> <span aria-hidden="true">↓</span></button>
        <button class="btn btn-ghost dest-more-btn" id="destShowLessBtn" type="button" style="display:none">Ciutkan <span aria-hidden="true">↑</span></button>
        <p class="dest-more-hint" id="destMoreHint">Menampilkan <b id="destVisibleNum">8</b> dari <b id="destTotalNum">16</b> destinasi</p>
      </div>
  </div>
</section>

<!-- OUR CARS : FLEET CATEGORIES -->
<section id="cars" class="section section--soft">
  <div class="container">
    <div class="heading-center reveal">
      <span class="eyebrow">Private Transport</span>
      <h2 class="section-title">Choose Your <span>Ride</span></h2>
      <p class="section-desc">Only 2 choices : simple &amp; clear. Pick a <b>category</b>: <b>Mini Van</b> for small groups (Terios &amp; APV) or <b>Van</b> for big family (Hiace). Clean, AC, private driver : your comfort first.</p>
    </div>

    <div class="fleet-grid">
      <!-- MINI VAN -->
      <div class="fleet-card fleet-card--minivan reveal" id="fleetMinivan">
        <div class="fleet-top">
          <div class="fleet-icon fleet-icon--blue">◈</div>
          <div class="fleet-top-text">
            <div class="fleet-label">Category 01 • 4 to 7 passengers • Featured route</div>
            <h3>Mini Van</h3>
            <p>Agile, fuel efficient & stylish : perfect for couples & small families cruising Ubud to Kintamani.</p>
          </div>
          <span class="fleet-count">2 Cars</span>
        </div>

        <div class="fleet-visual">
          <div class="car-slider" id="carSlider">
            <div class="car-slider-track">
              <div class="car-slide is-active">
                <img src="{{ asset('images/terios.jpeg') }}" alt="Toyota Terios X ADS" style="object-position:center 45%">
                <span class="fleet-badge">Terios X ADS</span>
              </div>
              <div class="car-slide">
                <img src="{{ asset('images/apv.jpeg') }}" alt="Suzuki APV Arena" style="object-position:center 88%">
                <span class="fleet-badge">APV Arena</span>
              </div>
            </div>
            <span class="fleet-live">Availability on request</span>
          </div>
        </div>

        <div class="fleet-body">
          <h4>Toyota Terios X ADS &amp; Suzuki APV Arena</h4>
          <p>Both mini vans ready for small groups : sporty Terios with high driving position, or the roomier APV with extra cabin for 7.</p>
          <div class="fleet-list fleet-list--info">
            <div class="fleet-list-item">
              <span class="fleet-list-icon">🚙</span>
              <div class="fleet-list-text">
                <strong>Toyota Terios X ADS</strong>
                <small>6 Pax • SUV • Full AC • ADS Aero Kit</small>
              </div>
            </div>
            <div class="fleet-list-item">
              <span class="fleet-list-icon">🚐</span>
              <div class="fleet-list-text">
                <strong>Suzuki APV Arena</strong>
                <small>7 Pax • Extra Cabin • Dual AC • Sliding Door</small>
              </div>
            </div>
          </div>
          <div class="car-specs">
            <div class="spec"><i>◐</i> 6 to 7 Passengers</div>
            <div class="spec"><i>▭</i> 2 to 4 Luggage</div>
            <div class="spec"><i>❄</i> Full AC</div>
            <div class="spec"><i>✓</i> Private Driver</div>
          </div>
          <div class="fleet-ideal"><span>★</span> Best for: couples, 4 friends &amp; small families on Ubud : Kintamani routes</div>
          <a href="#booking" class="btn btn-dark fleet-book" data-vehicle="Mini Van" style="width:100%">Book Mini Van →</a>
          <div class="fleet-note">Exact car (Terios or APV) confirmed by Ketut after booking, based on availability.</div>
        </div>
      </div>

      <!-- VAN -->
      <div class="fleet-card fleet-card--van reveal reveal-delay-1" id="fleetVan">
        <div class="fleet-top">
          <div class="fleet-icon fleet-icon--amber">⬢</div>
          <div class="fleet-top-text">
            <div class="fleet-label fleet-label--amber">Category 02 • 10 : 14 Pax • Group Comfort</div>
            <h3>Van</h3>
            <p>Toyota Hiace : wide cabin, high roof, smooth ride. Everyone together, all luggage fits.</p>
          </div>
          <span class="fleet-count fleet-count--amber">Big Group</span>
        </div>

        <div class="fleet-visual">
          <div class="fleet-img-wrap">
            <img src="{{ asset('images/hiace.jpeg') }}" alt="Toyota Hiace High Roof Van">
            <span class="fleet-badge fleet-badge--amber">Toyota Hiace</span>
            <span class="fleet-live fleet-live--amber">For groups</span>
          </div>
          <div class="fleet-highlights">
            <span>❄ Dual AC + Rear Cooler</span>
            <span>🛋 Reclining + Armrest</span>
            <span>🧳 8 to 10 Koper Large</span>
          </div>
        </div>

        <div class="fleet-body">
          <h4>Toyota Hiace</h4>
          <p>Queen of group travel : high roof, captain seats, extra legroom. Ideal for 10 to 14 guests with suitcases, strollers &amp; surfboards. Long Bali loop tanpa sesak.</p>
          <div class="car-specs">
            <div class="spec"><i>◐</i> 12 to 14 Passengers</div>
            <div class="spec"><i>▭</i> 8 to 10 Luggage + Rack</div>
            <div class="spec"><i>❄</i> Dual AC Blower</div>
            <div class="spec"><i>✓</i> Reclining Seats</div>
          </div>
          <div class="fleet-ideal fleet-ideal--amber"><span>♥</span> Best for: big family, reunion, incentive &amp; temple ceremony group</div>
          <a href="#booking" class="btn btn-primary fleet-book" data-vehicle="Van" style="width:100%">Book Van →</a>
          <div class="fleet-note">Hiace is guaranteed for this category : no car choice needed.</div>
        </div>
      </div>
    </div>

    <div class="fleet-perks reveal">
      <span>✓ Free pickup in Sesetan / South Denpasar / Sanur</span> <span class="sep" aria-hidden="true">•</span> <span>✓ English speaking driver</span> <span class="sep" aria-hidden="true">•</span> <span>✓ Fuel &amp; Parking Included</span> <span class="sep" aria-hidden="true">•</span> <span>✓ Mineral Water &amp; Sarong</span>
    </div>
  </div>
</section>

<!-- WHY CHOOSE -->
<section class="section" id="why">
  <div class="container">
    <div class="heading-center reveal">
      <span class="eyebrow">Why Choose Me</span>
      <h2 class="section-title">Not Just a Driver, <span>Your Bali Family</span></h2>
    </div>
    <div class="why-grid">
      <div class="why-card reveal"><div class="why-icon">◈</div><h4>Private &amp; personalized</h4><p>One car, one guide, and a day shaped around your interests.</p></div>
      <div class="why-card reveal reveal-delay-1"><div class="why-icon">◎</div><h4>Local Bali Experience</h4><p>Born in Bali. I take you beyond tourist spots : to ceremonies, family kitchens &amp; hidden viewpoints.</p></div>
      <div class="why-card reveal reveal-delay-2"><div class="why-icon">✓</div><h4>Clear planning</h4><p>Pickup details, route notes, and timings are agreed before the trip.</p></div>
      <div class="why-card reveal"><div class="why-icon">◐</div><h4>Flexible Itinerary</h4><p>Change plans anytime. Want to stay longer at a temple? Let’s stay.</p></div>
      <div class="why-card reveal reveal-delay-1"><div class="why-icon">♥</div><h4>Friendly &amp; Professional</h4><p>Warm, honest, punctual. I help with photos, tickets, and local tips.</p></div>
      <div class="why-card reveal reveal-delay-2"><div class="why-icon">✦</div><h4>Clear quote first</h4><p>Ask what is included before you confirm the route.</p></div>
    </div>
  </div>
</section>

<!-- GALLERY -->
<section id="gallery" class="section section--soft">
  <div class="container">
    <div class="heading-center reveal">
      <span class="eyebrow">Memories</span>
      <h2 class="section-title">Bali route <span>examples</span></h2>
      <p class="section-desc">Real moments with wonderful guests : temple blessings, jungle swings, beach sunsets and laughter on the road.</p>
    </div>

    <div class="filter-bar reveal">
      <button class="filter-btn active" data-gfilter="all">All</button>
      <button class="filter-btn" data-gfilter="guests">Guests</button>
      <button class="filter-btn" data-gfilter="adventure">Adventure</button>
      <button class="filter-btn" data-gfilter="nature">Bali Nature</button>
      <button class="filter-btn" data-gfilter="culture">Cultural</button>
      <button class="filter-btn" data-gfilter="travel">Travel Moments</button>
    </div>

    <div class="gallery-grid" id="galleryGrid">
      <button type="button" class="g-item reveal" data-gcat="guests" aria-label="Open guest moment image"><img src="https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?auto=format&fit=crop&w=900&q=80" alt="Guests at Uluwatu" loading="lazy"><span class="g-overlay">Guest moment at Uluwatu</span></button>
      <button type="button" class="g-item reveal reveal-delay-1" data-gcat="nature" aria-label="Open Bali nature image"><img src="https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=700&q=80" alt="Bali temple and nature" loading="lazy"><span class="g-overlay">Bali temple and nature</span></button>
      <button type="button" class="g-item reveal reveal-delay-2" data-gcat="culture" aria-label="Open Balinese culture image"><img src="https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=700&q=80" alt="Balinese cultural setting" loading="lazy"><span class="g-overlay">Balinese culture</span></button>
      <button type="button" class="g-item reveal" data-gcat="adventure" aria-label="Open Nusa Penida image"><img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=900&q=80" alt="Nusa Penida coast" loading="lazy"><span class="g-overlay">Nusa Penida coast</span></button>
      <button type="button" class="g-item reveal reveal-delay-1" data-gcat="travel" aria-label="Open Tanah Lot image"><img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=700&q=80" alt="Tanah Lot temple" loading="lazy"><span class="g-overlay">Tanah Lot temple</span></button>
      <button type="button" class="g-item reveal reveal-delay-2" data-gcat="guests" aria-label="Open beach image"><img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=700&q=80" alt="Bali beach" loading="lazy"><span class="g-overlay">Bali beach</span></button>
      <button type="button" class="g-item reveal" data-gcat="nature" aria-label="Open Kintamani image"><img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=700&q=80" alt="Kintamani volcano" loading="lazy"><span class="g-overlay">Kintamani volcano</span></button>
      <button type="button" class="g-item reveal reveal-delay-1" data-gcat="culture" aria-label="Open temple image"><img src="https://images.unsplash.com/photo-1523531294919-4bcd7c65e216?auto=format&fit=crop&w=700&q=80" alt="Bali temple" loading="lazy"><span class="g-overlay">Bali temple</span></button>
    </div>
  </div>
</section>

<div class="lightbox" id="lightbox" aria-hidden="true" aria-label="Image viewer" aria-modal="true" role="dialog">
  <button class="lb-close" id="lbClose" aria-label="Close">✕</button>
  <button class="lb-prev" id="lbPrev" aria-label="Previous">‹</button>
  <img id="lbImg" alt="Gallery preview">
  <button class="lb-next" id="lbNext" aria-label="Next">›</button>
</div>

<!-- BOOKING -->
<section id="booking" class="section section--blue">
  <div class="container">
    <div class="heading-center reveal">
      <span class="eyebrow">Booking request</span>
      <h2 class="section-title">Tell me what you <span>want to see</span></h2>
      <p class="section-desc">Send your date, group size, vehicle preference, and planned places. You will receive a quote and availability to confirm.</p>
    </div>

    <div class="booking-wrap">
      <div class="booking-info reveal">
        <h3>Let’s craft your perfect day</h3>
        <p>Whether it’s a half day Ubud escape, a full day island loop, or a multi day adventure : I handle everything so you just enjoy.</p>
        <div class="benefits">
          <div class="benefit"><span style="width:36px;height:36px;border-radius:10px;background:#0369A1;display:grid;place-items:center">◈</span><div><strong style="font-size:14px">Direct contact</strong><div style="color:#BAE6FD;font-size:13px">Continue by WhatsApp or email</div></div></div>
          <div class="benefit"><span style="width:36px;height:36px;border-radius:10px;background:#0369A1;display:grid;place-items:center">✓</span><div><strong style="font-size:14px">Clear inclusions</strong><div style="color:#BAE6FD;font-size:13px">Ask what is included in your quote</div></div></div>
          <div class="benefit"><span style="width:36px;height:36px;border-radius:10px;background:#0369A1;display:grid;place-items:center">♥</span><div><strong style="font-size:14px">Route input</strong><div style="color:#BAE6FD;font-size:13px">Choose the pace and places</div></div></div>
        </div>
        <div class="booking-info-actions">
          <a href="https://wa.me/{{ config('business.contact.whatsapp') }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="background:#166534;box-shadow:none;border:none">💬 Chat on WhatsApp</a>
          <a href="#contact" class="btn btn-ghost" style="background:rgba(255,255,255,.12);color:#fff;border-color:rgba(255,255,255,.18)">Contact Details</a>
        </div>
      </div>

      <form class="booking-form reveal reveal-delay-1" id="bookingForm" method="POST" action="{{ route('bookings.store') }}" novalidate>
        @csrf
        <div id="successBox" class="success-box" role="status" aria-live="polite" data-has-success="{{ session('success') ? '1' : '0' }}">
          @if(session('success'))
            {{ session('success') }}
          @else
            ✓ Thank you! Your booking request has been sent. We’ll contact you soon on WhatsApp/Email.
          @endif
        </div>
        @if($errors->any())
          <div role="alert" style="background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;padding:12px;border-radius:14px;font-size:13px;margin-bottom:14px">
            <strong>Please fix the following:</strong>
            <ul style="margin:6px 0 0 18px;list-style:disc">
              @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
          </div>
        @endif
        <div id="errorBox" class="error" role="alert" aria-live="assertive" style="background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;padding:12px;border-radius:14px;font-size:13px;margin-bottom:14px;text-align:center"></div>

        <div class="form-grid">
          <div class="form-field"><label for="fullName">Full Name *</label><input id="fullName" name="full_name" value="{{ old('full_name') }}" class="input" placeholder="Your name" required aria-describedby="err-fullName"><span class="error" id="err-fullName">Please enter your name</span></div>
          <div class="form-field"><label for="email">Email Address *</label><input id="email" name="email" value="{{ old('email') }}" type="email" class="input" placeholder="you@example.com" required aria-describedby="err-email"><span class="error" id="err-email">Valid email required</span></div>
          <div class="form-field"><label for="whatsapp">WhatsApp Number *</label><input id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" class="input" placeholder="+62 8xx xxx xxx" required aria-describedby="err-whatsapp"><span class="error" id="err-whatsapp">Valid WhatsApp required</span></div>
          <div class="form-field"><label for="country">Country *</label><input id="country" name="country" value="{{ old('country') }}" class="input" placeholder="Your country" required aria-describedby="err-country"><span class="error" id="err-country">Please enter country</span></div>
          <div class="form-field"><label for="guests">Number of Guests *</label><select id="guests" name="guests" class="select" required aria-describedby="err-guests"><option value="">Select guests</option><option @selected(old('guests')=='1 Guest')>1 Guest</option><option @selected(old('guests')=='2 Guests')>2 Guests</option><option @selected(old('guests')=='3 Guests')>3 Guests</option><option @selected(old('guests')=='4 Guests')>4 Guests</option><option @selected(old('guests')=='5 Guests')>5 Guests</option><option @selected(old('guests')=='6+ Guests')>6+ Guests</option></select><span class="error" id="err-guests">Please select guests</span></div>
          <div class="form-field"><label for="vehicle">Select Vehicle *</label><select id="vehicle" name="vehicle" class="select" required aria-describedby="err-vehicle"><option value="">Select vehicle</option><option @selected(old('vehicle')=='Mini Van')>Mini Van : Terios / APV (up to 7 pax)</option><option @selected(old('vehicle')=='Van')>Van : Toyota Hiace (up to 14 pax)</option><option @selected(old('vehicle')=='Need recommendation')>Need recommendation</option></select><span class="error" id="err-vehicle">Please select vehicle</span></div>
          <div class="form-field"><label for="tourDate">Preferred Tour Date *</label><input id="tourDate" name="tour_date" value="{{ old('tour_date') }}" type="date" class="input" required aria-describedby="err-tourDate"><span class="error" id="err-tourDate">Please pick a date</span></div>
          <div class="form-field"><label for="duration">Tour Duration *</label><select id="duration" name="duration" class="select" required aria-describedby="err-duration"><option value="">Select duration</option><option value="Half Day Tour (5–6 hrs)" @selected(old('duration')=='Half Day Tour (5–6 hrs)')>Half Day Tour (5 to 6 hrs)</option><option value="Full Day Tour (10–12 hrs)" @selected(old('duration')=='Full Day Tour (10–12 hrs)')>Full Day Tour (10 to 12 hrs)</option><option value="Multi-Day Tour" @selected(old('duration')=='Multi-Day Tour')>Multi Day Tour</option><option value="Airport Transfer" @selected(old('duration')=='Airport Transfer')>Airport Transfer</option></select><span class="error" id="err-duration">Please select duration</span></div>

          <div class="form-field full"><label>Tour Type</label><div class="tour-type"><button type="button" class="chip @if(old('tour_type')=='Half Day Tour') active @endif" data-value="Half Day Tour" aria-pressed="{{ old('tour_type')=='Half Day Tour' ? 'true' : 'false' }}">Half Day Tour</button><button type="button" class="chip @if(old('tour_type')=='Full Day Tour') active @endif" data-value="Full Day Tour" aria-pressed="{{ old('tour_type')=='Full Day Tour' ? 'true' : 'false' }}">Full Day Tour</button><button type="button" class="chip @if(old('tour_type')=='Custom Tour') active @endif" data-value="Custom Tour" aria-pressed="{{ old('tour_type')=='Custom Tour' ? 'true' : 'false' }}">Custom Tour</button><button type="button" class="chip @if(old('tour_type')=='Airport Transfer') active @endif" data-value="Airport Transfer" aria-pressed="{{ old('tour_type')=='Airport Transfer' ? 'true' : 'false' }}">Airport Transfer</button></div><input type="hidden" id="tourTypeValue" name="tour_type" value="{{ old('tour_type') }}"></div>

          <div class="form-field full"><label for="tourPlan">Destination / Tour Plan *</label><textarea id="tourPlan" name="tour_plan" class="textarea" placeholder="Tell me the places or pace you have in mind" required aria-describedby="err-tourPlan">{{ old('tour_plan') }}</textarea><span class="error" id="err-tourPlan">Please describe your plan</span></div>
          <div class="form-field full"><label for="special">Special Request</label><textarea id="special" name="special_request" class="textarea" placeholder="Photo stops, dietary needs, child seat, etc. (optional)" style="min-height:72px">{{ old('special_request') }}</textarea></div>
        </div>

        <div class="form-actions"><button type="submit" class="btn-submit" id="submitBtn">Send Booking Request →</button><p class="form-note">Your contact details and trip notes are used only to respond to this booking request.</p>
          <p style="text-align:center;margin-top:10px;font-size:12.5px;color:#64748B">Admin? <a href="{{ route('bookings.index') }}" style="color:#0369A1;font-weight:700;text-decoration:underline">🔒 View all bookings →</a></p>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section">
  <div class="container">
    <div class="heading-center reveal">
      <span class="eyebrow">Guest Stories</span>
      <h2 class="section-title">What Our Guests <span>Say</span></h2>
      <p class="section-desc">Share a recent experience. Submissions are reviewed before appearing publicly.</p>
    </div>
    <script>window.__DB_REVIEWS = @json($dbReviews ?? []);</script>

    <div class="test-wrap reveal">
      <div class="test-track" id="testTrack">

      </div>
      <div class="carousel-controls"><button class="ctrl" id="testPrev" aria-label="Previous">‹</button><button class="ctrl" id="testNext" aria-label="Next">›</button></div>
      <div class="dots" id="testDots"></div>
    </div>

    <!-- Leave a Comment CTA -->
    <div class="reviews-cta reveal" style="margin-top:26px;display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:center;background:#fff;border:1px solid #E2E8F0;border-radius:18px;padding:16px 20px;box-shadow:0 10px 30px rgba(15,23,42,.06)">
      <div style="text-align:left;flex:1;min-width:220px">
        <div style="font-weight:800;font-family:Montserrat;font-size:15px;color:#0F172A">💬 Loved your trip with Ketut?</div>
        <div style="color:#64748B;font-size:13px;margin-top:2px">Share a recent experience. It will appear after a quick review.</div>
      </div>
      <button id="toggleReviewForm" class="btn btn-primary" style="white-space:nowrap">✍️ Write a Review</button>
      <span id="reviewCountBadge" style="background:#F0F9FF;border:1px solid #BAE6FD;color:#0369A1;font-weight:800;font-size:12px;padding:7px 12px;border-radius:999px">0 comments</span>
    </div>

    <!-- Review Form Panel -->
    <div id="reviewFormPanel" class="review-panel" hidden>
      <form id="reviewForm" action="{{ route('reviews.store') }}" method="POST" novalidate>
        @csrf
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px">
          <h4 style="font-family:Montserrat;font-weight:800;font-size:18px">Leave a comment</h4>
          <button type="button" id="closeReviewForm" style="width:36px;height:36px;border-radius:50%;border:1px solid #E2E8F0;background:#fff;display:grid;place-items:center">✕</button>
        </div>
        <div class="rv-grid">
          <div class="rv-field"><label for="rvName">Your Name *</label><input id="rvName" name="name" class="rv-input" placeholder="Your name" maxlength="80" required aria-describedby="rvErrName"><span class="rv-err" id="rvErrName">Name required</span></div>
          <div class="rv-field"><label for="rvFrom">From / Location</label><input id="rvFrom" name="from_location" class="rv-input" placeholder="Where are you from?" maxlength="80"></div>
        </div>
        <div class="rv-field" style="margin-top:14px">
          <label>Rating *</label>
          <div class="rv-stars" id="rvStars" role="radiogroup" aria-label="Rating">
            <button type="button" class="rv-star" data-v="1" role="radio" aria-checked="false" aria-label="1 star">★</button>
            <button type="button" class="rv-star" data-v="2" role="radio" aria-checked="false" aria-label="2 stars">★</button>
            <button type="button" class="rv-star" data-v="3" role="radio" aria-checked="false" aria-label="3 stars">★</button>
            <button type="button" class="rv-star" data-v="4" role="radio" aria-checked="false" aria-label="4 stars">★</button>
            <button type="button" class="rv-star active" data-v="5" role="radio" aria-checked="true" aria-label="5 stars">★</button>
          </div>
          <input type="hidden" id="rvRating" value="5">
        </div>
        <div class="rv-field" style="margin-top:14px">
          <label for="rvText">Your Comment *</label>
          <textarea id="rvText" name="comment" class="rv-input rv-textarea" placeholder="What should another traveler know?" maxlength="1000" required aria-describedby="rvErrText"></textarea>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:6px">
            <span class="rv-err" id="rvErrText">Please write a comment</span>
            <span style="font-size:12px;color:#64748B"><span id="rvChar">0</span>/1000</span>
          </div>
        </div>
        <button type="submit" class="btn-submit" id="rvSubmit" style="margin-top:14px">Post Comment →</button>
        <p style="text-align:center;color:#64748B;font-size:12px;margin-top:8px">Your submission will be reviewed before it appears publicly.</p>
      </form>
    </div>

    <!-- Live Comments List -->
    <div id="reviewsListWrap" style="margin-top:22px">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
        <h4 style="font-family:Montserrat;font-weight:800">Recent Comments</h4>
        <span style="background:#0F172A;color:#fff;font-size:11px;font-weight:800;padding:4px 10px;border-radius:999px" id="reviewsListCount">0</span>
      </div>
      <div id="reviewsList" class="reviews-list"></div>
      <div id="reviewsEmpty" style="background:#fff;border:1px dashed #CBD5E1;border-radius:18px;padding:28px;text-align:center;color:#64748B">
        <div style="font-size:28px">💭</div>
        <div style="font-weight:700;color:#334155;margin-top:6px">No comments yet</div>
        <div style="font-size:13px;margin-top:4px">Be the first to share your Bali story : click “Write a Review” above!</div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact" class="section section--soft">
  <div class="container">
    <div class="heading-center reveal">
      <span class="eyebrow">Get in Touch</span>
      <h2 class="section-title">Contact and <span>booking</span></h2>
      <p class="section-desc">Ask about a route, vehicle, pickup location, or an available date.</p>
    </div>

    <div class="contact-grid">
      <div class="contact-info reveal">
        <div class="contact-card"><i>📍</i><div><h4>Address</h4><p>{{ config('business.contact.address') }}<br><span style="color:#166534;font-weight:600;font-size:12px">Pickup plans are confirmed with your route</span></p></div></div>
        <div class="contact-card"><i>📞</i><div><h4>Phone / WhatsApp</h4><a href="https://wa.me/{{ config('business.contact.whatsapp') }}" target="_blank" rel="noopener noreferrer">{{ config('business.contact.whatsapp_display') }}</a><br><span style="color:#166534;font-weight:600;font-size:12px">Home base in Denpasar</span></div></div>
        <div class="contact-card"><i>✉</i><div><h4>Email</h4><a href="mailto:{{ config('business.contact.email') }}">{{ config('business.contact.email') }}</a><br><p>Use for booking details</p></div></div>
        <div class="contact-card"><i>📸</i><div><h4>Instagram</h4><a href="https://instagram.com/{{ config('business.contact.instagram') }}" target="_blank" rel="noopener noreferrer">@{{ config('business.contact.instagram') }}</a><p>Daily stories &amp; guest moments</p></div></div>
        <div class="contact-actions">
          <a href="https://wa.me/{{ config('business.contact.whatsapp') }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="flex:1;background:#166534;border:none;box-shadow:none">Chat on WhatsApp</a>
          <a href="https://instagram.com/{{ config('business.contact.instagram') }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost" style="flex:1">Follow on Instagram</a>
        </div>
      </div>

      <div class="map-wrap reveal reveal-delay-1">
        <iframe title="Jl Kresek No.9 Sesetan Map" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=Jl.+Kresek+No.9+Sesetan+Denpasar+Selatan+Kota+Denpasar+Bali+80223&z=17&output=embed"></iframe>
        <div class="map-badge">Jl. Kresek No.9, Sesetan: South Denpasar</div>
      </div>
    </div>
  </div>
</section>

</main>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="footer-brand-head"><span class="footer-logo"><img src="{{ asset('images/ketut-logo.jpeg') }}" alt="Ketut Bali logo" loading="lazy"></span><strong>Ketut Bali</strong></div>
        <p>Your trusted private guide and driver for exploring the beauty of Bali : authentic, comfortable, and made just for you.</p>
        <div class="social">
          <a href="https://wa.me/{{ config('business.contact.whatsapp') }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">💬</a>
          <a href="https://instagram.com/{{ config('business.contact.instagram') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">📸</a>
          <a href="mailto:{{ config('business.contact.email') }}" aria-label="Email">✉</a>
        </div>
      </div>
      <div>
        <h4>Quick Links</h4>
        <div class="footer-links"><a href="#home">Home</a><a href="#about">About</a><a href="#destinations">Destinations</a><a href="#cars">Cars</a><a href="#gallery">Gallery</a><a href="#booking">Booking</a><a href="#contact">Contact</a></div>
      </div>
      <div>
        <h4>Top Tours</h4>
        <div class="footer-links"><a href="#destinations">Ubud Cultural Tour</a><a href="#destinations">Uluwatu Sunset Tour</a><a href="#destinations">Kintamani Volcano</a><a href="#destinations">Nusa Penida Day Trip</a><a href="#destinations">Custom Island Tour</a></div>
      </div>
      <div>
        <h4>Contact</h4>
        <div class="footer-links"><a>📍 {{ config('business.contact.address') }}</a><a href="https://wa.me/{{ config('business.contact.whatsapp') }}" target="_blank" rel="noopener noreferrer">📞 {{ config('business.contact.whatsapp_display') }}</a><a href="mailto:{{ config('business.contact.email') }}">✉ {{ config('business.contact.email') }}</a><a href="https://instagram.com/{{ config('business.contact.instagram') }}" target="_blank" rel="noopener noreferrer">📸 @{{ config('business.contact.instagram') }}</a></div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 Ketut Bali : Private Guide &amp; Driver. All Rights Reserved.</span>
      <span>Made with ♥ in Bali : Island of Gods</span>
    </div>
  </div>
</footer>

<!-- DESTINATION DETAIL MODAL -->
<div class="dest-modal" id="destModal" aria-hidden="true" aria-labelledby="dmTitle" aria-describedby="dmBody" role="dialog" aria-modal="true">
  <div class="dest-modal-backdrop" id="dmBackdrop"></div>
  <div class="dest-modal-panel" role="document">
    <div class="dm-hero">
      <img id="dmImg" src="" alt="">
      <div class="dm-hero-top">
        <span class="dm-badge" id="dmBadge">Temple • Beach</span>
        <div class="dm-actions">
          <button class="dm-icon" id="dmShare" aria-label="Share" title="Share">↗</button>
          <button class="dm-icon" id="dmClose" aria-label="Close">✕</button>
        </div>
      </div>
      <div class="dm-hero-content">
        <h3 id="dmTitle">Uluwatu Temple</h3>
        <div class="loc"><span id="dmLoc">📍 Bukit Peninsula, South Bali</span> <span class="dm-rating" id="dmRating">Ask about availability</span></div>
      </div>
    </div>
    <div class="dm-tabs" role="tablist" aria-label="Destination details">
      <button class="dm-tab active" role="tab" id="tab-overview" aria-controls="pane-overview" aria-selected="true" data-tab="overview">Overview</button>
      <button class="dm-tab" role="tab" id="tab-itinerary" aria-controls="pane-itinerary" aria-selected="false" tabindex="-1" data-tab="itinerary">Itinerary</button>
      <button class="dm-tab" role="tab" id="tab-gallery" aria-controls="pane-gallery" aria-selected="false" tabindex="-1" data-tab="gallery">Gallery</button>
      <button class="dm-tab" role="tab" id="tab-info" aria-controls="pane-info" aria-selected="false" tabindex="-1" data-tab="info">Good to Know</button>
    </div>
    <div class="dm-body" id="dmBody">
      <div class="dm-pane active" id="pane-overview" role="tabpanel" aria-labelledby="tab-overview" aria-hidden="false"></div>
      <div class="dm-pane" id="pane-itinerary" role="tabpanel" aria-labelledby="tab-itinerary" aria-hidden="true"></div>
      <div class="dm-pane" id="pane-gallery" role="tabpanel" aria-labelledby="tab-gallery" aria-hidden="true"></div>
      <div class="dm-pane" id="pane-info" role="tabpanel" aria-labelledby="tab-info" aria-hidden="true"></div>
    </div>
    <div class="dm-cta">
      <a href="#booking" class="btn btn-dark" id="dmBook" style="flex:1.2">Add to booking form →</a>
      <a href="https://wa.me/{{ config('business.contact.whatsapp') }}" class="btn btn-ghost" id="dmWa" target="_blank" rel="noopener noreferrer" style="flex:1">💬 Ask on WhatsApp</a>
    </div>
  </div>
</div>

<button class="back-to-top" id="backToTop" aria-label="Back to top">↑</button>

</body>
</html>
