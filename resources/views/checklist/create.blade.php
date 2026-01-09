<!DOCTYPE html>
<html lang="id">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Checklist Data Center</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
}

/* Card */
.card {
  border-radius: 18px;
  border: none;
  box-shadow: 0 10px 28px rgba(0,0,0,.08);
}

.card-header {
  background: transparent;
  font-weight: 700;
  border-bottom: 1px solid #eee;
}

/* Input */
.form-control {
  border-radius: 14px;
}

/* Status button */
.btn-group .btn {
  border-radius: 14px;
  font-weight: 600;
}

.btn-check:checked + .btn {
  transform: scale(1.04);
  border-width: 2px;
}

/* Page title */
.page-title {
  font-weight: 800;
  letter-spacing: .3px;
}

/* Primary CTA */
.btn-primary {
  border-radius: 18px;
  font-weight: 700;
}
</style>
</head>

<body class="bg-light p-3">

<div class="container">

<!-- HEADER -->
<h4 class="mb-3 text-center page-title">
📋 Checklist Data Center
</h4>

<a href="/checklists" class="btn btn-outline-secondary w-100 mb-3">
📑 Lihat Checklist Harian
</a>

@if(session('success'))
<div class="alert alert-success rounded-4">
  ✅ {{ session('success') }}
</div>
@endif

<form method="POST" action="/store">
@csrf

<!-- ================= INFO UMUM ================= -->
<div class="card mb-4">
<div class="card-body">

<label class="fw-semibold">📅 Tanggal</label>
<input type="date" class="form-control mb-3"
       name="date"
       value="{{ now()->toDateString() }}"
       required>

<label class="fw-semibold">👤 Nama Petugas</label>
<input class="form-control mb-3"
       name="officer"
       placeholder="Nama Petugas"
       required>

<label class="fw-semibold">🕒 Shift</label>
<select class="form-control" name="shift" required>
  <option value="">Pilih Shift</option>
  <option>Pagi</option>
  <option>Sore</option>
  <option>Malam</option>
</select>

</div>
</div>

<!-- ================= PAC ================= -->
<div class="card mb-4">
<div class="card-header">🌡️ PAC</div>
<div class="card-body">

<label>Temperature (°C)</label>
<input type="number" step="0.1" class="form-control mb-2"
       placeholder="Contoh: 22.5"
       name="checklist[pac][temp]" required>

<label>Humidity (%)</label>
<input type="number" class="form-control mb-2"
       placeholder="Contoh: 55"
       name="checklist[pac][humidity]" required>

<label class="fw-semibold">Alarm</label>
<div class="btn-group w-100">
@foreach(['ok'=>'success','problem'=>'danger'] as $val=>$color)
<input type="radio" class="btn-check"
       name="checklist[pac][alarm]"
       value="{{ $val }}"
       id="pac_alarm_{{ $val }}"
       {{ $val=='ok'?'checked':'' }}>
<label class="btn btn-outline-{{ $color }}" for="pac_alarm_{{ $val }}">
{{ $val=='ok' ? '✅ OK' : '❌ PROBLEM' }}
</label>
@endforeach
</div>

</div>
</div>

<!-- ================= UPS ================= -->
<div class="card mb-4">
<div class="card-header">🔋 UPS</div>
<div class="card-body">

@foreach(['ups1'=>'UPS 1','ups2'=>'UPS 2'] as $key=>$label)
<label class="fw-semibold">{{ $label }}</label>
<div class="btn-group w-100 mb-3">
@foreach(['ok'=>'success','warning'=>'warning','problem'=>'danger'] as $val=>$color)
<input type="radio" class="btn-check"
       name="checklist[ups][{{ $key }}]"
       value="{{ $val }}"
       id="{{ $key }}_{{ $val }}"
       {{ $val=='ok'?'checked':'' }}>
<label class="btn btn-outline-{{ $color }}" for="{{ $key }}_{{ $val }}">
{{ strtoupper($val) }}
</label>
@endforeach
</div>
@endforeach

</div>
</div>

