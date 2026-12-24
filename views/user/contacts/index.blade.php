@extends('layouts.app')

@section('heading', 'Contact Management')

@section('actions')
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
                  <td>{{ $c['owner_name'] ?? 'Unassigned' }}</td>
                  <td>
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
