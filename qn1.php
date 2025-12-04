<?php

$name = "Ashish pokhrel";
echo "My name is $name.<br>";

$date = date("y-m-d");
echo "Today is $date.<br>";

$hour = date("H");

if ($hour < 12) {
    echo "Good Morning!<br>";
} elseif ($hour < 18) {
    echo "Good Afternoon!<br>";
} else {
    echo "Good Evening!<br>";
}

?>
