@extends('layouts.app')

@section('heading', $deal['title'])

@section('actions')
  <a href="{{ route_url('deals/edit', ['id' => $deal['id']]) }}" class="btn btn-outline btn-sm">Edit</a>
  <form method="POST" action="{{ route_url('deals/delete') }}" onsubmit="return confirm('Delete this deal?');" style="display:inline;">
    @csrf
    <input type="hidden" name="id" value="{{ $deal['id'] }}">
    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
  </form>
@endsection

@section('content')
  <div class="grid grid-2">
    <div>
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Opportunity Details</h3>
          <span class="badge badge-primary" style="background:{{ $deal['stage_color'] }}22;color:{{ $deal['stage_color'] }};">
            {{ $deal['stage_name'] }} ({{ $deal['probability'] }}%)
          </span>
        </div>
        <div class="card-body">
          <p><strong>Deal Value:</strong> <span style="font-size:18px;font-weight:800;color:var(--primary);">{{ format_money($deal['value']) }}</span></p>
          <p><strong>Weighted Forecast:</strong> {{ format_money(((float)$deal['value'] * (int)$deal['probability']) / 100) }}</p>
          <p><strong>Company:</strong>
            @if ($deal['company_id'])
              <a href="{{ route_url('companies/show', ['id' => $deal['company_id']]) }}">{{ $deal['company_name'] }}</a>
            @else
              —
            @endif
          </p>
          <p><strong>Primary Contact:</strong>
            @if ($deal['contact_id'])
              <a href="{{ route_url('contacts/show', ['id' => $deal['contact_id']]) }}">{{ $deal['contact_name'] }}</a>
            @else
              —
            @endif
          </p>
          <p><strong>Priority:</strong> {{ ucfirst($deal['priority']) }}</p>
          <p><strong>Expected Close:</strong> {{ format_date($deal['expected_close_date']) }}</p>
          <p><strong>Owner:</strong> {{ $deal['owner_name'] ?? 'Unassigned' }}</p>
          <p><strong>Description:</strong> {{ $deal['description'] ?: '—' }}</p>

          @if (!empty($customFields))
            <hr style="border:none;border-top:1px solid var(--border);margin:14px 0;">
            @foreach ($customFields as $cf)
              <p><strong>{{ $cf['field_label'] }}:</strong> {{ $customValues[(int)$cf['id']] ?? '—' }}</p>
            @endforeach
          @endif
        </div>
      </div>
    </div>

    <div>
      @include('components.timeline', [
        'relatedType' => 'deal',
        'relatedId' => $deal['id'],
        'redirectTo' => route_url('deals/show', ['id' => $deal['id']]),
      ])
    </div>
  </div>
@endsection
