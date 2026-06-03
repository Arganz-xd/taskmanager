@extends('layouts.app')
@section('title', 'Daftar Tugas')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="bi bi-list-task me-2 text-primary"></i>Daftar Tugas</h4>
            <small class="text-muted">Total: {{ $tasks->total() }} tugas</small>
        </div>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Tambah Tugas
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body py-3">
            <form action="{{ route('tasks.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Cari Judul</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                        placeholder="Ketik judul tugas..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Dalam Proses
                        </option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Prioritas</label>
                    <select name="priority" class="form-select form-select-sm">
                        <option value="">Semua Prioritas</option>
                        <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>Tinggi</option>
                        <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Sedang</option>
                        <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Rendah</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    @if ($tasks->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <h6 class="mt-3 text-muted">Belum ada tugas</h6>
                <p class="text-muted small">Klik "Tambah Tugas" untuk membuat tugas pertama Anda.</p>
                <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Tugas
                </a>
            </div>
        </div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Judul Tugas</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Deadline</th>
                            <th>Dibuat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            <tr>
                                <td class="text-muted small">
                                    {{ $loop->iteration + ($tasks->currentPage() - 1) * $tasks->perPage() }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $task->title }}</div>
                                    @if ($task->description)
                                        <small class="text-muted">{{ Str::limit($task->description, 60) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $task->priorityBadge() }}">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $task->statusBadge() }}">
                                        {{ match ($task->status) {
                                            'pending' => 'Pending',
                                            'in_progress' => 'Dalam Proses',
                                            'completed' => 'Selesai',
                                            default => $task->status,
                                        } }}
                                    </span>
                                </td>
                                <td class="small text-muted">
                                    @if ($task->due_date)
                                        <i class="bi bi-calendar2 me-1"></i>
                                        {{ $task->due_date->format('d M Y') }}
                                        @if ($task->due_date->isPast() && $task->status !== 'completed')
                                            <span class="text-danger ms-1"><i class="bi bi-exclamation-triangle"></i></span>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $task->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary me-1"
                                        title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin hapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $tasks->appends(request()->query())->links() }}
        </div>
    @endif
@endsection
