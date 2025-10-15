<!doctype html>
<html lang="en">

<head>
    <title>Title</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

    <style>
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 40px;
        }

        .navbar a {
            position: relative;
            text-decoration: none;
            color: white;
        }

        .navbar .nav-link {
            position: relative;
            display: inline-block;
            transition: color 0.3s ease;
            color: white;

        }

        .navbar .nav-link::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background-color: rgb(237, 237, 237);
            transition: width 0.3s ease;
        }

        .navbar .nav-link:hover::after {
            width: 100%;
        }

        .navbar .nav-link:hover {
            color: white;
        }

        .downcrd {
            background-color: #000000;
            color: #ffffff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            transform: scale(1);
            text-align: center;
            font-family: Arial, sans-serif;
            width: 350px;
            margin: 50px auto;
        }

        #boostCard {
            background-color: rgba(0, 0, 0, 0.77);
            border: none;
            border-radius: 10px;
            box-shadow: 2px 2px 8px rgb(224, 224, 224);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }


        .downcrd:hover {
            background-color: #ffffff;
            color: #000000;
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        footer {
            background-image: radial-gradient(circle farthest-corner at -24.7% -47.3%, rgba(75, 82, 83, 1) 0%, rgba(31, 33, 38, 1) 66.8%, rgba(0, 0, 0, 1) 100.2%);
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


    <div class="img-fluid"
        style="height: 590px; width: 1900px;background: #3f3f42;
    background-image: url('{{ asset('images/Want to unlock your full potential_ Tap my profile bio to grab your FREE Self-Improvement Guide packed with__1_ Self-improvement hacks_2. Solo improvement_3. Micro-habit blueprints_4. Mindset hacks_5. Pr. 👉 [@Curiosen]') }}');



 
  background-repeat: no-repeat;
 ">
        <nav class="navbar navbar-expand-sm  ">
            <div class="container mt-2">
                <a class="navbar-brand" href="#"></a><i
                    style="height: 70px;font-size: 40px;font-weight: bold;margin-top: 10px; color: white;">EquityEdge</i>

                </a>

                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0" style="color: white;">
                        <li class="nav-item">
                            <a style="margin-left: 260px; color:  rgb(255, 255, 255); font-weight: bold;font-size: 18px;"
                                class="nav-link active" href="/" aria-current="page">Home
                                <span class="visually-hidden">(current)</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" style="margin-left: 20px;font-weight: bold;font-size: 18px;"
                                href="{{ route('about') }}">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" style="margin-left: 20px;font-weight: bold;font-size: 18px;"
                                href="{{ route('services') }}"> Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" style="margin-left: 20px;font-weight: bold;font-size: 18px;"
                                href="{{ url('/signal') }}">Signals</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" style="margin-left: 20px;font-weight: bold;font-size: 18px;"
                                href="{{ route('contact') }}">Contact us</a>
                        </li>

                    </ul>

                </div>

            </div>
        </nav>

        <div class="container my-5">
            <div class="row justify-content-end">
                <div class="col-11 col-md-8 col-lg-6">
                    <div id="boostCard" class="card"
                        style="background-color: rgba(0, 0, 0, 0.77);
                       border: none;
                       border-radius: 10px;
                       box-shadow: 2px 2px 8px rgb(224, 224, 224);
                       backdrop-filter: blur(10px);
                       -webkit-backdrop-filter: blur(10px);">
                        <div class="card-header border-0">
                            <h2
                                style="color: white; font-weight: bold; text-align: center; font-size: clamp(1.3rem, 4vw, 2rem);">
                                BOOST YOUR TRADING POTENTIAL
                            </h2>
                        </div>
                        <div class="card-body text-center">
                            <img src="{{ asset('images/bg6-removebg-preview.png') }}" alt="Trading Image"
                                class="img-fluid" style="max-width: 300px; width: 70%; height: auto;">
                            <p
                                style="color: white; font-weight: bold; font-size: clamp(0.9rem, 2.5vw, 1.1rem); margin-top: 15px;">
                                Unlock the secrets to successful trading with our expert guidance and personalized
                                strategies.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="container mt-5">
        <div class="row mb-5    ">
            <div class="small-heading mt-5 mb-3"
                style=" color:rgb(83, 105, 92); font-size:50px;text-align: center;  font-weight:600;font-family:'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif ;">
                <i style="color: red;">___ </i>Investments plans
            </div>
            <h1 class="main-heading mb-5 "
                style="color:black; font-weight:bold;text-align: center ; border-radius: 20px; font-size: 70px;font-family: Arial, Helvetica, sans-serif;">
                Grab Our Mega Packages <a style="text-decoration:none;color:black;" href="#"></a>
            </h1>
            <p
                style="text-align: center;margin-top: -30PX;color: #000;font-size: 15px;font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;font-weight: 600;color: #00507b;">
                CHOOSE THE BEST INVESTMENTS PLAN THAT SUITS YOU</p>

            <div class="row mt-4 rounded-4" style="background-color: #bfbfbfff;">
                <!-- CARD 1 -->
                <div class="col-12 col-md-6 d-flex justify-content-center mb-4">
                    <div id="downcrd1" class="card rounded-4 shadow downcrd"
                        style="border:2px solid gray; max-width: 400px; width: 90%;">
                        <div class="card-body mt-3">
                            <h2
                                style="text-align: center;font-weight: bold;font-family:Georgia, 'Times New Roman', Times, serif;">
                                Physical Classes</h2>
                            <h5
                                style="text-align: center;font-weight:400;font-family:Georgia, 'Times New Roman', Times, serif;margin-top: 20px;">
                                Limited Seats</h5>
                            <h1
                                style="text-align: center;font-family: Georgia, 'Times New Roman', Times, serif;font-weight: bolder;margin-top: 20px;">
                                60$</h1>
                            <h6
                                style="text-align: center;font-weight:400;font-family:Georgia, 'Times New Roman', Times, serif;margin-top: 20px;color: #5f5f5f;">
                                Per Person / Course</h6>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 20px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 5px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 5px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 5px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <form action="{{ route('checkout') }}" method="POST">
                                @csrf
                                <input type="hidden" name="plan" value="Premium Group">
                                <input type="hidden" name="price" value="20">
                                <button type="submit"
                                    style="width: 80%;border-radius: 22px;color: white;border: none;margin: 20px auto;display: block;font-size: clamp(1rem, 2.5vw, 1.4rem);padding: 6px;font-weight: bold;text-align: center;background: linear-gradient(to left, #040505, #444444);height: 43px;">
                                    Enroll Now
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

                <!-- CARD 2 -->
                <div class="col-12 col-md-6 d-flex justify-content-center mb-4">
                    <div id="downcrd2" class="card rounded-4 shadow downcrd"
                        style="border:2px solid gray; max-width: 400px; width: 90%;">
                        <div class="card-body mt-3">
                            <h2
                                style="text-align: center;font-weight: bold;font-family:Georgia, 'Times New Roman', Times, serif;">
                                Online Classes</h2>
                            <h5
                                style="text-align: center;font-weight:400;font-family:Georgia, 'Times New Roman', Times, serif;margin-top: 20px;">
                                Limited Seats</h5>
                            <h1
                                style="text-align: center;font-family: Georgia, 'Times New Roman', Times, serif;font-weight: bolder;margin-top: 20px;">
                                60$</h1>
                            <h6
                                style="text-align: center;font-weight:400;font-family:Georgia, 'Times New Roman', Times, serif;margin-top: 20px;color: #5f5f5f;">
                                Per Person / Course</h6>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 20px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 5px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 5px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 5px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <form action="{{ route('checkout') }}" method="POST">
                                @csrf
                                <input type="hidden" name="plan" value="Premium Group">
                                <input type="hidden" name="price" value="20">
                                <form action="{{ route('checkout') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="plan" value="Premium Group">
                                    <input type="hidden" name="price" value="20">
                                    <form action="{{ route('checkout') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="plan" value="Premium Group">
                                        <input type="hidden" name="price" value="20">
                                        <button type="submit"
                                            style="width: 80%;border-radius: 22px;color: white;border: none;margin: 20px auto;display: block;font-size: clamp(1rem, 2.5vw, 1.4rem);padding: 6px;font-weight: bold;text-align: center;background: linear-gradient(to left, #040505, #444444);height: 43px;">
                                            Enroll Now
                                        </button>
                                    </form>

                                </form>

                            </form>

                        </div>
                    </div>
                </div>

                <!-- CARD 3 -->
                <div class="col-12 col-md-6 d-flex justify-content-center mb-4">
                    <div id="downcrd3" class="card rounded-4 shadow downcrd"
                        style="border:2px solid gray; max-width: 400px; width: 90%;">
                        <div class="card-body mt-3">
                            <h2
                                style="text-align: center;font-weight: bold;font-family:Georgia, 'Times New Roman', Times, serif;">
                                Premium Group</h2>
                            <h5
                                style="text-align: center;font-weight:400;font-family:Georgia, 'Times New Roman', Times, serif;margin-top: 20px;">
                                Limited Seats</h5>
                            <h1
                                style="text-align: center;font-family: Georgia, 'Times New Roman', Times, serif;font-weight: bolder;margin-top: 20px;">
                                20$</h1>
                            <h6
                                style="text-align: center;font-weight:400;font-family:Georgia, 'Times New Roman', Times, serif;margin-top: 20px;color: #5f5f5f;">
                                Per Person / Month</h6>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 20px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 5px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 5px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 5px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <form action="{{ route('checkout') }}" method="POST">
                                @csrf
                                <input type="hidden" name="plan" value="Premium Group">
                                <input type="hidden" name="price" value="20">
                                <form action="{{ route('checkout') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="plan" value="Premium Group">
                                    <input type="hidden" name="price" value="20">
                                    <form action="{{ route('checkout') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="plan" value="Premium Group">
                                        <input type="hidden" name="price" value="20">
                                        <button type="submit"
                                            style="width: 80%;border-radius: 22px;color: white;border: none;margin: 20px auto;display: block;font-size: clamp(1rem, 2.5vw, 1.4rem);padding: 6px;font-weight: bold;text-align: center;background: linear-gradient(to left, #040505, #444444);height: 43px;">
                                            Enroll Now
                                        </button>
                                    </form>

                                </form>

                            </form>

                        </div>
                    </div>
                </div>

                <!-- CARD 4 -->
                <div class="col-12 col-md-6 d-flex justify-content-center mb-4">
                    <div id="downcrd4" class="card rounded-4 shadow downcrd"
                        style="border:2px solid gray; max-width: 400px; width: 90%;">
                        <div class="card-body mt-3">
                            <h2
                                style="text-align: center;font-weight: bold;font-family:Georgia, 'Times New Roman', Times, serif;">
                                Recorded Videos</h2>
                            <h5
                                style="text-align: center;font-weight:400;font-family:Georgia, 'Times New Roman', Times, serif;margin-top: 20px;">
                                Limited Seats</h5>
                            <h1
                                style="text-align: center;font-family: Georgia, 'Times New Roman', Times, serif;font-weight: bolder;margin-top: 20px;">
                                60$</h1>
                            <h6
                                style="text-align: center;font-weight:400;font-family:Georgia, 'Times New Roman', Times, serif;margin-top: 20px;color: #5f5f5f;">
                                Per Person / Course</h6>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 20px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 5px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 5px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <h3
                                style="text-align: center;font-size: 20px;font-weight:bold;color: #5e676b;margin-top: 5px;">
                                <i style="font-size: 30px;"> . </i> Major Forex Pairs
                            </h3>
                            <form action="{{ route('checkout') }}" method="POST">
                                @csrf
                                <input type="hidden" name="plan" value="Premium Group">
                                <input type="hidden" name="price" value="20">
                                <form action="{{ route('checkout') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="plan" value="Premium Group">
                                    <input type="hidden" name="price" value="20">
                                    <button type="submit"
                                        style="width: 80%;border-radius: 22px;color: white;border: none;margin: 20px auto;display: block;font-size: clamp(1rem, 2.5vw, 1.4rem);padding: 6px;font-weight: bold;text-align: center;background: linear-gradient(to left, #040505, #444444);height: 43px;">
                                        Enroll Now
                                    </button>
                                </form>

                            </form>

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



    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
    </script>
</body>

</html>
