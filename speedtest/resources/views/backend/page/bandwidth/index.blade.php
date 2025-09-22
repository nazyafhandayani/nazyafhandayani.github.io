  @extends('backend/indexglobal')
  @section('content')

  <div class="content-wrapper">
      <div class="content-header">
          <div class="container-fluid">
              <div class="row">
                  <div class="col-sm-6">
                      <h1 class="m-0">Check Bandwith</h1>
                  </div>
              </div>

              @if(session('success'))
              <div class="alert alert-success">
                  {{ session('success') }}
              </div>
              @endif

              @if($errors->any())
              <div class="alert alert-danger">
                  <ul class="mb-0">
                      @foreach($errors->all() as $error)
                      <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
              @endif

              <div class="mt-4">
                  <div class="row">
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

                                  <form method="GET" class="mt-2 align-item-center d-flex">
                                      <span class="me-2">Pilih Bulan:</span>
                                      <input type="month" name="month" value="{{ $month }}">
                                      <button class="btn btn-sm ms-2 btn-primary">Lihat</button>
                                  </form>

                                  <table class="table table-bordered mt-3">
                                      <thead>
                                          <tr>
                                              <th>No</th>
                                              <th>Lokasi AP</th>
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
                                      </tbody>
                                  </table>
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