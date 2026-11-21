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

// student count push
if (isset($_POST["01"])) {
  $boys = $_POST["01_boys"];
  $girls = $_POST["01_girls"];
  $sql = "UPDATE `student_count` SET `boys`='$boys', `girls`='$girls' WHERE `class` = '01'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["02"])) {
  $boys = $_POST["02_boys"];
  $girls = $_POST["02_girls"];
  $sql = "UPDATE `student_count` SET `boys`='$boys', `girls`='$girls' WHERE `class` = '02'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["03"])) {
  $boys = $_POST["03_boys"];
  $girls = $_POST["03_girls"];
  $sql = "UPDATE `student_count` SET `boys`='$boys', `girls`='$girls' WHERE `class` = '03'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["04"])) {
  $boys = $_POST["04_boys"];
  $girls = $_POST["04_girls"];
  $sql = "UPDATE `student_count` SET `boys`='$boys', `girls`='$girls' WHERE `class` = '04'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["05"])) {
  $boys = $_POST["05_boys"];
  $girls = $_POST["05_girls"];
  $sql = "UPDATE `student_count` SET `boys`='$boys', `girls`='$girls' WHERE `class` = '05'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["06"])) {
  $boys = $_POST["06_boys"];
  $girls = $_POST["06_girls"];
  $sql = "UPDATE `student_count` SET `boys`='$boys', `girls`='$girls' WHERE `class` = '06'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["07"])) {
  $boys = $_POST["07_boys"];
  $girls = $_POST["07_girls"];
  $sql = "UPDATE `student_count` SET `boys`='$boys', `girls`='$girls' WHERE `class` = '07'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["08"])) {
  $boys = $_POST["08_boys"];
  $girls = $_POST["08_girls"];
  $sql = "UPDATE `student_count` SET `boys`='$boys', `girls`='$girls' WHERE `class` = '08'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["09"])) {
  $boys = $_POST["09_boys"];
  $girls = $_POST["09_girls"];
  $sql = "UPDATE `student_count` SET `boys`='$boys', `girls`='$girls' WHERE `class` = '09'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["10"])) {
  $boys = $_POST["10_boys"];
  $girls = $_POST["10_girls"];
  $sql = "UPDATE `student_count` SET `boys`='$boys', `girls`='$girls' WHERE `class` = '10'";
  mysqli_query($connection, $sql);
}

