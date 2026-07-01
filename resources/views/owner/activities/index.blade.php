@extends('owner.layouts.app')

@section('title', 'Activity Logs')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Activity Logs</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
            <button type="button" class="btn btn-sm btn-outline-secondary">Print</button>
        </div>
        <div class="dropdown
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-filter me-1"></i>
                Filter
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="filterDropdown" style="width: 300px; padding: 1rem;">
                <form id="filterForm">
                    <div class="mb-3">
                        <label for="userFilter" class="form-label small">User</label>
                        <select class="form-select form-select-sm" id="userFilter" name="user">
                            <option value="">All Users</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="actionFilter" class="form-label small">Action</label>
                        <select class="form-select form-select-sm" id="actionFilter" name="action">
                            <option value="">All Actions</option>
                            @foreach($actions as $action)
                                <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $action)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <label for="dateFrom" class="form-label small">From</label>
                            <input type="date" class="form-control form-control-sm" id="dateFrom" name="from" value="{{ request('from') }}">
                        </div>
                        <div class="col">
                            <label for="dateTo" class="form-label small">To</label>
                            <input type="date" class="form-control form-control-sm" id="dateTo" name="to" value="{{ request('to') }}">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="resetFilters">Reset</button>
                        <button type="submit" class="btn btn-sm btn-primary">Apply Filters</button>
                    </div>
                </form>
            </ul>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body p-0">
        @if($activities->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>User</th>
                            <th>Date & Time</th>
                            <th>IP Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activities as $activity)
                            <tr>
                                <td>{{ $loop->iteration + (($activities->currentPage() - 1) * $activities->perPage()) }}</td>
                                <td>
                                    @php
                                        $actionClass = 'info';
                                        if (str_contains($activity->action, 'create')) {
                                            $actionClass = 'success';
                                        } elseif (str_contains($activity->action, 'update')) {
                                            $actionClass = 'primary';
                                        } elseif (str_contains($activity->action, 'delete')) {
                                            $actionClass = 'danger';
                                        } elseif (str_contains($activity->action, 'login')) {
                                            $actionClass = 'success';
                                        } elseif (str_contains($activity->action, 'logout')) {
                                            $actionClass = 'secondary';
                                        }
                                    @endphp
                                    <span class="badge bg-{{ $actionClass }}">
                                        {{ ucwords(str_replace('_', ' ', $activity->action)) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($activity->model_type && $activity->model_id)
                                            @php
                                                $model = app($activity->model_type)->find($activity->model_id);
                                                $modelName = class_basename($activity->model_type);
                                                $icon = 'file-alt';
                                                
                                                switch($modelName) {
                                                    case 'Product':
                                                        $icon = 'box';
                                                        break;
                                                    case 'User':
                                                        $icon = 'user';
                                                        break;
                                                    case 'Order':
                                                        $icon = 'shopping-cart';
                                                        break;
                                                    case 'Category':
                                                        $icon = 'folder';
                                                        break;
                                                }
                                            @endphp
                                            <i class="fas fa-{{ $icon }} me-2 text-muted"></i>
                                            {{ $activity->description }}
                                        @else
                                            <i class="fas fa-info-circle me-2 text-muted"></i>
                                            {{ $activity->description }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($activity->user)
                                        <div class="d-flex align-items-center">
                                            <div class="avatar me-2">
                                                <span class="avatar-initial rounded-circle bg-primary text-white">
                                                    {{ substr($activity->user->name, 0, 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                <div class="fw-medium">{{ $activity->user->name }}</div>
                                                <small class="text-muted">{{ $activity->user->email }}</small>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">System</span>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $activity->created_at->format('M d, Y') }}</div>
                                    <small class="text-muted">{{ $activity->created_at->format('h:i A') }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">{{ $activity->ip_address ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#activityDetails{{ $activity->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Activity Details Modal -->
                            <div class="modal fade" id="activityDetails{{ $activity->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Activity Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row mb-4">
                                                <div class="col-md-6">
                                                    <h6 class="text-muted">Action</h6>
                                                    <p class="mb-0">
                                                        <span class="badge bg-{{ $actionClass }}">
                                                            {{ ucwords(str_replace('_', ' ', $activity->action)) }}
                                                        </span>
                                                    </p>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6 class="text-muted">Date & Time</h6>
                                                    <p class="mb-0">
                                                        {{ $activity->created_at->format('F d, Y h:i A') }}
                                                        <small class="text-muted">({{ $activity->created_at->diffForHumans() }})</small>
                                                    </p>
                                                </div>
                                            </div>
                                            
                                            <div class="row mb-4">
                                                <div class="col-md-6">
                                                    <h6 class="text-muted">User</h6>
                                                    @if($activity->user)
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar me-3">
                                                                <span class="avatar-initial rounded-circle bg-primary text-white">
                                                                    {{ substr($activity->user->name, 0, 1) }}
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <div class="fw-medium">{{ $activity->user->name }}</div>
                                                                <div class="text-muted small">{{ $activity->user->email }}</div>
                                                                <div class="text-muted small">{{ $activity->user->role }}</div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">System</span>
                                                    @endif
                                                </div>
                                                <div class="col-md-6">
                                                    <h6 class="text-muted">IP Address</h6>
                                                    <p class="mb-0">{{ $activity->ip_address ?? 'N/A' }}</p>
                                                    
                                                    <h6 class="text-muted mt-3">User Agent</h6>
                                                    <p class="mb-0 small text-muted">{{ $activity->user_agent ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-4">
                                                <h6 class="text-muted">Description</h6>
                                                <p class="mb-0">{{ $activity->description }}</p>
                                            </div>
                                            
                                            @if($activity->properties && count($activity->properties) > 0)
                                                <div class="mb-4">
                                                    <h6 class="text-muted">Properties</h6>
                                                    <div class="bg-light p-3 rounded">
                                                        <pre class="mb-0" style="max-height: 200px; overflow: auto;">
                                                            {{ json_encode($activity->properties, JSON_PRETTY_PRINT) }}
                                                        </pre>
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            @if($activity->model_type && $activity->model_id)
                                                @php
                                                    $model = app($activity->model_type)->find($activity->model_id);
                                                @endphp
                                                
                                                @if($model)
                                                    <div class="mb-4">
                                                        <h6 class="text-muted">Related {{ class_basename($activity->model_type) }}</h6>
                                                        <div class="bg-light p-3 rounded">
                                                            @if(method_exists($model, 'getActivityLogDetails'))
                                                                {!! $model->getActivityLogDetails() !!}
                                                            @else
                                                                <pre class="mb-0" style="max-height: 200px; overflow: auto;">
                                                                    {{ json_encode($model->toArray(), JSON_PRETTY_PRINT) }}
                                                                </pre>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($activities->hasPages())
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <div class="small text-muted">
                        Showing {{ $activities->firstItem() }} to {{ $activities->lastItem() }} of {{ $activities->total() }} entries
                    </div>
                    <div>
                        {{ $activities->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        @else
            <div class="text-center p-5">
                <div class="mb-3">
                    <i class="fas fa-history fa-4x text-muted"></i>
                </div>
                <h5>No activity logs found</h5>
                <p class="text-muted">There are no activity logs matching your filters.</p>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    .avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
    }
    
    .avatar-initial {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        font-size: 14px;
        font-weight: 600;
    }
    
    .table th {
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .badge {
        font-weight: 500;
    }
    
    .dropdown-menu {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    pre {
        margin: 0;
        white-space: pre-wrap;
        word-wrap: break-word;
    }
    
    .activity-timeline {
        position: relative;
        padding-left: 2rem;
    }
    
    .activity-timeline::before {
        content: '';
        position: absolute;
        left: 0.5rem;
        top: 0;
        bottom: 0;
        width: 2px;
        background-color: #e9ecef;
    }
    
    .activity-item {
        position: relative;
        padding-bottom: 1.5rem;
        padding-left: 1.5rem;
    }
    
    .activity-item:last-child {
        padding-bottom: 0;
    }
    
    .activity-item::before {
        content: '';
        position: absolute;
        left: -0.5rem;
        top: 0.25rem;
        width: 1rem;
        height: 1rem;
        border-radius: 50%;
        background-color: #0d6efd;
        z-index: 1;
    }
    
    .activity-item .activity-badge {
        position: absolute;
        left: -2.25rem;
        top: 0;
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff;
        border: 2px solid #e9ecef;
        z-index: 2;
    }
</style>
@endpush

@push('scripts')
<script>
    // Reset filters
    document.getElementById('resetFilters').addEventListener('click', function() {
        window.location.href = '{{ route("owner.activities") }}';
    });
    
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush
@endsection
