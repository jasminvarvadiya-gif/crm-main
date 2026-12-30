@extends('layouts.app')

@section('heading', 'Admin · Settings, Stages, Sources & Custom Fields')

@section('styles')
<style>
  .admin-settings-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    align-items: start;
    margin-bottom: 20px;
  }
  .admin-settings-grid > .card { min-width: 0; margin-bottom: 0; }
  .inline-add-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    margin-bottom: 16px;
  }
  .inline-add-bar .form-control { flex: 1 1 150px; min-width: 0; width: auto; }
  .inline-add-bar .stage-prob { flex: 0 1 92px; }
  .inline-add-bar .stage-type { flex: 0 1 115px; }
  .color-input-sm {
    height: 38px;
    width: 46px;
    border: 1px solid var(--border);
    border-radius: 7px;
    cursor: pointer;
    flex-shrink: 0;
  }
  .theme-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(132px, 1fr));
    gap: 8px;
    margin-top: 6px;
  }
  @media (max-width: 1080px) {
    .admin-settings-grid { grid-template-columns: 1fr; }
  }
  @media (max-width: 640px) {
    .inline-add-bar .form-control,
    .inline-add-bar .stage-prob,
    .inline-add-bar .stage-type { flex: 1 1 100%; width: 100%; }
    .admin-save-btn { width: 100%; }
  }
</style>
@endsection

@section('content')
  <div class="admin-settings-grid">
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
          <div class="form-group" style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);">
            <label class="form-label">Project-Wide Color Theme</label>
            <div class="theme-grid">
              @php
                $activeTheme = $settings['project_color_theme'] ?? 'role';
                $themes = [
                  'role'    => ['Auto by Role', 'linear-gradient(135deg,#f59e0b,#0ea5e9,#10b981)'],
                  'emerald' => ['Emerald', '#0f4c45'],
                  'indigo'  => ['Indigo', '#4f46e5'],
                  'ocean'   => ['Ocean Blue', '#1d4ed8'],
                  'amber'   => ['Amber Gold', '#b45309'],
                  'rose'    => ['Rose', '#be123c'],
                  'violet'  => ['Violet', '#6d28d9'],
                  'custom'  => ['Custom Hex', $settings['custom_primary_color'] ?? '#0f4c45'],
                ];
              @endphp
              @foreach ($themes as $key => $info)
                <label style="display:flex;align-items:center;gap:8px;padding:8px 10px;border:1.5px solid {{ $activeTheme === $key ? 'var(--primary)' : 'var(--border)' }};border-radius:9px;cursor:pointer;background:{{ $activeTheme === $key ? 'var(--primary-soft)' : 'var(--bg-surface)' }};font-size:12.5px;font-weight:600;">
                  <input type="radio" name="project_color_theme" value="{{ $key }}" {{ $activeTheme === $key ? 'checked' : '' }} style="margin:0;">
                  <span style="width:14px;height:14px;border-radius:4px;background:{{ $info[1] }};flex-shrink:0;"></span>
                  <span>{{ $info[0] }}</span>
                </label>
              @endforeach
            </div>
            <div style="display:flex;align-items:center;gap:10px;margin-top:10px;flex-wrap:wrap;">
              <label class="form-label" style="margin:0;">Custom Color:</label>
              <input type="color" name="custom_primary_color" value="{{ $settings['custom_primary_color'] ?? '#0f4c45' }}" class="color-input-sm">
            </div>
          </div>
          <button type="submit" class="btn btn-primary admin-save-btn" style="margin-top:10px;">Save Settings</button>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Lead Sources</h3></div>
      <div class="card-body">
        <form method="POST" action="{{ route_url('admin/sources/store') }}" class="inline-add-bar">
          @csrf
          <input type="text" name="name" class="form-control" required placeholder="New Lead Source name">
          <input type="color" name="color" value="#0ea5e9" class="color-input-sm">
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

  <div class="admin-settings-grid">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Sales Pipeline Stages</h3></div>
      <div class="card-body">
        <form method="POST" action="{{ route_url('admin/stages/store') }}" class="inline-add-bar">
          @csrf
          <input type="text" name="name" class="form-control" required placeholder="Stage name">
          <input type="number" name="probability" class="form-control stage-prob" value="50" min="0" max="100" title="Win %">
          <select name="stage_type" class="form-control stage-type">
            <option value="open">Open</option>
            <option value="won">Won</option>
            <option value="lost">Lost</option>
          </select>
          <input type="color" name="color" value="#6366f1" class="color-input-sm">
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
          <button type="submit" class="btn btn-primary btn-sm admin-save-btn">Add Custom Field</button>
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
