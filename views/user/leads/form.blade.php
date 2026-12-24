@extends('layouts.app')

@section('heading', $lead ? 'Edit Lead' : 'Capture New Lead')

@section('content')
  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ $lead ? route_url('leads/update') : route_url('leads/store') }}">
        @csrf
        @if ($lead)
          <input type="hidden" name="id" value="{{ $lead['id'] }}">
        @endif

        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Full Name *</label>
            <input type="text" name="full_name" class="form-control" required value="{{ $lead['full_name'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Company Name</label>
            <input type="text" name="company_name" class="form-control" value="{{ $lead['company_name'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $lead['email'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ $lead['phone'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Job Title</label>
            <input type="text" name="job_title" class="form-control" value="{{ $lead['job_title'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Lead Source</label>
            <select name="lead_source_id" class="form-control">
              <option value="">— Select Source —</option>
              @foreach ($sources as $src)
                <option value="{{ $src['id'] }}" {{ (int)($lead['lead_source_id'] ?? 0) === (int)$src['id'] ? 'selected' : '' }}>{{ $src['name'] }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
              @foreach (['new','contacted','qualified','unqualified'] as $st)
                <option value="{{ $st }}" {{ ($lead['status'] ?? 'new') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-control">
              @foreach (['low','medium','high','urgent'] as $pr)
                <option value="{{ $pr }}" {{ ($lead['priority'] ?? 'medium') === $pr ? 'selected' : '' }}>{{ ucfirst($pr) }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Estimated Value ($)</label>
            <input type="number" step="0.01" name="estimated_value" class="form-control" value="{{ $lead['estimated_value'] ?? '0.00' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Assigned Owner</label>
            <select name="owner_id" class="form-control">
              @foreach ($owners as $own)
                <option value="{{ $own['id'] }}" {{ (int)($lead['owner_id'] ?? $user['id']) === (int)$own['id'] ? 'selected' : '' }}>
                  {{ $own['name'] }} ({{ ucfirst($own['role']) }})
                </option>
              @endforeach
            </select>
          </div>
          <div class="form-group full">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="3">{{ $lead['notes'] ?? '' }}</textarea>
          </div>

          @include('components.custom-fields')
        </div>

        <div style="display:flex;gap:10px;margin-top:10px;">
          <button type="submit" class="btn btn-primary">{{ $lead ? 'Save Changes' : 'Create Lead' }}</button>
          <a href="{{ route_url('leads') }}" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection
