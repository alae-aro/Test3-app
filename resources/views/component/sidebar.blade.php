<!-- Sidebar -->
<aside class="sidebar">
    <div class="brand">
        <i class="bi bi-grid-1x2-fill text-primary"></i>
        AdminPanel
    </div>

    <div class="section-title">Main Menu</div>

    <a href="{{ url('/welcome') }}" class="active">
        <i class="bi bi-speedometer2"></i> Welcome
    </a>

    <a href="{{ url('/about') }}">
        <i class="bi bi-people"></i> About
    </a>

    <a href="{{ url('/contact') }}">
        <i class="bi bi-box-seam"></i> Contact
    </a>
</aside>