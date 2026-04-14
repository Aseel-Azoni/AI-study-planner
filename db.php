<?php

$conn = new mysqli("127.0.0.1","root","ASeel4644","ai_system");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

?>