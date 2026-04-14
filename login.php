
<?php
include "db.php";

$user = $_POST['user'];
$pass = $_POST['pass'];

$sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
$res = $conn->query($sql);

if($res->num_rows > 0){
  echo "success";
}else{
  echo "error";
}
?>