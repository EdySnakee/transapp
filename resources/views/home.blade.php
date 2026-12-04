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
        @php
            $editions = [
                [
                    'number' => 'Edición #01',
                    'date' => 'Dic 2024',
                    'title' => 'La esencia será siempre la misma',
                    'cover' => 'images/revistas/portada-01.jpg',
                    'pdf' => 'revistas/1REV.pdf',
                ],
                [
                    'number' => 'Edición #02',
                    'date' => 'Feb 2025',
                    'title' => 'Amor y Amistad',
                    'cover' => 'images/revistas/portada-02.jpg',
                    'pdf' => 'revistas/2REV.pdf',
                ],
                [
                    'number' => 'Edición #03',
                    'date' => 'Mar 2025',
                    'title' => 'Nueva Masculinidad Trans',
                    'cover' => 'images/revistas/portada-03.jpg',
                    'pdf' => 'revistas/3REV.pdf',
                ],
                [
                    'number' => 'Edición #04',
                    'date' => 'Jun 2025',
                    'title' => 'Mujeres y hombres trans juntos',
                    'cover' => 'images/revistas/portada-04.jpg',
                    'pdf' => 'revistas/4REV.pdf',
                ],
                [
                    'number' => 'Edición #05',
                    'date' => 'Dic 2025',
                    'title' => '1 Año · Nuevos Hombres',
                    'cover' => 'images/revistas/portada-05.jpg',
                    'pdf' => 'revistas/5REV.pdf',
                ],
                [
                    'number' => 'Edición #06',
                    'date' => 'Jun 2026',
                    'title' => 'Edición Mundial 2026',
                    'cover' => 'images/revistas/portada-06.jpg',
                    'pdf' => 'revistas/v6/6TA.pdf',
                ],
            ];
        @endphp

        <section class="sections">
            <div class="section-heading-row">
                <h2 class="section-title">Ediciones Publicadas</h2>
                <a href="{{ asset('revistas/v6/6TA.pdf') }}" target="_blank" rel="noopener" class="section-link">
                    Leer última edición
                </a>
            </div>

            <div class="editions-grid">
                @foreach ($editions as $edition)
                    <a href="{{ asset($edition['pdf']) }}" target="_blank" rel="noopener" class="edition-card">
                        <div class="edition-cover-wrap">
                            <img src="{{ asset($edition['cover']) }}"
                                alt="Portada Translúcido {{ $edition['number'] }} — {{ $edition['title'] }}"
                                class="edition-cover" loading="lazy">
                        </div>
                        <div class="edition-meta">
                            <div class="edition-meta-top">
                                <span class="edition-number">{{ $edition['number'] }}</span>
                                <span class="edition-date">{{ $edition['date'] }}</span>
                            </div>
                            <span class="edition-cta">Leer PDF →</span>
                        </div>
                    </a>
                @endforeach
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