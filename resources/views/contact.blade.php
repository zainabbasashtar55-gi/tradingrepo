<!doctype html>
<html lang="en">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <style>
        .navbar .nav-link:hover {
            color: rgb(0, 0, 0);
        }

        .navbar a {
            position: relative;
            text-decoration: none;
            color: rgb(0, 0, 0);

        }



        .navbar .nav-link {
            position: relative;
            display: inline-block;
            transition: color 0.3s ease;
        }

        .navbar .nav-link::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background-color: rgb(83, 83, 83);
            transition: width 0.3s ease;
            color: rgb(37, 37, 37);
        }

        .navbar .nav-link:hover::after {
            width: 100%;
        }

        .contact-card {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 20px;
            background-color: #ffffff;
        }

        .form-control {
            border-radius: 12px;
        }

        .btn-custom {
            border-radius: 12px;
            background-color: #37404a;
            color: white;
        }

        .btn-custom:hover {
            background-color: #0056b3;
        }
    </style>

</head>

<body>

    <div class="img-fluid "
        style="height: 500px;background: rgb(255, 255, 255);
    background-image: url('{{ asset('images/contact.jpg') }}');

  background-repeat: no-repeat;
  ">
        <nav class="navbar navbar-expand-sm  ">
            <div class="container mt-2">
                <a class="navbar-brand" href="#"></a><i
                    style="height: 70px;font-size: 40px;font-weight: bold;margin-top: 10px; color: rgb(46, 46, 46);">EquityEdge</i>

                </a>

                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0" style="color: white;">
                        <li class="nav-item">
                            <a style="margin-left: 260px; color:  rgb(0, 0, 0); font-weight: bold;font-size: 18px;"
                                class="nav-link active" href="/index.php" aria-current="page">Home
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
        <div class="col-md-12 " style="margin-top: -50px;">
            <div class="card contact-card" style="margin-left: 700px; margin-top: 100px;">
                <h3 class="text-center mb-4">Contact Us</h3>
                <form>
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" placeholder="Enter your name" />
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" placeholder="Enter your email" />
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" placeholder="Enter your phone" />
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-custom">Submit</button>
                    </div>
                </form>
            </div>
        </div>

    </div>




    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
    </script>
</body>

</html>
