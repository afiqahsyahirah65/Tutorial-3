<?php

echo "<h3>My BMI</h3>";
function checkBMI($weight, $height){
    $bmi = $weight / ($height * $height);
    return $bmi;
}

function bmiDesc($bmi){
    if ($bmi < 18.5){
        return "Kurang berat badan (Underweight)";
    } elseif ($bmi >= 18.5 && $bmi <= 22.9){
        return "Berat badan normal / Ideal";
    } elseif ( $bmi >= 23.0 && $bmi <= 27.4){
        return "Berlebihan berat badan (Overweight)";
    } else {
        return "obesiti (Obese)";
    }
}

$result = checkBMI(50, 1.63);
echo "My BMI is: " . number_format($result, 2);
echo "<br>My BMI status is: ". bmiDesc($result);


echo "<hr><h3>Built In Function</h3>";

echo "Strlen <br>";
$password = " PASSWAORD ";
$checkPassword = strlen($password);
$cleanPassword = trim($password);

echo $checkPassword;
echo "<br>";
echo strlen($cleanPassword);

if ($checkPassword >= 8){
    echo "<br>Pendaftaran Dibenarkan";
} else {
    echo "<br>Password kurang dari 8 karakter";
}

echo "<br>";
echo strtolower($password);

?>