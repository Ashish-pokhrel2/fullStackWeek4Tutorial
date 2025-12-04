<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reverse String</title>
</head>

<body>
    <form method="POST">
        <label>Enter a string to reverse:</label>
        <input type="text" name="string" required>
        <button type="submit">Reverse</button>
</body>

</html>

<?php

if (isset($_POST['string'])) {
    $text = $_POST['string'];
    $reverse = "";

    for ($i = strlen($text) - 1; $i >= 0; $i--) {
        $reverse .= $text[$i];
    }

    echo "<p>Original String: $text</p>";

    echo "<p>Reverse String:  $reverse</p>";

    
}

?>