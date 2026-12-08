<?php
$pageTitle       = 'Ganga Sagar Yatra & Eastern India Circuit — Dodla\'s Tours & Travels';
$pageDescription = 'Ganga Sagar Yatra & Eastern India Circuit - Holy Ganga Sagar snanam, Puri Jagannath Dham, Konark Sun Temple, Lingaraj, Kamakhya Shaktipeeth, Baidyanath Jyotirlinga, and Tarapith. Conducted with devotion since 1962 by Dodla\'s Tours & Travels.';
$activeNav       = 'fixed';
$showCtaBanner   = false;
$pageHeadExtra   = '  <link rel="stylesheet" href="css/fixed-departure-details.css?v=1">';
$pageScriptsExtra = '  <script src="js/fixed-departure-details.js?v=1"></script>';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/topbar.php';
require __DIR__ . '/includes/header.php';
?>

  <!-- ==========================================================================
       3. TOUR HERO / OVERVIEW SECTION
       ========================================================================== -->
  <section class="tour-hero-section">
    <div class="luxury-container">
      <div class="tour-breadcrumb">
        <a href="<?= dodla_url('index') ?>">Home</a>
        <span>/</span>
        <a href="<?= dodla_url('fixeddeparture') ?>">Fixed Departures</a>
        <span>/</span>
        <span style="color:#FFFFFF;">Ganga Sagar Yatra &amp; Eastern India Circuit</span>
      </div>

      <div class="tour-badge-pill">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
        Sacred Confluence Fixed Departure • Est. 1962
      </div>

      <h1 class="tour-hero-title">Ganga Sagar Yatra &amp; Eastern India Circuit</h1>
      <p class="tour-hero-subtitle">
        Holy Ganga Sagar snanam, Puri Jagannath Dham, Konark Sun Temple, Lingaraj, Kamakhya Shaktipeeth, Baidyanath Jyotirlinga, and Tarapith.
      </p>

      <div class="tour-hero-stats-row">
        <div class="tour-hero-stat-card">
          <div class="stat-card-icon">&#9201;</div>
          <div>
            <div class="stat-card-label">Tour Duration</div>
            <div class="stat-card-val">16 Days / 15 Nights</div>
          </div>
        </div>
        <div class="tour-hero-stat-card">
          <div class="stat-card-icon">&#128205;</div>
          <div>
            <div class="stat-card-label">Boarding Hub</div>
            <div class="stat-card-val">Vijayawada, AP</div>
          </div>
        </div>
        <div class="tour-hero-stat-card">
          <div class="stat-card-icon">&#128197;</div>
          <div>
            <div class="stat-card-label">Departure Schedule</div>
            <div class="stat-card-val">January 02, 2026</div>
          </div>
        </div>
        <div class="tour-hero-stat-card">
          <div class="stat-card-icon">&#8377;</div>
          <div>
            <div class="stat-card-label">Fare Per Person</div>
            <div class="stat-card-val" style="color:var(--gold); font-size:18px;">₹46,998</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       4. MAIN CONTENT CONTAINER (NO TABS! CONTINUOUS SINGLE-PAGE LAYOUT)
       ========================================================================== -->
  <main class="tour-detail-container">
    <div class="tour-detail-grid">
      
      <!-- LEFT COLUMN: ITINERARY, PRICING, GALLERY, GUIDELINES -->
      <div class="tour-left-content">

        <!-- SECTION A: TOUR OVERVIEW -->
        <section class="detail-section">
          <div class="section-header-wrap">
            <div>
              <h2 class="section-title">Tour Overview</h2>
              <div class="section-subtext">Authentic sacred journey conducted with trusted hospitality since 1962</div>
            </div>
            <button onclick="openEnquiryModal('Ganga Sagar Yatra &amp; Eastern India Circuit', 'January 02, 2026')" class="btn-gold-pill" style="border:none; cursor:pointer; font-size:13px; padding:8px 18px;">
              <span>Enquire Now</span>
            </button>
          </div>
          <p style="font-size:15px; line-height:1.75; color:#2A4A3B; margin:0 0 16px 0;">
            ‘Sab Tirath Baar Baar, Ganga Sagar Ek Baar’ - Experience the sacred culmination where Mother Ganga merges into the ocean at Sagar Island, alongside the great temples of Odisha, Bengal, Assam, and Jharkhand under Dodla&#x27;s trusted care.
          </p>
          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(min(200px, 100%), 1fr)); gap:12px; margin-top:20px;">
            <div style="background:#FAF8F5; border:1px solid rgba(197, 160, 89, 0.3); border-radius:10px; padding:12px 14px; font-size:13.5px; color:#1E382B;">
              &#10003; <strong>AC Deluxe Coach Transport</strong> with seasoned chauffeurs
            </div>
            <div style="background:#FAF8F5; border:1px solid rgba(197, 160, 89, 0.3); border-radius:10px; padding:12px 14px; font-size:13.5px; color:#1E382B;">
              &#10003; <strong>100% Satvik Dining</strong> (Wholesome hygienic meals)
            </div>
            <div style="background:#FAF8F5; border:1px solid rgba(197, 160, 89, 0.3); border-radius:10px; padding:12px 14px; font-size:13.5px; color:#1E382B;">
              &#10003; <strong>Dedicated Tour Manager</strong> &amp; Temple Darshan Coordinator
            </div>
            <div style="background:#FAF8F5; border:1px solid rgba(197, 160, 89, 0.3); border-radius:10px; padding:12px 14px; font-size:13.5px; color:#1E382B;">
              &#10003; <strong>Senior Citizen Priority</strong> &amp; Luggage Handling Assistance
            </div>
          </div>
        </section>

        <!-- SECTION B: DAY-WISE ITINERARY (TIMELINE LAYOUT - NO TABS!) -->
        <section class="detail-section">
          <div class="section-header-wrap">
            <div>
              <h2 class="section-title">Day-Wise Sacred Itinerary</h2>
              <div class="section-subtext">Detailed day-by-day sequence of temple darshans and destinations</div>
            </div>
            <span style="font-size:12.5px; font-weight:700; color:var(--forest-mid); background:rgba(212, 175, 55, 0.15); border:1px solid rgba(212,175,55,0.4); padding:4px 12px; border-radius:30px;">
              16 Days / 15 Nights
            </span>
          </div>

          <div class="timeline-wrapper">
            
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 1</span>
                  <h3 class="region-title">Bhubaneswar – Konark &amp; Puri Jagannath</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/Konark_temple-_EPS.avif" alt="Bhubaneswar – Konark &amp; Puri Jagannath">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Morning arrival at Bhubaneswar. Visit the 13th-century Sun Temple at Konark, followed by sacred darshan of Lord Jagannath, Balabhadra &amp; Subhadra at Puri.
                </p>
                <div class="temple-grid"><div class="temple-chip">Konark Sun Temple</div>
