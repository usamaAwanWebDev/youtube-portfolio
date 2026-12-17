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

    <style>
        .history {
            position: relative;
            left: 330px;

        }

        .historyClean {
            position: fixed;
            height: 100vh;
            left: 1013px;
        }

        .historybtns {
            margin-top: 100px;
        }
    </style>
</head>

<body>
    <div class="container">
        <!--Header Starts Here -->
        <?php include_once 'navbar.php'; ?>
        <div class="container">
            <div class="row">
                <!-- this is Sidebar -->
                <?php include_once 'sidebar.php'; ?>
                <div class="history col-md-6">
                    <div historyVidoes>
                        <h1>Watch History</h1>
                        <!--Video One -->
                        <div class="card" style="width: 15rem; height:18rem;">
                            <video src="https://youtu.be/RtFOtLYmKkE?si=V6FwY3mRkiGfKBJ6" controls></video>
                            <div class="card-body">
                                <p class="card-text">LEARN SPOKEN ENGLISH | CLASS 1 | INTERMEDIATE LEVEL | BE FLUENT IN
                                    ENGLISH SPEAKING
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
                    </div>
                </div>
                <div class="historyClean col-md-3">
                    <div class="historybtns">
                        <form class="d-flex" role="search">
                            <input class="form-control me-2" type="search" placeholder="Search Watch History" aria-label="Search" />
                            <button class="btn btn-outline-success" type="submit">Search</button>
                        </form>
                        <hr>
                        <button onclick="window.location.href='/youtube-portfolio/Pages/news.php'" class="btn">
                            <i class="fa-regular fa-trash-can"></i> Clear all Watch History
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>