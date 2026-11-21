<?php
include("./DB.php");

// admission form pull
$sql = "SELECT * FROM `admission_form_file`";
$admission_form_file = mysqli_fetch_assoc(mysqli_query($connection, $sql));

// primary gallery
$sql = "SELECT * FROM `primary_gallery`";
$primary_gallery = mysqli_query($connection, $sql);

// জরুরী ঘোষণা pull
$sql = "SELECT * FROM `emergency_notice` ORDER BY `id` DESC";
$emergency_notice_result = mysqli_query($connection, $sql);

// নোটিশ pull
$sql = "SELECT * FROM `notice` ORDER BY `id` DESC";
$notice_result = mysqli_query($connection, $sql);

// অনুষ্ঠান pull
$sql = "SELECT * FROM `event` ORDER BY `id` DESC";
$event_result = mysqli_query($connection, $sql);

// about prin pres ma
$sql = "SELECT * FROM `about_prin_pres_ma`";
$about_prin_pres_ma = mysqli_query($connection, $sql);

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
  <title>ভৈরব নগর দারুল উলুম বালিকা দাখিল মাদ্রাসা</title>
</head>

<body>
  <!-- secondary navbar -->
  <?php
  include("./secondary_navbar.php");
  ?>

  <!-- logo -->
  <a class="" href="./index.php">
    <img src="./res/logo.png" class="rounded mx-auto d-block" style="width: 350px; height: 120px;" />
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
            <a class="nav-link primary_nav_link primary_nav_active" href="./index.php">প্রচ্ছদ</a>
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

  <!-- primary gallery -->
  <div class="container">
    <div class="row">
      <div class="col-lg-4 col-12 img_container">
        <?php $row = mysqli_fetch_assoc($primary_gallery) ?>
        <img class="img-fluid img_item" src="data:image/jpeg;base64, <?php echo base64_encode($row["image"]) ?>" />
      </div>

      <div class="col-lg-4 col-12 img_container">
        <?php $row = mysqli_fetch_assoc($primary_gallery) ?>
        <img class="img-fluid img_item" src="data:image/jpeg;base64, <?php echo base64_encode($row["image"]) ?>" />
      </div>

      <div class="col-lg-4 col-12 img_container">
        <?php $row = mysqli_fetch_assoc($primary_gallery) ?>
        <img class="img-fluid img_item" src="data:image/jpeg;base64, <?php echo base64_encode($row["image"]) ?>" />
      </div>
    </div>
  </div>

  <!-- জরুরী ঘোষণা-->
  <div class="container">
    <div class="row">
      <div class="col-12">
        <p class="text-center notices_events_title" style="background: red">
          জরুরী ঘোষণা
        </p>
        <div class="list-group overflow-scroll notices_events_item_container">

          <?php
          while ($row = mysqli_fetch_assoc($emergency_notice_result)) {
            echo '
            <a href="" class="list-group-item notices_events_item">
            <div>
              <p class="notices_events_date">' . $row["date"] . '</p>
              <p class="notices_events_header">' . $row["text"] . '</p>
            </div>
            </a>
              ';
          }
          ?>
        </div>
      </div>
    </div>
  </div>

  <!-- প্রধান শিক্ষকের বাণী & নোটিশ বোর্ড -->
  <div class="container">
    <div class="row">
      <!-- প্রধান শিক্ষকের বাণী -->
      <div class="col-lg-8 col-12">
        <div class="card card_container">
          <?php $row = mysqli_fetch_assoc($about_prin_pres_ma) ?>
          <p class="text-center notices_events_title" style="background: #158141">
            প্রধান শিক্ষকের বাণী
          </p>
          <div class="card card_item_container">
            <div class="row">
              <div class="col-lg-3 col-12">
                <div class="card_img_container">
                  <img src="data:image/jpeg;base64, <?php echo base64_encode($row["image"]) ?>" class="card-img- img-fluid card_img_item" />
                </div>
              </div>
              <div class="col-lg-9 col-12">
                <div class="overflow-scroll card_text_container">
                  <p class="card_title">
                    <?php echo $row["text"] ?>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- নোটিশ বোর্ড -->
      <div class="col-lg-4 col-12">
        <div class="notices_events_container">
          <p class="text-center notices_events_title" style="background: #158141">
            নোটিশ বোর্ড
          </p>
          <div class="list-group overflow-scroll notices_events_item_container">
            <?php
            $count = 0;
            while ($row = mysqli_fetch_assoc($notice_result)) {
              if ($count < 5) {
                $count++;

                $title = $row["title"];
                if (strlen($title) > 95) {
                  $title = substr($title, 0, 200) . ".....";
                }
                $text = $row["text"];
                if (strlen($text) > 95) {
                  $text = substr($text, 0, 350) . ".....";
                }

                echo '
              <a href="./notice_details.php?id=' . $row["id"] . '" class="list-group-item notices_events_item">
              <div class="">
                <p class="notices_events_date">' . $row["date"] . '</p>
                <p class="notices_events_header">' . $title . '</p>
              </div>
              <p class="fw-light notices_events_body">' . $text . '</p>
              </a>
              ';
              }
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- অনুষ্ঠান & সভাপতির বাণী  -->
  <div class="container">
    <div class="row">
      <!-- অনুষ্ঠান -->
      <div class="col-lg-4 col-12">
        <div class="notices_events_container">
          <p class="text-center notices_events_title" style="background: #158141">
            অনুষ্ঠান
          </p>
          <div class="list-group overflow-scroll notices_events_item_container">
            <?php
            $count = 0;
            while ($row = mysqli_fetch_assoc($event_result)) {
              if ($count < 5) {
                $count++;

                $title = $row["title"];
                if (strlen($title) > 95) {
                  $title = substr($title, 0, 200) . ".....";
                }
                $text = $row["text"];
                if (strlen($text) > 95) {
                  $text = substr($text, 0, 350) . ".....";
                }

                echo '
              <a href="./event_details.php?id=' . $row["id"] . '" class="list-group-item notices_events_item">
              <div class="">
                <p class="notices_events_date">' . $row["date"] . '</p>
                <p class="notices_events_header">' . $title . '</p>
              </div>
              <p class="fw-light notices_events_body">' . $text . '</p>
              </a>
              ';
              }
            }
            ?>
          </div>
        </div>
      </div>

      <!-- সভাপতির বাণী -->
      <div class="col-lg-8 col-12">
        <div class="card card_container">
          <?php $row = mysqli_fetch_assoc($about_prin_pres_ma) ?>
          <p class="text-center notices_events_title" style="background: #158141">
            সভাপতির বাণী
          </p>
          <div class="card card_item_container">
            <div class="row">
              <div class="col-lg-3 col-12">
                <div class="card_img_container">
                  <img src="data:image/jpeg;base64, <?php echo base64_encode($row["image"]) ?>" class="card-img- img-fluid card_img_item" />
                </div>
              </div>
              <div class="col-lg-9 col-12">
                <div class="overflow-scroll card_text_container">
                  <p class="card_title">
                    <?php echo $row["text"] ?>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- মাদ্রাসা প্রতিষ্ঠার ইতিহাস  -->
  <div class="container">
    <?php $row = mysqli_fetch_assoc($about_prin_pres_ma) ?>
    <div class="row">
      <div class="col-12">
        <div class="card card_container">
          <p class="text-center notices_events_title" style="background: #158141">
            মাদ্রাসা প্রতিষ্ঠার ইতিহাস
          </p>
          <div class="card card_item_container">
            <div class="row">
              <div class="col-lg-3 col-12">
                <div class="card_img_container">
                  <img src="data:image/jpeg;base64, <?php echo base64_encode($row["image"]) ?>" class="card-img- img-fluid card_img_item" />
                </div>
              </div>
              <div class="col-lg-9 col-12">
                <div class="overflow-scroll card_text_container">
                  <p class="card_title">
                    <?php echo $row["text"] ?>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- box -->
  <div class="container">
    <div class="row">
      <!-- শিক্ষকদের তথ্য -->
      <div class="col-lg-3 col-12 box_continer">
        <p class="text-center notices_events_title" style="background: #b43b51">
          শিক্ষকদের তথ্য
        </p>

        <div class="row item_comtainer bg-dark-subtle" style="border-color: #b43b51">
          <div class="col-12">
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./teacher.php">
                শিক্ষকবৃন্দ</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./management.php">
                ম্যানেজিং কমিটি</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./officer.php">
                কর্মকর্তা-কর্মচারী</a>
            </p>
          </div>
        </div>
      </div>

      <!-- ছাত্রছাত্রীদের তথ্য -->
      <div class="col-lg-3 col-12 box_continer">
        <p class="text-center notices_events_title" style="background: #2077f9">
          ছাত্রছাত্রীদের তথ্য
        </p>

        <div class="row item_comtainer bg-dark-subtle" style="border-color: #2077f9">
          <div class="col-6">
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./student_count.php?class=01">প্রথম শ্রেণি</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./student_count.php?class=03">তৃতীয় শ্রেণি</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./student_count.php?class=05">পঞ্চম শ্রেণি</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./student_count.php?class=07">সপ্তম শ্রেণি</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./student_count.php?class=09">নবম শ্রেণি</a>
            </p>
          </div>

          <div class="col-6">
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./student_count.php?class=02">দ্বিতীয় শ্রেণি</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./student_count.php?class=04">চতুর্থ শ্রেণি</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./student_count.php?class=06">ষষ্ঠ শ্রেণি</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./student_count.php?class=08">অষ্টম শ্রেণি</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./student_count.php?class=10">দশম শ্রেণি</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./total_student.php">সর্বমোট ছাত্র ও ছাত্রী</a>
            </p>
          </div>
        </div>
      </div>

      <!-- একাডেমীক তথ্য  -->
      <div class="col-lg-3 col-12 box_continer">
        <p class="text-center notices_events_title" style="background: #db9014">
          একাডেমীক তথ্য
        </p>

        <div class="row item_comtainer bg-dark-subtle" style="border-color: #db9014">
          <div class="col-12">
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" target="_blank" href="http://www.nctb.gov.bd/site/page/7ae32770-9164-4479-a5e3-243a553416ef/-">ই-বুক</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="">সার্কুলার</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="">ছুটির তালিকা</a>
            </p>
          </div>
        </div>
      </div>

      <!-- ডাউনলোড  -->
      <div class="col-lg-3 col-12 box_continer">
        <p class="text-center notices_events_title" style="background: #28c779">
          ডাউনলোড
        </p>

        <div class="row item_comtainer bg-dark-subtle" style="border-color: #28c779">
          <div class="col-12">
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="./routine.php">ক্লাস রুটিন</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="">পরীক্ষার রুটিন ডাউনলোড</a>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <?php
              echo '
                  <a href="data:' . $admission_form_file["attachment_type"] . ';base64,' . base64_encode($admission_form_file["attachment"]) . '" download="' . $admission_form_file["attachment_name"] . '" class="link-underline link-underline-opacity-0 text-dark text-underline">ভর্তি ফরম ডাউনলোড</a>
                ';
              ?>
            </p>
            <p class="text-center box_link">
              <i class="bi bi-arrow-right-square"></i>
              <a class="link-underline link-underline-opacity-0 text-dark text-underline" href="">ছুটির নোটিশ ডাউনলোড</a>
            </p>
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