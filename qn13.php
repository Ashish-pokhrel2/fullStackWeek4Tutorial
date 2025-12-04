<!DOCTYPE html>
<html>
<head>
    <title>Registration Preview</title>
</head>
<body>

<form method="POST">
    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" required><br><br>

    <label>Password:</label>
    <input type="password" name="password" required><br><br>

    <label>Confirm Password:</label>
    <input type="password" name="confirm" required><br><br>

    <button type="submit">Preview</button>
</form>

</body>
</html>

<?php
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['confirm'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($pass !== $confirm) {
        echo "<p style='color:red;'>Passwords do not match!</p>";
    } else {
        $strength = (strlen($pass) >= 6) ? "Strong" : "Weak";

        echo "<h3>Registration Preview:</h3>";
        echo "<p>Name: $name</p>";
        echo "<p>Email: $email</p>";
        echo "<p>Password Strength: $strength</p>";
    }
}
?>
