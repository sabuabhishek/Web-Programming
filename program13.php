<html>
<body>
<form method="post">
<table align="center">
<font color="deeppink"><h1><u>Read The File</u></h1></font>
<tr>
<td><b>Enter Your File Name&nbsp;;</b></td>
<td><input type="text" name="file"></td>
</tr>
<tr>
<td><b>Choose File Extension:</b></td>
<td>
<select name="ext">
<option>.txt</option>
<option>.doc</option>
<option>.pdf</option>
</select>
</td>
</tr>
<tr>
<td><b>Content Of The File:</b></td>
<td><textarea rows="10" cols="16" name="data"><?php echo htmlspecialchars(@$contents);?></textarea></td>
</tr>
<tr colspan="2" align="center">
<td>
<input type="submit" value="DISPLAY" name="disp">
</td>
</tr>
 
</table>
</form>
</body>
</html>

<?php if(isset($_POST['disp'])) {
$f = $_POST['file'];
$ext = $_POST['ext'];
$data = $_POST['data'];
$file = $f . $ext;

if (preg_match("/^[a-zA-Z0-9._-]+$/", $f)) { if (file_exists($file)) {
$fo = fopen($file, "r");
$contents = fread($fo, filesize($file)); fclose($fo);
} else {
echo '<font color="deeppink" face="arial black"><center>File Not Exists</center></font>';
}
} else {
echo '<font color="deeppink" face="arial black"><center>Invalid File Name</center></font>';
}
}
?>
