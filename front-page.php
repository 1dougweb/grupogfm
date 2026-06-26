<?php get_header(); ?>

<!-- =========================================================
     HERO SECTION (FULL-BLEED BACKGROUND)
     ========================================================= -->
<section
    class="afirma-hero relative min-h-screen flex items-center overflow-hidden text-white"
    aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_hero_section', 'Seção principal — Comunicação Visual' ) ); ?>"
>

    <!-- Background Slideshow (decorative, described by h1) -->
    <?php
    $hero_bg     = get_theme_mod( 'afirma_hero_bg_image', '' );
    $hero_bg_url = $hero_bg ? esc_url( $hero_bg ) : esc_url( get_template_directory_uri() . '/assets/hero-banner.webp' );

    // Coleta imagens adicionais do repeater
    $hero_slides = array( $hero_bg_url ); // começa com a imagem principal
    for ( $i = 1; $i <= 5; $i++ ) {
        $extra = get_theme_mod( "afirma_hero_slide_{$i}", '' );
        if ( $extra ) {
            $hero_slides[] = esc_url( $extra );
        }
    }
    $hero_slide_interval = absint( get_theme_mod( 'afirma_hero_slide_interval', 5000 ) );
    $hero_slide_interval = max( 2000, $hero_slide_interval ); // mínimo 2s
    ?>
    <div class="absolute inset-0 z-0 hero-slideshow" aria-hidden="true" data-interval="<?php echo $hero_slide_interval; ?>">
        <?php foreach ( $hero_slides as $idx => $slide_url ) : ?>
        <div class="hero-slide<?php echo $idx === 0 ? ' is-active' : ''; ?>">
            <img
                src="<?php echo $slide_url; ?>"
                alt=""
                role="presentation"
                class="w-full h-full object-cover object-center"
                width="1920" height="1080"
                <?php echo $idx === 0 ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"'; ?>
                decoding="async"
            >
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Decorative overlays -->
    <div class="absolute inset-0 z-[1]" aria-hidden="true" style="background: linear-gradient(105deg, rgba(0,0,0,0.90) 0%, rgba(0,0,0,0.72) 45%, rgba(0,0,0,0.35) 75%, rgba(0,0,0,0.15) 100%);"></div>
    <div class="absolute inset-0 z-[2]" aria-hidden="true" style="background: linear-gradient(to top, rgba(0,0,0,0.80) 0%, transparent 50%);"></div>
    <div class="absolute pointer-events-none z-[3]" aria-hidden="true" style="top:-100px; left:-100px; width:580px; height:580px; background: radial-gradient(circle at 18% 18%, rgba(170,55,0,0.60) 0%, rgba(120,35,0,0.28) 40%, transparent 68%); border-radius:50%;"></div>
    <div class="absolute inset-0 pointer-events-none z-[4]" aria-hidden="true" style="opacity:0.14; background-image: radial-gradient(circle at 1.5px 1.5px, white 1px, transparent 0); background-size: 36px 36px;"></div>
    <div class="absolute bottom-0 left-0 right-0 h-1 z-[5]" aria-hidden="true" style="background: linear-gradient(90deg, transparent, #F05C36 30%, #F05C36 70%, transparent);"></div>

    <!-- Content -->
    <div class="container mx-auto px-6 md:px-12 relative z-10 py-28 md:py-36">

        <!-- Badge -->
        <div class="mb-8 hero-tag" style="opacity:0; transform: translateY(20px);">
            <span
                class="inline-flex items-center gap-2 px-5 py-2 rounded-full border text-xs font-black uppercase tracking-widest"
                style="background: rgba(248,110,8,0.15); border-color: rgba(248,110,8,0.35); color: #F05C36;"
                aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_hero_badge', 'Área de atuação: Comunicação Visual' ) ); ?>"
            >
                <span class="w-2 h-2 rounded-full bg-brand-orange animate-pulse inline-block" aria-hidden="true"></span>
                <?php echo esc_html( get_theme_mod( 'afirma_hero_badge', 'COMUNICAÇÃO VISUAL' ) ); ?>
            </span>
        </div>

        <!-- Headline -->
        <h1 class="afirma-hero__title font-black uppercase leading-[0.82] tracking-tighte hero-title" style="font-size: clamp(1rem, 8vw, 7rem); opacity:0;">
            <span class="block text-white"><?php echo esc_html( get_theme_mod( 'afirma_hero_line1', 'VISUAL' ) ); ?></span>
            <span class="block" style="color:#F05C36; text-shadow: 0 0 80px rgba(248,110,8,0.40);"><?php echo esc_html( get_theme_mod( 'afirma_hero_line2', 'ABSURDO.' ) ); ?></span>
        </h1>

        <!-- Description + CTAs -->
        <div class="flex flex-col gap-8 items-start hero-cta" style="opacity:0; transform: translateY(20px);">

            <!-- Desc + buttons -->
            <div class="max-w-lg">
                <p class="text-base md:text-lg leading-relaxed mb-10" style="color: rgba(255,255,255,0.70);">
                    <span class="text-white font-bold"><?php echo esc_html( get_theme_mod( 'afirma_hero_subtitle_bold', 'Transformar negócios exige ousadia.' ) ); ?></span><br>
                    <?php echo esc_html( get_theme_mod( 'afirma_hero_subtitle', 'Projetamos fachadas que não apenas sinalizam — elas dominam a atenção e impõem autoridade imediata.' ) ); ?>
                </p>
                <div class="flex flex-wrap gap-4" role="group" aria-label="Ações principais">
                    <a
                        href="/orcamento"
                        class="hero-btn-primary inline-flex items-center gap-3 px-10 py-5 rounded-md font-black uppercase tracking-widest text-sm bg-brand-orange text-white hover:bg-white hover:text-brand-black transition-all duration-300 shadow-[0_8px_40px_rgbargb(248, 110, 8,0.4)] hover:shadow-[0_8px_40px_rgba(255,255,255,0.2)]"
                        aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_hero_cta_primary', 'Solicitar orçamento de comunicação visual' ) ); ?>"
                    >
                        <?php echo esc_html( get_theme_mod( 'afirma_hero_cta_primary', 'Solicitar Orçamento' ) ); ?>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Social proof + stat -->
            <div class="flex flex-col gap-6 items-start" aria-label="Prova social e estatísticas">
                <!-- Avatars -->
                <div class="flex items-center gap-4">
                    <div class="hero-avatars" aria-hidden="true">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/user-1.webp" class="hero-avatar" alt="" role="presentation" width="44" height="44" loading="lazy">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/user-2.webp" class="hero-avatar" alt="" role="presentation" width="44" height="44" loading="lazy">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/user-3.webp" class="hero-avatar" alt="" role="presentation" width="44" height="44" loading="lazy">
                        <div class="hero-avatar hero-avatar-count">+200</div>
                    </div>
                    <div>
                        <p class="text-xs font-black uppercase tracking-widest text-white leading-tight"><?php echo esc_html( get_theme_mod( 'afirma_hero_social_label', 'Empresas confiando' ) ); ?></p>
                        <p class="text-[11px] text-gray-400 mt-0.5"><?php echo esc_html( get_theme_mod( 'afirma_hero_social_sublabel', 'em nossas fachadas' ) ); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<style>
    /* ── Hero Slideshow ── */
    .hero-slideshow { position: absolute; inset: 0; overflow: hidden; }

    /* Estado padrão: invisível + desfocado (posição de repouso fora de cena) */
    .hero-slide {
        position: absolute; inset: 0;
        opacity: 0;
        filter: blur(18px);
        transform: scale(1.04);
        transition:
            opacity  1.5s cubic-bezier(0.4, 0, 0.2, 1),
            filter   1.5s cubic-bezier(0.4, 0, 0.2, 1),
            transform 1.5s cubic-bezier(0.4, 0, 0.2, 1);
        will-change: opacity, filter, transform;
    }
    /* Slide ativo: aparece nítido e com leve zoom-out */
    .hero-slide.is-active {
        opacity: 1;
        filter: blur(0px);
        transform: scale(1);
    }
    /* Slide saindo: fica desfocado enquanto desaparece */
    .hero-slide.is-leaving {
        opacity: 0;
        filter: blur(18px);
        transform: scale(1.04);
    }
    .hero-slide img { width: 100%; height: 100%; object-fit: cover; object-position: center; display: block; }

    .hero-avatars { display: flex; align-items: center; }
    .hero-avatar { width:44px; height:44px; border-radius:50%; object-fit:cover; border:2.5px solid rgba(8,8,8,0.85); margin-left:-14px; position:relative; flex-shrink:0; }
    .hero-avatars .hero-avatar:first-child { margin-left:0; z-index:4; }
    .hero-avatars .hero-avatar:nth-child(2) { z-index:3; }
    .hero-avatars .hero-avatar:nth-child(3) { z-index:2; }
    .hero-avatar-count { z-index:1; background:#F05C36; display:flex; align-items:center; justify-content:center; font-size:10px; font-weight:900; color:#fff; }
    @keyframes hero-fade-up { to { opacity:1; transform:translateY(0); } }
    .hero-tag   { animation: hero-fade-up 0.7s ease forwards 0.2s; }
    .hero-title { animation: hero-fade-up 0.8s ease forwards 0.45s; }
    .hero-sep   { animation: hero-fade-up 0.7s ease forwards 0.65s; }
    .hero-cta   { animation: hero-fade-up 0.7s ease forwards 0.85s; }
    .hero-scroll { animation: hero-fade-up 0.6s ease forwards 1.4s; }
    @keyframes glow-pulse {
        0%, 100% { box-shadow: 0 8px 40px rgbargb(248, 110, 8,0.4); }
        50%       { box-shadow: 0 8px 60px rgba(248,110,8,0.7); }
    }
    .hero-btn-primary { animation: glow-pulse 2.5s ease-in-out infinite 1.5s; }
    /* Focus visible para acessibilidade de teclado */
    a:focus-visible, button:focus-visible, input:focus-visible {
        outline: 3px solid #F05C36 !important;
        outline-offset: 3px !important;
    }
</style>
<script>
(function () {
    'use strict';
    document.addEventListener('DOMContentLoaded', function () {
        var ss = document.querySelector('.hero-slideshow');
        if (!ss) return;
        var slides = ss.querySelectorAll('.hero-slide');
        if (slides.length < 2) return;
        var interval = parseInt(ss.dataset.interval, 10) || 5000;
        var current  = 0;
        var TRANSITION_MS = 1500; // deve coincidir com o CSS (1.5s)

        setInterval(function () {
            var leaving = slides[current];

            // 1. Marca o slide saindo com is-leaving (blur + fade out)
            leaving.classList.remove('is-active');
            leaving.classList.add('is-leaving');

            // 2. Avança para o próximo
            current = (current + 1) % slides.length;
            slides[current].classList.add('is-active'); // entra nítido (blur → nítido)

            // 3. Remove is-leaving após a transição terminar
            setTimeout(function () {
                leaving.classList.remove('is-leaving');
            }, TRANSITION_MS);
        }, interval);
    });
}());
</script>

<!-- =========================================================
     CLIENTS SLIDER (SOCIAL PROOF)
     ========================================================= -->
<?php if ( get_theme_mod( 'afirma_show_clients', true ) ) : ?>
<?php
$clients = array();
for ($i = 1; $i <= 15; $i++) {
    $logo = get_theme_mod("afirma_client_logo_$i");
    if ($logo) $clients[] = $logo;
}
if (!empty($clients)) :
?>
<section
    class="py-20 bg-white border-b border-gray-100"
    aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_clients_section', 'Nossos parceiros e clientes' ) ); ?>"
>
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-3 w-fit">
                <span class="text-brand-orange font-black tracking-[0.3em] text-[10px] block mb-4 text-center lg:text-left" aria-hidden="true">// PARCEIROS</span>
                <?php
                $clients_title = get_theme_mod( 'afirma_clients_title', 'Marcas que estão evoluindo conosco.' );
                $clients_title_words = explode( ' ', trim( $clients_title ) );
                $clients_last_word = array_pop( $clients_title_words );
                ?>
                <h2 class="text-2xl font-black uppercase tracking-tighter leading-tight text-gray-400 text-center lg:text-left">
                    <?php echo esc_html( implode( ' ', $clients_title_words ) ); ?> <br class="hidden lg:block"> <span class="text-brand-black"><?php echo esc_html( $clients_last_word ); ?></span>
                </h2>
            </div>

            <!-- Slider automático (decorativo) -->
            <div class="lg:col-span-9 relative overflow-hidden" aria-hidden="true" role="presentation">
                <div class="absolute inset-y-0 left-0 w-12 md:w-20 bg-gradient-to-r from-white to-transparent z-10 pointer-events-none"></div>
                <div class="absolute inset-y-0 right-0 w-12 md:w-20 bg-gradient-to-l from-white to-transparent z-10 pointer-events-none"></div>
                <div class="flex whitespace-nowrap animate-scroll-logos">
                    <div class="flex items-center gap-12 md:gap-24 px-12">
                        <?php foreach ($clients as $logo) : ?>
                            <img src="<?php echo esc_url($logo); ?>" alt=""<?php echo afirma_img_attr_string( true ); ?> class="h-10 md:h-16 w-auto grayscale opacity-40 hover:grayscale-0 hover:opacity-100 transition-all duration-500">
                        <?php endforeach; ?>
                    </div>
                    <div class="flex items-center gap-12 md:gap-24 px-12">
                        <?php foreach ($clients as $logo) : ?>
                            <img src="<?php echo esc_url($logo); ?>" alt=""<?php echo afirma_img_attr_string( true ); ?> class="h-10 md:h-16 w-auto grayscale opacity-40 hover:grayscale-0 hover:opacity-100 transition-all duration-500">
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    @keyframes scroll-logos { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
    .animate-scroll-logos { display:flex; width:max-content; animation: scroll-logos 40s linear infinite; }
    .animate-scroll-logos:hover { animation-play-state: paused; }
</style>
<?php endif; ?>
<?php endif; // afirma_show_clients ?>

<!-- =========================================================
     SERVIÇOS — "O QUE DOMINAMOS" (BENTO GRID)
     ========================================================= -->
<?php if ( get_theme_mod( 'afirma_show_servicos', true ) ) : ?>
<?php
function afirma_bento_img( $n, $fallback_file ) {
    $custom = get_theme_mod( "afirma_bento_img_{$n}", '' );
    return $custom ? esc_url( $custom ) : esc_url( get_template_directory_uri() . '/assets/' . $fallback_file );
}
// Pré-busca aria-label do bento link
$a11y_bento_link = get_theme_mod( 'afirma_a11y_bento_link', 'Ver galeria de projetos de Fachadas em ACM' );
?>
<section
    id="servicos"
    class="py-20 md:py-32 bg-white"
    aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_servicos_section', 'Nossos serviços de comunicação visual' ) ); ?>"
>
    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between md:items-end mb-16 md:mb-24 reveal">
            <h2 class="text-5xl md:text-8xl lg:text-9xl font-black uppercase leading-[0.9] md:leading-[0.8] tracking-tighter">
                <?php
                $servicos_title = get_theme_mod( 'afirma_servicos_title', 'O QUE DOMINAMOS.' );
                $title_parts = explode( ' ', trim( $servicos_title ) );
                $last_word = array_pop( $title_parts );
                echo esc_html( implode( ' ', $title_parts ) ) . ' <br> <span class="text-brand-orange">' . esc_html( $last_word ) . '</span>';
                ?>
            </h2>
            <p class="text-lg md:text-xl text-gray-500 max-w-sm mt-6 md:mt-0 leading-tight">
                <?php echo esc_html( get_theme_mod( 'afirma_servicos_subtitle', 'Tecnologia de ponta e materiais premium para resultados imbatíveis.' ) ); ?>
            </p>
        </div>

        <!-- Bento Grid -->
        <div class="bento-grid" role="list" aria-label="Serviços oferecidos">

            <!-- Card 1: ACM (Featured) -->
            <div class="bento-grid__acm rounded-2xl overflow-hidden relative group reveal-left shadow-lg hover:shadow-2xl transition-shadow duration-500" role="listitem">
                <img src="<?php echo afirma_bento_img( 1, 'hero-acm.webp' ); ?>"
                     alt="<?php echo esc_attr( get_theme_mod( 'afirma_bento_title_1', 'Fachadas em ACM' ) ); ?> — exemplo de projeto"
                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000"
                     width="1200" height="675" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-black via-brand-black/40 to-transparent opacity-90 md:opacity-80 group-hover:opacity-70 transition-opacity duration-500" aria-hidden="true"></div>
                <div class="absolute bottom-6 left-6 md:bottom-10 md:left-10 text-white z-10">
                    <?php $badge1 = get_theme_mod( 'afirma_bento_badge_1', 'Best Seller' ); if ( $badge1 ) : ?>
                    <span class="bg-brand-orange px-3 py-1 text-[10px] font-bold uppercase tracking-widest mb-4 inline-block rounded-sm"><?php echo esc_html( $badge1 ); ?></span>
                    <?php endif; ?>
                    <h3 class="text-3xl md:text-5xl font-black uppercase tracking-tighter mb-4 leading-none">
                        <?php echo esc_html( get_theme_mod( 'afirma_bento_title_1', 'Fachadas em ACM' ) ); ?>
                    </h3>
                    <p class="max-w-md text-gray-300 mb-6 text-sm md:text-base leading-tight md:leading-normal">
                        <?php echo esc_html( get_theme_mod( 'afirma_bento_desc_1', 'Revestimento termoacústico com design arquitetônico e durabilidade extrema para indústrias e comércios.' ) ); ?>
                    </p>
                    <a
                        href="/portfolio"
                        class="inline-flex items-center gap-2 font-bold uppercase text-[10px] md:text-xs tracking-[0.2em] group-hover:text-brand-orange transition-colors"
                        aria-label="<?php echo esc_attr( $a11y_bento_link ); ?>"
                    >Ver Galeria <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg></a>
                </div>
            </div>

            <!-- Card 2: Letra Caixa 3D -->
            <div class="bento-grid__letra relative rounded-2xl overflow-hidden group reveal-right reveal-delay-100 shadow-md hover:shadow-xl transition-shadow duration-500" role="listitem">
                <img src="<?php echo afirma_bento_img( 2, 'detail-letters.webp' ); ?>"
                     alt="<?php echo esc_attr( get_theme_mod( 'afirma_bento_title_2', 'Letra Caixa 3D' ) ); ?> — exemplo de projeto"
                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 group-hover:brightness-110 transition-all duration-700"
                     width="600" height="450" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-black via-brand-black/20 to-transparent opacity-90 md:opacity-80 group-hover:opacity-60 transition-opacity" aria-hidden="true"></div>
                <div class="relative z-10 p-6 md:p-10 h-full flex flex-col justify-end text-white">
                    <h3 class="text-2xl md:text-3xl font-black uppercase tracking-tighter mb-2 leading-none">
                        <?php echo nl2br( esc_html( get_theme_mod( 'afirma_bento_title_2', "Letra \n Caixa 3D" ) ) ); ?>
                    </h3>
                    <p class="text-gray-300 text-[13px] md:text-sm font-medium leading-tight">
                        <?php echo esc_html( get_theme_mod( 'afirma_bento_desc_2', 'Letreiros em Inox, Acrílico e PVC com iluminação LED de alta performance.' ) ); ?>
                    </p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bento-grid__adesivos relative rounded-2xl overflow-hidden group reveal reveal-delay-200 shadow-md hover:shadow-xl transition-shadow duration-500" role="listitem">
                <img src="<?php echo afirma_bento_img( 3, 'printer-action.webp' ); ?>"
                     alt="<?php echo esc_attr( get_theme_mod( 'afirma_bento_title_3', 'Adesivos & Impressão' ) ); ?> — exemplo de projeto"
                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 group-hover:brightness-110 transition-all duration-700"
                     width="600" height="450" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-black via-brand-black/20 to-transparent opacity-90 md:opacity-80 group-hover:opacity-60 transition-opacity" aria-hidden="true"></div>
                <div class="relative z-10 p-6 md:p-10 h-full flex flex-col justify-end text-white">
                    <h3 class="text-2xl md:text-3xl font-black uppercase tracking-tighter mb-2 leading-none">
                        <?php echo esc_html( get_theme_mod( 'afirma_bento_title_3', 'Adesivos & Impressão' ) ); ?>
                    </h3>
                    <p class="text-gray-300 text-[13px] md:text-sm font-medium leading-tight">
                        <?php echo esc_html( get_theme_mod( 'afirma_bento_desc_3', 'Resolução fotográfica para vitrines, frotas e decoração interna.' ) ); ?>
                    </p>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="bento-grid__sinal relative rounded-2xl overflow-hidden group reveal-right reveal-delay-200 shadow-md hover:shadow-xl transition-shadow duration-500" role="listitem">
                <img src="<?php echo afirma_bento_img( 4, 'sinalizacao-interna.webp' ); ?>"
                     alt="<?php echo esc_attr( get_theme_mod( 'afirma_bento_title_4', 'Sinalização Interna' ) ); ?> — exemplo de projeto"
                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 group-hover:brightness-110 transition-all duration-700"
                     width="600" height="450" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-black via-brand-black/20 to-transparent opacity-90 md:opacity-80 group-hover:opacity-60 transition-opacity" aria-hidden="true"></div>
                <div class="relative z-10 p-6 md:p-10 h-full flex flex-col justify-end text-white">
                    <h3 class="text-2xl md:text-3xl font-black uppercase tracking-tighter mb-2 leading-none">
                        <?php echo esc_html( get_theme_mod( 'afirma_bento_title_4', 'Sinalização Interna' ) ); ?>
                    </h3>
                    <p class="text-gray-300 text-[13px] md:text-sm font-medium leading-tight">
                        <?php echo esc_html( get_theme_mod( 'afirma_bento_desc_4', 'Placas de identificação, diretórios e sinalização de segurança normativa.' ) ); ?>
                    </p>
                </div>
            </div>

            <!-- Card 5: Projetos Especiais -->
            <div class="bento-grid__projetos relative rounded-2xl overflow-hidden group shadow-md hover:shadow-xl transition-shadow duration-500" role="listitem">
                <img src="<?php echo afirma_bento_img( 5, 'about-brainstorming-1.webp' ); ?>"
                     alt="<?php echo esc_attr( get_theme_mod( 'afirma_bento_title_5', 'Projetos Especiais' ) ); ?> — exemplo de projeto"
                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 group-hover:brightness-110 transition-all duration-700"
                     width="600" height="450" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-black via-brand-black/20 to-transparent opacity-90 md:opacity-80 group-hover:opacity-60 transition-opacity" aria-hidden="true"></div>
                <div class="relative z-10 p-6 md:p-10 h-full flex flex-col justify-end text-white">
                    <h3 class="text-2xl md:text-3xl font-black uppercase tracking-tighter mb-2 leading-none">
                        <?php echo esc_html( get_theme_mod( 'afirma_bento_title_5', 'Projetos Especiais' ) ); ?>
                    </h3>
                    <p class="text-gray-300 text-[13px] md:text-sm font-medium leading-tight">
                        <?php echo esc_html( get_theme_mod( 'afirma_bento_desc_5', 'Engenharia visual e fabricação sob medida para projetos de alta complexidade.' ) ); ?>
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>
<?php endif; // afirma_show_servicos ?>

<!-- =========================================================
     PROCESS SECTION (STEP BY STEP)
     ========================================================= -->
<?php if ( get_theme_mod( 'afirma_show_process', true ) ) : ?>
<section
    id="processos"
    class="py-20 md:py-32 bg-brand-gray overflow-hidden"
    aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_process_section', 'Nossa metodologia de trabalho' ) ); ?>"
>
    <div class="container mx-auto px-6">
        <div class="max-w-3xl mb-16 md:mb-24 reveal">
            <span class="text-brand-orange font-black uppercase tracking-[0.4em] text-[10px] mb-6 block" aria-hidden="true">Metodologia AFIRMA</span>
            <h2 class="text-4xl md:text-7xl lg:text-8xl font-black uppercase tracking-tighter leading-[0.9] md:leading-[0.85] mb-8">DA IDEIA À <br> <span class="text-brand-orange">INSTALAÇÃO.</span></h2>
            <p class="text-gray-500 text-lg md:text-xl leading-tight">Nosso processo garante que a ousadia seja traduzida em precisão milimétrica em cada etapa do projeto.</p>
        </div>
        
        <ol class="flex flex-col md:flex-row items-center md:items-start gap-8 relative list-none" aria-label="Etapas do processo">
            <!-- Step 1 -->
            <li class="flex-1 bg-white p-12 rounded-md shadow-sm relative z-10 reveal reveal-delay-100">
                <div class="absolute top-8 right-12 opacity-20" aria-hidden="true">
                    <svg width="58" height="80" viewBox="0 0 34 52" fill="none"><path d="M33.6328 51.0303H0V42.1436H10.7324V15.2441H0V6.93848C1.57227 6.93848 3.13314 6.83594 4.68262 6.63086C6.2321 6.42578 7.47396 6.09538 8.4082 5.63965C9.50195 5.09277 10.3451 4.36361 10.9375 3.45215C11.5527 2.5179 11.9059 1.36719 11.9971 0H23.1396V42.1436H33.6328V51.0303Z" fill="#a7a7a7"/></svg>
                </div>
                <h3 class="text-2xl font-black uppercase mb-6 relative">Análise de <br>Fachada</h3>
                <p class="text-gray-500 text-sm mb-8">Visita técnica para medição a laser e avaliação estrutural do local.</p>
                <div class="w-12 h-1 bg-brand-orange" aria-hidden="true"></div>
            </li>
            <li class="hidden md:flex items-center pt-24 reveal reveal-delay-200" aria-hidden="true">
                <svg class="w-12 h-12 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </li>
            <!-- Step 2 -->
            <li class="flex-1 bg-white p-12 rounded-md shadow-sm relative z-10 reveal reveal-delay-200">
                <div class="absolute top-8 right-12 opacity-20" aria-hidden="true">
                    <svg width="58" height="80" viewBox="0 0 58 80" fill="none"><path d="M58 80H0V67.1937C4.91286 63.3289 9.31322 59.675 13.2011 56.2319C17.1243 52.7888 20.5704 49.5213 23.5393 46.4295C27.3918 42.3891 30.184 38.8406 31.9159 35.7839C33.6478 32.7273 34.5137 29.5828 34.5137 26.3505C34.5137 22.6965 33.418 19.9034 31.2267 17.971C29.0353 16.0035 25.9781 15.0198 22.0548 15.0198C20.0402 15.0198 18.1316 15.2657 16.3291 15.7576C14.5619 16.2495 12.7593 16.8819 10.9214 17.6548C9.11883 18.4629 7.58135 19.2885 6.30896 20.1318C5.03656 20.975 4.08227 21.6074 3.44607 22.029H1.90859V4.90119C4.13528 3.84717 7.6167 2.77558 12.3528 1.68643C17.089 0.562143 21.6484 0 26.0311 0C35.3973 0 42.4839 2.0729 47.2907 6.21871C52.1328 10.3645 54.5539 16.1968 54.5539 23.7154C54.5539 28.3531 53.4583 32.9029 51.2669 37.365C49.0756 41.7918 45.4351 46.5525 40.3455 51.6469C37.1645 54.7738 34.0719 57.567 31.0676 60.0264C28.0634 62.4506 25.8897 64.1722 24.5466 65.191H58V80Z" fill="#A7A7A7"/></svg>
                </div>
                <h3 class="text-2xl font-black uppercase mb-6 relative">Engenharia <br>&amp; 3D</h3>
                <p class="text-gray-500 text-sm mb-8">Criação do projeto executivo e visualização 3D realista para aprovação.</p>
                <div class="w-12 h-1 bg-brand-orange" aria-hidden="true"></div>
            </li>
            <li class="hidden md:flex items-center pt-24 reveal reveal-delay-300" aria-hidden="true">
                <svg class="w-12 h-12 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </li>
            <!-- Step 3 -->
            <li class="flex-1 bg-white p-12 rounded-md shadow-sm relative z-10 reveal reveal-delay-300">
                <div class="absolute top-8 right-12 opacity-20" aria-hidden="true">
                    <svg width="58" height="81" viewBox="0 0 58 81" fill="none"><path d="M58 55.8279C58 59.6228 57.2827 63.087 55.848 66.2205C54.4483 69.354 52.3837 72.0174 49.6543 74.2108C46.8899 76.4043 43.6356 78.0928 39.8914 79.2766C36.1822 80.4255 31.6507 81 26.2968 81C20.2081 81 14.9768 80.4952 10.6027 79.4855C6.26365 78.4758 2.72941 77.3443 0 76.0909V59.2224H1.88959C4.75897 61.0329 8.11825 62.5996 11.9674 63.9226C15.8516 65.2456 19.3858 65.9072 22.5701 65.9072C24.4597 65.9072 26.5068 65.7505 28.7113 65.4371C30.9508 65.089 32.8229 64.3578 34.3276 63.2437C35.5173 62.3733 36.4621 61.3114 37.162 60.058C37.8968 58.7698 38.2643 56.9594 38.2643 54.6267C38.2643 52.3288 37.7569 50.5706 36.7421 49.352C35.7273 48.0986 34.3801 47.1934 32.7005 46.6364C31.0208 46.0445 29.0087 45.7137 26.6643 45.6441C24.3198 45.5745 22.2552 45.5397 20.4706 45.5397H17.1113V31.8569H20.2081C22.5876 31.8569 24.7747 31.7524 26.7692 31.5435C28.7638 31.3346 30.4609 30.9168 31.8606 30.2901C33.2603 29.6286 34.3451 28.706 35.1149 27.5222C35.9198 26.3385 36.3222 24.7369 36.3222 22.7176C36.3222 21.1509 35.9548 19.8801 35.2199 18.9052C34.4851 17.8956 33.5753 17.1122 32.4905 16.5551C31.2308 15.9284 29.7611 15.5106 28.0814 15.3017C26.4018 15.0928 24.9671 14.9884 23.7774 14.9884C21.8528 14.9884 19.8932 15.2147 17.8986 15.6673C15.9041 16.1199 13.962 16.6944 12.0724 17.3907C10.6027 17.9478 9.06305 18.6789 7.45339 19.5841C5.84374 20.4545 4.654 21.1161 3.88416 21.5687H2.25701V4.90909C4.95143 3.76015 8.57315 2.66344 13.1222 1.61896C17.7062 0.539652 22.3777 0 27.1367 0C31.7906 0 35.8148 0.400387 39.2091 1.20116C42.6383 2.00193 45.5602 3.16828 47.9747 4.70019C50.6341 6.33656 52.6287 8.42553 53.9584 10.9671C55.2881 13.4739 55.9529 16.3114 55.9529 19.4797C55.9529 23.9014 54.6582 27.7834 52.0688 31.1257C49.5143 34.4333 46.1376 36.5745 41.9385 37.5493V38.2805C43.7931 38.559 45.5952 39.029 47.3448 39.6905C49.1294 40.352 50.8615 41.4313 52.5412 42.9284C54.1158 44.2863 55.4106 46.0445 56.4253 48.2031C57.4751 50.3269 58 52.8685 58 55.8279Z" fill="#A7A7A7"/></svg>
                </div>
                <h3 class="text-2xl font-black uppercase mb-6 relative">Produção <br>Hi-Tech</h3>
                <p class="text-gray-500 text-sm mb-8">Corte CNC e acabamento premium com materiais de alta performance.</p>
                <div class="w-12 h-1 bg-brand-orange" aria-hidden="true"></div>
            </li>
            <li class="hidden md:flex items-center pt-24 reveal reveal-delay-400" aria-hidden="true">
                <svg class="w-12 h-12 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </li>
            <!-- Step 4 -->
            <li class="flex-1 bg-brand-black text-white p-12 rounded-md shadow-2xl relative z-10 scale-105 reveal reveal-delay-400">
                <div class="absolute top-8 right-12 opacity-10" aria-hidden="true">
                    <svg width="64" height="78" viewBox="0 0 64 78" fill="none"><path d="M64 59.6624H53.4297V78H34.4454V59.6624H0V45.1386L33.8143 0H53.4297V45.6611H64V59.6624ZM34.4454 45.6611V19.1735L14.6196 45.6611H34.4454Z" fill="#A7A7A7"/></svg>
                </div>
                <h3 class="text-2xl font-black uppercase mb-6 relative">Instalação <br>Técnica</h3>
                <p class="text-gray-400 text-sm mb-8">Equipe própria com certificação para trabalho em altura e segurança total.</p>
                <div class="w-12 h-1 bg-brand-orange" aria-hidden="true"></div>
            </li>
        </ol>
    </div>
</section>
<?php endif; // afirma_show_process ?>

<!-- =========================================================
     IMAGE COMPARISON SLIDER (PROJECT VS REALITY)
     ========================================================= -->
<?php if ( get_theme_mod( 'afirma_show_3d_reality', true ) ) : ?>
<?php $a11y_slider = get_theme_mod( 'afirma_a11y_slider_input', 'Arraste para comparar o projeto 3D com a obra finalizada' ); ?>
<section
    class="py-20 md:py-32 bg-brand-black text-white overflow-hidden"
    aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_3d_section', 'Comparação entre projeto 3D e obra real' ) ); ?>"
>
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 md:gap-20 items-center">
            <div class="lg:col-span-4">
                <span class="text-brand-orange font-black uppercase tracking-[0.4em] text-[10px] mb-6 block" aria-hidden="true">
                    <?php echo esc_html( get_theme_mod( 'afirma_3d_badge', 'Precisão Absoluta' ) ); ?>
                </span>
                <h2 class="text-4xl md:text-6xl lg:text-7xl font-black uppercase tracking-tighter leading-[0.9] mb-8">
                    <?php echo esc_html( get_theme_mod( 'afirma_3d_title1', 'DO 3D À' ) ); ?> <br>
                    <span class="text-white opacity-40"><?php echo esc_html( get_theme_mod( 'afirma_3d_title2', 'REALIDADE.' ) ); ?></span>
                </h2>
                <p class="text-gray-400 text-lg mb-10 leading-relaxed">
                    <?php
                    $p1 = get_theme_mod( 'afirma_3d_paragraph1', 'Nossa tecnologia de Design 3D permite que você visualize exatamente como sua fachada ficará antes mesmo da produção começar.' );
                    $p2 = get_theme_mod( 'afirma_3d_paragraph2', 'Arraste o cursor para ver a fidelidade entre o projeto digital e a instalação final concluída em São Paulo.' );
                    ?>
                    <?php if ( $p1 ) : ?><span class="text-white font-bold">Design 3D</span> <?php echo esc_html( $p1 ); ?><?php endif; ?>
                    <?php if ( $p1 && $p2 ) : ?><br><br><?php endif; ?>
                    <?php if ( $p2 ) : ?><?php echo esc_html( $p2 ); ?><?php endif; ?>
                </p>
                <div class="flex gap-4" aria-label="Estatísticas de fidelidade">
                    <div class="flex flex-col">
                        <span class="text-3xl font-black text-brand-orange" aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_3d_stat1_value', '99.8%' ) . ' de ' . get_theme_mod( 'afirma_3d_stat1_label', 'Fidelidade' ) ); ?>">
                            <?php echo esc_html( get_theme_mod( 'afirma_3d_stat1_value', '99.8%' ) ); ?>
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400" aria-hidden="true"><?php echo esc_html( get_theme_mod( 'afirma_3d_stat1_label', 'Fidelidade' ) ); ?></span>
                    </div>
                    <div class="w-px h-12 bg-white/10 mx-4" aria-hidden="true"></div>
                    <div class="flex flex-col">
                        <span class="text-3xl font-black text-brand-orange" aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_3d_stat2_value', '0%' ) . ' de ' . get_theme_mod( 'afirma_3d_stat2_label', 'Imprevistos' ) ); ?>">
                            <?php echo esc_html( get_theme_mod( 'afirma_3d_stat2_value', '0%' ) ); ?>
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400" aria-hidden="true"><?php echo esc_html( get_theme_mod( 'afirma_3d_stat2_label', 'Imprevistos' ) ); ?></span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8">
                <!-- Alpine.js Comparison Slider -->
                <div
                    x-data="{ position: 50 }"
                    x-ref="container"
                    class="relative w-full aspect-[16/9] rounded-2xl overflow-hidden shadow-2xl cursor-ew-resize select-none border border-white/5"
                    role="img"
                    aria-label="<?php echo esc_attr( $a11y_slider ); ?>"
                >
                    <!-- REALITY (After) -->
                    <div class="absolute inset-0">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/fachada-01-5a8aa999-cbba-460a-a2a8-2d78989133a6.webp"
                             alt="<?php echo esc_attr( get_theme_mod( 'afirma_3d_label_after', 'Obra Real' ) ); ?>: fachada instalada pelo Afirma Sign"<?php echo afirma_img_attr_string( true ); ?>
                             class="w-full h-full object-cover">
                    </div>

                    <!-- PROJECT (Before) - Clipped -->
                    <div class="absolute inset-0 overflow-hidden" :style="`width: ${position}%`" x-cloak>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/fachada-02-75b060d9-0f2c-4f7d-b464-097a40288b8c.webp"
                             alt="<?php echo esc_attr( get_theme_mod( 'afirma_3d_label_before', 'Projeto 3D' ) ); ?>: projeto digital da fachada Afirma Sign"<?php echo afirma_img_attr_string( true ); ?>
                             class="absolute inset-0 object-cover max-w-none"
                             :style="`width: ${$refs.container.clientWidth}px; height: ${$refs.container.clientHeight}px;`">
                    </div>

                    <!-- Slider Line & Handle (decorative) -->
                    <div class="absolute inset-y-0 z-20 pointer-events-none" :style="`left: ${position}%`" x-cloak aria-hidden="true">
                        <div class="absolute inset-y-0 -left-px w-0.5 bg-white shadow-[0_0_15px_rgba(255,255,255,0.5)]"></div>
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white border-4 border-brand-orange flex items-center justify-center shadow-xl">
                            <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24" focusable="false">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 7l-5 5m0 0l5 5m-5-5h18m-5-5l5 5m0 0l-5 5"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Labels (decorative) -->
                    <div class="absolute top-6 left-6 z-30 pointer-events-none" aria-hidden="true">
                        <span class="px-4 py-2 bg-black/50 backdrop-blur-md rounded-lg text-[10px] font-bold uppercase tracking-widest border border-white/10">
                            <?php echo esc_html( get_theme_mod( 'afirma_3d_label_before', 'Projeto 3D' ) ); ?>
                        </span>
                    </div>
                    <div class="absolute top-6 right-6 z-30 pointer-events-none" aria-hidden="true">
                        <span class="px-4 py-2 bg-brand-orange rounded-lg text-[10px] font-bold uppercase tracking-widest shadow-lg">
                            <?php echo esc_html( get_theme_mod( 'afirma_3d_label_after', 'Obra Real' ) ); ?>
                        </span>
                    </div>

                    <!-- Range Input -->
                    <input
                        type="range" min="0" max="100"
                        x-model="position"
                        aria-label="<?php echo esc_attr( $a11y_slider ); ?>"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :aria-valuenow="position"
                        :aria-valuetext="`${position}% ${position <= 50 ? '<?php echo esc_js( get_theme_mod( 'afirma_3d_label_before', 'Projeto 3D' ) ); ?>' : '<?php echo esc_js( get_theme_mod( 'afirma_3d_label_after', 'Obra Real' ) ); ?>'}`"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-ew-resize z-40"
                    >
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; // afirma_show_3d_reality ?>

<!-- =========================================================
     PORTFOLIO PHOTOS
     ========================================================= -->
<?php
$home_portfolio = new WP_Query(array(
    'post_type'           => 'portfolio',
    'posts_per_page'      => 6,
    'post_status'         => 'publish',
    'meta_key'            => '_thumbnail_id',
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
));

if ( $home_portfolio->have_posts() && get_theme_mod( 'afirma_show_portfolio', true ) ) :
?>
<section
    id="portfolio"
    class="py-20 md:py-32 bg-white"
    aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_portfolio_section', 'Galeria de projetos realizados' ) ); ?>"
>
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-6" role="list">
            <?php
            $portfolio_delay = 0;
            while ( $home_portfolio->have_posts() ) : $home_portfolio->the_post();
            ?>
                <a
                    href="<?php the_permalink(); ?>"
                    class="group block aspect-[4/3] overflow-hidden rounded-md bg-brand-gray reveal-top"
                    style="transition-delay: <?php echo esc_attr( $portfolio_delay ); ?>ms"
                    aria-label="Ver projeto: <?php echo esc_attr( get_the_title() ); ?>"
                    role="listitem"
                >
                    <?php the_post_thumbnail( 'large', array(
                        'class' => 'w-full h-full object-cover transition-transform duration-700 group-hover:scale-105',
                        'alt'   => esc_attr( get_the_title() ),
                    ) ); ?>
                </a>
            <?php
                $portfolio_delay += 80;
            endwhile;
            ?>
        </div>

        <div class="mt-12 md:mt-16 text-center reveal">
            <a
                href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ); ?>"
                class="inline-flex items-center justify-center gap-3 px-10 py-5 bg-brand-black text-white rounded-md font-black uppercase tracking-widest text-[11px] hover:bg-brand-orange transition-all"
                aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_portfolio_btn', 'Ver portfólio completo de projetos' ) ); ?>"
            >
                Ver portfólio completo
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>
<?php
wp_reset_postdata();
endif;
?>

<!-- =========================================================
     LATEST FROM HUB (BLOG SECTION)
     ========================================================= -->
<?php if ( get_theme_mod( 'afirma_show_blog', true ) ) : ?>
<?php
$a11y_blog_read = get_theme_mod( 'afirma_a11y_blog_read', 'Ler artigo' );
?>
<section
    id="blog"
    class="py-20 md:py-32 bg-white"
    aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_blog_section', 'Últimos artigos do blog' ) ); ?>"
>
    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between md:items-end mb-16 md:mb-24 reveal">
            <div class="max-w-2xl">
                <span class="text-brand-orange font-black uppercase tracking-[0.4em] text-[10px] mb-6 block" aria-hidden="true">Blog de Conhecimento</span>
                <h2 class="text-5xl md:text-8xl lg:text-9xl font-black uppercase tracking-tighter leading-[0.9] md:leading-[0.85]">ESTRATÉGIA <br> &amp; <span class="text-brand-orange">DESIGN.</span></h2>
            </div>
            <a
                href="<?php echo get_post_type_archive_link('post'); ?>"
                class="group flex items-center gap-4 px-10 py-5 bg-brand-black text-white rounded-md font-black uppercase tracking-widest text-[11px] hover:bg-brand-orange transition-all mb-4 md:mb-0"
                aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_blog_btn', 'Ver todos os artigos do blog' ) ); ?>"
            >
                Ver Todos os Artigos
                <i class="bi bi-arrow-right transition-transform group-hover:translate-x-1" aria-hidden="true"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10" role="list">
            <?php
            $latest_posts = new WP_Query(array('posts_per_page' => 3));
            if ($latest_posts->have_posts()) : while ($latest_posts->have_posts()) : $latest_posts->the_post();
            $post_title_attr = esc_attr( get_the_title() );
            ?>
                <article class="group" role="listitem">
                    <a
                        href="<?php the_permalink(); ?>"
                        class="block mb-8 rounded-[2rem] overflow-hidden aspect-[4/3] bg-brand-gray relative"
                        aria-label="Ver imagem do artigo: <?php echo $post_title_attr; ?>"
                        tabindex="-1"
                        aria-hidden="true"
                    >
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium_large', array(
                                'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700',
                                'alt'   => $post_title_attr,
                            )); ?>
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center opacity-20 font-black text-2xl uppercase tracking-tighter italic text-brand-black">AFIRMA HUB</div>
                        <?php endif; ?>
                        <?php $cats = get_the_category(); if ( $cats ) : ?>
                        <div class="absolute top-6 left-6" aria-hidden="true">
                            <span class="px-4 py-2 bg-white/90 backdrop-blur-md rounded-lg text-[10px] font-bold uppercase tracking-widest text-brand-black"><?php echo esc_html( $cats[0]->name ); ?></span>
                        </div>
                        <?php endif; ?>
                    </a>
                    <div class="flex items-center gap-3 mb-4 text-[10px] font-bold uppercase tracking-widest text-gray-500" aria-label="Publicado em <?php echo get_the_date(); ?> por <?php the_author(); ?>">
                        <time datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date(); ?></time>
                        <span class="w-1 h-1 bg-brand-orange rounded-full" aria-hidden="true"></span>
                        <span><?php the_author(); ?></span>
                    </div>
                    <h3 class="text-2xl font-black uppercase tracking-tighter leading-tight mb-4 group-hover:text-brand-orange transition-colors">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>
                    <p class="text-gray-500 text-sm line-clamp-2 mb-6"><?php echo get_the_excerpt(); ?></p>
                    <a
                        href="<?php the_permalink(); ?>"
                        class="inline-block text-[10px] font-black uppercase tracking-[0.2em] border-b-2 border-brand-black pb-1 hover:border-brand-orange hover:text-brand-orange transition-all"
                        aria-label="<?php echo esc_attr( $a11y_blog_read . ': ' . get_the_title() ); ?>"
                    >Ler Artigo</a>
                </article>
            <?php endwhile; wp_reset_postdata(); endif; ?>
        </div>

        <!-- Newsletter Subscription Card -->
        <div class="mt-20 reveal" x-data="{
                email: '',
                name: '',
                loading: false,
                success: false,
                error: '',
                async subscribe() {
                    this.loading = true;
                    this.error = '';
                    try {
                        const response = await fetch('<?php echo esc_url( rest_url('afirma/v1/newsletter/subscribe') ); ?>', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ email: this.email, name: this.name })
                        });
                        const res = await response.json();
                        if (response.ok) {
                            this.success = true;
                        } else {
                            this.error = res.message;
                        }
                    } catch (e) {
                        this.error = 'Erro ao conectar com o servidor.';
                    }
                    this.loading = false;
                }
             }">
            <div class="bg-brand-black rounded-[3rem] p-12 md:p-20 relative overflow-hidden group" role="region" aria-label="Formulário de newsletter">
                <div class="absolute top-0 right-0 w-96 h-96 bg-brand-orange/20 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/4 group-hover:bg-brand-orange/30 transition-all duration-1000" aria-hidden="true"></div>

                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-6">
                        <h3 class="text-4xl md:text-6xl font-black text-white uppercase tracking-tighter leading-none mb-6">
                            <?php echo esc_html(get_option('afirma_newsletter_title', 'Receba Atualizações')); ?>
                        </h3>
                        <p class="text-gray-400 text-lg max-w-md">
                            <?php echo esc_html(get_option('afirma_newsletter_desc', 'Assine nossa newsletter e receba estratégias de design e sinalização diretamente no seu e-mail.')); ?>
                        </p>
                    </div>

                    <div class="lg:col-span-6">
                        <template x-if="success">
                            <div class="text-center py-10" role="status" aria-live="polite">
                                <div class="w-20 h-20 bg-brand-orange rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl shadow-[0_0_40px_rgbargb(248, 110, 8,0.4)]" aria-hidden="true">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                                <h4 class="text-2xl font-black text-white uppercase tracking-tighter mb-2">Inscrição Confirmada!</h4>
                                <p class="text-gray-400">Prepare-se para o próximo nível visual.</p>
                            </div>
                        </template>

                        <form x-show="!success" @submit.prevent="subscribe" class="space-y-4" novalidate aria-label="Formulário de inscrição na newsletter">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <input
                                    id="newsletter-name"
                                    type="text"
                                    x-model="name"
                                    placeholder="Seu Nome"
                                    required
                                    autocomplete="given-name"
                                    aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_newsletter_name', 'Seu nome completo' ) ); ?>"
                                    aria-required="true"
                                    class="w-full px-8 py-5 bg-white/5 border border-white/10 rounded-2xl text-white outline-none focus:border-brand-orange focus:bg-white/10 transition-all text-sm font-bold uppercase tracking-widest placeholder:text-gray-600"
                                >
                                <input
                                    id="newsletter-email"
                                    type="email"
                                    x-model="email"
                                    placeholder="Seu Melhor E-mail"
                                    required
                                    autocomplete="email"
                                    aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_newsletter_email', 'Seu melhor endereço de e-mail' ) ); ?>"
                                    aria-required="true"
                                    class="w-full px-8 py-5 bg-white/5 border border-white/10 rounded-2xl text-white outline-none focus:border-brand-orange focus:bg-white/10 transition-all text-sm font-bold uppercase tracking-widest placeholder:text-gray-600"
                                >
                            </div>

                            <template x-if="error">
                                <p class="text-brand-orange text-[10px] font-black uppercase tracking-widest" x-text="error" role="alert" aria-live="assertive"></p>
                            </template>

                            <button
                                type="submit"
                                :disabled="loading"
                                :aria-busy="loading"
                                aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_newsletter_btn', 'Assinar newsletter da Afirma Sign' ) ); ?>"
                                class="w-full py-6 bg-brand-orange hover:bg-white hover:text-brand-black text-white rounded-2xl font-black uppercase tracking-widest transition-all shadow-xl disabled:opacity-50 flex items-center justify-center gap-4 text-xs"
                            >
                                <span x-show="!loading">Assinar Agora</span>
                                <span x-show="loading" class="animate-spin h-5 w-5 border-2 border-white border-t-transparent rounded-full" aria-hidden="true"></span>
                                <i x-show="!loading" class="bi bi-arrow-right" aria-hidden="true"></i>
                            </button>
                            <p class="text-[9px] text-gray-500 uppercase font-bold tracking-widest text-center">Respeitamos sua privacidade. Cancele quando quiser.</p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; // afirma_show_blog ?>

