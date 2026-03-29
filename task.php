<?php

// Indexed Array
$indexed = array(125, "Dreams", "Glass", 30, 25, 1, "Globe");

// Associative Array
$associative = array(
    "0" => "Couch",
    "Ice" => "India",
    "6" => "Box",
    "Trip" => "Range"
);

// 1. Print both arrays entirely
echo "<h3>Indexed Array:</h3>";
print_r($indexed);

echo "<h3>Associative Array:</h3>";
print_r($associative);

// 2. Combine both arrays
$combined = array_merge($indexed, $associative);

echo "<h3>Combined Array:</h3>";
print_r($combined);

// 3. Get the 3rd value from indexed array (index starts from 0)
echo "<h3>3rd Value from Indexed Array:</h3>";
echo $indexed[2];  // Glass

// 4. Get value for key 'Ice'
echo "<h3>Value for key 'Ice':</h3>";
echo $associative["Ice"];  // India

?>