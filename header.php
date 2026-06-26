<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
<?php if (!function_exists('wpseo_frontend_output') && !function_exists('rank_math') && !function_exists('aioseo_init')) : ?>
    <?php
    // CONFIGURAÇÕES AFIRMA (OPÇÕES DO TEMA)
    $afirma_wa = get_option('afirma_whatsapp_number', '');
    $afirma_email = get_option('afirma_contact_email', '');
    $afirma_addr = get_option('afirma_address', '');
    $afirma_seo_desc = get_option('afirma_seo_description', '');
    $afirma_seo_key = get_option('afirma_seo_keywords', '');
    $afirma_google_verify = get_option('afirma_google_verify', '');
    $afirma_bing_verify = get_option('afirma_bing_verify', '');
    
    // REDES SOCIAIS
    $social_links = array_filter([
        get_option('afirma_social_instagram', ''),
        get_option('afirma_social_facebook', ''),
        get_option('afirma_social_linkedin', '')
    ]);

    // SEO DINÂMICO & IA CONTEXT
    $afirma_seo_img_opt = get_option('afirma_seo_image', '');
    $seo_desc = is_front_page() ? ($afirma_seo_desc ?: get_bloginfo('description')) : (is_singular() ? get_the_excerpt() : get_bloginfo('description'));
    $seo_title = wp_get_document_title();
    if ( is_front_page() ) {
        $seo_url = home_url( '/' );
    } elseif ( is_singular() ) {
        $seo_url = get_permalink();
    } else {
        global $wp;
        $seo_url = ! empty( $wp->request ) ? trailingslashit( home_url( '/' . $wp->request ) ) : home_url( '/' );
    }
    $seo_img = has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'full') : ($afirma_seo_img_opt ?: get_template_directory_uri() . '/assets/img/og-default.jpg');
    $afirma_logo_schema = function_exists( 'afirma_get_favicon_url' ) ? afirma_get_favicon_url( 512 ) : '';
    ?>
    <?php
    // Override SEO title e meta description via post meta (se preenchido)
    if ( is_singular() ) {
        $override_title = get_post_meta( get_the_ID(), '_afirma_seo_title', true );
        if ( $override_title ) {
            $seo_title = $override_title;
        }
        $override_desc = get_post_meta( get_the_ID(), '_afirma_meta_description', true );
    } else {
        $override_desc = '';
    }
    $final_desc = ! empty( $override_desc ) ? $override_desc : $seo_desc;
    ?>
    <meta name="description" content="<?php echo esc_attr($final_desc); ?>">
    <link rel="canonical" href="<?php echo esc_url($seo_url); ?>">
    <?php if ($afirma_seo_key): ?><meta name="keywords" content="<?php echo esc_attr($afirma_seo_key); ?>"><?php endif; ?>
    <?php if ($afirma_google_verify): ?><meta name="google-site-verification" content="<?php echo esc_attr($afirma_google_verify); ?>"><?php endif; ?>
    <?php if ($afirma_bing_verify): ?><meta name="msvalidate.01" content="<?php echo esc_attr($afirma_bing_verify); ?>"><?php endif; ?>
    
    <!-- Open Graph (Google/Facebook/WhatsApp/IA) -->
    <meta property="og:site_name" content="Afirma Sign">
    <meta property="og:title" content="<?php echo esc_attr($seo_title); ?>">
    <meta property="og:description" content="<?php echo esc_attr($seo_desc); ?>">
    <meta property="og:image" content="<?php echo esc_url($seo_img); ?>">
    <meta property="og:url" content="<?php echo esc_url($seo_url); ?>">
    <meta property="og:type" content="website">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr($seo_title); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr($seo_desc); ?>">
    <meta name="twitter:image" content="<?php echo esc_url($seo_img); ?>">

    <!-- JSON-LD Local Business & Organization (Schema for IA) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "Afirma Sign",
      "description": "<?php echo esc_attr($afirma_seo_desc); ?>",
      "image": "<?php echo esc_url($seo_img); ?>",
      <?php if ( $afirma_logo_schema ) : ?>"logo": "<?php echo esc_url( $afirma_logo_schema ); ?>",<?php endif; ?>
      "@id": "<?php echo home_url(); ?>",
      "url": "<?php echo home_url(); ?>",
      "telephone": "<?php echo esc_attr($afirma_wa); ?>",
      "email": "<?php echo esc_attr($afirma_email); ?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo esc_attr($afirma_addr); ?>",
        "addressLocality": "São Paulo",
        "addressRegion": "SP",
        "addressCountry": "BR"
      },
      "sameAs": <?php echo json_encode(array_values($social_links)); ?>,
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
        "opens": "08:00",
        "closes": "18:00"
      }
    }
    </script>



    <!-- Schema.org para São Paulo -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "Afirma Sign - Comunicação Visual",
      "image": "<?php echo get_template_directory_uri(); ?>/assets/hero-acm.png",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "São Paulo",
        "addressLocality": "São Paulo",
        "addressRegion": "SP",
        "postalCode": "08700-000",
        "addressCountry": "BR"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": -23.5242,
        "longitude": -46.1883
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday"
        ],
        "opens": "08:00",
        "closes": "18:00"
      },
      "sameAs": [
        "https://www.facebook.com/grupoafirma",
        "https://www.instagram.com/grupoafirma"
      ],
      "description": "Especialistas em Fachadas ACM, Letra Caixa, Letras 3D e Comunicação Visual em São Paulo e Região."
    }
    </script>
