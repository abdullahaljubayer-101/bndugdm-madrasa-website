<?php
include("./session.php");
include("../DB.php");

$teacher = array(
  "অধ্যক্ষ",
  "উপাধ্যক্ষ",
  "অধ্যাপক",
  "সহযোগী অধ্যাপক",
  "সহযোগী অধ্যাপক (আরবি)",
  "সহকারী অধ্যাপক (আরবি)",
  "সহকারী অধ্যাপক (বাংলা)",
  "সহকারী অধ্যাপক (ইংরেজি)",
  "সহকারী অধ্যাপক (মানবিক)",
  "সহকারী অধ্যাপক (সমাজ বিজ্ঞান)",
  "সহকারী অধ্যাপক (ব্যবসা শিক্ষা)",
  "সহকারী অধ্যাপক (আইসিটি)",
  "সহকারী অধ্যাপক (বিজ্ঞান)",
  "সহকারী অধ্যাপক (পদার্থ)",
  "সহকারী অধ্যাপক (রসায়ন)",
  "প্রভাষক (আরবি)",
  "প্রভাষক (বাংলা)",
  "প্রভাষক (ইংরেজি)",
  "প্রভাষক (মানবিক)",
  "প্রভাষক (সমাজ বিজ্ঞান)",
  "প্রভাষক (ব্যবসা শিক্ষা)",
  "প্রভাষক (আইসিটি)",
  "প্রভাষক (বিজ্ঞান)",
  "প্রভাষক (পদার্থ)",
  "প্রভাষক (রসায়ন)",
  "প্রভাষক (হাদিস)",
  "প্রভাষক (তাফসির)",
  "প্রভাষক (ফিকাহ)",
  "প্রভাষক (আদব)",
  "প্রভাষক (গ্রন্থগার ও তথ্য (বিজ্ঞান))",
  "গ্রন্থগার প্রভাষক",
  "প্রদর্শক",
  "মুহাদ্দিস",
  "মুফাস্সির (তাফসির)",
  "ফকিহ",
  "আদিব (আদব)",
  "সুপার",
  "সহকারি সুপার",
  "সহকারী শিক্ষক (সামাজিক বিজ্ঞান)",
  "সহকারী শিক্ষক (জীববিজ্ঞান)",
  "সহকারী শিক্ষক (গণিত)",
  "সহকারী শিক্ষক (গ্রাহস্থ অর্থনীতি)",
  "সহকারী শিক্ষক (ব্যবসা শিক্ষা)",
  "সহকারী শিক্ষক (বাংলা)",
  "সহকারী শিক্ষক (ইংরেজি)",
  "সহকারী শিক্ষক (বিজ্ঞান)",
  "সহকারী শিক্ষক (ফিকাহ)",
  "সহকারী শিক্ষক (ইসলাম শিক্ষা / সহকারি মৌলভী)",
  "সহকারী শিক্ষক (কৃষি)",
  "সহকারী শিক্ষক (আইসিটি)",
  "সহকারী শিক্ষক (গ্রন্থগার ও তথ্য বিজ্ঞান)",
  "সহকারী শিক্ষক (শারীরিক শিক্ষা)",
  "সহকারী শিক্ষক (জুনিয়র)",
  "জুনিয়র মৌলভী",
  "দাখিল ক্বারী",
  "লাইব্রেরীয়ান",
  "সহকারি লাইব্রেরীয়ান",
  "সহকারি লাইব্রেরীয়ান (ক্যাটালগার)",
  "এবতেদায়ী হেড",
  "এবতেদায়ী জুনিয়র শিক্ষক",
  "এবতেদায়ী মৌলভী",
  "এবতেদায়ী ক্বারী"
);

$management = array(
  "সভাপতি",
  "প্রতিষ্ঠাতা সদস্য",
  "দাতা সদস্য",
  "সদস্য সচিব",
  "সাধারণ শিক্ষক সদস্য",
  "সংরক্ষিত মহিলা শিক্ষক সদস্য",
  "অভিভাবক সদস্য",
  "সংরক্ষিত মহিলা অভিভাবক সদস্য"
);

$officer = array(
  "তৃতীয় শ্রেণি কর্মচারী",
  "চতুর্থ শ্রেণি কর্মচারী",
  "নিরাপত্তা কর্মী",
  "নৈশ প্রহরী",
  "আয়া"
);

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

