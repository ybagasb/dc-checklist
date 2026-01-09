<!DOCTYPE html>
<html lang="id">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Checklist Harian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
}

.card {
  border-radius: 16px;
  border: none;
  box-shadow: 0 8px 24px rgba(0,0,0,.07);
}

.badge-ok { background:#198754; }
.badge-problem { background:#dc3545; }

.page-title {
  font-weight: 800;
}

.btn {
  border-radius: 14px;
}
</style>
</head>

<body class="bg-light p-3">

<div class="container">

<!-- HEADER -->
<h4 class="text-center mb-3 page-title">
📑 Checklist Harian
</h4>

<a href="/" class="btn btn-outline-secondary w-100 mb-3">
← Kembali ke Form Checklist
</a>

<!-- FILTER -->
<div class="card mb-3">
  <div class="card-body">
    <form method="GET" action="/checklists">
      <label class="fw-semibold mb-1">📅 Filter Tanggal</label>
      <input type="date"
             name="date"
             class="form-control mb-2"
             value="{{ request('date', now()->toDateString()) }}">
      <button class="btn btn-primary w-100">
        Terapkan Filter
      </button>
    </form>
  </div>
</div>

@if($checklists->isEmpty())
<div class="alert alert-warning text-center rounded-4">
  Tidak ada checklist pada tanggal ini
</div>
@endif

<!-- LIST -->
@foreach($checklists as $item)

@php
$hasProblem = collect($item->checklist)->flatten()->contains('problem');
@endphp

<div class="card mb-3">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center mb-1">
      <strong>{{ $item->officer }}</strong>
      <span class="badge {{ $hasProblem ? 'badge-problem' : 'badge-ok' }}">
        {{ $hasProblem ? 'PROBLEM' : 'OK' }}
      </span>
    </div>

    <div class="text-muted small mb-2">
      📅 {{ $item->date }} &nbsp;|&nbsp; 🕒 Shift {{ $item->shift }}
    </div>

    <a href="/checklists/{{ $item->_id }}"
       class="btn btn-outline-primary w-100 btn-sm">
      🔍 Lihat Detail
    </a>

  </div>
</div>

@endforeach

</div>
</body>
</html>
