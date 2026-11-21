<?php
session_start();

include("../DB.php");

if (isset($_POST["submit"])) {
  $phone_number = $_POST["phone_number"];
  $password = $_POST["password"];

  $sql = "SELECT * FROM `admin` WHERE `phone_number` = '$phone_number' AND `password` = '$password'";
  $result = mysqli_query($connection, $sql);
  $row = mysqli_num_rows($result);
  if ($row == 1) {
    // session
    $_SESSION["session"] = 3;
    echo '<script>window.top.location="http://admin.bndugdm.edu.bd/dashboard.php"</script>';
  } else {
    echo "
    <div class='d-flex justify-content-center'>
      <div class='alert alert-danger alert-dismissible fade show m-2' role='alert' >
        Email or Password is <strong>Incorrect</strong>. Please try again
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close' ></button>
      </div>
    </div>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous" />
  <link rel="shortcut icon" href="../res/icon/admin.ico" />
  <title>Admin</title>
</head>

<body>
  <div class="container d-flex justify-content-center p-5">
    <form action="" method="post">
      <div class="d-flex flex-column justify-content-center p-5 border border-primary rounded">
        <label for="phone_number">Phone Number</label>
        <input type="text" name="phone_number" id="phone_number" class="form-control" placeholder="phone number" required />
        <br />
        <label for="password">Password</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="password" required />
        <br>
        <input type="submit" name="submit" value="Log In" class="btn btn-primary" required />
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
</body>

</html>