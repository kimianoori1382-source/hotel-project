<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">

<head>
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
                {{ __('messages.add_rooms') }}
              </h1>

              <form action="{{ url('add_room') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="div_deg">
                  <label>{{ __('messages.room_title') }}</label>
                  <input type="text" name="title">
                </div>

                <div class="div_deg">
                  <label>{{ __('messages.description1') }}</label>
                  <textarea name="description"></textarea>
                </div>

                <div class="div_deg">
                  <label>{{ __('messages.price') }}</label>
                  <input type="number" name="price">
                </div>

                <div class="div_deg">
                  <label>{{ __('messages.room_type') }}</label>
                  <select name="type">
                    <option selected value="regular">{{ __('messages.regular') }}</option>
                    <option value="premium">{{ __('messages.premium') }}</option>
                    <option value="deluxe">{{ __('messages.deluxe') }}</option>
                  </select>
                </div>

                <div class="div_deg">
                  <label>{{ __('messages.free_wifi') }}</label>
                  <select name="wifi">
                    <option selected value="yes">{{ __('messages.yes') }}</option>
                    <option value="no">{{ __('messages.no') }}</option>
                  </select>
                </div>

                <div class="div_deg">
                  <label>{{ __('messages.upload_image') }}</label>
                  <input type="file" name="image">
                </div>

                <div class="div_deg">

                  @if(session('success'))
                    <div class="alert alert-success">
                      {{ __('messages.room_added_successfully') }}
                    </div>
                  @endif

                  <input class="btn btn-primary" type="submit" value="{{ __('messages.add_room') }}">

                </div>

              </form>
            </div>

          </div>
        </div>
      </div>

      @include('admin.footer')

    </div>
  </div>
</body>

</html>