<div class="temple-chip">Puri Jagannath Darshan</div>
<div class="temple-chip">Bhubaneswar Halt</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 2</span>
                  <h3 class="region-title">Bhubaneswar Lingaraj &amp; Mukteswar Temples</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/STBK-Konark-Dance-Festival2.webp" alt="Bhubaneswar Lingaraj &amp; Mukteswar Temples">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Special morning darshan at the magnificent 11th-century Lingaraj Temple and Mukteswara Temple, gems of Kalinga architecture.
                </p>
                <div class="temple-grid"><div class="temple-chip">Lingaraj Temple</div>
<div class="temple-chip">Mukteswara Temple</div>
<div class="temple-chip">Kalinga Heritage</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 3</span>
                  <h3 class="region-title">Jajpur Biraja Devi Shaktipeeth</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/biraja-devi-temple.jpg" alt="Jajpur Biraja Devi Shaktipeeth">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Darshan at Maa Biraja Devi Temple at Jajpur, one of the foremost Astadhasa Shaktipeethas where Sati&#x27;s navel is believed to have fallen.
                </p>
                <div class="temple-grid"><div class="temple-chip">Biraja Devi Temple</div>
<div class="temple-chip">Nabhi Gaya</div>
<div class="temple-chip">Jajpur Pilgrimage</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 4</span>
                  <h3 class="region-title">Kolkata City &amp; Dakshineswar Kali</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/Victoria_Memorial_(Kolkata)-_Top_side_View.jpg" alt="Kolkata City &amp; Dakshineswar Kali">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Arrival at Kolkata. Visit Victoria Memorial, Dakshineswar Kali Temple blessed by Sri Ramakrishna Paramahamsa, and Belur Math.
                </p>
                <div class="temple-grid"><div class="temple-chip">Dakshineswar Kali</div>
