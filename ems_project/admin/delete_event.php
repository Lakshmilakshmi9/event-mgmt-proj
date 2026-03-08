<?php
include("../config/config.php");

if(isset($_GET['id']))
{
$id = intval($_GET['id']);

$query = "DELETE FROM events WHERE event_id=$id";

mysqli_query($conn,$query);
}

header("Location: manage_event.php");
exit();
?>