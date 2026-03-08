<?php
session_start();

include("../config/config.php");

if(!isset($_SESSION['admin']))
{
header("Location: admin_login.php");
exit();
}


/* CONFIRM BOOKING */

if(isset($_GET['confirm']))
{
$id = intval($_GET['confirm']);

mysqli_query($conn,"UPDATE bookings SET status='Confirmed' WHERE booking_id='$id'");

header("Location: manage_bookings.php");
exit();
}


/* DELETE BOOKING */

if(isset($_GET['delete']))
{
$id = intval($_GET['delete']);

mysqli_query($conn,"DELETE FROM bookings WHERE booking_id='$id'");

header("Location: manage_bookings.php");
exit();
}


/* FETCH BOOKINGS */

$query = "SELECT bookings.*, users.name, events.event_name
FROM bookings
LEFT JOIN users ON bookings.user_id = users.id
LEFT JOIN events ON bookings.event_id = events.event_id
ORDER BY booking_id DESC";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Event Bookings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#eef1f6;
font-family:Segoe UI;
}

/* Page title */

.title{
font-weight:600;
margin-bottom:25px;
}

/* Card */

.card{
border:none;
border-radius:12px;
box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

/* Table */

.table th{
background:#1f2937;
color:white;
text-align:center;
}

.table td{
text-align:center;
vertical-align:middle;
}

/* Status badges */

.badge-pending{
background:#facc15;
color:black;
padding:6px 12px;
border-radius:6px;
}

.badge-confirm{
background:#22c55e;
padding:6px 12px;
border-radius:6px;
}

/* Buttons */

.btn-confirm{
background:#22c55e;
color:white;
border:none;
}

.btn-delete{
background:#ef4444;
color:white;
border:none;
}

.btn-confirm:hover{
background:#16a34a;
}

.btn-delete:hover{
background:#dc2626;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="title">Manage Event Bookings</h2>

<div class="card p-4">

<table class="table table-hover">

<thead>

<tr>
<th>Booking ID</th>
<th>User</th>
<th>Event</th>
<th>Status</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['booking_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['event_name']; ?></td>

<td>

<?php
if($row['status']=="Pending")
{
echo "<span class='badge-pending'>Pending</span>";
}
else
{
echo "<span class='badge-confirm'>Confirmed</span>";
}
?>

</td>

<td>

<?php if($row['status']=="Pending") { ?>

<a href="manage_bookings.php?confirm=<?php echo $row['booking_id']; ?>" 
class="btn btn-sm btn-confirm">
Confirm
</a>

<?php } ?>

<a href="manage_bookings.php?delete=<?php echo $row['booking_id']; ?>" 
class="btn btn-sm btn-delete"
onclick="return confirm('Are you sure to delete this booking?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>