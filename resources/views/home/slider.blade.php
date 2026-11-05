<section class="banner_main">
  <div id="myCarousel" class="carousel slide banner" data-ride="carousel">
    <ol class="carousel-indicators">
      <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
      <li data-target="#myCarousel" data-slide-to="1"></li>
      <li data-target="#myCarousel" data-slide-to="2"></li>
    </ol>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img style="object-fit: cover; width: 100vw; height: 80vh;" class="first-slide" src="images/banner3.jpg"
          alt="First slide">
        <div class="container">
        </div>
      </div>
      <div class="carousel-item">
        <img style="object-fit: cover; width: 100vw; height: 80vh;" class="second-slide" src="images/banner2.jpg"
          alt="Second slide">
      </div>
      <div class="carousel-item">
        <img style="object-fit: cover; width: 100vw; height: 80vh;" class="third-slide" src="images/banner1.jpg"
          alt="Third slide">
      </div>
    </div>
    <a class="carousel-control-prev" href="#myCarousel" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">{{ __('messages.previous') }}</span>
    </a>
    <a class="carousel-control-next" href="#myCarousel" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">{{ __('messages.next') }}</span>
    </a>
  </div>
  <div class="booking_ocline">
    <div class="container">
      <div class="row">
        <div class="col-md-5">
          <div class="book_room">
            <h1>{{ __('messages.book_room_online') }}</h1>
            
    <form class="book_now">
    <div class="row">

        <div class="col-md-12 text-center">
            <span style="color: #6262d6; font-size: 20px; font-weight: bold;">
                {{ __('messages.best_stay') }}
            </span>
        </div>

        <div class="col-md-12 text-center">
            <a href="{{ route('our_room') }}"
               class="book_btn"
               style="display: inline-flex; align-items: center; justify-content: center; text-align: center;">
                {{ __('messages.book_now') }}
            </a>
        </div>

    </div>
</form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>