<div class="temple-chip">Belur Math</div>
<div class="temple-chip">Victoria Memorial</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 5</span>
                  <h3 class="region-title">Howrah to Guwahati Train Journey</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/Howrah-Station.jpg" alt="Howrah to Guwahati Train Journey">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Board train from iconic Howrah Station towards Guwahati, Assam, across the mighty Brahmaputra river plains.
                </p>
                <div class="temple-grid"><div class="temple-chip">Howrah Station</div>
<div class="temple-chip">Train Journey</div>
<div class="temple-chip">Assam Route</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 6</span>
                  <h3 class="region-title">Guwahati Kamakhya Devi Shaktipeeth</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/Kamakhya-Devi-Temple-Complex.jpg" alt="Guwahati Kamakhya Devi Shaktipeeth">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Nilachal Hill ascent for deeply sanctified darshan of Maa Kamakhya Devi, the supreme center of Tantric and Shakti worship.
                </p>
                <div class="temple-grid"><div class="temple-chip">Kamakhya Devi</div>
<div class="temple-chip">Nilachal Hill</div>
<div class="temple-chip">Shaktipeeth Darshan</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 7</span>
                  <h3 class="region-title">Umananda River Island Temple</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/download (6).jpeg" alt="Umananda River Island Temple">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Boat crossing on Brahmaputra river to Peacock Island to visit the ancient Umananda Shiva temple and Navagraha temple.
                </p>
                <div class="temple-grid"><div class="temple-chip">Umananda Temple</div>
<div class="temple-chip">Brahmaputra Cruise</div>
<div class="temple-chip">Navagraha Shrines</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 8</span>
                  <h3 class="region-title">Guwahati to Deoghar (Baidyanath Dham)</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/fb_img_15553004005264867471642563253371.jpg" alt="Guwahati to Deoghar (Baidyanath Dham)">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Train journey from Guwahati to Jasidih / Deoghar in Jharkhand for the revered Jyotirlinga darshan.
                </p>
                <div class="temple-grid"><div class="temple-chip">Train to Deoghar</div>
<div class="temple-chip">Jasidih Arrival</div>
<div class="temple-chip">Deoghar Check-in</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 9</span>
                  <h3 class="region-title">Baba Baidyanath Jyotirlinga Darshan</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/Deoghar-Baidyanath-Temple.webp" alt="Baba Baidyanath Jyotirlinga Darshan">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Early morning VIP abhishekam and sparsha darshan of Baba Baidyanath Jyotirlinga and Maa Parvati temple.
                </p>
                <div class="temple-grid"><div class="temple-chip">Baidyanath Jyotirlinga</div>
<div class="temple-chip">Maa Parvati Temple</div>
<div class="temple-chip">Satsang Ashram</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 10</span>
                  <h3 class="region-title">Deoghar Shrines &amp; Trikut Pahar</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/20220412084227.jpg" alt="Deoghar Shrines &amp; Trikut Pahar">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Visit Basukinath Temple, Trikut Pahar ropeway, Naulakha Mandir, and Tapovan caves where Valmiki meditated.
                </p>
                <div class="temple-grid"><div class="temple-chip">Basukinath Temple</div>
<div class="temple-chip">Naulakha Mandir</div>
<div class="temple-chip">Trikut Pahar</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 11</span>
                  <h3 class="region-title">Bardhaman &amp; Sarbamangala Temple</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/best-places-to-visit-in-bardhaman-for-amazing-trip-in-west-bengal-102821084.webp" alt="Bardhaman &amp; Sarbamangala Temple">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Drive through the historic cultural district of Bardhaman visiting Sarbamangala Mandir and 108 Shiva Temples of Kalna.
                </p>
                <div class="temple-grid"><div class="temple-chip">Sarbamangala Mandir</div>
