@extends('layouts.admin')

@section('title', 'Kelola User - AIRtix.id Admin')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="back-btn">← Kembali ke Dashboard</a>
            <h1 class="page-title">👥 Kelola User</h1>
            <p class="page-subtitle">Manage semua pengguna sistem AIRtix.id</p>
        </div>
    </div>

    <div class="data-table">
        <div class="table-header">
            <h2>📊 Daftar User ( Total: {{ $users->count() }} )</h2>
        </div>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        @php
                            $photoUrl = !empty($user->photo) && file_exists(public_path('storage/' . $user->photo)) 
                                ? asset('storage/' . $user->photo)
                                : "https://ui-avatars.com/api/?name=" . urlencode($user->name) . "&size=100&background=4BABFF&color=fff";
                        @endphp
                        <tr>
                            <td>{{ $user->id_user }}</td>
                            <td>
                                <img src="{{ $photoUrl }}" alt="Profile" class="table-avatar">
                            </td>
                            <td><strong>{{ $user->username }}</strong></td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email_user }}</td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge badge-admin">👑 ADMIN</span>
                                @else
                                    <span class="badge badge-user">👤 USER</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    @if($user->id_user != auth()->user()->id_user)
                                        <!-- Change Role Button -->
                                        <form method="POST" action="{{ route('admin.users.role', $user->id_user) }}" style="display: inline;">
                                            @csrf
                                            <input type="hidden" name="role" value="{{ $user->role === 'admin' ? 'user' : 'admin' }}">
                                            <button type="submit" class="btn-action btn-edit" 
                                                    onclick="return confirm('Ubah role user ini?')">
                                                🔄 Ubah Role
                                            </button>
                                        </form>
                                        
                                        <!-- Delete Button -->
                                        <form method="POST" action="{{ route('admin.users.delete', $user->id_user) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" 
                                                    onclick="return confirm('Yakin ingin menghapus user ini? Semua data terkait akan hilang!')">
                                                🗑️ Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">⚠️ Akun Anda</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection