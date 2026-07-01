@extends('layouts.admin')

@section('title', 'Persetujuan Perubahan Data')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Perubahan Menunggu Persetujuan</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    @if($pendingChanges->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Model</th>
                                        <th>Perubahan</th>
                                        <th>Diajukan Oleh</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingChanges as $change)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                {{ class_basename($change->model_type) }} #{{ $change->model_id }}
                                            </td>
                                            <td>
                                                @foreach($change->changes as $field => $value)
                                                    <strong>{{ $field }}:</strong> {{ is_array($value) ? json_encode($value) : $value }}<br>
                                                @endforeach
                                            </td>
                                            <td>{{ $change->user->name ?? 'Sistem' }}</td>
                                            <td>{{ $change->created_at->format('d/m/Y H:i') }}</td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <form action="{{ route('owner.approvals.approve', $change->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" class="btn btn-sm btn-success" title="Setujui">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                    <button type="button" class="btn btn-sm btn-danger reject-btn" 
                                                            data-id="{{ $change->id }}" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#rejectModal">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center mt-3">
                            {{ $pendingChanges->links() }}
                        </div>
                    @else
                        <div class="alert alert-info">Tidak ada perubahan yang menunggu persetujuan.</div>
                    @endif
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="rejectForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Tolak Perubahan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Alasan Penolakan</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle reject button click
        document.querySelectorAll('.reject-btn').forEach(button => {
            button.addEventListener('click', function() {
                const changeId = this.getAttribute('data-id');
                const form = document.getElementById('rejectForm');
                form.action = `/owner/approvals/${changeId}/reject`;
            });
        });
    });
</script>
@endpush
