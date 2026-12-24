@extends('layouts.app')

@section('heading', 'Admin · Settings, Stages, Sources & Custom Fields')

@section('content')
  <div class="grid grid-2">
    <div class="card">
      <div class="card-header"><h3 class="card-title">System Settings</h3></div>
      <div class="card-body">
        <form method="POST" action="{{ route_url('admin/settings/save') }}">
          @csrf
          <div class="form-group">
            <label class="form-label">CRM Organization Name</label>
            <input type="text" name="company_name" class="form-control" value="{{ $settings['company_name'] ?? APP_NAME }}">
          </div>
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Currency Symbol</label>
              <input type="text" name="currency_symbol" class="form-control" value="{{ $settings['currency_symbol'] ?? '$' }}">
            </div>
            <div class="form-group">
              <label class="form-label">Currency Code</label>
              <input type="text" name="currency_code" class="form-control" value="{{ $settings['currency_code'] ?? 'USD' }}">
            </div>
            <div class="form-group">
              <label class="form-label">Backup Frequency</label>
              <select name="backup_frequency" class="form-control">
                @foreach (['daily','weekly','manual'] as $bf)
                  <option value="{{ $bf }}" {{ ($settings['backup_frequency'] ?? 'daily') === $bf ? 'selected' : '' }}>{{ ucfirst($bf) }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Session Timeout (mins)</label>
              <input type="number" name="session_timeout_minutes" class="form-control" value="{{ $settings['session_timeout_minutes'] ?? '120' }}">
            </div>
          </div>
          <button type="submit" class="btn btn-primary">Save Settings</button>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Lead Sources</h3></div>
      <div class="card-body">
        <form method="POST" action="{{ route_url('admin/sources/store') }}" class="filter-bar">
          @csrf
          <input type="text" name="name" class="form-control" required placeholder="New Lead Source name">
          <input type="color" name="color" value="#0ea5e9" style="height:36px;width:44px;border:1px solid var(--border);border-radius:6px;">
          <button type="submit" class="btn btn-primary btn-sm">Add Source</button>
        </form>
        <div class="table-wrap">
          <table class="crm-table">
            <thead><tr><th>Source</th><th>Action</th></tr></thead>
            <tbody>
              @foreach ($sources as $s)
                <tr>
                  <td>
                    <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $s['color'] }};margin-right:6px;"></span>
                    {{ $s['name'] }}
                  </td>
                  <td>
                    <form method="POST" action="{{ route_url('admin/sources/delete') }}" style="display:inline;">
                      @csrf
                      <input type="hidden" name="id" value="{{ $s['id'] }}">
                      <button type="submit" class="btn btn-outline btn-sm">Remove</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="grid grid-2">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Sales Pipeline Stages</h3></div>
      <div class="card-body">
        <form method="POST" action="{{ route_url('admin/stages/store') }}" class="filter-bar">
          @csrf
          <input type="text" name="name" class="form-control" required placeholder="Stage name">
          <input type="number" name="probability" class="form-control" style="min-width:90px;width:90px;" value="50" min="0" max="100" title="Win %">
          <select name="stage_type" class="form-control" style="min-width:100px;">
            <option value="open">Open</option>
            <option value="won">Won</option>
            <option value="lost">Lost</option>
          </select>
          <input type="color" name="color" value="#6366f1" style="height:36px;width:44px;border:1px solid var(--border);border-radius:6px;">
          <button type="submit" class="btn btn-primary btn-sm">Add Stage</button>
        </form>
        <div class="table-wrap">
          <table class="crm-table">
            <thead><tr><th>Stage</th><th>Prob.</th><th>Type</th><th>Action</th></tr></thead>
            <tbody>
              @foreach ($stages as $st)
                <tr>
                  <td>
                    <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $st['color'] }};margin-right:6px;"></span>
                    <strong>{{ $st['name'] }}</strong>
                  </td>
                  <td>{{ $st['probability'] }}%</td>
                  <td><span class="badge badge-gray">{{ strtoupper($st['stage_type']) }}</span></td>
                  <td>
                    <form method="POST" action="{{ route_url('admin/stages/delete') }}" style="display:inline;">
                      @csrf
                      <input type="hidden" name="id" value="{{ $st['id'] }}">
                      <button type="submit" class="btn btn-outline btn-sm">Remove</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Custom Customer Fields</h3></div>
      <div class="card-body">
        <form method="POST" action="{{ route_url('admin/custom-fields/store') }}" style="margin-bottom:14px;">
          @csrf
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Module</label>
              <select name="entity_type" class="form-control">
                <option value="contact">Contact</option>
                <option value="company">Company</option>
                <option value="lead">Lead</option>
                <option value="deal">Deal</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Field Label *</label>
              <input type="text" name="field_label" class="form-control" required placeholder="e.g. Tax ID">
            </div>
            <div class="form-group">
              <label class="form-label">Type</label>
              <select name="field_type" class="form-control">
                <option value="text">Text</option>
                <option value="number">Number</option>
                <option value="date">Date</option>
                <option value="select">Dropdown (Select)</option>
                <option value="textarea">Textarea</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Options (comma-separated for Select)</label>
              <input type="text" name="options_raw" class="form-control" placeholder="Tier A, Tier B, Tier C">
            </div>
          </div>
          <button type="submit" class="btn btn-primary btn-sm">Add Custom Field</button>
        </form>

        <div class="table-wrap">
          <table class="crm-table">
            <thead><tr><th>Module</th><th>Label</th><th>Type</th><th>Action</th></tr></thead>
            <tbody>
              @foreach ($customFields as $cf)
                <tr>
                  <td><span class="badge badge-info">{{ ucfirst($cf['entity_type']) }}</span></td>
                  <td><strong>{{ $cf['field_label'] }}</strong></td>
                  <td>{{ $cf['field_type'] }}</td>
                  <td>
                    <form method="POST" action="{{ route_url('admin/custom-fields/delete') }}" style="display:inline;">
                      @csrf
                      <input type="hidden" name="id" value="{{ $cf['id'] }}">
                      <button type="submit" class="btn btn-outline btn-sm">Delete</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection
