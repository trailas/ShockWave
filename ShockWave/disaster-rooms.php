<?php
session_start();
require_once "db_connect.php";

// Simulate a logged user for now
$currentUser = $_SESSION['user_id'] ?? 1;
?>
<!doctype html>
<html lang="en" class="layout-navbar-fixed layout-menu-fixed layout-compact"
      data-skin="default" data-bs-theme="light" data-assets-path="../assets/"
      data-template="vertical-menu-template">

<head>
  <meta charset="utf-8" />
  <title>Disaster Support Rooms | ShockWave</title>

  <link rel="stylesheet" href="../assets/vendor/css/core.css">
  <link rel="stylesheet" href="../assets/vendor/css/pages/app-chat.css">
  <link rel="stylesheet" href="../assets/css/demo.css">
  <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css">
  <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css">

  <script src="../assets/vendor/js/helpers.js"></script>
  <script src="../assets/js/config.js"></script>

  <style>
    /* Your custom styling from before */
    .disaster-room-badge{font-size:.7rem;padding:.2rem .45rem;border-radius:999px;}
    .needs-chip{display:inline-flex;align-items:center;padding:.2rem .55rem;border-radius:999px;font-size:.7rem;border:1px solid rgba(0,0,0,.08);margin:0 .15rem .2rem 0;}
    .needs-progress{height:.35rem;border-radius:999px;}
    .needs-progress-container{border-radius:999px;background:rgba(0,0,0,.06);}
  </style>
</head>

<body>

<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">

    <!-- LEFT MENU -->
    <?php include "menu.php"; ?>

    <div class="layout-page">

      <!-- NAVBAR -->
      <?php include "navbar.php"; ?>

      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

          <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
              <h4 class="fw-bold">Disaster Support Rooms</h4>
              <p class="text-muted mb-0">Join real-time rooms linked to active disasters.</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoomModal">
              Create Room
            </button>
          </div>

          <!-- CHAT APP WRAPPER -->
          <div class="app-chat card overflow-hidden">
            <div class="row g-0">

              <!-- ROOM LIST -->
              <div class="col app-chat-sidebar border-end">
                <div class="app-chat-contacts overflow-auto h-100" id="roomsList"></div>
              </div>

              <!-- MAIN CHAT -->
              <div class="col app-chat-content">

                <div id="chatHeader" class="border-bottom p-3 d-none">
                  <h6 id="roomTitle" class="mb-0"></h6>
                  <small id="roomMeta" class="text-muted"></small>
                </div>

                <div id="chatMessages" class="app-chat-history flex-grow-1 overflow-auto p-3"></div>

                <div id="chatInput" class="app-chat-footer border-top p-2 d-flex d-none">
                  <input id="messageInput" class="form-control me-2" placeholder="Write a message...">
                  <button id="sendMessageBtn" class="btn btn-primary">Send</button>
                </div>

              </div>

              <!-- RIGHT PANEL: NEEDS -->
              <div class="col-auto app-chat-sidebar-right border-start" style="width:300px;">
                <div id="needsList" class="p-3 overflow-auto" style="height:100%;"></div>
              </div>

            </div>
          </div>

        </div>
      </div>

    </div>
  </div>

  <div class="layout-overlay layout-menu-toggle"></div>
</div>

<!-- CREATE ROOM MODAL -->
<?php include "templates/modal-create-room.php"; ?>

<!-- CREATE NEED MODAL -->
<?php include "templates/modal-create-need.php"; ?>

<script src="../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../assets/vendor/js/bootstrap.js"></script>
<script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="../assets/vendor/js/menu.js"></script>

<script>
////////////////////////////////////////////////////////////////////////////////
// 1. LOAD ROOMS LIST
////////////////////////////////////////////////////////////////////////////////

function loadRooms() {
  fetch("api/rooms/list.php")
    .then(r => r.json())
    .then(data => {
      const list = document.getElementById("roomsList");
      list.innerHTML = "";

      data.forEach(room => {
        const el = document.createElement("div");
        el.className = "p-3 border-bottom app-chat-contact";
        el.style.cursor = "pointer";
        el.dataset.id = room.id;

        el.innerHTML = `
          <strong>${room.title}</strong><br>
          <small class="text-muted">${room.disaster_label}</small><br>
          <small class="badge bg-danger disaster-room-badge">${room.priority}</small>
        `;
        el.onclick = () => openRoom(room.id);
        list.appendChild(el);
      });
    });
}
loadRooms();

