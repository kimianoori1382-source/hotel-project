<!DOCTYPE html>
<html lang="en">
  <html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">

<head>
  <base href="/public">
  @include('home.css')

  <style type="text/css">
    label {
      display: inline-block;
      width: 200px;
    }

    input {
      width: 100px;
    }
  </style>

</head>

<body class="main-layout">

  <div class="loader_bg">
    <div class="loader">
      <img src="images/loading.gif" alt="{{ __('messages.loading') }}">
    </div>
  </div>

  <header>
    @include('home.header')
  </header>

  <div class="our_room">
    <div class="container">

      <div class="row">
        <div class="col-md-12">
          <div class="titlepage">
            <h2>{{ __('messages.our_room') }}</h2>
            <p>{{ __('messages.room_intro') }}</p>
          </div>
        </div>
      </div>

      <div class="row">

        <div class="col-md-8">
          <div class="room">
            <div class="room_img" style="padding:20px">
              <figure>
                <img style="height:300px; width:100%; object-fit:cover;" src="/room/{{ $room->image }}"
                  alt="{{ __('messages.room_image') }}">
              </figure>
            </div>

            <div class="bed_room">
              <h3>{{ $room->room_title }}</h3>
              <p>{{ $room->description }}</p>
              <h4>{{ __('messages.free_wifi') }}: {{ $room->wifi }}</h4>
              <h4>{{ __('messages.room_type') }}: {{ $room->room_type }}</h4>
              <h4 style="font-size:20px; font-weight:bold:!important ">{{ __('messages.price') }}: {{ $room->price }} $</h4>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="booking-form">
            <h1 style="font-weight: bold; font-size: 20px;">{{ __('messages.book_this_room') }}</h1>

            @if($errors)
              @foreach($errors->all() as $errors)
                <li style="color: red;">
                  {{ $errors }}
                </li>
              @endforeach
            @endif

            @if (session('message'))
              <div class="alert alert-danger">
                {{ session('message') }}
              </div>
            @endif

            <form action="{{ url('add_booking', $room->id) }}" method="Post">

              @csrf

              <div class="form-group">
                <label>{{ __('messages.name') }}</label>
                <input type="text" name="name" class="form-control" placeholder="{{ __('messages.enter_name') }}">
              </div>

              <div class="form-group">
                <label>{{ __('messages.email') }}</label>
                <input type="email" name="email" class="form-control" placeholder="{{ __('messages.enter_email') }}">
              </div>

              <div class="form-group">
                <label>{{ __('messages.phone_number') }}</label>
                <input type="tel" name="phone" class="form-control" placeholder="{{ __('messages.enter_phone') }}">
              </div>

              <div class="form-group">
                <label>{{ __('messages.start_date') }}</label>
                <input type="date" name="startDate" id="startDate" class="form-control">
              </div>

              <div class="form-group">
                <label>{{ __('messages.end_date') }}</label>
                <input type="date" name="endDate" id="endDate" class="form-control">
              </div>

              <div class="form-group" style="padding-top: 20px;">
                <input type="submit" value="{{ __('messages.book_room') }}" class="btn btn-primary"
                  style="width: 100% !important; height: 50px !important;">
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>

  @include('home.footer')

  <script type="text/javascript">
    $(function () {
      var dtToday = new Date();
      var month = dtToday.getMonth() + 1;
      var day = dtToday.getDate();
      var year = dtToday.getFullYear();

      if (month < 10)
        month = '0' + month.toString();

      if (day < 10)
        day = '0' + day.toString;

      var maxDate = year + '-' + month + '-' + day;

      $('#startDate').attr('min', maxDate);
      $('#endDate').attr('min', maxDate);
    })
  </script>
</body>

</html>
</html>