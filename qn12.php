<?php
$jsonData = file_get_contents("product.json");
$products = json_decode($jsonData, true);

foreach ($products as $item) {
    echo "Product: " . $item['name'] . " - Price: ". $item['price'] . "<br>";
}
?>
