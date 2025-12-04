<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
    <label>Enter a number:</label>
    <input type="number" name="num" required>
    <button type="submit">Generate Table</button>
</form>
    
</body>
</html>

<?php
if (isset($_POST['num'])) {
    $num = $_POST['num'];

    echo "<h3>Multiplication Table of $num</h3>";

    for ($i = 1; $i <= 10; $i++) {
        $result = $num * $i;
        echo "$num x $i = $result <br>";
    }
}
?>