<?php
include("./DB.php");

// notice pull
$id = $_GET["id"];
$sql = "SELECT * FROM `notice` WHERE id = '$id'";
$notice_result = mysqli_fetch_assoc(mysqli_query($connection, $sql));
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="./res/main1.css" />
  <title>নোটিশ বোর্ড</title>
</head>

<body>
  <!-- secondary navbar -->
  <?php
  include("./secondary_navbar.php");
  ?>

  <!-- logo -->
  <a class="" href="./index.php">
    <img src="./res/logo.png" class="rounded mx-auto d-block" style="width: 350px; height: 120px" />
  </a>

  <!-- primary navbar -->
  <nav class="navbar navbar-expand-lg primary_navbar">
    <div class="container">
      <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#primary_navbar" style="border: 1px solid white">
        <i class="bi bi-list" style="color: white"></i>
      </button>
      <div class="collapse navbar-collapse justify-content-center" id="primary_navbar">
        <ul class="navbar-nav">
          <li class="nav-item primary_nav_item">
            <a class="nav-link primary_nav_link" href="./index.php">প্রচ্ছদ</a>
          </li>

          <li class="nav-item dropdown primary_nav_item">
            <a class="nav-link dropdown-toggle primary_nav_link" href="" id="navbarScrollingDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="color: white">
              প্রশাসন
            </a>
            <ul class="dropdown-menu dropdown_container" aria-labelledby="navbarScrollingDropdown">
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./teacher.php">শিক্ষকবৃন্দ</a>
              </li>
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./management.php">ম্যানেজিং কমিটি</a>
              </li>
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./officer.php">কর্মকর্তা-কর্মচারী</a>
              </li>
            </ul>
          </li>

          <li class="nav-item dropdown primary_nav_item">
            <a class="nav-link dropdown-toggle primary_nav_link" href="" id="navbarScrollingDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="color: white">
              শিক্ষার্থীদের তথ্য
            </a>
            <ul class="dropdown-menu dropdown_container" aria-labelledby="navbarScrollingDropdown">
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./student_count.php?class=01">প্রথম শ্রেণি</a>
              </li>
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./student_count.php?class=02">দ্বিতীয় শ্রেণি</a>
              </li>
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./student_count.php?class=03">তৃতীয় শ্রেণি</a>
              </li>
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./student_count.php?class=04">চতুর্থ শ্রেণি</a>
              </li>
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./student_count.php?class=05">পঞ্চম শ্রেণি</a>
              </li>
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./student_count.php?class=06">ষষ্ঠ শ্রেণি</a>
              </li>
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./student_count.php?class=07">সপ্তম শ্রেণি</a>
              </li>
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./student_count.php?class=08">অষ্টম শ্রেণি</a>
              </li>
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./student_count.php?class=09">নবম শ্রেণি</a>
              </li>
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./student_count.php?class=10">দশম শ্রেণি</a>
              </li>
              <li class="nav-item primary_nav_item">
                <a class="nav-link primary_nav_link" href="./total_student.php">সর্বমোট ছাত্র ও ছাত্রী</a>
              </li>
            </ul>
          </li>

          <li class="nav-item primary_nav_item">
            <a class="nav-link primary_nav_link" href="./admission.php">ভর্তির তথ্য</a>
          </li>

          <li class="nav-item primary_nav_item">
            <a class="nav-link primary_nav_link primary_nav_active" href="./notice.php">নোটিশ বোর্ড</a>
          </li>
          <li class="nav-item primary_nav_item">
            <a class="nav-link primary_nav_link" href="./routine.php">রুটিন</a>
          </li>
          <li class="nav-item primary_nav_item">
            <a class="nav-link primary_nav_link" href="./result.php">রেজাল্ট</a>
          </li>
          <li class="nav-item primary_nav_item">
            <a class="nav-link primary_nav_link" href="./gallery.php">গ্যালারী</a>
          </li>
          <li class="nav-item primary_nav_item">
            <a class="nav-link primary_nav_link" href="./event.php">অনুষ্ঠান</a>
          </li>
          <li class="nav-item primary_nav_item">
            <a class="nav-link primary_nav_link" href="./other_information.php">বিভিন্ন তথ্য</a>
          </li>
          <li class="nav-item primary_nav_item">
            <a class="nav-link primary_nav_link" href="./about_madrassas.php">মাদ্রাসা সম্পর্কিত তথ্য</a>
          </li>
          <li class="nav-item primary_nav_item">
            <a class="nav-link primary_nav_link" href="./contact_us.php">যোগাযোগ</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- নোটিশ -->
  <div class="container">
    <div class="row">
      <div class="col-12 mt-4">
        <div>
          <p class="text-center notices_events_title" style="background: #22a967">
            নোটিশ
          </p>
          <div class="list-group p-3" style="border-radius: 0; border: 1px solid gray; border-top: 0">
            <p class="notices_events_date" style="font-size: 15px">
              <?php echo $notice_result["date"] ?>
            </p>
            <p class="notices_events_header" style="font-size: 16px">
              <?php echo $notice_result["title"] ?>
            </p>
            <p class="fw-light notices_events_body" style="font-size: 16px">
              <?php echo $notice_result["text"] ?>
            </p>


            <?php
            echo '
              <a href="data:' . $notice_result["attachment_type"] . ';base64,' . base64_encode($notice_result["attachment"]) . '" download="' . $notice_result["attachment_name"] . '" class="link-opacity-75-hover mt-5">' . $notice_result["attachment_name"] . '</a>
            ';
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- footer -->
  <?php
  include("./footer.php");
  ?>

  <script>
    if (window.history.replaceState) {
      window.history.replaceState(null, null, window.location.href);
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
  <script src="https://kit.fontawesome.com/23359efeba.js" crossorigin="anonymous"></script>
</body>

</html>