<nav id="sidebar">

  <!-- Sidebar Header -->
  <div class="sidebar-header d-flex align-items-center">

    <div class="avatar">
      <img src="admin/img/avatar.PNG" alt="Admin" class="img-fluid rounded-circle">
    </div>

    <div class="title">
      <h1 class="h5">Kimia Noori</h1>
      <p>{{ __('messages.hotel_admin') }}</p>
    </div>

  </div>

  <!-- Sidebar Navigation Menus -->
  <span class="heading">{{ __('messages.main') }}</span>

  <ul class="list-unstyled">

    <li class="active">
      <a href="index.html">
        <i class="icon-home"></i>
        {{ __('messages.home') }}
      </a>
    </li>

    <li>
      <a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse">
        <i class="icon-home"></i>
        {{ __('messages.hotel_rooms') }}
      </a>

      <ul id="exampledropdownDropdown" class="collapse list-unstyled">

        <li>
          <a href="{{ url('create_room') }}">
            {{ __('messages.add_rooms') }}
          </a>
        </li>

        <li>
          <a href="{{ url('view_room') }}">
            {{ __('messages.view_rooms') }}
          </a>
        </li>

      </ul>
    </li>

    <li>
      <a href="{{ url('bookings') }}">
        <i class="icon-home"></i>
        {{ __('messages.bookings') }}
      </a>
    </li>

    <li>
      <a href="{{ url('view_gallery') }}">
        <i class="icon-home"></i>
        {{ __('messages.gallery') }}
      </a>
    </li>

    <li>
      <a href="{{ url('all_messages') }}">
        <i class="icon-home"></i>
        {{ __('messages.messages') }}
      </a>
    </li>

  </ul>

</nav>
