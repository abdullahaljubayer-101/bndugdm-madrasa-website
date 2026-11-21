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

// প্রাথমিক যোগাযোগ & সোশ্যাল মিডিয়া
$sql = "SELECT * FROM `primary_contact`";
$primary_contact = mysqli_query($connection, $sql);

if (isset($_POST["facebook_link"])) {
  $value = $_POST["facebook_link_text"];
  $sql = "UPDATE `primary_contact` SET `value`='$value' WHERE `index_id` = 'facebook_link'";
  mysqli_query($connection, $sql);

  $sql = "SELECT * FROM `primary_contact`";
  $primary_contact = mysqli_query($connection, $sql);
}

if (isset($_POST["linkedin_link"])) {
  $value = $_POST["linkedin_link_text"];
  $sql = "UPDATE `primary_contact` SET `value`='$value' WHERE `index_id` = 'linkedin_link'";
  mysqli_query($connection, $sql);

  $sql = "SELECT * FROM `primary_contact`";
  $primary_contact = mysqli_query($connection, $sql);
}

if (isset($_POST["youtube_link"])) {
  $value = $_POST["youtube_link_text"];
  $sql = "UPDATE `primary_contact` SET `value`='$value' WHERE `index_id` = 'youtube_link'";
  mysqli_query($connection, $sql);

  $sql = "SELECT * FROM `primary_contact`";
  $primary_contact = mysqli_query($connection, $sql);
}

if (isset($_POST["primary_address"])) {
  $value = $_POST["primary_address_text"];
  $sql = "UPDATE `primary_contact` SET `value`='$value' WHERE `index_id` = 'primary_address'";
  mysqli_query($connection, $sql);

  $sql = "SELECT * FROM `primary_contact`";
  $primary_contact = mysqli_query($connection, $sql);
}

if (isset($_POST["primary_email"])) {
  $value = $_POST["primary_email_text"];
  $sql = "UPDATE `primary_contact` SET `value`='$value' WHERE `index_id` = 'primary_email'";
  mysqli_query($connection, $sql);

  $sql = "SELECT * FROM `primary_contact`";
  $primary_contact = mysqli_query($connection, $sql);
}

if (isset($_POST["primary_phone_number_01"])) {
  $value = $_POST["primary_phone_number_01_text"];
  $sql = "UPDATE `primary_contact` SET `value`='$value' WHERE `index_id` = 'primary_phone_number_01'";
  mysqli_query($connection, $sql);

  $sql = "SELECT * FROM `primary_contact`";
  $primary_contact = mysqli_query($connection, $sql);
}

if (isset($_POST["primary_phone_number_02"])) {
  $value = $_POST["primary_phone_number_02_text"];
  $sql = "UPDATE `primary_contact` SET `value`='$value' WHERE `index_id` = 'primary_phone_number_02'";
  mysqli_query($connection, $sql);

  $sql = "SELECT * FROM `primary_contact`";
  $primary_contact = mysqli_query($connection, $sql);
}

// প্রাথমিক গ্যালারি
if (isset($_POST["image_01"])) {
  $image = addslashes(file_get_contents($_FILES["image_01_file"]["tmp_name"]));
  $sql = "UPDATE `primary_gallery` SET `image`='$image' WHERE `index_id` = 'image_01'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["image_02"])) {
  $image = addslashes(file_get_contents($_FILES["image_02_file"]["tmp_name"]));
  $sql = "UPDATE `primary_gallery` SET `image`='$image' WHERE `index_id` = 'image_02'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["image_03"])) {
  $image = addslashes(file_get_contents($_FILES["image_03_file"]["tmp_name"]));
  $sql = "UPDATE `primary_gallery` SET `image`='$image' WHERE `index_id` = 'image_03'";
  mysqli_query($connection, $sql);
}

// বাণী & ইতিহাস
$sql = "SELECT `text` FROM `about_prin_pres_ma`";
$about_prin_pres_ma = mysqli_query($connection, $sql);

