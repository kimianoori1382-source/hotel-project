<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">

<head>
  @include('admin.css')

  <style type="text/css">
    .table_deg {
      border: 2px solid white;
      margin: auto;
      width: 80%;
      text-align: center;
      margin-top: 40px;
    }

    .th_deg {
      background-color: skyblue;
      padding: 8px;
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

      @include('admin.header')

      <div class="page-header">
        <div class="container-fluid">

          <table class="table_deg">
            <tr>
              <th class="th_deg">{{ __('messages.room_id') }}</th>
              <th class="th_deg">{{ __('messages.customer_name') }}</th>
              <th class="th_deg">{{ __('messages.email') }}</th>
              <th class="th_deg">{{ __('messages.phone') }}</th>
              <th class="th_deg">{{ __('messages.arrival_date') }}</th>
              <th class="th_deg">{{ __('messages.leaving_date') }}</th>
              <th class="th_deg">{{ __('messages.status') }}</th>
              <th class="th_deg">{{ __('messages.room_title') }}</th>
              <th class="th_deg">{{ __('messages.price') }} $</th>
              <th class="th_deg">{{ __('messages.image') }}</th>
              <th class="th_deg">{{ __('messages.delete') }}</th>
              <th class="th_deg">{{ __('messages.status_update') }}</th>
            </tr>

            @foreach($data as $data)
              <tr>
                <td>{{ $data->room_id }}</td>
                <td>{{ $data->name }}</td>
                <td>{{ $data->email }}</td>
                <td>{{ $data->phone }}</td>
                <td>{{ $data->start_date }}</td>
                <td>{{ $data->end_date }}</td>

                <td>
                  @if($data->status == 'approved')
                    <span style="color: green;">
                      {{ __('messages.approved') }}
                    </span>
                  @endif

                  @if($data->status == 'rejected')
                    <span style="color: red;">
                      {{ __('messages.rejected') }}
                    </span>
                  @endif

                  @if($data->status == 'waiting')
                    <span style="color: yellow;">
                      {{ __('messages.waiting') }}
                    </span>
                  @endif
                </td>

                <td>{{ $data->room->room_title }}</td>
                <td>{{ $data->room->price }}</td>

                <td>
                  <img style="width: 100px" src="/room/{{ $data->room->image }}">
                </td>

                <td>
                  <button type="button" class="btn btn-danger" data-toggle="modal"
                    data-target="#deleteModal{{ $data->id }}">
                    {{ __('messages.delete') }}
                  </button>
                </td>

                <td>
                  <span style="padding-bottom: 10px;">
                    <a style="width: 85px;" class="btn btn-success" href="{{ url('approve_booking', $data->id) }}">
                      {{ __('messages.approve') }}
                    </a>
                  </span>

                  <button style="width: 85px;" type="button" class="btn btn-warning" data-toggle="modal"
                    data-target="#rejectModal{{ $data->id }}">
                    {{ __('messages.reject') }}
                  </button>
                </td>
              </tr>

              <!-- Delete Modal -->
              <div class="modal fade" id="deleteModal{{ $data->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">

                    <div class="modal-header">
                      <h5 class="modal-title">
                        {{ __('messages.confirm_delete') }}
                      </h5>

                      <button type="button" class="close" data-dismiss="modal">
                        &times;
                      </button>
                    </div>

                    <div class="modal-body">
                      {{ __('messages.delete_booking_confirmation') }}
                    </div>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        {{ __('messages.cancel') }}
                      </button>

                      <a href="{{ url('delete_booking', $data->id) }}" class="btn btn-danger">
                        {{ __('messages.yes_delete') }}
                      </a>
                    </div>

                  </div>
                </div>
              </div>

              <!-- Reject Modal -->
              <div class="modal fade" id="rejectModal{{ $data->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">

                    <div class="modal-header">
                      <h5 class="modal-title">
                        {{ __('messages.confirm_reject') }}
                      </h5>

                      <button type="button" class="close" data-dismiss="modal">
                        &times;
                      </button>
                    </div>

                    <div class="modal-body">
                      {{ __('messages.reject_booking_confirmation') }}
                    </div>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        {{ __('messages.cancel') }}
                      </button>

                      <a href="{{ url('reject_booking', $data->id) }}" class="btn btn-warning">
                        {{ __('messages.yes_reject') }}
                      </a>
                    </div>

                  </div>
                </div>
              </div>

            @endforeach
          </table>

        </div>
      </div>

      @include('admin.footer')

    </div>
  </div>
</body>

</html>