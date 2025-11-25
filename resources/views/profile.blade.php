@extends('layouts.app')

@section('title', 'Profil - AIRtix.id')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="back-wrapper">
    <a href="{{ route('home') }}" class="back-btn">← Kembali ke Beranda</a>
</div>

<div class="profile-header">
    <h2 class="section-title" data-text="PROFIL">Profil Pengguna</h2>
    <p class="profile-subtitle">Kelola informasi akun dan foto profil Anda dengan mudah</p>
</div>

@if(session('success'))
    <div class="message success" id="message">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="message error" id="message">
        @foreach ($errors->all() as $error)
            {{ $error }}<br>
        @endforeach
    </div>
@endif

<div class="profile-container">
    <div class="photo-card">
        <div class="photo-wrapper">
            <img src="{{ $user->photo ? asset('storage/' . $user->photo) 
                : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&size=200&background=4BABFF&color=fff' }}" 
                alt="Foto Profil" class="photo-preview">
        </div>
        
        <div class="photo-buttons">
            @if(!$hasPhoto)
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="file-input-wrapper">
                        <input type="file" name="photo" id="photoUpload" accept="image/*" onchange="this.form.submit();">
                        <label for="photoUpload" class="btn btn-upload">
                            📤 Upload Foto
                        </label>
                        <input type="hidden" name="action" value="upload">
                    </div>
                </form>
            @else
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="file-input-wrapper">
                        <input type="file" name="photo" id="photoEdit" accept="image/*" onchange="this.form.submit();">
                        <label for="photoEdit" class="btn btn-edit">
                            ✏️ Edit Foto
                        </label>
                        <input type="hidden" name="action" value="edit">
                    </div>
                </form>

                <form method="POST" action="{{ route('profile.update') }}" onsubmit="return confirm('Yakin ingin menghapus foto profil?');">
                    @csrf
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="btn btn-delete">
                        🗑️ Hapus Foto
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="info-section">
        <form method="POST" action="{{ route('profile.update') }}" id="profileForm">
            @csrf
            <input type="hidden" name="action" value="update_profile">
            
            <!-- Username Card -->
            <div class="info-card editable">
                <div class="info-icon">👤</div>
                <div class="info-content">
                    <div class="info-label">Username</div>
                    <div class="info-value-wrapper">
                        <span class="info-value display-mode">{{ $user->username }}</span>
                        <input type="text" name="username" class="info-input edit-mode" value="{{ $user->username }}" required minlength="3" style="display: none;">
                    </div>
                </div>
                <button type="button" class="edit-toggle-btn" onclick="toggleEdit(this)">✏️</button>
            </div>

            <!-- Name Card -->
            <div class="info-card editable">
                <div class="info-icon">✏️</div>
                <div class="info-content">
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value-wrapper">
                        <span class="info-value display-mode">{{ $user->name }}</span>
                        <input type="text" name="name" class="info-input edit-mode" value="{{ $user->name }}" required style="display: none;">
                    </div>
                </div>
                <button type="button" class="edit-toggle-btn" onclick="toggleEdit(this)">✏️</button>
            </div>

            <!-- Email Card (Read Only) -->
            <div class="info-card">
                <div class="info-icon">📧</div>
                <div class="info-content">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $user->email_user }}</div>
                </div>
                <span class="readonly-badge">🔒</span>
            </div>

            <!-- Password Card -->
            <div class="info-card editable">
                <div class="info-icon">🔒</div>
                <div class="info-content">
                    <div class="info-label">Password</div>
                    <div class="info-value-wrapper">
                        <span class="info-value display-mode">••••••••</span>
                        <input type="password" name="password" class="info-input edit-mode" placeholder="Kosongkan jika tidak ingin mengubah" minlength="8" style="display: none;">
                    </div>
                </div>
                <button type="button" class="edit-toggle-btn" onclick="toggleEdit(this)">✏️</button>
            </div>

            <!-- Save Button (Hidden by default) -->
            <button type="submit" class="btn-save" id="saveBtn" style="display: none;">
                💾 Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto hide message after 5 seconds
    const message = document.getElementById('message');
    if (message) {
        setTimeout(() => {
            message.style.transition = 'all 0.5s ease';
            message.style.opacity = '0';
            message.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                message.remove();
            }, 500);
        }, 5000);
    }

    // Toggle Edit Mode
    function toggleEdit(btn) {
        const card = btn.closest('.info-card');
        const displayMode = card.querySelector('.display-mode');
        const editMode = card.querySelector('.edit-mode');
        const saveBtn = document.getElementById('saveBtn');
        
        // Toggle display
        if (displayMode.style.display !== 'none') {
            displayMode.style.display = 'none';
            editMode.style.display = 'block';
            editMode.focus();
            btn.textContent = '❌';
            btn.classList.add('cancel-mode');
            saveBtn.style.display = 'block';
        } else {
            displayMode.style.display = 'block';
            editMode.style.display = 'none';
            btn.textContent = '✏️';
            btn.classList.remove('cancel-mode');
            
            // Check if any field is still in edit mode
            const anyEditing = document.querySelectorAll('.edit-mode[style*="display: block"]').length > 0;
            if (!anyEditing) {
                saveBtn.style.display = 'none';
            }
        }
    }

    // Auto show save button if any input is changed
    document.querySelectorAll('.edit-mode').forEach(input => {
        input.addEventListener('input', () => {
            document.getElementById('saveBtn').style.display = 'block';
        });
    });
</script>
@endpush