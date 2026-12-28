@extends('layouts.app')

@section('heading', 'Global Search')

@section('content')
  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ BASE_URL }}/index.php" class="filter-bar" style="margin-bottom:0;">
        <input type="hidden" name="r" value="search">
        <input type="text" name="q" class="form-control" style="flex:1 1 200px;min-width:0;" value="{{ $query }}" placeholder="Search leads, contacts, companies, or deals by name, email, or phone...">
        <button type="submit" class="btn btn-primary btn-sm">Search</button>
      </form>
    </div>
  </div>

  @if ($query !== '')
    @php
      $totalFound = count($results['leads']) + count($results['contacts']) + count($results['companies']) + count($results['deals']);
    @endphp
    <p style="color:var(--text-muted);margin:0 0 16px;">
      Showing <strong>{{ $totalFound }}</strong> result(s) for "<strong>{{ $query }}</strong>".
    </p>

    <div class="grid grid-2">
      <div class="card">
        <div class="card-header"><h3 class="card-title">Leads ({{ count($results['leads']) }})</h3></div>
        <div class="table-wrap">
          <table class="crm-table">
            <tbody>
              @if (empty($results['leads']))
                <tr><td style="color:var(--text-muted);">No matching leads.</td></tr>
              @else
                @foreach ($results['leads'] as $l)
                  <tr>
                    <td><a href="{{ route_url('leads/show', ['id' => $l['id']]) }}"><strong>{{ $l['full_name'] }}</strong></a><div style="font-size:12px;color:var(--text-muted);">{{ $l['company_name'] ?: $l['email'] }}</div></td>
                    <td style="text-align:right;"><span class="badge badge-primary">{{ ucfirst($l['status']) }}</span></td>
                  </tr>
                @endforeach
              @endif
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Contacts ({{ count($results['contacts']) }})</h3></div>
        <div class="table-wrap">
          <table class="crm-table">
            <tbody>
              @if (empty($results['contacts']))
                <tr><td style="color:var(--text-muted);">No matching contacts.</td></tr>
              @else
                @foreach ($results['contacts'] as $c)
                  <tr>
                    <td><a href="{{ route_url('contacts/show', ['id' => $c['id']]) }}"><strong>{{ $c['first_name'] }} {{ $c['last_name'] }}</strong></a><div style="font-size:12px;color:var(--text-muted);">{{ $c['email'] ?: $c['phone'] }}</div></td>
                    <td style="text-align:right;"><span class="badge badge-success">{{ strtoupper($c['status']) }}</span></td>
                  </tr>
                @endforeach
              @endif
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Companies ({{ count($results['companies']) }})</h3></div>
        <div class="table-wrap">
          <table class="crm-table">
            <tbody>
              @if (empty($results['companies']))
                <tr><td style="color:var(--text-muted);">No matching companies.</td></tr>
              @else
                @foreach ($results['companies'] as $co)
                  <tr>
                    <td><a href="{{ route_url('companies/show', ['id' => $co['id']]) }}"><strong>{{ $co['name'] }}</strong></a><div style="font-size:12px;color:var(--text-muted);">{{ $co['industry'] ?: $co['email'] }}</div></td>
                  </tr>
                @endforeach
              @endif
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Deals ({{ count($results['deals']) }})</h3></div>
        <div class="table-wrap">
          <table class="crm-table">
            <tbody>
              @if (empty($results['deals']))
                <tr><td style="color:var(--text-muted);">No matching deals.</td></tr>
              @else
                @foreach ($results['deals'] as $d)
                  <tr>
                    <td><a href="{{ route_url('deals/show', ['id' => $d['id']]) }}"><strong>{{ $d['title'] }}</strong></a><div style="font-size:12px;color:var(--text-muted);">{{ $d['stage_name'] }}</div></td>
                    <td style="text-align:right;"><strong>{{ format_money($d['value']) }}</strong></td>
                  </tr>
                @endforeach
              @endif
            </tbody>
          </table>
        </div>
      </div>
    </div>
  @endif
@endsection
