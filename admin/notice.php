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

// জরুরী ঘোষণা
if (isset($_POST["emergency_notice"])) {
  $id = time();
  $date = $_POST["emergency_notice_date"];
  $text = $_POST["emergency_notice_text"];

  if ($text != "") {
    $sql = "INSERT INTO `emergency_notice`(`id`, `date`, `text`) VALUES ('$id','$date','$text')";
    mysqli_query($connection, $sql);
  }
}

// নোটিশ বোর্ড 
if (isset($_POST["notice"])) {
  $id = time();
  $date = $_POST["notice_date"];
  $title = $_POST["notice_title"];
  $text = $_POST["notice_text"];
  $file = $_FILES["notice_attachment_file"];

  if ($title != "") {
    if ($file["name"] == null) {
      $sql = "INSERT INTO `notice`(`id`, `date`, `title`, `text`) VALUES ('$id','$date','$title','$text')";
      mysqli_query($connection, $sql);
    } else {
      $attachment_type = $file["type"];
      $attachment_name = $file["name"];
      $attachment = addslashes(file_get_contents($file["tmp_name"]));

      $sql = "INSERT INTO `notice`(`id`, `date`, `title`, `text`, `attachment_type`, `attachment_name`, `attachment`) VALUES ('$id','$date','$title','$text','$attachment_type','$attachment_name','$attachment')";
      mysqli_query($connection, $sql);
    }
  }
}

// অনুষ্ঠান
if (isset($_POST["event"])) {
  $id = time();
  $date = $_POST["event_date"];
  $title = $_POST["event_title"];
  $text = $_POST["event_text"];
  $file = $_FILES["event_attachment_file"];

  if ($title != "") {
    if ($file["name"] == null) {
      $sql = "INSERT INTO `event`(`id`, `date`, `title`, `text`) VALUES ('$id','$date','$title','$text')";
      mysqli_query($connection, $sql);
    } else {
      $attachment_type = $file["type"];
      $attachment_name = $file["name"];
      $attachment = addslashes(file_get_contents($file["tmp_name"]));

      $sql = "INSERT INTO `event`(`id`, `date`, `title`, `text`, `attachment_type`, `attachment_name`, `attachment`) VALUES ('$id','$date','$title','$text','$attachment_type','$attachment_name','$attachment')";
      mysqli_query($connection, $sql);
    }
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
          <input type="submit" name="notice" value="নোটিশ" class="btn btn-outline-secondary m-2 active" />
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
      <div class="row">
        <!-- জরুরী ঘোষণা -->
        <div class="col-4 box_continer">
          <p class="h5 m-1 text-center text_title">জরুরী ঘোষণা</p>
          <form action="" method="post" enctype="multipart/form-data">
            <!-- জরুরী ঘোষণা date -->
            <label for="emergency_notice_date" class="form-label p-0 m-0 mt-1">তারিখ:</label>
            <input name="emergency_notice_date" class="form-control form-control-sm" id="emergency_notice_date" type="text" placeholder="১৪ আগস্ট" required />

            <!-- জরুরী ঘোষণা text-->
            <label for="emergency_notice_text" class="form-label p-0 m-0 mt-1">জরুরী ঘোষণা:</label>
            <textarea name="emergency_notice_text" class="form-control form-control-sm" id="emergency_notice_text" type="text" required style="height: 150px; resize: none"></textarea>
            <input type="submit" name="emergency_notice" value="Upload" class="btn btn-secondary btn-sm mt-2" />
          </form>
        </div>

        <!-- নোটিশ বোর্ড -->
        <div class="col-4 box_continer">
          <p class="h5 m-1 text-center text_title">নোটিশ বোর্ড</p>
          <form action="" method="post" enctype="multipart/form-data">
            <!-- নোটিশ বোর্ড date -->
            <label for="notice_date" class="form-label p-0 m-0 mt-1">তারিখ:</label>
            <input name="notice_date" class="form-control form-control-sm" id="notice_date" type="text" placeholder="১৪ আগস্ট" required />

            <!-- নোটিশ বোর্ড title -->
            <label for="notice_title" class="form-label p-0 m-0 mt-1">নোটিশ শিরোনাম:</label>
            <textarea name="notice_title" class="form-control form-control-sm" id="notice_title" type="text" style="height: 150px; resize: none" required></textarea>

            <!-- নোটিশ বোর্ড text-->
            <label for="notice_text" class="form-label p-0 m-0 mt-1">নোটিশ:</label>
            <textarea name="notice_text" class="form-control form-control-sm" id="notice_text" type="text" required style="height: 280px; resize: none"></textarea>

            <!-- attachment -->
            <label for="notice_attachment" class="form-label p-0 m-0 mt-1">এটাচমেন্ট:</label>
            <input name="notice_attachment_file" class="form-control form-control-sm mt-2" id="notice_attachment" type="file" />

            <input type="submit" name="notice" value="Upload" class="btn btn-secondary btn-sm mt-2" />
          </form>
        </div>

        <!-- অনুষ্ঠান -->
        <div class="col-4 box_continer">
          <p class="h5 m-1 text-center text_title">অনুষ্ঠান</p>
          <form action="" method="post" enctype="multipart/form-data">
            <!-- অনুষ্ঠান date -->
            <label for="event_date" class="form-label p-0 m-0 mt-1">তারিখ:</label>
            <input name="event_date" class="form-control form-control-sm" id="event_date" type="text" placeholder="১৪ আগস্ট" required />

            <!-- অনুষ্ঠান title -->
            <label for="event_title" class="form-label p-0 m-0 mt-1">অনুষ্ঠান শিরোনাম:</label>
            <textarea name="event_title" class="form-control form-control-sm" id="event_title" type="text" style="height: 150px; resize: none" required></textarea>

            <!-- অনুষ্ঠান text-->
            <label for="event_text" class="form-label p-0 m-0 mt-1">অনুষ্ঠান:</label>
            <textarea name="event_text" class="form-control form-control-sm" id="event_text" type="text" required style="height: 280px; resize: none"></textarea>

            <!-- attachment -->
            <label for="event_attachment" class="form-label p-0 m-0 mt-1">এটাচমেন্ট:</label>
            <input name="event_attachment_file" class="form-control form-control-sm mt-2" id="event_attachment" type="file" />

            <input type="submit" name="event" value="Upload" class="btn btn-secondary btn-sm mt-2" />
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