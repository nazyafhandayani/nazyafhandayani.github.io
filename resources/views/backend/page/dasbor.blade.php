  @extends('backend/indexglobal')
  @section('content')

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-4">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div>
        </div>

        <div class="chart border bg-white p-3">
          <div class="row">
            <div class="col">
              <form method="GET" class="mt-2">
                <div class="row">
                  <div class="col-4">
                    <label class="">Pilih Bulan:</label>
                    <input type="month" name="month" class="form-control" value="{{ $month ?? date('Y-m') }}">
                  </div>
                  <div class="col-4">
                    <label class="">Pilih Lokasi:</label>
                    <select name="ap_id" class="form-select">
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
          </div>

          <div class="row mt-4">
            <div class="col">
              <div id="bandwidthChartWrapper"
                data-labels='@json($labels)'
                data-downloads='@json($downloads)'
                data-uploads='@json($uploads)'>
                <canvas id="bandwidthChart" height="80"></canvas>
                <div id="bandwidthAverage" style="margin-top:10px; text-align:center;">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  @endsection