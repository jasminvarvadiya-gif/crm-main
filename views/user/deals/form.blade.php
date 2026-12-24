@extends('layouts.app')

@section('heading', $deal ? 'Edit Deal' : 'New Sales Deal')

@section('content')
  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ $deal ? route_url('deals/update') : route_url('deals/store') }}">
        @csrf
        @if ($deal)
          <input type="hidden" name="id" value="{{ $deal['id'] }}">
        @endif

        <div class="form-grid">
          <div class="form-group full">
            <label class="form-label">Deal / Opportunity Title *</label>
            <input type="text" name="title" class="form-control" required value="{{ $deal['title'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Company</label>
            <select name="company_id" class="form-control">
              <option value="">— Select Company —</option>
              @foreach ($companies as $co)
                <option value="{{ $co['id'] }}" {{ (int)($deal['company_id'] ?? 0) === (int)$co['id'] ? 'selected' : '' }}>{{ $co['name'] }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Primary Contact</label>
            <select name="contact_id" class="form-control">
              <option value="">— Select Contact —</option>
              @foreach ($contacts as $ct)
                <option value="{{ $ct['id'] }}" {{ (int)($deal['contact_id'] ?? 0) === (int)$ct['id'] ? 'selected' : '' }}>
                  {{ $ct['full_name'] }}{{ $ct['company_name'] ? ' (' . $ct['company_name'] . ')' : '' }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Pipeline Stage</label>
            <select name="stage_id" class="form-control">
              @foreach ($stages as $s)
                <option value="{{ $s['id'] }}" {{ (int)($deal['stage_id'] ?? 1) === (int)$s['id'] ? 'selected' : '' }}>
                  {{ $s['name'] }} ({{ $s['probability'] }}%)
                </option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Deal Value ($)</label>
            <input type="number" step="0.01" name="value" class="form-control" value="{{ $deal['value'] ?? '0.00' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-control">
              @foreach (['low','medium','high','urgent'] as $pr)
                <option value="{{ $pr }}" {{ ($deal['priority'] ?? 'medium') === $pr ? 'selected' : '' }}>{{ ucfirst($pr) }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Expected Close Date</label>
            <input type="date" name="expected_close_date" class="form-control" value="{{ $deal['expected_close_date'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Deal Owner</label>
            <select name="owner_id" class="form-control">
              @foreach ($owners as $own)
                <option value="{{ $own['id'] }}" {{ (int)($deal['owner_id'] ?? $user['id']) === (int)$own['id'] ? 'selected' : '' }}>{{ $own['name'] }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Lost Reason (if Lost)</label>
            <input type="text" name="lost_reason" class="form-control" value="{{ $deal['lost_reason'] ?? '' }}">
          </div>
          <div class="form-group full">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $deal['description'] ?? '' }}</textarea>
          </div>

          @include('components.custom-fields')
        </div>

        <div style="display:flex;gap:10px;margin-top:10px;">
          <button type="submit" class="btn btn-primary">{{ $deal ? 'Save Deal' : 'Create Deal' }}</button>
          <a href="{{ route_url('deals') }}" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection
