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

// routine push
if (isset($_POST["01"])) {
  $file = $_FILES["01_file"];

  $attachment_type_routine = $file["type"];
  $attachment_name_routine = $file["name"];
  $attachment_routine = addslashes(file_get_contents($file["tmp_name"]));

  $sql = "UPDATE `student_count` SET `attachment_type_routine`='$attachment_type_routine',`attachment_name_routine`='$attachment_name_routine',`attachment_routine`='$attachment_routine' WHERE `class` = '01'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["02"])) {
  $file = $_FILES["02_file"];

  $attachment_type_routine = $file["type"];
  $attachment_name_routine = $file["name"];
  $attachment_routine = addslashes(file_get_contents($file["tmp_name"]));

  $sql = "UPDATE `student_count` SET `attachment_type_routine`='$attachment_type_routine',`attachment_name_routine`='$attachment_name_routine',`attachment_routine`='$attachment_routine' WHERE `class` = '02'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["03"])) {
  $file = $_FILES["03_file"];

  $attachment_type_routine = $file["type"];
  $attachment_name_routine = $file["name"];
  $attachment_routine = addslashes(file_get_contents($file["tmp_name"]));

  $sql = "UPDATE `student_count` SET `attachment_type_routine`='$attachment_type_routine',`attachment_name_routine`='$attachment_name_routine',`attachment_routine`='$attachment_routine' WHERE `class` = '03'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["04"])) {
  $file = $_FILES["04_file"];

  $attachment_type_routine = $file["type"];
  $attachment_name_routine = $file["name"];
  $attachment_routine = addslashes(file_get_contents($file["tmp_name"]));

  $sql = "UPDATE `student_count` SET `attachment_type_routine`='$attachment_type_routine',`attachment_name_routine`='$attachment_name_routine',`attachment_routine`='$attachment_routine' WHERE `class` = '04'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["05"])) {
  $file = $_FILES["05_file"];

  $attachment_type_routine = $file["type"];
  $attachment_name_routine = $file["name"];
  $attachment_routine = addslashes(file_get_contents($file["tmp_name"]));

  $sql = "UPDATE `student_count` SET `attachment_type_routine`='$attachment_type_routine',`attachment_name_routine`='$attachment_name_routine',`attachment_routine`='$attachment_routine' WHERE `class` = '05'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["06"])) {
  $file = $_FILES["06_file"];

  $attachment_type_routine = $file["type"];
  $attachment_name_routine = $file["name"];
  $attachment_routine = addslashes(file_get_contents($file["tmp_name"]));

  $sql = "UPDATE `student_count` SET `attachment_type_routine`='$attachment_type_routine',`attachment_name_routine`='$attachment_name_routine',`attachment_routine`='$attachment_routine' WHERE `class` = '06'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["07"])) {
  $file = $_FILES["07_file"];

  $attachment_type_routine = $file["type"];
  $attachment_name_routine = $file["name"];
  $attachment_routine = addslashes(file_get_contents($file["tmp_name"]));

  $sql = "UPDATE `student_count` SET `attachment_type_routine`='$attachment_type_routine',`attachment_name_routine`='$attachment_name_routine',`attachment_routine`='$attachment_routine' WHERE `class` = '07'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["08"])) {
  $file = $_FILES["08_file"];

  $attachment_type_routine = $file["type"];
  $attachment_name_routine = $file["name"];
  $attachment_routine = addslashes(file_get_contents($file["tmp_name"]));

  $sql = "UPDATE `student_count` SET `attachment_type_routine`='$attachment_type_routine',`attachment_name_routine`='$attachment_name_routine',`attachment_routine`='$attachment_routine' WHERE `class` = '08'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["09"])) {
  $file = $_FILES["09_file"];

  $attachment_type_routine = $file["type"];
  $attachment_name_routine = $file["name"];
  $attachment_routine = addslashes(file_get_contents($file["tmp_name"]));

  $sql = "UPDATE `student_count` SET `attachment_type_routine`='$attachment_type_routine',`attachment_name_routine`='$attachment_name_routine',`attachment_routine`='$attachment_routine' WHERE `class` = '09'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["10"])) {
  $file = $_FILES["10_file"];

  $attachment_type_routine = $file["type"];
  $attachment_name_routine = $file["name"];
  $attachment_routine = addslashes(file_get_contents($file["tmp_name"]));

  $sql = "UPDATE `student_count` SET `attachment_type_routine`='$attachment_type_routine',`attachment_name_routine`='$attachment_name_routine',`attachment_routine`='$attachment_routine' WHERE `class` = '10'";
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
  <title>শিক্ষার্থীদের তথ্য</title>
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
          <input type="submit" name="notice" value="নোটিশ" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="student" value="শিক্ষার্থীদের তথ্য" class="btn btn-outline-secondary m-2 " />
          <input type="submit" name="administration" value="প্রশাসন" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="routine" value="রুটিন" class="btn btn-outline-secondary m-2 active" />
          <input type="submit" name="result" value="রেজাল্ট" class="btn btn-outline-secondary m-2 " />
          <input type="submit" name="admission" value="ভর্তির তথ্য" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="gallery" value="গ্যালারী" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="logout" value="Log Out" class="btn btn-outline-secondary m-2" />
        </div>
      </form>
    </div>

    <!-- container -->
    <div class="container w-100">
      <div class="row">
        <div class="col-4 box_continer">
          <form action="" method="post" enctype="multipart/form-data">
            <!-- 01 -->
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">প্রথম শ্রেণি রুটিন আপলোড</p>
              <div class="row">
                <div class="col-8">
                  <input name="01_file" class="form-control form-control-sm" id="01_file" type="file" />
                </div>

                <div class="col-4">
                  <input type="submit" name="01" value="Upload" class="btn btn-secondary btn-sm" />
                </div>
              </div>
            </div>

            <!-- 02 -->
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">দ্বিতীয় শ্রেণি রুটিন আপলোড</p>
              <div class="row">
                <div class="col-8">
                  <input name="02_file" class="form-control form-control-sm" id="02_file" type="file" />
                </div>

                <div class="col-4">
                  <input type="submit" name="02" value="Upload" class="btn btn-secondary btn-sm" />
                </div>
              </div>
            </div>

            <!-- 03 -->
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">তৃতীয় শ্রেণি রুটিন আপলোড</p>
              <div class="row">
                <div class="col-8">
                  <input name="03_file" class="form-control form-control-sm" id="03_file" type="file" />
                </div>

                <div class="col-4">
                  <input type="submit" name="03" value="Upload" class="btn btn-secondary btn-sm" />
                </div>
              </div>
            </div>

            <!-- 04 -->
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">চতুর্থ শ্রেণি রুটিন আপলোড</p>
              <div class="row">
                <div class="col-8">
                  <input name="04_file" class="form-control form-control-sm" id="04_file" type="file" />
                </div>

                <div class="col-4">
                  <input type="submit" name="04" value="Upload" class="btn btn-secondary btn-sm" />
                </div>
              </div>
            </div>

            <!-- 05 -->
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">পঞ্চম শ্রেণি রুটিন আপলোড</p>
              <div class="row">
                <div class="col-8">
                  <input name="05_file" class="form-control form-control-sm" id="05_file" type="file" />
                </div>

                <div class="col-4">
                  <input type="submit" name="05" value="Upload" class="btn btn-secondary btn-sm" />
                </div>
              </div>
            </div>
          </form>
        </div>

        <div class="col-4 box_continer">
          <form action="" method="post" enctype="multipart/form-data">
            <!-- 06 -->
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">ষষ্ঠ শ্রেণি রুটিন আপলোড</p>
              <div class="row">
                <div class="col-8">
                  <input name="06_file" class="form-control form-control-sm" id="06_file" type="file" />
                </div>

                <div class="col-4">
                  <input type="submit" name="06" value="Upload" class="btn btn-secondary btn-sm" />
                </div>
              </div>
            </div>

            <!-- 07 -->
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">সপ্তম শ্রেণি রুটিন আপলোড</p>
              <div class="row">
                <div class="col-8">
                  <input name="07_file" class="form-control form-control-sm" id="07_file" type="file" />
                </div>

                <div class="col-4">
                  <input type="submit" name="07" value="Upload" class="btn btn-secondary btn-sm" />
                </div>
              </div>
            </div>

            <!-- 08 -->
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">অষ্টম শ্রেণি রুটিন আপলোড</p>
              <div class="row">
                <div class="col-8">
                  <input name="08_file" class="form-control form-control-sm" id="08_file" type="file" />
                </div>

                <div class="col-4">
                  <input type="submit" name="08" value="Upload" class="btn btn-secondary btn-sm" />
                </div>
              </div>
            </div>

            <!-- 09 -->
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">নবম শ্রেণি রুটিন আপলোড</p>
              <div class="row">
                <div class="col-8">
                  <input name="09_file" class="form-control form-control-sm" id="09_file" type="file" />
                </div>

                <div class="col-4">
                  <input type="submit" name="09" value="Upload" class="btn btn-secondary btn-sm" />
                </div>
              </div>
            </div>

            <!-- 10 -->
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">দশম শ্রেণি রুটিন আপলোড</p>
              <div class="row">
                <div class="col-8">
                  <input name="10_file" class="form-control form-control-sm" id="10_file" type="file" />
                </div>

                <div class="col-4">
                  <input type="submit" name="10" value="Upload" class="btn btn-secondary btn-sm" />
                </div>
              </div>
            </div>
          </form>
        </div>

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