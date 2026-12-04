@extends('layouts.app')

@section('title', 'Translúcido · Nuevos hombres')

@section('content')
    <div class="shell">

        {{-- HERO --}}
        <section class="hero">
            <div>
                <div class="hero-eyebrow">
                    Revista digital · Identidades transmasculinas
                </div>
                <h1 class="hero-title">
                    Historias, cuerpos y voces
                    <span>de nuevos hombres</span>
                </h1>
                <p class="hero-subtitle">
                    Esta revista nace con la intención de visibilizar las transiciones masculinas, escuchar sus historias,
                    sus valentías, atestiguar su día a día, crear comunidad y motivar a más chicos a tomar la decisión de
                    ser valientes, felices y alinear su mente cuerpo y espíritu para lograr ser quienes realmente son.
                </p>
                <div class="hero-actions">
                    <button class="btn-primary">Leer la última edición</button>
                    <button class="btn-secondary">Explorar artículos</button>
                </div>
                <div class="hero-meta">
                    En Translúcido, celebramos con orgullo a cada miembro de nuestra <strong>Comunidad</strong>
                </div>
            </div>

            <div class="hero-cover-wrapper">
                <div class="hero-bg-glow"></div>
                <article class="hero-cover">
                    <div class="hero-cover-image"
                        style="background-image: url('/images/neidan/image-high-qcebuc.webp'); background-size: cover; background-position: top center; height: 350px;">
                    </div>
                    <div class="hero-cover-body">
                        <span class="pill pill--pink">Artículo de portada</span>
                        <h2 class="hero-cover-title">"Ser hombre sin dejar de ser suave"</h2>
                        <p class="hero-cover-text">
                            Una crónica íntima sobre transicionar, la ansiedad de verse y la ternura
                            como forma de resistencia frente a las masculinidades violentas.
                        </p>
                        <div class="hero-cover-meta">
                            Por Neidan · 12 min de lectura · Edición 01 · Primavera
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <!-- nUEVA EMISION DE LA REVISTA (Estilo Banner) -->
        <section class="banner-highlight">
            <div class="banner-content">
                <span class="banner-eyebrow">
                    <span class="dot"></span>
                    ¡Nueva emisión!
                </span>
                <h2 class="banner-title">
                    Translucido<br>
                    Nuevos Hombres
                    <span>Edición #06</span>
                </h2>
                <a href="{{ asset('revistas/v6/6TA.pdf') }}" target="_blank" class="btn-primary" style="padding: 1.25rem 2.5rem; font-size: 1.1rem; text-decoration: none; display: inline-block;">
                    Leer Ahora
                </a>
                <a href="{{ asset('revistas/v6/6TA.pdf') }}" download class="btn-secondary" style="padding: 1.25rem 2.5rem; font-size: 1.1rem; text-decoration: none; display: inline-block;">
                    Descargar
                </a>
            </div>

            <div class="banner-poster-wrapper">
                <img src="{{ asset('revistas/v6/portada06.jpeg') }}" alt="Poster Caravana Pride" class="banner-poster">
            </div>
        </section>



        {{-- EMISIONES DE LA REVISTA --}}
{{-- EMISIONES DE LA REVISTA --}}

