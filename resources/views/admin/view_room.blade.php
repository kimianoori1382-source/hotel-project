<!DOCTYPE html>
<html lang="en">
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
          @include('admin.footer')

          <table class="table_deg">
            <tr>
              <th class="th_deg">Room Title</th>
              <th class="th_deg">Description</th>
              <th class="th_deg">Price</th>
              <th class="th_deg">Wifi</th>
              <th class="th_deg">Room Type</th>
              <th class="th_deg">Image</th>
              <th class="th_deg">Delete</th>
              <th class="th_deg">Update</th>
            </tr>

            @foreach($data as $data)
              <tr>
                <td>{{ $data->room_title }}</td>
                <td>{!! Str::limit($data->description, 150) !!}</td>
                <td>{{ $data->price }}$</td>
                <td>{{ $data->wifi }}</td>
                <td>{{ $data->room_type }}</td>
                <td>
                  <img width="100" src="room/{{ $data->image }}">
                </td>

                <td>
                  <button type="button" class="btn btn-danger" data-toggle="modal"
                    data-target="#deleteModal{{ $data->id }}">Delete</button>
                </td>
                <div class="modal fade" id="deleteModal{{ $data->id }}" tabindex="-1">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                      <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                      </div>

                      <div class="modal-body">Are you sure you want to delete this room?</div>

                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                        <a href="{{ url('delete_room', $data->id) }}" class="btn btn-danger">Yes, Delete</a>
                      </div>

                    </div>
                  </div>
                </div>

                <td>
                  <a class="btn btn-warning" href="{{ url('update_room', $data->id) }}">Update</a>
                </td>
              </tr>
            @endforeach

          </table>

        </div>
      </div>
    </div>
</body>

</html>
</html>