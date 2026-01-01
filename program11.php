<!DOCTYPE html>
<html>
<head>
<title>Calculator</title>
</head>
<body>
<?php
$firstnumber = $_POST['firstnumber'];
$secondnumber = $_POST['secondnumber'];
$operator = $_POST['operator'];
$CalculatorResult = '';

if (is_numeric($firstnumber) && is_numeric($secondnumber)) { switch ($operator) {
case 'sum':
$CalculatorResult = $firstnumber + $secondnumber; break;
case 'subtraction':
$CalculatorResult = $firstnumber - $secondnumber; break;
case 'multiplication':
$CalculatorResult = $firstnumber * $secondnumber; break;
case 'division':
$CalculatorResult = $firstnumber / $secondnumber; break;
}
}
?>
 
<h1>CALCULATOR</h1>
<form method="post">
<p>
<input type="number" name="firstnumber" id="firstname" required="required" value="<?php echo $firstnumber; ?>" />
<b> First Number</b>
</p>
<p>
<input type="number" name="secondnumber" id="secondname" required="required" value="<?php echo $secondnumber; ?>" />
<b> Second Number</b>
</p>
<p>
<input readonly="readonly" name="CalculatorResult" value="<?php echo
$CalculatorResult; ?>" />
<b> Calculator Result</b>
</p>
<input type="submit" name="operator" value="sum" />
<input type="submit" name="operator" value="subtraction" />
<input type="submit" name="operator" value="multiplication" />
<input type="submit" name="operator" value="division" />
</form>
</body>
</html>
