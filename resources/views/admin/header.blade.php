<header class="header">
  <nav class="navbar navbar-expand-lg">

    <div class="search-panel">
      <div class="search-inner d-flex align-items-center justify-content-center">
        <div class="close-btn">
          {{ __('messages.close') }}
          <i class="fa fa-close"></i>
        </div>

        <form id="searchForm" action="#">
          <div class="form-group">
            <input type="search" name="search" placeholder="{{ __('messages.search_placeholder') }}">
            <button type="submit" class="submit">
              {{ __('messages.search') }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <div class="container-fluid d-flex align-items-center justify-content-between">

      <div class="navbar-header">
        <!-- Navbar Header -->
        <a href="index.html" class="navbar-brand">
          <div class="brand-text brand-big visible text-uppercase">
            <strong>Admin</strong>
          </div>

          <div class="brand-text brand-sm">
            <strong class="text-primary">D</strong>
            <strong>A</strong>
          </div>
        </a>

        <!-- Sidebar Toggle Btn -->
        <button class="sidebar-toggle">
          <i class="fa fa-long-arrow-left"></i>
        </button>
      </div>

      <div class="right-menu list-inline no-margin-bottom">

        <div class="list-inline-item">
          <a href="#" class="search-open nav-link">
            <i class="icon-magnifying-glass-browser"></i>
          </a>
        </div>

        <!-- Messages -->
        <div class="list-inline-item dropdown">
          <a id="navbarDropdownMenuLink1" href="http://example.com" data-toggle="dropdown" aria-haspopup="true"
            aria-expanded="false" class="nav-link messages-toggle">

            <i class="icon-email"></i>
            <span class="badge dashbg-1">5</span>
          </a>

          <div aria-labelledby="navbarDropdownMenuLink1" class="dropdown-menu messages">

            <a href="#" class="dropdown-item message d-flex align-items-center">
              <div class="profile">
                <img src="admin/img/avatar-3.jpg" alt="..." class="img-fluid">
                <div class="status online"></div>
              </div>

              <div class="content">
                <strong class="d-block">{{ __('messages.guest_message') }}</strong>
                <span class="d-block">{{ __('messages.booking_inquiry') }}</span>
                <small class="date d-block">9:30am</small>
              </div>
            </a>

            <a href="#" class="dropdown-item message d-flex align-items-center">
              <div class="profile">
                <img src="img/avatar-2.jpg" alt="..." class="img-fluid">
                <div class="status away"></div>
              </div>

              <div class="content">
                <strong class="d-block">{{ __('messages.guest_message') }}</strong>
                <span class="d-block">{{ __('messages.room_availability_inquiry') }}</span>
                <small class="date d-block">7:40am</small>
              </div>
            </a>

            <a href="#" class="dropdown-item message d-flex align-items-center">
              <div class="profile">
                <img src="img/avatar-1.jpg" alt="..." class="img-fluid">
                <div class="status busy"></div>
              </div>

              <div class="content">
                <strong class="d-block">{{ __('messages.guest_message') }}</strong>
                <span class="d-block">{{ __('messages.special_request_message') }}</span>
                <small class="date d-block">6:55am</small>
              </div>
            </a>

            <a href="#" class="dropdown-item message d-flex align-items-center">
              <div class="profile">
                <img src="img/avatar-5.jpg" alt="..." class="img-fluid">
                <div class="status offline"></div>
              </div>

              <div class="content">
                <strong class="d-block">{{ __('messages.guest_message') }}</strong>
                <span class="d-block">{{ __('messages.check_in_inquiry') }}</span>
                <small class="date d-block">10:30pm</small>
              </div>
            </a>

            <a href="#" class="dropdown-item text-center message">
              <strong>
                {{ __('messages.see_all_messages') }}
                <i class="fa fa-angle-right"></i>
              </strong>
            </a>

          </div>
        </div>

        <!-- Tasks -->
        <div class="list-inline-item dropdown">
          <a id="navbarDropdownMenuLink2" href="http://example.com" data-toggle="dropdown" aria-haspopup="true"
            aria-expanded="false" class="nav-link tasks-toggle">

            <i class="icon-new-file"></i>
            <span class="badge dashbg-3">9</span>
          </a>

          <div aria-labelledby="navbarDropdownMenuLink2" class="dropdown-menu tasks-list">

            <a href="#" class="dropdown-item">
              <div class="text d-flex justify-content-between">
                <strong>{{ __('messages.booking_management') }}</strong>
                <span>40% {{ __('messages.complete') }}</span>
              </div>
              <div class="progress">
                <div role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"
                  class="progress-bar dashbg-1"></div>
              </div>
            </a>

            <a href="#" class="dropdown-item">
              <div class="text d-flex justify-content-between">
                <strong>{{ __('messages.room_management') }}</strong>
                <span>20% {{ __('messages.complete') }}</span>
              </div>
              <div class="progress">
                <div role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                  class="progress-bar dashbg-3"></div>
              </div>
            </a>

            <a href="#" class="dropdown-item">
              <div class="text d-flex justify-content-between">
                <strong>{{ __('messages.guest_requests') }}</strong>
                <span>70% {{ __('messages.complete') }}</span>
              </div>
              <div class="progress">
                <div role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"
                  class="progress-bar dashbg-2"></div>
              </div>
            </a>

            <a href="#" class="dropdown-item">
              <div class="text d-flex justify-content-between">
                <strong>{{ __('messages.gallery_management') }}</strong>
                <span>30% {{ __('messages.complete') }}</span>
              </div>
              <div class="progress">
                <div role="progressbar" style="width: 30%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                  class="progress-bar dashbg-4"></div>
              </div>
            </a>

            <a href="#" class="dropdown-item">
              <div class="text d-flex justify-content-between">
                <strong>{{ __('messages.message_management') }}</strong>
                <span>65% {{ __('messages.complete') }}</span>
              </div>
              <div class="progress">
                <div role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"
                  class="progress-bar dashbg-1"></div>
              </div>
            </a>

            <a href="#" class="dropdown-item text-center">
              <strong>
                {{ __('messages.see_all_tasks') }}
                <i class="fa fa-angle-right"></i>
              </strong>
            </a>

          </div>
        </div>

        <!-- Megamenu -->
        <div class="list-inline-item dropdown menu-large">
          <a href="#" data-toggle="dropdown" class="nav-link">
            {{ __('messages.quick_access') }}
            <i class="fa fa-ellipsis-v"></i>
          </a>

          <div class="dropdown-menu megamenu">
            <div class="row">

              <div class="col-lg-3 col-md-6">
                <strong class="text-uppercase">
                  {{ __('messages.hotel_management') }}
                </strong>

                <ul class="list-unstyled mb-3">
                  <li><a href="#">{{ __('messages.dashboard') }}</a></li>
                  <li><a href="#">{{ __('messages.room_management') }}</a></li>
                  <li><a href="#">{{ __('messages.booking_management') }}</a></li>
                  <li><a href="#">{{ __('messages.guest_management') }}</a></li>
                  <li><a href="#">{{ __('messages.room_availability') }}</a></li>
                  <li><a href="#">{{ __('messages.pricing_management') }}</a></li>
                  <li><a href="#">{{ __('messages.hotel_services') }}</a></li>
                  <li><a href="#">{{ __('messages.hotel_information') }}</a></li>
                </ul>
              </div>

              <div class="col-lg-3 col-md-6">
                <strong class="text-uppercase">
                  {{ __('messages.content_management') }}
                </strong>

                <ul class="list-unstyled mb-3">
                  <li><a href="#">{{ __('messages.gallery_management') }}</a></li>
                  <li><a href="#">{{ __('messages.blog_management') }}</a></li>
                  <li><a href="#">{{ __('messages.about_us') }}</a></li>
                  <li><a href="#">{{ __('messages.contact_information') }}</a></li>
                  <li><a href="#">{{ __('messages.homepage_content') }}</a></li>
                  <li><a href="#">{{ __('messages.slider_management') }}</a></li>
                  <li><a href="#">{{ __('messages.website_settings') }}</a></li>
                  <li><a href="#">{{ __('messages.language_settings') }}</a></li>
                </ul>
              </div>

              <div class="col-lg-3 col-md-6">
                <strong class="text-uppercase">
                  {{ __('messages.customer_support') }}
                </strong>

                <ul class="list-unstyled mb-3">
                  <li><a href="#">{{ __('messages.contact_messages') }}</a></li>
                  <li><a href="#">{{ __('messages.guest_requests') }}</a></li>
                  <li><a href="#">{{ __('messages.customer_feedback') }}</a></li>
                  <li><a href="#">{{ __('messages.customer_reviews') }}</a></li>
                  <li><a href="#">{{ __('messages.special_requests') }}</a></li>
                  <li><a href="#">{{ __('messages.support_center') }}</a></li>
                  <li><a href="#">{{ __('messages.notifications') }}</a></li>
                  <li><a href="#">{{ __('messages.message_management') }}</a></li>
                </ul>
              </div>

              <div class="col-lg-3 col-md-6">
                <strong class="text-uppercase">
                  {{ __('messages.account_settings') }}
                </strong>

                <ul class="list-unstyled mb-3">
                  <li><a href="#">{{ __('messages.admin_profile') }}</a></li>
                  <li><a href="#">{{ __('messages.user_management') }}</a></li>
                  <li><a href="#">{{ __('messages.roles_permissions') }}</a></li>
                  <li><a href="#">{{ __('messages.security_settings') }}</a></li>
                  <li><a href="#">{{ __('messages.general_settings') }}</a></li>
                  <li><a href="#">{{ __('messages.activity_log') }}</a></li>
                  <li><a href="#">{{ __('messages.help_center') }}</a></li>
                  <li><a href="#">{{ __('messages.system_information') }}</a></li>
                </ul>
              </div>

            </div>

            <div class="row megamenu-buttons text-center">

              <div class="col-lg-2 col-md-4">
                <a href="#" class="d-block megamenu-button-link dashbg-1">
                  <i class="fa fa-clock-o"></i>
                  <strong>{{ __('messages.dashboard') }}</strong>
                </a>
              </div>

              <div class="col-lg-2 col-md-4">
                <a href="#" class="d-block megamenu-button-link dashbg-2">
                  <i class="fa fa-bed"></i>
                  <strong>{{ __('messages.rooms') }}</strong>
                </a>
              </div>

              <div class="col-lg-2 col-md-4">
                <a href="#" class="d-block megamenu-button-link dashbg-3">
                  <i class="fa fa-calendar"></i>
                  <strong>{{ __('messages.bookings') }}</strong>
                </a>
              </div>

              <div class="col-lg-2 col-md-4">
                <a href="#" class="d-block megamenu-button-link dashbg-4">
                  <i class="fa fa-picture-o"></i>
                  <strong>{{ __('messages.gallery') }}</strong>
                </a>
              </div>

              <div class="col-lg-2 col-md-4">
                <a href="#" class="d-block megamenu-button-link bg-danger">
                  <i class="fa fa-envelope"></i>
                  <strong>{{ __('messages.messages') }}</strong>
                </a>
              </div>

              <div class="col-lg-2 col-md-4">
                <a href="#" class="d-block megamenu-button-link bg-info">
                  <i class="fa fa-cog"></i>
                  <strong>{{ __('messages.settings') }}</strong>
                </a>
              </div>

            </div>
          </div>
        </div>

        <!-- Languages dropdown -->
        <!-- Languages dropdown -->
        <div class="list-inline-item dropdown">
          <a href="#" data-toggle="dropdown" class="nav-link">
            {{ app()->getLocale() == 'fa' ? 'فارسی' : 'English' }}
            <i class="fa fa-globe"></i>
          </a>

          <div class="dropdown-menu">
            <a href="{{ route('language.switch', 'en') }}" class="dropdown-item">
              English
            </a>

            <a href="{{ route('language.switch', 'fa') }}" class="dropdown-item">
              فارسی
            </a>
          </div>
        </div>
        <!-- Log out -->

        <div class="list-inline-item logout">
          <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="nav-link"
              style="color: rgb(169, 163, 163);background: rgb(65, 65, 71);border-radius:10px ; border-style: solid; border-color: rgb(38, 37, 41); cursor: pointer;">
              {{ __('messages.logout') }}
            </button>
          </form>
        </div>

      </div>
    </div>
  </nav>
</header>