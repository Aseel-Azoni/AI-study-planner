
<?php
include "db.php";

$sql = "SELECT * FROM tasks";
$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()){

  $today = new DateTime();
  $due = new DateTime($row['due_date']);

  $days = $today->diff($due)->days;
  if($days == 0) $days = 1;

  // نوع المهمة
  if($row['type']=="Exam") $weight = 5;
  else if($row['type']=="Project") $weight = 4;
  else $weight = 3;

  // نجيب الصعوبة من subjects
  $sub = $conn->query("SELECT difficulty FROM subjects WHERE name='".$row['subject']."'")->fetch_assoc();
  $diff = $sub['difficulty'];

  $priority = ($diff + $weight) / $days;

  $row['priority'] = $priority;
  $row['days'] = $days;

  $data[] = $row;
}

// ترتيب
usort($data,function($a,$b){
  return $b['priority'] <=> $a['priority'];
});

// عرض
echo "<table border='1'>";
echo "<tr>
<th>Task</th>
<th>Days Left</th>
<th>Priority</th>
</tr>";

foreach($data as $d){
  echo "<tr>";
  echo "<td>".$d['subject']." - ".$d['type']."</td>";
  echo "<td>".$d['days']."</td>";
  echo "<td>".round($d['priority'],2)."</td>";
  echo "</tr>";
}

echo "</table>";
?>