////////////////////////////////////////////////////////////////////////////////
// 2. OPEN ROOM (LOAD MESSAGES + NEEDS + HEADER)
////////////////////////////////////////////////////////////////////////////////

let currentRoom = null;

function openRoom(roomId) {
  currentRoom = roomId;

  document.getElementById("chatHeader").classList.remove("d-none");
  document.getElementById("chatInput").classList.remove("d-none");

  // Load room info
  fetch("api/rooms/info.php?id=" + roomId)
    .then(r => r.json())
    .then(room => {
      document.getElementById("roomTitle").innerHTML = room.title;
      document.getElementById("roomMeta").innerHTML =
        `Linked Disaster: <strong>${room.disaster_code}</strong> &nbsp; • &nbsp; ${room.people} people`;
    });

  loadMessages(roomId);
  loadNeeds(roomId);
}

////////////////////////////////////////////////////////////////////////////////
// 3. LOAD MESSAGES
////////////////////////////////////////////////////////////////////////////////

function loadMessages(roomId) {
  fetch("api/rooms/messages.php?room=" + roomId)
    .then(r => r.json())
    .then(data => {
      const box = document.getElementById("chatMessages");
      box.innerHTML = "";

      data.forEach(msg => {
        const div = document.createElement("div");
        div.className = "chat-message mb-3";

        const my = msg.user_id == <?= $currentUser ?>;

        div.innerHTML = `
          <div class="${my ? 'text-end' : 'text-start'}">
            <div class="p-2 ${my ? 'bg-primary text-white' : 'bg-body-secondary'} rounded">
              <strong>${msg.username}</strong><br>
              <span>${msg.message}</span><br>
              <small class="text-muted">${msg.time}</small>
            </div>
          </div>
        `;
        box.appendChild(div);
      });

      box.scrollTop = box.scrollHeight;
    });
}

////////////////////////////////////////////////////////////////////////////////
// 4. SEND MESSAGE
////////////////////////////////////////////////////////////////////////////////

document.getElementById("sendMessageBtn").onclick = function () {
  const text = document.getElementById("messageInput").value.trim();
  if (!text) return;

  fetch("api/rooms/send-message.php", {
    method: "POST",
    body: new URLSearchParams({
      room: currentRoom,
      user: <?= $currentUser ?>,
      message: text
    })
  }).then(r => r.text()).then(() => {
    document.getElementById("messageInput").value = "";
    loadMessages(currentRoom);
  });
};

////////////////////////////////////////////////////////////////////////////////
// 5. LOAD NEEDS
////////////////////////////////////////////////////////////////////////////////

function loadNeeds(roomId) {
  fetch("api/rooms/needs.php?room=" + roomId)
    .then(r => r.json())
    .then(needs => {
      const box = document.getElementById("needsList");
      box.innerHTML = "";

      needs.forEach(n => {
        const el = document.createElement("div");
        el.className = "card mb-3";
        el.innerHTML = `
          <div class="card-body p-2">
            <h6>${n.title}</h6>
            <small class="text-muted">${n.details}</small><br>
            <span class="badge bg-danger disaster-room-badge">${n.priority}</span>
          </div>
        `;
        box.appendChild(el);
      });
    });
}

////////////////////////////////////////////////////////////////////////////////
// 6. CREATE ROOM
////////////////////////////////////////////////////////////////////////////////

document.getElementById("createRoomForm")?.addEventListener("submit", function (e) {
  e.preventDefault();

  const data = new FormData(this);

  fetch("api/rooms/create.php", { method: "POST", body: data })
    .then(r => r.text())
    .then(() => {
      loadRooms();
      bootstrap.Modal.getInstance(document.getElementById("createRoomModal")).hide();
    });
});

////////////////////////////////////////////////////////////////////////////////
// 7. CREATE NEED
////////////////////////////////////////////////////////////////////////////////

document.getElementById("createNeedForm")?.addEventListener("submit", function (e) {
  e.preventDefault();

  const data = new FormData(this);
  data.append("room", currentRoom);

  fetch("api/rooms/create-need.php", { method: "POST", body: data })
    .then(r => r.text())
    .then(() => {
      loadNeeds(currentRoom);
      bootstrap.Modal.getInstance(document.getElementById("createNeedModal")).hide();
    });
});
</script>

</body>
</html>
