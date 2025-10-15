<!DOCTYPE html>
<html lang="en">

<head>
    <title>EquityEdge</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

    <style>
        body {
            background:
                color: #fff;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background: none;
            backdrop-filter: blur(5px);

        }

        .navbar-brand {
            font-weight: 700;
            font-style: italic;
            font-size: 1.6rem;
        }

        .nav-link {
            color: white !important;
            margin: 0 10px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #00a7dae2 !important;
        }

        .ticker-section {
            background: none;
            padding: 5px 0;
        }

        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 4rem 1.5rem;
            background: url('/images/chart-bg.png') no-repeat center center/cover;
        }

        .hero h1 {
            font-weight: 800;
            font-size: clamp(2rem, 5vw, 4rem);
            color: #fff;
        }

        .hero p {
            max-width: 650px;
            margin: 1rem auto;
            font-size: clamp(0.9rem, 2vw, 1.1rem);
            color: #d0d7e3;
        }

        .hero button {
            background: linear-gradient(90deg, #0079ff, #00c2ff);
            border: none;
            padding: 0.8rem 2rem;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 50px;
            color: white;
            margin-top: 1rem;
            transition: 0.3s;
        }

        .hero button:hover {
            background: linear-gradient(90deg, #00c2ff, #0079ff);
        }

        /* Footer */
        footer {
            background-color: #071229;
            text-align: center;
            padding: 20px 10px;
            font-size: 0.9rem;
            color: #9db1c8;
        }

        /* Mobile adjustments */
        @media (max-width: 768px) {
            .nav-link {
                text-align: center;
                padding: 10px 0;
            }

            .hero {
                padding: 3rem 1rem;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 0.95rem;
            }
        }

        .myMoveClass {
            display: inline-block;
            animation: floatText 2s infinite alternate;
        }

        @keyframes floatText {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-5px);
            }
        }
    </style>

</head>

