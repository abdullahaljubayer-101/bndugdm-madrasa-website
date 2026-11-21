<?php
include("./session.php");
include("../DB.php");

if (isset($_POST["basic_info"])) {
  echo '<script>window.top.location="http://admin.bndugdm.edu.bd/basic_info.php"</script>';
}
if (isset($_POST["notice"])) {
  echo '<script>window.top.location="http://admin.bndugdm.edu.bd/notice.php"</script>';
}
if (isset($_POST["student"])) {
  echo '<script>window.top.location="http://admin.bndugdm.edu.bd/student.php"</script>';
}
if (isset($_POST["administration"])) {
  echo '<script>window.top.location="http://admin.bndugdm.edu.bd/administration.php"</script>';
}
if (isset($_POST["routine"])) {
  echo '<script>window.top.location="http://admin.bndugdm.edu.bd/routine.php"</script>';
}
if (isset($_POST["result"])) {
  echo '<script>window.top.location="http://admin.bndugdm.edu.bd/result.php"</script>';
}
if (isset($_POST["admission"])) {
  echo '<script>window.top.location="http://admin.bndugdm.edu.bd/admission.php"</script>';
}
if (isset($_POST["gallery"])) {
  echo '<script>window.top.location="http://admin.bndugdm.edu.bd/gallery.php"</script>';
}
if (isset($_POST["logout"])) {
  session_destroy();
  echo '<script>window.top.location="http://admin.bndugdm.edu.bd/"</script>';
}

if (isset($_POST["gallery_upload"])) {
  $title = $_POST["gallery_title"];
  $image = addslashes(file_get_contents($_FILES["gallery_file"]["tmp_name"]));

  $sql = "INSERT INTO `gallery`(`title`, `image`) VALUES ('$title', '$image')";
  mysqli_query($connection, $sql);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous" />
  <link rel="shortcut icon" href="../res/icon/admin.ico" />
  <style>
    .box_continer {
      height: 47rem;
      border: 1px solid black;
    }

    .text_title {
      border-bottom: 2px solid gray;
    }
  </style>
  <title>নোটিশ</title>
</head>

<body>
  <div class="d-flex" style="height: 100vh">
    <!-- side navbar -->
    <div class="border border-5 border-secondary border-top-0 border-start-0 border-bottom-0" style="width: 200px">
      <form action="" method="post">
        <div class="d-flex flex-column justify-content-center m-2">
          <a href="./dashboard.php" class="link-underline link-underline-opacity-0">
            <p class="text-secondary text-center fw-bold fs-3 m-2">
              Dashboard
            </p>
          </a>
          <input type="submit" name="basic_info" value="প্রাথমিক তথ্য" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="notice" value="নোটিশ" class="btn btn-outline-secondary m-2 " />
          <input type="submit" name="student" value="শিক্ষার্থীদের তথ্য" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="administration" value="প্রশাসন" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="routine" value="রুটিন" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="result" value="রেজাল্ট" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="admission" value="ভর্তির তথ্য" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="gallery" value="গ্যালারী" class="btn btn-outline-secondary m-2 active" />
          <input type="submit" name="logout" value="Log Out" class="btn btn-outline-secondary m-2" />
        </div>
      </form>
    </div>

    <!-- container -->
    <div class="container w-100">
      <div class="row">
        <!-- গ্যালারী-->
        <div class="col-4 box_continer">
          <p class="h5 m-1 text-center text_title">গ্যালারী ছবি আপলোড</p>
          <form action="" method="post" enctype="multipart/form-data">
            <label for="gallery" class="form-label p-0 m-0 mt-1">গ্যালারী ছবি শিরোনাম:</label>
            <textarea name="gallery_title" class="form-control form-control-sm" id="gallery" type="text" required style="height: 150px; resize: none"></textarea>

            <label for="gallery" class="form-label p-0 m-0 mt-1">গ্যালারী ছবি আপলোড:</label>
            <input name="gallery_file" class="form-control form-control-sm mt-2" id="gallery" type="file" />

            <input type="submit" name="gallery_upload" value="Upload" class="btn btn-secondary btn-sm mt-2" />
          </form>
        </div>

        <!-- নোটিশ বোর্ড -->
        <div class="col-4 box_continer">

        </div>

        <!-- অনুষ্ঠান -->
        <div class="col-4 box_continer">

        </div>
      </div>
    </div>
  </div>

  <script>
    if (window.history.replaceState) {
      window.history.replaceState(null, null, window.location.href);
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
</body>

</html>