// শিক্ষকবৃন্দ
if (isset($_POST["teacher"])) {
  $name = $_POST["teacher_name"];
  $designation = $_POST["teacher_designation"];
  $phone_number = $_POST["teacher_phone_number"];
  $email = $_POST["teacher_email"];
  $image = $_FILES["teacher_image"];

  $rank = -1;
  foreach ($teacher as $i) {
    $rank++;
    if ($designation == $i) {
      break;
    }
  }

  if ($image["name"] != null) {
    $image_blob = addslashes(file_get_contents($image["tmp_name"]));

    $sql = "INSERT INTO `teacher`(`name`, `designation`, `rank`, `phone_number`, `email`, `image`) VALUES ('$name','$designation','$rank','$phone_number','$email','$image_blob')";
    mysqli_query($connection, $sql);
  } else {
    $sql = "INSERT INTO `teacher`(`name`, `designation`, `rank`, `phone_number`, `email`) VALUES ('$name','$designation','$rank','$phone_number','$email')";
    mysqli_query($connection, $sql);
  }
}

// কর্মকর্তা-কর্মচারী
if (isset($_POST["officer"])) {
  $name = $_POST["officer_name"];
  $designation = $_POST["officer_designation"];
  $phone_number = $_POST["officer_phone_number"];
  $email = $_POST["officer_email"];
  $image = $_FILES["officer_image"];

  $rank = -1;
  foreach ($officer as $i) {
    $rank++;
    if ($designation == $i) {
      break;
    }
  }

  if ($image["name"] != null) {
    $image_blob = addslashes(file_get_contents($image["tmp_name"]));

    $sql = "INSERT INTO `officer`(`name`, `designation`, `rank`, `phone_number`, `email`, `image`) VALUES ('$name','$designation','$rank','$phone_number','$email','$image_blob')";
    mysqli_query($connection, $sql);
  } else {
    $sql = "INSERT INTO `officer`(`name`, `designation`, `rank`, `phone_number`, `email`) VALUES ('$name','$designation','$rank','$phone_number','$email')";
    mysqli_query($connection, $sql);
  }
}

