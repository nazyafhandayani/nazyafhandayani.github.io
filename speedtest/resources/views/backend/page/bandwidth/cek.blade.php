  @extends('backend/indexglobal')
  @section('content')

  <div class="content-wrapper">
      <div class="content-header">
          <div class="container-fluid">
              <div class="row mb-2">
                  <div class="col-sm-6">
                      <h1 class="m-0">Check Bandwith</h1>
                  </div>
              </div>

              <div class="mt-4">
                  <div class="row">
                      <div class="col-sm">
                          <ul class="nav nav-tabs">
                              <li class="nav-item">
                                  <a class="nav-link" href="/bandwidth">History</a>
                              </li>
                              <li class="nav-item">
                                  <a class="nav-link active" aria-current="page" href="#">Check</a>
                              </li>
                          </ul>
                      </div>
                  </div>
                  <div class="row">
                      <div class="col-sm">
                          <div class="card">
                              <div class="card-body">
                                  @if (session('success'))
                                  <div class="alert alert-success">
                                      {{ session('success') }}
                                  </div>
                                  @endif

                                  @if ($errors->any())
                                  <div class="alert alert-danger">
                                      <ul class="mb-0">
                                          @foreach ($errors->all() as $error)
                                          <li>{{ $error }}</li>
                                          @endforeach
                                      </ul>
                                  </div>
                                  @endif

                                  <table class="table table-bordered">
                                      <thead>
                                          <tr>
                                              <th>No</th>
                                              <th>Lokasi AP</th>
                                              <th>Cek Sekarang</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                          @foreach ($aps as $ap)
                                          <tr>
                                              <td>{{ $loop->iteration }}</td>
                                              <td>{{ $ap->lokasi }}</td>
                                              <td>
                                                  <form action="{{ url('/bandwidth/starts') }}" method="POST" id="form-{{ $ap->id }}">
                                                      @csrf
                                                      <input type="hidden" name="ap_id" value="{{ $ap->id }}">
                                                      <input type="hidden" name="download" id="download-{{ $ap->id }}">
                                                      <input type="hidden" name="upload" id="upload-{{ $ap->id }}">
                                                      <button type="button" class="btn btn-sm btn-info text-light mb-2 starts-speedtest" data-ap="{{ $ap->id }}">
                                                          Mulai
                                                      </button>
                                                  </form>
                                                  <span id="status-{{ $ap->id }}" class="text-muted"></span>
                                              </td>
                                          </tr>
                                          @endforeach
                                          </tr>
                                      </tbody>
                                  </table>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>

  </div>

  @endsection