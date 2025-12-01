<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit(); }
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Inventory System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container-fluid">
<a class="navbar-brand" href="dashboard.php">Inventory</a>
<div class="collapse navbar-collapse">
<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
<li class="nav-item"><a class="nav-link" href="sales.php">Sales</a></li>
</ul>
<span class="navbar-text text-light me-2">Hello, <?=$user['username']?></span>
<a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
</div>
</div>
</nav>
<div class="container mt-4">