// প্রধান শিক্ষকের তথ্য
if (isset($_POST["principal_image"])) {
  $image = addslashes(file_get_contents($_FILES["principal_image_file"]["tmp_name"]));
  $sql = "UPDATE `about_prin_pres_ma` SET `image`='$image' WHERE `index_id` = 'principal'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["principal_text"])) {
  $text = $_POST["principal_text_file"];
  $sql = "UPDATE `about_prin_pres_ma` SET `text`='$text' WHERE `index_id` = 'principal'";
  mysqli_query($connection, $sql);

  $sql = "SELECT `text` FROM `about_prin_pres_ma`";
  $about_prin_pres_ma = mysqli_query($connection, $sql);
}

//সভাপতির তথ্য
if (isset($_POST["president_image"])) {
  $image = addslashes(file_get_contents($_FILES["president_image_file"]["tmp_name"]));
  $sql = "UPDATE `about_prin_pres_ma` SET `image`='$image' WHERE `index_id` = 'president'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["president_text"])) {
  $text = $_POST["president_text_file"];
  $sql = "UPDATE `about_prin_pres_ma` SET `text`='$text' WHERE `index_id` = 'president'";
  mysqli_query($connection, $sql);

  $sql = "SELECT `text` FROM `about_prin_pres_ma`";
  $about_prin_pres_ma = mysqli_query($connection, $sql);
}

// মাদ্রাসার তথ্য
if (isset($_POST["madarsa_image"])) {
  $image = addslashes(file_get_contents($_FILES["madarsa_image_file"]["tmp_name"]));
  $sql = "UPDATE `about_prin_pres_ma` SET `image`='$image' WHERE `index_id` = 'madarsa'";
  mysqli_query($connection, $sql);
}

