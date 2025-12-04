<?php
$data = [
  "username" => "student123",
  "role" => "learner",
  "active" => true
];

$jsonData = json_encode($data);

echo "<h3>JSON Output:</h3>";
echo $jsonData;
?>
