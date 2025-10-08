  <aside class="main-sidebar sidebar-light-lightblue elevation-4">
      <div class="mb-2 mt-5 text-center">
              <h5 class="brand-text text-dark font-weight">Traffic Bandwith SSK2</h5>
      </div>

      <!-- Sidebar -->
      <div class="sidebar mt-5">
          <nav class="mt-2">
              <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                  <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                  <li class="nav-item">
                      <a href="/dasbor" class="nav-link {{ Request::is('dasbor') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-tachometer-alt"></i>
                          <p>
                              Dashboard
                          </p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="/bandwidth" class="nav-link {{ Request::is('bandwidth') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-signal"></i>
                          <p>
                              Bandwith
                          </p>
                      </a>
                  </li>

                  @if(Auth::user()->isAdmin())
                  <li class="nav-item">
                      <a href="/ap" class="nav-link {{ Request::is('ap') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-wifi"></i>
                          <p>
                              Access Point
                          </p>
                      </a>
                  </li>
                  @endif

                  @if(Auth::user()->isAdmin())
                  <li class="nav-item">
                      <a href="/realtime" class="nav-link {{ Request::is('realtime') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-sync"></i>
                          <p>
                              Real Time
                          </p>
                      </a>
                  </li>
                  @endif
              </ul>
          </nav>
      </div>
  </aside>