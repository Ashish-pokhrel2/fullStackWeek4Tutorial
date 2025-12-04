<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Check</title>
</head>
<body>

<form method="POST">
    <label>Enter Email:</label>
    <input type="text" name="email"><br><br>

    <button type="submit">Check</button>
</form>

<?php
if (isset($_POST['email'])) {

    $email = trim($_POST['email']);

    if ($email == "") {
        echo "<p style='color:red;'>Email is required!</p>";
    } elseif (strpos($email, "@") === false || strpos($email, ".") === false || strpos($email, "@") == 0) {
        echo "<p style='color:red;'>Email format incorrect (basic check).</p>";
    } else {
        echo "<p style='color:green;'>Valid Email (Basic Check Passed)</p>";
    }
}
?>

</body>
</html>
