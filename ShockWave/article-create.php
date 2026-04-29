<?php
session_start();
require_once "./db_connect.php";
?>
<!DOCTYPE html>
<html lang="en"
  class="layout-navbar-fixed layout-menu-fixed layout-compact"
  data-assets-path="../assets/"
  data-template="vertical-menu-template"
  data-bs-theme="light">

<head>
  <meta charset="UTF-8" />
  <title>Create Article | ShockWave</title>

  <!-- Vuexy CSS -->
  <link rel="stylesheet" href="../assets/vendor/css/core.css" />
  <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />
  <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />

  <!-- Helpers -->
  <script src="../assets/vendor/js/helpers.js"></script>
  <script src="../assets/js/config.js"></script>

  <style>
    body {
      background: rgba(0,0,0,0.25) !important;
      backdrop-filter: blur(4px);
    }

    .article-dialog {
      width: 100%;
      max-width: 600px;
      margin: 70px auto;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.12);
      animation: fadeIn 0.25s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .dialog-header {
      padding: 20px 24px 10px;
      border-bottom: 1px solid #ececec;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .dialog-header h4 {
      margin: 0;
      font-weight: 600;
    }

    .dialog-body {
      padding: 20px 24px;
    }

    .dialog-footer {
      padding: 16px 24px;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      border-top: 1px solid #ececec;
    }

    .btn-cancel {
      background: #f0f0f0;
      color: #555;
    }

    .form-label {
      font-weight: 600;
      margin-bottom: 4px;
    }

    .dim-bg-wrapper {
      width: 100vw;
      height: 100vh;
      position: fixed;
      top: 0; left: 0;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding-top: 40px;
    }
  </style>
</head>

<body>

<!-- Dark dim background wrapper -->
<div class="dim-bg-wrapper">

  <!-- Centered dialog -->
  <div class="article-dialog">

    <div class="dialog-header">
      <h4>Crează articol</h4>
      <a href="articles.php" style="font-size:20px; color:#777;">✕</a>
    </div>

    <form id="createForm">

      <div class="dialog-body">

        <!-- Disaster selection -->
        <div class="mb-3">
          <label class="form-label">Dezastru asociat</label>
          <select name="disaster_id" id="disasterSelect" class="form-select" required></select>
        </div>

        <!-- Title -->
        <div class="mb-3">
          <label class="form-label">Titlu articol</label>
          <input type="text" name="title" class="form-control" placeholder="Introdu titlul articolului..." required />
        </div>

        <!-- Location -->
        <div class="row">
          <div class="col-md-4 mb-3">
            <label class="form-label">Țara</label>
            <input type="text" name="country" class="form-control" placeholder="Ex: România">
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Regiune</label>
            <input type="text" name="region" class="form-control" placeholder="Ex: Argeș">
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Oraș</label>
            <input type="text" name="city" class="form-control" placeholder="Ex: Pitești">
          </div>
        </div>

        <!-- Article content -->
        <div class="mb-3">
          <label class="form-label">Conținut articol</label>
          <textarea name="content" rows="6" class="form-control" placeholder="Scrie informația despre incident..."></textarea>
        </div>

      </div>

      <div class="dialog-footer">
        <a href="articles.php" class="btn btn-cancel">Renunță</a>
        <button class="btn btn-primary">Publică articolul</button>
      </div>

    </form>

  </div>
</div>


<script>
// Load disasters into dropdown
fetch("./api/disasters.php")
  .then(r => r.json())
  .then(list => {
    let sel = document.getElementById("disasterSelect");
    list.forEach(d => {
      sel.innerHTML += `<option value="${d.id}">${d.type.toUpperCase()} - ${d.title}</option>`;
    });
  });

// Submit article
document.getElementById("createForm").onsubmit = (e) => {
  e.preventDefault();

  let fd = new FormData(e.target);

  fetch("./api/create.php", {
    method: "POST",
    body: fd
  }).then(() => {
    window.location = "articles.php";
  });
};
</script>

</body>
</html>