<section class="sections">

    <div class="section-heading-row">
        <h2 class="section-title">Ediciones Publicadas</h2>

        <a href="#" class="section-link">
            Ver archivo completo
        </a>
    </div>

    <div class="sections-grid">

        {{-- REVISTA 01 --}}
        <a href="{{ asset('revistas/1REV.pdf') }}"
            target="_blank"
            class="section-card"
            style="
                text-decoration:none;
                position:relative;
                overflow:hidden;
                border-radius:28px;
                min-height:420px;
                display:flex;
                align-items:flex-end;
                padding:0;
                background:
                    radial-gradient(circle at top left, rgba(255,255,255,.08), transparent 35%),
                    linear-gradient(135deg, #18181b 0%, #09090b 100%);
                border:1px solid rgba(255,255,255,.08);
                box-shadow:0 15px 40px rgba(0,0,0,.35);
                transition:.3s ease;
            ">

            <div style="
                position:absolute;
                inset:0;
                background:
                    linear-gradient(
                        to top,
                        rgba(0,0,0,.85),
                        rgba(0,0,0,.25)
                    );
            "></div>

            <div style="
                position:absolute;
                top:22px;
                left:22px;
                width:70px;
                height:70px;
                border-radius:20px;
                background:rgba(255,255,255,.06);
                backdrop-filter:blur(10px);
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:1.8rem;
                color:white;
                border:1px solid rgba(255,255,255,.08);
            ">
                📖
            </div>

            <div style="
                position:relative;
                z-index:2;
                padding:2rem;
                width:100%;
            ">

                <div style="
                    color:#a1a1aa;
                    font-size:.78rem;
                    letter-spacing:2px;
                    text-transform:uppercase;
                    margin-bottom:.8rem;
                ">
                    Edición #01
                </div>

                <div style="
                    color:white;
                    font-size:2rem;
                    font-weight:700;
                    line-height:1.1;
                    margin-bottom:1rem;
                ">
                    Primavera Renacimiento
                </div>

                <div style="
                    color:rgba(255,255,255,.72);
                    font-size:.95rem;
                    line-height:1.7;
                    margin-bottom:1.7rem;
                ">
                    Cuerpos suaves en un mundo duro.
                </div>

                <div style="
                    display:inline-flex;
                    align-items:center;
                    gap:.6rem;
                    background:white;
                    color:black;
                    padding:.85rem 1.2rem;
                    border-radius:14px;
                    font-size:.9rem;
                    font-weight:600;
                ">
                    Leer revista →
                </div>

            </div>
        </a>


        {{-- REVISTA 02 --}}
        <a href="{{ asset('revistas/2REV.pdf') }}"
            target="_blank"
            class="section-card"
            style="
                text-decoration:none;
                position:relative;
                overflow:hidden;
                border-radius:28px;
                min-height:420px;
                display:flex;
                align-items:flex-end;
                padding:0;
                background:
                    radial-gradient(circle at top right, rgba(96,165,250,.15), transparent 40%),
                    linear-gradient(135deg, #111827 0%, #030712 100%);
                border:1px solid rgba(255,255,255,.08);
                box-shadow:0 15px 40px rgba(0,0,0,.35);
            ">

            <div style="position:relative; z-index:2; padding:2rem; width:100%;">

                <div style="
                    width:70px;
                    height:70px;
                    border-radius:20px;
                    background:rgba(255,255,255,.06);
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    font-size:1.8rem;
                    margin-bottom:2rem;
                    border:1px solid rgba(255,255,255,.08);
                ">
                    🌤️
                </div>

                <div style="
                    color:#93c5fd;
                    font-size:.78rem;
                    letter-spacing:2px;
                    text-transform:uppercase;
                    margin-bottom:.8rem;
                ">
                    Edición #02
                </div>

                <div style="
                    color:white;
                    font-size:2rem;
                    font-weight:700;
                    line-height:1.1;
                    margin-bottom:1rem;
                ">
                    Verano de Transiciones
                </div>

                <div style="
                    color:rgba(255,255,255,.72);
                    font-size:.95rem;
                    line-height:1.7;
                    margin-bottom:1.7rem;
                ">
                    El derecho al sol y a la visibilidad.
                </div>

                <div style="
                    display:inline-flex;
                    align-items:center;
                    gap:.6rem;
                    background:#60a5fa;
                    color:white;
                    padding:.85rem 1.2rem;
                    border-radius:14px;
                    font-size:.9rem;
                    font-weight:600;
                ">
                    Abrir PDF →
                </div>

            </div>
        </a>


        {{-- REVISTA 03 --}}
        <a href="{{ asset('revistas/3REV.pdf') }}"
            target="_blank"
            class="section-card"
            style="
                text-decoration:none;
                position:relative;
                overflow:hidden;
                border-radius:28px;
                min-height:420px;
                display:flex;
                align-items:flex-end;
                padding:0;
                background:
                    radial-gradient(circle at bottom left, rgba(251,191,36,.12), transparent 35%),
                    linear-gradient(135deg, #1c1917 0%, #0c0a09 100%);
                border:1px solid rgba(255,255,255,.08);
                box-shadow:0 15px 40px rgba(0,0,0,.35);
            ">

            <div style="position:relative; z-index:2; padding:2rem; width:100%;">

                <div style="
                    width:70px;
                    height:70px;
                    border-radius:20px;
                    background:rgba(255,255,255,.06);
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    font-size:1.8rem;
                    margin-bottom:2rem;
                    border:1px solid rgba(255,255,255,.08);
                ">
                    🍂
                </div>

                <div style="
                    color:#facc15;
                    font-size:.78rem;
                    letter-spacing:2px;
                    text-transform:uppercase;
                    margin-bottom:.8rem;
                ">
                    Edición #03
                </div>

                <div style="
                    color:white;
                    font-size:2rem;
                    font-weight:700;
                    line-height:1.1;
                    margin-bottom:1rem;
                ">
                    Otoño de Cuidados
                </div>

                <div style="
                    color:rgba(255,255,255,.72);
                    font-size:.95rem;
                    line-height:1.7;
                    margin-bottom:1.7rem;
                ">
                    Tejiendo redes, salud hormonal y emocional.
                </div>

                <div style="
                    display:inline-flex;
                    align-items:center;
                    gap:.6rem;
                    background:#facc15;
                    color:black;
                    padding:.85rem 1.2rem;
                    border-radius:14px;
                    font-size:.9rem;
                    font-weight:600;
                ">
                    Leer edición →
                </div>

            </div>
        </a>


        {{-- REVISTA 04 --}}
        <a href="{{ asset('revistas/4REV.pdf') }}"
            target="_blank"
            class="section-card"
            style="
                text-decoration:none;
                position:relative;
                overflow:hidden;
                border-radius:28px;
                min-height:420px;
                display:flex;
                align-items:flex-end;
                padding:0;
                background:
                    radial-gradient(circle at top left, rgba(192,132,252,.15), transparent 35%),
                    linear-gradient(135deg, #172554 0%, #020617 100%);
                border:1px solid rgba(255,255,255,.08);
                box-shadow:0 15px 40px rgba(0,0,0,.35);
            ">

            <div style="position:relative; z-index:2; padding:2rem; width:100%;">

                <div style="
                    width:70px;
                    height:70px;
                    border-radius:20px;
                    background:rgba(255,255,255,.06);
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    font-size:1.8rem;
                    margin-bottom:2rem;
                    border:1px solid rgba(255,255,255,.08);
                ">
                    🌌
                </div>

                <div style="
                    color:#c084fc;
                    font-size:.78rem;
                    letter-spacing:2px;
                    text-transform:uppercase;
                    margin-bottom:.8rem;
                ">
                    Edición #04
                </div>

                <div style="
                    color:white;
                    font-size:2rem;
                    font-weight:700;
                    line-height:1.1;
                    margin-bottom:1rem;
                ">
                    Ecos de Medianoche
                </div>

                <div style="
                    color:rgba(255,255,255,.72);
                    font-size:.95rem;
                    line-height:1.7;
                    margin-bottom:1.7rem;
                ">
                    Historias íntimas entre luces y sombras.
                </div>

                <div style="
                    display:inline-flex;
                    align-items:center;
                    gap:.6rem;
                    background:#c084fc;
                    color:white;
                    padding:.85rem 1.2rem;
                    border-radius:14px;
                    font-size:.9rem;
                    font-weight:600;
                ">
                    Explorar →
                </div>

            </div>
        </a>


        {{-- REVISTA 05 --}}
        <a href="{{ asset('revistas/5REV.pdf') }}"
            target="_blank"
            class="section-card"
            style="
                text-decoration:none;
                position:relative;
                overflow:hidden;
                border-radius:28px;
                min-height:420px;
                display:flex;
                align-items:flex-end;
                padding:0;
                background:
                    radial-gradient(circle at top right, rgba(16,185,129,.15), transparent 35%),
                    linear-gradient(135deg, #052e2b 0%, #022c22 100%);
                border:1px solid rgba(255,255,255,.08);
                box-shadow:0 15px 40px rgba(0,0,0,.35);
            ">

            <div style="position:relative; z-index:2; padding:2rem; width:100%;">

                <div style="
                    width:70px;
                    height:70px;
                    border-radius:20px;
                    background:rgba(255,255,255,.06);
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    font-size:1.8rem;
                    margin-bottom:2rem;
                    border:1px solid rgba(255,255,255,.08);
                ">
                    🌿
                </div>

                <div style="
                    color:#34d399;
                    font-size:.78rem;
                    letter-spacing:2px;
                    text-transform:uppercase;
                    margin-bottom:.8rem;
                ">
                    Edición #05
                </div>

                <div style="
                    color:white;
                    font-size:2rem;
                    font-weight:700;
                    line-height:1.1;
                    margin-bottom:1rem;
                ">
                    Horizontes Vivos
                </div>

                <div style="
                    color:rgba(255,255,255,.72);
                    font-size:.95rem;
                    line-height:1.7;
                    margin-bottom:1.7rem;
                ">
                    Nuevas voces, identidades y futuros posibles.
                </div>

                <div style="
                    display:inline-flex;
                    align-items:center;
                    gap:.6rem;
                    background:#34d399;
                    color:black;
                    padding:.85rem 1.2rem;
                    border-radius:14px;
                    font-size:.9rem;
                    font-weight:600;
                ">
                    Ver revista →
                </div>

            </div>
        </a>

    </div>

</section>

        {{-- ARTÍCULOS + SIDEBAR --}}
        <section class="articles">

            <div>
                <div class="section-heading-row">
                    <h2 class="section-title">Artículos recientes</h2>
                    <a href="#" class="section-link">Ver todas</a>
                </div>

                <div class="articles-grid">
                    @forelse($recentPosts as $post)
                        <a href="{{ route('posts.show', $post) }}" class="article-card">
                            <div class="article-thumb"
                                style="background-image:url('{{ $post->image ? asset('storage/' . $post->image) : 'https://images.unsplash.com/photo-1542213493895-edf5b94f5a33?auto=format&fit=crop&w=900&q=80' }}');">
                            </div>
                            <div class="article-body">
                                <span class="pill pill--pink">{{ $post->category?->name ?? 'General' }}</span>
                                <h3 class="article-title">{{ $post->title }}</h3>
                                <p class="article-excerpt">
                                    {{ Str::limit($post->excerpt, 100) }}
                                </p>
                                <div class="article-meta">Por {{ $post->user?->name ?? 'Redacción' }} ·
                                    {{ $post->published_at?->diffForHumans() }}
                                </div>
                            </div>
                        </a>
                    @empty
                        <p style="color: var(--color-text-muted);">No hay artículos publicados aún.</p>
                    @endforelse
                </div>
            </div>

            <aside class="sidebar-block">
                <h3 class="sidebar-title">Edición actual · Primavera</h3>
                <p class="sidebar-item"><strong>Tema central:</strong> cuerpos suaves en un mundo duro</p>
                <p class="sidebar-item">• Dossier sobre salud mental transmasculina</p>
                <p class="sidebar-item">• Conversaciones con artistas y activistas</p>
                <p class="sidebar-item">• Fanzine descargable en PDF</p>
                <p class="sidebar-item">• Playlist colaborativa para leer la revista</p>
            </aside>

        </section>

        {{-- PRÓXIMOS ENCUENTROS (TEASER CALENDARIO) --}}
        <section class="events-teaser"
            style="background: var(--color-bg-alt); padding: 4rem 2rem; border-radius: 2rem; margin: 4rem 0;">
            <div class="section-heading-row" style="margin-bottom: 2rem;">
                <h2 class="section-title">Encuentros y espacios seguros</h2>
                <a href="{{ route('calendar') }}" class="section-link">Ver calendario completo</a>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                <div class="event-card"
                    style="background: var(--color-bg); padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--color-border); transition: transform 0.2s;">
                    <span class="pill pill--pink" style="margin-bottom: 1rem; display: inline-block;">Taller Virtual</span>
                    <h3 class="article-title" style="margin-bottom: 0.5rem; font-size: 1.25rem;">Cuidado vocal y transición
                    </h3>
                    <div class="article-meta" style="color: var(--color-text-muted);">
                        15 de Octubre · 18:00 hrs
                    </div>
                </div>
                <div class="event-card"
                    style="background: var(--color-bg); padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--color-border); transition: transform 0.2s;">
                    <span class="pill pill--pink" style="margin-bottom: 1rem; display: inline-block;">Presencial</span>
                    <h3 class="article-title" style="margin-bottom: 0.5rem; font-size: 1.25rem;">Círculo: Masculinidades
                        disidentes</h3>
                    <div class="article-meta" style="color: var(--color-text-muted);">
                        28 de Octubre · 16:00 hrs
                    </div>
                </div>
            </div>
        </section>

        {{-- BANNER PRIDE / BOLETOS --}}
        <section class="banner-highlight">
            <div class="banner-content">
                <span class="banner-eyebrow">
                    <span class="dot"></span>
                    ¡Marcha con Nosotros!
                </span>
                <h2 class="banner-title">
                    Asegura tu lugar en la<br>
                    <span>Caravana Translúcido</span>
                </h2>
                <p class="banner-text">
                    Vive el <strong>Día del Pride</strong> rodeado de comunidad, seguridad y orgullo. Nuestro cupo es
                    limitado para garantizar un espacio cuidado y de resistencia para masculinidades trans.
                </p>
                <button class="btn-primary" style="padding: 1.25rem 2.5rem; font-size: 1.1rem;">
                    Comprar Boleto Ahora
                </button>
            </div>

            <div class="banner-poster-wrapper">
                <img src="{{ asset('images/marca/poster_new.jpeg') }}" alt="Poster Caravana Pride"
                    class="banner-poster">
            </div>
        </section>

        {{-- NEWSLETTER / COMUNIDAD --}}
        <section class="newsletter">
            <div>
                <h2 class="newsletter-title">Sigue la conversación fuera de la pantalla</h2>
                <p class="newsletter-text">
                    Recibe en tu correo las nuevas ediciones, convocatorias abiertas, talleres
                    y pequeñas cartas editoriales. Sin spam, sin marcas, solo comunidad translúcida.
                </p>
            </div>
            <div class="newsletter-form">
                <input class="newsletter-input" type="email" placeholder="Tu correo electrónico">
                <button class="newsletter-btn">Quiero suscribirme</button>
                <p class="newsletter-note">
                    Puedes darte de baja cuando quieras. Cuidamos tus datos con el mismo cuidado
                    con el que editamos cada texto.
                </p>
            </div>
        </section>

    </div>
@endsection