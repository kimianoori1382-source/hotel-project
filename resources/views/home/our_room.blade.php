<!DOCTYPE html>
<html lang="en">
  <html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">

<head>
  @include('home.css')
</head>

<body>

  @include('home.header')
  <div class="our_room">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="titlepage">
            <h2>{{ __('messages.our_room') }}</h2>
            <p>{{ __('messages.room_description') }}</p>
          </div>
        </div>
      </div>

      <div class="row">
        @foreach($room as $rooms)
          <div class="col-md-4 col-sm-6">
            <div id="serv_hover" class="room">
              <div class="room_img">
                <figure>
                  <img style="height: 200px; width: 350px;" src="room/{{ $rooms->image }}" alt="#" />
                </figure>
              </div>
              <div class="bed_room">
                <h3>{{ $rooms->room_title }}</h3>
                <p style="padding: 10px">{!! Str::limit($rooms->description, 100) !!}</p>
                <a href="{{ url('details_room', $rooms->id) }}" class="btn btn-primary">{{ __('messages.room_details') }}</a>
              </div>
            </div>
          </div>
        @endforeach

      </div>
    </div>
  </div>
  @include('home.footer')
</body>

</html>
</html>