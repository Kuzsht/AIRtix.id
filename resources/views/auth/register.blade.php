@extends('layouts.guest')

@section('title', 'Sign Up - AIRtix.id')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/signUp.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="welcome-section">
        <div class="welcome-content">
            <h2 class="welcome-title">Selamat Datang</h2>
            <p class="welcome-subtitle">
                Sudah memiliki akun AIRtix.id?<br>
                Silakan masuk untuk melanjutkan perjalanan Anda
            </p>
            <button class="signin-button" onclick="window.location.href='{{ route('login') }}'">SIGN IN</button>
        </div>
    </div>

    <div class="signup-section">
        <div class="signup-form">
            <h1 class="signup-title">Sign <span class="highlight">up</span></h1>
            <p class="signup-subtitle">Daftarkan diri Anda untuk memulai perjalanan bersama AIRtix.id</p>

            @if ($errors->any())
                <p class="error-message message">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </p>
            @endif

            <form method="POST" action="{{ route('register') }}" id="signupForm">
                @csrf
                
                <div class="form-group">
                    <label class="form-label" for="name">NAMA LENGKAP <span style="color: #e74c3c;">*</span></label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-input" 
                        placeholder="Contoh: John Doe"
                        required 
                        minlength="3"
                        maxlength="100"
                        value="{{ old('name') }}"
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="username">USERNAME <span style="color: #e74c3c;">*</span></label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        class="form-input" 
                        placeholder="Contoh: johndoe123"
                        required 
                        minlength="3"
                        maxlength="50"
                        pattern="[A-Za-z0-9_]+"
                        title="Hanya huruf, angka, dan underscore"
                        value="{{ old('username') }}"
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">EMAIL <span style="color: #e74c3c;">*</span></label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input" 
                        placeholder="Contoh: john@example.com"
                        required
                        value="{{ old('email') }}"
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">PASSWORD <span style="color: #e74c3c;">*</span></label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input" 
                        placeholder="Min 8 karakter (huruf besar, kecil, angka)"
                        required 
                        minlength="8"
                    >
                    
                </div>
                
                <button type="submit" class="signup-button">DAFTAR</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Client-side validation
    document.getElementById('signupForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        
        if (password.length < 8) {
            e.preventDefault();
            alert('Password minimal 8 karakter!');
            return false;
        }
        
        if (!/[A-Z]/.test(password)) {
            e.preventDefault();
            alert('Password harus mengandung minimal 1 huruf besar!');
            return false;
        }
        
        if (!/[a-z]/.test(password)) {
            e.preventDefault();
            alert('Password harus mengandung minimal 1 huruf kecil!');
            return false;
        }
        
        if (!/[0-9]/.test(password)) {
            e.preventDefault();
            alert('Password harus mengandung minimal 1 angka!');
            return false;
        }
    });
</script>
@endpush