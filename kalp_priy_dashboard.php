<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: priy_kalp_login.php");
  exit();
}
include 'db.php';

// Delete Inquiry
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  $stmt = $conn->prepare("DELETE FROM inquiries WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  header("Location: kalp_priy_dashboard.php");
  exit();
}

// Mark Complete
if (isset($_GET['complete'])) {
  $id = $_GET['complete'];
  $stmt = $conn->prepare("UPDATE inquiries SET status='Completed' WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  header("Location: kalp_priy_dashboard.php");
  exit();
}

// Filter by Date (if calendar is used)
if (isset($_GET['date']) && !empty($_GET['date'])) {
  $date = $_GET['date'];
  $stmt = $conn->prepare("SELECT * FROM inquiries WHERE DATE(created_at) = ? ORDER BY id DESC");
  $stmt->bind_param("s", $date);
  $stmt->execute();
  $result = $stmt->get_result();
} else {
  $result = $conn->query("SELECT * FROM inquiries ORDER BY id DESC");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Infinity Techno Solution | Admin Dashboard</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">

  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #007bff, #00c6ff);
      color: #333;
      overflow-x: hidden;
    }

.logo {
  animation: rotateLogo 4s linear infinite;
}

@keyframes rotateLogo {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      width: 240px;
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(15px);
      border-right: 1px solid rgba(255, 255, 255, 0.2);
      padding: 60px 10px;
      text-align: center;
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }


    .sidebar .logo i {
      font-size: 75px;
      color: #fff;
      text-shadow: 0 0 25px rgba(255, 255, 255, 0.8);
      animation: glow 2s infinite alternate;
    }


    @keyframes glow {
      from {
        text-shadow: 0 0 10px #00eaff, 0 0 20px #00eaff;
      }

      to {
        text-shadow: 0 0 20px #007bff, 0 0 40px #00c6ff;
      }
    }

    .sidebar h3 {
      margin-top: 10px;
      font-weight: 600;
      line-height: 1.2;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
      margin-top: 30px;
    }

    .sidebar ul li {
      margin: 20px 0;
    }

    .sidebar ul li a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      display: block;
      padding: 10px;
      border-radius: 8px;
      transition: 0.3s;
    }

    .sidebar ul li a.active,
    .sidebar ul li a:hover {
      background: rgba(255, 255, 255, 0.3);
    }

    .main {
      margin-left: 240px;
      padding: 30px;
      color: #fff;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logout-btn {
      background: #fff;
      color: #007bff;
      font-weight: 600;
      border-radius: 8px;
      padding: 8px 20px;
      border: none;
      transition: 0.3s;
    }

    .logout-btn:hover {
      background: #007bff;
      color: #fff;
    }

    .stats {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 30px;
    }

    .card-stat {
      flex: 1;
      min-width: 200px;
      background: rgba(255, 255, 255, 0.9);
      color: #333;
      padding: 20px;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      cursor: pointer;
      transition: 0.3s;
    }

    .card-stat:hover {
      transform: translateY(-5px);
    }

    .card-stat i {
      font-size: 30px;
      color: #007bff;
    }

    .search-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
      margin-top: 30px;
      background: rgba(255, 255, 255, 0.9);
      padding: 15px 20px;
      border-radius: 10px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    }

    .search-bar input {
      flex: 1;
      padding: 10px 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
    }

    .search-bar button {
      background: #007bff;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      font-weight: 500;
      cursor: pointer;
      transition: 0.3s;
    }

    .search-bar button:hover {
      background: #0056b3;
    }

    .table-container {
      background: #fff;
      margin-top: 25px;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      color: #333;
      overflow-x: auto;
    }

    .table thead {
      background-color: #007bff;
      color: #fff;
    }

    .table tbody tr:hover {
      background-color: #f0f8ff;
    }

    .btn-action {
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      font-weight: 500;
      color: #fff;
      transition: 0.3s;
      text-decoration: none;
      margin: 5px;
    }

    .btn-success {
      background-color: #198754;
    }

    .btn-danger {
      background-color: #dc3545;
    }

    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.6);
      display: flex;
      justify-content: center;
      align-items: center;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease, visibility 0s linear 0.3s;
      z-index: 1050;
      padding: 20px;
    }

    .modal-overlay.active {
      opacity: 1;
      visibility: visible;
      transition: opacity 0.3s ease, visibility 0s linear 0s;
    }

    .modal {
      position: relative;
      background: #ffffff;
      padding: 25px 30px;
      border-radius: 10px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      text-align: center;
      max-width: 380px;
      width: 100%;
      height: auto;
      align-self: center;
      transform: translateY(-20px) scale(0.95);
      opacity: 0;
      visibility: hidden;
      transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.3s ease, visibility 0s linear 0.3s;
      pointer-events: none;
      display: block;
    }

    .modal-overlay.active .modal {
      opacity: 1;
      visibility: visible;
      transform: translateY(0) scale(1);
      pointer-events: auto;
      transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.3s ease, visibility 0s linear 0s;
    }

    .modal h4 {
      margin-bottom: 25px;
      color: #343a40;
      font-size: 1.15rem;
      font-weight: 600;
    }

    .modal-buttons {
      margin-top: 20px;
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .modal button {
      border: none;
      padding: 10px 22px;
      border-radius: 6px;
      font-weight: 500;
      cursor: pointer;
      transition: background-color 0.2s ease, box-shadow 0.2s ease, transform 0.1s ease;
      font-size: 0.9rem;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .modal button i {
      font-size: 0.9em;
    }

    .modal button:active {
      transform: scale(0.96);
    }

    .modal .confirm {
      background-color: #dc3545;
      color: white;
      box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
    }

    .modal .confirm:hover {
      background-color: #c82333;
      box-shadow: 0 6px 16px rgba(220, 53, 69, 0.4);
    }

    .modal .cancel {
      background-color: #6c757d;
      color: white;
      box-shadow: 0 4px 12px rgba(108, 117, 125, 0.2);
    }

    .modal .cancel:hover {
      background-color: #5a6268;
      box-shadow: 0 6px 16px rgba(108, 117, 125, 0.3);
    }

    @keyframes slideIn {
      from {
        transform: scale(0.8);
        opacity: 0;
      }

      to {
        transform: scale(1);
        opacity: 1;
      }
    }

    
    @media(max-width:768px) {
      .sidebar {
        position: relative;
        width: 100%;
        height: auto;
      }

      .main {
        margin-left: 0;
        padding: 15px;
      }

      .stats {
        flex-direction: column;
      }

      .search-bar {
        flex-direction: column;
      }

      .search-bar button {
        width: 100%;
      }
    }

    @media (max-width: 768px) {
      table.table {
        border: 0;
      }

      table.table thead {
        display: none;
      }

      table.table tr {
        display: block;
        margin-bottom: 15px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        padding: 15px;
      }

      table.table td {
        display: flex;
        justify-content: space-between;
        text-align: left;
        padding: 8px 10px;
        border: none;
        border-bottom: 1px solid #eee;
      }

      table.table td:last-child {
        border-bottom: none;
      }

      table.table td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #007bff;
        flex-basis: 40%;
      }

      table.table td a,
      table.table td button {
        font-size: 0.9rem;
        padding: 6px 10px;
      }
    }
  </style>
</head>

<body>

  <div class="sidebar">
    <div class="logo">
      <i class="fa-solid fa-infinity"></i>
    </div>
      <div class="infi">
      <h3>Infinity<br>Techno Solution</h3>
    </div>
  </div>

  <div class="main">
    <div class="header">
      <h2>Admin Dashboard</h2>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="stats">
      <div class="card-stat" onclick="filterTable('all')">
        <i class="ri-mail-send-line"></i>
        <h4>Total Inquiries</h4>
        <p class="fs-5 fw-bold text-primary">
          <?php $count = $conn->query("SELECT COUNT(*) AS total FROM inquiries")->fetch_assoc();
          echo $count['total']; ?>
        </p>
      </div>
      <div class="card-stat" onclick="filterTable('Completed')">
        <i class="ri-checkbox-circle-line"></i>
        <h4>Completed</h4>
        <p class="fs-5 fw-bold text-success">
          <?php $done = $conn->query("SELECT COUNT(*) AS done FROM inquiries WHERE status='Completed'")->fetch_assoc();
          echo $done['done']; ?>
        </p>
      </div>
      <div class="card-stat" onclick="filterTable('Pending')">
        <i class="ri-time-line"></i>
        <h4>Pending</h4>
        <p class="fs-5 fw-bold text-warning">
          <?php $pending = $conn->query("SELECT COUNT(*) AS pending FROM inquiries WHERE status!='Completed'")->fetch_assoc();
          echo $pending['pending']; ?>
        </p>
      </div>
    </div>

    <!-- Search Bar -->
    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="Search by name, mobile, or email...">
      <button onclick="searchInquiry()"><i class="fa-solid fa-search"></i> Search</button>
    </div>

    <!-- Calendar Filter -->
    <div class="search-bar" style="margin-top: 15px;">
      <label for="filterDate" class="fw-bold text-dark">Filter by Date:</label>
      <input type="date" id="filterDate" name="filterDate" value="<?= isset($_GET['date']) ? $_GET['date'] : '' ?>"
        style="max-width: 200px;">
      <button id="applyBtn" class="btn btn-primary">
        <i class="fa-solid fa-calendar-days"></i> Apply
      </button>
      <a href="kalp_priy_dashboard.php" class="btn btn-secondary">Reset</a>
    </div>


    <!-- Table -->
    <div class="table-container">
      <h4 class="mb-3 fw-bold text-primary">Customer Inquiries</h4>
      <table class="table table-bordered text-center align-middle" id="inquiryTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Mobile</th>
            <th>Email</th>
            <th>State</th>
            <th>City</th>
            <th>Product Type</th>
            <th>Description</th>
            <th>Urgency</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()) { ?>
            <tr data-status="<?= htmlspecialchars($row['status']) ?>">
              <td data-label="ID"><?= $row['id'] ?></td>
              <td data-label="Name"><?= htmlspecialchars($row['name']) ?></td>
              <td data-label="Mobile"><?= htmlspecialchars($row['mobile']) ?></td>
              <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
              <td data-label="State"><?= htmlspecialchars($row['state']) ?></td>
              <td data-label="City"><?= htmlspecialchars($row['city']) ?></td>
              <td data-label="Product Type"><?= htmlspecialchars($row['product_type']) ?></td>
              <td data-label="Description"><?= htmlspecialchars($row['description']) ?></td>
              <td data-label="Urgency"><?= htmlspecialchars($row['urgency']) ?></td>
              <td data-label="Status"><?= htmlspecialchars($row['status']) ?></td>
              <td data-label="Action">
                <?php if ($row['status'] != 'Completed') { ?>
                  <a href="?complete=<?= $row['id'] ?>" class="btn-action btn-success">Complete</a>
                <?php } ?>
                <button type="button" class="btn-action btn-danger"
                  onclick="confirmDelete(<?= $row['id'] ?>)">Delete</button>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Delete Modal -->
  <div class="modal-overlay" id="deleteModal">
    <div class="modal">
      <h4>Are you sure you want to delete this inquiry?</h4>
      <button class="confirm" id="confirmDel"><i class="fa-solid fa-trash"></i> Yes, Delete</button>
      <button class="cancel" onclick="closeModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    let deleteId = null;
    let currentStatusFilter = 'all'; 

    function confirmDelete(id) {
      deleteId = id;
      document.getElementById('deleteModal').classList.add('active');
    }

    function closeModal() {
      document.getElementById('deleteModal').classList.remove('active');
    }

    document.getElementById('confirmDel').onclick = function () {
      window.location.href = '?delete=' + deleteId;
    }

    /* Filter by Status (UPDATED with Scroll) */
    function filterTable(status) {
      currentStatusFilter = status;
      applyFilters();

      if (window.innerWidth <= 768) {
        const tableContainer = document.querySelector('.table-container');
        if (tableContainer) {
          tableContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }
    }

    /* Search Functionality */
    function searchInquiry() {
      applyFilters();
    }

    function applyFilters() {
      const input = document.getElementById("searchInput").value.toLowerCase();
      const rows = document.querySelectorAll("#inquiryTable tbody tr");

      rows.forEach(row => {
        // 1. Status check
        const rowStatus = row.dataset.status;
        let showByStatus = false;
        if (currentStatusFilter === 'all') {
          showByStatus = true;
        } else if (currentStatusFilter === 'Pending') {
          showByStatus = (rowStatus !== 'Completed');
        } else {
          showByStatus = (rowStatus === currentStatusFilter);
        }

        // 2. Search check
        let showBySearch = false;
        if (input === "") {
          showBySearch = true;
        } else {
          const name = row.cells[1].innerText.toLowerCase();
          const mobile = row.cells[2].innerText.toLowerCase();
          const email = row.cells[3].innerText.toLowerCase();
          if (name.includes(input) || mobile.includes(input) || email.includes(input)) {
            showBySearch = true;
          }
        }

        // 3. Final Result
        if (showByStatus && showBySearch) {
          row.style.display = "";
        } else {
          row.style.display = "none";
        }
      });
    }

    // Search by the Enter Key
    document.getElementById("searchInput").addEventListener("keydown", function (event) {
      if (event.key === "Enter") {
        event.preventDefault();
        searchInquiry();
      }
    });

    function applyDateFilter() {
      const date = document.getElementById('filterDate').value;
      if (!date) {
        Swal.fire({
          icon: 'warning',
          title: 'Please select a date!',
          text: 'You need to choose a date before applying the filter.',
          confirmButtonText: 'OK',
          confirmButtonColor: '#3085d6'
        });
      } else {
        window.location.href = `kalp_priy_dashboard.php?date=${date}#inquiryTable`;
      }
    }

    document.getElementById('applyBtn').addEventListener('click', function (e) {
      e.preventDefault();
      applyDateFilter();
    });

    document.getElementById('filterDate').addEventListener('keydown', function (event) {
      if (event.key === "Enter") {
        event.preventDefault();
        applyDateFilter();
      }
    });

    (function () {
      if (window.location.hash === "#inquiryTable") {
        if (window.innerWidth <= 768) {
          const tableContainer = document.querySelector('.table-container');
          if (tableContainer) {
            tableContainer.scrollIntoView({ behavior: 'auto', block: 'start' });
          }
        }
      }
    })();
  </script>
</body>
</html>