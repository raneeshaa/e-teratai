
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Tanggal Kunjungan</label>
        <input type="date"
               name="visit_date"
               class="form-control @error('visit_date') is-invalid @enderror"
               value="{{ old('visit_date', isset($session) ? $session->visit_date->format('Y-m-d') : '') }}"
               min="{{ now()->toDateString() }}"
               required>
        @error('visit_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Jam Mulai</label>
        <input type="time"
               name="start_time"
               class="form-control @error('start_time') is-invalid @enderror"
               value="{{ old('start_time', isset($session) ? substr($session->start_time, 0, 5) : '') }}"
               required>
        @error('start_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Jam Selesai</label>
        <input type="time"
               name="end_time"
               class="form-control @error('end_time') is-invalid @enderror"
               value="{{ old('end_time', isset($session) ? substr($session->end_time, 0, 5) : '') }}"
               required>
        @error('end_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Kuota Tiket</label>
        <input type="number"
               name="quota"
               class="form-control @error('quota') is-invalid @enderror"
               min="{{ isset($session) ? max(1, $session->booked_quota) : 1 }}"
               max="10000"
               value="{{ old('quota', $session->quota ?? 50) }}"
               required>
        @error('quota')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 d-flex align-items-center">
        <div class="form-check mt-3">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input"
                   type="checkbox"
                   name="is_active"
                   value="1"
                   id="is_active"
                   @checked(old('is_active', $session->is_active ?? true))>
            <label class="form-check-label" for="is_active">
                Aktifkan jadwal
            </label>
        </div>
    </div>
</div>
