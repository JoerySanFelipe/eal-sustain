<?php
/* ======================================================
    DATA SOURCE
====================================================== */
$heroBackground = "images/backdrop/4.svg";
$partnershipsBackground = "images/partners/bg1.png"; // <-- ADDED THIS LINE

$heroImages = [
  "images/rankings/1.png",
  "images/rankings/2.png",
  "images/rankings/3.png",
  "images/rankings/4.png",
  "images/rankings/5.png",
];

$sdgs = [
  [1, "No Poverty", "#E5243B", "sdg/sdg1.png", "End poverty in all its forms everywhere.", 7, 12, "sdg/bg/1.jpg"],
  [2, "Zero Hunger", "#DDA63A", "sdg/sdg2.png", "End hunger, achieve food security and improved nutrition.", 8, 5, "sdg/bg/1.jpg"],
  [3, "Good Health", "#4C9F38", "sdg/sdg3.png", "Ensure healthy lives and promote well-being for all.", 13, 22, "sdg/bg/1.jpg"],
  [4, "Quality Education", "#C5192D", "sdg/sdg4.png", "Ensure inclusive and equitable quality education.", 10, 30, "sdg/bg/1.jpg"],
  [5, "Gender Equality", "#FF3A21", "sdg/sdg5.png", "Achieve gender equality and empower all women and girls.", 9, 15, "sdg/bg/1.jpg"],
  [6, "Clean Water", "#26BDE2", "sdg/sdg6.png", "Ensure availability and sustainable management of water.", 8, 10, "sdg/bg/1.jpg"],
  [7, "Clean Energy", "#FCC30B", "sdg/sdg7.png", "Ensure access to affordable, reliable, sustainable energy.", 5, 8, "sdg/bg/1.jpg"],
  [8, "Decent Work", "#A21942", "sdg/sdg8.png", "Promote sustained, inclusive and sustainable economic growth.", 12, 18, "sdg/bg/1.jpg"],
  [9, "Industry & Innovation", "#FD6925", "sdg/sdg9.png", "Build resilient infrastructure, promote inclusive industrialization.", 8, 11, "sdg/bg/1.jpg"],
  [10, "Reduced Inequalities", "#DD1367", "sdg/sdg10.png", "Reduce inequality within and among countries.", 10, 14, "sdg/bg/1.jpg"],
  [11, "Sustainable Cities", "#FD9D24", "sdg/sdg11.png", "Make cities and human settlements inclusive, safe, resilient.", 10, 16, "sdg/bg/1.jpg"],
  [12, "Responsible Consumption", "#BF8B2E", "sdg/sdg12.png", "Ensure sustainable consumption and production patterns.", 11, 9, "sdg/bg/1.jpg"],
  [13, "Climate Action", "#3F7E44", "sdg/sdg13.png", "Take urgent action to combat climate change and its impacts.", 5, 25, "sdg/bg/1.jpg"],
  [14, "Life Below Water", "#0A97D9", "sdg/sdg14.png", "Conserve and sustainably use the oceans, seas and marine resources.", 10, 7, "sdg/bg/1.jpg"],
  [15, "Life on Land", "#56C02B", "sdg/sdg15.png", "Protect, restore and promote sustainable use of terrestrial ecosystems.", 12, 13, "sdg/bg/1.jpg"],
  [16, "Peace & Justice", "#00689D", "sdg/sdg16.png", "Promote peaceful and inclusive societies for sustainable development.", 12, 19, "sdg/bg/1.jpg"],
  [17, "Partnerships", "#19486A", "sdg/sdg17.png", "Strengthen the means of implementation and revitalize the global partnership.", 19, 21, "sdg/bg/1.jpg"],
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UCU SDG Report</title>

  <link rel="preload" href="<?= htmlspecialchars($heroBackground) ?>" as="image">
  <link rel="preload" href="images/backdrop/2.png" as="image">

  <link rel="stylesheet" href="index.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body>

  <nav class="navbar navbar-expand-lg fixed-top navbar-ucu">
    <div class="container">
      <a class="navbar-brand text-white fw-bold" href="#">UCU SDG</a>
    </div>
  </nav>

  <div class="ucu-sdg">

    <section class="hero" style="background-image: url('<?= htmlspecialchars($heroBackground) ?>');">
      <div class="hero-content">
        <h1>Pioneering Sustainable Future</h1>
        <div class="sdg-line"></div>
        <p>
          Urdaneta City University, academic excellence and global responsibility go hand-in-hand.
          We are committed to translating the United Nations' 17 Sustainable Development Goals (SDGs)
          from a global vision into measurable, on-the-ground reality.
        </p>

        <div class="d-flex flex-wrap gap-3 mt-3">
          <a href="#global-rankings" class="btn btn-custom">
            <span><i class="bi bi-bar-chart me-2"></i>Global Rankings</span>
          </a>
          <a href="#sdg-section" class="btn btn-custom">
            <span><i class="bi bi-globe2 me-2"></i>Explore SDGs</span>
          </a>
          <a href="#our-partnerships" class="btn btn-custom">
            <span><i class="bi bi-people me-2"></i>Our Partnerships</span>
          </a>
        </div>
      </div>

      <div class="hero-logo">
        <div class="logo-track">
          <div class="logo logo-1">
            <img src="images/backdrop/2.png" alt="Logo 1" fetchpriority="high" loading="eager">
          </div>
          <div class="logo logo-2">
            <img src="images/backdrop/3.png" alt="Logo 2" loading="lazy">
          </div>
        </div>
      </div>

      <a href="#global-rankings" class="scroll-down">
        <i class="bi bi-chevron-double-down"></i>
      </a>
    </section>

    <section id="global-rankings" class="rankings-section">
      <div class="container rankings-container">
        
        <div class="rankings-header">
          <h2>Global Rankings</h2>
          <p class="rankings-subtitle">
            Urdaneta City University’s commitment to academic excellence and sustainable development is globally recognized. Our performance across international metrics reflects our dedication to creating a measurable, positive impact on society.
          </p>
        </div>

        <div class="ranking-slider-wrapper">
          <div class="ranking-slider" id="rankingSlider">
            <?php foreach ($heroImages as $i => $img): ?>
              <div class="slide <?= $i === 0 ? 'active' : '' ?>">
                <img src="<?= htmlspecialchars($img) ?>" alt="Ranking <?= $i + 1 ?>" loading="lazy">
              </div>
            <?php endforeach; ?>
            
            <button class="nav-btn prev" id="slidePrev">❮</button>
            <button class="nav-btn next" id="slideNext">❯</button>
          </div>

          <div class="slider-progress-container">
            <div class="slider-indicators" id="sliderIndicators">
              <?php foreach ($heroImages as $i => $img): ?>
                <div class="indicator-track <?= $i === 0 ? 'active' : '' ?>" data-slide="<?= $i ?>">
                  <div class="indicator-fill"></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
                      <a href="#sdg-section" class="scroll-down">
        <i class="bi bi-chevron-double-down"></i>
      </a>
        </div>
      </div>
    </section>

    <section id="sdg-section" class="text-center py-5">
      <div class="container">
        <h2 class="text-ucu-blue">SDG Report 2026</h2>
        <div class="sdg-grid mt-4">
          <?php foreach ($sdgs as $i => [$goalNum, $title, $color, $img, $subtitle, $targets, $events, $bgImg]): ?>
            <div class="sdg-item" style="background-image: url('<?= htmlspecialchars($bgImg) ?>');" tabindex="0">

              <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($title) ?>" class="sdg-base-img" loading="lazy">

              <div class="sdg-overlay" style="--sdg-theme-color: <?= $color ?>;">
                <h4 class="overlay-title">Goal <?= $goalNum ?> <br> <?= htmlspecialchars($title) ?></h4>
                <p class="overlay-subtitle"><?= htmlspecialchars($subtitle) ?></p>

                <hr class="overlay-divider">

                <div class="overlay-stats">
                  <div class="stat-box">
                    <span class="stat-num"><?= $targets ?></span>
                    <span class="stat-label">Targets</span>
                  </div>
                  <div class="stat-box">
                    <span class="stat-num"><?= $events ?></span>
                    <span class="stat-label">Events</span>
                  </div>
                </div>

                <hr class="overlay-divider">

                <a href="sdg<?= $goalNum ?>.php" class="btn btn-outline-light btn-sm mt-auto">Read More</a>
              </div>

            </div>
          <?php endforeach; ?>

          <div class="sdg-item sdg-circle-item">
            <img src="sdg/bg/sdg-circle.png" alt="SDG Logo" loading="lazy" class="sdg-circle-img">
          </div>
        </div>
      </div>
    </section>

    <section id="our-partnerships" class="py-5">
      <div class="container text-center mb-5">
        <h2 class="cta-title text-ucu-blue">Global & Local Linkages</h2>
        <div class="cta-line mx-auto"></div>
        <p class="cta-subtitle text-muted">
          Forging active memorandums of agreement and strategic partnerships 
          to bring the Sustainable Development Goals from vision to reality.
        </p>
      </div>

      <div class="container">
        <div class="partnership-image-wrapper">
          <img src="<?= htmlspecialchars($partnershipsBackground) ?>" alt="UCU Partnerships" class="img-fluid rounded-4 shadow-lg w-100">
        </div>
      </div>
    </section>

  </div>

  <script>
    // --- PREMIUM GLOBAL RANKINGS SLIDER LOGIC ---
    document.addEventListener("DOMContentLoaded", () => {
      const slides = document.querySelectorAll('#rankingSlider .slide');
      const indicators = document.querySelectorAll('.indicator-track');
      const prevBtn = document.getElementById('slidePrev');
      const nextBtn = document.getElementById('slideNext');
      
      if (slides.length === 0) return;

      let currentIndex = 0;
      const slideDuration = 6000; // 6 seconds to match the CSS fill animation
      let slideTimer;

      function updateSlider(index) {
        if (index >= slides.length) currentIndex = 0;
        else if (index < 0) currentIndex = slides.length - 1;
        else currentIndex = index;

        // Sync Slides
        slides.forEach((slide, i) => {
          if (i === currentIndex) slide.classList.add('active');
          else slide.classList.remove('active');
        });

        // Sync Story Indicators
        indicators.forEach((indicator, i) => {
          indicator.classList.remove('active', 'completed');
          if (i < currentIndex) {
            indicator.classList.add('completed');
          } else if (i === currentIndex) {
            void indicator.offsetWidth; // Force reflow to restart animation smoothly
            indicator.classList.add('active');
          }
        });
        resetTimer();
      }

      function nextSlide() { updateSlider(currentIndex + 1); }
      function prevSlide() { updateSlider(currentIndex - 1); }

      function resetTimer() {
        clearInterval(slideTimer);
        slideTimer = setInterval(nextSlide, slideDuration);
      }

      nextBtn.addEventListener('click', nextSlide);
      prevBtn.addEventListener('click', prevSlide);

      // Allow clicking indicators to jump to a specific slide
      indicators.forEach((indicator, i) => {
        indicator.addEventListener('click', () => updateSlider(i));
      });

      // Pause animation when tab is inactive
      document.addEventListener("visibilitychange", () => {
        if (document.hidden) clearInterval(slideTimer);
        else resetTimer();
      });

      resetTimer();
    });

    // Mobile Touch Handling for SDG Grid
    const sdgItems = document.querySelectorAll('.sdg-item');

    sdgItems.forEach(item => {
      item.addEventListener('click', function(e) {
        if (!this.classList.contains('touch-active')) {
          sdgItems.forEach(el => el.classList.remove('touch-active'));
          this.classList.add('touch-active');

          if (!e.target.classList.contains('btn')) {
            e.preventDefault();
          }
        }
      });
    });

    document.addEventListener('click', (e) => {
      if (!e.target.closest('.sdg-item')) {
        sdgItems.forEach(el => el.classList.remove('touch-active'));
      }
    });
  </script>

</body>

</html>