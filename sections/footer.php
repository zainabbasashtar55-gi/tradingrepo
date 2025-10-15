<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Footer Example</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    footer {
     background-image: radial-gradient( circle farthest-corner at -24.7% -47.3%,  rgba(6,130,165,1) 0%, rgba(34,48,86,1) 66.8%, rgb(16, 25, 45) 100.2% );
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

<footer>
  <div class="footer-container mb-4 mt-5" style="border-radius:10px;">
   
    <div class="footer-column">
      <div class="footer-logo">EquityEdge</div>
      <div class="social-icons">
       <a href=""> <i style="font-size:22px;margin-left: 15px;" class="fa-brands fa-instagram"></i></a>
      <a href="">  <i style="font-size:22px;margin-left: 15px;" class="fa-brands fa-facebook"></i></a>
     
      <a href="">  <i style="font-size:22px;margin-left: 15px;" class="fa-brands fa-whatsapp"></i></a>
      <a href="">  <i style="font-size:22px;margin-left: 15px;" class="fa-brands fa-discord"></i></a>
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

</body>
</html>
