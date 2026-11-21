<?php
include("./DB.php");

// primary gallery
$primary_gallery = glob("./res/primary_gallery/*");


// student count
$class = $_GET["class"];

$title = "";
switch ($class) {
  case '01':
    $title = "প্রথম শ্রেণি ছাত্র-ছাত্রী সংখ্যা";
    break;
  case '02':
    $title = "দ্বিতীয় শ্রেণি ছাত্র-ছাত্রী সংখ্যা";
    break;
  case '03':
    $title = "তৃতীয় শ্রেণি ছাত্র-ছাত্রী সংখ্যা";
    break;
  case '04':
    $title = "চতুর্থ শ্রেণি ছাত্র-ছাত্রী সংখ্যা";
    break;
  case '05':
    $title = "পঞ্চম শ্রেণি ছাত্র-ছাত্রী সংখ্যা";
    break;
  case '06':
    $title = "ষষ্ঠ শ্রেণি ছাত্র-ছাত্রী সংখ্যা";
    break;
  case '07':
    $title = "সপ্তম শ্রেণি ছাত্র-ছাত্রী সংখ্যা";
    break;
  case '08':
    $title = "অষ্টম শ্রেণি ছাত্র-ছাত্রী সংখ্যা";
    break;
  case '09':
    $title = "নবম শ্রেণি ছাত্র-ছাত্রী সংখ্যা";
    break;
  case '10':
    $title = "দশম শ্রেণি ছাত্র-ছাত্রী সংখ্যা";
    break;
  case 'A1':
    $title = "আলিম প্রথম বর্ষ ছাত্র-ছাত্রী সংখ্যা";
    break;
  case 'A2':
    $title = "আলিম দ্বিতীয় বর্ষ ছাত্র-ছাত্রী সংখ্যা";
    break;
  case 'F1':
    $title = "ফাজিল প্রথম বর্ষ ছাত্র-ছাত্রী সংখ্যা";
    break;
  case 'F2':
    $title = "ফাজিল দ্বিতীয় বর্ষ ছাত্র-ছাত্রী সংখ্যা";
    break;
  case 'F3':
    $title = "ফাজিল তৃতীয় বর্ষ ছাত্র-ছাত্রী সংখ্যা";
    break;
}

$sql = "SELECT * FROM `student_count` WHERE `class` = '$class'";
$student_count = mysqli_fetch_assoc(mysqli_query($connection, $sql));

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
  <title>শিক্ষার্থীদের তথ্য</title>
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
            <a class="nav-link dropdown-toggle primary_nav_link primary_nav_active" href="" id="navbarScrollingDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="color: white">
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
            <a class="nav-link primary_nav_link" href="./notice.php">নোটিশ বোর্ড</a>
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

  <!-- student count -->
  <div class="container">
    <table class="table">
      <thead>
        <tr>
          <th colspan="3" class="text-center"><?php echo $title ?></th>
        </tr>
        <tr>
          <th class="text-center">ছাত্র</th>
          <th class="text-center">ছাত্রী</th>
          <th class="text-center">মোট</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="text-center"><?php echo $student_count["boys"] ?></td>
          <td class="text-center"><?php echo $student_count["girls"] ?></td>
          <td class="text-center"><?php echo $student_count["boys"] + $student_count["girls"] ?></td>
        </tr>
      </tbody>
    </table>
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