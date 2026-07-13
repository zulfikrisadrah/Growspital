  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      @php
          $segment = request()->segment(1);
          $pageTitle = 'Dashboard';
          if ($segment == 'user-list') {
              $pageTitle = 'User List';
          } elseif ($segment == 'obat-list') {
              $pageTitle = 'Medicine List';
          } elseif ($segment == 'pasien-list') {
              $pageTitle = 'Patient List';
          } elseif ($segment == 'user-profile') {
              $pageTitle = 'Profile';
          } elseif ($segment == 'riwayat-saya') {
              $pageTitle = 'Medical Records';
          }
      @endphp
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link font-weight-bold">{{ $pageTitle }}</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
    </ul>
  </nav>