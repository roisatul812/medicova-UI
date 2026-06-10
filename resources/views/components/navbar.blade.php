<nav class="navbar">
    <div class="container">
        <!-- Brand -->
        <a href="{{ route('landing') }}" class="navbar__brand">
            <div class="navbar__brand-icon">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 9h8M9 5v8" stroke="white" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            Medicova
        </a>

        <!-- Desktop Nav -->
        <nav class="navbar__nav">
            @if(session('dummy_role') === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard Admin</a>
                <a href="{{ route('admin.articles') }}" class="{{ request()->routeIs('admin.articles') ? 'active' : '' }}">Manage Articles</a>
                <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products') ? 'active' : '' }}">Manage Products</a>
                <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">Manage Users</a>
                <a href="{{ route('admin.transactions') }}" class="{{ request()->routeIs('admin.transactions') ? 'active' : '' }}">Manage Transactions</a>
            @elseif(session('dummy_role') === 'user')
                <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'active' : '' }}">Home</a>
                <a href="{{ route('insurance') }}" class="{{ request()->routeIs('insurance*') ? 'active' : '' }}">Insurance Plans</a>
                <a href="{{ route('articles') }}" class="{{ request()->routeIs('articles*', 'article.*') ? 'active' : '' }}">Articles</a>
                <a href="{{ route('ai-assistant') }}" class="{{ request()->routeIs('ai-assistant') ? 'active' : '' }}">AI Assistant</a>
                <a href="{{ route('transaction-history') }}" class="{{ request()->routeIs('transaction-history') ? 'active' : '' }}">Transactions</a>
                <a href="{{ route('cart') }}" class="{{ request()->routeIs('cart') ? 'active' : '' }}">Cart</a>
            @else
                <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'active' : '' }}">Home</a>
                <a href="{{ route('insurance') }}" class="{{ request()->routeIs('insurance*') ? 'active' : '' }}">Insurance Plans</a>
                <a href="{{ route('articles') }}" class="{{ request()->routeIs('articles*', 'article.*') ? 'active' : '' }}">Articles</a>
            @endif
        </nav>

        <!-- Desktop Actions -->
        <div class="navbar__actions">
            @if(session('dummy_role') === 'user')
                <a href="{{ route('logout') }}" class="btn btn-primary btn-sm">Logout</a>
            @elseif(session('dummy_role') === 'admin')
                <a href="{{ route('logout') }}" class="btn btn-primary btn-sm">Logout</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
            @endif
        </div>

        <!-- Mobile Toggle -->
        <button class="navbar__toggle" id="navToggle" aria-label="Buka menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>

<!-- Mobile Nav Drawer -->
<div class="navbar__mobile" id="mobileNav">
    @if(session('dummy_role') === 'admin')
        <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
        <a href="{{ route('admin.articles') }}">Manage Articles</a>
        <a href="{{ route('admin.products') }}">Manage Products</a>
        <a href="{{ route('admin.users') }}">Manage Users</a>
        <a href="{{ route('admin.transactions') }}">Manage Transactions</a>
    @elseif(session('dummy_role') === 'user')
        <a href="{{ route('landing') }}">Home</a>
        <a href="{{ route('insurance') }}">Insurance Plans</a>
        <a href="{{ route('articles') }}">Articles</a>
        <a href="{{ route('ai-assistant') }}">AI Assistant</a>
        <a href="{{ route('transaction-history') }}">Transactions</a>
        <a href="{{ route('cart') }}">Cart</a>
    @else
        <a href="{{ route('landing') }}">Home</a>
        <a href="{{ route('insurance') }}">Insurance Plans</a>
        <a href="{{ route('articles') }}">Articles</a>
    @endif
    <div class="mobile-actions">
        @if(session('dummy_role') === 'user')
            <a href="{{ route('logout') }}" class="btn btn-primary">Logout</a>
        @elseif(session('dummy_role') === 'admin')
            <a href="{{ route('logout') }}" class="btn btn-primary">Logout</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        @endif
    </div>
</div>

<script>
(function() {
    var toggle = document.getElementById('navToggle');
    var mobileNav = document.getElementById('mobileNav');
    if (toggle && mobileNav) {
        toggle.addEventListener('click', function() {
            mobileNav.classList.toggle('open');
        });
        document.addEventListener('click', function(e) {
            if (!toggle.contains(e.target) && !mobileNav.contains(e.target)) {
                mobileNav.classList.remove('open');
            }
        });
    }
})();
</script>