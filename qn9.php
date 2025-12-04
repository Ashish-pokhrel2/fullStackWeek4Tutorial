<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Validator</title>
</head>
<body>

<form method="POST">
    <label>Password:</label>
    <input type="password" name="password" required>
    <button type="submit">Check</button>
</form>

</body>
</html>

<?php
if (isset($_POST['password'])) {
    $pass = $_POST['password'];
    $errors = [];

    if (strlen($pass) < 8) {
        $errors[] = "Password must be at least 8 characters long!";
    }
    if (!preg_match('/[0-9]/', $pass)) {
        $errors[] = "Password must contain at least one number!";
    }
    if (!preg_match('/[\W]/', $pass)) {
        $errors[] = "Password must contain at least one special character!";
    }

    if (count($errors) > 0) {
        foreach ($errors as $err) {
            echo "<p style='color:red;'>$err</p>";
        }
    } else {
        echo "<p style='color:green;'>Password is valid!</p>";
    }
}
?>
