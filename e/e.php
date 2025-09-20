<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Phimchan Sansom</title>
</head>

<body>
<center>
<h1>พิมพ์จันทร์ แสนโสม (พิมมี่)</h1>
<hr>

<form method="post" action="">
กรอกข้อมูล<input type="text" name="a" autofocus>
<input type="submit" name="Submit" value="OK">
</form>
<hr>

<?php
if (isset($_POST['Submit'])){
	$a = $_POST['a'];
	if ($a =="dog" or $a =="หมา" or $a =="สุนัข") {
	echo "<img src='1.jpg'width='540'>";
	}
	if ($a =="cat" or $a =="แมว") {
	echo "<img src='2.jfif'width='540'>";
	}
	if ($a =="tiger" or $a =="เสีย" or $a =="เสือ") {
	echo "<img src='3.jfif'width='540'>";
	}
}
?>

</body>
</html>