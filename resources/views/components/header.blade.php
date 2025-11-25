<header>
    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('home') }}" class="logo-link">
        <h1>✈️ AIRtix.id</h1>
    </a>
    <nav>
        <ul class="center-nav">
            @if(auth()->user()->isAdmin())
                <li><a href="{{ route('admin.dashboard') }}" class="nav-btn">👑 Admin Panel</a></li>
                <li><a href="{{ route('home') }}" class="nav-btn">✈️ Dashboard</a></li>
            @else
                <li><a href="{{ route('home') }}" class="nav-btn">✈️ Dashboard</a></li>
                <li><a href="{{ route('history') }}" class="nav-btn">📋 Riwayat</a></li>
                <li><a href="{{ route('checkin') }}" class="nav-btn">✅ Check-in</a></li>
            @endif
        </ul>

        <ul class="right-nav">
            <li><span class="username-display">{{ auth()->user()->username }}</span></li>
            <li class="profile-menu-container">
                <button type="button" class="profile-photo-btn" id="profileBtn" title="Profil Saya">
                    <img src="{{ auth()->user()->photo ? asset('storage/' . auth()->user()->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&size=200&background=4BABFF&color=fff' }}" 
                         alt="Foto Profil" class="profile-photo">
                </button>
                
                <div class="profile-dropdown" id="profileDropdown">
                    <div class="dropdown-header">
                        <img src="{{ auth()->user()->photo ? asset('storage/' . auth()->user()->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&size=200&background=4BABFF&color=fff' }}" 
                             alt="Foto Profil" class="dropdown-header-photo">
                        <div class="dropdown-header-info">
                            <h3 class="dropdown-user-name">{{ auth()->user()->name }}</h3>
                            <p class="dropdown-user-email">{{ auth()->user()->email_user }}</p>
                            <div style="margin-top: 8px;">
                                @if(auth()->user()->isAdmin())
                                    <span style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.85em; font-weight: 600;">👑 ADMIN</span>
                                @else
                                    <span style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.85em; font-weight: 600;">👤 USER</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="dropdown-menu">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                                <span class="dropdown-item-icon">👑</span>
                                <span>Admin Dashboard</span>
                            </a>
                        @endif
                        
                        <a href="{{ route('profile') }}" class="dropdown-item">
                            <span class="dropdown-item-icon">👤</span>
                            <span>Edit Profile</span>
                        </a>
                        
                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit" class="dropdown-item logout" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                                <span class="dropdown-item-icon">🚪</span>
                                <span>Log Out</span>
                            </button>
                        </form>
                    </div>
                </div>
            </li>
        </ul>
    </nav>
</header>

<div class="dropdown-overlay" id="dropdownOverlay"></div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const profileBtn = document.getElementById('profileBtn');
        const dropdown = document.getElementById('profileDropdown');
        const overlay = document.getElementById('dropdownOverlay');
        
        if (profileBtn && dropdown && overlay) {
            profileBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('active');
                overlay.classList.toggle('active');
            });
            
            overlay.addEventListener('click', function() {
                dropdown.classList.remove('active');
                overlay.classList.remove('active');
            });
            
            document.addEventListener('click', function(e) {
                if (!profileBtn.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.classList.remove('active');
                    overlay.classList.remove('active');
                }
            });
        }
    });
</script>
@endpush