<?php
include("config/config.php");
?>

<!DOCTYPE html>
<html>
<head>

<title>Event Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
margin:0;
font-family: 'Poppins', sans-serif;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
height:100vh;
color:white;
}

/* NAVBAR */

.navbar{
background:rgba(0,0,0,0.3);
backdrop-filter:blur(10px);
}

.navbar-brand{
font-weight:bold;
font-size:24px;
}

/* HERO SECTION */

.hero{
text-align:center;
padding:120px 20px;
}

.hero h1{
font-size:60px;
font-weight:700;
}

.hero p{
font-size:20px;
opacity:0.8;
}

/* BUTTONS */

.btn-luxury{
padding:12px 30px;
border-radius:30px;
margin:10px;
font-weight:bold;
}

/* EVENT CARDS */

.events{
background:white;
color:black;
padding:60px 0;
}

.card{
border:none;
border-radius:15px;
box-shadow:0 8px 20px rgba(0,0,0,0.15);
transition:0.3s;
}

.card:hover{
transform:translateY(-10px);
}

/* FOOTER */

.footer{
background:#111;
color:#aaa;
text-align:center;
padding:20px;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand">EMS</a>

<div>

<a href="index.php" class="btn btn-outline-light btn-sm">Home</a>

<a href="user/login.php" class="btn btn-light btn-sm">Login</a>

<a href="user/register.php" class="btn btn-warning btn-sm">Register</a>

<a href="admin/admin_login.php" class="btn btn-danger btn-sm">Admin</a>

</div>

</div>

</nav>

<!-- HERO -->

<div class="hero">

<h1>Event Management System</h1>

<p>Book Amazing Events Around You</p>

<a href="user/login.php" class="btn btn-light btn-luxury">Login</a>

<a href="user/register.php" class="btn btn-warning btn-luxury">Register</a>

</div>

<!-- EVENTS SECTION -->

<div class="events">

<div class="container">

<h2 class="text-center mb-5">Upcoming Events</h2>

<div class="row">

<?php

$query="SELECT * FROM events ORDER BY event_date ASC";
$result=mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="col-md-4 mb-4">

<div class="card p-4">

<h4><?php echo $row['event_name']; ?></h4>

<p><b>Category:</b> <?php echo $row['category']; ?></p>

<p><b>Date:</b> <?php echo $row['event_date']; ?></p>

<p><b>Location:</b> <?php echo $row['location']; ?></p>

<a href="user/login.php" class="btn btn-primary">Book Event</a>

</div>

</div>

<?php } ?>

</div>

</div>

</div>

<!-- FOOTER -->

<div class="footer">

<p>© 2026 Event Management System | M.Com Final Year Project</p>

</div>

</body>
</html>