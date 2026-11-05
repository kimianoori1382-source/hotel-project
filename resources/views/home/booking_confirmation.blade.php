<!DOCTYPE html>
<html lang="en">
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">

<head>
  <base href="/public">
  @include('home.css')
</head>

<body class="main-layout">

  <header>
    @include('home.header')
  </header>

  <div class="container" style="padding: 60px 0;">
    <div class="titlepage">
      <h2>{{ __('messages.booking_confirmation') }}</h2>
      <p>{{ __('messages.booking_success') }}</p>
    </div>

    <div class="card" style="padding: 30px; margin-top: 30px;">
      <h3 style="font-weight: bold;">{{ __('messages.booking_information') }}</h3>
      <hr>
      <p><strong>{{ __('messages.booking_id') }}:</strong> {{ $booking->id }}</p>
      <p><strong>{{ __('messages.guest_name') }}:</strong> {{ $booking->name }}</p>
      <p><strong>{{ __('messages.email') }}:</strong> {{ $booking->email }}</p>
      <p><strong>{{ __('messages.phone') }}:</strong> {{ $booking->phone }}</p>
      <hr>
      <h3 style="font-weight: bold;">{{ __('messages.room_information') }}</h3>
      <div class="row">
        <div class="col-md-6">
          <p><strong>{{ __('messages.room_image') }}:</strong></p>
          <img style="width: 100%; max-width: 300px; height: 200px; object-fit: cover; border-radius: 8px;"
            alt="{{ __('messages.room_image') }}" src="{{ asset('room/' . $booking->room->image) }}">
          <p style="margin-top: 15px;"><strong>{{ __('messages.room') }}:</strong> {{ $booking->room_title }}</p>
          <p><strong>{{ __('messages.check_in') }}:</strong> {{ $booking->start_date }}</p>
          <p><strong>{{ __('messages.check_out') }}:</strong> {{ $booking->end_date }}</p>
          <p><strong>{{ __('messages.number_of_nights') }}:</strong>
            {{ \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date)) }}
          </p>
        </div>

        <div class="col-md-6">
          <div class="map_main">
            <div class="map-responsive">

              <iframe src="https://www.google.com/maps?q=Espinas+Palace+Hotel+Tehran&output=embed" width="100%"
                height="300" frameborder="0" style="border:0; border-radius: 8px;" allowfullscreen="">
              </iframe>
            </div>
          </div>

          <div style="margin-top: 15px; padding: 15px; background: #f5f5f5; border-radius: 8px;">
            <h4>{{ __('messages.hotel_address_title') }}</h4>
            <p>{{ __('messages.hotel_name') }}</p>
            <p>{{ __('messages.full_hotel_address') }}</p>
          </div>
        </div>
      </div>

      <hr>
      <h3 style="font-weight: bold;">{{ __('messages.payment_information') }}</h3>
      <p><strong>{{ __('messages.price_per_night') }}:</strong>{{ number_format($booking->price_per_night) }} $</p>
      <h3 style="color: green;">{{ __('messages.total_price') }}: {{ number_format($booking->total_price) }} $</h3>
      <a href="{{ route('booking.pdf', $booking->id) }}" class="btn btn-primary"
        style="padding: 12px 25px; margin-top: 20px;">
        <i class="fa fa-download"></i>{{ __('messages.download_pdf') }}</a>
    </div>
  </div>

  @include('home.footer')

</body>
</html>
</html>