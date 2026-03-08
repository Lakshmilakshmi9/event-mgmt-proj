<?php
include("../config/config.php");

if(isset($_POST['register']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$password=$_POST['password'];

$query="INSERT INTO users(name,email,phone,password)
VALUES('$name','$email','$phone','$password')";

mysqli_query($conn,$query);

$msg="Registration Successful. Please Login.";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>User Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:linear-gradient(135deg,#141E30,#243B55);
height:100vh;
display:flex;
align-items:center;
justify-content:center;
}

.form-box{
background:white;
padding:40px;
border-radius:10px;
width:400px;
box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<div class="form-box">

<h3 class="text-center">User Register</h3>

<?php if(isset($msg)){ ?>

<div class="alert alert-success"><?php echo $msg; ?></div>

<?php } ?>

<form method="POST">

<input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="text" name="phone" class="form-control mb-3" placeholder="Phone" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button name="register" class="btn btn-primary w-100">Register</button>

</form>

<div class="text-center mt-3">

<a href="login.php">Already have account? Login</a>

</div>

</div>

</body>
</html>