@extends('layouts.app')

@section('heading', $contact ? 'Edit Contact' : 'New Contact')

@section('content')
  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ $contact ? route_url('contacts/update') : route_url('contacts/store') }}">
        @csrf
        @if ($contact)
          <input type="hidden" name="id" value="{{ $contact['id'] }}">
        @endif

        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">First Name *</label>
            <input type="text" name="first_name" class="form-control" required value="{{ $contact['first_name'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Last Name *</label>
            <input type="text" name="last_name" class="form-control" required value="{{ $contact['last_name'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Company</label>
            <select name="company_id" class="form-control">
              <option value="">— Individual / No Company —</option>
              @foreach ($companies as $co)
                <option value="{{ $co['id'] }}" {{ (int)($contact['company_id'] ?? ($_GET['company_id'] ?? 0)) === (int)$co['id'] ? 'selected' : '' }}>{{ $co['name'] }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $contact['email'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ $contact['phone'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Mobile</label>
            <input type="text" name="mobile" class="form-control" value="{{ $contact['mobile'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Job Title</label>
            <input type="text" name="job_title" class="form-control" value="{{ $contact['job_title'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Department</label>
            <input type="text" name="department" class="form-control" value="{{ $contact['department'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
              @foreach (['active','vip','inactive'] as $st)
                <option value="{{ $st }}" {{ ($contact['status'] ?? 'active') === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Assigned Owner</label>
            <select name="owner_id" class="form-control">
              @foreach ($owners as $own)
                <option value="{{ $own['id'] }}" {{ (int)($contact['owner_id'] ?? $user['id']) === (int)$own['id'] ? 'selected' : '' }}>{{ $own['name'] }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group full">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="3">{{ $contact['notes'] ?? '' }}</textarea>
          </div>

          @include('components.custom-fields')
        </div>

        <div style="display:flex;gap:10px;margin-top:10px;">
          <button type="submit" class="btn btn-primary">{{ $contact ? 'Save Contact' : 'Create Contact' }}</button>
          <a href="{{ route_url('contacts') }}" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection
