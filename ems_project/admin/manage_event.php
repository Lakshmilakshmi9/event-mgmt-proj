<?php
session_start();
include("../config/config.php");

$query = "SELECT * FROM events ORDER BY event_date DESC";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Events</title>

<style>

body{
font-family: Arial;
background:#f4f6f9;
margin:0;
padding:0;
}

.container{
width:90%;
margin:auto;
margin-top:40px;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2{
text-align:center;
margin-bottom:20px;
color:#333;
}

table{
width:100%;
border-collapse:collapse;
margin-top:15px;
}

table th{
background:#2c3e50;
color:white;
padding:12px;
}

table td{
padding:10px;
border-bottom:1px solid #ddd;
text-align:center;
}

table tr:hover{
background:#f2f2f2;
}

.add-btn{
background:#27ae60;
color:white;
padding:10px 15px;
text-decoration:none;
border-radius:5px;
display:inline-block;
margin-bottom:10px;
}

.edit-btn{
background:#3498db;
color:white;
padding:6px 12px;
border-radius:4px;
text-decoration:none;
}

.delete-btn{
background:#e74c3c;
color:white;
padding:6px 12px;
border-radius:4px;
text-decoration:none;
margin-left:5px;
}

.edit-btn:hover{
background:#2980b9;
}

.delete-btn:hover{
background:#c0392b;
}

.add-btn:hover{
background:#1e8449;
}

</style>

</head>

<body>

<div class="container">

<h2>Manage Events</h2>

<a href="add_event.php" class="add-btn">+ Add New Event</a>

<table>

<tr>
<th>ID</th>
<th>Event Name</th>
<th>Category</th>
<th>Date</th>
<th>Location</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['event_id']; ?></td>
<td><?php echo $row['event_name']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo $row['location']; ?></td>

<td>

<a href="edit_event.php?id=<?php echo $row['event_id']; ?>" class="edit-btn">Edit</a>

<a href="delete_event.php?id=<?php echo $row['event_id']; ?>" 
class="delete-btn"
onclick="return confirm('Are you sure you want to delete this event?');">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>