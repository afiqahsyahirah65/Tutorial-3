<?php
$favColor = $_GET['color'] ?? null;

switch ($favColor) {
    case "red":
        $text = "Your favourite color is Red!!";
        $bgColor = "red";
        break;
    case "blue":
        $text = "Your favourite color is Blue!!";
        $bgColor = "blue";
        break;
    case "purple":
        $text = "Your favourite color is Purple!!";
        $bgColor = "purple";
        break;
    default:
        $text = "Your favourite color is not in our list!!";
        $bgColor = "white";       
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Picker</title>
</head>
<body bgcolor="<?=$bgColor ?>">
    
<a href="switch.php?color=red">Red</a> ||
<a href="switch.php?color=blue">Blue</a> ||
<a href="switch.php?color=purple">Purple</a> ||
<a href="switch.php?color=yellow">Yellow</a> ||
<hr>

<?php
echo $text;
?>

</body>
</html>