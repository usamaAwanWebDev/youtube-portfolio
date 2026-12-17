<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/Css/sites.css">
    <link rel="stylesheet" href="pages.css">
    <!--  Font Awesome Cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<style>
    .shorts {
        position: relative;
        left: 280px;
    }
    .shorts-videos {
        text-align: center;
        justify-content: center;
    }

    .shorts-videos video {
        height: 33rem;
    }

    .card {
        margin: auto;
        margin-top: 20px;
    }

    .card-body {
        height: 7rem;
    }
</style>

<body>
    <div class="container">
        <!--Header Starts Here -->
        <?php include_once 'navbar.php'; ?>
        <div class="container">
            <div class="row">
                <!-- this is Sidebar -->
                <?php include_once 'sidebar.php'; ?>
                <div class="shorts col-md-9">
                    <div class="shorts-videos">
                        <h1>Youtube Shorts</h1>
                        <!--Video One-->
                        <div class="card" style="width:19.68rem; height:40rem;">
                            <video src="https://youtu.be/RtFOtLYmKkE?si=V6FwY3mRkiGfKBJ6" controls></video>
                            <div class="card-body">
                                <p class="card-text">LEARN SPOKEN ENGLISH | CLASS 1 | INTERMEDIATE LEVEL | BE FLUENT IN
                                    ENGLISH
                                    SPEAKING
                                </p>
                            </div>
                        </div>
                        <!-- Video two-->
                        <div class="card" style="width:19.68rem; height:35rem;">
                            <video src="https://youtu.be/RtFOtLYmKkE?si=V6FwY3mRkiGfKBJ6" controls></video>
                            <div class="card-body">
                                <p class="card-text">LEARN SPOKEN ENGLISH | CLASS 1 | INTERMEDIATE LEVEL | BE FLUENT IN
                                    ENGLISH
                                    SPEAKING
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>