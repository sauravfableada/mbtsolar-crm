<div class="col-md-3">
    <label for="custom_phone" class="form-label fw-semibold small">Phone No.</label>
    <input type="tel" name="custom_phone" id="custom_phone" maxlength="40"
        class="form-control @error('custom_phone') is-invalid @enderror"
        placeholder="Optional" value="{{ old('custom_phone', $customPhone ?? '') }}">
    <div class="invalid-feedback" id="custom_phone-error">@error('custom_phone'){{ $message }}@enderror</div>
</div>
