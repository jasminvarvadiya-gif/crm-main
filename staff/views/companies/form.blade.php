@extends('layouts.app')

@section('heading', $company ? 'Edit Company' : 'New Company')

@section('content')
  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ $company ? route_url('companies/update') : route_url('companies/store') }}">
        @csrf
        @if ($company)
          <input type="hidden" name="id" value="{{ $company['id'] }}">
        @endif

        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Company Name *</label>
            <input type="text" name="name" class="form-control" required value="{{ $company['name'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Industry</label>
            <input type="text" name="industry" class="form-control" value="{{ $company['industry'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Website</label>
            <input type="url" name="website" class="form-control" value="{{ $company['website'] ?? '' }}" placeholder="https://">
          </div>
          <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ $company['phone'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $company['email'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" value="{{ $company['city'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Country</label>
            <input type="text" name="country" class="form-control" value="{{ $company['country'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Annual Revenue ($)</label>
            <input type="number" step="0.01" name="annual_revenue" class="form-control" value="{{ $company['annual_revenue'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Employee Count</label>
            <input type="number" name="employee_count" class="form-control" value="{{ $company['employee_count'] ?? '' }}">
          </div>
          <div class="form-group">
            <label class="form-label">Account Owner</label>
            <select name="owner_id" class="form-control">
              @foreach ($owners as $own)
                <option value="{{ $own['id'] }}" {{ (int)($company['owner_id'] ?? $user['id']) === (int)$own['id'] ? 'selected' : '' }}>{{ $own['name'] }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group full">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="3">{{ $company['notes'] ?? '' }}</textarea>
          </div>

          @include('components.custom-fields')
        </div>

        <div style="display:flex;gap:10px;margin-top:10px;">
          <button type="submit" class="btn btn-primary">{{ $company ? 'Save Company' : 'Create Company' }}</button>
          <a href="{{ route_url('companies') }}" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection
