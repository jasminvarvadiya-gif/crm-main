@extends('layouts.app')

@section('heading', 'Reports & Analytics')

@section('actions')
  <a href="{{ route_url('reports/export') }}" class="btn btn-outline btn-sm">Export CSV</a>
@endsection

@section('content')
  <div class="grid grid-2">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Pipeline Stage Funnel &amp; Weighted Forecast</h3></div>
      <div class="table-wrap">
        <table class="crm-table">
          <thead><tr><th>Stage</th><th>Deals</th><th>Total Value</th><th>Weighted Forecast</th></tr></thead>
          <tbody>
            @foreach ($pipelineFunnel as $row)
              <tr>
                <td>
                  <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $row['color'] }};margin-right:6px;"></span>
                  <strong>{{ $row['name'] }}</strong> ({{ $row['probability'] }}%)
                </td>
                <td>{{ $row['deal_count'] }}</td>
                <td>{{ format_money($row['total_value']) }}</td>
                <td><strong>{{ format_money($row['weighted_value']) }}</strong></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Lead Summary by Source</h3></div>
      <div class="table-wrap">
        <table class="crm-table">
          <thead><tr><th>Source</th><th>Total Leads</th><th>Converted</th><th>Est. Value</th></tr></thead>
          <tbody>
            @foreach ($leadsBySource as $src)
              <tr>
                <td><strong>{{ $src['source_name'] }}</strong></td>
                <td>{{ $src['total_leads'] }}</td>
                <td><span class="badge badge-success">{{ $src['converted_leads'] }}</span></td>
                <td>{{ format_money($src['est_value']) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Team Performance Analytics</h3></div>
    <div class="table-wrap">
      <table class="crm-table">
        <thead>
          <tr><th>Team Member</th><th>Role</th><th>Leads</th><th>Won Deals</th><th>Won Revenue</th><th>Completed Tasks</th><th>Activities Logged</th></tr>
        </thead>
        <tbody>
          @foreach ($teamPerformance as $tp)
            <tr>
              <td><strong>{{ $tp['name'] }}</strong><div style="font-size:12px;color:var(--text-muted);">{{ $tp['job_title'] ?: '' }}</div></td>
              <td><span class="badge badge-primary">{{ role_label($tp['role']) }}</span></td>
              <td>{{ $tp['leads_count'] }}</td>
              <td>{{ $tp['won_deals'] }}</td>
              <td><strong style="color:var(--success);">{{ format_money($tp['won_revenue']) }}</strong></td>
              <td>{{ $tp['completed_tasks'] }}</td>
              <td>{{ $tp['activities_logged'] }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
