<?php
include("./DB.php");

if (isset($_POST["upload"])) {
  $image = addslashes(file_get_contents($_FILES["image"]["tmp_name"]));

  $sql = "INSERT INTO `test`(`image`) VALUES ('$image')";

  mysqli_query($connection, $sql);
}

if (isset($_POST["download"])) {
  $sql = "SELECT * FROM `test`";
  $r = mysqli_query($connection, $sql);

  while ($row = mysqli_fetch_assoc($r)) {
    echo '
    <img src="data:image/jpeg;base64,' . base64_encode($row["image"]) . '" height="200px" width="200px">
    ';
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document</title>
</head>

<body>

  <form action="" method="post" enctype="multipart/form-data">
    <input type="file" name="image" /> <br />
    <input type="submit" name="upload" value="Upload" /> <br />
    <input type="submit" name="download" value="Download" />
  </form>
</body>

</html>