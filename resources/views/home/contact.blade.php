<div class="contact">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="titlepage">
          <h2>{{ __('messages.contact') }}</h2>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6">
        <form id="request" class="main_form" action="{{ url('contact') }}" method="post">
          @csrf
          @if(session()->has('message'))
            <div class="alert alert-success">
              <button type="button" class="close" data-bs-dismiss="alert">X</button>
              {{ session()->get('message') }}
            </div>
          @endif
          <div class="row">
            <div class="col-md-12 ">
              <input class="contactus" placeholder="{{ __('messages.name') }}" type="text" name="name" required>
            </div>
            <div class="col-md-12">
              <input class="contactus" placeholder="{{ __('messages.email') }}" type="email" name="email" required>
            </div>
            <div class="col-md-12">
              <input class="contactus" placeholder="{{ __('messages.phone_number') }}" type="number" name="phone" required>
            </div>
            <div class="col-md-12">
              <textarea class="textarea" placeholder="{{ __('messages.message') }}" name="message" required></textarea>
            </div>
            <div class="col-md-12">
              <button type="submit" class="send_btn">{{ __('messages.send') }}</button>
            </div>
          </div>
        </form>
      </div>
      <div class="col-md-6">
        <div class="map_main">
          <div class="map-responsive">
            <iframe src="https://www.google.com/maps?q=Espinas+Palace+Hotel+Tehran&output=embed" width="600"
              height="400" frameborder="0" style="border:0; width: 100%;" allowfullscreen=""></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>