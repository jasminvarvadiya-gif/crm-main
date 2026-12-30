@extends('layouts.app')

@section('heading', 'Import Leads from CSV')

@section('content')
  <div class="card" style="max-width:680px;">
    <div class="card-header"><h3 class="card-title">Bulk CSV Upload</h3></div>
    <div class="card-body">
      <p style="color:var(--text-muted);margin-top:0;">
        Upload a <code>.csv</code> file with a header row followed by columns in this order:<br>
        <code>Full Name, Company, Email, Phone, Job Title, Priority (low/medium/high/urgent), Estimated Value, Notes</code>
      </p>
      <form method="POST" action="{{ route_url('leads/import/store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
          <label class="form-label">CSV File *</label>
          <input type="file" name="csv_file" class="form-control" accept=".csv,text/csv" required>
        </div>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Default Lead Source</label>
            <select name="lead_source_id" class="form-control">
              <option value="">— None —</option>
              @foreach ($sources as $s)
                <option value="{{ $s['id'] }}">{{ $s['name'] }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Assign Imported Leads To</label>
            <select name="owner_id" class="form-control">
              @foreach ($owners as $o)
                <option value="{{ $o['id'] }}" {{ (int)$user['id'] === (int)$o['id'] ? 'selected' : '' }}>{{ $o['name'] }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div style="display:flex;gap:10px;">
          <button type="submit" class="btn btn-primary">Import Leads</button>
          <a href="{{ route_url('leads') }}" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection
