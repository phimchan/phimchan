<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Phimchan Sansom</title>
</head>

<body>
<h1>พิมพ์จันทร์ แสนโสม (พิมมี่)</h1>

<form method="post" action="">
กรอกข้อมูล<input type="text" name="a" autofocus>
<input type="submit" name="Submit" value="OK">
</form>

<?php
if (isset($_POST['Submit'])){
	$gender = $_POST['a'];
	if ($gender == 1 ){
		echo "เพศชาย";
	}
	elseif ($gender == 2 ){
		echo "เพศหญิง";
	}
	else {
		echo "กรอกข้อมูลไม่ถูกต้อง";
	}
}
?>
</body>
</html>