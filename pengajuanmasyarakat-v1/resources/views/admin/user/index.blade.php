
@extends('layouts.admin')

@section('content')

<style>
.user-page { padding: 24px; }
.user-card {
    background: white;
    border-radius: 14px;
    padding: 22px;
    box-shadow: 0 4px 18px rgba(0,0,0,.05);
}
.user-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 22px;
}
.user-heading h2 { margin: 0; color: #173b5e; font-size: 24px; }
.user-heading p { color: #718096; margin: 5px 0 0; }
.user-btn {
    display: inline-block;
    padding: 10px 16px;
    border: 0;
    border-radius: 8px;
    background: #167dba;
    color: white;
    text-decoration: none;
    cursor: pointer;
}
.user-btn:hover { background: #105f91; color: white; }
.user-table-wrap { overflow-x: auto; }
.user-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}
.user-table th {
    background: #173b5e;
    color: white;
    padding: 13px;
    text-align: left;
}
.user-table td {
    padding: 12px;
    border-bottom: 1px solid #e8edf2;
}
.user-avatar {
    width: 38px;
    height: 38px;
    object-fit: cover;
    border-radius: 50%;
}
.user-status {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    background: #e7f8ee;
    color: #16834a;
}
.user-inactive { background: #feecec; color: #c0392b; }
.user-action { display: flex; gap: 7px; }
.user-edit { background: #e9f3ff; color: #1769aa; }
.user-delete { background: #ffeded; color: #c0392b; }
.user-alert {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    background: #e8f8ee;
    color: #176b3a;
}
.user-error { background: #ffeded; color: #a52a2a; }
</style>

<div class="user-page">
    <div class="user-card">

        <div class="user-heading">
            <div>
                <h2>Manajemen Pengguna</h2>
                <p>Kelola akun admin, petugas, dan masyarakat.</p>
            </div>

            <a href="{{ route('admin.user.create') }}" class="user-btn">
                + Tambah Pengguna
            </a>
        </div>

        @if(session('success'))
            <div class="user-alert">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="user-alert user-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="user-alert user-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="user-table-wrap">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pengguna</th>
                        <th>Username</th>
                        <th>No. HP</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px">
                                    @if($user->foto)
                                        <img class="user-avatar"
                                             src="{{ \Illuminate\Support\Facades\Storage::url($user->foto) }}"
                                             alt="Foto pengguna">
                                    @else
                                        <div class="user-avatar"
                                             style="background:#e8f1fa;display:grid;place-items:center">
                                            👤
                                        </div>
                                    @endif
                                    <strong>{{ $user->name }}</strong>
                                </div>
                            </td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->no_hp ?? '-' }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>
                                <span class="user-status {{ $user->status === 'aktif' ? '' : 'user-inactive' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="user-action">
                                    <a class="user-btn user-edit"
                                       href="{{ route('admin.user.edit', $user->id) }}">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.user.destroy', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="user-btn user-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:30px">
                                Belum ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px">
            {{ $users->links() }}
        </div>

    </div>
</div>

@endsection