if (isset($_POST["madarsa_text"])) {
  $text = $_POST["madarsa_text_file"];
  $sql = "UPDATE `about_prin_pres_ma` SET `text`='$text' WHERE `index_id` = 'madarsa'";
  mysqli_query($connection, $sql);

  $sql = "SELECT `text` FROM `about_prin_pres_ma`";
  $about_prin_pres_ma = mysqli_query($connection, $sql);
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
    /* small box */
    .box_small {
      height: 17rem;
      border: 1px solid gray;
    }

    .text_title {
      border-bottom: 2px solid gray;
    }

    .account_list_container {
      border-bottom: 1px solid gray;
    }

    .account_list_info {
      padding: 0;
      margin: 0;
    }

    /* big box */
    .box_big {
      height: 30rem;
      border: 1px solid gray;
    }
  </style>
  <title>প্রাথমিক তথ্য</title>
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
          <input type="submit" name="basic_info" value="প্রাথমিক তথ্য" class="btn btn-outline-secondary m-2 active" />
          <input type="submit" name="notice" value="নোটিশ" class="btn btn-outline-secondary m-2" />
          <input type="submit" name="student" value="শিক্ষার্থীদের তথ্য" class="btn btn-outline-secondary m-2" />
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
      <!-- basic information -->
      <div class="row">
        <!-- সোশ্যাল মিডিয়া -->
        <div class="col-4 box_small">
          <p class="h5 m-1 text-center text_title">সোশ্যাল মিডিয়া</p>
          <form action="" method="post">
            <!-- facebook link-->
            <?php $row = mysqli_fetch_assoc($primary_contact) ?>
            <label for="facebook_link" class="form-label p-0 m-0">মাদ্রাসার Facebook link:</label>
            <div class="row">
              <div class="col-9">
                <input name="facebook_link_text" class="form-control form-control-sm" id="facebook_link" type="text" value="<?php echo $row["value"] ?>" />
              </div>

              <div class="col-3">
                <input type="submit" name="facebook_link" value="Update" class="btn btn-secondary btn-sm" />
              </div>
            </div>

            <!-- linkedin link-->
            <?php $row = mysqli_fetch_assoc($primary_contact) ?>
            <label for="linkedin_link" class="form-label p-0 m-0">মাদ্রাসার Linkedin link:</label>
            <div class="row">
              <div class="col-9">
                <input name="linkedin_link_text" class="form-control form-control-sm" id="facebook_link" type="text" value="<?php echo $row["value"] ?>" />
              </div>

              <div class="col-3">
                <input type="submit" name="linkedin_link" value="Update" class="btn btn-secondary btn-sm" />
              </div>
            </div>

            <!-- youtube link-->
            <?php $row = mysqli_fetch_assoc($primary_contact) ?>
            <label for="youtube_link" class="form-label p-0 m-0">মাদ্রাসার Youtube link:</label>
            <div class="row">
              <div class="col-9">
                <input name="youtube_link_text" class="form-control form-control-sm" id="facebook_link" type="text" value="<?php echo $row["value"] ?>" />
              </div>

              <div class="col-3">
                <input type="submit" name="youtube_link" value="Update" class="btn btn-secondary btn-sm" />
              </div>
            </div>
          </form>
        </div>

        <!-- প্রাথমিক যোগাযোগ -->
        <div class="col-4 box_small">
          <p class="h5 m-1 text-center text_title">প্রাথমিক যোগাযোগ</p>
          <form action="" method="post">
            <!-- address -->
            <?php $row = mysqli_fetch_assoc($primary_contact) ?>
            <label for="primary_address" class="form-label p-0 m-0">মাদ্রাসার ঠিকানা:</label>
            <div class="row">
              <div class="col-9">
                <input name="primary_address_text" class="form-control form-control-sm" id="primary_address" type="text" value="<?php echo $row["value"] ?>" />
              </div>

              <div class="col-3">
                <input type="submit" name="primary_address" value="Update" class="btn btn-secondary btn-sm" />
              </div>
            </div>

            <!-- primary email -->
            <?php $row = mysqli_fetch_assoc($primary_contact) ?>
            <label for="primary_email" class="form-label p-0 m-0">মাদ্রাসার প্রাথমিক Email:</label>
            <div class="row">
              <div class="col-9">
                <input name="primary_email_text" class="form-control form-control-sm" id="primary_email" type="text" value="<?php echo $row["value"] ?>" />
              </div>

              <div class="col-3">
                <input type="submit" name="primary_email" value="Update" class="btn btn-secondary btn-sm" />
              </div>
            </div>

            <!-- primary phone number 01-->
            <?php $row = mysqli_fetch_assoc($primary_contact) ?>
            <label for="primary_phone_number_01" class="form-label p-0 m-0">মাদ্রাসার প্রাথমিক Phone Number 1:</label>
            <div class="row">
              <div class="col-9">
                <input name="primary_phone_number_01_text" class="form-control form-control-sm" id="primary_phone_number_01" type="text" value="<?php echo $row["value"] ?>" />
              </div>

              <div class="col-3">
                <input type="submit" name="primary_phone_number_01" value="Update" class="btn btn-secondary btn-sm" />
              </div>
            </div>

            <!-- primary phone number 02-->
            <?php $row = mysqli_fetch_assoc($primary_contact) ?>
            <label for="primary_phone_number_02" class="form-label p-0 m-0">মাদ্রাসার প্রাথমিক Phone Number 2:</label>
            <div class="row">
              <div class="col-9">
                <input name="primary_phone_number_02_text" class="form-control form-control-sm" id="primary_phone_number_02" type="text" value="<?php echo $row["value"] ?>" />
              </div>

              <div class="col-3">
                <input type="submit" name="primary_phone_number_02" value="Update" class="btn btn-secondary btn-sm" />
              </div>
            </div>
          </form>
        </div>

        <!-- প্রাথমিক গ্যালারি -->
        <div class="col-4 box_small">
          <p class="h5 m-1 text-center text_title">প্রাথমিক গ্যালারি</p>

          <form action="" method="post" enctype="multipart/form-data">
            <!-- image_01 -->
            <label for="image_01" class="form-label p-0 m-0">ছবি 1:</label>
            <div class="row">
              <div class="col-9">
                <input name="image_01_file" class="form-control form-control-sm" id="image_01" type="file" />
              </div>

              <div class="col-3">
                <input type="submit" name="image_01" value="Upload" class="btn btn-secondary btn-sm" />
              </div>
            </div>

            <!-- image_02 -->
            <label for="image_02" class="form-label p-0 m-0">ছবি 2:</label>
            <div class="row">
              <div class="col-9">
                <input name="image_02_file" class="form-control form-control-sm" id="image_02" type="file" />
              </div>

              <div class="col-3">
                <input type="submit" name="image_02" value="Upload" class="btn btn-secondary btn-sm" />
              </div>
            </div>

            <!-- image_03 -->
            <label for="image_03" class="form-label p-0 m-0">ছবি 3:</label>
            <div class="row">
              <div class="col-9">
                <input name="image_03_file" class="form-control form-control-sm" id="image_03" type="file" />
              </div>

              <div class="col-3">
                <input type="submit" name="image_03" value="Upload" class="btn btn-secondary btn-sm" />
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- বাণী & ইতিহাস -->
      <div class="row">
        <!-- প্রধান শিক্ষকের তথ্য -->
        <div class="col-4 box_big">
          <p class="h5 m-1 text-center text_title">প্রধান শিক্ষকের তথ্য</p>
          <form action="" method="post" enctype="multipart/form-data">
            <!-- প্রধান শিক্ষকের ছবি -->
            <label for="principal_image" class="form-label p-0 m-0">প্রধান শিক্ষকের ছবি:</label>
            <div class="row">
              <div class="col-9">
                <input name="principal_image_file" class="form-control form-control-sm" id="principal_image" type="file" />
              </div>

              <div class="col-3">
                <input type="submit" name="principal_image" value="Upload" class="btn btn-secondary btn-sm" />
              </div>
            </div>

            <!-- প্রধান শিক্ষকের বাণী -->
            <?php $row = mysqli_fetch_assoc($about_prin_pres_ma) ?>
            <label for="principal_text" class="form-label p-0 m-0 mt-1">প্রধান শিক্ষকের বাণী:</label>
            <div>
              <textarea name="principal_text_file" class="form-control form-control-sm" id="principal_text" type="text" style="height: 315px; resize: none"><?php echo $row["text"] ?></textarea>
              <input type="submit" name="principal_text" value="Upload" class="btn btn-secondary btn-sm mt-2" />
            </div>
          </form>
        </div>

        <!-- সভাপতির তথ্য -->
        <div class="col-4 box_big">
          <p class="h5 m-1 text-center text_title">সভাপতির তথ্য</p>
          <form action="" method="post" enctype="multipart/form-data">
            <!-- সভাপতির ছবি -->
            <label for="president_image" class="form-label p-0 m-0">সভাপতির ছবি:</label>
            <div class="row">
              <div class="col-9">
                <input name="president_image_file" class="form-control form-control-sm" id="president_image" type="file" />
              </div>

              <div class="col-3">
                <input type="submit" name="president_image" value="Upload" class="btn btn-secondary btn-sm" />
              </div>
            </div>

            <!-- সভাপতির বাণী-->
            <?php $row = mysqli_fetch_assoc($about_prin_pres_ma) ?>
            <label for="president_text" class="form-label p-0 m-0 mt-1">সভাপতির বাণী:</label>
            <div>
              <textarea name="president_text_file" class="form-control form-control-sm" id="president_text" type="text" style="height: 315px; resize: none"><?php echo $row["text"]  ?></textarea>
              <input type="submit" name="president_text" value="Upload" class="btn btn-secondary btn-sm mt-2" />
            </div>
          </form>
        </div>

        <!-- মাদ্রাসার তথ্য -->
        <div class="col-4 box_big">
          <p class="h5 m-1 text-center text_title">মাদ্রাসার তথ্য</p>
          <form action="" method="post" enctype="multipart/form-data">
            <!-- মাদ্রাসার ছবি -->
            <label for="madarsa_image" class="form-label p-0 m-0">মাদ্রাসার ছবি:</label>
            <div class="row">
              <div class="col-9">
                <input name="madarsa_image_file" class="form-control form-control-sm" id="madarsa_image" type="file" />
              </div>

              <div class="col-3">
                <input type="submit" name="madarsa_image" value="Upload" class="btn btn-secondary btn-sm" />
              </div>
            </div>

            <!-- মাদ্রাসার ইতিহাস-->
            <?php $row = mysqli_fetch_assoc($about_prin_pres_ma) ?>
            <label for="madarsa_text" class="form-label p-0 m-0 mt-1">মাদ্রাসার ইতিহাস:</label>
            <div>
              <textarea name="madarsa_text_file" class="form-control form-control-sm" id="madarsa_text" type="text" style="height: 315px; resize: none"><?php echo $row["text"]  ?></textarea>
              <input type="submit" name="madarsa_text" value="Upload" class="btn btn-secondary btn-sm mt-2" />
            </div>
          </form>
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