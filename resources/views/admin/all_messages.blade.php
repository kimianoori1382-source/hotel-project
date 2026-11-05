<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">

<head>
  @include('admin.css')

  <style type="text/css">
    .table_deg {
      border: 2px solid white;
      margin: auto;
      width: 100%;
      text-align: center;
      margin-top: 40px;
    }

    .th_deg {
      background-color: skyblue;
      padding: 15px;
      border: 3px solid white;
    }

    tr {
      border: 3px solid white;
    }

    td {
      padding: 10px;
      border: 3px solid white;
    }
  </style>
</head>

<body>
  <div class="d-flex align-items-stretch">

    @include('admin.sidebar')

    <div class="page-content">
      <div class="page-header">
        <div class="container-fluid">

          @include('admin.header')

          <table class="table_deg">
            <tr>
              <th class="th_deg">{{ __('messages.name') }}</th>
              <th class="th_deg">{{ __('messages.email') }}</th>
              <th class="th_deg">{{ __('messages.phone_number') }}</th>
              <th class="th_deg">{{ __('messages.message') }}</th>
              <th class="th_deg">{{ __('messages.send_email') }}</th>
            </tr>

            @foreach($data as $data)
              <tr>
                <td>{{ $data->name }}</td>
                <td>{{ $data->email }}</td>
                <td>{{ $data->phone }}</td>
                <td>{{ $data->message }}</td>
                <td>
                  <a class="btn btn-info" href="{{ url('send_mail', $data->id) }}">
                    {{ __('messages.send_email') }}
                  </a>
                </td>
              </tr>
            @endforeach

          </table>

        </div>
      </div>
    </div>

  </div>
</body>

</html>