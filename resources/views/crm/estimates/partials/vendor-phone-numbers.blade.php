<div class="col-12 col-md-4 create-step-1 active-step estimate-form-field-col">
    <label for="vendor_phone_numbers" class="form-label fw-semibold">Vendor Phone Numbers</label>
    <input type="text" name="vendor_phone_numbers" id="vendor_phone_numbers" maxlength="255"
        value="{{ old('vendor_phone_numbers', $vendorPhoneNumbers ?? '') }}"
        class="form-control @error('vendor_phone_numbers') is-invalid @enderror"
        placeholder="Optional, separate numbers with commas">
    <div class="invalid-feedback" id="vendor_phone_numbers-error">@error('vendor_phone_numbers'){{ $message }}@enderror</div>
</div>
