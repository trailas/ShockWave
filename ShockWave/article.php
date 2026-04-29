<?php
session_start();
require_once "./db_connect.php";

$id = intval($_GET['id']);
?>
<!DOCTYPE html>
<html
  lang="en"
  class="layout-navbar-fixed layout-menu-fixed layout-compact"
  data-bs-theme="light"
  data-assets-path="../assets/"
  data-template="vertical-menu-template">

<head>
  <meta charset="utf-8" />
  <title>Article Details | ShockWave</title>

  <link rel="stylesheet" href="../assets/vendor/css/core.css" />
  <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />
  <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />

  <script src="../assets/vendor/js/helpers.js"></script>
  <script src="../assets/js/config.js"></script>
</head>

<body>

<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">

    <?php include "./menu.php"; ?>
    <div class="layout-page">

      <div class="content-wrapper">
        <div class="container-xxl container-p-y">

          <div id="articleBox"></div>

          <hr class="my-4">

          <h5>Comments</h5>
          <div id="commentsList" class="mb-3"></div>

          <form id="commentForm">
            <textarea name="comment" class="form-control" placeholder="Add a comment..."></textarea>
            <button class="btn btn-primary mt-2">Post Comment</button>
          </form>

        </div>
      </div>

    </div>
  </div>
</div>

<script>
const articleId = <?= $id ?>;

function loadArticle() {
  fetch("api/get.php?id=" + articleId)
    .then(r => r.json())
    .then(a => {
      document.getElementById("articleBox").innerHTML = `
        <div class="card mb-4">
          <div class="card-body">
            <span class="badge bg-primary mb-2 text-uppercase">${a.type}</span>
            <h3>${a.title}</h3>
            <p class="text-muted small">${a.country}, ${a.region}, ${a.city} • ${a.created_at}</p>
            <p class="mt-3">${a.content}</p>
          </div>
        </div>
      `;
    });
}

function loadComments() {
  fetch("api/comments.php?id=" + articleId)
    .then(r => r.json())
    .then(list => {
      let out = "";
      list.forEach(c => {
        out += `
          <div class="card mb-2">
            <div class="card-body">
              <strong>${c.username}</strong>
              <p>${c.comment}</p>
              <small class="text-muted">${c.created_at}</small>
            </div>
          </div>`;
      });
      document.getElementById("commentsList").innerHTML = out;
    });
}

document.getElementById("commentForm").onsubmit = (e) => {
  e.preventDefault();
  let fd = new FormData(e.target);
  fd.append("post_id", articleId);

  fetch("api/comment-add.php", { method:"POST", body:fd })
    .then(() => {
      e.target.reset();
      loadComments();
    });
};

loadArticle();
loadComments();
</script>

</body>
</html>
