@extends('layouts.app')

@section('heading', 'Lead Management')

@section('actions')
  @if (RBAC::isManagerOrAdmin($user))
    <form method="POST" action="{{ route_url('leads/auto-assign') }}" style="display:inline;margin:0;" onsubmit="return confirm('Evenly distribute all new leads across active team members (Round-Robin)?');">
      @csrf
      <button type="submit" class="btn btn-outline btn-sm">Auto-Assign</button>
    </form>
  @endif
  <a href="{{ route_url('leads/import') }}" class="btn btn-outline btn-sm">Import CSV</a>
  <a href="{{ route_url('leads/export') }}" class="btn btn-outline btn-sm">Export CSV</a>
  <a href="{{ route_url('leads/create') }}" class="btn btn-primary btn-sm">+ New Lead</a>
@endsection

@section('content')
  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ BASE_URL }}/index.php" class="filter-bar">
        <input type="hidden" name="r" value="leads">
        <input type="text" name="search" class="form-control" value="{{ $filters['search'] }}" placeholder="Search name, company, email...">
        <select name="status" class="form-control">
          <option value="">All Statuses</option>
          @foreach (['new','contacted','qualified','unqualified','converted'] as $st)
            <option value="{{ $st }}" {{ $filters['status'] === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
          @endforeach
        </select>
        <select name="priority" class="form-control">
          <option value="">All Priorities</option>
          @foreach (['low','medium','high','urgent'] as $pr)
            <option value="{{ $pr }}" {{ $filters['priority'] === $pr ? 'selected' : '' }}>{{ ucfirst($pr) }}</option>
          @endforeach
        </select>
        <select name="source_id" class="form-control">
          <option value="">All Sources</option>
          @foreach ($sources as $src)
            <option value="{{ $src['id'] }}" {{ (int)$filters['source_id'] === (int)$src['id'] ? 'selected' : '' }}>{{ $src['name'] }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-outline">Filter</button>
        <a href="{{ route_url('leads') }}" class="btn btn-outline">Reset</a>
      </form>

      <div class="table-wrap">
        <table class="crm-table">
          <thead>
            <tr>
              <th>Lead Name</th>
              <th>Company</th>
              <th>Source</th>
              <th>Status</th>
              <th>Priority</th>
              <th>Est. Value</th>
              <th>Owner</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @if (empty($leads))
              <tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:24px;">No leads found.</td></tr>
            @else
              @foreach ($leads as $l)
                <tr>
                  <td>
                    <a href="{{ route_url('leads/show', ['id' => $l['id']]) }}"><strong>{{ $l['full_name'] }}</strong></a>
                    <div style="font-size:12px;color:var(--text-muted);">{{ $l['email'] ?: ($l['phone'] ?: '') }}</div>
                  </td>
                  <td>{{ $l['company_name'] ?: '—' }}</td>
                  <td>
                    @if ($l['source_name'])
                      <span class="badge badge-info">{{ $l['source_name'] }}</span>
                    @else
                      —
                    @endif
                  </td>
                  <td>
                    @php
                      $stClass = match($l['status']) {
                        'converted' => 'success',
                        'qualified' => 'purple',
                        'contacted' => 'info',
                        'unqualified' => 'danger',
                        default => 'primary'
                      };
                    @endphp
                    <span class="badge badge-{{ $stClass }}">{{ ucfirst($l['status']) }}</span>
                  </td>
                  <td>
                    @php
                      $prClass = match($l['priority']) {
                        'urgent' => 'danger',
                        'high' => 'warning',
                        'medium' => 'primary',
                        default => 'gray'
                      };
                    @endphp
                    <span class="badge badge-{{ $prClass }}">{{ ucfirst($l['priority']) }}</span>
                  </td>
                  <td>{{ format_money($l['estimated_value']) }}</td>
                  <td>
                    <span class="owner-pill">
                      <span class="mini-avatar">{{ strtoupper(substr($l['owner_name'] ?? 'UN', 0, 2)) }}</span>
                      <span>{{ $l['owner_name'] ?? 'Unassigned' }}</span>
                    </span>
                  </td>
                  <td style="white-space:nowrap;">
                    <button
                      type="button"
                      class="btn btn-outline btn-sm js-lead-preview"
                      data-title="{{ $l['full_name'] }}"
                      data-subtitle="{{ $l['company_name'] ?: 'No Company' }}"
                      data-status="{{ ucfirst($l['status']) }}"
                      data-priority="{{ ucfirst($l['priority']) }}"
                      data-email="{{ $l['email'] ?? '' }}"
                      data-phone="{{ $l['phone'] ?? '' }}"
                      data-source="{{ $l['source_name'] ?? '' }}"
                      data-value="{{ format_money($l['estimated_value']) }}"
                      data-owner="{{ $l['owner_name'] ?? 'Unassigned' }}"
                      data-view="{{ route_url('leads/show', ['id' => $l['id']]) }}"
                      data-edit="{{ route_url('leads/edit', ['id' => $l['id']]) }}"
                    >Preview</button>
                    <a href="{{ route_url('leads/show', ['id' => $l['id']]) }}" class="btn btn-outline btn-sm">View</a>
                    <a href="{{ route_url('leads/edit', ['id' => $l['id']]) }}" class="btn btn-outline btn-sm">Edit</a>
                  </td>
                </tr>
              @endforeach
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-lead-preview').forEach((btn) => {
      btn.addEventListener('click', () => {
        const d = btn.dataset;
        window.openCrmDrawer({
          title: d.title,
          subtitle: d.subtitle,
          badgeHtml: `<span class="badge badge-primary">${window.escapeHtml(d.status)}</span> <span class="badge badge-gray">${window.escapeHtml(d.priority)}</span>`,
          fields: [
            ['Email', d.email],
            ['Phone', d.phone],
            ['Lead Source', d.source],
            ['Estimated Value', d.value],
            ['Owner', d.owner],
          ],
          viewUrl: d.view,
          editUrl: d.edit,
        });
      });
    });
  });
</script>
@endsection
