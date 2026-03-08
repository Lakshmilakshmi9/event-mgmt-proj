<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['user_id']))
{
header("Location: login.php");
}

$user_id=$_SESSION['user_id'];

/* GET USER NAME */

$user_query=mysqli_query($conn,"SELECT name FROM users WHERE id='$user_id'");
$user=mysqli_fetch_assoc($user_query);
$username=$user['name'];


/* BOOK EVENT */

if(isset($_GET['book']))
{

$event_id=$_GET['book'];

mysqli_query($conn,"INSERT INTO bookings(user_id,event_id,status)
VALUES('$user_id','$event_id','Pending')");

$msg="Event Booked Successfully";

}

$result=mysqli_query($conn,"SELECT * FROM events");

?>

<!DOCTYPE html>
<html>
<head>

<title>Book Events</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:linear-gradient(135deg,#eef2f7,#e0e7ff);
font-family:Segoe UI;
}

/* NAVBAR */

.navbar-custom{
background:#111827;
padding:12px 25px;
color:white;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
font-size:20px;
font-weight:600;
}

.profile{
display:flex;
align-items:center;
gap:10px;
}

.avatar{
width:35px;
height:35px;
border-radius:50%;
background:#6366f1;
display:flex;
align-items:center;
justify-content:center;
color:white;
font-weight:bold;
}

/* PAGE TITLE */

.page-title{
text-align:center;
margin-top:40px;
margin-bottom:40px;
font-weight:600;
}

/* EVENT CARD */

.event-card{
border:none;
border-radius:12px;
box-shadow:0 6px 18px rgba(0,0,0,0.08);
padding:20px;
background:white;
transition:0.3s;
}

.event-card:hover{
transform:translateY(-8px);
box-shadow:0 12px 25px rgba(0,0,0,0.15);
}

.event-title{
font-weight:600;
margin-bottom:10px;
}

/* BOOK BUTTON */

.btn-book{
background:#6366f1;
border:none;
padding:10px 18px;
border-radius:6px;
}

.btn-book:hover{
background:#4f46e5;
}

/* SUCCESS ALERT */

.alert{
border-radius:8px;
}

</style>

</head>

<body>


<!-- NAVBAR -->

<div class="navbar-custom">

<div class="logo">Event Management System</div>

<div class="profile">

<div class="avatar">
<?php echo strtoupper(substr($username,0,1)); ?>
</div>

<span><?php echo $username; ?></span>

</div>

</div>


<div class="container">

<h2 class="page-title">Available Events</h2>

<?php if(isset($msg)){ ?>

<div class="alert alert-success text-center"><?php echo $msg; ?></div>

<?php } ?>


<div class="row">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="col-md-4 mb-4">

<div class="event-card">

<h4 class="event-title"><?php echo $row['event_name']; ?></h4>

<p><b>Date:</b> <?php echo $row['event_date']; ?></p>

<p><b>Location:</b> <?php echo $row['location']; ?></p>

<a href="?book=<?php echo $row['event_id']; ?>" class="btn btn-book text-white">
Book Event
</a>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>