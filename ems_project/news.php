<?php
include("config/config.php");
?>

<!DOCTYPE html>
<html>
<head>

<title>Event News</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
}

.news-card{
background:white;
padding:20px;
margin-bottom:20px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.header{
background:#0d6efd;
color:white;
padding:30px;
text-align:center;
margin-bottom:30px;
}

</style>

</head>

<body>

<div class="header">

<h2>Latest Event News</h2>

</div>

<div class="container">

<?php

$query="SELECT * FROM news";
$result=mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="news-card">

<h4><?php echo $row['title']; ?></h4>

<p><?php echo $row['description']; ?></p>

</div>

<?php } ?>

</div>

</body>
</html>