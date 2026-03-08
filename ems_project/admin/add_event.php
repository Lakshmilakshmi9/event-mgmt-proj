<?php
include("../config/config.php");

$message = "";

if(isset($_POST['add_event']))
{

$event_name = mysqli_real_escape_string($conn,$_POST['event_name']);
$category_id = $_POST['category_id'];
$event_date = $_POST['event_date'];
$event_time = $_POST['event_time'];
$location = mysqli_real_escape_string($conn,$_POST['location']);
$description = mysqli_real_escape_string($conn,$_POST['description']);

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$allowed = ['jpg','jpeg','png','webp'];
$ext = strtolower(pathinfo($image,PATHINFO_EXTENSION));

if(in_array($ext,$allowed))
{

$imgname = time()."_".$image;

move_uploaded_file($tmp,"../images/".$imgname);

$query = "INSERT INTO events(event_name,category_id,event_date,event_time,location,description,image)
VALUES('$event_name','$category_id','$event_date','$event_time','$location','$description','$imgname')";

$result = mysqli_query($conn,$query);

if($result)
{
$message = "Event Added Successfully";
}
else
{
$message = "Error Adding Event";
}

}
else
{
$message = "Invalid Image Format (jpg,png only)";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Event</title>

<style>

body{
margin:0;
font-family:Segoe UI;
background:#f4f6f9;
}

/* Sidebar */

.sidebar{
width:230px;
height:100vh;
background:#1f2937;
position:fixed;
padding-top:20px;
}

.sidebar h2{
color:white;
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
color:#cbd5e1;
padding:12px 20px;
text-decoration:none;
font-size:15px;
}

.sidebar a:hover{
background:#374151;
color:white;
}

/* Main */

.main{
margin-left:250px;
padding:40px;
}

/* Form Card */

.form-card{
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 4px 15px rgba(0,0,0,0.1);
max-width:600px;
}

.form-card h1{
margin-bottom:20px;
}

/* Inputs */

label{
font-weight:600;
margin-top:10px;
display:block;
}

input,select,textarea{
width:100%;
padding:10px;
margin-top:6px;
border:1px solid #ccc;
border-radius:6px;
font-size:14px;
}

textarea{
resize:none;
height:80px;
}

/* Button */

button{
margin-top:15px;
background:#2563eb;
border:none;
color:white;
padding:12px;
width:100%;
font-size:16px;
border-radius:6px;
cursor:pointer;
}

button:hover{
background:#1e40af;
}

/* Message */

.message{
background:#d1fae5;
color:#065f46;
padding:10px;
border-radius:6px;
margin-bottom:15px;
}

/* Image Preview */

.preview{
margin-top:10px;
}

.preview img{
max-width:150px;
border-radius:6px;
}

</style>

<script>

function previewImage(event)
{
var reader = new FileReader();
reader.onload = function(){
var img = document.getElementById("preview");
img.src = reader.result;
}
reader.readAsDataURL(event.target.files[0]);
}

</script>

</head>

<body>

<div class="sidebar">

<h2>EMS Admin</h2>

<a href="dashboard.php">Dashboard</a>
<a href="add_event.php">Add Event</a>
<a href="events.php">Manage Events</a>
<a href="bookings.php">Bookings</a>
<a href="users.php">Users</a>
<a href="logout.php">Logout</a>

</div>

<div class="main">

<div class="form-card">

<h1>Add New Event</h1>

<?php if($message!=""){ ?>

<div class="message"><?php echo $message; ?></div>

<?php } ?>

<form method="POST" enctype="multipart/form-data">

<label>Event Name</label>
<input type="text" name="event_name" required>

<label>Category</label>

<select name="category_id">

<?php
$cat = mysqli_query($conn,"SELECT * FROM categories");

while($row=mysqli_fetch_assoc($cat))
{
?>

<option value="<?php echo $row['category_id']; ?>">
<?php echo $row['category_name']; ?>
</option>

<?php } ?>

</select>

<label>Event Date</label>
<input type="date" name="event_date" required>

<label>Event Time</label>
<input type="time" name="event_time" required>

<label>Location</label>
<input type="text" name="location" required>

<label>Description</label>
<textarea name="description"></textarea>

<label>Event Image</label>
<input type="file" name="image" onchange="previewImage(event)">

<div class="preview">
<img id="preview">
</div>

<button type="submit" name="add_event">Add Event</button>

</form>

</div>

</div>

</body>
</html>