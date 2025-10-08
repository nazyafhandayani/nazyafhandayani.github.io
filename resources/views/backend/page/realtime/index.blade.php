  @extends('backend/indexglobal')
  @section('content')

  <div class="content-wrapper">
      <div class="content-header">
          <div class="container-fluid">
              <div class="row mb-2">
                  <div class="col-sm">
                      <h1 class="m-0">Realtime Access Point Bandara SSK2</h1>
                  </div>
              </div>

              <div class="row mt-4">
                  <div class="col-sm">
                      <div class="card">

                          <div class="card-body">
                              <table class="table table-bordered">
                                  <thead>
                                      <tr>
                                          <th>No</th>
                                          <th>Lokasi AP</th>
                                          <th>Status AP</th>
                                          <th>Latency AP</th>
                                          <th>Last Check</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                      @foreach ($realtime as $rl) <pre>{{ dd($rl->ap) }}</pre>
                                      <tr>
                                          <td>{{ $loop->iteration }}</td>
                                          <td>{{ $rl->ap?->lokasi ?? '-' }}</td>
                                          <td>{{ $rl->status_ap }}</td>
                                          <td>{{ $rl->latency }} ms</td>
                                          <td>{{ $rl->bandwith?->lastcheck ? \Carbon\Carbon::parse($rl->bandwith->lastcheck)->diffForHumans() : '-' }}</td>
                                      </tr>
                                      @endforeach

                                      @if ($realtime->isEmpty())
                                      <tr>
                                          <td colspan="5" class="text-center">Data tidak ditemukan</td>
                                      </tr>
                                      @endif
                                  </tbody>
                              </table>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>

  </div>
  @endsection