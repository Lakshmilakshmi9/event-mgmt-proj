<?php
session_start();
include("../config/config.php");

if(isset($_POST['login']))
{

$email=$_POST['email'];
$password=$_POST['password'];

$query="SELECT * FROM users WHERE email='$email' AND password='$password'";
$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0)
{
$row=mysqli_fetch_assoc($result);

$_SESSION['user_id']=$row['id'];

header("Location: book_event.php");
}
else
{
$error="Invalid Login Details";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>User Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
height:100vh;
display:flex;
align-items:center;
justify-content:center;
}

.login-box{
background:white;
padding:40px;
border-radius:10px;
width:380px;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

</style>

</head>

<body>

<div class="login-box">

<h3 class="text-center">User Login</h3>

<?php if(isset($error)){ ?>

<div class="alert alert-danger"><?php echo $error; ?></div>

<?php } ?>

<form method="POST">

<input type="email" name="email" class="form-control mb-3" placeholder="Email">

<input type="password" name="password" class="form-control mb-3" placeholder="Password">

<button name="login" class="btn btn-primary w-100">Login</button>

</form>

<div class="text-center mt-3">

<a href="register.php">Create Account</a>

</div>

</div>

</body>
</html>