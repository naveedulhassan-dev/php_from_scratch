<?php

$students = ["Bruce", "Tony", "Bucky", "Peter"];

// 1. count() - Counts array elements
echo "Total Students: " . count($students);
echo "<br>";

// 2. sort() - Sorts array in ascending order
sort($students);
echo "Sorted Array: ";
print_r($students);
echo "<br><br>";

// 3. array_push() - Adds element at the end
array_push($students, "Steve");
print_r($students);
echo "<br><br>";

// 4. array_pop() - Removes last element
array_pop($students);
print_r($students);
echo "<br><br>";

// 5. array_reverse() - Reverses array
$reversed = array_reverse($students);
print_r($reversed);
echo "<br><br>";

// 6. in_array() - Checks if value exists
if (in_array("Tony", $students)) {
    echo "Tony is found!";
} else {
    echo "Tony is not found!";
}

echo "<br><br>";

// 7. array_unique() - Removes duplicate values
$numbers = [10, 20, 10, 30, 20, 40];
print_r(array_unique($numbers));

?>