<x-admin-layout>
    <x-slot:title>Create Window</x-slot:title>
    <x-slot:breadcrumb>Create Window</x-slot:breadcrumb>

    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: var(--qms-navy);">Create Service Window</h4>
        <p class="text-muted mb-0">Add a new service window</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.windows.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Window Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="e.g. Window 1">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Assigned Operator</label>
                        <select name="operator_id" class="form-select @error('operator_id') is-invalid @enderror">
                            <option value="">— No operator —</option>
                            @foreach($operators as $op)
                                <option value="{{ $op->id }}" {{ old('operator_id') == $op->id ? 'selected' : '' }}>{{ $op->name }}</option>
                            @endforeach
                        </select>
                        @error('operator_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Transaction Types</label>
                        @error('transactions')<div class="text-danger mb-1" style="font-size:0.85rem;">{{ $message }}</div>@enderror
                        <div class="row g-2">
                            @foreach($transactions as $txn)
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="transactions[]" value="{{ $txn->id }}" id="txn_{{ $txn->id }}"
                                        {{ in_array($txn->id, old('transactions', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="txn_{{ $txn->id }}">
                                        <span class="badge bg-primary me-1">{{ $txn->prefix }}</span> {{ $txn->name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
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
                    <a href="{{ route('admin.windows.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