<?php endif; ?>
</head>
<?php 
$header_type = get_theme_mod('afirma_header_type', 'front_only');
$use_hero_header = false;

if ($header_type === 'all_pages') {
    $use_hero_header = true;
} elseif ($header_type === 'front_only' && is_front_page()) {
    $use_hero_header = true;
}
?>
<body <?php body_class('bg-white text-brand-black selection:bg-brand-orange selection:text-white'); ?> 
      x-data="{ 
        mobileMenu: false, 
        scrolled: <?php echo $use_hero_header ? 'false' : 'true'; ?>,
        init() {
            if (<?php echo $use_hero_header ? 'true' : 'false'; ?>) {
                this.scrolled = window.pageYOffset > 50;
            } else {
                this.scrolled = true;
            }
        },
        toasts: [],
        addToast(msg, type = 'success') {
            const id = Date.now();
            this.toasts.push({ id, msg, type });
            setTimeout(() => this.toasts = this.toasts.filter(t => t.id !== id), 4000);
        }
      }" 
      @toast.window="addToast($event.detail.msg, $event.detail.type)"
      <?php if ($use_hero_header): ?>@scroll.window="scrolled = (window.pageYOffset > 50)"<?php endif; ?>>
<?php wp_body_open(); ?>

    <!-- Global Toasts -->
    <div class="fixed bottom-10 left-10 z-[100] flex flex-col gap-3 pointer-events-none">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-x-10"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="pointer-events-auto px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4 min-w-[300px]"
                 :class="toast.type === 'success' ? 'bg-brand-black text-white' : 'bg-brand-orange text-white'">
                <div class="w-8 h-8 rounded-full flex items-center justify-center bg-white/10">
                    <i class="bi" :class="toast.type === 'success' ? 'bi-check2 text-brand-orange' : 'bi-exclamation-circle'"></i>
                </div>
                <span class="text-xs font-black uppercase tracking-widest" x-text="toast.msg"></span>
            </div>
        </template>
    </div>


