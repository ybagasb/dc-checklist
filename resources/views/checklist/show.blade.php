<!DOCTYPE html>
<html lang="id">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Detail Checklist</title>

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
.badge-warning { background:#ffc107; color:#000; }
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
📄 Detail Checklist
</h4>

<a href="/checklists" class="btn btn-outline-secondary w-100 mb-3">
← Kembali ke Checklist Harian
</a>

<!-- INFO UMUM -->
<div class="card mb-3">
  <div class="card-body">
    <div><strong>👤 Petugas:</strong> {{ $checklist->officer }}</div>
    <div><strong>📅 Tanggal:</strong> {{ $checklist->date }}</div>
    <div><strong>🕒 Shift:</strong> {{ $checklist->shift }}</div>
  </div>
</div>

<!-- DETAIL PER SECTION -->
@foreach($checklist->checklist as $group => $items)

<div class="card mb-3">
  <div class="card-header fw-semibold text-uppercase">
    {{ str_replace('_',' ', $group) }}
  </div>

  <div class="card-body">

    @foreach($items as $key => $value)

    @php
      $badge =
        $value === 'ok' ? 'badge-ok' :
        ($value === 'warning' ? 'badge-warning' : 'badge-problem');
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-2">
      <span>{{ str_replace('_',' ', $key) }}</span>
      <span class="badge {{ $badge }}">
        {{ strtoupper($value) }}
      </span>
    </div>

    @endforeach

  </div>
</div>

@endforeach

<!-- CATATAN -->
@if($checklist->notes)
<div class="card mb-3">
  <div class="card-header fw-semibold">📝 Catatan</div>
  <div class="card-body">
    {{ $checklist->notes }}
  </div>
</div>
@endif

</div>
</body>
</html>
