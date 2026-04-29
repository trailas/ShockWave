<!DOCTYPE html>
<html lang="en"
      class="layout-navbar-fixed layout-menu-fixed layout-compact"
      data-assets-path="https://sebisunt.eu/polihack/assets/"
      data-template="vertical-menu-template">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <title>Disaster App</title>

  <!-- Vuexy CSS -->
  <link rel="stylesheet" href="https://sebisunt.eu/polihack/assets/vendor/css/core.css" />
  <link rel="stylesheet" href="https://sebisunt.eu/polihack/assets/vendor/css/theme-default.css" />
  <link rel="stylesheet" href="https://sebisunt.eu/polihack/assets/css/demo.css" />

  <!-- Icons -->
  <link rel="stylesheet" href="https://sebisunt.eu/polihack/assets/vendor/fonts/boxicons.css" />
  <link rel="stylesheet" href="https://sebisunt.eu/polihack/assets/vendor/fonts/tabler-icons.css" />
  <link rel="stylesheet" href="https://sebisunt.eu/polihack/assets/vendor/fonts/fontawesome.css" />

  <!-- Vendor CSS -->
  <link rel="stylesheet" href="https://sebisunt.eu/polihack/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="https://sebisunt.eu/polihack/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.css" />
  <link rel="stylesheet" href="https://sebisunt.eu/polihack/assets/vendor/libs/apex-charts/apex-charts.css" />

  <script src="https://sebisunt.eu/polihack/assets/vendor/js/helpers.js"></script>
  <script src="https://sebisunt.eu/polihack/assets/js/config.js"></script>
</head>

<body>

<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">

    <?php include __DIR__ . '/includes/menu.php'; ?>

    <div class="layout-page">

      <?php include __DIR__ . '/includes/header.php'; ?>

      <div class="content-wrapper">
        <?= $content ?? '' ?>
      </div>

      <?php include __DIR__ . '/includes/footer.php'; ?>

    </div>

  </div>
</div>

<!-- Vuexy Core JS -->
<script src="https://sebisunt.eu/polihack/assets/vendor/libs/jquery/jquery.js"></script>
<script src="https://sebisunt.eu/polihack/assets/vendor/libs/popper/popper.js"></script>
<script src="https://sebisunt.eu/polihack/assets/vendor/js/bootstrap.js"></script>
<script src="https://sebisunt.eu/polihack/assets/vendor/libs/node-waves/node-waves.js"></script>
<script src="https://sebisunt.eu/polihack/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="https://sebisunt.eu/polihack/assets/vendor/libs/hammer/hammer.js"></script>
<script src="https://sebisunt.eu/polihack/assets/vendor/libs/i18n/i18n.js"></script>
<script src="https://sebisunt.eu/polihack/assets/vendor/js/menu.js"></script>

<!-- Vendors JS -->
<script src="https://sebisunt.eu/polihack/assets/vendor/libs/moment/moment.js"></script>
<script src="https://sebisunt.eu/polihack/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>
<script src="https://sebisunt.eu/polihack/assets/vendor/libs/apex-charts/apexcharts.js"></script>

<!-- Main JS -->
<script src="https://sebisunt.eu/polihack/assets/js/main.js"></script>

</body>
</html>
