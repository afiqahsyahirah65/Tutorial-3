<?php
// For Loop
echo "<h2>For Loop</h2>";
for ($x = 1; $x <= 10; $x += 2){
    echo "Even Number: $x <br>";
}

// While Loop
echo "<hr><h2>While Loop</h2>";
$i = 1;
while ($i <= 50){
    echo "The number is: $i <br>";
    $i++; // IMPORTANT: Increment to avoid infinite loop!
}

// Do While Loop
echo "<hr><h2>Do While Loop</h2>";
do {
    $b = 5;
    echo "The number is: $b <br>";
    $b++;
} while ($b < 5);

// Foreach Loop
echo "<hr><h2>Foreach Loop</h2>";
$students = ["Afiqah", "Haziq", "Diana"];
foreach ($students as $name){
    echo "Student Name: $name <br>";
}

// Exercise
echo "<hr><h2>Exercise For Loop</h2>";
for ($i =1; $i <= 12; $i++){
    echo $i . " x 5 = " . ($i * 5) . "<br>";
}
?>