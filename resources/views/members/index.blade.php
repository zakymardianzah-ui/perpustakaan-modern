@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0 text-dark"><i class="bi bi-people me-2"></i>Daftar Anggota</h2>
    <a href="{{ route('members.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-person-plus me-1"></i> Tambah Anggota
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                    <tr>
                        <td class="ps-4">{{ $member->id }}</td>
                        <td class="fw-medium">{{ $member->name }}</td>
                        <td>{{ $member->email }}</td>
                        <td>{{ $member->phone }}</td>
                        <td class="text-center pe-4">
                            <a href="{{ route('borrowings.create', ['member_id' => $member->id]) }}" class="btn btn-sm btn-outline-success me-1" title="Pinjam Buku">
                                <i class="bi bi-plus-circle"></i>
                            </a>
                            <a href="{{ route('members.password.edit', $member->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Reset Password">
                                <i class="bi bi-key"></i>
                            </a>
                            <a href="{{ route('members.edit', $member->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus anggota ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="bi bi-people fs-2 d-block mb-2"></i>
                            Belum ada data anggota.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
