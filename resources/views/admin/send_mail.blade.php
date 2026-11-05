<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">

<head>
  <base href="/public">
  @include('admin.css')

  <style type="text/css">
    .div_center {
      text-align: center;
      padding: 30px;
    }

    .div_deg {
      padding-top: 30px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    label {
      width: 150px;
      text-align: right;
      margin-right: 20px;
    }

    .div_center form {
      margin: auto;
    }
  </style>
</head>

<body>

  <div class="d-flex align-items-stretch">

    @include('admin.sidebar')

    <div class="page-content">

      @include('admin.header')

      <div class="container-fluid">

        <center>
          <h1 style="font-size: 30px; font-weight: bold; padding-top: 20px;">
            {{ __('messages.send_mail_to') }} {{ $data->name }}
          </h1>
        </center>

        <div class="div_center">

          @if(session('success'))
            <div class="alert alert-success">
              {{ __('messages.email_sent_successfully') }}
            </div>
          @endif

          <form action="{{ url('mail', $data->id) }}" method="POST">

            @csrf

            <div class="div_deg">
              <label>{{ __('messages.greeting') }}</label>
              <input type="text" name="greeting">
            </div>

            <div class="div_deg">
              <label>{{ __('messages.mail_body') }}</label>
              <textarea name="body"></textarea>
            </div>

            <div class="div_deg">
              <label>{{ __('messages.action') }}</label>
              <input type="text" name="action_text">
            </div>

            <div class="div_deg">
              <label>{{ __('messages.action_url') }}</label>
              <input type="text" name="action_url">
            </div>

            <div class="div_deg">
              <label>{{ __('messages.end_line') }}</label>
              <input type="text" name="endline">
            </div>

            <div class="div_deg">
              <input class="btn btn-primary" type="submit" value="{{ __('messages.send_mail') }}">
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>

</body>

</html>