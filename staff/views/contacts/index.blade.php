@extends('layouts.app')

@section('heading', 'Contact Management')

@section('actions')
  <a href="{{ route_url('contacts/export') }}" class="btn btn-outline btn-sm">Export CSV</a>
  <a href="{{ route_url('contacts/create') }}" class="btn btn-primary btn-sm">+ New Contact</a>
@endsection

@section('content')
  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ BASE_URL }}/index.php" class="filter-bar">
        <input type="hidden" name="r" value="contacts">
        <input type="text" name="search" class="form-control" value="{{ $filters['search'] }}" placeholder="Search name, email, company...">
        <select name="company_id" class="form-control">
          <option value="">All Companies</option>
          @foreach ($companies as $co)
            <option value="{{ $co['id'] }}" {{ (int)$filters['company_id'] === (int)$co['id'] ? 'selected' : '' }}>{{ $co['name'] }}</option>
          @endforeach
        </select>
        <select name="status" class="form-control">
          <option value="">All Statuses</option>
          @foreach (['active','vip','inactive'] as $st)
            <option value="{{ $st }}" {{ $filters['status'] === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-outline">Filter</button>
        <a href="{{ route_url('contacts') }}" class="btn btn-outline">Reset</a>
      </form>

      <div class="table-wrap">
        <table class="crm-table">
          <thead>
            <tr>
              <th>Contact</th>
              <th>Company</th>
              <th>Job Title</th>
              <th>Phone</th>
              <th>Status</th>
              <th>Owner</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @if (empty($contacts))
              <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:24px;">No contacts found.</td></tr>
            @else
              @foreach ($contacts as $c)
                <tr>
                  <td>
                    <a href="{{ route_url('contacts/show', ['id' => $c['id']]) }}"><strong>{{ $c['first_name'] }} {{ $c['last_name'] }}</strong></a>
                    <div style="font-size:12px;color:var(--text-muted);">{{ $c['email'] ?: '—' }}</div>
                  </td>
                  <td>
                    @if ($c['company_id'])
                      <a href="{{ route_url('companies/show', ['id' => $c['company_id']]) }}">{{ $c['company_name'] }}</a>
                    @else
                      —
                    @endif
                  </td>
                  <td>{{ $c['job_title'] ?: '—' }}</td>
                  <td>{{ $c['phone'] ?: ($c['mobile'] ?: '—') }}</td>
                  <td>
                    <span class="badge badge-{{ $c['status'] === 'vip' ? 'purple' : ($c['status'] === 'active' ? 'success' : 'gray') }}">
                      {{ strtoupper($c['status']) }}
                    </span>
                  </td>
                  <td>
                    <span class="owner-pill">
                      <span class="mini-avatar">{{ strtoupper(substr($c['owner_name'] ?? 'UN', 0, 2)) }}</span>
                      <span>{{ $c['owner_name'] ?? 'Unassigned' }}</span>
                    </span>
                  </td>
                  <td style="white-space:nowrap;">
                    <button
                      type="button"
                      class="btn btn-outline btn-sm js-contact-preview"
                      data-title="{{ $c['first_name'] }} {{ $c['last_name'] }}"
                      data-subtitle="{{ $c['company_name'] ?: 'Independent Contact' }}"
                      data-status="{{ strtoupper($c['status']) }}"
                      data-email="{{ $c['email'] ?? '' }}"
                      data-phone="{{ $c['phone'] ?: ($c['mobile'] ?? '') }}"
                      data-job="{{ $c['job_title'] ?? '' }}"
                      data-owner="{{ $c['owner_name'] ?? 'Unassigned' }}"
                      data-view="{{ route_url('contacts/show', ['id' => $c['id']]) }}"
                      data-edit="{{ route_url('contacts/edit', ['id' => $c['id']]) }}"
                    >Preview</button>
                    <a href="{{ route_url('contacts/show', ['id' => $c['id']]) }}" class="btn btn-outline btn-sm">View</a>
                    <a href="{{ route_url('contacts/edit', ['id' => $c['id']]) }}" class="btn btn-outline btn-sm">Edit</a>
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
    document.querySelectorAll('.js-contact-preview').forEach((btn) => {
      btn.addEventListener('click', () => {
        const d = btn.dataset;
        window.openCrmDrawer({
          title: d.title,
          subtitle: d.subtitle,
          badgeHtml: `<span class="badge badge-info">${window.escapeHtml(d.status)}</span>`,
          fields: [
            ['Job Title', d.job],
            ['Email', d.email],
            ['Phone', d.phone],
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