<!-- =========================================================
     FAQ — DÚVIDAS FREQUENTES
     ========================================================= -->
<?php if ( get_theme_mod( 'afirma_show_faq', true ) ) : ?>
<?php
$active_faqs     = afirma_get_active_faqs();
$a11y_faq_open   = get_theme_mod( 'afirma_a11y_faq_toggle_open',  'Expandir resposta da pergunta' );
$a11y_faq_close  = get_theme_mod( 'afirma_a11y_faq_toggle_close', 'Recolher resposta da pergunta' );
?>
<section
    class="py-32 bg-brand-black relative overflow-hidden"
    aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_a11y_faq_section', 'Perguntas frequentes sobre nossos serviços' ) ); ?>"
>
    <!-- Decorative blobs -->
    <div class="absolute top-1/4 -left-20 w-96 h-96 bg-brand-orange/20 rounded-full blur-[120px] pointer-events-none" aria-hidden="true"></div>
    <div class="absolute bottom-1/4 -right-20 w-96 h-96 bg-brand-orange/10 rounded-full blur-[120px] pointer-events-none" aria-hidden="true"></div>
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" aria-hidden="true">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2v-4h4v-2h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2v-4h4v-2H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="text-center mb-16 md:mb-20 reveal">
            <span class="text-brand-orange font-black uppercase tracking-[0.4em] text-[10px] block mb-4" aria-hidden="true">
                <?php echo esc_html( get_theme_mod( 'afirma_faq_badge', '// FAQ TÉCNICO' ) ); ?>
            </span>
            <h2 class="text-4xl md:text-7xl font-black uppercase tracking-tighter text-white">
                <?php
                $faq_title       = get_theme_mod( 'afirma_faq_title', 'Dúvidas Frequentes.' );
                $faq_title_parts = explode( ' ', trim( $faq_title ) );
                $faq_last        = array_pop( $faq_title_parts );
                echo esc_html( implode( ' ', $faq_title_parts ) ) . ' <span class="text-brand-orange">' . esc_html( $faq_last ) . '</span>';
                ?>
            </h2>
        </div>

        <dl class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6" x-data="{ active: null }">
            <?php foreach ($active_faqs as $index => $faq) : $i = $index + 1; ?>
                <div class="reveal reveal-delay-<?php echo $index * 100; ?>">
                    <div
                        class="group border border-white/10 rounded-2xl transition-all duration-500"
                        :class="active === <?php echo $i; ?> ? 'faq-glass-active' : 'bg-transparent hover:bg-white/[0.02] overflow-hidden'"
                    >
                        <dt>
                            <button
                                @click="active = (active === <?php echo $i; ?> ? null : <?php echo $i; ?>)"
                                class="w-full p-8 text-left flex justify-between items-center gap-6"
                                :aria-expanded="active === <?php echo $i; ?>"
                                :aria-label="active === <?php echo $i; ?> ? '<?php echo esc_js( $a11y_faq_close ); ?>: <?php echo esc_js( $faq['q'] ); ?>' : '<?php echo esc_js( $a11y_faq_open ); ?>: <?php echo esc_js( $faq['q'] ); ?>'"
                                aria-controls="faq-answer-<?php echo $i; ?>"
                            >
                                <span class="font-bold uppercase text-sm md:text-base tracking-widest text-gray-300 group-hover:text-white transition-colors">
                                    <?php echo esc_html( $faq['q'] ); ?>
                                </span>
                                <span
                                    class="text-brand-orange transition-transform duration-300 transform flex-shrink-0"
                                    :class="active === <?php echo $i; ?> ? 'rotate-180' : ''"
                                    aria-hidden="true"
                                >
                                    <i class="bi bi-chevron-down"></i>
                                </span>
                            </button>
                        </dt>

                        <dd
                            id="faq-answer-<?php echo $i; ?>"
                            x-show="active === <?php echo $i; ?>"
                            x-cloak
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 -translate-y-4"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="px-8 pb-8 text-gray-400 text-sm leading-relaxed font-medium"
                        >
                            <div class="pt-4 border-t border-white/5">
                                <?php echo esc_html( $faq['a'] ); ?>
                            </div>
                        </dd>
                    </div>
                </div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

<style>
    .faq-glass-active {
        background: rgba(15, 15, 15, 0.6) !important;
        backdrop-filter: blur(30px) !important;
        -webkit-backdrop-filter: blur(30px) !important;
        border-color: rgba(248, 110, 8, 0.5) !important;
        box-shadow: 0 40px 100px -20px rgba(248, 110, 8, 0.2) !important;
    }
</style>
<?php endif; // afirma_show_faq ?>

<?php get_footer(); ?>