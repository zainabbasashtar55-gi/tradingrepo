<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Signals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .signal-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .signal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
        }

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
            color: #25424be2 !important;
        }

        .ticker-section {
            background: none;
            padding: 5px 0;
        }
    </style>
</head>

<body class="bg-light">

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
        style="background: #4CA1AF;  /* fallback for old browsers */
background: -webkit-linear-gradient(to right, #C4E0E5, #4CA1AF);  /* Chrome 10-25, Safari 5.1-6 */
background: linear-gradient(to right, #C4E0E5, #4CA1AF); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
">

        <nav class="navbar navbar-expand-lg navbar-dark 'px-4 py-3'">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">EquityEdge</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a href="/index.php" class="nav-link">Home</a></li>
                        <li class="nav-item"><a href="/aboutus" class="nav-link">About Us</a></li>
                        <li class="nav-item"><a href="/services" class="nav-link">Services</a></li>
                        <li class="nav-item"><a href="/signal" class="nav-link">Signals</a></li>
                        <li class="nav-item"><a href="/contact" class="nav-link">Contact Us</a></li>
                    </ul>
                </div>
            </div>
        </nav>




        <div class="container mt-5">
            <h2 class="text-center mb-5">📈 Premium Signals</h2>
            <div class="row g-4">
                @foreach ($signals as $signal)
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm signal-card">
                            <img src="{{ asset('storage/' . $signal->image) }}" class="card-img-top" alt="Signal Image">
                            <div class="card-body">
                                <h5 class="card-title text-center">{{ $signal->pair_name }}</h5>
                                <hr>
                                <p class="card-text">
                                    <strong>Entry Range:</strong> {{ $signal->entry_range }}
                                </p>
                                <p class="card-text text-success fw-bold">
                                    <strong>Take Profit (TP):</strong> {{ $signal->take_profit }}
                                </p>
                                <p class="card-text text-danger fw-bold">
                                    <strong>Stop Loss (SL):</strong> {{ $signal->stop_loss }}
                                </p>
                                <p class="card-text mt-3">
                                    <small class="text-muted">{{ $signal->description }}</small>
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="container my-5">
            <h2 class="text-center mb-4">Our Teachers</h2>

            <div class="row g-4">
                @forelse($teachers as $teacher)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">{{ $teacher->name }}</h5>
                                <p class="card-text">{{ $teacher->description }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted">No teachers found.</p>
                @endforelse
            </div>
        </div>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
