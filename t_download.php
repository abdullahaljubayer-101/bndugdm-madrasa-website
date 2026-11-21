<?php
include("./DB.php");

$sql = "SELECT * FROM `primary_gallery`";
$r = mysqli_query($connection, $sql);
$row = mysqli_fetch_assoc($r);

echo '
    <img src="data:image/jpeg;base64,' . base64_encode($row["image"]) . '" height="200px" width="200px">
  ';

echo '
  <a href="data:application/pdf;base64,' . base64_encode($row["image"]) . '" download="hello">click</a>
';

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
</body>

</html>