<!-- ================= EMS ================= -->
<div class="card mb-4">
<div class="card-header">🌡️ EMS</div>
<div class="card-body">

<label>Temperature Room 1 (°C)</label>
<input type="number" step="0.1" class="form-control mb-2"
       name="checklist[ems][temp_room1]" required>

<label>Temperature Room 2 (°C)</label>
<input type="number" step="0.1" class="form-control"
       name="checklist[ems][temp_room2]" required>

</div>
</div>

<!-- ================= FSS ================= -->
<div class="card mb-4">
<div class="card-header">🧯 FSS</div>
<div class="card-body">

@foreach(['lcd_panel'=>'LCD Panel','selenoid'=>'Selenoid'] as $key=>$label)
<label class="fw-semibold">{{ $label }}</label>
<div class="btn-group w-100 mb-3">
@foreach(['ok'=>'success','problem'=>'danger'] as $val=>$color)
<input type="radio" class="btn-check"
       name="checklist[fss][{{ $key }}]"
       value="{{ $val }}"
       id="fss_{{ $key }}_{{ $val }}"
       {{ $val=='ok'?'checked':'' }}>
<label class="btn btn-outline-{{ $color }}" for="fss_{{ $key }}_{{ $val }}">
{{ strtoupper($val) }}
</label>
@endforeach
</div>
@endforeach

</div>
</div>

<!-- ================= RACK & CABLING ================= -->
<div class="card mb-4">
<div class="card-header">🗄️ Rack & Cabling</div>
<div class="card-body">

@foreach(['rack'=>'Rack','cabling'=>'Cabling'] as $key=>$label)
<label class="fw-semibold">{{ $label }}</label>
<div class="btn-group w-100 mb-3">
@foreach(['ok'=>'success','warning'=>'warning','problem'=>'danger'] as $val=>$color)
<input type="radio" class="btn-check"
       name="checklist[rack_cabling][{{ $key }}]"
       value="{{ $val }}"
       id="{{ $key }}_{{ $val }}"
       {{ $val=='ok'?'checked':'' }}>
<label class="btn btn-outline-{{ $color }}" for="{{ $key }}_{{ $val }}">
{{ strtoupper($val) }}
</label>
@endforeach
</div>
@endforeach

</div>
</div>

<!-- ================= AC SPLIT & LIGHTS ================= -->
<div class="card mb-4">
<div class="card-header">❄️ AC Split & Lights</div>
<div class="card-body">
<div class="btn-group w-100">
@foreach(['ok'=>'success','problem'=>'danger'] as $val=>$color)
<input type="radio" class="btn-check"
       name="checklist[electric][ac_split_lights]"
       value="{{ $val }}"
       id="ac_{{ $val }}"
       {{ $val=='ok'?'checked':'' }}>
<label class="btn btn-outline-{{ $color }}" for="ac_{{ $val }}">
{{ strtoupper($val) }}
</label>
@endforeach
</div>
</div>
</div>

<!-- ================= CCTV DC ================= -->
<div class="card mb-4">
<div class="card-header">📷 CCTV DC</div>
<div class="card-body">
<div class="btn-group w-100">
@foreach(['ok'=>'success','problem'=>'danger'] as $val=>$color)
<input type="radio" class="btn-check"
       name="checklist[cctv][dc]"
       value="{{ $val }}"
       id="cctv_{{ $val }}"
       {{ $val=='ok'?'checked':'' }}>
<label class="btn btn-outline-{{ $color }}" for="cctv_{{ $val }}">
{{ strtoupper($val) }}
</label>
@endforeach
</div>
</div>
</div>

<!-- ================= CATATAN ================= -->
<div class="card mb-4">
<div class="card-header">📝 Catatan</div>
<div class="card-body">
<textarea class="form-control"
          name="notes"
          rows="3"
          placeholder="Catatan tambahan jika ada"></textarea>
</div>
</div>

<button class="btn btn-primary w-100 btn-lg">
💾 Simpan Checklist
</button>

</form>
</div>
</body>
</html>