//ম্যানেজিং কমিটি 
if (isset($_POST["management"])) {
  $name = $_POST["management_name"];
  $designation = $_POST["management_designation"];
  $phone_number = $_POST["management_phone_number"];
  $email = $_POST["management_email"];
  $image = $_FILES["management_image"];

  $rank = -1;
  foreach ($management as $i) {
    $rank++;
    if ($designation == $i) {
      break;
    }
  }

  if ($image["name"] != null) {
    $image_blob = addslashes(file_get_contents($image["tmp_name"]));

    $sql = "INSERT INTO `management`(`name`, `designation`, `rank`, `phone_number`, `email`, `image`) VALUES ('$name','$designation','$rank','$phone_number','$email','$image_blob')";
    mysqli_query($connection, $sql);
  } else {
    $sql = "INSERT INTO `management`(`name`, `designation`, `rank`, `phone_number`, `email`) VALUES ('$name','$designation','$rank','$phone_number','$email')";
    mysqli_query($connection, $sql);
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
  <title>প্রশাসন</title>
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
          <input type="submit" name="administration" value="প্রশাসন" class="btn btn-outline-secondary m-2 active" />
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
        <!-- শিক্ষকবৃন্দ  -->
        <div class="col-4 box_continer">
          <p class="h5 m-1 text-center text_title">শিক্ষকবৃন্দ</p>
          <form action="" method="post" enctype="multipart/form-data">
            <label for="teacher_name" class="form-label p-0 m-0 mt-1">শিক্ষকের নাম:</label>
            <input name="teacher_name" class="form-control form-control-sm" id="teacher_name" type="text" required />

            <label for="teacher_designation" class="form-label p-0 m-0 mt-1">শিক্ষকের পদবী:</label>
            <select name="teacher_designation" class="form-select form-select-sm m-0">
              <option selected value="-1">পদবি সিলেক্ট করুন</option>

              <?php
              foreach ($teacher as $i) {
                echo '
                    <option value="' . $i . '">' . $i . '</option>
                  ';
              }
              ?>
            </select>

            <label for="teacher_phone_number" class="form-label p-0 m-0 mt-1">শিক্ষকের Phone Number:</label>
            <input name="teacher_phone_number" class="form-control form-control-sm" id="teacher_phone_number" type="text" required />

            <label for="teacher_email" class="form-label p-0 m-0 mt-1">শিক্ষকের Email:</label>
            <input name="teacher_email" class="form-control form-control-sm" id="teacher_email" type="text" required />

            <label for="teacher_image" class="form-label p-0 m-0 mt-1">শিক্ষকের ছবি:</label>
            <input name="teacher_image" class="form-control form-control-sm m-0" id="teacher_image" type="file" />

            <input type="submit" name="teacher" value="Upload" class="btn btn-secondary btn-sm mt-2" />
          </form>
        </div>

        <!-- ম্যানেজিং কমিটি -->
        <div class="col-4 box_continer">
          <p class="h5 m-1 text-center text_title">ম্যানেজিং কমিটি</p>
          <form action="" method="post" enctype="multipart/form-data">
            <label for="management_name" class="form-label p-0 m-0 mt-1">ম্যানেজিং সদস্যের নাম:</label>
            <input name="management_name" class="form-control form-control-sm" id="management_name" type="text" required />

            <label for="management_designation" class="form-label p-0 m-0 mt-1">ম্যানেজিং সদস্যের পদবী:</label>
            <select name="management_designation" class="form-select form-select-sm m-0">
              <option selected value="-1">পদবি সিলেক্ট করুন</option>

              <?php
              foreach ($management as $i) {
                echo '
                    <option value="' . $i . '">' . $i . '</option>
                  ';
              }
              ?>
            </select>

            <label for="management_phone_number" class="form-label p-0 m-0 mt-1">ম্যানেজিং সদস্যের Phone Number:</label>
            <input name="management_phone_number" class="form-control form-control-sm" id="management_phone_number" type="text" required />

            <label for="management_email" class="form-label p-0 m-0 mt-1">ম্যানেজিং সদস্যের Email:</label>
            <input name="management_email" class="form-control form-control-sm" id="management_email" type="text" required />

            <label for="management_image" class="form-label p-0 m-0 mt-1">ম্যানেজিং সদস্যের ছবি:</label>
            <input name="management_image" class="form-control form-control-sm m-0" id="management_image" type="file" />

            <input type="submit" name="management" value="Upload" class="btn btn-secondary btn-sm mt-2" />
          </form>
        </div>

        <!-- কর্মকর্তা-কর্মচারী -->
        <div class="col-4 box_continer">
          <p class="h5 m-1 text-center text_title">কর্মকর্তা-কর্মচারী</p>
          <form action="" method="post" enctype="multipart/form-data">
            <label for="officer_name" class="form-label p-0 m-0 mt-1">কর্মকর্তা-কর্মচারীর নাম:</label>
            <input name="officer_name" class="form-control form-control-sm" id="officer_name" type="text" required />

            <label for="officer_designation" class="form-label p-0 m-0 mt-1">কর্মকর্তা-কর্মচারীর পদবী:</label>
            <select name="officer_designation" class="form-select form-select-sm m-0">
              <option selected value="-1">পদবি সিলেক্ট করুন</option>

              <?php
              foreach ($officer as $i) {
                echo '
                    <option value="' . $i . '">' . $i . '</option>
                  ';
              }
              ?>
            </select>

            <label for="officer_phone_number" class="form-label p-0 m-0 mt-1">কর্মকর্তা-কর্মচারীর Phone Number:</label>
            <input name="officer_phone_number" class="form-control form-control-sm" id="officer_phone_number" type="text" required />

            <label for="officer_email" class="form-label p-0 m-0 mt-1">কর্মকর্তা-কর্মচারীর Email:</label>
            <input name="officer_email" class="form-control form-control-sm" id="officer_email" type="text" required />

            <label for="officer_image" class="form-label p-0 m-0 mt-1">শিক্ষকর্মকর্তা-কর্মচারীরকের ছবি:</label>
            <input name="officer_image" class="form-control form-control-sm m-0" id="officer_image" type="file" />

            <input type="submit" name="officer" value="Upload" class="btn btn-secondary btn-sm mt-2" />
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