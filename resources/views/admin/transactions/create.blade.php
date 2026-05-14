<x-admin-layout>
    <x-slot:title>Create Transaction</x-slot:title>
    <x-slot:breadcrumb>Create Transaction</x-slot:breadcrumb>

    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: var(--qms-navy);">Create Transaction Type</h4>
        <p class="text-muted mb-0">Add a new queue category</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.transactions.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Prefix</label>
                        <input type="text" name="prefix" class="form-control @error('prefix') is-invalid @enderror" value="{{ old('prefix') }}" maxlength="5" required placeholder="e.g. C, R, E">
                        @error('prefix')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-muted">Used for queue number generation</small>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Bootstrap Icon</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag" id="icon-preview"></i></span>
                            <select name="icon" id="icon-input" class="form-select @error('icon') is-invalid @enderror">
                                <option value="tag" {{ old('icon') == 'tag' ? 'selected' : '' }}>Default (Tag)</option>
                                <option value="cash-stack" {{ old('icon') == 'cash-stack' ? 'selected' : '' }}>Cashier / Finance</option>
                                <option value="person-vcard" {{ old('icon') == 'person-vcard' ? 'selected' : '' }}>Registrar / Records</option>
                                <option value="mortarboard" {{ old('icon') == 'mortarboard' ? 'selected' : '' }}>Enrollment / Education</option>
                                <option value="info-circle" {{ old('icon') == 'info-circle' ? 'selected' : '' }}>Information</option>
                                <option value="credit-card" {{ old('icon') == 'credit-card' ? 'selected' : '' }}>Payments</option>
                                <option value="file-earmark-text" {{ old('icon') == 'file-earmark-text' ? 'selected' : '' }}>Documents</option>
                                <option value="people" {{ old('icon') == 'people' ? 'selected' : '' }}>Customer Service</option>
                                <option value="briefcase" {{ old('icon') == 'briefcase' ? 'selected' : '' }}>Legal / Business</option>
                                <option value="shield-check" {{ old('icon') == 'shield-check' ? 'selected' : '' }}>Verification / Security</option>
                                <option value="box-seam" {{ old('icon') == 'box-seam' ? 'selected' : '' }}>Logistics / Delivery</option>
                                <option value="headset" {{ old('icon') == 'headset' ? 'selected' : '' }}>Support</option>
                                <option value="hospital" {{ old('icon') == 'hospital' ? 'selected' : '' }}>Medical / Health</option>
                                <option value="bank" {{ old('icon') == 'bank' ? 'selected' : '' }}>Banking</option>
                            </select>
                        </div>
                        @error('icon')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        <small class="text-muted">Select an icon that best represents this transaction type.</small>
                    </div>

                    <script>
                        document.getElementById('icon-input').addEventListener('change', function() {
                            document.getElementById('icon-preview').className = 'bi bi-' + this.value;
                        });
                    </script>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-navy"><i class="bi bi-check-lg me-1"></i> Create</button>
                    <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
