<!DOCTYPE html>
<html lang="en">
<head>
<title>Array Manipulation</title>
</head>
<body>

<?php
$numbers = [5, 10, 15, 20, 25]; echo "<p>Original Array: ";
for ($i = 0; $i < count($numbers); $i++) { echo $numbers[$i];
if ($i < count($numbers) - 1) { echo ', ';
}
}
echo "</p>";
$numbers[] = 30;
echo "<p>Array after adding 30 to the end: "; for ($i = 0; $i < count($numbers); $i++) {
echo $numbers[$i];
if ($i < count($numbers) - 1) { echo ', ';
}
}
echo "</p>";
$removedElement = array_pop($numbers);
echo "<p>Array after removing the last element ($removedElement): "; for ($i = 0; $i < count($numbers); $i++) {
 
echo $numbers[$i];
if ($i < count($numbers) - 1) { echo ', ';
}
}
echo "</p>";
$searchValue = 15;
$searchResult = in_array($searchValue, $numbers) ? "found" : "not found"; echo "<p>The value $searchValue is $searchResult in the array.</p>"; sort($numbers);
echo "<p>Array after sorting in ascending order: "; for ($i = 0; $i < count($numbers); $i++) {
echo $numbers[$i];
if ($i < count($numbers) - 1) { echo ', ';
}
}
echo "</p>";
$reversedArray = array_reverse($numbers); echo "<p>Array after reversing the order: ";
for ($i = 0; $i < count($reversedArray); $i++) { echo $reversedArray[$i];
if ($i < count($reversedArray) - 1) { echo ', ';
}
}
echo "</p>";
?>
</body>
</html>