// student count pull
$sql = "SELECT * FROM `student_count`";
$student_count = mysqli_query($connection, $sql);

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
          <input type="submit" name="student" value="শিক্ষার্থীদের তথ্য" class="btn btn-outline-secondary m-2 active" />
          <input type="submit" name="administration" value="প্রশাসন" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="routine" value="রুটিন" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="result" value="রেজাল্ট" class="btn btn-outline-secondary m-2" />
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
            <?php
            $row = mysqli_fetch_assoc($student_count);
            ?>
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">প্রথম শ্রেণি ছাত্র-ছাত্রী সংখ্যা</p>
              <div class="row">
                <div class="col-4">
                  <label for="01_boys" class="form-label p-0 m-0">ছাত্র:</label>
                  <input name="01_boys" class="form-control form-control-sm" id="01_boys" type="text" value="<?php echo $row["boys"] ?>" />
                </div>

                <div class="col-4">
                  <label for="01_girls" class="form-label p-0 m-0">ছাত্রী:</label>
                  <input name="01_girls" class="form-control form-control-sm" id="01_girls" type="text" value="<?php echo $row["girls"] ?>" />
                </div>

                <div class="col-4">
                  <input type="submit" name="01" value="Update" class="btn btn-secondary btn-sm mt-4" />
                </div>
              </div>
            </div>

            <!-- 02 -->
            <?php
            $row = mysqli_fetch_assoc($student_count);
            ?>
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">দ্বিতীয় শ্রেণি ছাত্র-ছাত্রী সংখ্যা</p>
              <div class="row">
                <div class="col-4">
                  <label for="02_boys" class="form-label p-0 m-0">ছাত্র:</label>
                  <input name="02_boys" class="form-control form-control-sm" id="02_boys" type="text" value="<?php echo $row["boys"] ?>" />
                </div>

                <div class="col-4">
                  <label for="02_girls" class="form-label p-0 m-0">ছাত্রী:</label>
                  <input name="02_girls" class="form-control form-control-sm" id="02_girls" type="text" value="<?php echo $row["girls"] ?>" />
                </div>

                <div class="col-4">
                  <input type="submit" name="02" value="Update" class="btn btn-secondary btn-sm mt-4" />
                </div>
              </div>
            </div>

            <!-- 03 -->
            <?php
            $row = mysqli_fetch_assoc($student_count);
            ?>
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">তৃতীয় শ্রেণি ছাত্র-ছাত্রী সংখ্যা</p>
              <div class="row">
                <div class="col-4">
                  <label for="03_boys" class="form-label p-0 m-0">ছাত্র:</label>
                  <input name="03_boys" class="form-control form-control-sm" id="03_boys" type="text" value="<?php echo $row["boys"] ?>" />
                </div>

                <div class="col-4">
                  <label for="03_girls" class="form-label p-0 m-0">ছাত্রী:</label>
                  <input name="03_girls" class="form-control form-control-sm" id="03_girls" type="text" value="<?php echo $row["girls"] ?>" />
                </div>

                <div class="col-4">
                  <input type="submit" name="03" value="Update" class="btn btn-secondary btn-sm mt-4" />
                </div>
              </div>
            </div>

            <!-- 04 -->
            <?php
            $row = mysqli_fetch_assoc($student_count);
            ?>
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">চতুর্থ শ্রেণি ছাত্র-ছাত্রী সংখ্যা</p>
              <div class="row">
                <div class="col-4">
                  <label for="04_boys" class="form-label p-0 m-0">ছাত্র:</label>
                  <input name="04_boys" class="form-control form-control-sm" id="04_boys" type="text" value="<?php echo $row["boys"] ?>" />
                </div>

                <div class="col-4">
                  <label for="04_girls" class="form-label p-0 m-0">ছাত্রী:</label>
                  <input name="04_girls" class="form-control form-control-sm" id="04_girls" type="text" value="<?php echo $row["girls"] ?>" />
                </div>

                <div class="col-4">
                  <input type="submit" name="04" value="Update" class="btn btn-secondary btn-sm mt-4" />
                </div>
              </div>
            </div>

            <!-- 05 -->
            <?php
            $row = mysqli_fetch_assoc($student_count);
            ?>
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">পঞ্চম শ্রেণি ছাত্র-ছাত্রী সংখ্যা</p>
              <div class="row">
                <div class="col-4">
                  <label for="05_boys" class="form-label p-0 m-0">ছাত্র:</label>
                  <input name="05_boys" class="form-control form-control-sm" id="05_boys" type="text" value="<?php echo $row["boys"] ?>" />
                </div>

                <div class="col-4">
                  <label for="05_girls" class="form-label p-0 m-0">ছাত্রী:</label>
                  <input name="05_girls" class="form-control form-control-sm" id="05_girls" type="text" value="<?php echo $row["girls"] ?>" />
                </div>

                <div class="col-4">
                  <input type="submit" name="05" value="Update" class="btn btn-secondary btn-sm mt-4" />
                </div>
              </div>
            </div>
          </form>
        </div>

        <div class="col-4 box_continer">
          <form action="" method="post" enctype="multipart/form-data">
            <!-- 06 -->
            <?php
            $row = mysqli_fetch_assoc($student_count);
            ?>
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">ষষ্ঠ শ্রেণি ছাত্র-ছাত্রী সংখ্যা</p>
              <div class="row">
                <div class="col-4">
                  <label for="06_boys" class="form-label p-0 m-0">ছাত্র:</label>
                  <input name="06_boys" class="form-control form-control-sm" id="06_boys" type="text" value="<?php echo $row["boys"] ?>" />
                </div>

                <div class="col-4">
                  <label for="06_girls" class="form-label p-0 m-0">ছাত্রী:</label>
                  <input name="06_girls" class="form-control form-control-sm" id="06_girls" type="text" value="<?php echo $row["girls"] ?>" />
                </div>

                <div class="col-4">
                  <input type="submit" name="06" value="Update" class="btn btn-secondary btn-sm mt-4" />
                </div>
              </div>
            </div>

            <!-- 07 -->
            <?php
            $row = mysqli_fetch_assoc($student_count);
            ?>
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">সপ্তম শ্রেণি ছাত্র-ছাত্রী সংখ্যা</p>
              <div class="row">
                <div class="col-4">
                  <label for="07_boys" class="form-label p-0 m-0">ছাত্র:</label>
                  <input name="07_boys" class="form-control form-control-sm" id="07_boys" type="text" value="<?php echo $row["boys"] ?>" />
                </div>

                <div class="col-4">
                  <label for="07_girls" class="form-label p-0 m-0">ছাত্রী:</label>
                  <input name="07_girls" class="form-control form-control-sm" id="07_girls" type="text" value="<?php echo $row["girls"] ?>" />
                </div>

                <div class="col-4">
                  <input type="submit" name="07" value="Update" class="btn btn-secondary btn-sm mt-4" />
                </div>
              </div>
            </div>

            <!-- 08 -->
            <?php
            $row = mysqli_fetch_assoc($student_count);
            ?>
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">অষ্টম শ্রেণি ছাত্র-ছাত্রী সংখ্যা</p>
              <div class="row">
                <div class="col-4">
                  <label for="08_boys" class="form-label p-0 m-0">ছাত্র:</label>
                  <input name="08_boys" class="form-control form-control-sm" id="08_boys" type="text" value="<?php echo $row["boys"] ?>" />
                </div>

                <div class="col-4">
                  <label for="08_girls" class="form-label p-0 m-0">ছাত্রী:</label>
                  <input name="08_girls" class="form-control form-control-sm" id="08_girls" type="text" value="<?php echo $row["girls"] ?>" />
                </div>

                <div class="col-4">
                  <input type="submit" name="08" value="Update" class="btn btn-secondary btn-sm mt-4" />
                </div>
              </div>
            </div>

            <!-- 09 -->
            <?php
            $row = mysqli_fetch_assoc($student_count);
            ?>
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">নবম শ্রেণি ছাত্র-ছাত্রী সংখ্যা</p>
              <div class="row">
                <div class="col-4">
                  <label for="09_boys" class="form-label p-0 m-0">ছাত্র:</label>
                  <input name="09_boys" class="form-control form-control-sm" id="09_boys" type="text" value="<?php echo $row["boys"] ?>" />
                </div>

                <div class="col-4">
                  <label for="09_girls" class="form-label p-0 m-0">ছাত্রী:</label>
                  <input name="09_girls" class="form-control form-control-sm" id="09_girls" type="text" value="<?php echo $row["girls"] ?>" />
                </div>

                <div class="col-4">
                  <input type="submit" name="09" value="Update" class="btn btn-secondary btn-sm mt-4" />
                </div>
              </div>
            </div>

            <!-- 10 -->
            <?php
            $row = mysqli_fetch_assoc($student_count);
            ?>
            <div>
              <p class="h6 m-1 mt-4 text-center text_title">দশম শ্রেণি ছাত্র-ছাত্রী সংখ্যা</p>
              <div class="row">
                <div class="col-4">
                  <label for="10_boys" class="form-label p-0 m-0">ছাত্র:</label>
                  <input name="10_boys" class="form-control form-control-sm" id="10_boys" type="text" value="<?php echo $row["boys"] ?>" />
                </div>

                <div class="col-4">
                  <label for="10_girls" class="form-label p-0 m-0">ছাত্রী:</label>
                  <input name="10_girls" class="form-control form-control-sm" id="10_girls" type="text" value="<?php echo $row["girls"] ?>" />
                </div>

                <div class="col-4">
                  <input type="submit" name="10" value="Update" class="btn btn-secondary btn-sm mt-4" />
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