<div class="temple-chip">108 Shiva Temples</div>
<div class="temple-chip">Bardhaman Heritage</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 12</span>
                  <h3 class="region-title">Tarapith Shaktipeeth Darshan</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/images (2).jpeg" alt="Tarapith Shaktipeeth Darshan">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Visit the holy shrine of Maa Tara Devi at Tarapith, blessed by saint Bamakhepa, situated along the sacred Dwaraka river.
                </p>
                <div class="temple-grid"><div class="temple-chip">Maa Tara Devi</div>
<div class="temple-chip">Bamakhepa Ashram</div>
<div class="temple-chip">Tarapith Darshan</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 13</span>
                  <h3 class="region-title">Kolkata to Kakdwip Ferry Cruise</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/gcruise.jpg" alt="Kolkata to Kakdwip Ferry Cruise">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Early morning drive to Lot No. 8 / Kakdwip. Board ferry cruise across the Muriganga river to Sagar Island.
                </p>
                <div class="temple-grid"><div class="temple-chip">Lot No. 8 Ferry</div>
<div class="temple-chip">Muriganga River</div>
<div class="temple-chip">Sagar Island Arrival</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 14</span>
                  <h3 class="region-title">Holy Ganga Sagar Snanam &amp; Kapil Muni Ashram</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/Gangasagar_1_hocxvf.webp" alt="Holy Ganga Sagar Snanam &amp; Kapil Muni Ashram">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  The pinnacle moment: holy bath at the sacred confluence of the Ganges and Bay of Bengal, followed by puja at Sage Kapil Muni Ashram.
                </p>
                <div class="temple-grid"><div class="temple-chip">Holy Sangam Snanam</div>
<div class="temple-chip">Kapil Muni Ashram</div>
<div class="temple-chip">Moksha Snanam</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 15</span>
                  <h3 class="region-title">Howrah Bridge &amp; Return Departure</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/howrah_bridge_1-sixteen_nine.avif" alt="Howrah Bridge &amp; Return Departure">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Cross the historic Howrah Bridge, Kali Ghat darshan, and board evening return train to Vijayawada.
                </p>
                <div class="temple-grid"><div class="temple-chip">Kalighat Kali</div>
<div class="temple-chip">Howrah Bridge</div>
<div class="temple-chip">Boarding Train</div>
</div>
              </div>
            </div>
        
            <div class="timeline-node">
              <div class="timeline-card">
                <div class="timeline-card-header">
                  <span class="day-badge">DAY 16</span>
                  <h3 class="region-title">Arrival at Vijayawada with Holy Water</h3>
                </div>
                <div class="timeline-img-wrap">
                  <img src="adminpanel/public/news/Konark_temple-_EPS.avif" alt="Arrival at Vijayawada with Holy Water">
                </div>
                <p style="font-size:14px; color:#2D4C3E; margin:0 0 10px 0; line-height:1.65;">
                  Arrive safely in Vijayawada carrying sanctified Ganga Sagar holy water, prasadams, and the blessings of all holy shrines.
                </p>
                <div class="temple-grid"><div class="temple-chip">Vijayawada Arrival</div>
