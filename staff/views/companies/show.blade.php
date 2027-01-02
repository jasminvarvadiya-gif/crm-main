@extends('layouts.app')

@section('heading', $company['name'])

@section('actions')
  <a href="{{ route_url('companies/edit', ['id' => $company['id']]) }}" class="btn btn-outline btn-sm">Edit</a>
  <form method="POST" action="{{ route_url('companies/delete') }}" onsubmit="return confirm('Delete this company?');" style="display:inline;">
    @csrf
    <input type="hidden" name="id" value="{{ $company['id'] }}">
    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
  </form>
@endsection

@section('content')
  <div class="grid grid-2">
    <div>
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Organization Profile</h3>
          <span class="badge badge-info">{{ $company['industry'] ?: 'Organization' }}</span>
        </div>
        <div class="card-body">
          <p><strong>Website:</strong>
            @if (!empty($company['website']))
              <a href="{{ safe_url($company['website']) }}" target="_blank" rel="noopener noreferrer">{{ $company['website'] }}</a>
            @else
              —
            @endif
          </p>
          <p><strong>Email:</strong> {{ $company['email'] ?: '—' }}</p>
          <p><strong>Phone:</strong> {{ $company['phone'] ?: '—' }}</p>
          <p><strong>Location:</strong> {{ trim(($company['city'] ?? '') . ($company['country'] ? ', ' . $company['country'] : ''), ', ') ?: '—' }}</p>
          <p><strong>Annual Revenue:</strong> {{ $company['annual_revenue'] ? format_money($company['annual_revenue']) : '—' }}</p>
          <p><strong>Employees:</strong> {{ $company['employee_count'] ?: '—' }}</p>
          <p><strong>Account Owner:</strong> {{ $company['owner_name'] ?? 'Unassigned' }}</p>
          <p><strong>Notes:</strong> {{ $company['notes'] ?: '—' }}</p>

          @if (!empty($customFields))
            <hr style="border:none;border-top:1px solid var(--border);margin:14px 0;">
            @foreach ($customFields as $cf)
              <p><strong>{{ $cf['field_label'] }}:</strong> {{ $customValues[(int)$cf['id']] ?? '—' }}</p>
            @endforeach
          @endif
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Linked Contacts ({{ count($contacts) }})</h3>
          <a href="{{ route_url('contacts/create', ['company_id' => $company['id']]) }}" class="btn btn-outline btn-sm">+ Add Contact</a>
        </div>
        <div class="table-wrap">
          <table class="crm-table">
            <thead><tr><th>Name</th><th>Title</th><th>Email</th></tr></thead>
            <tbody>
              @if (empty($contacts))
                <tr><td colspan="3" style="color:var(--text-muted);">No contacts linked.</td></tr>
              @else
                @foreach ($contacts as $ct)
                  <tr>
                    <td><a href="{{ route_url('contacts/show', ['id' => $ct['id']]) }}"><strong>{{ $ct['first_name'] }} {{ $ct['last_name'] }}</strong></a></td>
                    <td>{{ $ct['job_title'] ?: '—' }}</td>
                    <td>{{ $ct['email'] ?: '—' }}</td>
                  </tr>
                @endforeach
              @endif
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Active &amp; Past Deals ({{ count($deals) }})</h3>
        </div>
        <div class="table-wrap">
          <table class="crm-table">
            <thead><tr><th>Deal</th><th>Stage</th><th>Value</th></tr></thead>
            <tbody>
              @if (empty($deals))
                <tr><td colspan="3" style="color:var(--text-muted);">No deals linked.</td></tr>
              @else
                @foreach ($deals as $d)
                  <tr>
                    <td><a href="{{ route_url('deals/show', ['id' => $d['id']]) }}"><strong>{{ $d['title'] }}</strong></a></td>
                    <td><span class="badge badge-info">{{ $d['stage_name'] }}</span></td>
                    <td>{{ format_money($d['value']) }}</td>
                  </tr>
                @endforeach
              @endif
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div>
      @include('components.timeline', [
        'relatedType' => 'company',
        'relatedId' => $company['id'],
        'redirectTo' => route_url('companies/show', ['id' => $company['id']]),
      ])
    </div>
  </div>
@endsection
