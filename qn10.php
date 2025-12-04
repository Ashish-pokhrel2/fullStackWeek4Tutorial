<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Calculator</title>
</head>
<body>

<form method="POST">
    <label>Enter First Number:</label>
    <input type="number" name="num1" required><br><br>

    <label>Enter Second Number:</label>
    <input type="number" name="num2" required><br><br>

    <label>Select Operation:</label>
    <select name="op">
        <option value="add">Add</option>
        <option value="sub">Subtract</option>
        <option value="mul">Multiply</option>
        <option value="div">Divide</option>
    </select><br><br>

    <button type="submit">Calculate</button>
</form>

</body>
</html>

<?php
if (isset($_POST['num1']) && isset($_POST['num2']) && isset($_POST['op'])) {

    $a = $_POST['num1'];
    $b = $_POST['num2'];
    $op = $_POST['op'];

    switch ($op) {
        case "add":
            $result = $a + $b;
            echo "<h3>Result: $result</h3>";
            break;

        case "sub":
            $result = $a - $b;
            echo "<h3>Result: $result</h3>";
            break;

        case "mul":
            $result = $a * $b;
            echo "<h3>Result: $result</h3>";
            break;

        case "div":
            if ($b == 0) {
                echo "<p style='color:red;'>Cannot divide by zero!</p>";
            } else {
                $result = $a / $b;
                echo "<h3>Result: $result</h3>";
            }
            break;

        default:
            echo "<p style='color:red;'>Invalid operation!</p>";
    }
}
?>