<header class="fixed top-0 w-full z-50 border-b"
        :class="scrolled
            ? 'bg-white/95 backdrop-blur-md border-gray-100 shadow-[0_2px_20px_rgba(0,0,0,.06)]'
            : 'bg-transparent border-transparent'">
    <nav class="container mx-auto px-6 flex justify-between items-center h-[68px]">

        <!-- LOGO -->
        <?php
        $custom_logo_id = get_theme_mod( 'custom_logo' ) ?: afirma_get_logo_mod( 'custom_logo' );
        $logo_default   = $custom_logo_id ? wp_get_attachment_image_src( $custom_logo_id, 'full' )[0] : '';
        $logo_scrolled  = afirma_get_logo_mod( 'afirma_logo_scrolled' );
        $logo_dark      = $logo_scrolled ?: $logo_default;
        $logo_light     = afirma_get_logo_mod( 'afirma_logo_light' );
        $logo_mobile    = afirma_get_logo_mod( 'afirma_logo_mobile' );

        $logo_hero_desktop  = $logo_light ?: $logo_dark;
        $logo_scroll_desktop = $logo_dark ?: $logo_light;
        $logo_hero_mobile   = $logo_mobile ?: $logo_light ?: $logo_dark;
        $logo_scroll_mobile  = $logo_dark ?: $logo_mobile ?: $logo_light;

        $desktop_swaps = $logo_hero_desktop && $logo_scroll_desktop && $logo_hero_desktop !== $logo_scroll_desktop;
        $mobile_swaps  = $logo_hero_mobile && $logo_scroll_mobile && $logo_hero_mobile !== $logo_scroll_mobile;

        $desktop_src = $use_hero_header ? $logo_hero_desktop : $logo_scroll_desktop;
        $mobile_src  = $use_hero_header ? $logo_hero_mobile : $logo_scroll_mobile;
        ?>

        <a href="<?php echo home_url(); ?>" class="relative block shrink-0">
            <?php if ( $logo_dark || $logo_light || $logo_mobile ) : ?>

                <?php if ( $mobile_src ) : ?>
                <img src="<?php echo esc_url( $mobile_src ); ?>"
                     alt="Afirma Sign"
                     class="h-8 w-auto md:hidden"
                     <?php if ( $mobile_swaps && $use_hero_header ) : ?>
                     :src="scrolled ? '<?php echo esc_js( $logo_scroll_mobile ); ?>' : '<?php echo esc_js( $logo_hero_mobile ); ?>'"
                     <?php endif; ?>>
                <?php endif; ?>

                <?php if ( $desktop_src ) : ?>
                <img src="<?php echo esc_url( $desktop_src ); ?>"
                     alt="Afirma Sign"
                     class="h-10 w-auto hidden md:block"
                     <?php if ( $desktop_swaps && $use_hero_header ) : ?>
                     :src="scrolled ? '<?php echo esc_js( $logo_scroll_desktop ); ?>' : '<?php echo esc_js( $logo_hero_desktop ); ?>'"
                     <?php endif; ?>>
                <?php endif; ?>

            <?php else : ?>
                <!-- Fallback Texto -->
                <div class="text-xl font-black tracking-tighter uppercase transition-colors"
                     :class="scrolled ? 'text-brand-black' : 'text-white'">
                    GRUPO<span class="text-brand-orange">AFIRMA</span>
                </div>
            <?php endif; ?>
        </a>

        <!-- MENU DESKTOP -->
        <div id="afirma-nav-desktop"
             class="hidden md:flex items-center gap-1 relative"
             :class="scrolled ? 'text-brand-black' : 'text-brand-black md:text-white'">
            <!-- Sliding pill indicator -->
            <div id="nav-slider"
                 :style="scrolled
                    ? 'background: rgba(0,0,0,0.06)'
                    : 'background: rgba(255,255,255,0.12)'"></div>
            <?php wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'items_wrap'     => '%3$s',
                'fallback_cb'    => 'afirma_menu_fallback',
                'walker'         => class_exists( 'AFIRMA_Walker_Nav_Menu' ) ? new AFIRMA_Walker_Nav_Menu() : ''
            ) ); ?>
        </div>

        <!-- CTA DESKTOP + TOGGLE MOBILE -->
        <div class="flex items-center gap-3">
            <a href="/orcamento"
               class="hidden md:inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-[11px] font-bold uppercase tracking-widest transition-all duration-300"
               :class="scrolled
                   ? 'bg-brand-orange text-white hover:bg-brand-black'
                   : 'bg-white/15 border border-white/30 text-white hover:bg-white hover:text-brand-black backdrop-blur-sm'">
                <i class="bi bi-chat-dots"></i>
                Orçamento
            </a>


            <!-- MOBILE TOGGLE -->
            <button @click="mobileMenu = !mobileMenu"
                    class="md:hidden flex items-center justify-center w-10 h-10 rounded-full transition-all"
                    :class="scrolled ? 'text-brand-black hover:bg-gray-100' : 'text-white hover:bg-white/10'"
                    aria-label="Abrir menu">
                <i x-show="!mobileMenu" class="bi bi-list text-[22px] leading-none"></i>
                <i x-show="mobileMenu" x-cloak class="bi bi-x-lg text-[18px] leading-none"></i>
            </button>
        </div><!-- /flex gap-3 -->
    </nav>
