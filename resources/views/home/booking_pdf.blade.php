<!DOCTYPE html>
<html>
  <html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">

<head>
  <meta charset="UTF-8">
  <title>{{ __('messages.booking_receipt') }}</title>

  <style>
    @page {
      size: A4 portrait;
      margin: 12mm;
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family: DejaVu Sans, sans-serif;
      color: #333;
      font-size: 11px;
      padding: 0;
      margin: 0;
    }

    .header {
      text-align: center;
      border-bottom: 2px solid #2463a6;
      padding-bottom: 8px;
    }

    .logo {
      width: 50px;
      height: 50px;
    }

    h1 {
      color: #2463a6;
      font-size: 21px;
      margin: 5px 0;
    }

    .subtitle {
      color: #777;
      margin: 4px 0;
    }

    .section {
      margin-top: 12px;
    }

    h3 {
      color: #2463a6;
      font-size: 13px;
      border-bottom: 1px solid #ddd;
      padding-bottom: 4px;
      margin: 0 0 5px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    td {
      padding: 5px 8px;
      border-bottom: 1px solid #eee;
    }

    .label {
      font-weight: bold;
      width: 35%;
    }

    .room-image {
      width: 110px;
      height: 75px;
      object-fit: cover;
      margin-bottom: 5px;
    }

    .address {
      background: #f3f6fa;
      padding: 8px 12px;
      margin-top: 12px;
    }

    .address p {
      margin: 4px 0;
    }

    .total {
      background: #eaf2fb;
      padding: 10px;
      margin-top: 10px;
      text-align: center;
      font-size: 16px;
      font-weight: bold;
      color: #2463a6;
    }

    .footer {
      text-align: center;
      margin-top: 15px;
      color: #888;
      font-size: 10px;
    }
  </style>
</head>

<body>
  <div class="header">
    <img class="logo" src="{{ public_path('images/logo.png') }}">
    <h1>{{ __('messages.booking_confirmation') }}</h1>
    <p class="subtitle">{{ __('messages.thank_you_booking') }}</p>
    <p><strong>{{ __('messages.booking_id') }}:</strong> {{ $booking->id }}</p>
  </div>

  <div class="section">
    <h3>{{ __('messages.guest_information') }}</h3>
    <table>
      <tr>
        <td class="label">{{ __('messages.guest_name') }}</td>
        <td>{{ $booking->name }}</td>
      </tr>
      <tr>
        <td class="label">{{ __('messages.email') }}</td>
        <td>{{ $booking->email }}</td>
      </tr>
      <tr>
        <td class="label">{{ __('messages.phone') }}</td>
        <td>{{ $booking->phone }}</td>
      </tr>
    </table>
  </div>

  <div class="section">
    <h3>{{ __('messages.room_information') }}</h3>

    @if($booking->room && file_exists(public_path('room/' . $booking->room->image)))
      <img class="room-image" src="{{ public_path('room/' . $booking->room->image) }}">
    @endif

    <table>
      <tr>
        <td class="label">{{ __('messages.room') }}</td>
        <td>{{ $booking->room_title }}</td>
      </tr>
      <tr>
        <td class="label">{{ __('messages.check_in') }}</td>
        <td>{{ $booking->start_date }}</td>
      </tr>
      <tr>
        <td class="label">{{ __('messages.check_out') }}</td>
        <td>{{ $booking->end_date }}</td>
      </tr>
      <tr>
        <td class="label">{{ __('messages.number_of_nights') }}</td>
        <td>
          {{ \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date)) }}
        </td>
      </tr>
    </table>
  </div>

  <div class="address">
    <h3>{{ __('messages.hotel_address') }}</h3>
    <p>{{ __('messages.hotel_name') }}</p>
    <p>{{ __('messages.tehran_iran') }}</p>
    <p>{{ __('messages.address') }}: {{ __('messages.full_hotel_address') }}</p>
  </div>

  <div class="section">
    <h3>{{ __('messages.payment_information') }}</h3>
    <table>
      <tr>
        <td class="label">{{ __('messages.price_per_night') }}</td>
        <td>{{ number_format($booking->price_per_night) }} $</td>
      </tr>
    </table>
    <div class="total">
      {{ __('messages.total_price') }}: {{ number_format($booking->total_price) }} $
    </div>
  </div>
  <div class="footer">
    {{ __('messages.thank_you_booking') }}
    <br>
    {{ __('messages.welcome_again') }}
  </div>

</body>

</html>
</html>