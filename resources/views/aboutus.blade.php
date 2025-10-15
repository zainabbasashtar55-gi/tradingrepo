<!doctype html>
<html lang="en">

<head>
    <title>EquityEdge - About Us</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        .navbar {
            background: none;
            backdrop-filter: (5px);
            position: absolute;
            margin-top: 30px;
        }

        .navbar-brand {
            font-weight: 700;
            font-style: italic;
            font-size: 1.6rem;
            color: rgb(255, 255, 255) !important;
        }

        .nav-link {
            color: rgb(255, 255, 255) !important;
            margin: 0 10px;
            transition: 0.3s;
            font-weight: 600;
            font-size: 1.1rem;
            ffont-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin-left: 30px;
        }

        .nav-link:hover {
            color: #00a7dae2 !important;
        }

        .ticker-section {
            background: none;
            padding: 5px 0;
        }

        *,
        *:before,
        *:after {
            box-sizing: border-box;
        }

        html {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100%;
        }

        .logo-container {
            position: relative;
            display: inline-block;
        }

        .logo-container::before {
            content: "";
            position: absolute;
            top: calc(100% - 2px);
            width: 30%;
            height: 4px;
            transform-origin: center center;
            transform: scaleX(0);
            animation: line-animation 3s ease infinite alternate;
        }

        #page-logo {
            font: bold 3rem 'Arial', sans-serif;
            color: white;
            animation: clip-path-reveal-1 3s ease infinite alternate;
            word-break: break-word;
            font-size: 50px;
            margin-left: 500px;
        }

        @media (max-width: 768px) {
            #page-logo {
                font-size: 2.5rem;
                margin-left: 0;
            }
        }

        @keyframes line-animation {
            0% {
                transform: scaleX(0);
            }

            15% {
                transform: scaleX(0);
            }

            20%,
            25% {
                transform: scaleX(1);
                top: calc(100% - 2px);
            }

            50% {
                transform: scaleX(1);
                top: 0px;
            }

            70% {
                transform: scaleX(0.2);
                top: 0px;
            }

            80%,
            100% {
                transform: scaleX(0.2);
                top: 0px;
            }
        }

        @keyframes clip-path-reveal-1 {

            0%,
            25% {
                clip-path: polygon(0 100%, 100% 100%, 100% 100%, 0% 100%);
            }

            50% {
                clip-path: polygon(0 0, 100% 0, 100% 100%, 0% 100%);
            }
        }

        footer {
            background-image: radial-gradient(circle farthest-corner at -24.7% -47.3%, rgba(6, 130, 165, 1) 0%, rgba(34, 48, 86, 1) 66.8%, rgb(16, 25, 45) 100.2%);
            padding: 40px 20px;
            border-radius: 10px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 40px;
        }

        .footer-column {
            flex: 1 1 220px;
            min-width: 200px;
        }

        .footer-column h3 {
            color: #fff;
            margin-bottom: 15px;
            font-size: 1.2em;
            border-bottom: 1px solid #3a4;
            padding-bottom: 5px;
        }

        .footer-column ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-column ul li {
            margin-bottom: 10px;
        }

        .footer-column ul li a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-column ul li a:hover {
            color: #fff;
        }

        .footer-logo {
            font-size: 1.8em;
            font-weight: bold;
            color: #fff;
            margin-bottom: 20px;
        }

        .social-icons a {
            display: inline-block;
            color: #ccc;
            margin-right: 15px;
            font-size: 1em;
            text-decoration: none;
            transition: color 0.3s;
        }

        .social-icons a:hover {
            color: #fff;
        }

        .bottom-bar {
            border-top: 1px solid #444;
            margin-top: 30px;
            padding-top: 15px;
            text-align: center;
            font-size: 0.9em;
            color: #aaa;
        }

        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column;
                gap: 20px;
                align-items: center;
            }

            .footer-column {
                text-align: center;
            }

            .social-icons {
                justify-content: center;
            }
        }

        /* 🔹 Responsive image tweaks */
        @media (max-width: 768px) {
            .col-md-4 img {
                width: 100%;
                height: auto !important;
                margin-top: 20px !important;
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


    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent px-3 py-2 mt-5">
        <div class="container-fluid">
            <a class="navbar-brand text-dark" href="#">EquityEdge</a>
            <button class="navbar-toggler bg-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav mx-5">
                    <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="/aboutus" class="nav-link">About Us</a></li>
                    <li class="nav-item"><a href="/services" class="nav-link">Services</a></li>
                    <li class="nav-item"><a href="/signal" class="nav-link">Signals</a></li>
                    <li class="nav-item"><a href="/contact" class="nav-link">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid p-0"
        style="background-image: url('{{ asset('images/about.jpeg') }}'); 
            background-size: cover; 
            background-repeat: no-repeat;">

        <div class="row justify-content-center mx-0">
            <!-- Page Logo -->
            <div class="col-12 " style="margin-top: 115px;">
                <h1 id="page-logo" style="color: white; font-size: clamp(2rem, 5vw, 3.5rem);">About Us</h1>
            </div>

            <!-- Card -->
            <div class="col-11 col-md-8 col-lg-6 mb-5 px-0">
                <div class="card text-center"
                    style="background-color: rgba(0,0,0,0.6); 
                        border: none; 
                        border-radius: 10px; 
                        box-shadow: 2px 2px 8px rgb(224, 224, 224); 
                        backdrop-filter: blur(10px); 
                        -webkit-backdrop-filter: blur(10px); 
                        padding: 20px; width: 100%;">

                    <!-- Icon -->
                    <i class="fa-solid fa-sack-dollar"
                        style="font-size: clamp(3rem, 8vw, 5rem); color: #ffffff; margin-bottom: 20px;"></i>

                    <!-- Card Body -->
                    <div class="card-body px-2">
                        <h5
                            style="font-size: clamp(1rem, 2.5vw, 1.25rem); font-weight: bold; color: white; margin-bottom: 15px;">
                            Welcome to Equity Edge – a dedicated team of professional traders, mentors, and analysts
                            committed to helping you succeed in financial markets.
                        </h5>
                        <h6 style="font-size: clamp(0.9rem, 2.2vw, 1rem); font-weight: 400; color: white;">
                            Our team consists of experienced and self-sufficient traders, marketing professionals, and
                            technical experts.
                        </h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Optional CSS to ensure no horizontal scrollbar -->
    <style>
        body {
            overflow-x: hidden;
        }
    </style>

    <div class="container" style="margin-top: 100px;">
        <div class="row">
            <div class="col-md-8">
                <h4
                    style="font-weight: bold;font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;color: rgb(53, 76, 95);">
                    We Specialize in:
                </h4>
                <h4
                    style="font-weight: bold;font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;color: rgb(53, 76, 95);">
                    Accurate Forex Signals
                </h4>
                <h6
                    style="line-height: 1.6;font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;font-size: 17px;color: rgb(53, 76, 95);">
                    real time trade ideas with proper risk reward ratios ,curatd by our expert analysts.Accurate Forex
                    signals are expert-generated trade recommendations that help traders decide when to buy or sell
                    currency pairs. These signals are based on in-depth market analysis, technical indicators, and
                    economic news — aimed at increasing trading success with minimal guesswork.
                </h6>

                <h4
                    style="font-weight: bold;font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;color: rgb(53, 76, 95);margin-top: 40px;">
                    1-ON-1 Membership
                </h4>
                <h6
                    style="line-height: 1.6;font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;font-size: 17px;color: rgb(53, 76, 95);">
                    Personalized guidence and feedbacks to accelerate your growth and avoid costly mistakes.our team
                    follows a trading approach, focusing on short-term oppertunaties driven by price actions,technical
                    patterns and solid risk management. we are not here to promise realistic profits - we are here to
                    built consistent,discplined and independent traders.

                    <h4
                        style="font-weight: bold;font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;color: rgb(53, 76, 95);margin-top: 40px;">
                        Daily Market Insights

                    </h4>
                    <h6
                        style="line-height: 1.6;font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;font-size: 17px;color: rgb(53, 76, 95);">
                        Technical breakdowns ,market outlooks,and smart trading strategies shared by our team.at
                        EquityEdge we believe in transparency ,community and continuous improvement.we have helped
                        hundered of traders around the world ,and we are ready to help u too.</h6>
            </div>
            <div class="col-md-4">
                <img src="{{ asset('images/oip2.png') }}" class="img-fluid " style="margin-top: -50px;height: 300px;"
                    alt="">
                <img src="{{ asset('images/oip4.png') }}" class="img-fluid " style="margin-top: 50px;height: 300px;"
                    alt="">

            </div>


        </div>
    </div>

    <div class="container-fluid mb-5" style="margin-top: 80px; background-color: rgb(243, 243, 243);">
        <div class="row justify-content-center align-items-center">
            <!-- Left Text Section -->
            <div class="col-11 col-md-6 mb-5 mb-md-0">
                <h1 style="font-size: clamp(1.5rem, 4vw, 2rem); font-weight: bold; color: #285c73;">
                    <i style="font-style: normal; color: red;">.. ____ </i>WHO WE ARE
                </h1>
                <h1 style="font-size: clamp(2rem, 5vw, 3.5rem); font-weight: bolder; color: #171717; margin-top: 0;">
                    ABOUT US
                </h1>
                <h5 style="line-height: 1.8; color: #515151; font-size: clamp(0.9rem, 2.2vw, 1rem);">
                    WE BRING HIGH PROFIT BY MANAGING YOUR INVESTMENTS. Our team consists of experienced and
                    self-sufficient traders, marketing professionals and technical experts. We declare that this
                    current offer is available to everyone with our minimum requirements...
                </h5>
                <button class="btn mt-3"
                    style="width: 70%; max-width: 200px; border-radius: 22px; background-color: #325462; color: #fff; padding: 10px; font-size: clamp(0.9rem, 2vw, 1rem); font-weight: bold;">
                    FIND OUT MORE
                </button>
            </div>

            <!-- Right Cards Section -->
            <div class="col-11 col-md-6">
                <div class="row g-4">
                    <!-- Card 1 -->
                    <div class="col-12 col-sm-6">
                        <div class="card text-center"
                            style="background: linear-gradient(to top, #182848, #2c3953); 
                                padding: 20px; border-radius: 10px; 
                                box-shadow: 0 4px 12px rgba(0,0,0,0.2); height: 100%;">
                            <i class="fa-solid fa-sack-dollar"
                                style="font-size: clamp(3rem, 6vw, 4rem); color: white; margin-bottom: 15px;"></i>
                            <h5 style="font-weight: bold; color: white; font-size: clamp(1rem, 2.2vw, 1.25rem);">
                                Licensed & Certified</h5>
                            <p style="font-weight: 600; font-size: clamp(0.9rem, 2vw, 1rem); color: white;">
                                Our statistics over the term have proven that we're a profitable organization. We work
                                for you and make you profitable!
                            </p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-12 col-sm-6">
                        <div class="card text-center"
                            style="background: linear-gradient(to top, #243B55, #141E30); 
                                padding: 20px; border-radius: 10px; 
                                box-shadow: 0 4px 12px rgba(0,0,0,0.2); height: 100%;">
                            <i class="fa-solid fa-hand-holding-dollar"
                                style="font-size: clamp(3rem, 6vw, 4rem); color: white; margin-bottom: 15px;"></i>
                            <h5 style="font-weight: bold; color: white; font-size: clamp(1rem, 2.2vw, 1.25rem);">Savings
                                & Investments</h5>
                            <p style="font-weight: 600; font-size: clamp(0.9rem, 2vw, 1rem); color: white;">
                                With regulatory licenses across jurisdictions, we ensure hassle-free trading, making you
                                profitable and successful!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <footer>
        <div class="footer-container mb-4 mt-5" style="border-radius:10px;">

            <div class="footer-column">
                <div class="footer-logo">EquityEdge</div>
                <div class="social-icons">
                    <a href=""> <i style="font-size:22px;margin-left: 15px;"
                            class="fa-brands fa-instagram"></i></a>
                    <a href=""> <i style="font-size:22px;margin-left: 15px;"
                            class="fa-brands fa-facebook"></i></a>

                    <a href=""> <i style="font-size:22px;margin-left: 15px;"
                            class="fa-brands fa-whatsapp"></i></a>
                    <a href=""> <i style="font-size:22px;margin-left: 15px;"
                            class="fa-brands fa-discord"></i></a>
                </div>
            </div>


            <div class="footer-column">
                <h3>Links</h3>
                <ul>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Sign Up</a></li>
                    <li><a href="#">Sign In</a></li>
                </ul>
            </div>


            <div class="footer-column">
                <h3>Other Links</h3>
                <ul>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Service</a></li>
                    <li><a href="#">Privacy</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                    <li><a href="#">Disclaimer</a></li>
                    <li><a href="#">AML Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                </ul>
            </div>


            <div class="footer-column">
                <h3>Contact us</h3>
                <ul>
                    <li style="color: #ccc;">Mob no........</li>
                    <li style="color: #ccc;">Address....</li>
                    <li><a href="mailto:equityedge@gmail.com">equityedge@gmail.com</a></li>
                </ul>
            </div>
        </div>

        <div class="bottom-bar">
            &copy; 2025 equityedge All Rights Reserved.
        </div>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
