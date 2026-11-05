<div class="page-content">
  <div class="page-header">
    <div class="container-fluid">
      <h2 class="h5 no-margin-bottom">{{ __('messages.dashboard') }}</h2>
    </div>
  </div>

  <section class="no-padding-top no-padding-bottom">
    <div class="container-fluid">
      <div class="row">

        <div class="col-md-3 col-sm-6">
          <div class="statistic-block block">
            <div class="progress-details d-flex align-items-end justify-content-between">
              <div class="title">
                <div class="icon"><i class="icon-user-1"></i></div>
                <strong>{{ __('messages.new_guests') }}</strong>
              </div>
              <div class="number dashtext-1">27</div>
            </div>
            <div class="progress progress-template">
              <div role="progressbar" style="width: 30%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                class="progress-bar progress-bar-template dashbg-1"></div>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="statistic-block block">
            <div class="progress-details d-flex align-items-end justify-content-between">
              <div class="title">
                <div class="icon"><i class="icon-contract"></i></div>
                <strong>{{ __('messages.new_bookings') }}</strong>
              </div>
              <div class="number dashtext-2">375</div>
            </div>
            <div class="progress progress-template">
              <div role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"
                class="progress-bar progress-bar-template dashbg-2"></div>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="statistic-block block">
            <div class="progress-details d-flex align-items-end justify-content-between">
              <div class="title">
                <div class="icon"><i class="icon-paper-and-pencil"></i></div>
                <strong>{{ __('messages.guest_requests') }}</strong>
              </div>
              <div class="number dashtext-3">140</div>
            </div>
            <div class="progress progress-template">
              <div role="progressbar" style="width: 55%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"
                class="progress-bar progress-bar-template dashbg-3"></div>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="statistic-block block">
            <div class="progress-details d-flex align-items-end justify-content-between">
              <div class="title">
                <div class="icon"><i class="icon-writing-whiteboard"></i></div>
                <strong>{{ __('messages.total_rooms') }}</strong>
              </div>
              <div class="number dashtext-4">41</div>
            </div>
            <div class="progress progress-template">
              <div role="progressbar" style="width: 35%" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"
                class="progress-bar progress-bar-template dashbg-4"></div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section class="no-padding-bottom">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-4">
          <div class="bar-chart block no-margin-bottom">
            <canvas id="barChartExample1"></canvas>
          </div>
          <div class="bar-chart block">
            <canvas id="barChartExample2"></canvas>
          </div>
        </div>

        <div class="col-lg-8">
          <div class="line-cahrt block">
            <canvas id="lineCahrt"></canvas>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="no-padding-bottom">
    <div class="container-fluid">
      <div class="row">

        <div class="col-lg-6">
          <div class="stats-2-block block d-flex">

            <div class="stats-2 d-flex">
              <div class="stats-2-arrow low"><i class="fa fa-caret-down"></i></div>
              <div class="stats-2-content">
                <strong class="d-block">5.657</strong>
                <span class="d-block">{{ __('messages.confirmed_bookings') }}</span>
                <div class="progress progress-template progress-small">
                  <div role="progressbar" style="width: 60%;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                    class="progress-bar progress-bar-template progress-bar-small dashbg-2"></div>
                </div>
              </div>
            </div>

            <div class="stats-2 d-flex">
              <div class="stats-2-arrow height"><i class="fa fa-caret-up"></i></div>
              <div class="stats-2-content">
                <strong class="d-block">3.1459</strong>
                <span class="d-block">{{ __('messages.pending_bookings') }}</span>
                <div class="progress progress-template progress-small">
                  <div role="progressbar" style="width: 35%;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                    class="progress-bar progress-bar-template progress-bar-small dashbg-3"></div>
                </div>
              </div>
            </div>

          </div>

          <div class="stats-3-block block d-flex">
            <div class="stats-3">
              <strong class="d-block">745</strong>
              <span class="d-block">{{ __('messages.total_reservations') }}</span>
              <div class="progress progress-template progress-small">
                <div role="progressbar" style="width: 35%;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                  class="progress-bar progress-bar-template progress-bar-small dashbg-1"></div>
              </div>
            </div>

            <div class="stats-3 d-flex justify-content-between text-center">
              <div class="item">
                <strong class="d-block strong-sm">4.124</strong>
                <span class="d-block span-sm">{{ __('messages.approved') }}</span>
                <div class="line"></div>
                <small>+246</small>
              </div>

              <div class="item">
                <strong class="d-block strong-sm">2.147</strong>
                <span class="d-block span-sm">{{ __('messages.rejected') }}</span>
                <div class="line"></div>
                <small>+416</small>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="drills-chart block">
            <canvas id="lineChart1"></canvas>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section class="no-padding-bottom">
    <div class="container-fluid">
      <div class="row">

        <div class="col-lg-4">
          <div class="user-block block text-center">
            <div class="avatar">
              <img src="img/avatar-1.jpg" alt="..." class="img-fluid">
              <div class="order dashbg-2">1st</div>
            </div>
            <a href="#" class="user-title">
              <h3 class="h5">Richard Nevoreski</h3>
              <span>@richardnevo</span>
            </a>
            <div class="contributions">950 {{ __('messages.bookings_managed') }}</div>
            <div class="details d-flex">
              <div class="item"><i class="icon-info"></i><strong>150</strong></div>
              <div class="item"><i class="fa fa-gg"></i><strong>340</strong></div>
              <div class="item"><i class="icon-flow-branch"></i><strong>460</strong></div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="user-block block text-center">
            <div class="avatar">
              <img src="img/avatar-4.jpg" alt="..." class="img-fluid">
              <div class="order dashbg-1">2nd</div>
            </div>
            <a href="#" class="user-title">
              <h3 class="h5">Samuel Watson</h3>
              <span>@samwatson</span>
            </a>
            <div class="contributions">772 {{ __('messages.bookings_managed') }}</div>
            <div class="details d-flex">
              <div class="item"><i class="icon-info"></i><strong>80</strong></div>
              <div class="item"><i class="fa fa-gg"></i><strong>420</strong></div>
              <div class="item"><i class="icon-flow-branch"></i><strong>272</strong></div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="user-block block text-center">
            <div class="avatar">
              <img src="img/avatar-6.jpg" alt="..." class="img-fluid">
              <div class="order dashbg-4">3rd</div>
            </div>
            <a href="#" class="user-title">
              <h3 class="h5">Sebastian Wood</h3>
              <span>@sebastian</span>
            </a>
            <div class="contributions">620 {{ __('messages.bookings_managed') }}</div>
            <div class="details d-flex">
              <div class="item"><i class="icon-info"></i><strong>150</strong></div>
              <div class="item"><i class="fa fa-gg"></i><strong>280</strong></div>
              <div class="item"><i class="icon-flow-branch"></i><strong>190</strong></div>
            </div>
          </div>
        </div>

      </div>

      <div class="public-user-block block">
        <div class="row d-flex align-items-center">
          <div class="col-lg-4 d-flex align-items-center">
            <div class="order">4th</div>
            <div class="avatar">
              <img src="img/avatar-1.jpg" alt="..." class="img-fluid">
            </div>
            <a href="#" class="name">
              <strong class="d-block">Tomas Hecktor</strong>
              <span class="d-block">@tomhecktor</span>
            </a>
          </div>
          <div class="col-lg-4 text-center">
            <div class="contributions">410 {{ __('messages.bookings_managed') }}</div>
          </div>
          <div class="col-lg-4">
            <div class="details d-flex">
              <div class="item"><i class="icon-info"></i><strong>110</strong></div>
              <div class="item"><i class="fa fa-gg"></i><strong>200</strong></div>
              <div class="item"><i class="icon-flow-branch"></i><strong>100</strong></div>
            </div>
          </div>
        </div>
      </div>

      <div class="public-user-block block">
        <div class="row d-flex align-items-center">
          <div class="col-lg-4 d-flex align-items-center">
            <div class="order">5th</div>
            <div class="avatar">
              <img src="img/avatar-2.jpg" alt="..." class="img-fluid">
            </div>
            <a href="#" class="name">
              <strong class="d-block">Alexander Shelby</strong>
              <span class="d-block">@alexshelby</span>
            </a>
          </div>
          <div class="col-lg-4 text-center">
            <div class="contributions">320 {{ __('messages.bookings_managed') }}</div>
          </div>
          <div class="col-lg-4">
            <div class="details d-flex">
              <div class="item"><i class="icon-info"></i><strong>150</strong></div>
              <div class="item"><i class="fa fa-gg"></i><strong>120</strong></div>
              <div class="item"><i class="icon-flow-branch"></i><strong>50</strong></div>
            </div>
          </div>
        </div>
      </div>

      <div class="public-user-block block">
        <div class="row d-flex align-items-center">
          <div class="col-lg-4 d-flex align-items-center">
            <div class="order">6th</div>
            <div class="avatar">
              <img src="img/avatar-6.jpg" alt="..." class="img-fluid">
            </div>
            <a href="#" class="name">
              <strong class="d-block">Arther Kooper</strong>
              <span class="d-block">@artherkooper</span>
            </a>
          </div>
          <div class="col-lg-4 text-center">
            <div class="contributions">170 {{ __('messages.bookings_managed') }}</div>
          </div>
          <div class="col-lg-4">
            <div class="details d-flex">
              <div class="item"><i class="icon-info"></i><strong>60</strong></div>
              <div class="item"><i class="fa fa-gg"></i><strong>70</strong></div>
              <div class="item"><i class="icon-flow-branch"></i><strong>40</strong></div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <section class="margin-bottom-sm">
    <div class="container-fluid">
      <div class="row d-flex align-items-stretch">

        <div class="col-lg-4">
          <div class="stats-with-chart-1 block">
            <div class="title">
              <strong class="d-block">{{ __('messages.room_revenue') }}</strong>
              <span class="d-block">{{ __('messages.room_revenue_description') }}</span>
            </div>
            <div class="row d-flex align-items-end justify-content-between">
              <div class="col-5">
                <div class="text">
                  <strong class="d-block dashtext-3">$740</strong>
                  <span class="d-block">{{ __('messages.this_month') }}</span>
                  <small class="d-block">320 {{ __('messages.bookings') }}</small>
                </div>
              </div>
              <div class="col-7">
                <div class="bar-chart chart">
                  <canvas id="salesBarChart1"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="stats-with-chart-1 block">
            <div class="title">
              <strong class="d-block">{{ __('messages.guest_visits') }}</strong>
              <span class="d-block">{{ __('messages.guest_visits_description') }}</span>
            </div>
            <div class="row d-flex align-items-end justify-content-between">
              <div class="col-4">
                <div class="text">
                  <strong class="d-block dashtext-1">457</strong>
                  <span class="d-block">{{ __('messages.this_month') }}</span>
                  <small class="d-block">210 {{ __('messages.visits') }}</small>
                </div>
              </div>
              <div class="col-8">
                <div class="bar-chart chart">
                  <canvas id="visitPieChart"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="stats-with-chart-1 block">
            <div class="title">
              <strong class="d-block">{{ __('messages.booking_activity') }}</strong>
              <span class="d-block">{{ __('messages.booking_activity_description') }}</span>
            </div>
            <div class="row d-flex align-items-end justify-content-between">
              <div class="col-5">
                <div class="text">
                  <strong class="d-block dashtext-2">80%</strong>
                  <span class="d-block">{{ __('messages.this_month') }}</span>
                  <small class="d-block">+35 {{ __('messages.bookings') }}</small>
                </div>
              </div>
              <div class="col-7">
                <div class="bar-chart chart">
                  <canvas id="salesBarChart2"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section class="no-padding-bottom">
    <div class="container-fluid">
      <div class="row">

        <div class="col-lg-6">
          <div class="checklist-block block">
            <div class="title">
              <strong>{{ __('messages.hotel_task_list') }}</strong>
            </div>

            <div class="checklist">
              <div class="item d-flex align-items-center">
                <input type="checkbox" id="input-1" name="input-1" class="checkbox-template">
                <label for="input-1">{{ __('messages.task_clean_rooms') }}</label>
              </div>

              <div class="item d-flex align-items-center">
                <input type="checkbox" id="input-2" name="input-2" checked class="checkbox-template">
                <label for="input-2">{{ __('messages.task_check_bookings') }}</label>
              </div>

              <div class="item d-flex align-items-center">
                <input type="checkbox" id="input-3" name="input-3" class="checkbox-template">
                <label for="input-3">{{ __('messages.task_guest_requests') }}</label>
              </div>

              <div class="item d-flex align-items-center">
                <input type="checkbox" id="input-4" name="input-4" class="checkbox-template">
                <label for="input-4">{{ __('messages.task_update_room_info') }}</label>
              </div>

              <div class="item d-flex align-items-center">
                <input type="checkbox" id="input-5" name="input-5" class="checkbox-template">
                <label for="input-5">{{ __('messages.task_review_messages') }}</label>
              </div>

              <div class="item d-flex align-items-center">
                <input type="checkbox" id="input-6" name="input-6" class="checkbox-template">
                <label for="input-6">{{ __('messages.task_prepare_checkins') }}</label>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="messages-block block">
            <div class="title">
              <strong>{{ __('messages.new_messages') }}</strong>
            </div>

            <div class="messages">

              <a href="#" class="message d-flex align-items-center">
                <div class="profile">
                  <img src="img/avatar-3.jpg" alt="..." class="img-fluid">
                  <div class="status online"></div>
                </div>
                <div class="content">
                  <strong class="d-block">Nadia Halsey</strong>
                  <span class="d-block">{{ __('messages.message_booking_inquiry') }}</span>
                  <small class="date d-block">9:30am</small>
                </div>
              </a>

              <a href="#" class="message d-flex align-items-center">
                <div class="profile">
                  <img src="img/avatar-2.jpg" alt="..." class="img-fluid">
                  <div class="status away"></div>
                </div>
                <div class="content">
                  <strong class="d-block">Peter Ramsy</strong>
                  <span class="d-block">{{ __('messages.message_room_availability') }}</span>
                  <small class="date d-block">7:40am</small>
                </div>
              </a>

              <a href="#" class="message d-flex align-items-center">
                <div class="profile">
                  <img src="img/avatar-1.jpg" alt="..." class="img-fluid">
                  <div class="status busy"></div>
                </div>
                <div class="content">
                  <strong class="d-block">Sam Kaheil</strong>
                  <span class="d-block">{{ __('messages.message_special_request') }}</span>
                  <small class="date d-block">6:55am</small>
                </div>
              </a>

              <a href="#" class="message d-flex align-items-center">
                <div class="profile">
                  <img src="img/avatar-5.jpg" alt="..." class="img-fluid">
                  <div class="status offline"></div>
                </div>
                <div class="content">
                  <strong class="d-block">Sara Wood</strong>
                  <span class="d-block">{{ __('messages.message_checkin_question') }}</span>
                  <small class="date d-block">10:30pm</small>
                </div>
              </a>

              <a href="#" class="message d-flex align-items-center">
                <div class="profile">
                  <img src="img/avatar-1.jpg" alt="..." class="img-fluid">
                  <div class="status online"></div>
                </div>
                <div class="content">
                  <strong class="d-block">Nader Magdy</strong>
                  <span class="d-block">{{ __('messages.message_hotel_services') }}</span>
                  <small class="date d-block">9:47pm</small>
                </div>
              </a>

            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section>
    <div class="container-fluid">
      <div class="row">

        <div class="col-lg-4">
          <div class="stats-with-chart-2 block">
            <div class="title">
              <strong class="d-block">{{ __('messages.online_bookings') }}</strong>
              <span class="d-block">{{ __('messages.online_bookings_description') }}</span>
            </div>
            <div class="piechart chart">
              <canvas id="pieChartHome1"></canvas>
              <div class="text">
                <strong class="d-block">$2.145</strong>
                <span class="d-block">{{ __('messages.revenue') }}</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="stats-with-chart-2 block">
            <div class="title">
              <strong class="d-block">{{ __('messages.direct_bookings') }}</strong>
              <span class="d-block">{{ __('messages.direct_bookings_description') }}</span>
            </div>
            <div class="piechart chart">
              <canvas id="pieChartHome2"></canvas>
              <div class="text">
                <strong class="d-block">$7.784</strong>
                <span class="d-block">{{ __('messages.revenue') }}</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="stats-with-chart-2 block">
            <div class="title">
              <strong class="d-block">{{ __('messages.partner_bookings') }}</strong>
              <span class="d-block">{{ __('messages.partner_bookings_description') }}</span>
            </div>
            <div class="piechart chart">
              <canvas id="pieChartHome3"></canvas>
              <div class="text">
                <strong class="d-block">$4.957</strong>
                <span class="d-block">{{ __('messages.revenue') }}</span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>