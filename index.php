<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Youtube Portfolio</title>
  <link rel="stylesheet" href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/Css/sites.css">
  <!--  Font Awesome Cdn -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity
  <div class="container">
    <!--Header Starts Here -->
    <?php include_once './Pages/navbar.php'; ?>
    <!-- our next Section -->
    <div class="container">
      <div class="row">
        <!-- this is Sidebar -->
         <?php include_once './Pages/sidebar.php'; ?>
        <!--Thsi is Main Content -->
        <div class="maincontent col-md-9">
          <div class="video d-flex ">
            <!--Video One -->
            <div class="card" style="width: 14rem; height:18rem;">
              <video src="https://youtu.be/RtFOtLYmKkE?si=V6FwY3mRkiGfKBJ6" controls></video>
              <div class="card-body">
                <p class="card-text">LEARN SPOKEN ENGLISH | CLASS 1 | INTERMEDIATE LEVEL | BE FLUENT IN ENGLISH SPEAKING
                </p>
              </div>
            </div>
            <!--Video two -->
            <div class="card" style="width: 15rem; height:18rem;">
              <video src="https://youtu.be/aK7LeitI7M8?si=1kjQQHviTOkAZ2d8" controls></video>
              <div class="card-body">
                <p class="card-text">
                  7 Psychology Tricks to Read Anyone 😱 | Mind Reading Techniques | Prashant Kirad</p>
              </div>
            </div>
            <!--Video three -->
            <div class="card" style="width: 15rem; height:18rem;">
              <video src="https://youtu.be/crH7kpjomIk?si=lZdxKuwCAf2YiU74" controls></video>
              <div class="card-body">
                <p class="card-text">
                  Why World War 2 Happened? | The Real Reason | Dhruv Rathee</p>
              </div>
            </div>
            <!--Video four -->
            <div class="card" style="width: 15rem; height:18rem;">
              <video src="https://youtu.be/sKKWgf-RoLE?si=bZODHAhZ_xP85hFh" controls></video>
              <div class="card-body">
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                  card’s content.</p>
              </div>
            </div>
            <!--Video Five -->
            <div class="card" style="width: 15rem; height:18rem;">
              <video src="https://youtu.be/ZAqIoDhornk?si=x9XBk5FiHoJUbGmM" controls></video>
              <div class="card-body">
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                  card’s content.</p>
              </div>
            </div>
            <!--Video Six -->
            <div class="card" style="width: 15rem; height:18rem;">
              <video src="https://youtu.be/gCFkkYZSxOc?si=i2A0qu8-9gE0r1qq" controls></video>
              <div class="card-body">
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                  card’s content.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
  <script src="assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>