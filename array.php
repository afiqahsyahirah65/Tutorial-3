<?php
echo "<h3>Numeric Array</h3>";

$colors = ["Red", "Green", "Blue", "Pink"];

$colors[] = "Yellow";
$colors[] = "Purple";
$colors[] = "Margenta";

$colors[1] = "Hijau";

echo $colors[5];
echo "<br><br>";

for ($i = 0; $i < count($colors); $i++) {
    echo "Color : " . $colors[$i] . "<br>";
}


echo "<hr><h3>Associative Array</h3>";

// Syntax : "key" => "Value"
$student_age = [
    "Abu" => 20,
    "Raj" => 22,
    "Nilam" => 19,
    "Afiqah" => 19,
];

echo "Umur Pelajar : " . $student_age["Nilam"] . " Years Old";
echo "<br><br>";

// Looping untuk display semua data dalam array
foreach ($student_age as $name => $age) {
    echo "$name is $age years Old <br>";
}


echo "<hr><h3>Multidimensional Array</h3>";

$students = [
    ["Abu", 20, "Perak"],
    ["Raj", 22, "Johor"],
    ["Nilam", 19, "Kedah"],
    ["Ali",89,"Melaka"]
];

// Accessing : [Row index][Column index]
// ABU
echo "Name : ". $students[0][0]."<br>";
echo "Negeri : ". $students[0][2]."<br>";
echo "Umur : ". $students[0][1]."<br><br>";

// NILAM
echo "Name : " . $students[2][0]. "<br>";
echo "Negeri : ". $students[2][2]."<br><hr>";

// Display semua data
foreach ($students as $data){
    echo "Name : ". $data[0] . 
    "<br> Age : ".$data[1]. 
    "<br> State : " .$data[2] . "<br><br>";
} 

?>
<span style="padding: 5000;"></span>