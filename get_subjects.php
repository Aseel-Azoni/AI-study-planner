<?php

$conn = new mysqli("127.0.0.1","root","ASeel4644","ai_system");

if ($conn->connect_error) {
  die("ERROR: " . $conn->connect_error);
}

$sql = "SELECT * FROM subjects";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
  echo "<option value='".$row['name']."'>".$row['name']."</option>";
}

?>