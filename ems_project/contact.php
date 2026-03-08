<?php
include("config/config.php");

if(isset($_POST['send']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$message=$_POST['message'];

$query="INSERT INTO contact(name,email,message)
VALUES('$name','$email','$message')";

mysqli_query($conn,$query);

$success="Message sent successfully";

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Contact Us</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#eef2f7;
}

.contact-box{
background:white;
padding:30px;
margin-top:50px;
box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<div class="container">

<div class="contact-box">

<h3>Contact Us</h3>

<?php if(isset($success)){ ?>

<div class="alert alert-success">
<?php echo $success; ?>
</div>

<?php } ?>

<form method="POST">

<input type="text" name="name" class="form-control mb-3" placeholder="Your Name">

<input type="email" name="email" class="form-control mb-3" placeholder="Your Email">

<textarea name="message" class="form-control mb-3" placeholder="Your Message"></textarea>

<button name="send" class="btn btn-primary">Send Message</button>

</form>

</div>

</div>

</body>
</html>