<?php
echo "<h2>Introduction</h2>";
function greetStudent($name)
{
    echo "Hello $name, Welcome to Full Stack Class! <br>";
}

function greetStudentClass($name, $class)
{
    echo "Hello $name, from class $class <br>";
}

$studentName = ["Afiqah", "Haziq", "Diana", "Faris", "Ipan"];

foreach ($studentName as $namaPelajar){
    greetStudent($namaPelajar);
    echo "<br>";
}

greetStudentClass("Afiqah", "DIT4B-S");


// Return Value
echo "<h2>Return Value</h2>";
function calculateTotal($price, $quantity)
{
    $total = $price * $quantity;
    return $total;
}

$bill = calculateTotal(10, 5);
echo "Total Bill: RM" . $bill;

?>