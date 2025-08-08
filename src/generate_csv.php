<?php
// Input and output file paths
$inputFile = "PassengerManifest_100records_31July.csv"; // Your original file
$outputFile = "PassengerManifest_5000.csv";

// Read first line (headers) from original file
$fp_in = fopen($inputFile, "r");
$headers = fgetcsv($fp_in);
fclose($fp_in);

// Open new file for writing
$fp_out = fopen($outputFile, "w");
fputcsv($fp_out, $headers);

// Functions for generating fake data
function randomDate($start, $end)
{
    $min = strtotime($start);
    $max = strtotime($end);
    return date("Y-m-d", rand($min, $max));
}

function randomPhone()
{
    return rand(100, 999) . "-" . rand(100, 999) . "-" . rand(1000, 9999);
}

function randomPassport()
{
    $letters = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 2);
    return $letters . rand(10000000, 99999999);
}

$firstNames = ["John", "Jane", "Michael", "Emily", "David", "Sarah", "Chris", "Laura", "Daniel", "Emma"];
$lastNames = ["Smith", "Johnson", "Williams", "Brown", "Jones", "Garcia", "Miller", "Davis", "Wilson", "Moore"];
$countries = ["USA", "Germany", "France", "Australia", "India", "Japan", "Brazil", "Canada", "UK", "Italy"];
$specialNeeds = ["None", "Wheelchair", "Visual Assistance", "Hearing Assistance"];
$yesNo = ["Yes", "No"];

// Generate 5000 records
for ($i = 1; $i <= 5000; $i++) {
    $row = [
        $lastNames[array_rand($lastNames)], // Last Name
        $firstNames[array_rand($firstNames)], // First Name
        $firstNames[array_rand($firstNames)], // Middle Name
        rand(0, 1) ? "M" : "F", // Gender
        randomDate("1950-01-01", "2005-12-31"), // Date of Birth
        $countries[array_rand($countries)], // Nationality
        randomPassport(), // Passport Number
        randomDate("2025-01-01", "2035-12-31"), // Passport Expiry
        rand(1, 60) . chr(rand(65, 70)), // Seat
        $specialNeeds[array_rand($specialNeeds)], // Special Needs
        randomPhone(), // Contact Phone
        strtolower($firstNames[array_rand($firstNames)]) . "@example.com", // Contact Email
        $yesNo[array_rand($yesNo)] // Transit Passenger
    ];
    fputcsv($fp_out, $row);
}

fclose($fp_out);

echo "CSV with 5000 records created: $outputFile\n";
