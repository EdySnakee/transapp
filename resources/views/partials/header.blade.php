<header class="site-header">
    <div class="site-header-inner">
        <div class="brand">
            <img src="/images/marca/logo_translucido.png" alt="Logo Translúcido" class="brand-mark"
                style="object-fit: cover; width: 50px; height: 50px;">
            <div>
                <div class="brand-text-main">Translúcido</div>
                <div class="brand-text-tagline">Nuevos hombres</div>
            </div>
        </div>
        <nav class="nav" id="main-nav">
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('blog') }}">Blog</a>
            <a href="{{ route('calendar') }}">Calendario</a>
            <a href="{{ route('neidan') }}">Neidan</a>
            <a href="#" class="nav-cta">Suscribirme</a>
        </nav>
        <button class="nav-toggle" id="nav-toggle-btn" aria-label="Abrir menú">≡</button>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('nav-toggle-btn');
        const nav = document.getElementById('main-nav');

        if (toggleBtn && nav) {
            toggleBtn.addEventListener('click', () => {
                nav.classList.toggle('is-open');
                toggleBtn.innerHTML = nav.classList.contains('is-open') ? '×' : '≡';
            });
        }
    });
</script>