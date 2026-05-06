@extends('admin.layouts.main')
@section('title') Dashboard @endsection

@section('content')

{{-- ðŸŒŸ Page Loader --}}
<style>
  #page-loader {
    position: fixed;
    z-index: 9999;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: #f4f6f9;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: opacity 0.5s ease, visibility 0.5s ease;
  }
  #page-loader.hidden {
    opacity: 0;
    visibility: hidden;
  }
  .loader-spinner {
    border: 6px solid #e0e0e0;
    border-top: 6px solid #6777ef;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    animation: spin 0.8s linear infinite;
  }
  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }
</style>

<div id="page-loader">
  <div class="loader-spinner"></div>
</div>

{{-- ðŸŒŸ Dashboard Content --}}
<div class="main-content" id="main-content" style="display:none;">
  <section class="section">

    {{-- Centered Welcome Title --}}
    <div class="section-header text-center mb-4">
      <h2 class="font-weight-bold text-primary" style="color:#6777ef !important;">Welcome, James </h2>
      <p class="text-muted mb-0"> here's an overview of your activity</p>
    </div>

    {{-- Stats Cards --}}
    <div class="row">
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row">
                <div class="col-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Total Services</h5>
                    <h2 class="mb-3 font-18">{{ count($services) }}</h2>
                  </div>
                </div>
                <div class="col-6 pl-0">
                  <div class="banner-img">
                    <img src="{{ asset('admin/assets/img/banner/1.png') }}" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row">
                <div class="col-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Total Projects</h5>
                    <h2 class="mb-3 font-18">{{ count($projects) }}</h2>
                  </div>
                </div>
                <div class="col-6 pl-0">
                  <div class="banner-img">
                    <img src="{{ asset('admin/assets/img/banner/2.png') }}" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!--<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">-->
      <!--  <div class="card">-->
      <!--    <div class="card-statistic-4">-->
      <!--      <div class="align-items-center justify-content-between">-->
      <!--        <div class="row">-->
      <!--          <div class="col-6 pr-0 pt-3">-->
      <!--            <div class="card-content">-->
      <!--              <h5 class="font-15">Total Blogs</h5>-->
      <!--              <h2 class="mb-3 font-18">{{ count($blogs) }}</h2>-->
      <!--            </div>-->
      <!--          </div>-->
      <!--          <div class="col-6 pl-0">-->
      <!--            <div class="banner-img">-->
      <!--              <img src="{{ asset('admin/assets/img/banner/3.png') }}" alt="">-->
      <!--            </div>-->
      <!--          </div>-->
      <!--        </div>-->
      <!--      </div>-->
      <!--    </div>-->
      <!--  </div>-->
      <!--</div>-->

      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <div class="card-statistic-4">
            <div class="align-items-center justify-content-between">
              <div class="row">
                <div class="col-6 pr-0 pt-3">
                  <div class="card-content">
                    <h5 class="font-15">Total Leads</h5>
                    <h2 class="mb-3 font-18">{{ count($contacts) }}</h2>
                  </div>
                </div>
                <div class="col-6 pl-0">
                  <div class="banner-img">
                    <img src="{{ asset('admin/assets/img/banner/4.png') }}" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Calendar Section --}}
    <div class="row mt-4">
      <div class="col-12">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white d-flex align-items-center">
            <i class="fas fa-calendar-alt mr-2"></i>
            <h4 class="mb-0">Event Calendar</h4>
          </div>
          <div class="card-body">
            <div id="calendar" style="min-height: 650px;"></div>
          </div>
        </div>
      </div>
    </div>

  </section>
</div>

{{-- FullCalendar --}}
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const loader = document.getElementById('page-loader');
  const mainContent = document.getElementById('main-content');
  const calendarEl = document.getElementById('calendar');

  // Initialize calendar instance first (but don't render yet)
  const calendar = new FullCalendar.Calendar(calendarEl, {
    height: 'auto',
    initialView: 'dayGridMonth',
    themeSystem: 'standard',
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
    },
    selectable: false,
    editable: false,
    events: [] // no events for now
  });

  // After loader hides, show main content & render calendar properly
  setTimeout(() => {
    loader.classList.add('hidden');
    mainContent.style.display = 'block';
    setTimeout(() => {
      calendar.render();
    }, 200); // small delay ensures DOM is fully visible
  }, 800);
});
</script>


@endsection
