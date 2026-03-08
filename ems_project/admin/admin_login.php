<?php
session_start();
include("../config/config.php");

if(isset($_POST['login']))
{

$username=$_POST['username'];
$password=$_POST['password'];

$query="SELECT * FROM admin WHERE username='$username' AND password='$password'";

$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0)
{
$_SESSION['admin']=$username;

header("Location: dashboard.php");
}
else
{
$error="Invalid Admin Login";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:linear-gradient(135deg,#000428,#004e92);
height:100vh;
display:flex;
align-items:center;
justify-content:center;
}

.login-box{
background:white;
padding:40px;
width:350px;
border-radius:10px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

</style>

</head>

<body>

<div class="login-box">

<h3 class="text-center">Admin Login</h3>

<?php if(isset($error)){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<input type="text" name="username" class="form-control mb-3" placeholder="Username">

<input type="password" name="password" class="form-control mb-3" placeholder="Password">

<button name="login" class="btn btn-primary w-100">Login</button>

</form>

</div>

</body>
</html>