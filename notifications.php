<?php
include "db.php";

// جلب كل المهام
$sql = "SELECT * FROM tasks ORDER BY due_date ASC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

  while($row = $result->fetch_assoc()){

    echo "<div style='
      background:#f5f5f5;
      margin:10px;
      padding:10px;
      border-radius:10px;
      box-shadow:0 0 5px rgba(0,0,0,0.1);
    '>
      📌 <b>".$row['subject']."</b><br>
      📂 ".$row['type']."<br>
      📅 ".$row['due_date']."
    </div>";

  }

} else {
  echo "<p style='text-align:center;'>✅ No tasks yet</p>";
}
?>