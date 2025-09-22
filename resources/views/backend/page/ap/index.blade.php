  @extends('backend/indexglobal')
  @section('content')

  <div class="content-wrapper">
      <div class="content-header">
          <div class="container-fluid">
              <div class="row mb-2">
                  <div class="col-sm">
                      <h1 class="m-0">Data Lokasi Pengecekan Bandwidth SSK2</h1>
                  </div>
              </div>

              <div class="row mt-4">
                  <div class="col-sm">
                      <div class="card">
                          <div class="card-header">
                              <!-- Button trigger modal -->
                              <button type="button" class="btn btn-primary my-2 btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo">
                                  <i class="nav-icon fas fa-plus mr-2"></i>Baru
                              </button>

                              <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                  <div class="modal-dialog">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Lokasi Baru</h1>
                                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                              <form method="POST" action="{{ url('/ap/save') }}">
                                                  @csrf
                                                  <div class="mb-3">
                                                      <label for="recipient-name" class="col-form-label">Nama AP:</label>
                                                      <input type="text" class="form-control" name="name" id="name" required>
                                                      @error('name')
                                                      <span class="text-danger">{{ $message }}</span>
                                                      @enderror
                                                  </div>
                                                  <div class="mb-3">
                                                      <label for="message-text" class="col-form-label">Lokasi:</label>
                                                      <input type="text" class="form-control" name="lokasi" id="lokasi" required>
                                                      @error('lokasi')
                                                      <span class="text-danger">{{ $message }}</span>
                                                      @enderror
                                                  </div>
                                                  <div class="modal-footer">
                                                      <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                      <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                                  </div>
                                              </form>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                          <!-- /.card-header -->
                          <div class="card-body">
                              <table class="table table-bordered">
                                  @if(session('success'))
                                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                                      {{ session('success') }}
                                      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                  </div>
                                  @endif

                                  <thead>
                                      <tr>
                                          <th>No</th>
                                          <th>Merk AP</th>
                                          <th>Lokasi AP</th>
                                          <th>Aksi</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                      @foreach ($ap as $a)
                                      <tr>
                                          <td>{{ $loop->iteration }}</td>
                                          <td>{{ $a->name }}</td>
                                          <td>{{ $a->lokasi }}</td>
                                          <td>
                                              <a href="#" class="btn btn-sm btn-primary"
                                                  style="width: 30px; height: 30px; padding: 1;" data-bs-toggle="modal" data-bs-target="#editModal{{ $a->id }}" data-bs-whatever="@mdo">
                                                  <i class="nav-icon fas fa-edit mr-2"></i>
                                              </a>

                                              <!--Modal edit-->
                                              <div class="modal fade" id="editModal{{ $a->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                  <div class="modal-dialog">
                                                      <div class="modal-content">
                                                          <div class="modal-header">
                                                              <h1 class="modal-title fs-5" id="exampleModalLabel">Edit AP</h1>
                                                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                          </div>
                                                          <div class="modal-body">
                                                              
                                                              <form method="POST" action="{{ url('/ap/update') }}">
                                                                  @csrf

                                                                  <input type="hidden" id="data-id" name="id" value="{{ $a->id }}">

                                                                  <div class="mb-3">
                                                                      <label for="recipient-name" class="col-form-label">Nama AP:</label>
                                                                      <input type="text" class="form-control" name="name" id="name" value="{{ $a->name }}">
                                                                  </div>
                                                                  <div class="mb-3">
                                                                      <label for="message-text" class="col-form-label">Lokasi:</label>
                                                                      <input type="text" class="form-control" name="lokasi" id="lokasi" value="{{ $a->lokasi }}">
                                                                  </div>
                                                                  <div class="modal-footer">
                                                                      <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                                      <button type="submit" class="btn btn-primary btn-sm">Perbarui</button>
                                                                  </div>
                                                              </form>
                                                          </div>
                                                      </div>
                                                  </div>
                                              </div>

                                              <a href="{{ '/ap/delete/' . $a['id'] }}" class="btn btn-sm btn-danger"
                                                  style="width: 30px; height: 30px; padding: 1;"
                                                  onclick="return confirm('Anda yakin menghapus data ini?')">
                                                  <i class="nav-icon fas fa-trash mr-2"></i>
                                              </a>
                                          </td>
                                      </tr>
                                      @endforeach
                                  </tbody>
                              </table>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>

  </div>

  @if ($errors->any())
  <script>
      var myModal = new bootstrap.Modal(document.getElementById('exampleModal'));
      myModal.show();
  </script>
  @endif
  @endsection