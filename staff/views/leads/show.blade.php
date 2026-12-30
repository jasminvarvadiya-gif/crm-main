@extends('layouts.app')

@section('heading', $lead['full_name'])

@section('actions')
  <a href="{{ route_url('leads/edit', ['id' => $lead['id']]) }}" class="btn btn-outline btn-sm">Edit Lead</a>
  <form method="POST" action="{{ route_url('leads/delete') }}" onsubmit="return confirm('Delete this lead?');" style="display:inline;">
    @csrf
    <input type="hidden" name="id" value="{{ $lead['id'] }}">
    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
  </form>
@endsection

@section('content')
  <div class="grid grid-2">
    <div>
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Lead Profile</h3>
          <span class="badge badge-primary">{{ ucfirst($lead['status']) }}</span>
        </div>
        <div class="card-body">
          <p><strong>Company:</strong> {{ $lead['company_name'] ?: '—' }}</p>
          <p><strong>Job Title:</strong> {{ $lead['job_title'] ?: '—' }}</p>
          <p><strong>Email:</strong> {{ $lead['email'] ?: '—' }}</p>
          <p><strong>Phone:</strong> {{ $lead['phone'] ?: '—' }}</p>
          <p><strong>Source:</strong> {{ $lead['source_name'] ?: '—' }}</p>
          <p><strong>Priority:</strong> {{ ucfirst($lead['priority']) }}</p>
          <p><strong>Estimated Value:</strong> {{ format_money($lead['estimated_value']) }}</p>
          <p><strong>Owner:</strong> {{ $lead['owner_name'] ?? 'Unassigned' }}</p>
          <p><strong>Notes:</strong> {{ $lead['notes'] ?: '—' }}</p>

          @if (!empty($customFields))
            <hr style="border:none;border-top:1px solid var(--border);margin:14px 0;">
            @foreach ($customFields as $cf)
              <p><strong>{{ $cf['field_label'] }}:</strong> {{ $customValues[(int)$cf['id']] ?? '—' }}</p>
            @endforeach
          @endif
        </div>
      </div>

      @if ($lead['status'] !== 'converted')
        <div class="card" style="border-color:var(--success);">
          <div class="card-header" style="background:var(--success-soft);">
            <h3 class="card-title" style="color:#065f46;">Convert Qualified Lead</h3>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route_url('leads/convert') }}">
              @csrf
              <input type="hidden" name="id" value="{{ $lead['id'] }}">
              <div class="form-group">
                <label class="form-label">Company Name (creates/links Company)</label>
                <input type="text" name="company_name" class="form-control" value="{{ $lead['company_name'] ?? '' }}">
              </div>
              <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;font-weight:600;">
                  <input type="checkbox" name="create_deal" value="1" checked> Also create Sales Deal / Opportunity
                </label>
              </div>
              <div class="form-grid">
                <div class="form-group">
                  <label class="form-label">Deal Title</label>
                  <input type="text" name="deal_title" class="form-control" value="{{ $lead['company_name'] ? $lead['company_name'] . ' — Opportunity' : $lead['full_name'] . ' — Deal' }}">
                </div>
                <div class="form-group">
                  <label class="form-label">Deal Value ($)</label>
                  <input type="number" step="0.01" name="deal_value" class="form-control" value="{{ $lead['estimated_value'] }}">
                </div>
              </div>
              <button type="submit" class="btn btn-success">Convert Lead Now</button>
            </form>
          </div>
        </div>
      @else
        <div class="alert alert-success">
          This lead was converted on {{ format_datetime($lead['converted_at']) }}.
          @if ($lead['converted_contact_id'])
            <a href="{{ route_url('contacts/show', ['id' => $lead['converted_contact_id']]) }}"><strong>View Contact</strong></a>
          @endif
          @if ($lead['converted_company_id'])
            · <a href="{{ route_url('companies/show', ['id' => $lead['converted_company_id']]) }}"><strong>View Company</strong></a>
          @endif
          @if ($lead['converted_deal_id'])
            · <a href="{{ route_url('deals/show', ['id' => $lead['converted_deal_id']]) }}"><strong>View Deal</strong></a>
          @endif
        </div>
      @endif
    </div>

    <div>
      @include('components.timeline', [
        'relatedType' => 'lead',
        'relatedId' => $lead['id'],
        'redirectTo' => route_url('leads/show', ['id' => $lead['id']]),
      ])
    </div>
  </div>
@endsection
