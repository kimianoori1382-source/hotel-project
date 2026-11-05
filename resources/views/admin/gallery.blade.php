<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">

<head>
  @include('admin.css')
</head>

<body>
  <div class="d-flex align-items-stretch">
    @include('admin.sidebar')

    <div class="page-content">
      @include('admin.header')

      <div class="page-header">
        <div class="container-fluid">
          <center>
            <h1 style="font-size: 40px; font-weight: bolder; color: white;">
              {{ __('messages.gallery') }}
            </h1>

            @if(session('success'))
              <p style="color: green; text-align: center; font-size: 18px;">
                {{ session('success') }}
              </p>
            @endif

            <div class="row justify-content-center">
              @foreach($gallery as $gallery)
                <div class="col-md-4" style="margin-bottom: 30px;">
                  <img style="height:200px!important; width:300px!important; object-fit:cover;"
                    src="/gallery/{{ $gallery->image }}">

                  <br><br>

                  <button type="button" class="btn btn-danger" data-toggle="modal"
                    data-target="#deleteModal{{ $gallery->id }}">
                    {{ __('messages.delete_image') }}
                  </button>
                </div>

                <div class="modal fade" id="deleteModal{{ $gallery->id }}" tabindex="-1">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                      <div class="modal-header">
                        <h5 class="modal-title">
                          {{ __('messages.confirm_delete') }}
                        </h5>

                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                      </div>

                      <div class="modal-body">
                        {{ __('messages.delete_image_confirmation') }}
                      </div>

                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                          {{ __('messages.cancel') }}
                        </button>

                        <a href="{{ url('delete_gallery', $gallery->id) }}" class="btn btn-danger">
                          {{ __('messages.yes_delete') }}
                        </a>
                      </div>

                    </div>
                  </div>
                </div>
              @endforeach
            </div>

            <form action="{{ url('upload_gallery') }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div style="padding: 30px; margin-top: 20px;">
                <label style="color:white; font-weight:bold;">
                  {{ __('messages.upload') }}:
                </label>

                <input type="file" name="image" required>

                <button class="btn btn-success" type="submit">
                  {{ __('messages.add_image') }}
                </button>
              </div>
            </form>

          </center>
        </div>
      </div>

      @include('admin.footer')
    </div>
  </div>
</body>

</html>