<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

  </head>
  <body>
    

    <header class="header-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-2 col-4">
                    <div class="header-icon">
                        <a href=""><img src="{{ asset('images/logo.png') }}"></a>
                    </div>
                </div>
                <div class="col-lg-8 col-6">
                    <nav class="header-menu">
                        <ul>
                            <li><a href="">Home</a></li>
                            <li><a href="">Home</a></li>
                            <li><a href="">Home</a></li>
                            <li><a href="">Home</a></li>
                            <li><a href="">Home</a></li>
                        </ul>
                    </nav>

                    <div class="header-menu-bars">
                        <i class="fa-solid fa-bars"></i>
                    </div>
                </div>
                <div class="col-lg-2 col-2">
                    <div class="header-search-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!--Header end-->

    @yield('content')

    <footer class="footer">
    <div class="container">
        <div class="footer-grid">

            <!-- Column 1 -->
            <div class="footer-about">
                <h3>Title Here</h3>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                    Aliquam at dignissim nunc, id maximus ex.
                </p>

                <div class="footer-social">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Column 2 -->
            <div class="footer-links">
                <h4>About</h4>
                <ul>
                    <li><a href="#">History</a></li>
                    <li><a href="#">Our Team</a></li>
                    <li><a href="#">Brand Guidelines</a></li>
                    <li><a href="#">Terms & Condition</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Column 3 -->
            <div class="footer-links">
                <h4>Services</h4>
                <ul>
                    <li><a href="#">How to Order</a></li>
                    <li><a href="#">Our Product</a></li>
                    <li><a href="#">Order Status</a></li>
                    <li><a href="#">Promo</a></li>
                    <li><a href="#">Payment Method</a></li>
                </ul>
            </div>

            <!-- Column 4 -->
            <div class="footer-links">
                <h4>Other</h4>
                <ul>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Help</a></li>
                    <li><a href="#">Privacy</a></li>
                </ul>
            </div>

        </div>
    </div>
</footer>
    


    <!--bootstrap-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <!--Fontawesome--->
    <script src="https://kit.fontawesome.com/c9c243d52a.js" crossorigin="anonymous"></script>
  </body>
</html>
