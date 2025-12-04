<?php

$users = [
    ["email" => "ram@gmail.com"],
    ["email" => "sita@gmail.com"],
    ["email" => "hari@gmail.com"]
];

$newEmail = "raam@gmail.com";

$found = false;

foreach ($users as $user) {
    if ($user["email"] == $newEmail) {
        $found = true;
        break;
    }
}

if ($found) {
    echo "Email already exists";
} else {
    echo "Email available";
}

?>
