@extends('layouts.app')

@section('heading', 'Company Management')

@section('actions')
  <a href="{{ route_url('companies/create') }}" class="btn btn-primary btn-sm">+ New Company</a>
@endsection

@section('content')
  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ BASE_URL }}/index.php" class="filter-bar">
        <input type="hidden" name="r" value="companies">
        <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Search company, industry, city...">
        <button type="submit" class="btn btn-outline">Search</button>
        <a href="{{ route_url('companies') }}" class="btn btn-outline">Reset</a>
      </form>

      <div class="table-wrap">
        <table class="crm-table">
          <thead>
            <tr>
              <th>Company</th>
              <th>Industry</th>
              <th>Location</th>
              <th>Contacts</th>
              <th>Deals</th>
              <th>Pipeline Value</th>
              <th>Owner</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @if (empty($companies))
              <tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:24px;">No companies found.</td></tr>
            @else
              @foreach ($companies as $co)
                <tr>
                  <td><a href="{{ route_url('companies/show', ['id' => $co['id']]) }}"><strong>{{ $co['name'] }}</strong></a></td>
                  <td>{{ $co['industry'] ?: '—' }}</td>
                  <td>{{ trim(($co['city'] ?? '') . ($co['country'] ? ', ' . $co['country'] : ''), ', ') ?: '—' }}</td>
                  <td><span class="badge badge-gray">{{ $co['contacts_count'] }}</span></td>
                  <td><span class="badge badge-primary">{{ $co['deals_count'] }}</span></td>
                  <td><strong>{{ format_money($co['total_deal_value']) }}</strong></td>
                  <td>{{ $co['owner_name'] ?? 'Unassigned' }}</td>
                  <td style="white-space:nowrap;">
                    <button
                      type="button"
                      class="btn btn-outline btn-sm js-company-preview"
                      data-title="{{ $co['name'] }}"
                      data-subtitle="{{ $co['industry'] ?: 'Company' }}"
                      data-location="{{ trim(($co['city'] ?? '') . ($co['country'] ? ', ' . $co['country'] : ''), ', ') }}"
                      data-contacts="{{ $co['contacts_count'] }}"
                      data-deals="{{ $co['deals_count'] }}"
                      data-pipeline="{{ format_money($co['total_deal_value']) }}"
                      data-owner="{{ $co['owner_name'] ?? 'Unassigned' }}"
                      data-view="{{ route_url('companies/show', ['id' => $co['id']]) }}"
                      data-edit="{{ route_url('companies/edit', ['id' => $co['id']]) }}"
                    >Preview</button>
                    <a href="{{ route_url('companies/show', ['id' => $co['id']]) }}" class="btn btn-outline btn-sm">View</a>
                    <a href="{{ route_url('companies/edit', ['id' => $co['id']]) }}" class="btn btn-outline btn-sm">Edit</a>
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
    document.querySelectorAll('.js-company-preview').forEach((btn) => {
      btn.addEventListener('click', () => {
        const d = btn.dataset;
        window.openCrmDrawer({
          title: d.title,
          subtitle: d.subtitle,
          badgeHtml: `<span class="badge badge-primary">${window.escapeHtml(d.deals)} Deals</span> <span class="badge badge-gray">${window.escapeHtml(d.contacts)} Contacts</span>`,
          fields: [
            ['Location', d.location],
            ['Pipeline Value', d.pipeline],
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
