<?php
include("../config/config.php");

if(isset($_POST['add']))
{

$name=$_POST['name'];
$category=$_POST['category'];
$date=$_POST['date'];
$location=$_POST['location'];

mysqli_query($conn,"INSERT INTO events(event_name,category,event_date,location)
VALUES('$name','$category','$date','$location')");

}

$result=mysqli_query($conn,"SELECT * FROM events");
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Events</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h3>Add Event</h3>

<form method="POST">

<input type="text" name="name" class="form-control mb-2" placeholder="Event Name">

<input type="text" name="category" class="form-control mb-2" placeholder="Category">

<input type="date" name="date" class="form-control mb-2">

<input type="text" name="location" class="form-control mb-2" placeholder="Location">

<button name="add" class="btn btn-success">Add Event</button>

</form>

<hr>

<table class="table table-striped">

<tr>
<th>ID</th>
<th>Event</th>
<th>Date</th>
<th>Location</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['event_id']; ?></td>
<td><?php echo $row['event_name']; ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo $row['location']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>