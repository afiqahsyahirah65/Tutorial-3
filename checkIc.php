<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Details Based on NRIC Number</title>
</head>
<body>
    
<?php
function extractIC($nric)
{
    // Validate make sure user enter 12 character of IC number
    // strlen - check size string, bilangan karakter

    if (strlen($nric) != 12){
        return "Invalid IC Format, Please enter 12 Character Only";
    }
    /*
    12-digit structure of NRIC (YYMMDD-PB-###G):
    Digits 1-6: Date of Birth (Year, Month, Day).
    Digits 7-8: Place of Birth (State Code).
    Digit 12: Gender (Odd = Male, Even = Female).
    */
    
    // Extract Data
    // 070506110244
    $year = substr($nric,0,2); // 07
    $month = substr($nric,2,2); // 05
    $day = substr($nric,4,2); // 06

    // Check Gender
    $lastDigit = substr($nric, -1);
    $gender = ($lastDigit % 2 != 0)? "Male" : "Female";

    // Convert Tahun
    $dob_year = ($year > 26)? "19" . $year : "20" . $year;
    $currentYear = date("Y");
    $age = $currentYear - $dob_year;
    //echo $currentYear - $year;

    // Place of Birth
    $kod_negeri = substr($nric,6,2);

    if (in_array($kod_negeri, ['01', '21', '22', '23', '24'])) {
        $negeri = "Johor";
    } elseif (in_array($kod_negeri, ['11', '45', '46'])) {
        $negeri = "Terengganu";
    } elseif (in_array($kod_negeri, ['03', '28', '29'])) {
        $negeri = "Kelantan";
    } else {
        $negeri = "unknown";
    }

    return "
    <strong>IC Number: </strong> $nric <br>
    <strong>Date of Birth: </strong> $day - $month - $dob_year <br>
    <strong>Gender: </strong> $gender <br>
    <strong>Age: </strong> $age <br>
    <strong>Place of Birth: </strong> $negeri <br>
    ";

    /*
    echo "Year: " . $year . "<br>";
    echo "Month : " . $month . "<br>";
    echo "Day : " . $day . "<br>";
    echo "Gender : " . $gender . "<br>";
    echo "Age : " . $age . "<br>";
    echo "Place of Birth : " . $negeri . "<br>";
    */

}

echo extractIc ("070506110244");
echo date ("D/M/Y");

?>

</body>
</html>