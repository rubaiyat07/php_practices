<?php
// Create an associative array with country names as keys and capital names as values
$countries = [
    "India" => "New Delhi",
    "USA" => "Washington, D.C.",
    "Japan" => "Tokyo",
    "Australia" => "Canberra",
    "Germany" => "Berlin"
];

// Sort the array by country name (keys)
ksort($countries);

// Print the sorted array
foreach ($countries as $country => $capital) 
{
    echo "The capital of $country is ".$capital.".<br>";
}


?>
