<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">

<head>

  <base href="/public">

  @include('admin.css')

  <style type="text/css">
    label {
      display: inline-block;
      width: 200px;
    }

    .div_deg {
      padding-top: 30px;
    }

    .div_center {
      text-align: center;
      padding-top: 40px;
    }
  </style>

</head>

<body>

  <div class="d-flex align-items-stretch">

    @include('admin.sidebar')

    <div class="page-content">

      @include('admin.header')

      <div class="page-content">

        <div class="page-header">
          <div class="container-fluid">

            <div class="div_center">

              <h1 style="font-size: 30px; font-weight: bold">
                {{ __('messages.update_rooms') }}
              </h1>

              <form action="{{ url('edit_room', $data->id) }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="div_deg">
                  <label>{{ __('messages.room_title') }}</label>
                  <input type="text" name="title" value="{{ $data->room_title }}">
                </div>

                <div class="div_deg">
                  <label>{{ __('messages.description1') }}</label>
                  <textarea name="description">{{ $data->description }}</textarea>
                </div>

                <div class="div_deg">
                  <label>{{ __('messages.price') }}</label>
                  <input type="number" name="price" value="{{ $data->price }}">
                </div>

                <div class="div_deg">
                  <label>{{ __('messages.room_type') }}</label>
                  <select name="type">
                    <option selected value="{{ $data->room_type }}">
                      {{ __('messages.' . $data->room_type) }}
                    </option>
                    <option value="regular">{{ __('messages.regular') }}</option>
                    <option value="premium">{{ __('messages.premium') }}</option>
                    <option value="deluxe">{{ __('messages.deluxe') }}</option>
                  </select>
                </div>

                <div class="div_deg">
                  <label>{{ __('messages.free_wifi') }}</label>
                  <select name="wifi">
                    <option selected value="{{ $data->wifi }}">
                      {{ strtolower($data->wifi) == 'yes' ? __('messages.yes') : __('messages.no') }}
                    </option>
                    <option value="yes">{{ __('messages.yes') }}</option>
                    <option value="no">{{ __('messages.no') }}</option>
                  </select>
                </div>

                <div class="div_deg">
                  <label>{{ __('messages.current_image') }}</label>
                  <img style="margin: auto;" width="100" src="/room/{{ $data->image }}" alt="Room Image">
                </div>

                <div class="div_deg">
                  <label>{{ __('messages.update_image') }}</label>
                  <input type="file" name="image">
                </div>

                <div class="div_deg">

                  @if(session('success'))
                    <div class="alert alert-success">
                      {{ session('success') }}
                    </div>
                  @endif

                  <input class="btn btn-primary" type="submit" value="{{ __('messages.update_room') }}">

                </div>

              </form>

            </div>

          </div>
        </div>

      </div>

    </div>

    @include('admin.footer')

  </div>

</body>

</html>