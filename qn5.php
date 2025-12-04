<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vowel Counter</title>
</head>

<body>
    <form method="POST">
        <label>Enter a sentence:</label>
        <input type="text" name="sentence" required>
        <button type="submit">Count Vowels</button>
    </form>
</body>

</html>

<?php

if (isset($_POST['sentence'])) {
    $sentence = strtolower($_POST['sentence']);
    $vowels = ['a', 'e', 'i', 'o', 'u'];
    $count = 0;

    for ($i = 0; $i < strlen($sentence); $i++) {
        if (in_array($sentence[$i], $vowels)) {
            $count++;
        }
    }

    echo "<p>Sentence: $sentence</p>";
    echo "<p>Number of Vowels: $count</p>";
}

?>
