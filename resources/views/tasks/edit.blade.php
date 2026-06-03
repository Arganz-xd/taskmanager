@extends('layouts.app')
@section('title', 'Edit Tugas')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="d-flex align-items-center mb-3">
                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-secondary me-3">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h5 class="fw-bold mb-0">Edit Tugas</h5>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('tasks.update', $task) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Tugas <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $task->title) }}" placeholder="Masukkan judul tugas">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror"
                                placeholder="Deskripsi tugas (opsional)">{{ old('description', $task->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Prioritas <span class="text-danger">*</span></label>
                                <select name="priority" class="form-select @error('priority') is-invalid @enderror">
                                    <option value="high"
                                        {{ old('priority', $task->priority) === 'high' ? 'selected' : '' }}>🔴 Tinggi
                                    </option>
                                    <option value="medium"
                                        {{ old('priority', $task->priority) === 'medium' ? 'selected' : '' }}>🟡 Sedang
                                    </option>
                                    <option value="low"
                                        {{ old('priority', $task->priority) === 'low' ? 'selected' : '' }}>🟢 Rendah
                                    </option>
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="pending"
                                        {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="in_progress"
                                        {{ old('status', $task->status) === 'in_progress' ? 'selected' : '' }}>Dalam Proses
                                    </option>
                                    <option value="completed"
                                        {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>Selesai
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Deadline</label>
                                <input type="date" name="due_date"
                                    class="form-control @error('due_date') is-invalid @enderror"
                                    value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check2 me-1"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-3 text-muted small">
                <i class="bi bi-clock me-1"></i>
                Dibuat: {{ $task->created_at->format('d M Y, H:i') }} |
                Diperbarui: {{ $task->updated_at->format('d M Y, H:i') }}
            </div>
        </div>
    </div>
@endsection
