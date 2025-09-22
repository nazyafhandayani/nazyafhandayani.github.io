<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <ul class="navbar-nav ms-3">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <!-- Navbar Search -->
    <li class="nav-item">
      <a class="nav-link" data-widget="navbar-search" href="#" role="button">
        <i class="fas fa-search"></i>
      </a>
      <div class="navbar-search-block">
        <form class="form-inline">
          <div class="input-group input-group-sm">
            <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
            <div class="input-group-append">
              <button class="btn btn-navbar" type="submit">
                <i class="fas fa-search"></i>
              </button>
              <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
        </form>
      </div>
    </li>

    <li class="nav-item dropdown me-3 ms-1">
      <a class="nav-link" data-toggle="dropdown" href="#">
        <div class="media d-flex align-items-center">
          <img src="{{ asset('adminlte') }}/dist/img/profile.png" alt="User Avatar" style="width: 30px;" class="mr-2 img-circle">
          <div class="media-body">
            <h5 class="dropdown-item-title">
              Hai {{ Auth::user()->nama ?? 'Pengguna' }}
            </h5>
          </div>
        </div>
      </a>
      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <a href="/logout" class="dropdown-item">
          Keluar
        </a>
      </div>
    </li>

    <!-- <li class="nav-item dropdown me-3">
      <a class="nav-link" data-toggle="dropdown" href="#">
        <div class="media d-flex align-items-center">
          <img src="{{ asset('adminlte') }}/dist/img/user1-128x128.jpg" alt="User Avatar" style="width: 30px;" class="mr-2 img-circle">
          <div class="media-body">
            <h5 class="dropdown-item-title">
              Hai Brad Diesel
            </h5>
          </div>
        </div>
      </a>
      <div class="dropdown-menu dropdown-menu-md">
        <a href="/logout" class="dropdown-item">
            Keluar
        </a>
      </div>
    </li> -->
  </ul>
</nav>