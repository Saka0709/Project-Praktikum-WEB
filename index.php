<?php
require 'koneksi.php';
$datas = mysqli_query($conn,"SELECT * FROM data_card");

function getImageById($id) {
    switch ($id) {
        case 1: return './img/rl1000.png';
        case 2: return './img/senchou.jpg';
        case 3: return './img/arcadia.png';
        case 4: return './img/joss.jpg';
        case 5: return './img/z2_Driver_Saka0709.png';
    }
}

function getLinkById($id) {
    switch ($id) {
        case 1: return 'https://truckersmp.com/user/1352504';
        case 2: return 'https://truckersmp.com/user/4176099';
        case 3: return 'https://truckersmp.com/user/3558971';
        case 4: return 'https://truckersmp.com/user/2562636';
        case 5: return 'https://truckersmp.com/user/5731320';
    }
}

$articles = [
  [
    "id" => 1,
    "img" => "./img/artikel1.jpeg",
    "title" => "A Cozy Drive in May with Pink Ribbon VTC",
    "dlc" => "DLC Required: None",
    "date" => "Date: 5/31/2025",
    "meetup_time" => "Meetup Time: 18:00 UTC",
    "departure_time" => "Departure Time: 19:00 UTC",
    "server" => "Server: Simulation 2",
    "departure" => "Departure: Verona (Slots | Public: Garage)",
    "destination" => "Destination: Bern (Tree-ET)",
    "confirmed" => "Attendance confirmed: 49",
    "unsure" => "Attendance unsure: 1",
    "vtcs" => "Attendance VTC's: 22",
    "link" => "https://truckersmp.com/events/28203-a-cozy-drive-in-may-with-pink-ribbon-vtc"
  ],
  [
    "id" => 2,
    "img" => "./img/EhUwPMW.png",
    "title" => "GPE X Partners #5",
    "dlc" => "DLC Required: Vive la France",
    "date" => "Date: 6/14/2025",
    "meetup_time" => "Meetup Time: 19:00 UTC",
    "departure_time" => "Departure Time: 20:00 UTC",
    "server" => "Server: Simulation 2",
    "departure" => "Departure: Lyon (Tradeaux)",
    "destination" => "Destination: Saint-Laurent (Nucléon)",
    "confirmed" => "Attendance confirmed: 4",
    "unsure" => "Attendance unsure: 0",
    "vtcs" => "Attendance VTC's: 1",
    "link" => "https://truckersmp.com/events/28891-gpe-x-partners#5"
  ],
  [
    "id" => 3,
    "img" => "./img/hPNEM9Y.png",
    "title" => "Borry X Liminal | Summer Fiesta",
    "dlc" => "DLC Required: None",
    "date" => "Date: 5/27/2025",
    "meetup_time" => "Meetup Time: 05:00 UTC",
    "departure_time" => "Departure Time: 06:00 UTC",
    "server" => "Server: Event Server",
    "departure" => "Departure: Geneva (and Bern - Slots)",
    "destination" => "Destination: Strasbourg (Steinbruch)",
    "confirmed" => "Attendance confirmed: 143",
    "unsure" => "Attendance unsure: 3",
    "vtcs" => "Attendance VTC's: 45",
    "link" => "https://truckersmp.com/events/26553-borry-x-liminal%7C-summer-fiesta"
  ],
  [
    "id" => 4,
    "img" => "./img/NNgx6hW.png",
    "title" => "At The Mile Event | 4 YEAR Anniversary Extravaganza!",
    "dlc" => "DLC Required: None",
    "date" => "Date: 5/28/2025",
    "meetup_time" => "Meetup Time: 16:00 UTC",
    "departure_time" => "Departure Time: 17:00 UTC",
    "server" => "Server: Event Server",
    "departure" => "Departure: Prague (Quarry + City)",
    "destination" => "Destination: Hamburg (Container Port)",
    "confirmed" => "Attendance confirmed: 137",
    "unsure" => "Attendance unsure: 6",
    "vtcs" => "Attendance VTC's: 35",
    "link" => "https://truckersmp.com/events/24149-at-the-mile-event%7C4-year-anniversary-extravaganza!"
  ],
  [
    "id" => 5,
    "img" => "./img/4iviF9z.png",
    "title" => "Local Trip to the Shops with Pean Logistics",
    "dlc" => "DLC Required: Italia",
    "date" => "Date: 5/31/2025",
    "meetup_time" => "Meetup Time: 23:00 UTC",
    "departure_time" => "Departure Time: 00:00 UTC",
    "server" => "Server: Simulation 2",
    "departure" => "Departure: Rome (Slots)",
    "destination" => "Destination: Villa San Giovanni (Hotel)",
    "confirmed" => "Attendance confirmed: 84",
    "unsure" => "Attendance unsure: 4",
    "vtcs" => "Attendance VTC's: 19",
    "link" => "https://truckersmp.com/events/28203-a-cozy-drive-in-may-with-pink-ribbon-vtc"
  ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home | PRVTC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="preload" as="video" href="./video/Pink Ribbon Virtual Trucking Company 3rd Anniversary - Mariam Media.mp4" type="video/mp4">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="./img/pinkribbon (1).png">
    <link rel="stylesheet" href="global.css">
</head>
<body>
    <?php if (isset($_GET['login']) && $_GET['login'] === 'success'): ?>
    <script>
        Swal.fire({
            icon: "success",
            title: "Login Berhasil!",
            showConfirmButton: false,
            timer: 2000
        });
    </script>
    <?php endif; ?>

    <nav class="navbar navbar-expand-lg navbar-light navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="logout.php">
            <img src="./img/pinkribbon (1).png" alt="Pink Ribbon Logo" height="40" class="d-inline-block align-top me-2">
            PRVTC
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto me-3">
                <li class="nav-item">
                    <a class="nav-link active" href="#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="apply.html">Apply</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.html">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="potm.html">Picture Of The Month</a>
                </li>
            </ul>
            <a href="https://discord.gg/prvtc" class="button" target="_blank" rel="noopener noreferrer">
            <button type="button" class="button">
                <div class="button-top">Our Discord</div>
                <div class="button-bottom"></div>
                <div class="button-base"></div>
            </button>   
            </a>
        </div>
    </div>
</nav>

<div class="position-relative" id ="home">
    <div id="hero-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000" data-bs-pause="false">
        <div class="carousel-indicators">
        <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
        <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
        </div>

        <div class="carousel-inner">
        <div class="carousel-item active c-item">
            <img src="./img/Qy4cjAZ.png" class="d-block w-100 c-img" alt="Slide 1">
        </div>
        <div class="carousel-item c-item">
            <img src="./img/wdWBvmJ.png" class="d-block w-100 c-img" alt="Slide 2">
        </div>
        <div class="carousel-item c-item">
            <img src="./img/eut2_hq_682f2ace.png" class="d-block w-100 c-img" alt="Slide 3">
        </div>
        <div class="carousel-item c-item">
            <img src="./img/pinkies_1.1.png" class="d-block w-100 c-img" alt="Slide 4">
        </div>
        <div class="carousel-item c-item">
            <img src="./img/pinkies_3.png" class="d-block w-100 c-img" alt="Slide 5">
        </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#hero-carousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#hero-carousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="carousel-caption top-0 mt-4">
        <h1 class="display-3 fw-semibold mt-5 custom-pink fade-in">Pink Ribbon Virtual Trucking Company</h1>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <p class="display-6 fw-bolder text-capitalize fade-in" style="color: rgb(223, 206, 211)">Spread your wings with the Wings of Hope!</p>
    </div>
</div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

    <div class="container">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h2 class="text-center mb-5 fw-bold">Upcoming & Attending Events</h2>
        <div class="row g-4">
            <?php foreach($articles as $article){ ?>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 card-custom">
                    <img src="<?= $article["img"]?>" class="card-img-top" alt="<?= $article["title"]?>">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?= $article["title"] ?></h5>
                        <p class="card-text">⚙️ <?= $article["dlc"] ?></p>
                        <p class="card-text">📅 <?= $article["date"] ?></p>
                        <p class="card-text">🕔 <?= $article["meetup_time"] ?></p>
                        <p class="card-text">🕕 <?= $article["departure_time"] ?></p>
                        <p class="card-text">🌐 <?= $article["server"] ?></p>
                        <p class="card-text">🚚 <?= $article["departure"] ?></p>
                        <p class="card-text">📍 <?= $article["destination"] ?></p>
                        <p class="card-text">🙋🏻‍♂️ <?= $article["confirmed"] ?></p>
                        <p class="card-text">🤔 <?= $article["unsure"] ?></p>
                        <p class="card-text">🚚 <?= $article["vtcs"] ?></p>
                    </div>
                    <div class="card-footer bg-white border-top-0 text-center">
                    <a href="<?= $article["link"] ?>" target="_blank" class="btn btn-custom">View Event</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>

        <section class="team-section">
            <div class="container">
                <div class="section-title text-center">
                    <h2>Meet Our Team</h2>
                </div>

                <div class="row">
                    <?php
                    $datas = mysqli_query($conn, "SELECT * FROM data_card");

                    foreach ($datas as $data) {
                    ?>
                    <div class="col-md-4">
                        <div class="team-card">
                            <div class="team-img position-relative">
                            <img src="<?= getImageById($data['id']) ?>" alt="Team Member" class="img-fluid">

                                <div class="team-social text-center">
                                    <a href="<?= getLinkById($data['id']) ?>" target="_blank"><i class="fa-solid fa-truck"></i></a>
                                </div>

                                <div class="team-badge"><?= htmlspecialchars($data['role']) ?></div>
                            </div>

                            <div class="team-content">
                                <h3><?= htmlspecialchars($data['name']) ?></h3>
                                <p><?= htmlspecialchars($data['badge']) ?></p>
                                <div class="team-divider"></div>
                                <p class="text-muted"><?= htmlspecialchars($data['about']) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
    </section>


        <div class="row mt-5 align-items-center">
            <div class="col-md-6">
                <img src="./img/6edb7b1a-83bb-41a3-b599-01fc12ee76bf.jpg" alt="About Pink Ribbon VTC" class="img-fluid rounded">
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold">About Our Company</h2>
                <p>PRVTC was created on 18th May 2022 by - Pink Ribbon - on a mission to spread awareness of the Pink Ribbon and its cause. With the help of the Pink Ribbon Charity Pack and using the Wings of Hope Paintjob the VTC adapted the colours slightly and made the official PRVTC Livery. </p>
                <p>The VTC is a fun, friendly and supportive atmosphere where we drive together, chat together and most importantly build a friendship as strong as the VTC. Every day we all learn something new about improving the VTC and making it a better experience for everyone who is apart of the PRVTC Community and hope for you to be along the ride of the PRVTC journey!</p>
            </div>
        </div>
    </div>

    <section id="partners" class="py-5">
        <div class="container text-center">
            <h2 class="fw mb-4 fw-bold">Our Partners</h2>
            <div id="partnerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2500">
            <div class="carousel-inner">
                <div class="carousel-item active">
                <div class="d-flex justify-content-center gap-4 flex-wrap">
                    <a href="https://www.hej-logistics.com/" target="_blank">
                    <img src="./img/hej.jpg" class="partner-logo d-block" alt="Hej Logistic" style="height:100px;">
                    </a>
                    <a href="https://tccrevent.wixsite.com/tccrevent" target="_blank">
                    <img src="./img/highway.jpg" class="partner-logo d-block" alt="Highway Nomads" style="height:100px;">
                    </a>
                    <a href="https://globaltrucking.uk/" target="_blank">
                    <img src="./img/global.jpg" class="partner-logo d-block" alt="Global Trucking" style="height:100px;">
                    </a>
                    <a href="https://plvtc.com/" target="_blank">
                    <img src="./img/pean.jpg" class="partner-logo d-block" alt="Pean Logistic" style="height:100px;">
                    </a>
                    <a href="https://atmlogisticsvtc.wixsite.com/atmvtc" target="_blank">
                    <img src="./img/atml.png" class="partner-logo d-block" alt="At The Mile Logistic" style="height:100px;">
                    </a>
                    <a href="https://goldenphoenixexpressvtc.com/" target="_blank">
                    <img src="./img/phoenix.jpg" class="partner-logo d-block" alt="Golden Phoenix Logistic" style="height:100px;">
                    </a>
                    <a href="https://www.twistedtransport.co.uk/" target="_blank">
                    <img src="./img/twisted.jpg" class="partner-logo d-block" alt="Twisted Transport" style="height:100px;">
                    </a>
                </div>
                </div>
                <div class="carousel-item">
                <div class="d-flex justify-content-center gap-4 flex-wrap">
                    <a href="https://nowt.cc/" target="_blank">
                    <img src="./img/nowt.jpg" class="partner-logo d-block" alt="Nowt" style="height:100px;">
                    </a>
                    <a href="https://www.borry-logistics.eu/" target="_blank">
                    <img src="./img/borry.jpg" class="partner-logo d-block" alt="Borry Logistic" style="height:100px;">
                    </a>
                    <a href="https://truckersmp.com/vtc/58774" target="_blank">
                    <img src="./img/gtlegion.jpg" class="partner-logo d-block" alt="GT Legion" style="height:100px;">
                    </a>
                    <a href="https://alpinevtc.com/" target="_blank">
                    <img src="./img/alpine.jpg" class="partner-logo d-block" alt="Alpine Cargo" style="height:100px;">
                    </a>
                    <a href="https://truckersmp.com/vtc/70142" target="_blank">
                    <img src="./img/ieg.png" class="partner-logo d-block" alt="IEG - Group" style="height:100px;">
                    </a>
                    <a href="https://novaeravtc.wixsite.com/nova-era-transportes" target="_blank">
                    <img src="./img/nova.png" class="partner-logo d-block" alt="Nova Era Transportes" style="height:100px;">
                    </a>
                    <a href="https://destinyvtc.wixsite.com/my-site" target="_blank">
                    <img src="./img/destiny.png" class="partner-logo d-block" alt="Destiny VTC" style="height:100px;">
                    </a>
                </div>
                </div>
            </div>
            </div>
        </div>
    </section>

    <section class="bg-light mt-5 py-5">
        <div class="container text-center">
            <div class="row">
            <div class="col-md-4">
                <h3 class="text-pink count" data-target="142">0</h3>
                <p>Members</p>
            </div>
            <div class="col-md-4">
                <h3 class="text-pink count" data-target="1083">0</h3>
                <p>Community Members</p>
            </div>
            <div class="col-md-4">
                <h3 class="text-pink count" data-target="1173">0</h3>
                <p>Convoys Attended</p>
            </div>
            </div>
        </div>
    </section>


    <footer class="text-center py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h1 class="fw-bold">PINK RIBBON VTC</h1>
                </div>

                <div class="col-md-4 mb-4">
                    <h4 class="fw-bold text-uppercase">Information</h4>
                    <ul class="fs-6 list-unstyled small">
                        <li><a href="imprint.html" class="text-dark">Imprint</a></li>
                        <li><a href="privacy.html" class="text-dark">Privacy Policy</a></li>
                        <li><a href="anniversary.html" class="text-dark">Anniversary</a></li>
                        <li><a href="data.php" class="text-dark">Data</a></li>
                    </ul>
                </div>

                <div class="col-md-4 mb-4">
                    <h4 class="fw-bold text-uppercase">Other Links</h4>
                    <ul class="fs-6 list-unstyled small">
                        <li><a href="index.php" class="text-dark">Home</a></li>
                        <li><a href="apply.html" class="text-dark">Apply</a></li>
                        <li><a href="contact.html" class="text-dark">Contact</a></li>
                        <li><a href="potm.html" class="text-dark">Picture Of The Month</a></li>
                    </ul>
                </div>
            </div>
            <div class="text-center pt-3 border-top border-secondary mt-4">
                <small class="fs-6 text-dark text-secondary">&copy; 2025 Pink Ribbon Virtual Trucking Company. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <script>
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                navLinks.forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>


    <script>
        window.addEventListener("scroll", function () {
            const navbar = document.querySelector(".navbar-custom");
            if (window.scrollY > 600) {
                navbar.style.backgroundColor = "rgb(223, 206, 211)";
                navbar.classList.add("scrolled");
            } else {
                navbar.style.backgroundColor = "transparent";
                navbar.classList.remove("scrolled");
            }
        });
</script>

    <script>
        const counters = document.querySelectorAll('.count');
        const speed = 200;

        const animateCounter = (counter) => {
            const target = +counter.getAttribute('data-target');
            let count = 0;
            const increment = target / speed;

            const update = () => {
            count += increment;
            if (count < target) {
                counter.innerText = Math.ceil(count);
                requestAnimationFrame(update);
            } else {
                counter.innerText = target + "+";
            }
            };

            update();
        };

        const options = {
            threshold: 0.5, 
        };

        counters.forEach(counter => {
            let started = false;

            const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !started) {
                started = true;
                animateCounter(counter);
                observer.unobserve(counter); 
                }
            });
            }, options);

            observer.observe(counter);
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>