<body>

    <div class="tradingview-widget-container" style="height: 30px;">
        <div class="tradingview-widget-container__widget"></div>
        <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
            {
                "symbols": [{
                        "proName": "OANDA:XAUUSD",
                        "title": "XAU/USD"
                    },
                    {
                        "proName": "FX_IDC:USDEUR",
                        "title": "USD/EUR"
                    },
                    {
                        "proName": "FX_IDC:USDGBP",
                        "title": "USD/GBP"
                    },
                    {
                        "proName": "INDEX:DJI",
                        "title": "US30 (Dow Jones)"
                    },
                    {
                        "proName": "TVC:USOIL",
                        "title": "USOIL (Crude Oil)"
                    }
                ],
                "showSymbolLogo": true,
                "colorTheme": "light",
                "isTransparent": false,
                "displayMode": "adaptive",
                "locale": "en"
            }
        </script>
    </div>

    <header
        style="height: 570px; background-image: url('images/Graph Photos - Download Free High-Quality Pictures _ Freepik.jpg'); background-repeat: no-repeat; background-size: cover; padding-bottom: 50px">
        <nav class="navbar navbar-expand-lg navbar-dark 'px-4 py-3'">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">EquityEdge</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
                        <li class="nav-item"><a href="/aboutus" class="nav-link">About Us</a></li>
                        <li class="nav-item"><a href="/services" class="nav-link">Services</a></li>
                        <li class="nav-item"><a href="/signal" class="nav-link">Signals</a></li>
                        <li class="nav-item"><a href="/contact" class="nav-link">Contact Us</a></li>
                    </ul>
                </div>
            </div>
        </nav>



        <div class="container text-center text-md-start py-5" style="margin-top: 80px;">
            <div class="row">
                <div class="col-12 col-md-8">

                    <!-- Heading -->
                    <h1 class="fw-bolder text-white text-center"
                        style="font-size: clamp(2rem, 5vw, 3.5rem); line-height: 1.2;">
                        D<i class="myMoveClass" style="font-style: normal;">O</i>N'T
                        <i class="myMoveClass" style="font-style: normal;">M</i>ISS
                        <i class="myMoveClass" style="font-style: normal;">T</i>HIS OPPORTUNITY
                    </h1>

                    <!-- Subtitle -->
                    <h5 class="mt-3 fw-light text-white text-center"
                        style="font-size: clamp(0.9rem, 2.5vw, 1.1rem); font-family:'Franklin Gothic Medium','Arial Narrow',Arial,sans-serif;">
                        Diversify Your Investments By Finding The Best Teachers And Organizations To Make Your Decisions
                        Remarkable And Memorable!
                    </h5>

                    <!-- Button -->
                    <div class="d-grid gap-2 col-10 col-sm-8 col-md-6 mx-auto mt-4">
                        <a href="https://www.metatrader5.com" target="_blank" class="btn text-white fw-bold shadow"
                            style="font-size: 19px; background: linear-gradient(to right, #00507b, #557a8b); border: none; border-radius: 10px; padding: 10px;">
                            START NOW
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </header>

    <div class="container" style="margin-top: 80px;">
        <div class="row">
            <div class="col-12 col-md-6 text-center text-md-start">
                <h1 style="font-size: 2.5rem; font-weight: bold; color: #285c73;">
                    <p><i style="font-style: normal; color: red;">.. ____ </i>WHO WE ARE</p>
                </h1>
                <h1 style="font-size: 3.5rem; font-weight: bolder; color: #707070;">ABOUT US</h1>
                <h5 style="line-height: 1.8; color: #515151; font-size: 1rem;">
                    WE BRING HIGH PROFIT BY MANAGING YOUR INVESTMENTS. Our team consists of experienced and
                    self-sufficient traders, marketing professionals and technical experts. We declare that this current
                    offer is available to everyone with our minimum requirements...
                </h5>
                <div class="d-grid gap-2 col-12 col-md-6 mx-auto mx-md-0 mt-3">
                    <button class="btn"
                        style="width: 100%; border-radius: 22px; background-color: #325462; color: rgb(255, 255, 255); padding: 10px; font-size: 17px; font-weight: bold;">
                        FIND OUT MORE
                    </button>
                </div>
            </div>
            <div class="col-12 col-md-6 mt-5 mt-md-0">
                <div class="row g-4 justify-content-center">


                    <div class="col-12 col-sm-6">
                        <div class="card shadow text-center h-100"
                            style="padding: 30px; background: linear-gradient(to bottom, #191654, #43C6AC); border-radius: 15px; border: none;">
                            <div class="card-body">
                                <i class="fa-solid fa-sack-dollar mb-3"
                                    style="font-size: 70px; color: #ffffff; display: block;"></i>
                                <h5 class="card-title fw-bold text-white mb-3" style="font-size: 20px;">
                                    Licensed & Certified
                                </h5>
                                <p class="card-text text-white" style="font-weight: 600; font-size: 16px;">
                                    Our statistics over the term has proven that we're a profitable organization.
                                    We work for you and make you profitable!
                                </p>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-sm-6">
                        <div class="card shadow text-center h-100"
                            style="padding: 30px; background: linear-gradient(to top, #191654, #43C6AC); border-radius: 15px; border: none;">
                            <div class="card-body">
                                <i class="fa-solid fa-hand-holding-dollar mb-3"
                                    style="font-size: 70px; color: #ffffff; display: block;"></i>
                                <h5 class="card-title fw-bold text-white mb-3" style="font-size: 20px;">
                                    Savings & Investments
                                </h5>
                                <p class="card-text text-white" style="font-weight: 600; font-size: 16px;">
                                    With regulatory licenses across jurisdictions, we ensure a hassle-free
                                    trading experience that makes you profitable and successful!
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="container-fluid" style="background: #dbdbdb; margin-top: 100px; padding: 50px 0;">
        <div class="row align-items-center">
            <div class="col-12 col-md-4 text-center">
                <img class="img-fluid ibtimg rounded-5" src="images/wallpaper.png" alt=""
                    style="max-width: 300px; margin-top: 20px;">
            </div>
            <div class="col-12 col-md-8">
                <div class="card rounded-3 shadow border-0" style="margin-top: 40px; position: relative;">
                    <div
                        style="position: absolute; top: -10px; left: -10px; background: #012e97; color: white; padding: 5px 12px; border-radius: 8px; font-weight: bold;">
                        1</div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-2 text-center my-3">
                                <i class="fa-solid fa-money-bill-transfer"
                                    style="font-size: 80px; color: #1e3f4e;"></i>
                            </div>
                            <div class="col-12 col-md-10 text-center text-md-start">
                                <h3 style="font-weight: 700; color: #060606;">Stable & Profitable</h3>
                                <p class="mt-3" style="font-size: 17px; color: #1e3f4e; line-height: 1.6;">
                                    Experienced business owners and managers know that three things are necessary to
                                    ensure the long-term success of any business: <strong>growth</strong>,
                                    <strong>profit</strong>, and <strong>stability</strong>.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card rounded-3 shadow border-0" style="margin-top: 40px; position: relative;">
                    <div
                        style="position: absolute; top: -10px; left: -10px; background: #012e97; color: white; padding: 5px 12px; border-radius: 8px; font-weight: bold;">
                        2</div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-2 text-center my-3">
                                <i class="fa-solid fa-money-bill-trend-up"
                                    style="font-size: 80px; color: #1e3f4e;"></i>
                            </div>
                            <div class="col-12 col-md-10 text-center text-md-start">
                                <h3 style="font-weight: 700; color: #060606;">Referral Program</h3>
                                <p class="mt-3" style="font-size: 17px; color: #1e3f4e; line-height: 1.6;">
                                    A referral program is an organized process in which customers are rewarded for
                                    spreading the word. This can lead to increased <strong>growth</strong>,
                                    <strong>profit</strong>, and <strong>stability</strong>.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="mt-5 mb-3"
                    style="color:rgb(83, 105, 92); font-size: clamp(2rem, 5vw, 3.5rem); font-weight:600; font-family:'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;">
                    <i style="color: red; font-style: normal;">___ </i>Investment plans
                </h1>
                <h1 class="mb-5"
                    style="color:black; font-weight:bold; font-size: clamp(3rem, 7vw, 4.5rem); font-family: Arial, Helvetica, sans-serif;">
                    Grab Our Mega Packages
                </h1>
                <p
                    style="margin-top: -30px; color: #000; font-size: 15px; font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif; font-weight: 600; color: #00507b;">
                    CHOOSE THE BEST INVESTMENTS PLAN THAT SUITS YOU
                </p>
            </div>
        </div>

        <div class="row mt-4 justify-content-center g-4">
            <div class="col-12 col-md-6 col-lg-4 d-flex">
                <div class="card rounded-4 shadow flex-grow-1"
                    style="border:2px solid gray; background-color: #f5f5f5; color: #000000; padding: 20px; transition: all 0.4s ease; text-align: center; font-family: Arial, sans-serif;">
                    <div class="card-body mt-3">
                        <h2 style="font-weight: bold; font-family:Georgia, 'Times New Roman', Times, serif;">Physical
                            Classes</h2>
                        <h5
                            style="font-weight:400; font-family:Georgia, 'Times New Roman', Times, serif; margin-top: 20px;">
                            Limited Seats</h5>
                        <h1
                            style="font-family: Georgia, 'Times New Roman', Times, serif; font-weight: bolder; margin-top: 20px;">
                            60$</h1>
                        <h6
                            style="font-weight:400; font-family:Georgia, 'Times New Roman', Times, serif; margin-top: 20px; color: #5f5f5f;">
                            Per Person / Course</h6>
                        <h3 style="font-size: 20px; font-weight:bold; color: #5e676b; margin-top: 20px;"><i
                                style="font-size: 30px; font-style: normal;"> . </i> Major Forex Pairs </h3>
                        <h3 style="font-size: 20px; font-weight:bold; color: #5e676b; margin-top: 5px;"><i
                                style="font-size: 30px; font-style: normal;"> . </i> Major Forex Pairs </h3>
                        <h3 style="font-size: 20px; font-weight:bold; color: #5e676b; margin-top: 5px;"><i
                                style="font-size: 30px; font-style: normal;"> . </i> Major Forex Pairs </h3>
                        <h3 style="font-size: 20px; font-weight:bold; color: #5e676b; margin-top: 5px;"><i
                                style="font-size: 30px; font-style: normal;"> . </i> Major Forex Pairs </h3>
                        <a href="https://wa.me/923308461933?text=Hello%20I%20want%20to%20know%20more%20about%20your%20services"
                            target="_blank">
                            <button
                                style="width: 100%; border-radius: 22px; color: white; border: none; margin-top: 20px; font-size: 24px; padding: 3px; font-weight: bold; text-align: center; background: linear-gradient(to left, #1a3230, #585f61); height: 43px;">Enroll
                                Now</button>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 d-flex">
                <div class="card rounded-4 shadow flex-grow-1"
                    style="border:2px solid gray; background-color: #f5f5f5; color: #000000; padding: 20px; transition: all 0.4s ease; text-align: center; font-family: Arial, sans-serif;">
                    <div class="card-body mt-3">
                        <h2 style="font-weight: bold; font-family:Georgia, 'Times New Roman', Times, serif;">Online
                            Classes</h2>
                        <h5
                            style="font-weight:400; font-family:Georgia, 'Times New Roman', Times, serif; margin-top: 20px;">
                            Limited Seats</h5>
                        <h1
                            style="font-family: Georgia, 'Times New Roman', Times, serif; font-weight: bolder; margin-top: 20px;">
                            60$</h1>
                        <h6
                            style="font-weight:400; font-family:Georgia, 'Times New Roman', Times, serif; margin-top: 20px; color: #5f5f5f;">
                            Per Person / Course</h6>
                        <h3 style="font-size: 20px; font-weight:bold; color:  #5e676b; margin-top: 20px;"><i
                                style="font-size: 30px; font-style: normal;"> . </i> Major Forex Pairs </h3>
                        <h3 style="font-size: 20px; font-weight:bold; color:  #5e676b; margin-top: 5px;"><i
                                style="font-size: 30px; font-style: normal;"> . </i> Major Forex Pairs </h3>
                        <h3 style="font-size: 20px; font-weight:bold; color:  #5e676b; margin-top: 5px;"><i
                                style="font-size: 30px; font-style: normal;"> . </i> Major Forex Pairs </h3>
                        <h3 style="font-size: 20px; font-weight:bold; color:  #5e676b; margin-top: 5px;"><i
                                style="font-size: 30px; font-style: normal;"> . </i> Major Forex Pairs </h3>
                        <a href="https://wa.me/923308461933?text=Hello%20I%20want%20to%20know%20more%20about%20your%20services"
                            target="_blank">
                            <button
                                style="width: 100%; border-radius: 22px; color: white; border: none; margin-top: 20px; font-size: 24px; padding: 3px; font-weight: bold; text-align: center; background: linear-gradient(to left,#1a3230, #585f61); height: 43px;">Enroll
                                Now</button>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 d-flex">
                <div class="card rounded-4 shadow flex-grow-1"
                    style="border:2px solid gray; background-color: #f5f5f5; color: #000000; padding: 20px; transition: all 0.4s ease; text-align: center; font-family: Arial, sans-serif;">
                    <div class="card-body mt-3">
                        <h2 style="font-weight: bold; font-family:Georgia, 'Times New Roman', Times, serif;">Premium
                            Group</h2>
                        <h5
                            style="font-weight:400; font-family:Georgia, 'Times New Roman', Times, serif; margin-top: 20px;">
                            Limited Seats</h5>
                        <h1
                            style="font-family: Georgia, 'Times New Roman', Times, serif; font-weight: bolder; margin-top: 20px;">
                            20$</h1>
                        <h6
                            style="font-weight:400; font-family:Georgia, 'Times New Roman', Times, serif; margin-top: 20px; color: #5f5f5f;">
                            Per Person / Month</h6>
                        <h3 style="font-size: 20px; font-weight:bold; color:  #5e676b; margin-top: 20px;"><i
                                style="font-size: 30px; font-style: normal;"> . </i> Major Forex Pairs </h3>
                        <h3 style="font-size: 20px; font-weight:bold; color:  #5e676b; margin-top: 5px;"><i
                                style="font-size: 30px; font-style: normal;"> . </i> Major Forex Pairs </h3>
                        <h3 style="font-size: 20px; font-weight:bold; color:  #5e676b; margin-top: 5px;"><i
                                style="font-size: 30px; font-style: normal;"> . </i> Major Forex Pairs </h3>
                        <h3 style="font-size: 20px; font-weight:bold; color:  #5e676b; margin-top: 5px;"><i
                                style="font-size: 30px; font-style: normal;"> . </i> Major Forex Pairs </h3>
                        <a href="https://wa.me/923308461933?text=Hello%20I%20want%20to%20know%20more%20about%20your%20services"
                            target="_blank">
                            <button
                                style="width: 100%; border-radius: 22px; color: white; border: none; margin-top: 20px; font-size: 24px; padding: 3px; font-weight: bold; text-align: center; background: linear-gradient(to left,#063833c0, #585f61); height: 43px;">Enroll
                                Now</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer
        style="background-image: radial-gradient(circle farthest-corner at -24.7% -47.3%, rgba(6, 130, 165, 1) 0%, rgba(34, 48, 86, 1) 66.8%, rgb(16, 25, 45) 100.2%); padding: 40px 20px; border-radius: 10px; margin-top: 50px;">
        <div class="container d-flex flex-wrap justify-content-between g-4"
            style="max-width: 1200px; margin: 0 auto;">
            <div style="flex: 1 1 220px; min-width: 200px; text-align: center;">
                <div style="font-size: 1.8em; font-weight: bold; color: #fff; margin-bottom: 20px;">EquityEdge</div>
                <div style="display: flex; justify-content: center; gap: 15px;">
                    <a href="" style="color: #ccc; font-size: 22px;"><i
                            class="fa-brands fa-instagram"></i></a>
                    <a href="" style="color: #ccc; font-size: 22px;"><i class="fa-brands fa-facebook"></i></a>
                    <a href="" style="color: #ccc; font-size: 22px;"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="" style="color: #ccc; font-size: 22px;"><i class="fa-brands fa-discord"></i></a>
                </div>
            </div>
            <div style="flex: 1 1 220px; min-width: 200px; text-align: center;">
                <h3
                    style="color: #fff; margin-bottom: 15px; font-size: 1.2em; border-bottom: 1px solid #3a4; padding-bottom: 5px;">
                    Links</h3>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li><a href="#" style="color: #ccc; text-decoration: none; transition: color 0.3s;">Blog</a>
                    </li>
                    <li><a href="#"
                            style="color: #ccc; text-decoration: none; transition: color 0.3s;">Contact</a></li>
                    <li><a href="#" style="color: #ccc; text-decoration: none; transition: color 0.3s;">Sign
                            Up</a></li>
                    <li><a href="#" style="color: #ccc; text-decoration: none; transition: color 0.3s;">Sign
                            In</a></li>
                </ul>
            </div>
            <div style="flex: 1 1 220px; min-width: 200px; text-align: center;">
                <h3
                    style="color: #fff; margin-bottom: 15px; font-size: 1.2em; border-bottom: 1px solid #3a4; padding-bottom: 5px;">
                    Other Links</h3>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li><a href="#"
                            style="color: #ccc; text-decoration: none; transition: color 0.3s;">About</a></li>
                    <li><a href="#"
                            style="color: #ccc; text-decoration: none; transition: color 0.3s;">Service</a></li>
                    <li><a href="#"
                            style="color: #ccc; text-decoration: none; transition: color 0.3s;">Privacy</a></li>
                    <li><a href="#" style="color: #ccc; text-decoration: none; transition: color 0.3s;">Cookie
                            Policy</a></li>
                    <li><a href="#"
                            style="color: #ccc; text-decoration: none; transition: color 0.3s;">Disclaimer</a></li>
                    <li><a href="#" style="color: #ccc; text-decoration: none; transition: color 0.3s;">AML
                            Policy</a></li>
                    <li><a href="#" style="color: #ccc; text-decoration: none; transition: color 0.3s;">Terms of
                            Service</a></li>
                </ul>
            </div>
            <div style="flex: 1 1 220px; min-width: 200px; text-align: center;">
                <h3
                    style="color: #fff; margin-bottom: 15px; font-size: 1.2em; border-bottom: 1px solid #3a4; padding-bottom: 5px;">
                    Contact us</h3>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="color: #ccc;">Mob no........</li>
                    <li style="color: #ccc;">Address....</li>
                    <li><a href="mailto:equityedge@gmail.com"
                            style="color: #ccc; text-decoration: none;">equityedge@gmail.com</a></li>
                </ul>
            </div>
        </div>
        <div
            style="border-top: 1px solid #444; margin-top: 30px; padding-top: 15px; text-align: center; font-size: 0.9em; color: #aaa;">
            &copy; 2025 equityedge All Rights Reserved.
        </div>
    </footer>

    <script type="text/javascript" src="https://s3.tradingview.com/tv.js"></script>



    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
    </script>

</body>

</html>
