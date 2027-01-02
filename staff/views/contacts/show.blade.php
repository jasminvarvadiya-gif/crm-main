@extends('layouts.app')

@section('heading', $contact['first_name'] . ' ' . $contact['last_name'])

@section('actions')
  <a href="{{ route_url('contacts/edit', ['id' => $contact['id']]) }}" class="btn btn-outline btn-sm">Edit</a>
  <form method="POST" action="{{ route_url('contacts/delete') }}" onsubmit="return confirm('Delete this contact?');" style="display:inline;">
    @csrf
    <input type="hidden" name="id" value="{{ $contact['id'] }}">
    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
  </form>
@endsection

@section('content')
  <div class="grid grid-2">
    <div>
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Customer Profile</h3>
          <span class="badge badge-primary">{{ strtoupper($contact['status']) }}</span>
        </div>
        <div class="card-body">
          <p><strong>Company:</strong>
            @if ($contact['company_id'])
              <a href="{{ route_url('companies/show', ['id' => $contact['company_id']]) }}">{{ $contact['company_name'] }}</a>
            @else
              —
            @endif
          </p>
          <p><strong>Job Title:</strong> {{ $contact['job_title'] ?: '—' }} {{ $contact['department'] ? '(' . $contact['department'] . ')' : '' }}</p>
          <p><strong>Email:</strong> {{ $contact['email'] ?: '—' }}</p>
          <p><strong>Phone:</strong> {{ $contact['phone'] ?: '—' }}</p>
          <p><strong>Mobile:</strong> {{ $contact['mobile'] ?: '—' }}</p>
          <p><strong>Owner:</strong> {{ $contact['owner_name'] ?? 'Unassigned' }}</p>
          <p><strong>Notes:</strong> {{ $contact['notes'] ?: '—' }}</p>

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
          <h3 class="card-title">Associated Deals ({{ count($deals) }})</h3>
          <a href="{{ route_url('deals/create') }}" class="btn btn-outline btn-sm">+ Deal</a>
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
        'relatedType' => 'contact',
        'relatedId' => $contact['id'],
        'redirectTo' => route_url('contacts/show', ['id' => $contact['id']]),
      ])
    </div>
  </div>
@endsection
