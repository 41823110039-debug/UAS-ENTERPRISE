@extends('layout')

@section('title', 'Daftar Tugas')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-list-task"></i> Daftar Tugas Saya</h4>
                <a href="{{ route('todos.create') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-plus-circle"></i> Tambah Tugas
                </a>
            </div>
            <div class="card-body">
                @if($todos->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                        <p class="mt-3">Belum ada tugas. Mulai tambahkan tugas baru!</p>
                        <a href="{{ route('todos.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Tambah Tugas Pertama
                        </a>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($todos as $todo)
                            <div class="list-group-item todo-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 {{ $todo->is_completed ? 'todo-completed' : '' }}">
                                            {{ $todo->title }}
                                        </h5>
                                        @if($todo->description)
                                            <p class="mb-2 text-muted {{ $todo->is_completed ? 'todo-completed' : '' }}">
                                                {{ $todo->description }}
                                            </p>
                                        @endif
                                        <small class="text-muted">
                                            <i class="bi bi-calendar"></i> {{ $todo->created_at->format('d M Y, H:i') }}
                                        </small>
                                    </div>
                                    <div class="d-flex gap-2 ms-3">
                                        <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    class="btn btn-sm {{ $todo->is_completed ? 'btn-secondary' : 'btn-success' }}"
                                                    title="{{ $todo->is_completed ? 'Tandai belum selesai' : 'Tandai selesai' }}">
                                                <i class="bi {{ $todo->is_completed ? 'bi-arrow-counterclockwise' : 'bi-check-circle' }}"></i>
                                            </button>
                                        </form>
                                        
                                        <a href="{{ route('todos.edit', $todo) }}" 
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        
                                        <form action="{{ route('todos.destroy', $todo) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                @if($todo->is_completed)
                                    <span class="badge bg-success mt-2">
                                        <i class="bi bi-check-circle"></i> Selesai
                                    </span>
                                @else
                                    <span class="badge bg-warning mt-2">
                                        <i class="bi bi-clock"></i> Belum Selesai
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-3 p-3 bg-light rounded">
                        <div class="row text-center">
                            <div class="col-6">
                                <h5 class="text-warning">{{ $todos->where('is_completed', false)->count() }}</h5>
                                <small class="text-muted">Belum Selesai</small>
                            </div>
                            <div class="col-6">
                                <h5 class="text-success">{{ $todos->where('is_completed', true)->count() }}</h5>
                                <small class="text-muted">Selesai</small>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection