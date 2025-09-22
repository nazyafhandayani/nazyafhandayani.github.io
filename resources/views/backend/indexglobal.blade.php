<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pemeriksaan Bandwith Bandara SSK2 PKU</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('adminlte')}}/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="{{asset('adminlte')}}/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="{{asset('adminlte')}}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="{{asset('adminlte')}}/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('adminlte')}}/dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{asset('adminlte')}}/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{asset('adminlte')}}/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="{{asset('adminlte')}}/plugins/summernote/summernote-bs4.min.css">

  <!--Bootstrap-->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

  <!--Pagination-->
  <link rel="stylesheet" href="{{asset('adminlte')}}/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="{{asset('adminlte')}}/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="{{asset('adminlte')}}/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    #startStopBtn {
      display: inline-block;
      margin: 0 auto;
      color: #6060AA;
      background-color: rgba(0, 0, 0, 0);
      border: 0.15em solid #6060FF;
      border-radius: 0.3em;
      transition: all 0.3s;
      box-sizing: border-box;
      width: 50px;
      height: 30px;
      line-height: 2.7em;
      cursor: pointer;
      box-shadow: 0 0 0 rgba(0, 0, 0, 0.1), inset 0 0 0 rgba(0, 0, 0, 0.1);
    }

    #startStopBtn:hover {
      box-shadow: 0 0 2em rgba(0, 0, 0, 0.1), inset 0 0 1em rgba(0, 0, 0, 0.1);
    }

    #startStopBtn.running {
      background-color: #FF3030;
      border-color: #FF6060;
      color: #FFFFFF;
    }

    #startStopBtn:before {
      content: "Mulai";
    }
  </style>
</head>

<body onload="initServers()" class="sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- INCLUDE -->
    @include('backend/layout/navbar')
    @include('backend/layout/sidebar')


    <div class="container-fluid mt-2">
      @yield('content')
    </div>


    @include('backend/layout/footer')

  </div>

  <!-- jQuery -->
  <script src="{{asset('adminlte')}}/plugins/jquery/jquery.min.js"></script>
  <!-- jQuery UI 1.11.4 -->
  <script src="{{asset('adminlte')}}/plugins/jquery-ui/jquery-ui.min.js"></script>
  <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
  <script>
    $.widget.bridge('uibutton', $.ui.button)
  </script>
  <!-- Bootstrap 4 -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- ChartJS -->
  <script src="{{asset('adminlte')}}/plugins/chart.js/Chart.min.js"></script>
  <!-- Sparkline -->
  <script src="{{asset('adminlte')}}/plugins/sparklines/sparkline.js"></script>
  <!-- JQVMap -->
  <script src="{{asset('adminlte')}}/plugins/jqvmap/jquery.vmap.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
  <!-- jQuery Knob Chart -->
  <script src="{{asset('adminlte')}}/plugins/jquery-knob/jquery.knob.min.js"></script>
  <!-- daterangepicker -->
  <script src="{{asset('adminlte')}}/plugins/moment/moment.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/daterangepicker/daterangepicker.js"></script>
  <!-- Tempusdominus Bootstrap 4 -->
  <script src="{{asset('adminlte')}}/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
  <!-- Summernote -->
  <script src="{{asset('adminlte')}}/plugins/summernote/summernote-bs4.min.js"></script>
  <!-- overlayScrollbars -->
  <script src="{{asset('adminlte')}}/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
  <!-- AdminLTE App -->
  <script src="{{asset('adminlte')}}/dist/js/adminlte.js"></script>
  <!-- AdminLTE for demo purposes -->
  <script src="{{asset('adminlte')}}/dist/js/demo.js"></script>
  <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
  <script src="{{asset('adminlte')}}/dist/js/pages/dashboard.js"></script>

  <!-- Librespeed -->
  <script type="text/javascript" src="{{asset('librespeed')}}/speedtest.js"></script>
  <script type="text/javascript" src="{{asset('librespeed')}}/speedtest_worker.js"></script>

  <!-- Ajax -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="{{asset('ajax')}}/start.js"></script>

  <!-- Chart -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="{{asset('ajax')}}/traffic.js"></script>

  <!-- Pagination -->
  <script src="{{asset('adminlte')}}/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/jszip/jszip.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/pdfmake/pdfmake.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/pdfmake/vfs_fonts.js"></script>
  <script src="{{asset('adminlte')}}/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/datatables-buttons/js/buttons.print.min.js"></script>
  <script src="{{asset('adminlte')}}/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

  <script>
    var s = new Speedtest(); //create speed test object
    s.setParameter("telemetry_level", "basic"); //enable basic telemetry (for results sharing)

    //SERVER AUTO SELECTION
    function initServers() {
      if (SPEEDTEST_SERVERS.length == 0) { //standalone installation
        //just make the UI visible
        I("loading").className = "hidden";
        I("serverArea").style.display = "none";
        I("testWrapper").className = "visible";
        initUI();
      } else { //multiple servers
        var noServersAvailable = function() {
          I("message").innerHTML = "No servers available";
        }
        var runServerSelect = function() {
          s.selectServer(function(server) {
            if (server != null) { //at least 1 server is available
              I("loading").className = "hidden"; //hide loading message
              //populate server list for manual selection
              for (var i = 0; i < SPEEDTEST_SERVERS.length; i++) {
                if (SPEEDTEST_SERVERS[i].pingT == -1) continue;
                var option = document.createElement("option");
                option.value = i;
                option.textContent = SPEEDTEST_SERVERS[i].name;
                if (SPEEDTEST_SERVERS[i] === server) option.selected = true;
                I("server").appendChild(option);
              }
              //show test UI
              I("testWrapper").className = "visible";
              initUI();
            } else { //no servers are available, the test cannot proceed
              noServersAvailable();
            }
          });
        }
        if (typeof SPEEDTEST_SERVERS === "string") {
          //need to fetch list of servers from specified URL
          s.loadServerList(SPEEDTEST_SERVERS, function(servers) {
            if (servers == null) { //failed to load server list
              noServersAvailable();
            } else { //server list loaded
              SPEEDTEST_SERVERS = servers;
              runServerSelect();
            }
          });
        } else {
          //hardcoded server list
          s.addTestPoints(SPEEDTEST_SERVERS);
          runServerSelect();
        }
      }
    }


    //UI CODE
    var uiData = null;

    function startStop() {
      if (s.getState() == 3) {
        //speed test is running, abort
        s.abort();
        data = null;
        I("startStopBtn").className = "";
        I("server").disabled = false;
        initUI();
      } else {
        //test is not running, begin
        I("startStopBtn").className = "running";
        I("shareArea").style.display = "none";
        I("server").disabled = true;
        // setiap update
        s.onupdate = function(data) {
          uiData = data;
        };

        // ketika selesai
        s.onend = function(aborted) {
          if (!aborted) {
            var download = parseFloat(uiData.dlStatus) || 0;
            var upload = parseFloat(uiData.ulStatus) || 0;

            // isi hidden input sesuai ap_id
            document.getElementById("download-" + apId).value = download;
            document.getElementById("upload-" + apId).value = upload;

            // submit form sesuai ap_id
            document.getElementById("form-" + apId).submit();
          }
        };

        s.start();
      }
    }
  </script>
</body>

</html>