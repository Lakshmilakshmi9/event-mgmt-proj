<?php
session_start();


if(!isset($_SESSION['admin']))
{
header("Location: admin_login.php");
exit();
}

include("../config/config.php");

$events=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM events"));
$users=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
$bookings=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM bookings"));
$categories=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM categories"));
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{background:#f4f6f9;}

.card{
border:none;
border-radius:10px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.sidebar{
height:100vh;
background:#343a40;
padding:20px;
}

.sidebar a{
display:block;
color:white;
padding:10px;
text-decoration:none;
}

.sidebar a:hover{
background:#495057;
}

</style>

</head>

<body>

<div class="container-fluid">
<div class="row">

<div class="col-md-2 sidebar">

<h4 class="text-white">EMS Admin</h4>

<a href="dashboard.php">Dashboard</a>
<a href="add_event.php">Add Event</a>
<a href="manage_event.php">Manage Event</a>
<a href="events.php">Events</a>
<a href="users.php">Users</a>
<a href="manage_bookings.php">Bookings</a>

</div>

<div class="col-md-10 p-4">

<h3>Dashboard</h3>

<div class="row mt-4">

<div class="col-md-3">
<div class="card p-3">
<h5>Total Events</h5>
<h2><?php echo $events; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card p-3">
<h5>Total Users</h5>
<h2><?php echo $users; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card p-3">
<h5>Total Bookings</h5>
<h2><?php echo $bookings; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card p-3">
<h5>Total Categories</h5>
<h2><?php echo $categories; ?></h2>
</div>
</div>

</div>

</div>

</div>
</div>

</body>
</html>