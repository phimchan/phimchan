<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Phimchan Sansom</title>
</head>

<body>
<center>
<h1>พิมพ์จันทร์ แสนโสม (พิมมี่)-- do while</h1>
<hr>

<form method="post" action="">
กรอกข้อมูล<input type="text" name="a" autofocus>
<input type="submit" name="Submit" value="OK">
</form>
<hr>

<?php
$a=1;
do {
echo $a."PIMMY<br>" ;
echo "<img src='1.jpg' width='100'><hr>";
$a++;
} while ($a<=10);
?>

</body>
</html>