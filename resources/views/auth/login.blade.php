@extends('layouts.guest')

@section('title', 'Sign In - AIRtix.id')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
<style>
    .success-notification, .warning-notification, .error-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        color: white;
        padding: 15px 25px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 600;
        z-index: 9999;
        animation: slideIn 0.5s ease;
    }
    
    .success-notification {
        background: linear-gradient(135deg, #00b894, #00cec9);
        box-shadow: 0 5px 20px rgba(0, 184, 148, 0.3);
    }
    
    .warning-notification {
        background: linear-gradient(135deg, #d63031, #e17055);
        box-shadow: 0 5px 20px rgba(214, 48, 49, 0.3);
    }
    
    .error-notification {
        background: linear-gradient(135deg, #d63031, #e17055);
        box-shadow: 0 5px 20px rgba(214, 48, 49, 0.3);
    }
    
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOut {
        to { transform: translateX(400px); opacity: 0; }
    }
    
    .success-notification.hide, .warning-notification.hide, .error-notification.hide {
        animation: slideOut 0.5s ease forwards;
    }
    
    .notification .icon {
        font-size: 24px;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="signin-section">
        <div class="signin-form">
            <h1 class="signin-title">Sign <span class="highlight">in</span></h1>
            <p class="signin-subtitle">Selamat datang kembali!<br>Masuk untuk melanjutkan perjalanan Anda</p>
            
            @if ($errors->any())
                <p class="error-message">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                
                <div class="form-group">
                    <label class="form-label" for="email">EMAIL</label>
                    <input type="email" id="email" name="email" class="form-input" required 
                           value="{{ old('email') }}">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">PASSWORD</label>
                    <input type="password" id="password" name="password" class="form-input" required>
                </div>
                
                <button type="submit" class="signin-button">SIGN IN</button>
            </form>
            
            <p class="forgot-password">Lupa kata sandi Anda?</p>
        </div>
    </div>

    <div class="welcome-section">
        <div class="welcome-content">
            <h2 class="welcome-title">Halo, Kawan!</h2>
            <p class="welcome-subtitle">
                Belum memiliki akun AIRtix.id?<br>
                Daftarkan diri Anda untuk memulai petualangan
            </p>
            <button class="signup-button" onclick="window.location.href='{{ route('register') }}'">SIGN UP</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.get('registered') === 'success') {
        showNotification('✅', 'Registrasi berhasil! Silakan login.', 'success');
    }
    
    if (urlParams.get('timeout') === '1') {
        showNotification('⏱️', 'Sesi Anda telah berakhir. Silakan login kembali.', 'warning');
    }
    
    if (urlParams.get('error') === 'access_denied') {
        showNotification('🚫', 'Akses ditolak! Anda tidak memiliki izin untuk mengakses halaman tersebut.', 'error');
    }
    
    function showNotification(icon, text, type) {
        const notification = document.createElement('div');
        notification.className = type + '-notification';
        notification.innerHTML = `
            <span class="icon">${icon}</span>
            <span>${text}</span>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.add('hide');
            setTimeout(() => notification.remove(), 500);
        }, 5000);
        
        window.history.replaceState({}, document.title, window.location.pathname);
    }
</script>
@endpush