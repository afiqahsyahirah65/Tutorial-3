<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System</title>
</head>
<body>
    
<h2>POS System</h2>
<hr>

<?php
$item = "Orange";

switch ($item){
    case "Coffee":
        $price = 1.00;
        break;
    case "Tea":
        $price = 0.80;
        break;
    case "Cappuccino":
        $price = 5.00;
        break;
    case "Orange":
        $price = 2.50;
        break;
    default:
        $price = 0;
        echo "Item not exist";               
}

$total = $price * 15;
echo "Item Name: $item <br>";
echo "Price per Item: RM" . number_format($price, 2);
echo "<br> Total: RM" . number_format($total, 2);

?>

</body>
</html>