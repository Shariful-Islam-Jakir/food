
   @extends('layouts.app')

   @section('title','index')

   @section('content')

    <div class="banner-area >
        <div class="container">
            <div class="banner-tittle">
                <h1>Title Here</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                <br> Vivamus lacinia odio vitae vestibulum vestibulum. </p>
                <div class="banner-button">
                    <button class="btn-animate">Order Now</button>
                </div>
            </div>
        </div>
    </div>

    <!---Banner end--->

    <div class="popular-menu">
        <div class="container">
            <div class="popular-menu-tittle">
                <h1>Popular Menu</h1>
                <p>Lorem ipsum dolor sit amet, 
                    <br>consectetur adipiscing elit.
                    <br> Vivamus lacinia odio vitae vestibulum vestibulum. </p>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-4">
                    <div class="popular-menu-card">
                        <a href=""><img src="{{ asset('images/image1.png') }}"></a>
                    </div>
                    <div class="popular-tittle">
                        <h1>Title Here</h1>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="popular-menu-card">
                        <a href=""><img src="{{ asset('images/image1.png') }}"></a>
                    </div>
                    <div class="popular-tittle">
                        <h1>Title Here</h1>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="popular-menu-card">
                        <a href=""><img src="{{ asset('images/image1.png') }}"></a>
                    </div>
                    <div class="popular-tittle">
                        <h1>Title Here</h1>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--Popular menu end-->

    @endsection