<div class="temple-chip">Holy Sangam Theertham</div>
<div class="temple-chip">Pilgrimage Fulfillment</div>
</div>
              </div>
            </div>
        
          </div>
        </section>

        <!-- SECTION C: DATES & PRICING CARD (NO TABS!) -->
        <section class="detail-section">
          <div class="section-header-wrap">
            <div>
              <h2 class="section-title">Date &amp; Pricing Information</h2>
              <div class="section-subtext">Official fixed departure schedules and comprehensive tariff breakdown</div>
            </div>
            <div style="font-size:22px; font-weight:800; color:var(--forest-mid); font-family:var(--font-serif);">
              ₹46,998 <span style="font-size:13px; font-weight:400; color:#5D7A6C;">per person</span>
            </div>
          </div>

          <div class="pricing-table-card">
            <table class="pricing-table">
              <thead>
                <tr>
                  <th>Departure Date</th>
                  <th>Boarding Hub</th>
                  <th>Duration</th>
                  <th>Package Fare</th>
                </tr>
              </thead>
              <tbody>
                
                <tr>
                  <td><strong>January 02, 2026</strong></td>
                  <td>Vijayawada, AP</td>
                  <td>16 Days / 15 Nights</td>
                  <td><strong style="color:var(--forest-mid);">₹46,998</strong></td>
                </tr>
        
                <tr>
                  <td><strong>December 28, 2026</strong></td>
                  <td>Vijayawada, AP</td>
                  <td>16 Days / 15 Nights</td>
                  <td><strong style="color:var(--forest-mid);">₹46,998</strong></td>
                </tr>
        
              </tbody>
            </table>
          </div>

          <div class="inclusions-grid">
            <div class="inclusion-box">
              <div class="inc-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#137333"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                Package Inclusions
              </div>
              <ul class="inc-list">
                <li><svg width="15" height="15" viewBox="0 0 24 24" fill="#137333"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> AC Coach / Flight transportation as per tour itinerary</li>
                <li><svg width="15" height="15" viewBox="0 0 24 24" fill="#137333"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Wholesome Satvik vegetarian meals (Breakfast, Lunch &amp; Dinner)</li>
                <li><svg width="15" height="15" viewBox="0 0 24 24" fill="#137333"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Quality deluxe hotel accommodations on twin/triple sharing</li>
                <li><svg width="15" height="15" viewBox="0 0 24 24" fill="#137333"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Dedicated Dodla Tour Manager &amp; temple darshan coordinator</li>
                <li><svg width="15" height="15" viewBox="0 0 24 24" fill="#137333"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Senior citizen priority boarding &amp; luggage assistance</li>
                <li><svg width="15" height="15" viewBox="0 0 24 24" fill="#137333"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> All interstate road taxes, toll gates, and parking charges</li>
              </ul>
            </div>

            <div class="exclusion-box">
              <div class="exc-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#C5221F"><path d="M12 2C6.47 2 2 6.47 2 12s4.47 10 10 10 10-4.47 10-10S17.53 2 12 2zm5 13.59L15.59 17 12 13.41 8.41 17 7 15.59 10.59 12 7 8.41 8.41 7 12 10.59 15.59 7 17 8.41 13.41 12 17 15.59z"/></svg>
                Package Exclusions
              </div>
              <ul class="inc-list">
                <li><svg width="15" height="15" viewBox="0 0 24 24" fill="#C5221F"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg> Special pooja, archana, or VIP darshan tickets at temples</li>
                <li><svg width="15" height="15" viewBox="0 0 24 24" fill="#C5221F"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg> Personal laundry, room service, telephone, and porter charges</li>
                <li><svg width="15" height="15" viewBox="0 0 24 24" fill="#C5221F"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg> Any train / flight tickets not explicitly listed as included</li>
                <li><svg width="15" height="15" viewBox="0 0 24 24" fill="#C5221F"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg> Any personal expenses or medical insurance not specified</li>
              </ul>
            </div>
          </div>

          <div style="display:flex; gap:14px; margin-top:24px; flex-wrap:wrap;">
            <button onclick="openEnquiryModal('Ganga Sagar Yatra &amp; Eastern India Circuit', 'January 02, 2026')" class="btn-gold-pill" style="border:none; cursor:pointer; padding:12px 28px; font-size:14.5px;">
              <span>Send Enquiry for this Tour</span>
            </button>
            <a href="https://wa.me/919848124759?text=Hello Dodla&#x27;s Tours, I am enquiring about Ganga Sagar Yatra &amp; Eastern India Circuit (₹46,998)." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-enquiry" style="width:auto; padding:12px 24px;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 15 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"/></svg>
              <span>Instant WhatsApp Enquiry</span>
            </a>
          </div>
        </section>

        <!-- SECTION D: PHOTO GALLERY (LARGE GRID WITH LIGHTBOX - NO TABS!) -->
        <section class="detail-section">
          <div class="section-header-wrap">
            <div>
              <h2 class="section-title">Tour Photo Gallery</h2>
              <div class="section-subtext">Visual glimpses from our previous tours and destinations</div>
            </div>
            <span style="font-size:12.5px; color:#5D7A6C; font-weight:600;">Click any photo to enlarge</span>
          </div>

          <div class="gallery-grid">
            
            <div class="gallery-card" onclick="openLightbox('adminpanel/public/news/Konark_temple-_EPS.avif')">
              <img src="adminpanel/public/news/Konark_temple-_EPS.avif" alt="Konark Sun Temple">
              <div class="gallery-overlay">Konark Sun Temple</div>
            </div>
        
            <div class="gallery-card" onclick="openLightbox('adminpanel/public/news/STBK-Konark-Dance-Festival2.webp')">
              <img src="adminpanel/public/news/STBK-Konark-Dance-Festival2.webp" alt="Bhubaneswar Lingaraj">
              <div class="gallery-overlay">Bhubaneswar Lingaraj</div>
            </div>
        
            <div class="gallery-card" onclick="openLightbox('adminpanel/public/news/biraja-devi-temple.jpg')">
              <img src="adminpanel/public/news/biraja-devi-temple.jpg" alt="Biraja Devi Shaktipeeth">
              <div class="gallery-overlay">Biraja Devi Shaktipeeth</div>
            </div>
        
            <div class="gallery-card" onclick="openLightbox('adminpanel/public/news/Victoria_Memorial_(Kolkata)-_Top_side_View.jpg')">
              <img src="adminpanel/public/news/Victoria_Memorial_(Kolkata)-_Top_side_View.jpg" alt="Victoria Memorial Kolkata">
              <div class="gallery-overlay">Victoria Memorial Kolkata</div>
            </div>
        
            <div class="gallery-card" onclick="openLightbox('adminpanel/public/news/Kamakhya-Devi-Temple-Complex.jpg')">
              <img src="adminpanel/public/news/Kamakhya-Devi-Temple-Complex.jpg" alt="Kamakhya Devi Temple Guwahati">
              <div class="gallery-overlay">Kamakhya Devi Temple Guwahati</div>
            </div>
        
            <div class="gallery-card" onclick="openLightbox('adminpanel/public/news/Deoghar-Baidyanath-Temple.webp')">
              <img src="adminpanel/public/news/Deoghar-Baidyanath-Temple.webp" alt="Baidyanath Jyotirlinga Deoghar">
              <div class="gallery-overlay">Baidyanath Jyotirlinga Deoghar</div>
            </div>
        
            <div class="gallery-card" onclick="openLightbox('adminpanel/public/news/Gangasagar_1_hocxvf.webp')">
              <img src="adminpanel/public/news/Gangasagar_1_hocxvf.webp" alt="Holy Ganga Sagar Confluence">
              <div class="gallery-overlay">Holy Ganga Sagar Confluence</div>
            </div>
        
            <div class="gallery-card" onclick="openLightbox('adminpanel/public/news/howrah_bridge_1-sixteen_nine.avif')">
              <img src="adminpanel/public/news/howrah_bridge_1-sixteen_nine.avif" alt="Howrah Bridge Kolkata">
              <div class="gallery-overlay">Howrah Bridge Kolkata</div>
            </div>
        
          </div>
        </section>

        <!-- SECTION E: DEVOTEE GUIDELINES -->
        <section class="detail-section">
          <div class="section-header-wrap">
            <div>
              <h2 class="section-title">Important Travel Guidelines &amp; Devotee Care</h2>
              <div class="section-subtext">Essential preparation tips for a comfortable and meaningful spiritual journey</div>
            </div>
          </div>
          <div style="display:flex; flex-direction:column; gap:16px;">
            <div style="background:#FAF8F5; border-left:4px solid var(--gold); border-radius:0 8px 8px 0; padding:14px 18px;">
              <strong style="color:var(--forest-mid); font-size:15px;">Dress Code:</strong>
              <p style="margin:4px 0 0; font-size:14px; color:#2E4B3E;">Traditional modest attire is required at all sacred shrines. For men: Dhoti / Kurta. For women: Sarees or modest Salwar suits.</p>
            </div>
            <div style="background:#FAF8F5; border-left:4px solid var(--gold); border-radius:0 8px 8px 0; padding:14px 18px;">
              <strong style="color:var(--forest-mid); font-size:15px;">Senior Citizen Health &amp; Priority Care:</strong>
              <p style="margin:4px 0 0; font-size:14px; color:#2E4B3E;">Please carry sufficient personal prescribed medications. Our tour managers give special priority to elderly pilgrims at boarding and lodging points.</p>
            </div>
            <div style="background:#FAF8F5; border-left:4px solid var(--gold); border-radius:0 8px 8px 0; padding:14px 18px;">
              <strong style="color:var(--forest-mid); font-size:15px;">Satvik Dining Guarantee:</strong>
              <p style="margin:4px 0 0; font-size:14px; color:#2E4B3E;">Pure vegetarian satvik food cooked fresh following traditional customs, respecting senior dietary preferences.</p>
            </div>
            <div style="background:#FAF8F5; border-left:4px solid var(--gold); border-radius:0 8px 8px 0; padding:14px 18px;">
              <strong style="color:var(--forest-mid); font-size:15px;">Identity Documentation:</strong>
              <p style="margin:4px 0 0; font-size:14px; color:#2E4B3E;">Carry original government photo ID (Aadhaar / Voter ID / Passport) along with copies for hotel check-ins and security checkpoints.</p>
            </div>
          </div>
        </section>

      </div>

      <!-- RIGHT COLUMN: STICKY BOOKING SUMMARY CARD -->
      <aside class="sticky-booking-sidebar">
        <div class="booking-card">
          <span class="booking-card-tag">Official Tour Package</span>
          <div class="booking-price-val">₹46,998</div>
          <div class="booking-price-sub">Per Person &bull; 16 Days / 15 Nights</div>

          <div class="booking-info-item">
            <span class="booking-info-label">Tour Name</span>
            <span class="booking-info-value">Ganga Sagar Yatra &amp; Eastern India Circuit</span>
          </div>
          <div class="booking-info-item">
            <span class="booking-info-label">Duration</span>
            <span class="booking-info-value">16 Days / 15 Nights</span>
          </div>
          <div class="booking-info-item">
            <span class="booking-info-label">Departure</span>
            <span class="booking-info-value" style="color:var(--gold);">January 02, 2026</span>
          </div>
          <div class="booking-info-item">
            <span class="booking-info-label">Boarding Hub</span>
            <span class="booking-info-value">Vijayawada, AP</span>
          </div>
          <div class="booking-info-item">
            <span class="booking-info-label">Meals</span>
            <span class="booking-info-value">100% Satvik Brahmin</span>
          </div>

          <!-- PRIMARY SEND ENQUIRY BUTTON (OPENS MODAL POPUP!) -->
          <button onclick="openEnquiryModal('Ganga Sagar Yatra &amp; Eastern India Circuit', 'January 02, 2026')" class="btn-send-enquiry">
            &#9993; Send Enquiry for this Tour
          </button>

          <!-- WHATSAPP ENQUIRY BUTTON -->
          <a href="https://wa.me/919848124759?text=Hello Dodla&#x27;s Tours, I am enquiring about Ganga Sagar Yatra &amp; Eastern India Circuit (₹46,998)." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-enquiry">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 15 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"/></svg>
            <span>WhatsApp Enquiry</span>
          </a>

          <div class="booking-phone-strip">
            <div class="booking-phone-label">Direct Office &amp; Booking Contact</div>
            <div class="booking-phone-numbers">
              <a href="tel:+919848124759">+91 98481 24759</a><br>
              <a href="tel:+919494531001">+91 94945 31001</a>
            </div>
          </div>

          <div class="trust-badges-list">
            <div class="trust-item">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
              <span>Est. 1962 &bull; 64 Years Sacred Service</span>
            </div>
            <div class="trust-item">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
              <span>100% Satvik Wholesome Meals</span>
            </div>
            <div class="trust-item">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
              <span>Senior Citizen Priority Care</span>
            </div>
            <div class="trust-item">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
              <span>Approved by Dept of Tourism, Govt of India</span>
            </div>
          </div>
        </div>
      </aside>

    </div>
  </main>

  <!-- ==========================================================================
       5. SEND ENQUIRY MODAL POPUP (CENTERED GLASSMORPHIC DIALOG)
       ========================================================================== -->
  <div class="modal-overlay" id="enquiryModalOverlay" onclick="handleOverlayClick(event)">
    <div class="modal-dialog">
      <div class="modal-header">
        <span class="modal-header-tag">Dodla's Sacred Journeys</span>
        <h3 class="modal-title" id="modalTourTitle">Enquire for Ganga Sagar Yatra &amp; Eastern India Circuit</h3>
        <button class="modal-close-btn" onclick="closeEnquiryModal()" aria-label="Close dialog">&times;</button>
      </div>
      <div class="modal-body">
        <form id="tourEnquiryForm" onsubmit="handleEnquirySubmit(event)">
          <div class="form-group">
            <label class="form-label">Selected Tour</label>
            <input type="text" id="modalInputTour" class="form-control-custom" readonly style="background:#F0EBE1; font-weight:700; color:var(--forest-mid);">
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label class="form-label">Departure Date</label>
              <select id="modalInputDate" class="form-control-custom" required>
                <option value="January 02, 2026">January 02, 2026</option>
