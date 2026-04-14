<?php
include "db.php";

$subject = $_POST['subject'];
$type = $_POST['type'];
$date = $_POST['date'];

$sql = "INSERT INTO tasks (subject, type, due_date)
VALUES ('$subject','$type','$date')";

if($conn->query($sql)){
  echo "Task Added!";
}else{
  echo "Error!";
}
?>