</header>

<!-- ── OFFCANVAS OVERLAY (Moved outside header for stability) ── -->
<div x-show="mobileMenu" x-cloak
     class="fixed inset-0 bg-brand-black/80 backdrop-blur-sm z-[100] md:hidden"
     @click="mobileMenu = false"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
</div>

<!-- ── OFFCANVAS MENU (Premium Glassmorphism Sidebar) ── -->
<div x-show="mobileMenu" x-cloak
     class="fixed top-0 right-0 w-[85%] max-w-[360px] h-full z-[110] md:hidden flex flex-col bg-brand-black border-l border-white/10"
     x-transition:enter="transition ease-[cubic-bezier(.16,1,.3,1)] duration-500 transform"
     x-transition:enter-start="translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in duration-300 transform"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="translate-x-full">
    
    <!-- Header -->
    <div class="p-8 flex items-center justify-between border-b border-white/5">
        <div class="flex flex-col">
            <span class="text-[10px] font-black text-brand-orange uppercase tracking-[0.3em] mb-1">// MENU</span>
            <a href="<?php echo home_url(); ?>" class="block">
                <?php 
                $logo_mobile = afirma_get_logo_mod( 'afirma_logo_mobile' );
                if ( ! $logo_mobile ) {
                    $logo_mobile = afirma_get_logo_mod( 'afirma_logo_light' );
                }
                
                if ($logo_mobile) : ?>
                    <img src="<?php echo esc_url($logo_mobile); ?>" alt="Afirma Sign"<?php echo afirma_img_attr_string( true ); ?> class="h-8 w-auto">
                <?php else : ?>
                    <div class="text-xl font-black uppercase tracking-tighter text-white">
                        GRUPO<span class="text-brand-orange">AFIRMA</span>
                    </div>
                <?php endif; ?>
            </a>
        </div>
        <button @click="mobileMenu = false" 
                class="w-12 h-12 rounded-2xl bg-white/5 flex items-center justify-center text-white hover:bg-brand-orange transition-all group">
            <i class="bi bi-x-lg text-lg group-hover:scale-110 transition-transform"></i>
        </button>
    </div>

    <!-- Links Area -->
    <nav class="flex-1 overflow-y-auto px-8 py-10 space-y-2">
        <?php wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'fallback_cb'    => 'afirma_menu_fallback',
            'walker'         => class_exists( 'AFIRMA_Mobile_Walker' ) ? new AFIRMA_Mobile_Walker() : ''
        ) ); ?>
    </nav>

    <!-- Footer Area -->
    <div class="p-8 border-t border-white/5 bg-white/[0.02]">
        <a href="/orcamento" @click="mobileMenu = false"
           class="flex items-center justify-center w-full py-5 bg-brand-orange text-white rounded-xl font-black uppercase tracking-widest text-xs hover:bg-brand-orange transition-all shadow-xl shadow-brand-orange/10 mb-6">
            Solicitar Orçamento
        </a>
        
        <div class="flex flex-col items-center gap-4">
            <div class="flex gap-4">
                <a href="#" class="text-white/40 hover:text-brand-orange transition-colors text-lg"><i class="bi bi-instagram"></i></a>
                <a href="#" class="text-white/40 hover:text-brand-orange transition-colors text-lg"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-white/40 hover:text-brand-orange transition-colors text-lg"><i class="bi bi-linkedin"></i></a>
            </div>
            <p class="text-[9px] font-bold text-white/20 uppercase tracking-[0.3em]">&copy; <?php echo date('Y'); ?> Afirma Sign — SÃO PAULO</p>
        </div>
    </div>
</div>


<main class="<?php echo !is_front_page() ? 'pt-9' : ''; ?>">
