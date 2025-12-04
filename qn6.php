<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Form</title>
</head>
<body>

<form method="POST">
    <label for="name">Name:</label>
    <input type="text" name="name" required><br><br>

    <label for="age">Age:</label>
    <input type="number" name="age" required><br><br>

    <label for="language">Favourite Programming Language:</label>
    <input type="text" name="language" required><br><br>

    <button type="submit">Submit</button>
</form>

</body>
</html>

<?php
if (isset($_POST['name']) && isset($_POST['age']) && isset($_POST['language'])) {

    $name = trim($_POST['name']);
    $age = $_POST['age'];
    $lang = trim($_POST['language']);

        echo "<p style='color:red;'>Age must be a valid positive number!</p>";
        echo "<h3>User Information Preview</h3>";
        echo "<p>Name: $name</p>";
        echo "<p>Age: $age</p>";
        echo "<p>Favorite Programming Language: $lang</p>";
    
}
?>
