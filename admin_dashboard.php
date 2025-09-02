<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: Login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

  <head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(to right, #e3f2fd, #bbdefb); /* light blue gradient */
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #1565c0 !important; /* dark blue navbar */
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: scale(1.05);
        }
    </style>

  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">🏫 School Admin</a>
    <div class="d-flex">
      <a href="login.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h2 class="text-center mb-4">Welcome, Admin 👨‍💼</h2>
  
  <div class="row g-4">
    
    <div class="col-md-4">
      <div class="card shadow-lg border-0">
        <div class="card-body text-center">
          <h5 class="card-title">Add Student</h5>
          <p class="card-text">Register a new student in the system.</p>
          <a href="add.php" class="btn btn-primary">Go</a>
        </div>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="card shadow-lg border-0">
        <div class="card-body text-center">
          <h5 class="card-title">Add Admin</h5>
          <p class="card-text">Create a new admin account.</p>
          <a href="add_admin.php" class="btn btn-warning">Go</a>
        </div>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="card shadow-lg border-0">
        <div class="card-body text-center">
          <h5 class="card-title">Add Result</h5>
          <p class="card-text">Upload student exam results.</p>
          <a href="add_result.php" class="btn btn-success">Go</a>
        </div>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="card shadow-lg border-0">
        <div class="card-body text-center">
          <h5 class="card-title">View Results</h5>
          <p class="card-text">Check student results.</p>
          <a href="view_results.php" class="btn btn-info">Go</a>
        </div>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="card shadow-lg border-0">
        <div class="card-body text-center">
          <h5 class="card-title">Attendance</h5>
          <p class="card-text">Mark & view attendance records.</p>
          <a href="attendance.php" class="btn btn-secondary">Go</a>
        </div>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="card shadow-lg border-0">
        <div class="card-body text-center">
          <h5 class="card-title">Search Student</h5>
          <p class="card-text">Find student by name or roll number.</p>
          <a href="search.php" class="btn btn-dark">Go</a>
        </div>
      </div>
    </div>
    
  </div>
</div>

</body>
</html>