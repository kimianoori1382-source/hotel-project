<footer>
  <div class="footer">
    <div class="container">
      <div class="row">
        <div class=" col-md-4">
          <h3>{{ __('messages.contact') }}</h3>
          <ul class="conta">
            <li><i class="fa fa-map-marker" aria-hidden="true"></i> <a
                href="https://www.google.com/maps/search/?api=1&query=Espinas+Palace+Hotel+Tehran"
                target="_blank">{{ __('messages.hotel_address') }}</a></li>
            <li><i class="fa fa-mobile" aria-hidden="true"></i> 021 7567 5000</li>
            <li> <i class="fa fa-envelope" aria-hidden="true"></i><a href="#"> espinaspalace@gmail.com</a></li>
          </ul>
        </div>
        <div class="col-md-4">
          <h3>{{ __('messages.menu_link') }}</h3>
          <ul class="link_menu">
            <li class="active"><a href="{{ url('/') }}">{{ __('messages.home') }}</a></li>
            <li><a href="{{ url('/our_room') }}">{{ __('messages.our_room') }}</a></li>
            <li><a href="{{ url('/hotel_gallery') }}">{{ __('messages.gallery') }}</a></li>
            <li><a href="{{ url('/contact_us') }}">{{ __('messages.contact') }}</a></li>
          </ul>
        </div>
        
      </div>
    </div>
  
  </div>
</footer>


<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery-3.0.0.min.js"></script>


<script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
<script src="js/custom.js"></script>