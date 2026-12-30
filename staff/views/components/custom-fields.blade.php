@if (!empty($customFields))
  <div class="form-group full" style="margin-top:8px;padding-top:12px;border-top:1px solid var(--border);">
    <div style="font-size:12px;font-weight:700;text-transform:uppercase;color:var(--text-muted);margin-bottom:10px;">
      Custom Fields
    </div>
    <div class="form-grid">
      @foreach ($customFields as $cf)
        @php
          $cfId = (int)$cf['id'];
          $val = $customValues[$cfId] ?? '';
          $req = !empty($cf['is_required']) ? 'required' : '';
        @endphp
        <div class="form-group">
          <label class="form-label">{{ $cf['field_label'] }} @if(!empty($cf['is_required'])) <span style="color:var(--danger)">*</span> @endif</label>
          @if ($cf['field_type'] === 'select')
            @php $opts = json_decode($cf['options_json'] ?? '[]', true) ?: []; @endphp
            <select name="custom[{{ $cfId }}]" class="form-control" {{ $req }}>
              <option value="">— Select —</option>
              @foreach ($opts as $opt)
                <option value="{{ $opt }}" {{ $val === $opt ? 'selected' : '' }}>{{ $opt }}</option>
              @endforeach
            </select>
          @elseif ($cf['field_type'] === 'textarea')
            <textarea name="custom[{{ $cfId }}]" class="form-control" rows="2" {{ $req }}>{{ $val }}</textarea>
          @else
            <input type="{{ $cf['field_type'] }}" name="custom[{{ $cfId }}]" class="form-control" value="{{ $val }}" {{ $req }}>
          @endif
        </div>
      @endforeach
    </div>
  </div>
@endif
