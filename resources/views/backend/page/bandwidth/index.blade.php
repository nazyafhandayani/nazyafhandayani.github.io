  @extends('backend/indexglobal')
  @section('content')

  <div class="content-wrapper">
      <div class="content-header">
          <div class="container-fluid">
              <div class="row">
                  <div class="col-xs-6">
                      <h1 class="m-0">Check Bandwith</h1>
                  </div>
              </div>

              <!-- Alert success -->
              @if(session('success'))
              <div class="alert alert-success">
                  {{ session('success') }}
              </div>
              @endif

                  <div class="row mt-4">
                      <div class="col-sm">
                          <ul class="nav nav-tabs">
                              <li class="nav-item">
                                  <a class="nav-link active" aria-current="page" href="#">History</a>
                              </li>
                              <li class="nav-item">
                                  <a class="nav-link" href="/bandwidth/check">Check</a>
                              </li>
                          </ul>
                      </div>
                  </div>
                  <div class="row">
                      <div class="col-sm">
                          <div class="card">
                              <div class="card-body">

                                  <div class="row">
                                      <div class="col-10">
                                          <form method="GET" class="mt-2">
                                              <div class="row">
                                                  <div class="col-4">
                                                      <label class="">Pilih Bulan:</label>
                                                      <input type="month" name="month" class="form-control" value="{{ $month ?? date('Y-m') }}">
                                                  </div>
                                                  <div class="col-4">
                                                      <label class="">Pilih Lokasi:</label>
                                                      <select name="ap_id" class="form-select" >
                                                          <option value="">-- Semua --</option>
                                                          @foreach($aps as $ap)
                                                          <option value="{{ $ap->id }}" {{ $ap_id == $ap->id ? 'selected' : '' }}>
                                                              {{ $ap->lokasi }}
                                                          </option>
                                                          @endforeach
                                                      </select>
                                                  </div>
                                                  <div class="col-4 align-self-center mt-4">
                                                      <button class="btn btn-sm btn-primary center">Filter</button>
                                                  </div>
                                              </div>

                                          </form>
                                      </div>

                                      <div class="col-2 align-self-center mt-4">
                                          <a href="/bandwidth/export?month={{ $month }}&ap_id={{ $ap_id }}" class="btn btn-sm ms-2 btn-success mt-2 text-light float-end">
                                              <i class="fas fa-download"></i>
                                              Excel
                                          </a>
                                      </div>
                                  </div>

                                  <table class="table table-bordered mt-3">
                                      <thead>
                                          <tr>
                                              <th>No</th>
                                              <th>Lokasi</th>
                                              <th>Download</th>
                                              <th>Upload</th>
                                              <th>Tanggal Cek</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                          @foreach ($bandwiths as $b)
                                          <tr>
                                              <td>{{ $loop->iteration + ($bandwiths->currentPage() - 1) * $bandwiths->perPage() }}</td>
                                              <td>{{ $b->ap->lokasi }}</td>
                                              <td>{{ number_format($b->download, 2) }}</td>
                                              <td>{{ number_format($b->upload, 2) }}</td>
                                              <td>{{ $b->created_at->format('Y-m-d H:i') }}</td>
                                          </tr>
                                          @endforeach
                                          </tr>

                                          @if ($bandwiths->isEmpty())
                                          <tr>
                                              <td colspan="5" class="text-center">Data tidak ditemukan</td>
                                          </tr>
                                          @endif
                                      </tbody>
                                  </table>
                                  <!-- Pagination -->
                                  <div class="d-flex justify-content-center mt-3">
                                      {{ $bandwiths->links() }}
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
          </div>
      </div>

  </div>

  @endsection