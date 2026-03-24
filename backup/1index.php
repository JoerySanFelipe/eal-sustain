<?php
/* ======================================================
   DATA SOURCE
====================================================== */

$heroBackground = "images/backdrop/1.png";

$heroImages = [
  "images/rankings/1.png",
  "images/rankings/2.png",
  "images/rankings/3.png",
  "images/rankings/4.png",
  "images/rankings/5.png",
];

$sdgs = [
  ["No Poverty", "#E5243B", "sdg/sdg1.png"],
  ["Zero Hunger", "#DDA63A", "sdg/sdg2.png"],
  ["Good Health", "#4C9F38", "sdg/sdg3.png"],
  ["Quality Education", "#C5192D", "sdg/sdg4.png"],
  ["Gender Equality", "#FF3A21", "sdg/sdg5.png"],
  ["Clean Water", "#26BDE2", "sdg/sdg6.png"],
  ["Clean Energy", "#FCC30B", "sdg/sdg7.png"],
  ["Decent Work", "#A21942", "sdg/sdg8.png"],
  ["Industry & Innovation", "#FD6925", "sdg/sdg9.png"],
  ["Reduced Inequalities", "#DD1367", "sdg/sdg10.png"],
  ["Sustainable Cities", "#FD9D24", "sdg/sdg11.png"],
  ["Responsible Consumption", "#BF8B2E", "sdg/sdg12.png"],
  ["Climate Action", "#3F7E44", "sdg/sdg13.png"],
  ["Life Below Water", "#0A97D9", "sdg/sdg14.png"],
  ["Life on Land", "#56C02B", "sdg/sdg15.png"],
  ["Peace & Justice", "#00689D", "sdg/sdg16.png"],
  ["Partnerships", "#19486A", "sdg/sdg17.png"],
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- ======================================================
       META / TITLE
  ====================================================== -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UCU SDG Report</title>

  <!-- ======================================================
       STYLES
  ====================================================== -->
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body>

  <!-- ======================================================
     NAVBAR
====================================================== -->
  <nav class="navbar navbar-expand-lg fixed-top navbar-ucu">
    <div class="container">
      <a class="navbar-brand text-white fw-bold" href="#">UCU SDG</a>
    </div>
  </nav>

  <div class="ucu-sdg">

    <!-- ======================================================
       HERO SECTION
  ====================================================== -->
    <section class="hero" style="background-image: url('<?= htmlspecialchars($heroBackground) ?>');">
      <div class="hero-content">
        <h1>Pioneering Sustainable Future</h1>
        <p>
          At Urdaneta City University, academic excellence and global responsibility go hand-in-hand.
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

      <a href="#global-rankings" class="scroll-down">
        <i class="bi bi-chevron-double-down"></i>
      </a>
    </section>

    <!-- ======================================================
       GLOBAL RANKINGS
  ====================================================== -->
    <section id="global-rankings" class="py-5 text-center">
      <div class="container">
        <h2 class="text-ucu-blue mb-4">Global Rankings</h2>

        <div class="ranking-slider" id="rankingSlider">

          <?php foreach ($heroImages as $i => $img): ?>
            <div class="slide <?= $i === 0 ? 'active' : '' ?>">
              <img src="<?= htmlspecialchars($img) ?>" alt="Ranking <?= $i + 1 ?>" loading="lazy">
            </div>
          <?php endforeach; ?>

          <button class="nav-btn prev" data-dir="-1">❮</button>
          <button class="nav-btn next" data-dir="1">❯</button>

        </div>
      </div>
    </section>

    <!-- ======================================================
       SDG SECTION
  ====================================================== -->
    <section id="sdg-section" class="text-center py-5">
      <div class="container">
        <h2 class="text-ucu-blue">SDG Report 2026</h2>

        <div class="sdg-grid mt-4">
          <?php foreach ($sdgs as $i => [$title, $color, $img]): ?>
            <a href="sdg<?= $i + 1 ?>.php" class="text-decoration-none">
              <div class="sdg-item" style="background: <?= $color ?>">
                <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($title) ?>" loading="lazy">
                <span><?= htmlspecialchars($title) ?></span>
              </div>
            </a>
          <?php endforeach; ?>

          <div class="sdg-item sdg-logo">
            <img src="sdg/sdg-logo.png" alt="SDG Logo" loading="lazy">
          </div>
        </div>
      </div>
    </section>

    <!-- ======================================================
       PARTNERSHIPS
  ====================================================== -->
    <section id="our-partnerships" class="text-center py-5">
      <h3 class="text-ucu-blue">Our Partnerships</h3>
    </section>

  </div>

  <!-- ======================================================
     SCRIPTS (Optimized)
====================================================== -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const slider = document.getElementById("rankingSlider");
      const slides = slider.querySelectorAll(".slide");
      const buttons = slider.querySelectorAll(".nav-btn");

      let index = 0;

      function updateSlide(step = 1) {
        slides[index].classList.remove("active");
        index = (index + step + slides.length) % slides.length;
        slides[index].classList.add("active");
      }

      buttons.forEach(btn => {
        btn.addEventListener("click", () => {
          updateSlide(parseInt(btn.dataset.dir));
        });
      });

      setInterval(() => updateSlide(1), 8000);
    });
  </script>

</body>

</html>