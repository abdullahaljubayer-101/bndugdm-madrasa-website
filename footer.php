<?php
include("./DB.php");

$sql = "SELECT * FROM `primary_contact`";
$result = mysqli_query($connection, $sql);
?>

<!-- footer -->
<footer class="text-center bg-secondary mt-4">
  <div class="container text-md-start p-3">
    <div class="row">
      <!-- emergency services -->
      <div class="col-md-2 col-lg-2 col-xl-2 mb-3 mx-auto">
        <h6 class="text-uppercase footer_title">emergency services</h6>
        <hr class="mt-0 d-inline-block mx-auto" style="width: 188px; background: black; height: 4px" />
        <img src="./res/emergency-contact-bd.jpg" width="190" height="330" />
      </div>

      <!-- important links -->
      <div class="col-md-2 col-lg-2 col-xl-2 mb-3 mx-auto">
        <h6 class="text-uppercase footer_title">important links</h6>
        <hr class="mt-0 d-inline-block mx-auto" style="width: 148px; background: black; height: 4px" />
        <p>
          <a href="https://moedu.gov.bd/" target="_blank" class="link-underline link-underline-opacity-0 text-dark text-underline">শিক্ষা মন্ত্রণালয়</a>
        </p>
      </div>

      <!-- social media -->
      <div class="col-md-3 col-lg-2 col-xl-2 mb-3 mx-auto">
        <h6 class="text-uppercase footer_title">social media</h6>
        <hr class="mt-0 d-inline-block mx-auto" style="width: 122px; background: black; height: 4px" />
        <p>
          <?php $row = mysqli_fetch_assoc($result) ?>
          <a href="<?php echo $row["value"] ?>" class="link-dark" target="_blank"><i class="bi bi-facebook"></i> FaceBook</a>
        </p>
        <p>
          <?php $row = mysqli_fetch_assoc($result) ?>
          <a href="<?php echo $row["value"] ?>" class="link-dark" target="_blank"><i class="bi bi-linkedin"></i> LinkedIn</a>
        </p>
        <p>
          <?php $row = mysqli_fetch_assoc($result) ?>
          <a href="<?php echo $row["value"] ?>" class="link-dark" target="_blank"><i class="bi bi-youtube"></i> YouTube</a>
        </p>
      </div>

      <!-- contact -->
      <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
        <h6 class="text-uppercase footer_title">contact</h6>
        <hr class="mt-0 d-inline-block mx-auto" style="width: 86px; background: black; height: 4px" />
        <p>
          <?php $row = mysqli_fetch_assoc($result) ?>
          <i class="bi bi-house-fill"></i>
          <?php echo $row["value"] ?>
        </p>
        <p>
          <?php $row = mysqli_fetch_assoc($result) ?>
          <i class="bi bi-envelope-fill"></i>
          <?php echo $row["value"] ?>
        </p>
        <p>
          <?php $row = mysqli_fetch_assoc($result) ?>
          <i class="bi bi-telephone-fill"></i>
          <?php echo $row["value"] ?>
        </p>
        <p>
          <?php $row = mysqli_fetch_assoc($result) ?>
          <i class="bi bi-telephone-fill"></i>
          <?php echo $row["value"] ?>
        </p>
      </div>
    </div>
  </div>

  <!-- copy right -->
  <div class="text-center p-3 bg-dark text-secondary">
    Designed & Developed by
    <a class="text-secondary" href="https://www.facebook.com/imjubii08" target="_blank">
      Abdullah Al Jubayer
    </a>
    &nbsp; | © 2023
    <a class="text-secondary" href="./index.php"> BNDUGDM </a>
    &nbsp;All Rights Reserved
  </div>
</footer>