<option value="December 28, 2026">December 28, 2026</option>
<option value="Other Custom Date">Other Custom Date</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Number of Travellers</label>
              <select id="modalInputTravellers" class="form-control-custom">
                <option value="1">1 Person</option>
                <option value="2" selected>2 Persons</option>
                <option value="3">3 Persons</option>
                <option value="4">4 Persons</option>
                <option value="5+">5+ Persons (Family/Group)</option>
              </select>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label class="form-label">Full Name *</label>
              <input type="text" id="modalInputName" class="form-control-custom" placeholder="Enter your full name" required>
            </div>
            <div class="form-group">
              <label class="form-label">Mobile Number (10 Digits) *</label>
              <input type="tel" id="modalInputPhone" class="form-control-custom" placeholder="e.g. 9848124759" pattern="[0-9]{10}" maxlength="10" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Email Address (Optional)</label>
            <input type="email" id="modalInputEmail" class="form-control-custom" placeholder="Enter email address">
          </div>

          <div class="form-group">
            <label class="form-label">Special Requirements / Message</label>
            <textarea id="modalInputMessage" rows="3" class="form-control-custom" placeholder="Specify senior citizen assistance, room sharing preferences, or boarding details..."></textarea>
          </div>

          <div id="enquirySuccessMsg" style="display:none; background:#E6F4EA; border:1px solid #137333; color:#137333; border-radius:8px; padding:12px; margin-bottom:14px; font-size:13.5px; text-align:center;">
            &#10003; <strong>Thank you!</strong> Your enquiry has been received. Our team will contact you promptly at the provided mobile number.
          </div>

          <button type="submit" id="submitEnquiryBtn" class="btn-send-enquiry" style="margin-top:10px;">
            Submit Sacred Yatra Enquiry
          </button>

          <a id="modalWhatsAppBtn" href="#" target="_blank" rel="noopener noreferrer" class="btn-whatsapp-enquiry">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 15 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"/></svg>
            <span>Send Enquiry via WhatsApp</span>
          </a>
        </form>
      </div>
    </div>
  </div>

  <!-- ==========================================================================
       6. LIGHTBOX MODAL FOR GALLERY
       ========================================================================== -->
  <div class="lightbox-modal" id="lightboxModal" onclick="closeLightbox()">
    <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
    <img src="" alt="Enlarged view" class="lightbox-img" id="lightboxImage" onclick="event.stopPropagation()">
  </div>

  

<?php
require __DIR__ . '/includes/cta-banner.php';
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
