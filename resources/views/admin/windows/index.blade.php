<x-admin-layout>
    <x-slot:title>Windows</x-slot:title>
    <x-slot:breadcrumb>Windows</x-slot:breadcrumb>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: var(--qms-navy);">Service Windows</h4>
            <p class="text-muted mb-0">Manage queue service windows and operator assignments</p>
        </div>
        <a href="{{ route('admin.windows.create') }}" class="btn btn-navy">
            <i class="bi bi-plus-lg me-1"></i> Add Window
        </a>
    </div>

    <div class="row g-3">
        @forelse($windows as $window)
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold mb-1">{{ $window->name }}</h5>
                            @if($window->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success">Active</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">Inactive</span>
                            @endif
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-link text-muted p-0" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('admin.windows.edit', $window) }}"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                <li>
                                    <form method="POST" action="{{ route('admin.windows.destroy', $window) }}" onsubmit="return confirm('Delete this window?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Operator</small>
                        <div class="fw-medium">
                            @if($window->operator)
                                <i class="bi bi-person-fill me-1 text-primary"></i>{{ $window->operator->name }}
                            @else
                                <span class="text-muted fst-italic">Unassigned</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <small class="text-muted d-block mb-1">Transaction Types</small>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($window->transactions as $txn)
                                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $txn->prefix }} — {{ $txn->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center text-muted py-5">No windows configured</div>
        </div>
        @endforelse
    </div>
</x-admin-layout>
