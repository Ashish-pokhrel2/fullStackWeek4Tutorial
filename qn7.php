<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Validation</title>
</head>
<body>

<form method="POST">
    <label>Full Name:</label>
    <input type="text" name="fullname"><br><br>

    <label>Email:</label>
    <input type="text" name="email"><br><br>

    <button type="submit">Submit</button>
</form>

<?php
if (isset($_POST['fullname']) && isset($_POST['email'])) {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);

    if ($fullname == "" || $email == "") {
        echo "<p style='color:red;'>All fields are required!</p>";
    } else {
        echo "<p style='color:green;'>All good!</p>";
    }
}
?>

</body>
</html>
