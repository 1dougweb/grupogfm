<?php
/**
 * Afirma Sign — functions.php
 * Arquitetura limpa, performance máxima e SEO técnico nativo.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once get_template_directory() . '/includes/afirma-redirects.php';

// =============================================================================
// 1. SETUP DO TEMA
// =============================================================================
function afirma_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    register_nav_menus( array(
        'primary' => __( 'Menu Principal', 'grupoafirma' ),
        'footer'  => __( 'Menu Rodapé', 'grupoafirma' ),
    ) );
}
add_action( 'after_setup_theme', 'afirma_theme_setup' );

// CONFIGURAÇÃO DE LOGOS E IDENTIDADE VISUAL NO PERSONALIZAR
add_action( 'customize_register', 'afirma_customize_register' );
function afirma_customize_register( $wp_customize ) {
    
    // Seção Centralizada de Logotipos

    // ---------------------------------------------------------
    // SEÇÃO: SEO & ANALYTICS
    // ---------------------------------------------------------
    $wp_customize->add_section( 'afirma_seo_analytics', array(
        'title'       => __( 'SEO & Analytics', 'grupoafirma' ),
        'description' => __( 'Configure Google Tag Manager, Google Analytics e verificações de site.', 'grupoafirma' ),
        'priority'    => 25,
    ) );

    // Google Tag Manager ID
    $wp_customize->add_setting( 'afirma_gtm_id', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_gtm_id', array(
        'label'       => __( 'Google Tag Manager ID (ex: GTM-XXXXXXX)', 'grupoafirma' ),
        'description' => __( 'Cole aqui o ID do container GTM. O script será injetado automaticamente no &lt;head&gt; e &lt;body&gt;.', 'grupoafirma' ),
        'section'     => 'afirma_seo_analytics',
        'type'        => 'text',
    ) );

    // Google Analytics / GA4 ID
    $wp_customize->add_setting( 'afirma_ga_id', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_ga_id', array(
        'label'       => __( 'Google Analytics ID (ex: G-XXXXXXXXXX)', 'grupoafirma' ),
        'description' => __( 'Deixe em branco se já usa GTM. Insira apenas se quiser o gtag.js direto.', 'grupoafirma' ),
        'section'     => 'afirma_seo_analytics',
        'type'        => 'text',
    ) );

    // Código personalizado <head> (Pixel FB, scripts custom, etc.)
    $wp_customize->add_setting( 'afirma_custom_head_code', array(
        'default'           => '',
        'sanitize_callback' => 'afirma_sanitize_tracking_code',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_custom_head_code', array(
        'label'       => __( 'Código Personalizado <head>', 'grupoafirma' ),
        'description' => __( 'Cole aqui scripts para o &lt;head&gt;: Pixel do Facebook, tags customizadas, etc. Inserido antes do &lt;/head&gt;.', 'grupoafirma' ),
        'section'     => 'afirma_seo_analytics',
        'type'        => 'textarea',
    ) );

    // Código personalizado <body> (GTM noscript, pixels de conversão, etc.)
    $wp_customize->add_setting( 'afirma_custom_body_code', array(
        'default'           => '',
        'sanitize_callback' => 'afirma_sanitize_tracking_code',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_custom_body_code', array(
        'label'       => __( 'Código Personalizado <body>', 'grupoafirma' ),
        'description' => __( 'Cole aqui scripts para logo após o &lt;body&gt;: GTM noscript, pixels de conversão, etc.', 'grupoafirma' ),
        'section'     => 'afirma_seo_analytics',
        'type'        => 'textarea',
    ) );


    // ---------------------------------------------------------
    // SEÇÃO: LOGOS AFIRMA
    // ---------------------------------------------------------
    $wp_customize->add_section( 'afirma_logos', array(
        'title'       => __( 'Logos AFIRMA', 'grupoafirma' ),
        'description' => __( 'Configure o logo principal e as variações para header (claro/escuro), mobile e rodapé.', 'grupoafirma' ),
        'priority'    => 28,
    ) );

    if ( $wp_customize->get_control( 'custom_logo' ) ) {
        $wp_customize->get_control( 'custom_logo' )->section     = 'afirma_logos';
        $wp_customize->get_control( 'custom_logo' )->priority    = 10;
        $wp_customize->get_control( 'custom_logo' )->label       = __( 'Logo Principal (fallback)', 'grupoafirma' );
        $wp_customize->get_control( 'custom_logo' )->description = __( 'Usada como fallback quando a logo de scroll não está definida.', 'grupoafirma' );
    }

    // ---------------------------------------------------------
    // SEÇÃO: ÍCONES & UI
    // ---------------------------------------------------------
    $wp_customize->add_section( 'afirma_icons_ui', array(
        'title'       => __( 'Ícones & UI', 'grupoafirma' ),
        'description' => __( 'Controla a fonte dos Bootstrap Icons usados no tema.', 'grupoafirma' ),
        'priority'    => 29,
    ) );

    $wp_customize->add_setting( 'afirma_bootstrap_icons_source', array(
        'default'           => 'local',
        'sanitize_callback' => 'afirma_sanitize_bootstrap_icons_source',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_bootstrap_icons_source', array(
        'label'    => __( 'Fonte dos Bootstrap Icons', 'grupoafirma' ),
        'section'  => 'afirma_icons_ui',
        'type'     => 'select',
        'choices'  => array(
            'local'    => __( 'Local do tema (recomendado)', 'grupoafirma' ),
            'cdn'      => __( 'CDN externo', 'grupoafirma' ),
            'disabled' => __( 'Desativado', 'grupoafirma' ),
        ),
    ) );

    // Logo Header Sólido (scroll / páginas internas)
    $wp_customize->add_setting( 'afirma_logo_scrolled' );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'afirma_logo_scrolled', array(
        'label'       => __( 'Logo Header Sólido (Scroll / Internas)', 'grupoafirma' ),
        'description' => __( 'Exibida quando o cabeçalho fica branco (ao rolar ou em páginas internas). Use uma versão escura/colorida.', 'grupoafirma' ),
        'section'     => 'afirma_logos',
        'settings'    => 'afirma_logo_scrolled',
    ) ) );

    // 3. Logo Header Transparente (Para o Header Hero / Fundo Escuro)
    $wp_customize->add_setting( 'afirma_logo_light' );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'afirma_logo_light', array(
        'label'       => __( 'Logo Header Transparente (Hero)', 'grupoafirma' ),
        'description' => __( 'Exibida quando o cabeçalho está transparente sobre o Hero.', 'grupoafirma' ),
        'section'     => 'afirma_logos',
        'settings'    => 'afirma_logo_light',
    ) ) );

    // 4. Logo Mobile (Opcional)
    $wp_customize->add_setting( 'afirma_logo_mobile' );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'afirma_logo_mobile', array(
        'label'       => __( 'Logo Mobile — Hero (Opcional)', 'grupoafirma' ),
        'description' => __( 'Versão clara para header transparente no mobile. Se não definida, usa a Logo Header Transparente (Hero). Ao rolar, usa a Logo Header Sólido.', 'grupoafirma' ),
        'section'     => 'afirma_logos',
        'settings'    => 'afirma_logo_mobile',
    ) ) );

    // 4. Logo Rodapé
    $wp_customize->add_setting( 'afirma_logo_footer' );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'afirma_logo_footer', array(
        'label'       => __( 'Logo do Rodapé', 'grupoafirma' ),
        'description' => __( 'Exibida na seção final do site.', 'grupoafirma' ),
        'section'     => 'afirma_logos',
        'settings'    => 'afirma_logo_footer',
    ) ) );

    // Seção de Comportamento do Header
    $wp_customize->add_section( 'afirma_header_settings', array(
        'title'    => __( 'Configurações de Header', 'grupoafirma' ),
        'priority' => 31,
    ) );

    // Escolha de quais páginas usam Header Transparente
    $wp_customize->add_setting( 'afirma_header_type', array(
        'default'   => 'front_only',
    ) );
    $wp_customize->add_control( 'afirma_header_type', array(
        'label'    => __( 'Tipo de Header Global', 'grupoafirma' ),
        'description' => __( 'Escolha o comportamento padrão do cabeçalho.', 'grupoafirma' ),
        'section'  => 'afirma_header_settings',
        'type'     => 'select',
        'choices'  => array(
            'front_only' => 'Dinâmico (Transparente na Home, Sólido no Resto)',
            'all_pages'  => 'Dinâmico em Tudo (Transparente -> Sólido)',
            'none'       => 'Sólido Permanente (Branco em tudo)',
        ),
    ) );

    // ---------------------------------------------------------
    // SEÇÃO: CLIENTES & PARCEIROS
    // ---------------------------------------------------------
    $wp_customize->add_section( 'afirma_clients', array(
        'title'       => __( 'Nossos Clientes', 'grupoafirma' ),
        'description' => __( 'Configure o slider de logos de clientes/parceiros exibido após o Hero na página inicial. Faça upload de até 15 logos.', 'grupoafirma' ),
        'priority'    => 33,
    ) );

    // Toggle de exibição da seção de clientes
    $wp_customize->add_setting( 'afirma_show_clients', array(
        'default'           => true,
        'sanitize_callback' => 'afirma_sanitize_checkbox',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_show_clients', array(
        'label'   => __( 'Exibir seção de Clientes/Parceiros', 'grupoafirma' ),
        'section' => 'afirma_clients',
        'type'    => 'checkbox',
    ) );

    // Título da seção de clientes
    $wp_customize->add_setting( 'afirma_clients_title', array(
        'default'           => 'Marcas que estão evoluindo conosco.',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_clients_title', array(
        'label'       => __( 'Título da Seção', 'grupoafirma' ),
        'description' => __( 'Última palavra em destaque (cor preta). Ex: "Marcas que estão evoluindo conosco."', 'grupoafirma' ),
        'section'     => 'afirma_clients',
        'type'        => 'text',
    ) );

    // Upload dos logos (até 10)
    for ( $i = 1; $i <= 15; $i++ ) {
        $wp_customize->add_setting( "afirma_client_logo_{$i}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "afirma_client_logo_{$i}", array(
            'label'       => sprintf( __( 'Logo do Cliente %d', 'grupoafirma' ), $i ),
            'description' => __( 'Recomendado: PNG/SVG/WebP com fundo transparente, ~200×80px.', 'grupoafirma' ),
            'section'     => 'afirma_clients',
        ) ) );
    }

    // ---------------------------------------------------------
    // SEÇÃO: RODAPÉ & INFORMAÇÕES LEGAIS
    // ---------------------------------------------------------
    $wp_customize->add_section( 'afirma_footer', array(
        'title'    => __( 'Rodapé & Dados Legais', 'grupoafirma' ),
        'priority' => 160,
    ) );

    // Texto Sobre no Rodapé
    $wp_customize->add_setting( 'afirma_footer_about', array(
        'default'           => 'Referência em São Paulo para soluções de alto impacto visual. Transformamos marcas através de fachadas ACM, Letra Caixa e projetos especiais de sinalização.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'afirma_footer_about', array(
        'label'    => __( 'Texto Sobre (Rodapé)', 'grupoafirma' ),
        'section'  => 'afirma_footer',
        'type'     => 'textarea',
    ) );

    // CNPJ
    $wp_customize->add_setting( 'afirma_cnpj', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'afirma_cnpj', array(
        'label'    => __( 'CNPJ da Empresa', 'grupoafirma' ),
        'section'  => 'afirma_footer',
        'type'     => 'text',
    ) );

    // Redes Sociais (Coluna 4 do footer)
    $social_links = array(
        'afirma_instagram' => __( 'Instagram (URL completa)', 'grupoafirma' ),
        'afirma_facebook'  => __( 'Facebook (URL completa)', 'grupoafirma' ),
        'afirma_linkedin'  => __( 'LinkedIn (URL completa)', 'grupoafirma' ),
        'afirma_youtube'   => __( 'YouTube (URL completa)', 'grupoafirma' ),
    );
    foreach ( $social_links as $id => $label ) {
        $wp_customize->add_setting( $id, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $label,
            'section' => 'afirma_footer',
            'type'    => 'url',
        ) );
    }

    // Horário de funcionamento
    $wp_customize->add_setting( 'afirma_horario', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_horario', array(
        'label'       => __( 'Horário de Funcionamento', 'grupoafirma' ),
        'description' => __( 'Ex: Seg–Sex: 8h às 18h | Sáb: 8h às 12h', 'grupoafirma' ),
        'section'     => 'afirma_footer',
        'type'        => 'textarea',
    ) );

    // Títulos das colunas do rodapé (usados nos fallbacks estáticos)
    $footer_col_titles = array(
        'afirma_footer_col1_title' => array(
            'label'   => __( 'Título da Coluna 1 (Sobre/Logo)', 'grupoafirma' ),
            'default' => '',
            'desc'    => __( 'Deixe em branco para ocultar o título na coluna do logo.', 'grupoafirma' ),
        ),
        'afirma_footer_col2_title' => array(
            'label'   => __( 'Título da Coluna 2 (Institucional)', 'grupoafirma' ),
            'default' => 'Institucional',
            'desc'    => '',
        ),
        'afirma_footer_col3_title' => array(
            'label'   => __( 'Título da Coluna 3 (Atendimento)', 'grupoafirma' ),
            'default' => 'Atendimento',
            'desc'    => '',
        ),
        'afirma_footer_col4_title' => array(
            'label'   => __( 'Título da Coluna 4 (Redes Sociais)', 'grupoafirma' ),
            'default' => 'Siga-nos',
            'desc'    => '',
        ),
    );
    foreach ( $footer_col_titles as $id => $args ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $args['default'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( $id, array(
            'label'       => $args['label'],
            'description' => $args['desc'],
            'section'     => 'afirma_footer',
            'type'        => 'text',
        ) );
    }

    // ==========================================================
    // SEÇÃO: CONTROLE DE SEÇÕES DA HOME (ativar/desativar)
    // ==========================================================
    $wp_customize->add_section( 'afirma_home_sections', array(
        'title'       => __( 'Seções da Home (Visibilidade)', 'grupoafirma' ),
        'description' => __( 'Ative ou desative cada seção da página inicial.', 'grupoafirma' ),
        'priority'    => 30,
    ) );

    $home_toggles = array(
        'afirma_show_clients'    => __( 'Exibir Slider de Clientes/Parceiros', 'grupoafirma' ),
        'afirma_show_servicos'   => __( 'Exibir Seção "O Que Dominamos" (Bento Grid)', 'grupoafirma' ),
        'afirma_show_process'    => __( 'Exibir Seção de Processo (Etapas)', 'grupoafirma' ),
        'afirma_show_3d_reality' => __( 'Exibir Seção "Do 3D à Realidade"', 'grupoafirma' ),
        'afirma_show_portfolio'  => __( 'Exibir Grid de Portfólio', 'grupoafirma' ),
        'afirma_show_blog'       => __( 'Exibir Seção de Blog/Hub', 'grupoafirma' ),
        'afirma_show_faq'        => __( 'Exibir FAQ (Dúvidas Frequentes)', 'grupoafirma' ),
    );
    foreach ( $home_toggles as $setting_id => $label ) {
        $wp_customize->add_setting( $setting_id, array(
            'default'           => true,
            'sanitize_callback' => 'afirma_sanitize_checkbox',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( $setting_id, array(
            'label'   => $label,
            'section' => 'afirma_home_sections',
            'type'    => 'checkbox',
        ) );
    }

    // ==========================================================
    // SEÇÃO: HERO
    // ==========================================================
    $wp_customize->add_section( 'afirma_hero_section', array(
        'title'    => __( 'Hero (Seção Principal)', 'grupoafirma' ),
        'priority' => 32,
    ) );

    // Imagem de fundo do Hero
    $wp_customize->add_setting( 'afirma_hero_bg_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'afirma_hero_bg_image', array(
        'label'       => __( 'Imagem de Fundo do Hero', 'grupoafirma' ),
        'description' => __( 'Imagem principal da seção Hero. Recomendado: 1920×1080px, formato WebP.', 'grupoafirma' ),
        'section'     => 'afirma_hero_section',
    ) ) );

    // ----------------------------------------------------------
    // Slideshow de imagens adicionais — Repeater (até 5 slides)
    // ----------------------------------------------------------
    for ( $i = 1; $i <= 5; $i++ ) {
        $wp_customize->add_setting( "afirma_hero_slide_{$i}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "afirma_hero_slide_{$i}", array(
            'label'       => sprintf( __( 'Slide Adicional %d', 'grupoafirma' ), $i ),
            'description' => __( 'Imagem extra que será exibida no slideshow do Hero. Deixe vazio para ignorar este slot.', 'grupoafirma' ),
            'section'     => 'afirma_hero_section',
        ) ) );
    }

    // Intervalo do slideshow (ms)
    $wp_customize->add_setting( 'afirma_hero_slide_interval', array(
        'default'           => 5000,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_hero_slide_interval', array(
        'label'       => __( 'Intervalo do Slideshow (ms)', 'grupoafirma' ),
        'description' => __( 'Tempo em milissegundos entre cada slide. Ex: 5000 = 5 segundos. Mínimo: 2000.', 'grupoafirma' ),
        'section'     => 'afirma_hero_section',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 2000,
            'max'  => 20000,
            'step' => 500,
        ),
    ) );

    // Textos do Hero
    $hero_text_settings = array(
        'afirma_hero_badge'           => array( 'label' => __( 'Badge (ex: COMUNICAÇÃO VISUAL)', 'grupoafirma' ), 'default' => 'COMUNICAÇÃO VISUAL' ),
        'afirma_hero_line1'           => array( 'label' => __( 'Headline — Linha 1 (ex: VISUAL)', 'grupoafirma' ), 'default' => 'VISUAL' ),
        'afirma_hero_line2'           => array( 'label' => __( 'Headline — Linha 2 (ex: ABSURDO.)', 'grupoafirma' ), 'default' => 'ABSURDO.' ),
        'afirma_hero_subtitle_bold'   => array( 'label' => __( 'Subtítulo negrito', 'grupoafirma' ), 'default' => 'Transformar negócios exige ousadia.' ),
        'afirma_hero_subtitle'        => array( 'label' => __( 'Subtítulo normal', 'grupoafirma' ), 'default' => 'Projetamos fachadas que não apenas sinalizam — elas dominam a atenção e impõem autoridade imediata.' ),
        'afirma_hero_cta_primary'     => array( 'label' => __( 'Texto CTA primário', 'grupoafirma' ), 'default' => 'Solicitar Orçamento' ),
        'afirma_hero_cta_secondary'   => array( 'label' => __( 'Texto CTA secundário', 'grupoafirma' ), 'default' => 'Ver Portfólio' ),
        'afirma_hero_social_label'    => array( 'label' => __( 'Social Proof — Linha 1', 'grupoafirma' ), 'default' => 'Empresas confiando' ),
        'afirma_hero_social_sublabel' => array( 'label' => __( 'Social Proof — Linha 2', 'grupoafirma' ), 'default' => 'em nossas fachadas' ),
    );
    foreach ( $hero_text_settings as $id => $args ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $args['default'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $args['label'],
            'section' => 'afirma_hero_section',
            'type'    => 'text',
        ) );
    }

    // ==========================================================
    // SEÇÃO: O QUE DOMINAMOS (BENTO GRID / SERVIÇOS)
    // ==========================================================
    $wp_customize->add_section( 'afirma_servicos_section', array(
        'title'    => __( '"O Que Dominamos" (Bento Grid)', 'grupoafirma' ),
        'priority' => 34,
    ) );

    // Textos da seção
    $wp_customize->add_setting( 'afirma_servicos_title', array(
        'default'           => 'O QUE DOMINAMOS.',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_servicos_title', array(
        'label'   => __( 'Título da Seção', 'grupoafirma' ),
        'section' => 'afirma_servicos_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'afirma_servicos_subtitle', array(
        'default'           => 'Tecnologia de ponta e materiais premium para resultados imbatíveis.',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_servicos_subtitle', array(
        'label'   => __( 'Subtítulo da Seção', 'grupoafirma' ),
        'section' => 'afirma_servicos_section',
        'type'    => 'text',
    ) );

    // Imagens e textos dos 5 cards do Bento Grid
    $bento_cards = array(
        1 => array(
            'label_img'   => __( 'Card 1 — Imagem (Fachadas ACM, destaque grande)', 'grupoafirma' ),
            'label_title' => __( 'Card 1 — Título', 'grupoafirma' ),
            'label_desc'  => __( 'Card 1 — Descrição', 'grupoafirma' ),
            'label_badge' => __( 'Card 1 — Badge (ex: Best Seller)', 'grupoafirma' ),
            'default_title' => 'Fachadas em ACM',
            'default_desc'  => 'Revestimento termoacústico com design arquitetônico e durabilidade extrema para indústrias e comércios.',
            'default_badge' => 'Best Seller',
        ),
        2 => array(
            'label_img'   => __( 'Card 2 — Imagem (Letra Caixa 3D)', 'grupoafirma' ),
            'label_title' => __( 'Card 2 — Título', 'grupoafirma' ),
            'label_desc'  => __( 'Card 2 — Descrição', 'grupoafirma' ),
            'label_badge' => '',
            'default_title' => 'Letra Caixa 3D',
            'default_desc'  => 'Letreiros em Inox, Acrílico e PVC com iluminação LED de alta performance.',
            'default_badge' => '',
        ),
        3 => array(
            'label_img'   => __( 'Card 3 — Imagem (Adesivos & Impressão)', 'grupoafirma' ),
            'label_title' => __( 'Card 3 — Título', 'grupoafirma' ),
            'label_desc'  => __( 'Card 3 — Descrição', 'grupoafirma' ),
            'label_badge' => '',
            'default_title' => 'Adesivos & Impressão',
            'default_desc'  => 'Resolução fotográfica para vitrines, frotas e decoração interna.',
            'default_badge' => '',
        ),
        4 => array(
            'label_img'   => __( 'Card 4 — Imagem (Sinalização Interna)', 'grupoafirma' ),
            'label_title' => __( 'Card 4 — Título', 'grupoafirma' ),
            'label_desc'  => __( 'Card 4 — Descrição', 'grupoafirma' ),
            'label_badge' => '',
            'default_title' => 'Sinalização Interna',
            'default_desc'  => 'Placas de identificação, diretórios e sinalização de segurança normativa.',
            'default_badge' => '',
        ),
        5 => array(
            'label_img'   => __( 'Card 5 — Imagem (Projetos Especiais)', 'grupoafirma' ),
            'label_title' => __( 'Card 5 — Título', 'grupoafirma' ),
            'label_desc'  => __( 'Card 5 — Descrição', 'grupoafirma' ),
            'label_badge' => '',
            'default_title' => 'Projetos Especiais',
            'default_desc'  => 'Engenharia visual e fabricação sob medida para projetos de alta complexidade.',
            'default_badge' => '',
        ),
    );
    foreach ( $bento_cards as $n => $card ) {
        // Imagem
        $wp_customize->add_setting( "afirma_bento_img_{$n}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "afirma_bento_img_{$n}", array(
            'label'   => $card['label_img'],
            'section' => 'afirma_servicos_section',
        ) ) );
        // Título
        $wp_customize->add_setting( "afirma_bento_title_{$n}", array(
            'default'           => $card['default_title'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( "afirma_bento_title_{$n}", array(
            'label'   => $card['label_title'],
            'section' => 'afirma_servicos_section',
            'type'    => 'text',
        ) );
        // Descrição
        $wp_customize->add_setting( "afirma_bento_desc_{$n}", array(
            'default'           => $card['default_desc'],
            'sanitize_callback' => 'sanitize_textarea_field',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( "afirma_bento_desc_{$n}", array(
            'label'   => $card['label_desc'],
            'section' => 'afirma_servicos_section',
            'type'    => 'textarea',
        ) );
        // Badge (só card 1)
        if ( $card['label_badge'] ) {
            $wp_customize->add_setting( "afirma_bento_badge_{$n}", array(
                'default'           => $card['default_badge'],
                'sanitize_callback' => 'sanitize_text_field',
                'transport'         => 'refresh',
            ) );
            $wp_customize->add_control( "afirma_bento_badge_{$n}", array(
                'label'   => $card['label_badge'],
                'section' => 'afirma_servicos_section',
                'type'    => 'text',
            ) );
        }
    }

    // ==========================================================
    // SEÇÃO: DO 3D À REALIDADE
    // ==========================================================
    $wp_customize->add_section( 'afirma_3d_section', array(
        'title'    => __( '"Do 3D à Realidade"', 'grupoafirma' ),
        'priority' => 35,
    ) );

    $td_settings = array(
        'afirma_3d_badge'        => array( 'label' => __( 'Badge', 'grupoafirma' ),                'default' => 'Precisão Absoluta',  'type' => 'text' ),
        'afirma_3d_title1'       => array( 'label' => __( 'Título — Linha 1', 'grupoafirma' ),     'default' => 'DO 3D À',            'type' => 'text' ),
        'afirma_3d_title2'       => array( 'label' => __( 'Título — Linha 2', 'grupoafirma' ),     'default' => 'REALIDADE.',         'type' => 'text' ),
        'afirma_3d_paragraph1'   => array( 'label' => __( 'Parágrafo 1', 'grupoafirma' ),          'default' => 'Nossa tecnologia de Design 3D permite que você visualize exatamente como sua fachada ficará antes mesmo da produção começar.', 'type' => 'textarea' ),
        'afirma_3d_paragraph2'   => array( 'label' => __( 'Parágrafo 2', 'grupoafirma' ),          'default' => 'Arraste o cursor para ver a fidelidade entre o projeto digital e a instalação final concluída em São Paulo.', 'type' => 'textarea' ),
        'afirma_3d_stat1_value'  => array( 'label' => __( 'Stat 1 — Valor (ex: 99.8%)', 'grupoafirma' ), 'default' => '99.8%',      'type' => 'text' ),
        'afirma_3d_stat1_label'  => array( 'label' => __( 'Stat 1 — Rótulo', 'grupoafirma' ),     'default' => 'Fidelidade',         'type' => 'text' ),
        'afirma_3d_stat2_value'  => array( 'label' => __( 'Stat 2 — Valor (ex: 0%)', 'grupoafirma' ), 'default' => '0%',            'type' => 'text' ),
        'afirma_3d_stat2_label'  => array( 'label' => __( 'Stat 2 — Rótulo', 'grupoafirma' ),     'default' => 'Imprevistos',        'type' => 'text' ),
        'afirma_3d_label_before' => array( 'label' => __( 'Label "Antes" (slider)', 'grupoafirma' ), 'default' => 'Projeto 3D',      'type' => 'text' ),
        'afirma_3d_label_after'  => array( 'label' => __( 'Label "Depois" (slider)', 'grupoafirma' ), 'default' => 'Obra Real',      'type' => 'text' ),
    );
    foreach ( $td_settings as $id => $args ) {
        $sanitize = ( $args['type'] === 'textarea' ) ? 'sanitize_textarea_field' : 'sanitize_text_field';
        $wp_customize->add_setting( $id, array(
            'default'           => $args['default'],
            'sanitize_callback' => $sanitize,
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $args['label'],
            'section' => 'afirma_3d_section',
            'type'    => $args['type'],
        ) );
    }

    // ==========================================================
    // SEÇÃO: FAQ
    // ==========================================================
    $wp_customize->add_section( 'afirma_faq_section', array(
        'title'       => __( 'Dúvidas Frequentes (FAQ)', 'grupoafirma' ),
        'description' => __( 'Configure até 8 perguntas e respostas. Deixe em branco para usar os valores padrão.', 'grupoafirma' ),
        'priority'    => 36,
    ) );

    $wp_customize->add_setting( 'afirma_faq_badge', array(
        'default'           => '// FAQ TÉCNICO',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_faq_badge', array(
        'label'   => __( 'Badge da Seção', 'grupoafirma' ),
        'section' => 'afirma_faq_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'afirma_faq_title', array(
        'default'           => 'Dúvidas Frequentes.',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'afirma_faq_title', array(
        'label'   => __( 'Título da Seção', 'grupoafirma' ),
        'section' => 'afirma_faq_section',
        'type'    => 'text',
    ) );

    $faq_defaults = array(
        1 => array( 'q' => 'Quais materiais usam na Letra Caixa?',   'a' => 'Utilizamos Aço Inox (polido/escovado), Acrílico, PVC Expandido e Chapa Galvanizada com pintura automotiva e LEDs blindados.' ),
        2 => array( 'q' => 'Vocês fazem o projeto visual 3D?',        'a' => 'Oferecemos consultoria completa com simulação visual em 3D realista para que você aprove o resultado antes da produção.' ),
        3 => array( 'q' => 'Qual o prazo médio de instalação?',        'a' => 'O prazo médio é de 15 a 25 dias úteis, variando conforme a complexidade técnica e a escala do projeto aprovado.' ),
        4 => array( 'q' => 'Atendem em toda a Grande São Paulo?',      'a' => 'Sim! Nossa sede está em São Paulo e atendemos toda a Capital, Região Metropolitana e interior com frota própria e logística ágil.' ),
        5 => array( 'q' => 'Como funciona o pagamento?',               'a' => 'Facilitamos via boleto faturado para empresas, cartões de crédito e condições especiais para grandes projetos industriais.' ),
        6 => array( 'q' => '', 'a' => '' ),
        7 => array( 'q' => '', 'a' => '' ),
        8 => array( 'q' => '', 'a' => '' ),
    );
    for ( $n = 1; $n <= 8; $n++ ) {
        $def_q = isset( $faq_defaults[ $n ] ) ? $faq_defaults[ $n ]['q'] : '';
        $def_a = isset( $faq_defaults[ $n ] ) ? $faq_defaults[ $n ]['a'] : '';
        $wp_customize->add_setting( "afirma_faq_{$n}_question", array(
            'default'           => $def_q,
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( "afirma_faq_{$n}_question", array(
            'label'   => sprintf( __( 'Pergunta %d', 'grupoafirma' ), $n ),
            'section' => 'afirma_faq_section',
            'type'    => 'text',
        ) );
        $wp_customize->add_setting( "afirma_faq_{$n}_answer", array(
            'default'           => $def_a,
            'sanitize_callback' => 'sanitize_textarea_field',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( "afirma_faq_{$n}_answer", array(
            'label'   => sprintf( __( 'Resposta %d', 'grupoafirma' ), $n ),
            'section' => 'afirma_faq_section',
            'type'    => 'textarea',
        ) );
    }

    // ==========================================================
    // SEÇÃO: ACESSIBILIDADE (aria-labels)
    // ==========================================================
    $wp_customize->add_section( 'afirma_a11y', array(
        'title'       => __( '♿ Acessibilidade (aria-labels)', 'grupoafirma' ),
        'description' => __( 'Rótulos de acessibilidade para leitores de tela (aria-label). Personalize conforme o conteúdo real do site.', 'grupoafirma' ),
        'priority'    => 170,
    ) );

    $a11y_settings = array(
        // Hero
        'afirma_a11y_hero_section'      => array( 'label' => __( 'Hero — aria-label da section', 'grupoafirma' ),          'default' => 'Seção principal — Comunicação Visual' ),
        'afirma_a11y_hero_cta_primary'  => array( 'label' => __( 'Hero — CTA Primário (aria-label)', 'grupoafirma' ),     'default' => 'Solicitar orçamento de comunicação visual' ),
        'afirma_a11y_hero_cta_secondary'=> array( 'label' => __( 'Hero — CTA Secundário (aria-label)', 'grupoafirma' ),   'default' => 'Ver portfólio de projetos realizados' ),
        'afirma_a11y_hero_badge'        => array( 'label' => __( 'Hero — Badge (aria-label)', 'grupoafirma' ),             'default' => 'Área de atuação: Comunicação Visual' ),
        // Clientes
        'afirma_a11y_clients_section'   => array( 'label' => __( 'Parceiros — aria-label da section', 'grupoafirma' ),    'default' => 'Nossos parceiros e clientes' ),
        // Serviços / Bento
        'afirma_a11y_servicos_section'  => array( 'label' => __( 'Serviços — aria-label da section', 'grupoafirma' ),     'default' => 'Nossos serviços de comunicação visual' ),
        'afirma_a11y_bento_link'        => array( 'label' => __( 'Bento — aria-label do link "Ver Galeria"', 'grupoafirma' ), 'default' => 'Ver galeria de projetos de Fachadas em ACM' ),
        // Processo
        'afirma_a11y_process_section'   => array( 'label' => __( 'Processo — aria-label da section', 'grupoafirma' ),     'default' => 'Nossa metodologia de trabalho' ),
        // 3D Slider
        'afirma_a11y_3d_section'        => array( 'label' => __( '3D — aria-label da section', 'grupoafirma' ),           'default' => 'Comparação entre projeto 3D e obra real' ),
        'afirma_a11y_slider_input'      => array( 'label' => __( '3D — Slider (aria-label do input range)', 'grupoafirma' ), 'default' => 'Arraste para comparar o projeto 3D com a obra finalizada' ),
        // Portfolio
        'afirma_a11y_portfolio_section' => array( 'label' => __( 'Portfólio — aria-label da section', 'grupoafirma' ),    'default' => 'Galeria de projetos realizados' ),
        'afirma_a11y_portfolio_btn'     => array( 'label' => __( 'Portfólio — Botão "Ver completo" (aria-label)', 'grupoafirma' ), 'default' => 'Ver portfólio completo de projetos' ),
        // Blog
        'afirma_a11y_blog_section'      => array( 'label' => __( 'Blog — aria-label da section', 'grupoafirma' ),         'default' => 'Últimos artigos do blog' ),
        'afirma_a11y_blog_btn'          => array( 'label' => __( 'Blog — Botão "Ver todos" (aria-label)', 'grupoafirma' ), 'default' => 'Ver todos os artigos do blog' ),
        'afirma_a11y_blog_read'         => array( 'label' => __( 'Blog — Link "Ler Artigo" (aria-label base)', 'grupoafirma' ), 'default' => 'Ler artigo' ),
        // Newsletter
        'afirma_a11y_newsletter_name'   => array( 'label' => __( 'Newsletter — Campo Nome (aria-label)', 'grupoafirma' ), 'default' => 'Seu nome completo' ),
        'afirma_a11y_newsletter_email'  => array( 'label' => __( 'Newsletter — Campo E-mail (aria-label)', 'grupoafirma' ), 'default' => 'Seu melhor endereço de e-mail' ),
        'afirma_a11y_newsletter_btn'    => array( 'label' => __( 'Newsletter — Botão Assinar (aria-label)', 'grupoafirma' ), 'default' => 'Assinar newsletter da Afirma Sign' ),
        // FAQ
        'afirma_a11y_faq_section'       => array( 'label' => __( 'FAQ — aria-label da section', 'grupoafirma' ),          'default' => 'Perguntas frequentes sobre nossos serviços' ),
        'afirma_a11y_faq_toggle_open'   => array( 'label' => __( 'FAQ — aria-label do botão (abrir)', 'grupoafirma' ),    'default' => 'Expandir resposta da pergunta' ),
        'afirma_a11y_faq_toggle_close'  => array( 'label' => __( 'FAQ — aria-label do botão (fechar)', 'grupoafirma' ),   'default' => 'Recolher resposta da pergunta' ),
    );

    foreach ( $a11y_settings as $id => $args ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $args['default'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $args['label'],
            'section' => 'afirma_a11y',
            'type'    => 'text',
        ) );
    }
}

// =============================================================================
// SANITIZE HELPERS
// =============================================================================

/**
 * Sanitiza valores de checkbox do Customizer (boolean).
 */
function afirma_sanitize_checkbox( $value ) {
    return (bool) $value;
}

// =============================================================================
// FOOTER: REGISTRO DE WIDGET AREAS (4 COLUNAS)
// =============================================================================
function afirma_register_footer_sidebars() {
    $footer_cols = array(
        'footer-col-1' => __( 'Rodapé — Coluna 1 (Sobre/Logo)', 'grupoafirma' ),
        'footer-col-2' => __( 'Rodapé — Coluna 2 (Institucional)', 'grupoafirma' ),
        'footer-col-3' => __( 'Rodapé — Coluna 3 (Atendimento)', 'grupoafirma' ),
        'footer-col-4' => __( 'Rodapé — Coluna 4 (Redes Sociais / Extra)', 'grupoafirma' ),
    );
    foreach ( $footer_cols as $id => $name ) {
        register_sidebar( array(
            'id'            => $id,
            'name'          => $name,
            'description'   => sprintf( __( 'Widgets exibidos na %s do rodapé. Se vazio, exibe o conteúdo padrão.', 'grupoafirma' ), $name ),
            'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="font-bold mb-6 uppercase text-sm tracking-widest text-brand-orange/90">',
            'after_title'   => '</h4>',
        ) );
    }
}
add_action( 'widgets_init', 'afirma_register_footer_sidebars' );

// =============================================================================
// FAQ: HELPER + JSON-LD SCHEMA
// =============================================================================

/**
 * Retorna o array de FAQs ativos (Customizer → fallback hardcoded).
 */
function afirma_get_active_faqs() {
    $fallback = array(
        array( 'q' => 'Quais materiais usam na Letra Caixa?',  'a' => 'Utilizamos Aço Inox (polido/escovado), Acrílico, PVC Expandido e Chapa Galvanizada com pintura automotiva e LEDs blindados.' ),
        array( 'q' => 'Vocês fazem o projeto visual 3D?',       'a' => 'Oferecemos consultoria completa com simulação visual em 3D realista para que você aprove o resultado antes da produção.' ),
        array( 'q' => 'Qual o prazo médio de instalação?',       'a' => 'O prazo médio é de 15 a 25 dias úteis, variando conforme a complexidade técnica e a escala do projeto aprovado.' ),
        array( 'q' => 'Atendem em toda a Grande São Paulo?',     'a' => 'Sim! Nossa sede está em São Paulo e atendemos toda a Capital, Região Metropolitana e interior com frota própria e logística ágil.' ),
        array( 'q' => 'Como funciona o pagamento?',              'a' => 'Facilitamos via boleto faturado para empresas, cartões de crédito e condições especiais para grandes projetos industriais.' ),
    );

    $faqs = array();
    for ( $n = 1; $n <= 8; $n++ ) {
        $q = get_theme_mod( "afirma_faq_{$n}_question", '' );
        $a = get_theme_mod( "afirma_faq_{$n}_answer", '' );
        if ( ! empty( $q ) && ! empty( $a ) ) {
            $faqs[] = array( 'q' => $q, 'a' => $a );
        }
    }

    // Se nada foi configurado no Customizer, usa os fallbacks
    return ! empty( $faqs ) ? $faqs : $fallback;
}

/**
 * Injeta o JSON-LD FAQPage na página inicial para SEO de perguntas no Google.
 */
function afirma_output_faq_jsonld() {
    if ( ! is_front_page() ) {
        return;
    }
    if ( ! get_theme_mod( 'afirma_show_faq', true ) ) {
        return;
    }
    $faqs = afirma_get_active_faqs();
    if ( empty( $faqs ) ) {
        return;
    }
    $entities = array();
    foreach ( $faqs as $faq ) {
        $entities[] = array(
            '@type'          => 'Question',
            'name'           => wp_strip_all_tags( $faq['q'] ),
            'acceptedAnswer' => array(
                '@type' => 'Answer',
                'text'  => wp_strip_all_tags( $faq['a'] ),
            ),
        );
    }
    $schema = array(
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $entities,
    );
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'afirma_output_faq_jsonld', 5 );

// =============================================================================
// META BOX: META DESCRIPTION (Posts, Páginas e Serviços)
// =============================================================================
add_action( 'add_meta_boxes', 'afirma_register_meta_description_box' );
function afirma_register_meta_description_box() {
    $post_types = array( 'post', 'page', 'servico', 'portfolio' );
    foreach ( $post_types as $pt ) {
        add_meta_box(
            'afirma_seo_fields',
            __( '🔍 SEO: Título e Descrição', 'grupoafirma' ),
            'afirma_render_meta_description_box',
            $pt,
            'normal',
            'high'
        );
    }
}
function afirma_render_meta_description_box( $post ) {
    wp_nonce_field( 'afirma_save_meta_desc', 'afirma_meta_desc_nonce' );
    $seo_title = get_post_meta( $post->ID, '_afirma_seo_title', true );
    $seo_desc  = get_post_meta( $post->ID, '_afirma_meta_description', true );
    ?>
    <div style="display:grid;gap:16px;padding:8px 0;">

        <!-- Título SEO -->
        <div>
            <label for="afirma_seo_title" style="display:block;font-weight:600;margin-bottom:4px;color:#1d2327;">
                <?php _e( 'Título SEO', 'grupoafirma' ); ?>
            </label>
            <p style="margin:0 0 6px;color:#666;font-size:12px;">
                <?php _e( 'Título exibido nos resultados do Google. Se vazio, usa o título do post. Recomendado: até 60 caracteres.', 'grupoafirma' ); ?>
            </p>
            <input
                type="text"
                id="afirma_seo_title"
                name="afirma_seo_title"
                data-afirma-seo-field="title"
                value="<?php echo esc_attr( $seo_title ); ?>"
                maxlength="60"
                style="width:100%;"
                placeholder="<?php echo esc_attr( get_the_title( $post->ID ) . ' | ' . get_bloginfo('name') ); ?>"
            >
            <p id="afirma_seo_title_count" style="font-size:11px;color:#999;text-align:right;margin:2px 0 0;">
                <span><?php echo strlen( $seo_title ); ?></span>/60 <?php _e('caracteres','grupoafirma'); ?>
            </p>
        </div>

        <!-- Meta Description -->
        <div>
            <label for="afirma_meta_description" style="display:block;font-weight:600;margin-bottom:4px;color:#1d2327;">
                <?php _e( 'Meta Description', 'grupoafirma' ); ?>
            </label>
            <p style="margin:0 0 6px;color:#666;font-size:12px;">
                <?php _e( 'Descrição exibida no Google abaixo do título. Se vazio, o tema usa o resumo do post. Recomendado: até 160 caracteres.', 'grupoafirma' ); ?>
            </p>
            <textarea
                id="afirma_meta_description"
                name="afirma_meta_description"
                data-afirma-seo-field="description"
                rows="3"
                maxlength="160"
                style="width:100%;resize:vertical;"
                placeholder="<?php echo esc_attr__( 'Ex: Fachadas ACM em São Paulo com entrega rápida e garantia...', 'grupoafirma' ); ?>"
            ><?php echo esc_textarea( $seo_desc ); ?></textarea>
            <p id="afirma_meta_desc_count" style="font-size:11px;color:#999;text-align:right;margin:2px 0 0;">
                <span><?php echo strlen( $seo_desc ); ?></span>/160 <?php _e('caracteres','grupoafirma'); ?>
            </p>
        </div>

        <!-- Preview SERP -->
        <div style="background:#f8f9fa;border:1px solid #e2e4e7;border-radius:8px;padding:14px 16px;">
            <p style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#999;margin:0 0 8px;">Preview Google (SERP)</p>
            <p id="afirma_serp_title" style="font-size:18px;color:#1a0dab;margin:0 0 2px;font-family:arial,sans-serif;line-height:1.3;"
                ><?php echo esc_html( $seo_title ?: get_the_title( $post->ID ) . ' | ' . get_bloginfo('name') ); ?></p>
            <p id="afirma_serp_url" style="font-size:12px;color:#006621;margin:0 0 4px;font-family:arial,sans-serif;"><?php echo esc_html( get_permalink( $post->ID ) ?: home_url('/?p=' . $post->ID) ); ?></p>
            <p id="afirma_serp_desc" style="font-size:13px;color:#545454;margin:0;font-family:arial,sans-serif;line-height:1.5;"
                ><?php echo esc_html( $seo_desc ?: wp_trim_words( get_the_excerpt( $post->ID ), 30, '...' ) ); ?></p>
        </div>

    </div>
    <script>
    (function() {
        // Contador Título SEO
        var ti = document.getElementById('afirma_seo_title'),
            tc = document.querySelector('#afirma_seo_title_count span'),
            sp = document.getElementById('afirma_serp_title');
        if (ti && tc) {
            ti.addEventListener('input', function() {
                tc.textContent = ti.value.length;
                if (sp) sp.textContent = ti.value || ti.placeholder;
            });
        }
        // Contador Meta Description
        var ta = document.getElementById('afirma_meta_description'),
            dc = document.querySelector('#afirma_meta_desc_count span'),
            sd = document.getElementById('afirma_serp_desc');
        if (ta && dc) {
            ta.addEventListener('input', function() {
                dc.textContent = ta.value.length;
                if (sd) sd.textContent = ta.value || '...';
            });
        }
    })();
    </script>
    <?php
}
add_action( 'save_post', 'afirma_save_meta_description_box', 10, 2 );
function afirma_save_meta_description_box( $post_id, $post ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( wp_is_post_revision( $post_id ) ) return;
    if ( ! isset( $_POST['afirma_meta_desc_nonce'] ) || ! wp_verify_nonce( $_POST['afirma_meta_desc_nonce'], 'afirma_save_meta_desc' ) ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    if ( isset( $_POST['afirma_seo_title'] ) ) {
        update_post_meta( $post_id, '_afirma_seo_title', sanitize_text_field( wp_unslash( $_POST['afirma_seo_title'] ) ) );
    }
    if ( isset( $_POST['afirma_meta_description'] ) ) {
        update_post_meta( $post_id, '_afirma_meta_description', sanitize_text_field( wp_unslash( $_POST['afirma_meta_description'] ) ) );
    }
}

// =============================================================================
// TRACKING: GTM, GA4, códigos personalizados (head / body)
// =============================================================================

function afirma_has_seo_plugin() {
    return function_exists( 'wpseo_frontend_output' )
        || function_exists( 'rank_math' )
        || function_exists( 'aioseo_init' );
}

function afirma_sanitize_tracking_code( $value ) {
    if ( current_user_can( 'unfiltered_html' ) ) {
        return (string) $value;
    }
    return wp_kses_post( $value );
}

function afirma_sanitize_bootstrap_icons_source( $value ) {
    $allowed = array( 'local', 'cdn', 'disabled' );
    $value   = sanitize_key( $value );

    return in_array( $value, $allowed, true ) ? $value : 'local';
}

function afirma_get_tracking_setting( $key, $default = '' ) {
    return get_option( $key, $default );
}

function afirma_output_tracking_code( $code ) {
    if ( empty( $code ) ) {
        return;
    }
    echo "\n" . $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

function afirma_should_inject_builtin_tracking() {
    return ! is_admin() && ! afirma_has_seo_plugin();
}

add_action( 'wp_head', 'afirma_inject_gtm_head', 1 );
function afirma_inject_gtm_head() {
    if ( ! afirma_should_inject_builtin_tracking() ) {
        return;
    }
    $gtm_id = sanitize_text_field( afirma_get_tracking_setting( 'afirma_gtm_id' ) );
    if ( empty( $gtm_id ) ) {
        return;
    }
    ?>
<script>
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?php echo esc_js( $gtm_id ); ?>');
</script>
    <?php
}

add_action( 'wp_head', 'afirma_inject_ga_head', 2 );
function afirma_inject_ga_head() {
    if ( ! afirma_should_inject_builtin_tracking() ) {
        return;
    }
    $ga_id = sanitize_text_field( afirma_get_tracking_setting( 'afirma_ga_id' ) );
    if ( empty( $ga_id ) ) {
        return;
    }
    ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga_id ); ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', '<?php echo esc_js( $ga_id ); ?>');
</script>
    <?php
}

add_action( 'wp_head', 'afirma_inject_custom_head_code', 99 );
function afirma_inject_custom_head_code() {
    if ( is_admin() ) {
        return;
    }
    afirma_output_tracking_code( afirma_get_tracking_setting( 'afirma_custom_head_code' ) );
}

add_action( 'wp_body_open', 'afirma_inject_gtm_noscript', 0 );
function afirma_inject_gtm_noscript() {
    if ( ! afirma_should_inject_builtin_tracking() ) {
        return;
    }
    $gtm_id = sanitize_text_field( afirma_get_tracking_setting( 'afirma_gtm_id' ) );
    if ( empty( $gtm_id ) ) {
        return;
    }
    ?>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo esc_attr( $gtm_id ); ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <?php
}

add_action( 'wp_body_open', 'afirma_inject_custom_body_code', 1 );
function afirma_inject_custom_body_code() {
    if ( is_admin() ) {
        return;
    }
    afirma_output_tracking_code( afirma_get_tracking_setting( 'afirma_custom_body_code' ) );
}

// Filtro: override do título SEO por post meta
add_filter( 'pre_get_document_title', 'afirma_custom_seo_title_filter', 10 );
function afirma_custom_seo_title_filter( $title ) {
    if ( is_singular() ) {
        $custom = get_post_meta( get_the_ID(), '_afirma_seo_title', true );
        if ( ! empty( $custom ) ) {
            return $custom;
        }
    }
    return $title;
}

// =============================================================================
// 2. SEGURANÇA BÁSICA
// =============================================================================
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rel_canonical' );
add_filter( 'xmlrpc_enabled', '__return_false' );

// =============================================================================
// 3. ASSETS: CSS PRINCIPAL + SCRIPTS LOCAIS
// =============================================================================
function afirma_enqueue_assets() {
    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();

    // CSS principal compilado via Tailwind CLI (sem CDN)
    $css_path = $theme_dir . '/assets/css/main.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';
    wp_enqueue_style(
        'afirma-main',
        $theme_uri . '/assets/css/main.css',
        array(),
        $css_ver
    );

    // Alpine.js — local
    $alpine_path = $theme_dir . '/assets/js/alpine.min.js';
    $alpine_ver  = file_exists( $alpine_path ) ? filemtime( $alpine_path ) : '3.14.1';
    wp_enqueue_script(
        'alpinejs',
        $theme_uri . '/assets/js/alpine.min.js',
        array(),
        $alpine_ver,
        false // no <head> para Alpine funcionar com x-data no <body>
    );
    // defer Alpine para não bloquear renderização
    add_filter( 'script_loader_tag', function( $tag, $handle ) {
        if ( 'alpinejs' === $handle ) {
            return str_replace( ' src=', ' defer src=', $tag );
        }
        return $tag;
    }, 10, 2 );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'afirma_enqueue_assets' );

function afirma_enqueue_bootstrap_icons() {
    $source = get_option( 'afirma_bootstrap_icons_source', 'local' );

    if ( 'disabled' === $source ) {
        return;
    }

    if ( 'cdn' === $source ) {
        wp_enqueue_style(
            'bootstrap-icons',
            'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css',
            array(),
            '1.13.1'
        );
        return;
    }

    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();
    $local_css = $theme_dir . '/bootstrap-icons.min.css';

    if ( file_exists( $local_css ) ) {
        wp_enqueue_style(
            'bootstrap-icons',
            $theme_uri . '/bootstrap-icons.min.css',
            array(),
            filemtime( $local_css )
        );
        return;
    }

    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css',
        array(),
        '1.13.1'
    );
}
add_action( 'wp_enqueue_scripts', 'afirma_enqueue_bootstrap_icons', 8 );

// CSS principal: carregamento bloqueante (evita CLS na hero ao aplicar layout tarde).
// Bootstrap Icons pode continuar assíncrono — impacto menor no above-the-fold.
add_filter( 'style_loader_tag', function( $html, $handle ) {
    if ( ! is_admin() && 'bootstrap-icons' === $handle ) {
        $preload = str_replace( "rel='stylesheet'", "rel='preload' as='style' onload=\"this.onload=null;this.rel='stylesheet'\"", $html );
        $noscript = '<noscript>' . $html . '</noscript>';
        return $preload . $noscript;
    }
    return $html;
}, 10, 2 );

/**
 * CSS crítico da hero (first paint) — reduz CLS antes do main.css.
 */
function afirma_output_critical_hero_css() {
    if ( ! is_front_page() ) {
        return;
    }
    ?>
    <style id="afirma-critical-hero">
        .afirma-hero {
            min-height: 90vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background: #0a0a0a;
            color: #fff;
        }
        .afirma-hero__grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 3rem;
            align-items: center;
            width: 100%;
            max-width: 1280px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
        .afirma-hero__title {
            font-size: clamp(3.75rem, 11vw, 10rem);
            font-weight: 900;
            line-height: 0.85;
            letter-spacing: -0.05em;
            text-transform: uppercase;
            margin: 0 0 2rem;
        }
        .afirma-hero__media {
            display: none;
        }
        .afirma-hero__media-inner {
            aspect-ratio: 3 / 4;
            width: 100%;
            max-width: 100%;
            overflow: hidden;
            border-radius: 0.375rem;
        }
        .afirma-hero__media-inner img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        @media (min-width: 1024px) {
            .afirma-hero__grid {
                grid-template-columns: repeat(12, minmax(0, 1fr));
            }
            .afirma-hero__content {
                grid-column: span 8 / span 8;
            }
            .afirma-hero__media {
                display: block;
                grid-column: span 4 / span 4;
            }
        }
    </style>
    <?php
}
add_action( 'wp_head', 'afirma_output_critical_hero_css', 1 );

/**
 * Preload da imagem LCP da home.
 */
function afirma_preload_hero_image() {
    if ( ! is_front_page() ) {
        return;
    }
    $src = get_template_directory_uri() . '/assets/hero-acm.webp';
    echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '" fetchpriority="high">' . "\n";
}
add_action( 'wp_head', 'afirma_preload_hero_image', 2 );

// Leaflet — enfileirar apenas na página de Contato
add_action( 'wp_enqueue_scripts', function() {
    if ( ! is_page_template( 'template-contato.php' ) ) {
        return;
    }
    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();
    $leaflet_css = $theme_dir . '/assets/leaflet/leaflet.css';
    $leaflet_js  = $theme_dir . '/assets/leaflet/leaflet.js';
    $css_ver = file_exists( $leaflet_css ) ? filemtime( $leaflet_css ) : '1.9.4';
    $js_ver  = file_exists( $leaflet_js )  ? filemtime( $leaflet_js )  : '1.9.4';
    wp_enqueue_style( 'leaflet', $theme_uri . '/assets/leaflet/leaflet.css', array(), $css_ver );
    wp_enqueue_script( 'leaflet', $theme_uri . '/assets/leaflet/leaflet.js', array(), $js_ver, true );
} );

// Enqueue do CSS no admin (apenas para a nossa página de configurações — sem CDNs)
add_action( 'admin_enqueue_scripts', function( $hook ) {
    if ( 'appearance_page_afirma-settings' !== $hook ) {
        return;
    }
    // Reutiliza o mesmo CSS compilado localmente (inclui utilitários Tailwind)
    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();
    $css_path  = $theme_dir . '/assets/css/main.css';
    $css_ver   = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';
    wp_enqueue_style( 'afirma-admin-main', $theme_uri . '/assets/css/main.css', array(), $css_ver );
    $redirects_css = $theme_dir . '/assets/css/admin-redirects.css';
    wp_enqueue_style(
        'afirma-admin-redirects',
        $theme_uri . '/assets/css/admin-redirects.css',
        array( 'afirma-admin-main' ),
        file_exists( $redirects_css ) ? filemtime( $redirects_css ) : '1.0.0'
    );
} );

// =============================================================================
// 3a. FAVICON (Google Search + navegadores)
// =============================================================================

/**
 * Lê theme_mod de logo com fallback para o slug legado "afirma".
 */
function afirma_get_logo_mod( $key ) {
    $value = get_theme_mod( $key );
    if ( $value ) {
        return $value;
    }

    static $legacy_mods = null;
    if ( null === $legacy_mods ) {
        $legacy_mods = get_option( 'theme_mods_afirma', array() );
        if ( ! is_array( $legacy_mods ) ) {
            $legacy_mods = array();
        }
    }

    if ( ! empty( $legacy_mods[ $key ] ) ) {
        return $legacy_mods[ $key ];
    }

    $legacy_map = array(
        'afirma_logo_light'    => 'gfm_logo_light',
        'afirma_logo_scrolled' => 'gfm_logo_scrolled',
        'afirma_logo_footer'   => 'gfm_logo_footer',
        'afirma_logo_mobile'   => 'gfm_logo_mobile',
    );

    if ( isset( $legacy_map[ $key ] ) && ! empty( $legacy_mods[ $legacy_map[ $key ] ] ) ) {
        return $legacy_mods[ $legacy_map[ $key ] ];
    }

    return '';
}

/**
 * Copia logos do tema legado "afirma" para o tema atual (executa uma vez).
 */
function afirma_maybe_migrate_logo_theme_mods() {
    if ( get_option( 'afirma_logos_migrated' ) ) {
        return;
    }

    $keys = array( 'afirma_logo_light', 'afirma_logo_scrolled', 'afirma_logo_footer', 'afirma_logo_mobile', 'custom_logo' );
    $migrated = false;

    foreach ( $keys as $key ) {
        if ( get_theme_mod( $key ) ) {
            continue;
        }
        $legacy = afirma_get_logo_mod( $key );
        if ( $legacy ) {
            set_theme_mod( $key, $legacy );
            $migrated = true;
        }
    }

    if ( $migrated ) {
        update_option( 'afirma_logos_migrated', 1 );
    }
}
add_action( 'after_setup_theme', 'afirma_maybe_migrate_logo_theme_mods', 20 );

/**
 * ID do anexo usado como favicon (Config AFIRMA → site_icon do WP → logo principal).
 */
function afirma_get_favicon_attachment_id() {
    $id = (int) get_option( 'afirma_favicon_id', 0 );
    if ( $id ) {
        return $id;
    }
    $id = (int) get_option( 'site_icon', 0 );
    if ( $id ) {
        return $id;
    }
    return (int) get_theme_mod( 'custom_logo', 0 );
}

function afirma_get_favicon_url( $size = 512 ) {
    $id = afirma_get_favicon_attachment_id();
    if ( $id ) {
        $url = wp_get_attachment_image_url( $id, array( $size, $size ) );
        if ( $url ) {
            return $url;
        }
        $url = wp_get_attachment_image_url( $id, 'full' );
        if ( $url ) {
            return $url;
        }
    }

    $legacy_url = get_option( 'afirma_favicon', '' );
    if ( $legacy_url ) {
        return $legacy_url;
    }

    $logo_url = afirma_get_logo_mod( 'afirma_logo_scrolled' );
    return $logo_url ? $logo_url : '';
}

/**
 * URL da foto de perfil do chatbot de orçamento.
 */
function afirma_get_chatbot_avatar_url() {
    $url = get_option( 'afirma_chatbot_avatar', '' );
    return $url ? esc_url( $url ) : '';
}

/**
 * HTML do avatar do chatbot (mensagens e indicador de digitação).
 *
 * @param string $size Tamanho: sm (28px) ou md (40px).
 */
function afirma_render_chatbot_avatar( $size = 'sm' ) {
    $url = afirma_get_chatbot_avatar_url();
    $sizes = array(
        'sm' => array( 'class' => 'w-7 h-7', 'px' => 28 ),
        'md' => array( 'class' => 'w-10 h-10', 'px' => 40 ),
    );
    $config = $sizes[ $size ] ?? $sizes['sm'];
    $class  = $config['class'];
    $px     = $config['px'];

    if ( $url ) {
        return sprintf(
            '<img src="%s" alt="" class="%s rounded-full object-cover border border-gray-200 bg-white" width="%d" height="%d" decoding="async" />',
            $url,
            esc_attr( $class ),
            $px,
            $px
        );
    }

    $text_class = 'md' === $size ? 'text-xs' : 'text-[8px]';
    $extra      = 'md' === $size ? ' shadow-lg shadow-orange-500/20 bg-brand-orange border-0' : ' bg-gray-100 border border-gray-200';
    $label      = 'md' === $size ? 'AFIRMA' : 'AFS';
    $text_color = 'md' === $size ? 'text-white' : 'text-brand-orange';

    return sprintf(
        '<div class="%s rounded-full flex items-center justify-center%s"><span class="%s font-black %s">%s</span></div>',
        esc_attr( $class ),
        esc_attr( $extra ),
        esc_attr( $text_color ),
        esc_attr( $text_class ),
        esc_html( $label )
    );
}

add_filter( 'upload_mimes', 'afirma_allow_svg_uploads' );
function afirma_allow_svg_uploads( $mimes ) {
    $mimes['svg']  = 'image/svg+xml';
    $mimes['svgz'] = 'image/svg+xml';
    return $mimes;
}

add_filter( 'wp_check_filetype_and_ext', 'afirma_fix_svg_filetype', 10, 4 );
function afirma_fix_svg_filetype( $data, $file, $filename, $mimes ) {
    if ( ! empty( $data['ext'] ) && ! empty( $data['type'] ) ) {
        return $data;
    }

    $ext = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
    if ( 'svg' === $ext || 'svgz' === $ext ) {
        $data['ext']  = 'svg';
        $data['type'] = 'image/svg+xml';
    }

    return $data;
}

/**
 * Sincroniza favicon do painel com o “Ícone do site” nativo do WordPress.
 */
function afirma_sync_site_icon_from_favicon( $attachment_id = 0 ) {
    $attachment_id = $attachment_id ? (int) $attachment_id : afirma_get_favicon_attachment_id();
    if ( $attachment_id ) {
        update_option( 'site_icon', $attachment_id );
    }
}

function afirma_output_favicon_tags() {
    if ( is_admin() ) {
        return;
    }

    // WordPress já imprime vários tamanhos quando site_icon está definido.
    if ( has_site_icon() ) {
        return;
    }

    $url_512 = afirma_get_favicon_url( 512 );
    $url_192 = afirma_get_favicon_url( 192 );
    $url_32  = afirma_get_favicon_url( 32 );
    $primary = $url_512 ?: $url_192 ?: $url_32;

    if ( ! $primary ) {
        return;
    }

    echo '<link rel="icon" href="' . esc_url( $primary ) . '" sizes="any">' . "\n";
    foreach ( array( 32 => $url_32, 192 => $url_192, 512 => $url_512 ) as $size => $url ) {
        if ( $url ) {
            echo '<link rel="icon" href="' . esc_url( $url ) . '" sizes="' . (int) $size . 'x' . (int) $size . '">' . "\n";
        }
    }
    echo '<link rel="apple-touch-icon" href="' . esc_url( $url_512 ?: $primary ) . '">' . "\n";
}
add_action( 'wp_head', 'afirma_output_favicon_tags', 3 );

// =============================================================================
// 3b. PERFORMANCE: lazy load leve (sem preload — evita competir com CSS/JS no head)
// =============================================================================

/**
 * @param bool $lazy true = loading="lazy" (padrão). false = eager (só 1ª imagem visível).
 */
function afirma_img_attr_string( $lazy = true ) {
    return $lazy ? ' loading="lazy"' : ' loading="eager"';
}

// =============================================================================
// 4. CUSTOM POST TYPE: SERVIÇOS
// =============================================================================
function afirma_register_services_cpt() {
    $labels = array(
        'name'          => 'Serviços',
        'singular_name' => 'Serviço',
        'menu_name'     => 'Serviços',
        'add_new'       => 'Adicionar Novo',
        'add_new_item'  => 'Adicionar Novo Serviço',
        'edit_item'     => 'Editar Serviço',
        'all_items'     => 'Todos os Serviços',
    );
    register_post_type( 'servico', array(
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-hammer',
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'rewrite'      => array( 'slug' => 'servicos' ),
        'show_in_rest' => true,
        'show_in_nav_menus' => true,
    ) );
}
add_action( 'init', 'afirma_register_services_cpt' );


// =============================================================================
// 4.1 CUSTOM POST TYPE: PORTFÓLIO
// =============================================================================
function afirma_register_portfolio_cpt() {
    $labels = array(
        'name'          => 'Portfólio',
        'singular_name' => 'Projeto',
        'menu_name'     => 'Portfólio',
        'add_new'       => 'Adicionar Novo',
        'add_new_item'  => 'Adicionar Novo Projeto',
        'edit_item'     => 'Editar Projeto',
        'all_items'     => 'Todos os Projetos',
    );
    register_post_type( 'portfolio', array(
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-format-gallery',
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'rewrite'      => array( 'slug' => 'portfolio' ),
        'show_in_rest' => true,
        'show_in_nav_menus' => true,
    ) );

    // Taxonomia para Categorias do Portfólio
    register_taxonomy( 'categoria_portfolio', array( 'portfolio' ), array(
        'labels' => array(
            'name'              => 'Categorias do Portfólio',
            'singular_name'     => 'Categoria',
            'search_items'      => 'Buscar Categorias',
            'all_items'         => 'Todas as Categorias',
            'parent_item'       => 'Categoria Pai',
            'parent_item_colon' => 'Categoria Pai:',
            'edit_item'         => 'Editar Categoria',
            'update_item'       => 'Atualizar Categoria',
            'add_new_item'      => 'Adicionar Nova Categoria',
            'new_item_name'     => 'Novo Nome de Categoria',
            'menu_name'         => 'Categorias',
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'categoria-portfolio' ),
        'show_in_rest'      => true,
    ) );
}
add_action( 'init', 'afirma_register_portfolio_cpt' );

add_action( 'pre_get_posts', function( $query ) {
    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    if ( $query->is_tax( 'categoria_portfolio' ) ) {
        $query->set( 'post_type', 'portfolio' );
    }
} );


function afirma_render_portfolio_card( $post_id ) {
    $terms = get_the_terms( $post_id, 'categoria_portfolio' );
    $term_names = array();

    if ( $terms && ! is_wp_error( $terms ) ) {
        $term_names = wp_list_pluck( $terms, 'name' );
    }

    ob_start();
    ?>
    <a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="group block relative overflow-hidden rounded-2xl bg-white shadow-sm hover:shadow-2xl transition-all duration-500 reveal-top">
        <div class="aspect-[4/3] relative overflow-hidden">
            <?php if ( has_post_thumbnail( $post_id ) ) : ?>
                <img src="<?php echo esc_url( get_the_post_thumbnail_url( $post_id, 'large' ) ); ?>" alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>"<?php echo afirma_img_attr_string( true ); ?> class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <?php else : ?>
                <div class="w-full h-full bg-slate-200 flex items-center justify-center text-slate-400">
                    <i class="bi bi-image text-4xl"></i>
                </div>
            <?php endif; ?>
            <div class="absolute inset-0 bg-gradient-to-t from-brand-black/90 via-brand-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

            <div class="absolute bottom-0 left-0 w-full p-6 md:p-8 translate-y-8 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                <?php if ( $term_names ) : ?>
                    <span class="text-[9px] font-black tracking-[0.2em] uppercase text-brand-orange mb-2 block">
                        <?php echo esc_html( implode( ', ', $term_names ) ); ?>
                    </span>
                <?php endif; ?>
                <h2 class="text-white text-xl md:text-2xl font-black uppercase tracking-tight"><?php echo esc_html( get_the_title( $post_id ) ); ?></h2>
            </div>
        </div>
    </a>
    <?php
    return ob_get_clean();
}
function afirma_get_portfolio_grid_html( $term_slug = '' ) {
    $args = array(
        'post_type'      => 'portfolio',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    if ( $term_slug ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'categoria_portfolio',
                'field'    => 'slug',
                'terms'    => sanitize_title( $term_slug ),
            ),
        );
    }

    $portfolio_query = new WP_Query( $args );

    ob_start();
    if ( $portfolio_query->have_posts() ) :
        while ( $portfolio_query->have_posts() ) :
            $portfolio_query->the_post();
            echo afirma_render_portfolio_card( get_the_ID() );
        endwhile;
        wp_reset_postdata();
    else :
        ?>
        <div class="md:col-span-2 lg:col-span-3 text-center py-20 bg-white rounded-3xl border border-brand-gray shadow-sm">
            <i class="bi bi-images text-6xl text-gray-300 mb-6 block"></i>
            <h2 class="text-2xl font-black uppercase text-brand-black mb-4">Nenhum projeto encontrado</h2>
            <p class="text-gray-500">Ainda estamos atualizando nosso portfólio. Volte em breve!</p>
        </div>
        
    <?php endif;

    return ob_get_clean();
}


add_action( 'rest_api_init', function() {
    register_rest_route( 'afirma/v1', '/portfolio', array(
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => function( WP_REST_Request $request ) {
            $term = sanitize_title( $request->get_param( 'term' ) );
            return rest_ensure_response( array(
                'html' => afirma_get_portfolio_grid_html( $term ),
            ) );
        },
    ) );

    register_rest_route( 'afirma/v1', '/service-faqs/(?P<post_id>\d+)', array(
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => function( WP_REST_Request $request ) {
            $post_id = (int) $request->get_param( 'post_id' );
            $faqs = function_exists( 'afirma_get_service_faqs' ) ? afirma_get_service_faqs( $post_id ) : array();
            $raw_meta = get_post_meta( $post_id, '_afirma_service_faq', true );
            return rest_ensure_response( array(
                'post_id'   => $post_id,
                'raw_meta'  => $raw_meta,
                'faqs'      => $faqs,
                'count'     => count( $faqs ),
            ) );
        },
    ) );
} );

// =============================================================================
// 5. META BOXES NATIVAS: SERVIÇOS
// =============================================================================
add_action( 'add_meta_boxes', function() {
    add_meta_box( 'afirma_service_details', 'Detalhes do Serviço', 'afirma_render_service_metabox', 'servico', 'normal', 'high' );
} );


function afirma_render_service_metabox( $post ) {
    wp_nonce_field( 'afirma_save_service_meta', 'afirma_service_nonce' );
    $material          = get_post_meta( $post->ID, '_afirma_material', true );
    $durabilidade      = get_post_meta( $post->ID, '_afirma_durabilidade', true );
    $local_enabled     = get_post_meta( $post->ID, '_afirma_local_seo_enabled', true );
    $local_locations   = get_post_meta( $post->ID, '_afirma_local_seo_locations', true );
    $local_description = get_post_meta( $post->ID, '_afirma_local_seo_description', true );
    ?>
    <p>
        <label for="afirma_material">Material Utilizado (ex: ACM, Inox):</label><br>
        <input type="text" id="afirma_material" name="afirma_material" value="<?php echo esc_attr( $material ); ?>" class="widefat">
    </p>
    <p>
        <label for="afirma_durabilidade">Estimativa de Durabilidade:</label><br>
        <input type="text" id="afirma_durabilidade" name="afirma_durabilidade" value="<?php echo esc_attr( $durabilidade ); ?>" class="widefat">
    </p>
    <hr style="margin: 22px 0;">
    <p>
        <label>
            <input type="checkbox" name="afirma_local_seo_enabled" value="1" <?php checked( $local_enabled, '1' ); ?>>
            Exibir regiões atendidas na página do serviço
        </label>
    </p>
    <p>
        <label for="afirma_local_seo_locations"><strong>Regiões que atendemos</strong></label><br>
        <textarea id="afirma_local_seo_locations" name="afirma_local_seo_locations" rows="8" class="widefat" placeholder="Santo André | Centro, Campestre, Vila Assunção&#10;Mogi das Cruzes | Centro, César de Souza, Braz Cubas"><?php echo esc_textarea( $local_locations ); ?></textarea>
        <span class="description">Use uma cidade por linha. Opcionalmente informe bairros ou regiões depois de uma barra vertical: <code>Cidade | Bairro 1, Bairro 2</code>. O conteúdo aparece na página principal do serviço — não são criadas URLs separadas por cidade.</span>
    </p>
    <p>
        <label for="afirma_local_seo_description"><strong>Texto de apoio local</strong></label><br>
        <textarea id="afirma_local_seo_description" name="afirma_local_seo_description" rows="4" class="widefat" placeholder="Ex: Atendemos empresas, comércios e indústrias com medição técnica, fabricação e instalação na Grande São Paulo."><?php echo esc_textarea( $local_description ); ?></textarea>
        <span class="description">Texto complementar exibido na página do serviço, junto com a lista de regiões atendidas.</span>
    </p>

    <hr style="margin: 22px 0;">
    <div id="afirma-service-faq-settings">
        <h2 style="margin-bottom: 1rem; font-size: 1.1rem;">Perguntas Frequentes</h2>
        <p class="description">Adicione perguntas e respostas que serão exibidas no front-end do serviço.</p>

        <div id="afirma-service-faq-rows">
            <?php
            $service_faqs = get_post_meta( $post->ID, '_afirma_service_faq', true );
            if ( ! is_array( $service_faqs ) ) {
                $service_faqs = array();
            }
            foreach ( $service_faqs as $faq_index => $faq_item ) :
                $question = isset( $faq_item['question'] ) ? $faq_item['question'] : '';
                $answer   = isset( $faq_item['answer'] ) ? $faq_item['answer'] : '';
            ?>
                <div class="afirma-service-faq-row" style="margin-bottom:1.5rem; padding:1rem; border:1px solid #e2e8f0; border-radius:1rem; background:#fff;">
                    <p>
                        <label for="afirma_service_faq_question_<?php echo esc_attr( $faq_index ); ?>">Pergunta</label><br>
                        <input type="text" id="afirma_service_faq_question_<?php echo esc_attr( $faq_index ); ?>" name="afirma_service_faq[<?php echo esc_attr( $faq_index ); ?>][question]" value="<?php echo esc_attr( $question ); ?>" class="widefat">
                    </p>
                    <p>
                        <label for="afirma_service_faq_answer_<?php echo esc_attr( $faq_index ); ?>">Resposta</label><br>
                        <textarea id="afirma_service_faq_answer_<?php echo esc_attr( $faq_index ); ?>" name="afirma_service_faq[<?php echo esc_attr( $faq_index ); ?>][answer]" rows="6" class="widefat"><?php echo esc_textarea( $answer ); ?></textarea>
                        <small class="description">Use quebras de linha para separar parágrafos. Suporte a <code>&lt;strong&gt;</code>, <code>&lt;em&gt;</code>, <code>&lt;a&gt;</code> e listas.</small>
                    </p>
                    <p><button type="button" class="button afirma-remove-faq" style="background:#f97316; color:#fff; border:none; padding:0.7rem 1rem; border-radius:0.75rem; cursor:pointer;">Remover</button></p>
                </div>
            <?php endforeach; ?>
        </div>

        <button type="button" id="afirma-add-service-faq" class="button" style="background:#0f172a; color:#fff; border:none; padding:0.9rem 1.4rem; border-radius:0.9rem; cursor:pointer;">Adicionar Pergunta</button>
    </div>

    <template id="afirma-service-faq-template">
        <div class="afirma-service-faq-row" style="margin-bottom:1.5rem; padding:1rem; border:1px solid #e2e8f0; border-radius:1rem; background:#fff;">
            <p>
                <label>Pergunta</label><br>
                <input type="text" data-name="question" class="widefat">
            </p>
            <p>
                <label>Resposta</label><br>
                <textarea rows="6" data-name="answer" class="widefat"></textarea>
                <small class="description">Use quebras de linha para separar parágrafos. Suporte a <code>&lt;strong&gt;</code>, <code>&lt;em&gt;</code>, <code>&lt;a&gt;</code> e listas.</small>
            </p>
            <p><button type="button" class="button afirma-remove-faq" style="background:#f97316; color:#fff; border:none; padding:0.7rem 1rem; border-radius:0.75rem; cursor:pointer;">Remover</button></p>
        </div>
    </template>

    <script>
    (function() {
        var container = document.getElementById('afirma-service-faq-rows');
        var addButton = document.getElementById('afirma-add-service-faq');
        var template = document.getElementById('afirma-service-faq-template');

        function updateIndexes() {
            Array.from(container.querySelectorAll('.afirma-service-faq-row')).forEach(function(row, index) {
                Array.from(row.querySelectorAll('[data-name]')).forEach(function(field) {
                    field.name = 'afirma_service_faq[' + index + '][' + field.getAttribute('data-name') + ']';
                });
            });
        }

        container.addEventListener('click', function(event) {
            if (event.target.classList.contains('afirma-remove-faq')) {
                event.preventDefault();
                var row = event.target.closest('.afirma-service-faq-row');
                if (row) {
                    row.remove();
                    updateIndexes();
                }
            }
        });

        addButton.addEventListener('click', function(event) {
            event.preventDefault();
            var clone = template.content.cloneNode(true);
            container.appendChild(clone);
            updateIndexes();
        });

        updateIndexes();
    })();
    </script>

<?php
}

add_action( 'save_post', function( $post_id ) {
    if ( ! isset( $_POST['afirma_service_nonce'] ) || ! wp_verify_nonce( $_POST['afirma_service_nonce'], 'afirma_save_service_meta' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( get_post_type( $post_id ) !== 'servico' ) return;
    if ( isset( $_POST['afirma_material'] ) )     update_post_meta( $post_id, '_afirma_material',     sanitize_text_field( $_POST['afirma_material'] ) );
    if ( isset( $_POST['afirma_durabilidade'] ) ) update_post_meta( $post_id, '_afirma_durabilidade', sanitize_text_field( $_POST['afirma_durabilidade'] ) );
    update_post_meta( $post_id, '_afirma_local_seo_enabled', isset( $_POST['afirma_local_seo_enabled'] ) ? '1' : '0' );
    update_post_meta( $post_id, '_afirma_local_seo_locations', isset( $_POST['afirma_local_seo_locations'] ) ? sanitize_textarea_field( wp_unslash( $_POST['afirma_local_seo_locations'] ) ) : '' );
    update_post_meta( $post_id, '_afirma_local_seo_description', isset( $_POST['afirma_local_seo_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['afirma_local_seo_description'] ) ) : '' );

    if ( isset( $_POST['afirma_service_faq'] ) && is_array( $_POST['afirma_service_faq'] ) ) {
        $faqs = array();
        foreach ( $_POST['afirma_service_faq'] as $faq_item ) {
            $question = isset( $faq_item['question'] ) ? sanitize_text_field( wp_unslash( $faq_item['question'] ) ) : '';
            // Allow basic HTML in answer: p, br, strong, em, a, ul, ol, li
            $answer   = isset( $faq_item['answer'] ) ? wp_kses_post( wp_unslash( $faq_item['answer'] ) ) : '';
            if ( $question !== '' ) {
                $faqs[] = array(
                    'question' => $question,
                    'answer'   => $answer,
                );
            }
        }

        if ( ! empty( $faqs ) ) {
            update_post_meta( $post_id, '_afirma_service_faq', $faqs );
        } else {
            delete_post_meta( $post_id, '_afirma_service_faq' );
        }
    } else {
        delete_post_meta( $post_id, '_afirma_service_faq' );
    }
} );

function afirma_get_service_faqs( $post_id ) {
    $faqs = get_post_meta( $post_id, '_afirma_service_faq', true );
    if ( ! is_array( $faqs ) ) {
        return array();
    }

    return array_values( array_filter( array_map( function( $faq ) {
        return array(
            'question' => isset( $faq['question'] ) ? sanitize_text_field( $faq['question'] ) : '',
            'answer'   => isset( $faq['answer'] ) ? wp_kses_post( $faq['answer'] ) : '',
        );
    }, $faqs ), function( $faq ) {
        // Only return FAQs that have at least a question
        return $faq['question'] !== '';
    } ) );
}

function afirma_get_service_locations( $post_id ) {
    if ( get_post_meta( $post_id, '_afirma_local_seo_enabled', true ) !== '1' ) {
        return array();
    }

    $raw = get_post_meta( $post_id, '_afirma_local_seo_locations', true );
    if ( ! $raw ) {
        return array();
    }

    $locations = array();
    $lines = preg_split( '/\r\n|\r|\n/', $raw );

    foreach ( $lines as $line ) {
        $line = trim( $line );
        if ( $line === '' ) {
            continue;
        }

        $parts = array_map( 'trim', explode( '|', $line, 2 ) );
        $city = sanitize_text_field( $parts[0] );
        if ( $city === '' ) {
            continue;
        }

        $slug = sanitize_title( $city );
        $locations[ $slug ] = array(
            'name'          => $city,
            'neighborhoods' => isset( $parts[1] ) ? sanitize_text_field( $parts[1] ) : '',
        );
    }

    return $locations;
}

function afirma_get_current_service_location() {
    if ( ! is_singular( 'servico' ) ) {
        return null;
    }

    $city_slug = get_query_var( 'afirma_service_city' );
    if ( ! $city_slug ) {
        return null;
    }

    $locations = afirma_get_service_locations( get_the_ID() );
    return isset( $locations[ $city_slug ] ) ? $locations[ $city_slug ] : null;
}

function afirma_is_service_local_page() {
    return (bool) afirma_get_current_service_location();
}

function afirma_get_service_local_url( $post_id, $city_slug ) {
    return trailingslashit( trailingslashit( get_permalink( $post_id ) ) . sanitize_title( $city_slug ) );
}

function afirma_get_service_local_title( $post_id = null, $location = null ) {
    $post_id = $post_id ?: get_the_ID();
    $location = $location ?: afirma_get_current_service_location();
    if ( ! $location ) {
        return get_the_title( $post_id );
    }

    return sprintf( '%s em %s', get_the_title( $post_id ), $location['name'] );
}

function afirma_get_service_local_description( $post_id = null, $location = null ) {
    $post_id = $post_id ?: get_the_ID();
    $location = $location ?: afirma_get_current_service_location();
    if ( ! $location ) {
        return '';
    }

    $service = get_the_title( $post_id );
    $city = $location['name'];
    return sprintf(
        '%s em %s com fabricação, acabamento premium e instalação técnica. Atendimento para empresas, comércios e fachadas na região.',
        $service,
        $city
    );
}

add_action( 'init', function() {
    add_rewrite_rule( '^servicos/([^/]+)/([^/]+)/?$', 'index.php?post_type=servico&name=$matches[1]&afirma_service_city=$matches[2]', 'top' );
} );

add_filter( 'query_vars', function( $vars ) {
    $vars[] = 'afirma_service_city';
    return $vars;
} );

add_action( 'template_redirect', function() {
    $city_slug = get_query_var( 'afirma_service_city' );
    if ( ! $city_slug || ! is_singular( 'servico' ) ) {
        return;
    }

    wp_safe_redirect( get_permalink(), 301 );
    exit;
}, 5 );

add_filter( 'document_title_parts', function( $parts ) {
    $location = afirma_get_current_post_location();
    if ( $location ) {
        $parts['title'] = afirma_get_post_local_title( get_the_ID(), $location );
    }
    return $parts;
} );

// =============================================================================
// 6. SEO TÉCNICO: SITEMAP INDEX (ESTRUTURA DE ELITE)
// =============================================================================

/**
 * Scheme da requisição atual (com suporte a proxy/CDN).
 */
function afirma_get_request_scheme() {
    if ( is_ssl() ) {
        return 'https';
    }
    if ( ! empty( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ) {
        $proto = strtolower( strtok( (string) $_SERVER['HTTP_X_FORWARDED_PROTO'], ',' ) );
        if ( in_array( $proto, array( 'https', 'http' ), true ) ) {
            return $proto;
        }
    }
    if ( ! empty( $_SERVER['REQUEST_SCHEME'] ) ) {
        $scheme = strtolower( (string) $_SERVER['REQUEST_SCHEME'] );
        if ( in_array( $scheme, array( 'https', 'http' ), true ) ) {
            return $scheme;
        }
    }
    return 'http';
}

/**
 * Host da requisição atual.
 */
function afirma_get_request_host() {
    if ( ! empty( $_SERVER['HTTP_HOST'] ) ) {
        return strtolower( preg_replace( '/:\d+$/', '', (string) $_SERVER['HTTP_HOST'] ) );
    }
    $home = wp_parse_url( home_url() );
    return isset( $home['host'] ) ? $home['host'] : '';
}

/**
 * Monta URL absoluta com domínio e protocolo da requisição atual.
 */
function afirma_get_dynamic_url( $path = '/' ) {
    $host = afirma_get_request_host();
    if ( '' === $host ) {
        return home_url( $path );
    }

    $scheme = afirma_get_request_scheme();
    $path   = '/' . ltrim( (string) $path, '/' );

    return $scheme . '://' . $host . ( '/' === $path ? '/' : $path );
}

/**
 * Normaliza qualquer URL para o domínio/protocolo da requisição atual.
 */
function afirma_to_dynamic_url( $url ) {
    if ( ! is_string( $url ) || '' === $url ) {
        return $url;
    }

    $parts = wp_parse_url( $url );
    if ( empty( $parts['path'] ) ) {
        return $url;
    }

    $dynamic = afirma_get_dynamic_url( $parts['path'] );
    if ( ! empty( $parts['query'] ) ) {
        $dynamic .= '?' . $parts['query'];
    }
    if ( ! empty( $parts['fragment'] ) ) {
        $dynamic .= '#' . $parts['fragment'];
    }

    return $dynamic;
}

add_filter( 'wp_sitemaps_enabled', '__return_false' );

add_action( 'init', function() {
    add_rewrite_rule( 'sitemap\.xml$', 'index.php?afirma_sitemap=index', 'top' );
    add_rewrite_rule( 'sitemap-([a-z0-9-]+)\.xml$', 'index.php?afirma_sitemap=$matches[1]', 'top' );
    add_rewrite_rule( 'robots\.txt$', 'index.php?afirma_robots=1', 'top' );
    add_rewrite_rule( 'llms\.txt$', 'index.php?afirma_llms=1', 'top' );

    $seo_rules_version = '2';
    if ( get_option( 'afirma_seo_rules_version' ) !== $seo_rules_version ) {
        flush_rewrite_rules( false );
        update_option( 'afirma_seo_rules_version', $seo_rules_version );
    }
}, 20 );

add_filter( 'query_vars', function( $vars ) {
    $vars[] = 'afirma_sitemap';
    $vars[] = 'afirma_robots';
    $vars[] = 'afirma_llms';
    return $vars;
} );

/**
 * Declaração XML segura (evita que o PHP interprete "<?xml" no deploy).
 */
function afirma_xml_declaration() {
    return '<' . '?xml version="1.0" encoding="UTF-8"?' . '>';
}

/**
 * Limpa qualquer saída anterior antes de robots/sitemap.
 */
function afirma_seo_files_clean_output() {
    while ( ob_get_level() > 0 ) {
        ob_end_clean();
    }
}

function afirma_is_seo_file_request() {
    return (bool) get_query_var( 'afirma_robots' ) || (bool) get_query_var( 'afirma_sitemap' ) || (bool) get_query_var( 'afirma_llms' );
}

function afirma_serve_robots_txt() {
    afirma_seo_files_clean_output();
    status_header( 200 );
    nocache_headers();
    header( 'Content-Type: text/plain; charset=utf-8' );
    echo "User-agent: *\n";
    echo "Allow: /\n";
    echo "Disallow: /wp-admin/\n";
    echo "Disallow: /wp-includes/\n";
    echo "\nSitemap: " . esc_url( afirma_get_dynamic_url( '/sitemap.xml' ) ) . "\n";
    exit;
}

function afirma_llms_append_entry( &$lines, $title, $url ) {
    $title = trim( wp_strip_all_tags( (string) $title ) );
    if ( is_wp_error( $url ) || is_array( $url ) || is_object( $url ) ) {
        return;
    }

    $url = trim( (string) $url );

    if ( '' === $title || '' === $url ) {
        return;
    }

    $lines[] = '- [' . $title . '](' . esc_url( $url ) . ')';
}

function afirma_llms_append_section( &$lines, $title, array $entries ) {
    $entries = array_values( array_filter( $entries ) );

    if ( empty( $entries ) ) {
        return;
    }

    $lines[] = '';
    $lines[] = '## ' . trim( wp_strip_all_tags( (string) $title ) );

    foreach ( $entries as $entry ) {
        if ( empty( $entry['title'] ) || empty( $entry['url'] ) ) {
            continue;
        }
        afirma_llms_append_entry( $lines, $entry['title'], $entry['url'] );
    }
}

function afirma_llms_get_page_link_by_path( $path ) {
    $page = get_page_by_path( $path );
    if ( $page instanceof WP_Post ) {
        return get_permalink( $page->ID );
    }
    return '';
}

function afirma_build_llms_txt() {
    $lines = array();
    $site_name = wp_strip_all_tags( get_bloginfo( 'name' ) );
    $site_desc = trim( wp_strip_all_tags( get_bloginfo( 'description' ) ) );

    $lines[] = '# ' . $site_name;
    $lines[] = '';
    $lines[] = 'Generated dynamically by the theme, this is an llms.txt file, meant for consumption by LLMs.';
    if ( '' !== $site_desc ) {
        $lines[] = $site_desc;
    }

    $pages = array();

    $page_for_posts = (int) get_option( 'page_for_posts' );
    if ( $page_for_posts ) {
        $pages[] = array(
            'title' => get_the_title( $page_for_posts ),
            'url'   => get_permalink( $page_for_posts ),
        );
    } else {
        $blog_page = afirma_llms_get_page_link_by_path( 'blog' );
        if ( $blog_page ) {
            $pages[] = array(
                'title' => 'Blog',
                'url'   => $blog_page,
            );
        }
    }

    $pages[] = array(
        'title' => 'Orçamento',
        'url'   => afirma_llms_get_page_link_by_path( 'orcamento' ),
    );
    $pages[] = array(
        'title' => 'Portfólio',
        'url'   => get_post_type_archive_link( 'portfolio' ),
    );
    $pages[] = array(
        'title' => 'Sobre nós',
        'url'   => afirma_llms_get_page_link_by_path( 'sobre-nos' ),
    );
    $pages[] = array(
        'title' => 'Contato',
        'url'   => afirma_llms_get_page_link_by_path( 'contato' ),
    );

    afirma_llms_append_section( $lines, 'Páginas', $pages );

    $posts = get_posts( array(
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 10,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'no_found_rows'  => true,
    ) );
    $post_entries = array();
    foreach ( $posts as $post ) {
        $post_entries[] = array(
            'title' => get_the_title( $post->ID ),
            'url'   => get_permalink( $post->ID ),
        );
    }
    afirma_llms_append_section( $lines, 'Posts', $post_entries );

    $services = get_posts( array(
        'post_type'      => 'servico',
        'post_status'    => 'publish',
        'posts_per_page' => 20,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'no_found_rows'  => true,
    ) );
    $service_entries = array();
    foreach ( $services as $service ) {
        $service_entries[] = array(
            'title' => get_the_title( $service->ID ),
            'url'   => get_permalink( $service->ID ),
        );
    }
    afirma_llms_append_section( $lines, 'Serviços', $service_entries );

    $portfolio_items = get_posts( array(
        'post_type'      => 'portfolio',
        'post_status'    => 'publish',
        'posts_per_page' => 20,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'no_found_rows'  => true,
    ) );
    $portfolio_entries = array();
    foreach ( $portfolio_items as $portfolio ) {
        $portfolio_entries[] = array(
            'title' => get_the_title( $portfolio->ID ),
            'url'   => get_permalink( $portfolio->ID ),
        );
    }
    afirma_llms_append_section( $lines, 'Portfólio', $portfolio_entries );

    $categories = get_categories( array(
        'hide_empty' => true,
    ) );
    $category_entries = array();
    foreach ( $categories as $category ) {
        $category_entries[] = array(
            'title' => $category->name,
            'url'   => get_category_link( $category->term_id ),
        );
    }
    afirma_llms_append_section( $lines, 'Categorias', $category_entries );

    $portfolio_terms = get_terms( array(
        'taxonomy'   => 'categoria_portfolio',
        'hide_empty' => true,
    ) );
    if ( is_wp_error( $portfolio_terms ) ) {
        $portfolio_terms = array();
    }

    $portfolio_category_entries = array();
    foreach ( $portfolio_terms as $term ) {
        $term_link = get_term_link( $term );
        if ( is_wp_error( $term_link ) ) {
            continue;
        }
        $portfolio_category_entries[] = array(
            'title' => $term->name,
            'url'   => $term_link,
        );
    }
    afirma_llms_append_section( $lines, 'Categorias do Portfólio', $portfolio_category_entries );

    $lines[] = '';
    $lines[] = '## Optional';
    $lines[] = '- [Sitemap index](' . esc_url( afirma_get_dynamic_url( '/sitemap.xml' ) ) . ')';

    return implode( "\n", $lines ) . "\n";
}

function afirma_serve_llms_txt() {
    afirma_seo_files_clean_output();
    status_header( 200 );
    nocache_headers();
    header( 'Content-Type: text/plain; charset=utf-8' );
    echo afirma_build_llms_txt();
    exit;
}

/**
 * Detecta robots.txt, llms.txt e sitemaps pela URL (funciona sem depender de rewrite rules).
 */
function afirma_get_seo_request_type() {
    $path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
    $path = trim( (string) $path, '/' );

    if ( 'robots.txt' === $path ) {
        return 'robots';
    }
    if ( 'llms.txt' === $path ) {
        return 'llms';
    }
    if ( 'sitemap.xml' === $path ) {
        return 'sitemap:index';
    }
    if ( preg_match( '/^sitemap-([a-z0-9-]+)\.xml$/', $path, $matches ) ) {
        return 'sitemap:' . $matches[1];
    }

    return '';
}

add_filter( 'do_parse_request', function( $do_parse, $wp ) {
    $seo_type = afirma_get_seo_request_type();
    if ( '' === $seo_type ) {
        return $do_parse;
    }

    if ( 'robots' === $seo_type ) {
        afirma_serve_robots_txt();
    } elseif ( 'llms' === $seo_type ) {
        afirma_serve_llms_txt();
    } elseif ( 0 === strpos( $seo_type, 'sitemap:' ) ) {
        afirma_serve_sitemap( substr( $seo_type, 8 ) );
    }

    return $do_parse;
}, 0, 2 );

function afirma_serve_sitemap( $type = null ) {
    if ( null === $type ) {
        $type = get_query_var( 'afirma_sitemap' );
    }
    if ( ! $type ) {
        return;
    }

    afirma_seo_files_clean_output();
    status_header( 200 );
    nocache_headers();
    header( 'Content-Type: application/xml; charset=UTF-8' );

    if ( 'index' === $type ) {
        echo afirma_xml_declaration();
        echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ( array( 'page', 'post', 'servico', 'category' ) as $map ) {
            echo '<sitemap>';
            echo '<loc>' . esc_url( afirma_get_dynamic_url( "/sitemap-{$map}.xml" ) ) . '</loc>';
            echo '<lastmod>' . esc_html( gmdate( 'c' ) ) . '</lastmod>';
            echo '</sitemap>';
        }
        echo '</sitemapindex>';
        exit;
    }

    if ( in_array( $type, array( 'post', 'page', 'servico' ), true ) ) {
        $posts = get_posts( array(
            'post_type'      => $type,
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'no_found_rows'  => true,
        ) );

        echo afirma_xml_declaration();
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

        foreach ( $posts as $post ) {
            $is_home = ( (int) $post->ID === (int) get_option( 'page_on_front' ) );
            echo '<url>';
            echo '<loc>' . esc_url( afirma_to_dynamic_url( get_permalink( $post->ID ) ) ) . '</loc>';
            echo '<lastmod>' . esc_html( get_the_modified_date( 'c', $post->ID ) ) . '</lastmod>';
            echo '<changefreq>' . ( $is_home ? 'daily' : 'weekly' ) . '</changefreq>';
            echo '<priority>' . ( $is_home ? '1.0' : ( 'servico' === $type ? '0.9' : '0.7' ) ) . '</priority>';

            if ( has_post_thumbnail( $post->ID ) ) {
                echo '<image:image>';
                echo '<image:loc>' . esc_url( afirma_to_dynamic_url( get_the_post_thumbnail_url( $post->ID, 'full' ) ) ) . '</image:loc>';
                echo '<image:title>' . esc_html( $post->post_title ) . '</image:title>';
                echo '</image:image>';
            }
            echo '</url>';

            if ( 'post' === $type || 'page' === $type ) {
                $locations = afirma_get_post_locations( $post->ID );
                foreach ( $locations as $city_slug => $location ) {
                    echo '<url>';
                    echo '<loc>' . esc_url( afirma_to_dynamic_url( afirma_get_post_local_url( $post->ID, $city_slug ) ) ) . '</loc>';
                    echo '<lastmod>' . esc_html( get_the_modified_date( 'c', $post->ID ) ) . '</lastmod>';
                    echo '<changefreq>weekly</changefreq>';
                    echo '<priority>' . ( 'page' === $type ? '0.8' : '0.7' ) . '</priority>';
                    if ( has_post_thumbnail( $post->ID ) ) {
                        echo '<image:image>';
                        echo '<image:loc>' . esc_url( afirma_to_dynamic_url( get_the_post_thumbnail_url( $post->ID, 'full' ) ) ) . '</image:loc>';
                        echo '<image:title>' . esc_html( afirma_get_post_local_title( $post->ID, $location ) ) . '</image:title>';
                        echo '</image:image>';
                    }
                    echo '</url>';
                }
            }
        }
        echo '</urlset>';
        exit;
    }

    if ( 'category' === $type ) {
        $terms = get_terms( array(
            'taxonomy'   => 'category',
            'hide_empty' => true,
        ) );
        if ( is_wp_error( $terms ) ) {
            $terms = array();
        }

        echo afirma_xml_declaration();
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ( $terms as $term ) {
            $link = get_term_link( $term );
            if ( is_wp_error( $link ) ) {
                continue;
            }
            echo '<url>';
            echo '<loc>' . esc_url( afirma_to_dynamic_url( $link ) ) . '</loc>';
            echo '<changefreq>weekly</changefreq>';
            echo '<priority>0.5</priority>';
            echo '</url>';
        }
        echo '</urlset>';
        exit;
    }
}

add_action( 'template_redirect', function () {
    if ( get_query_var( 'afirma_robots' ) ) {
        afirma_serve_robots_txt();
    }
    if ( get_query_var( 'afirma_sitemap' ) ) {
        afirma_serve_sitemap();
    }
    if ( get_query_var( 'afirma_llms' ) ) {
        afirma_serve_llms_txt();
    }
}, -999 );

// =============================================================================
// 7. BREADCRUMBS PREMIUM (SEO & UX)
// =============================================================================
function afirma_breadcrumbs( $args = array() ) {
    if ( is_front_page() ) {
        return;
    }

    $args = wp_parse_args( $args, array(
        'variant' => 'light',
    ) );

    $is_dark      = ( 'dark' === $args['variant'] );
    $nav_class    = $is_dark ? 'afirma-breadcrumbs--dark mb-6' : 'mb-8';
    $link_class   = $is_dark ? 'afirma-breadcrumbs__link text-white/55 hover:text-brand-orange' : 'afirma-breadcrumbs__link text-gray-400 hover:text-brand-orange';
    $sep_class    = $is_dark ? 'afirma-breadcrumbs__sep text-white/25' : 'afirma-breadcrumbs__sep text-gray-300';
    $current_class = 'afirma-breadcrumbs__current text-brand-orange';

    echo '<nav class="flex ' . esc_attr( $nav_class ) . ' overflow-x-auto whitespace-nowrap pb-1 no-scrollbar" aria-label="Breadcrumb">';
    echo '<ol class="inline-flex items-center space-x-1 md:space-x-3 text-[10px] font-bold uppercase tracking-widest">';

    echo '<li class="inline-flex items-center">';
    echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="' . esc_attr( $link_class ) . ' transition-colors flex items-center gap-2">';
    echo '<i class="bi bi-house-door-fill text-xs" aria-hidden="true"></i> Home';
    echo '</a>';
    echo '</li>';

    if ( is_home() || is_singular( 'post' ) || is_category() || is_tag() ) {
        echo '<li><div class="flex items-center"><i class="bi bi-chevron-right text-[8px] ' . esc_attr( $sep_class ) . ' mx-2" aria-hidden="true"></i>';
        echo '<a href="' . esc_url( get_post_type_archive_link( 'post' ) ) . '" class="' . esc_attr( $link_class ) . ' transition-colors">Blog de Conhecimento</a>';
        echo '</div></li>';

        if ( is_category() ) {
            echo '<li aria-current="page"><div class="flex items-center"><i class="bi bi-chevron-right text-[8px] ' . esc_attr( $sep_class ) . ' mx-2" aria-hidden="true"></i>';
            echo '<span class="' . esc_attr( $current_class ) . '">' . esc_html( single_cat_title( '', false ) ) . '</span>';
            echo '</div></li>';
        }
    }

    $servicos_archive = get_post_type_archive_link( 'servico' );

    if ( is_post_type_archive( 'servico' ) ) {
        echo '<li aria-current="page"><div class="flex items-center"><i class="bi bi-chevron-right text-[8px] ' . esc_attr( $sep_class ) . ' mx-2" aria-hidden="true"></i>';
        echo '<span class="' . esc_attr( $current_class ) . '">' . esc_html__( 'Serviços', 'grupoafirma' ) . '</span>';
        echo '</div></li>';
    } elseif ( is_singular( 'servico' ) ) {
        echo '<li><div class="flex items-center"><i class="bi bi-chevron-right text-[8px] ' . esc_attr( $sep_class ) . ' mx-2" aria-hidden="true"></i>';
        echo '<a href="' . esc_url( $servicos_archive ?: home_url( '/#servicos' ) ) . '" class="' . esc_attr( $link_class ) . ' transition-colors">' . esc_html__( 'Serviços', 'grupoafirma' ) . '</a>';
        echo '</div></li>';
    }

    if ( is_singular() && ! is_singular( 'post' ) ) {
        echo '<li aria-current="page"><div class="flex items-center"><i class="bi bi-chevron-right text-[8px] ' . esc_attr( $sep_class ) . ' mx-2" aria-hidden="true"></i>';
        $breadcrumb_title = get_the_title();
        echo '<span class="' . esc_attr( $current_class ) . ' truncate max-w-[150px] md:max-w-md">' . esc_html( $breadcrumb_title ) . '</span>';
        echo '</div></li>';
    } elseif ( is_singular( 'post' ) ) {
        echo '<li aria-current="page"><div class="flex items-center"><i class="bi bi-chevron-right text-[8px] ' . esc_attr( $sep_class ) . ' mx-2" aria-hidden="true"></i>';
        echo '<span class="' . esc_attr( $current_class ) . ' truncate max-w-[150px] md:max-w-md">' . esc_html( get_the_title() ) . '</span>';
        echo '</div></li>';
    }

    echo '</ol>';
    echo '</nav>';
}

/**
 * Retorna argumentos do banner de serviço para o post atual.
 *
 * @param int|null $post_id Post ID.
 * @return array
 */
function afirma_get_service_banner_args( $post_id = null ) {
    $post_id = $post_id ?: get_the_ID();
    $title   = get_the_title( $post_id );
    $badge   = __( 'Serviço', 'grupoafirma' );

    $material = get_post_meta( $post_id, '_afirma_material', true );
    $subtitle = $material ? sprintf( __( 'Material: %s', 'grupoafirma' ), $material ) : wp_trim_words( get_the_excerpt( $post_id ), 18, '…' );

    $image_url = get_the_post_thumbnail_url( $post_id, 'full' );
    $image_alt = $title;

    return array(
        'title'     => $title,
        'subtitle'  => $subtitle,
        'badge'     => $badge,
        'image_url' => $image_url ?: '',
        'image_alt' => $image_alt,
    );
}

/**
 * Retorna argumentos do banner para posts do blog.
 *
 * @param int|null $post_id Post ID.
 * @return array
 */
function afirma_get_post_banner_args( $post_id = null ) {
    $post_id = $post_id ?: get_the_ID();
    $title   = get_the_title( $post_id );
    $badge   = __( 'Blog', 'grupoafirma' );

    if ( function_exists( 'afirma_is_post_local_page' ) && afirma_is_post_local_page() ) {
        if ( function_exists( 'afirma_get_post_local_title' ) ) {
            $title = afirma_get_post_local_title( $post_id );
        }
        $badge = __( 'Atendimento Local', 'grupoafirma' );
    } else {
        $categories = get_the_category( $post_id );
        if ( ! empty( $categories ) ) {
            $badge = $categories[0]->name;
        }
    }

    $subtitle = wp_trim_words( get_the_excerpt( $post_id ), 18, '…' );

    $image_url = get_the_post_thumbnail_url( $post_id, 'full' );
    $image_alt = $title;

    return array(
        'title'     => $title,
        'subtitle'  => $subtitle,
        'badge'     => $badge,
        'image_url' => $image_url ?: '',
        'image_alt' => $image_alt,
    );
}

// =============================================================================
// 8. PAINEL DE CONFIGURAÇÕES AFIRMA (PREMIUM - TAILWIND + ALPINE + AJAX)
// =============================================================================

// Enfileira assets apenas na nossa página de configurações (sem CDNs)
add_action( 'admin_enqueue_scripts', function( $hook ) {
    if ( 'appearance_page_afirma-settings' !== $hook ) return;
    wp_enqueue_media();
    // Alpine.js — local
    $theme_uri   = get_template_directory_uri();
    $theme_dir   = get_template_directory();
    $bootstrap_icons_source = get_option( 'afirma_bootstrap_icons_source', 'local' );
    if ( 'cdn' === $bootstrap_icons_source ) {
        wp_enqueue_style(
            'bootstrap-icons',
            'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css',
            array(),
            '1.13.1'
        );
    } elseif ( 'disabled' !== $bootstrap_icons_source ) {
        $bootstrap_icons_path = $theme_dir . '/bootstrap-icons.min.css';
        wp_enqueue_style(
            'bootstrap-icons',
            $theme_uri . '/bootstrap-icons.min.css',
            array(),
            file_exists( $bootstrap_icons_path ) ? filemtime( $bootstrap_icons_path ) : '1.13.1'
        );
    }
    $alpine_path = $theme_dir . '/assets/js/alpine.min.js';
    $alpine_ver  = file_exists( $alpine_path ) ? filemtime( $alpine_path ) : '3.14.1';
    wp_enqueue_script( 'alpinejs-admin', $theme_uri . '/assets/js/alpine.min.js', array(), $alpine_ver, true );
    echo '<style>
        #afirma-admin-app .afirma-admin-sidebar {
            position: sticky;
            top: calc(32px + 1.5rem);
            align-self: flex-start;
            max-height: calc(100vh - 32px - 3rem);
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        #afirma-admin-app .afirma-admin-sidebar::-webkit-scrollbar { width: 4px; }
        #afirma-admin-app .afirma-admin-sidebar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        @media screen and (max-width: 782px) {
            #afirma-admin-app .afirma-admin-sidebar {
                position: static;
                max-height: none;
                overflow-y: visible;
            }
        }
    </style>';
} );

add_action( 'admin_menu', 'afirma_add_settings_page' );
function afirma_add_settings_page() {
    add_theme_page(
        'Configurações AFIRMA',
        'Configurações AFIRMA',
        'manage_options',
        'afirma-settings',
        'afirma_render_settings_page'
    );
}

add_action( 'admin_init', 'afirma_register_tracking_settings' );
function afirma_register_tracking_settings() {
    register_setting( 'afirma_settings', 'afirma_gtm_id', array(
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '',
    ) );
    register_setting( 'afirma_settings', 'afirma_ga_id', array(
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '',
    ) );
    register_setting( 'afirma_settings', 'afirma_custom_head_code', array(
        'type'              => 'string',
        'sanitize_callback' => 'afirma_sanitize_tracking_code',
        'default'           => '',
    ) );
    register_setting( 'afirma_settings', 'afirma_custom_body_code', array(
        'type'              => 'string',
        'sanitize_callback' => 'afirma_sanitize_tracking_code',
        'default'           => '',
    ) );
    register_setting( 'afirma_settings', 'afirma_bootstrap_icons_source', array(
        'type'              => 'string',
        'sanitize_callback' => 'afirma_sanitize_bootstrap_icons_source',
        'default'           => 'local',
    ) );
}

// REST API para salvar configurações via AJAX
add_action( 'rest_api_init', function () {
    register_rest_route( 'afirma/v1', '/settings', array(
        'methods' => 'POST',
        'callback' => 'afirma_save_settings_rest',
        'permission_callback' => function () {
            return current_user_can( 'manage_options' );
        }
    ) );

    register_rest_route( 'afirma/v1', '/flush-sitemaps', array(
        'methods' => 'POST',
        'callback' => 'afirma_flush_sitemaps_rest',
        'permission_callback' => function () {
            return current_user_can( 'manage_options' );
        }
    ) );
} );

function afirma_flush_sitemaps_rest() {
    flush_rewrite_rules( false );
    afirma_seo_files_clean_output();
    return new WP_REST_Response( array( 'success' => true, 'message' => 'Sitemaps, llms.txt e permalinks atualizados com sucesso!' ), 200 );
}

function afirma_save_settings_rest( $request ) {
    $params = $request->get_json_params();
    $tracking_ids = array( 'afirma_gtm_id', 'afirma_ga_id' );
    $tracking_codes = array( 'afirma_custom_head_code', 'afirma_custom_body_code' );
    $enum_settings = array( 'afirma_bootstrap_icons_source' );

    foreach ( $params as $key => $value ) {
        if ( strpos( $key, 'afirma_' ) !== 0 ) {
            continue;
        }
        if ( in_array( $key, $tracking_ids, true ) ) {
            update_option( $key, sanitize_text_field( $value ) );
        } elseif ( in_array( $key, $tracking_codes, true ) ) {
            update_option( $key, afirma_sanitize_tracking_code( $value ) );
        } elseif ( in_array( $key, $enum_settings, true ) ) {
            update_option( $key, afirma_sanitize_bootstrap_icons_source( $value ) );
        } elseif ( 'afirma_favicon_id' === $key ) {
            $fid = absint( $value );
            update_option( $key, $fid );
            if ( $fid ) {
                update_option( 'afirma_favicon', esc_url_raw( wp_get_attachment_url( $fid ) ?: '' ) );
                afirma_sync_site_icon_from_favicon( $fid );
            }
        } elseif ( 'afirma_favicon' === $key ) {
            update_option( $key, esc_url_raw( $value ) );
        } elseif ( 'afirma_chatbot_avatar_id' === $key ) {
            $aid = absint( $value );
            update_option( $key, $aid );
            if ( $aid ) {
                update_option( 'afirma_chatbot_avatar', esc_url_raw( wp_get_attachment_url( $aid ) ?: '' ) );
            }
        } elseif ( 'afirma_chatbot_avatar' === $key ) {
            update_option( $key, esc_url_raw( $value ) );
        } else {
            update_option( $key, $value );
        }
    }
    return new WP_REST_Response( array( 'success' => true, 'message' => 'Configurações salvas com sucesso!' ), 200 );
}

function afirma_render_settings_page() {
    $settings = array(
        'afirma_whatsapp_number' => get_option('afirma_whatsapp_number', ''),
        'afirma_contact_email'   => get_option('afirma_contact_email', ''),
        'afirma_address'         => get_option('afirma_address', ''),
        'afirma_chatbot_avatar'  => get_option('afirma_chatbot_avatar', ''),
        'afirma_chatbot_avatar_id' => (int) get_option('afirma_chatbot_avatar_id', 0 ),
        'afirma_smtp_host'       => get_option('afirma_smtp_host', ''),
        'afirma_smtp_port'       => get_option('afirma_smtp_port', '587'),
        'afirma_smtp_user'       => get_option('afirma_smtp_user', ''),
        'afirma_smtp_pass'       => get_option('afirma_smtp_pass', ''),
        'afirma_smtp_secure'     => get_option('afirma_smtp_secure', 'tls'),
        // SEO
        'afirma_seo_keywords'    => get_option('afirma_seo_keywords', ''),
        'afirma_seo_description' => get_option('afirma_seo_description', ''),
        'afirma_seo_image'       => get_option('afirma_seo_image', ''),
        'afirma_favicon'         => get_option('afirma_favicon', ''),
        'afirma_favicon_id'      => (int) get_option('afirma_favicon_id', 0 ),
        'afirma_google_verify'   => get_option('afirma_google_verify', ''),
        'afirma_bing_verify'     => get_option('afirma_bing_verify', ''),
        // Tracking & Pixels
        'afirma_gtm_id'          => get_option( 'afirma_gtm_id', '' ),
        'afirma_ga_id'           => get_option( 'afirma_ga_id', '' ),
        'afirma_custom_head_code'=> get_option( 'afirma_custom_head_code', '' ),
        'afirma_custom_body_code'=> get_option( 'afirma_custom_body_code', '' ),
        'afirma_bootstrap_icons_source' => get_option( 'afirma_bootstrap_icons_source', 'local' ),
        'afirma_social_instagram'=> get_option('afirma_social_instagram', ''),
        'afirma_social_facebook' => get_option('afirma_social_facebook', ''),
        'afirma_social_linkedin' => get_option('afirma_social_linkedin', ''),
        // Performance
        'afirma_enable_cache'    => get_option('afirma_enable_cache', ''),
        'afirma_cache_duration'  => get_option('afirma_cache_duration', '3600'),
        // Newsletter
        'afirma_newsletter_title'=> get_option('afirma_newsletter_title', 'Receba Atualizações'),
        'afirma_newsletter_desc' => get_option('afirma_newsletter_desc', 'Receba estratégias de comunicação visual e sinalização de alto impacto diretamente no seu e-mail.'),
    );
    ?>
    <!-- Quill Rich Text Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

    <div id="afirma-admin-app" 
         x-data="{ 
            settings: <?php echo esc_attr( json_encode($settings) ); ?>,
            loading: false,
            tab: 'geral',
            toasts: [],
            addToast(msg, type = 'success') {
                const id = Date.now();
                this.toasts.push({ id, msg, type });
                setTimeout(() => this.toasts = this.toasts.filter(t => t.id !== id), 3000);
            },
            async save() {
                this.loading = true;
                try {
                    const response = await fetch('<?php echo esc_url( rest_url('afirma/v1/settings') ); ?>', {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/json',
                            'X-WP-Nonce': '<?php echo wp_create_nonce('wp_rest'); ?>'
                        },
                        body: JSON.stringify(this.settings)
                    });
                    const res = await response.json();
                    this.addToast(res.message);
                } catch (e) {
                    this.addToast('Erro ao salvar as configurações', 'error');
                }
                this.loading = false;
            },
            async clearCache() {
                this.loading = true;
                try {
                    const response = await fetch('<?php echo esc_url( rest_url('afirma/v1/clear-cache') ); ?>', {
                        method: 'POST',
                        headers: { 
                            'X-WP-Nonce': '<?php echo wp_create_nonce('wp_rest'); ?>'
                        }
                    });
                    const res = await response.json();
                    this.addToast(res.message);
                } catch (e) {
                    this.addToast('Erro ao limpar cache', 'error');
                }
                this.loading = false;
            },
            async flushSitemaps() {
                this.loading = true;
                try {
                    const response = await fetch('<?php echo esc_url( rest_url('afirma/v1/flush-sitemaps') ); ?>', {
                        method: 'POST',
                        headers: { 
                            'X-WP-Nonce': '<?php echo wp_create_nonce('wp_rest'); ?>'
                        }
                    });
                    const res = await response.json();
                    this.addToast(res.message);
                } catch (e) {
                    this.addToast('Erro ao atualizar sitemaps', 'error');
                }
                this.loading = false;
            },
            openMediaLibrary() {
                const frame = wp.media({
                    title: 'Selecionar Imagem SEO',
                    button: { text: 'Usar esta imagem' },
                    multiple: false
                });
                frame.on('select', () => {
                    const attachment = frame.state().get('selection').first().toJSON();
                    this.settings.afirma_seo_image = attachment.url;
                });
                frame.open();
            },
            openFaviconLibrary() {
                const frame = wp.media({
                    title: 'Selecionar Favicon',
                    button: { text: 'Usar como favicon' },
                    multiple: false
                });
                frame.on('select', () => {
                    const attachment = frame.state().get('selection').first().toJSON();
                    this.settings.afirma_favicon = attachment.url;
                    this.settings.afirma_favicon_id = attachment.id;
                });
                frame.open();
            },
            openChatbotAvatarLibrary() {
                const frame = wp.media({
                    title: 'Foto de perfil do Chatbot',
                    button: { text: 'Usar esta imagem' },
                    multiple: false
                });
                frame.on('select', () => {
                    const attachment = frame.state().get('selection').first().toJSON();
                    this.settings.afirma_chatbot_avatar = attachment.url;
                    this.settings.afirma_chatbot_avatar_id = attachment.id;
                });
                frame.open();
            },
            async deleteSubscriber(id) {
                if(!confirm('Tem certeza que deseja remover este inscrito?')) return;
                this.loading = true;
                try {
                    const response = await fetch('<?php echo esc_url( rest_url('afirma/v1/newsletter/delete') ); ?>/' + id, {
                        method: 'DELETE',
                        headers: { 'X-WP-Nonce': '<?php echo wp_create_nonce('wp_rest'); ?>' }
                    });
                    this.addToast('Inscrito removido');
                    // Recarregar inscritos (simulado ou via refresh)
                    location.reload();
                } catch (e) {
                    this.addToast('Erro ao remover', 'error');
                }
                this.loading = false;
            },
            async sendBroadcast() {
                if(!this.broadcast.subject || !this.broadcast.message) {
                    this.addToast('Assunto e mensagem são obrigatórios', 'error');
                    return;
                }
                if(!confirm('Deseja enviar este e-mail para TODOS os inscritos ativos?')) return;
                
                this.loading = true;
                try {
                    const response = await fetch('<?php echo esc_url( rest_url('afirma/v1/newsletter/broadcast') ); ?>', {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/json',
                            'X-WP-Nonce': '<?php echo wp_create_nonce('wp_rest'); ?>'
                        },
                        body: JSON.stringify(this.broadcast)
                    });
                    const res = await response.json();
                    this.addToast(res.message);
                    this.broadcast = { subject: '', message: '' };
                } catch (e) {
                    this.addToast('Erro ao realizar o disparo', 'error');
                }
                this.loading = false;
            },
            broadcast: { subject: '', message: '' },
            redirects: [],
            redirectSearch: '',
            redirectLog: [],
            redirectLoading: false,
            async loadRedirects() {
                try {
                    const response = await fetch('<?php echo esc_url( rest_url( 'afirma/v1/redirects' ) ); ?>', {
                        headers: { 'X-WP-Nonce': '<?php echo wp_create_nonce( 'wp_rest' ); ?>' }
                    });
                    const res = await response.json();
                    if (res.redirects) {
                        this.redirects = res.redirects.map(r => ({
                            _id: r._id || (Date.now() + Math.random()),
                            old_url: r.old_url || '',
                            new_url: r.new_url || '',
                            type: parseInt(r.type, 10) || 301,
                            active: r.active !== false
                        }));
                    }
                    if (res.log) this.redirectLog = res.log;
                } catch (e) {
                    this.addToast('Erro ao carregar redirecionamentos', 'error');
                }
            },
            async saveRedirects() {
                this.redirectLoading = true;
                try {
                    const payload = this.redirects.map(({ _id, ...r }) => ({
                        old_url: r.old_url,
                        new_url: r.new_url,
                        type: parseInt(r.type, 10) || 301,
                        active: !!r.active
                    }));
                    const response = await fetch('<?php echo esc_url( rest_url( 'afirma/v1/redirects' ) ); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-WP-Nonce': '<?php echo wp_create_nonce( 'wp_rest' ); ?>'
                        },
                        body: JSON.stringify({ redirects: payload })
                    });
                    const res = await response.json();
                    if (!response.ok) {
                        this.addToast(res.message || 'Erro ao salvar', 'error');
                    } else {
                        this.addToast(res.message);
                        if (res.redirects) {
                            this.redirects = res.redirects.map(r => ({
                                _id: Date.now() + Math.random(),
                                old_url: r.old_url || '',
                                new_url: r.new_url || '',
                                type: parseInt(r.type, 10) || 301,
                                active: r.active !== false
                            }));
                        }
                        if (res.warnings && res.warnings.length) {
                            res.warnings.forEach(w => this.addToast(w, 'error'));
                        }
                    }
                } catch (e) {
                    this.addToast('Erro ao salvar redirecionamentos', 'error');
                }
                this.redirectLoading = false;
            },
            async deactivateAllRedirects() {
                if (!confirm('Desativar todos os redirecionamentos?')) return;
                this.redirectLoading = true;
                try {
                    const response = await fetch('<?php echo esc_url( rest_url( 'afirma/v1/redirects/deactivate-all' ) ); ?>', {
                        method: 'POST',
                        headers: { 'X-WP-Nonce': '<?php echo wp_create_nonce( 'wp_rest' ); ?>' }
                    });
                    const res = await response.json();
                    if (res.redirects) {
                        this.redirects = res.redirects.map(r => ({
                            _id: Date.now() + Math.random(),
                            old_url: r.old_url || '',
                            new_url: r.new_url || '',
                            type: parseInt(r.type, 10) || 301,
                            active: false
                        }));
                    }
                    this.addToast(res.message || 'Todos desativados');
                } catch (e) {
                    this.addToast('Erro ao desativar', 'error');
                }
                this.redirectLoading = false;
            },
            addRedirect() {
                this.redirects.push({
                    _id: Date.now() + Math.random(),
                    old_url: '',
                    new_url: '',
                    type: 301,
                    active: true
                });
            },
            removeRedirect(id) {
                this.redirects = this.redirects.filter(r => r._id !== id);
            },
            getFilteredRedirects() {
                const q = (this.redirectSearch || '').trim().toLowerCase();
                if (!q) return this.redirects;
                return this.redirects.filter(r =>
                    (r.old_url || '').toLowerCase().includes(q) ||
                    (r.new_url || '').toLowerCase().includes(q)
                );
            },
            activeRedirectCount() {
                return this.redirects.filter(r => r.active).length;
            },
            isDuplicateOldUrl(url) {
                const n = (url || '').trim().toLowerCase();
                if (!n) return false;
                return this.redirects.filter(r => (r.old_url || '').trim().toLowerCase() === n).length > 1;
            },
            initQuill() {
                const quill = new Quill('#broadcast-editor', {
                    theme: 'snow',
                    modules: {
                        toolbar: [
                            ['bold', 'italic', 'underline'],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            ['link', 'clean']
                        ]
                    }
                });
                quill.on('text-change', () => {
                    this.broadcast.message = quill.root.innerHTML;
                });
                // Sync initial message if any
                this.$watch('broadcast.message', (val) => {
                    if(val === '') quill.setContents([]);
                });
            }
         }" 
         x-init="initQuill(); loadRedirects()"
         class="p-8 max-w-6xl font-sans text-slate-800 flex flex-col md:flex-row gap-10">

        <!-- Toasts -->
        <div class="fixed top-8 right-8 z-[9999] flex flex-col gap-2">
            <template x-for="t in toasts" :key="t.id">
                <div x-transition class="px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 border"
                     :class="t.type === 'success' ? 'bg-emerald-50 border-emerald-100 text-emerald-800' : 'bg-rose-50 border-rose-100 text-rose-800'">
                    <i class="bi" :class="t.type === 'success' ? 'bi-check-circle-fill text-emerald-500' : 'bi-exclamation-circle-fill text-rose-500'"></i>
                    <span class="text-sm font-bold" x-text="t.msg"></span>
                </div>
            </template>
        </div>

        <!-- Sidebar Navigation (sticky no desktop) -->
        <aside class="afirma-admin-sidebar w-full md:w-64 flex-shrink-0">
            <div class="mb-10">
                <h1 class="text-2xl font-black tracking-tight text-slate-900 uppercase">Config <span class="text-orange-600">AFIRMA</span></h1>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400 mt-1">Versão 2.0 Premium</p>
            </div>

            <nav class="space-y-2">
                <button @click="tab = 'geral'" 
                        :class="tab === 'geral' ? 'bg-orange-600 text-white shadow-lg shadow-orange-100' : 'text-slate-500 hover:bg-slate-100'"
                        class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all font-bold text-sm">
                    <i class="bi bi-grid-fill"></i>
                    <span>Informações Gerais</span>
                </button>
                <button @click="tab = 'smtp'" 
                        :class="tab === 'smtp' ? 'bg-orange-600 text-white shadow-lg shadow-orange-100' : 'text-slate-500 hover:bg-slate-100'"
                        class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all font-bold text-sm">
                    <i class="bi bi-envelope-at-fill"></i>
                    <span>E-mail & SMTP</span>
                </button>
                <button @click="tab = 'seo'" 
                        :class="tab === 'seo' ? 'bg-orange-600 text-white shadow-lg shadow-orange-100' : 'text-slate-500 hover:bg-slate-100'"
                        class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all font-bold text-sm">
                    <i class="bi bi-search"></i>
                    <span>SEO & Redes Sociais</span>
                </button>
                <button @click="tab = 'redirects'" 
                        :class="tab === 'redirects' ? 'bg-orange-600 text-white shadow-lg shadow-orange-100' : 'text-slate-500 hover:bg-slate-100'"
                        class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all font-bold text-sm">
                    <i class="bi bi-signpost-split-fill"></i>
                    <span>Redirecionamentos</span>
                </button>
                <button @click="tab = 'analytics'" 
                        :class="tab === 'analytics' ? 'bg-orange-600 text-white shadow-lg shadow-orange-100' : 'text-slate-500 hover:bg-slate-100'"
                        class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all font-bold text-sm">
                    <i class="bi bi-broadcast-pin"></i>
                    <span>Analytics & Pixels</span>
                </button>
                <button @click="tab = 'icons'" 
                        :class="tab === 'icons' ? 'bg-orange-600 text-white shadow-lg shadow-orange-100' : 'text-slate-500 hover:bg-slate-100'"
                        class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all font-bold text-sm">
                    <i class="bi bi-brush-fill"></i>
                    <span>Ícones & UI</span>
                </button>
                <button @click="tab = 'performance'" 
                        :class="tab === 'performance' ? 'bg-orange-600 text-white shadow-lg shadow-orange-100' : 'text-slate-500 hover:bg-slate-100'"
                        class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all font-bold text-sm">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <span>Performance & Turbo</span>
                </button>
                <button @click="tab = 'newsletter'" 
                        :class="tab === 'newsletter' ? 'bg-orange-600 text-white shadow-lg shadow-orange-100' : 'text-slate-500 hover:bg-slate-100'"
                        class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all font-bold text-sm">
                    <i class="bi bi-mailbox2"></i>
                    <span>Newsletter & Inscritos</span>
                </button>
            </nav>

            <div class="mt-20 p-6 bg-slate-100 rounded-3xl">
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-4">Status do Sistema</p>
                <div class="flex items-center gap-2 text-emerald-600 text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Online & Seguro
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-grow min-w-0">
            <!-- Header for Content -->
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-black text-slate-900 uppercase" x-text="{ geral: 'Geral', smtp: 'SMTP', seo: 'SEO', redirects: 'Redirecionamentos', analytics: 'Analytics & Pixels', icons: 'Ícones & UI', performance: 'Performance', newsletter: 'Newsletter' }[tab] || tab"></h2>
                <button x-show="tab !== 'redirects'" @click="save()" 
                        :disabled="loading"
                        class="px-8 py-4 bg-slate-900 hover:bg-orange-600 text-white rounded-2xl font-black uppercase tracking-widest transition-all shadow-xl flex items-center gap-3 disabled:opacity-50">
                    <span x-show="!loading">Salvar</span>
                    <span x-show="loading">...</span>
                    <i x-show="!loading" class="bi bi-check2-all"></i>
                </button>
            </div>

            <!-- Tab: Performance -->
            <div x-show="tab === 'performance'" 
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-8">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                        <h3 class="text-lg font-bold mb-8 flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center text-sm"><i class="bi bi-lightning-charge-fill"></i></span>
                            AFIRMA Turbo Cache
                        </h3>
                        <div class="space-y-6">
                            <div class="flex items-center justify-between p-5 bg-slate-50 rounded-2xl">
                                <span class="text-xs font-black uppercase tracking-widest text-slate-600">Ativar Cache de Fragmentos</span>
                                <button @click="settings.afirma_enable_cache = settings.afirma_enable_cache === '1' ? '' : '1'" 
                                        :class="settings.afirma_enable_cache === '1' ? 'bg-orange-600' : 'bg-slate-300'"
                                        class="w-12 h-6 rounded-full relative transition-colors">
                                    <div :class="settings.afirma_enable_cache === '1' ? 'translate-x-6' : 'translate-x-1'" class="absolute top-1 w-4 h-4 bg-white rounded-full transition-transform shadow-sm"></div>
                                </button>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Expiração do Cache (Segundos)</label>
                                <input type="number" x-model="settings.afirma_cache_duration" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-4 ring-orange-50 transition-all font-medium">
                            </div>
                            <button @click="clearCache" 
                                    :disabled="loading"
                                    class="w-full py-4 border-2 border-slate-900 text-slate-900 rounded-2xl font-black uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all disabled:opacity-50">
                                Limpar Todos os Fragmentos
                            </button>
                        </div>
                    </div>

                    <div class="bg-slate-900 p-10 rounded-[2.5rem] text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <h3 class="text-lg font-bold mb-6 text-orange-400 uppercase italic tracking-tighter">Otimização Industrial</h3>
                            <p class="text-sm text-slate-400 leading-relaxed mb-6">
                                O AFIRMA Turbo Cache armazena seções complexas do site em memória, reduzindo drasticamente o tempo de processamento do servidor (TTFB). 
                            </p>
                            <ul class="space-y-3">
                                <li class="flex items-center gap-2 text-xs font-bold text-slate-300">
                                    <i class="bi bi-check2 text-orange-500"></i> Redução de Consultas SQL
                                </li>
                                <li class="flex items-center gap-2 text-xs font-bold text-slate-300">
                                    <i class="bi bi-check2 text-orange-500"></i> Carregamento Instantâneo
                                </li>
                                <li class="flex items-center gap-2 text-xs font-bold text-slate-300">
                                    <i class="bi bi-check2 text-orange-500"></i> Menor Consumo de CPU
                                </li>
                            </ul>
                        </div>
                        <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-orange-600/20 blur-[80px] rounded-full"></div>
                    </div>
                </div>
            </div>

            <!-- Tab: Analytics & Pixels -->
            <div x-show="tab === 'analytics'" 
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-8">
                <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold mb-2 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-sm"><i class="bi bi-broadcast-pin"></i></span>
                        Rastreamento & Scripts
                    </h3>
                    <p class="text-xs text-slate-400 font-medium mb-8">Configure GTM, Google Analytics e pixels (Facebook, TikTok, etc.). Os códigos são injetados automaticamente no site ao salvar.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Google Tag Manager ID</label>
                            <input type="text" x-model="settings.afirma_gtm_id" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-amber-50 outline-none transition-all font-medium font-mono text-sm" placeholder="GTM-XXXXXXX">
                            <p class="text-[10px] text-slate-400 mt-2">Script no &lt;head&gt; + &lt;noscript&gt; após o &lt;body&gt;.</p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Google Analytics (GA4)</label>
                            <input type="text" x-model="settings.afirma_ga_id" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-amber-50 outline-none transition-all font-medium font-mono text-sm" placeholder="G-XXXXXXXXXX">
                            <p class="text-[10px] text-slate-400 mt-2">Deixe vazio se o GA4 já estiver configurado no GTM.</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Código personalizado &lt;head&gt;</label>
                            <textarea x-model="settings.afirma_custom_head_code" rows="8" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-amber-50 outline-none transition-all font-mono text-xs leading-relaxed" placeholder="Cole o snippet completo do Meta Pixel, Hotjar, etc."></textarea>
                            <p class="text-[10px] text-slate-400 mt-2">Injetado no <code class="text-amber-700">wp_head</code> — use para Facebook Pixel, LinkedIn Insight, etc.</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Código personalizado &lt;body&gt;</label>
                            <textarea x-model="settings.afirma_custom_body_code" rows="8" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-amber-50 outline-none transition-all font-mono text-xs leading-relaxed" placeholder="Tags que devem ficar logo após a abertura do body"></textarea>
                            <p class="text-[10px] text-slate-400 mt-2">Injetado logo após <code class="text-amber-700">wp_body_open()</code>.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Ícones & UI -->
            <div x-show="tab === 'icons'" 
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-8">
                <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold mb-2 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center text-sm"><i class="bi bi-brush-fill"></i></span>
                        Bootstrap Icons
                    </h3>
                    <p class="text-xs text-slate-400 font-medium mb-8">Escolha como a biblioteca de ícones do tema será carregada. O padrão recomendado é a versão local, que não depende de CDN.</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <label class="block p-5 rounded-2xl border transition-all cursor-pointer" :class="settings.afirma_bootstrap_icons_source === 'local' ? 'border-orange-500 bg-orange-50' : 'border-slate-200 bg-white hover:bg-slate-50'">
                            <div class="flex items-start gap-3">
                                <input type="radio" value="local" x-model="settings.afirma_bootstrap_icons_source" class="mt-1">
                                <div>
                                    <div class="font-black uppercase tracking-widest text-xs">Local</div>
                                    <p class="text-xs text-slate-500 mt-2">Carrega `bootstrap-icons.min.css` do tema. É a opção mais estável.</p>
                                </div>
                            </div>
                        </label>

                        <label class="block p-5 rounded-2xl border transition-all cursor-pointer" :class="settings.afirma_bootstrap_icons_source === 'cdn' ? 'border-orange-500 bg-orange-50' : 'border-slate-200 bg-white hover:bg-slate-50'">
                            <div class="flex items-start gap-3">
                                <input type="radio" value="cdn" x-model="settings.afirma_bootstrap_icons_source" class="mt-1">
                                <div>
                                    <div class="font-black uppercase tracking-widest text-xs">CDN</div>
                                    <p class="text-xs text-slate-500 mt-2">Usa o serviço externo da biblioteca. Bom para teste rápido.</p>
                                </div>
                            </div>
                        </label>

                        <label class="block p-5 rounded-2xl border transition-all cursor-pointer" :class="settings.afirma_bootstrap_icons_source === 'disabled' ? 'border-orange-500 bg-orange-50' : 'border-slate-200 bg-white hover:bg-slate-50'">
                            <div class="flex items-start gap-3">
                                <input type="radio" value="disabled" x-model="settings.afirma_bootstrap_icons_source" class="mt-1">
                                <div>
                                    <div class="font-black uppercase tracking-widest text-xs">Desativado</div>
                                    <p class="text-xs text-slate-500 mt-2">Não carrega a biblioteca. Use apenas se não houver ícones no front.</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Tab: SEO -->
            <div x-show="tab === 'seo'" 
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-8">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- SEO de IA e Busca -->
                    <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100 col-span-1 md:col-span-2">
                        <h3 class="text-lg font-bold mb-8 flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm"><i class="bi bi-cpu-fill"></i></span>
                            Otimização para IA & Google
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Descrição Global (IA Context)</label>
                                <textarea x-model="settings.afirma_seo_description" rows="3" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-indigo-50 outline-none transition-all font-medium" placeholder="Descreva sua empresa para assistentes de IA..."></textarea>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Palavras-Chave (Separadas por vírgula)</label>
                                <input type="text" x-model="settings.afirma_seo_keywords" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-indigo-50 outline-none transition-all font-medium">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Google Site Verification</label>
                                <input type="text" x-model="settings.afirma_google_verify" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-indigo-50 outline-none transition-all font-medium" placeholder="ID do Search Console">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Favicon (ícone no Google)</label>
                                <div class="flex items-center gap-6 p-6 bg-slate-50 rounded-3xl border border-slate-100">
                                    <template x-if="settings.afirma_favicon">
                                        <img :src="settings.afirma_favicon" alt="Prévia do favicon" class="w-16 h-16 object-contain rounded-xl shadow-md border-2 border-white bg-white p-1">
                                    </template>
                                    <template x-if="!settings.afirma_favicon">
                                        <div class="w-16 h-16 bg-white rounded-xl border border-dashed border-slate-200 flex items-center justify-center text-slate-300">
                                            <i class="bi bi-app-indicator text-2xl"></i>
                                        </div>
                                    </template>
                                    <div class="flex flex-col gap-3 flex-grow">
                                        <div class="text-xs text-slate-500 font-medium">Quadrado, mín. 48×48 px (recomendado 512×512 PNG).</div>
                                        <div class="text-[10px] text-slate-400">Aparece na aba do navegador e nos resultados do Google (pode levar alguns dias).</div>
                                        <div class="flex gap-2 flex-wrap">
                                            <button type="button" @click="openFaviconLibrary()" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all shadow-lg shadow-indigo-100">Selecionar Favicon</button>
                                            <button type="button" x-show="settings.afirma_favicon" @click="settings.afirma_favicon = ''; settings.afirma_favicon_id = 0;" class="px-5 py-2.5 bg-white hover:bg-rose-50 text-rose-500 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all border border-rose-100">Remover</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Imagem SEO Global (OG Image)</label>
                                <div class="flex items-center gap-6 p-6 bg-slate-50 rounded-3xl border border-slate-100">
                                    <template x-if="settings.afirma_seo_image">
                                        <img :src="settings.afirma_seo_image" alt="Prévia da imagem SEO" class="w-24 h-24 object-cover rounded-2xl shadow-md border-2 border-white">
                                    </template>
                                    <template x-if="!settings.afirma_seo_image">
                                        <div class="w-24 h-24 bg-white rounded-2xl border border-dashed border-slate-200 flex items-center justify-center text-slate-300">
                                            <i class="bi bi-image text-3xl"></i>
                                        </div>
                                    </template>
                                    <div class="flex flex-col gap-3">
                                        <div class="text-xs text-slate-500 font-medium mb-1">Recomendado: 1200x630px</div>
                                        <div class="flex gap-2">
                                            <button @click="openMediaLibrary()" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all shadow-lg shadow-indigo-100">Selecionar Imagem</button>
                                            <button x-show="settings.afirma_seo_image" @click="settings.afirma_seo_image = ''" class="px-5 py-2.5 bg-white hover:bg-rose-50 text-rose-500 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all border border-rose-100">Remover</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sitemap & Indexação -->
                    <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100 col-span-1 md:col-span-2">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div>
                                <h3 class="text-lg font-bold mb-2 flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm"><i class="bi bi-diagram-3-fill"></i></span>
                                    Sitemap & Indexação
                                </h3>
                                <p class="text-xs text-slate-400 font-medium">Arquivos gerados dinamicamente para indexação prioritária.</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="<?php echo esc_url( afirma_get_dynamic_url( '/sitemap.xml' ) ); ?>" target="_blank" class="px-6 py-4 bg-slate-50 hover:bg-slate-100 text-slate-700 rounded-2xl text-[10px] font-bold uppercase tracking-widest transition-all border border-slate-100 flex items-center gap-2">
                                    <i class="bi bi-box-arrow-up-right"></i> Ver Mapa
                                </a>
                                <button @click="flushSitemaps()" :disabled="loading" class="px-6 py-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest transition-all shadow-xl shadow-emerald-100 flex items-center gap-2 disabled:opacity-50">
                                    <i class="bi bi-arrow-clockwise" :class="loading ? 'animate-spin' : ''"></i> Atualizar Índices
                                </button>
                            </div>
                        </div>
                        <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="p-5 bg-slate-50 rounded-3xl border border-slate-100 hover:border-emerald-200 transition-colors group">
                                <p class="text-[9px] font-black uppercase text-slate-400 mb-2 tracking-tighter">Blog / Artigos</p>
                                <p class="text-xs font-bold text-slate-700 group-hover:text-emerald-600 transition-colors">post.xml</p>
                            </div>
                            <div class="p-5 bg-slate-50 rounded-3xl border border-slate-100 hover:border-emerald-200 transition-colors group">
                                <p class="text-[9px] font-black uppercase text-slate-400 mb-2 tracking-tighter">Localização / Institucional</p>
                                <p class="text-xs font-bold text-slate-700 group-hover:text-emerald-600 transition-colors">page.xml</p>
                            </div>
                            <div class="p-5 bg-slate-50 rounded-3xl border border-slate-100 hover:border-emerald-200 transition-colors group">
                                <p class="text-[9px] font-black uppercase text-slate-400 mb-2 tracking-tighter">Serviços / ACM</p>
                                <p class="text-xs font-bold text-slate-700 group-hover:text-emerald-600 transition-colors">servico.xml</p>
                            </div>
                            <div class="p-5 bg-slate-50 rounded-3xl border border-slate-100 hover:border-emerald-200 transition-colors group">
                                <p class="text-[9px] font-black uppercase text-slate-400 mb-2 tracking-tighter">Taxonomias</p>
                                <p class="text-xs font-bold text-slate-700 group-hover:text-emerald-600 transition-colors">category.xml</p>
                            </div>
                        </div>
                    </div>

                    <!-- Redes Sociais -->
                    <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                        <h3 class="text-lg font-bold mb-8 flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-sm"><i class="bi bi-share-fill"></i></span>
                            Redes Sociais
                        </h3>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Instagram URL</label>
                                <input type="text" x-model="settings.afirma_social_instagram" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-rose-50 outline-none transition-all font-medium">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Facebook URL</label>
                                <input type="text" x-model="settings.afirma_social_facebook" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-rose-50 outline-none transition-all font-medium">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">LinkedIn URL</label>
                                <input type="text" x-model="settings.afirma_social_linkedin" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-rose-50 outline-none transition-all font-medium">
                            </div>
                        </div>
                    </div>

                    <!-- Bing & Microsoft -->
                    <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                        <h3 class="text-lg font-bold mb-8 flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm"><i class="bi bi-microsoft"></i></span>
                            Microsoft & Bing
                        </h3>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Bing Webmaster Verify</label>
                                <input type="text" x-model="settings.afirma_bing_verify" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-sky-50 outline-none transition-all font-medium">
                            </div>
                            <p class="text-xs text-slate-400 leading-relaxed italic">Configurar o Bing é essencial para que o buscador da Microsoft e o Copilot (IA) entendam seu conteúdo.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Redirecionamentos -->
            <div x-show="tab === 'redirects'"
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-8">

                <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <div class="afirma-redirects-toolbar">
                        <div>
                            <h3 class="text-lg font-bold mb-2 flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center text-sm"><i class="bi bi-signpost-split-fill"></i></span>
                                Redirecionamentos SEO
                            </h3>
                            <p class="text-xs text-slate-400 font-medium m-0">Corrija URLs antigas indexadas no Google preservando autoridade (301/302).</p>
                        </div>
                        <div class="afirma-redirects-toolbar__actions">
                            <span class="afirma-redirects-badge">
                                <span x-text="activeRedirectCount()"></span> ativos
                            </span>
                            <button type="button" class="afirma-redirects-btn afirma-redirects-btn--ghost" @click="deactivateAllRedirects()" :disabled="redirectLoading">
                                Desativar todos
                            </button>
                            <button type="button" class="afirma-redirects-btn afirma-redirects-btn--primary" @click="addRedirect()">
                                <i class="bi bi-plus-lg"></i> Adicionar
                            </button>
                        </div>
                    </div>

                    <div class="afirma-redirects-search">
                        <label for="afirma-redirect-search">Buscar redirecionamentos</label>
                        <input id="afirma-redirect-search" type="search" class="afirma-redirects-control" x-model="redirectSearch" placeholder="Filtrar por URL antiga ou nova...">
                    </div>

                    <div class="afirma-redirects-table" x-show="getFilteredRedirects().length > 0">
                        <div class="afirma-redirects-table__head">
                            <span>URL Antiga</span>
                            <span>URL Nova</span>
                            <span>Tipo</span>
                            <span>Status</span>
                            <span>Ações</span>
                        </div>
                        <template x-for="item in getFilteredRedirects()" :key="item._id">
                            <div class="afirma-redirects-table__row"
                                 :class="isDuplicateOldUrl(item.old_url) ? 'is-duplicate' : ''">
                                <div class="afirma-redirects-field">
                                    <label>URL Antiga</label>
                                    <input type="text" class="afirma-redirects-control" x-model="item.old_url" placeholder="/adesivos">
                                </div>
                                <div class="afirma-redirects-field">
                                    <label>URL Nova</label>
                                    <input type="text" class="afirma-redirects-control" x-model="item.new_url" placeholder="/servicos/adesivos">
                                </div>
                                <div class="afirma-redirects-field afirma-redirects-field--type">
                                    <label>Tipo</label>
                                    <select class="afirma-redirects-control" x-model.number="item.type">
                                        <option :value="301">301 Permanente</option>
                                        <option :value="302">302 Temporário</option>
                                    </select>
                                </div>
                                <div class="afirma-redirects-status-wrap">
                                    <div class="afirma-redirects-status-box">
                                        <label>
                                            <input type="checkbox" x-model="item.active">
                                            <span :class="item.active ? 'is-active' : ''" x-text="item.active ? 'Ativo' : 'Inativo'"></span>
                                        </label>
                                    </div>
                                    <p x-show="isDuplicateOldUrl(item.old_url)" class="afirma-redirects-warn">URL duplicada</p>
                                </div>
                                <div class="afirma-redirects-actions">
                                    <button type="button" class="afirma-redirects-btn afirma-redirects-btn--danger afirma-redirects-btn--row" @click="removeRedirect(item._id)">
                                        Remover
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div x-show="getFilteredRedirects().length === 0" class="afirma-redirects-empty">
                        <i class="bi bi-signpost-2 text-4xl mb-4 block opacity-30"></i>
                        <p class="text-sm font-medium m-0" x-text="redirectSearch ? 'Nenhum resultado para esta busca.' : 'Nenhum redirecionamento cadastrado.'"></p>
                        <button type="button" x-show="!redirectSearch" class="afirma-redirects-btn afirma-redirects-btn--primary" @click="addRedirect()">
                            <i class="bi bi-plus-lg"></i> Adicionar redirecionamento
                        </button>
                    </div>

                    <div class="afirma-redirects-footer">
                        <button type="button" class="afirma-redirects-btn afirma-redirects-btn--save" @click="saveRedirects()" :disabled="redirectLoading">
                            <span x-show="!redirectLoading">Salvar redirecionamentos</span>
                            <span x-show="redirectLoading">Salvando...</span>
                            <i x-show="!redirectLoading" class="bi bi-check2-all"></i>
                        </button>
                    </div>
                </div>

                <div class="bg-slate-900 p-10 rounded-[2.5rem] text-white">
                    <i class="bi bi-clock-history text-orange"></i>
                    <h3 class="text-lg text-white font-bold mb-6 flex items-center gap-3 m-0">
                        
                        Últimos redirects executados
                    </h3>
                    <div x-show="redirectLog.length === 0" class="text-sm text-slate-500 italic">Nenhum redirect registrado ainda.</div>
                    <ul class="space-y-3 m-0 p-0 list-none" x-show="redirectLog.length > 0">
                        <template x-for="(entry, idx) in redirectLog" :key="idx">
                            <li class="flex flex-col sm:flex-row sm:items-center gap-2 text-xs font-mono border-b border-white/10 pb-3">
                                <span class="text-slate-500 shrink-0" x-text="entry.at"></span>
                                <span class="text-orange-300" x-text="entry.old_url"></span>
                                <i class="bi bi-arrow-right text-slate-600 hidden sm:inline"></i>
                                <span class="text-emerald-300" x-text="entry.new_url"></span>
                                <span class="text-slate-500" x-text="'(' + entry.type + ')'"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>

            <!-- Tab: Geral -->
            <div x-show="tab === 'geral'" 
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-8">
                <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold mb-8 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center text-sm"><i class="bi bi-telephone-fill"></i></span>
                        Dados de Contato
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">WhatsApp Principal</label>
                            <input type="text" x-model="settings.afirma_whatsapp_number" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-orange-50 outline-none transition-all font-medium">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">E-mail Público</label>
                            <input type="email" x-model="settings.afirma_contact_email" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-orange-50 outline-none transition-all font-medium">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Endereço Físico</label>
                            <textarea x-model="settings.afirma_address" rows="3" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-orange-50 outline-none transition-all font-medium"></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold mb-2 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm"><i class="bi bi-chat-dots-fill"></i></span>
                        Chatbot de Orçamento
                    </h3>
                    <p class="text-xs text-slate-400 font-medium mb-8">Foto de perfil exibida no assistente da página de orçamento. Aceita PNG, JPG, WebP e SVG.</p>
                    <div class="flex items-center gap-6 p-6 bg-slate-50 rounded-3xl border border-slate-100">
                        <template x-if="settings.afirma_chatbot_avatar">
                            <img :src="settings.afirma_chatbot_avatar" alt="Prévia do avatar do chatbot" class="w-16 h-16 object-cover rounded-full shadow-md border-2 border-white bg-white">
                        </template>
                        <template x-if="!settings.afirma_chatbot_avatar">
                            <div class="w-16 h-16 bg-white rounded-full border border-dashed border-slate-200 flex items-center justify-center text-slate-300">
                                <i class="bi bi-person-circle text-3xl"></i>
                            </div>
                        </template>
                        <div class="flex flex-col gap-3 flex-grow">
                            <div class="text-xs text-slate-500 font-medium">Recomendado: imagem quadrada, mín. 96×96 px.</div>
                            <div class="text-[10px] text-slate-400">Sem imagem, o chatbot usa o avatar padrão com as iniciais AFS.</div>
                            <div class="flex gap-2 flex-wrap">
                                <button type="button" @click="openChatbotAvatarLibrary()" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all shadow-lg shadow-emerald-100">Selecionar Foto</button>
                                <button type="button" x-show="settings.afirma_chatbot_avatar" @click="settings.afirma_chatbot_avatar = ''; settings.afirma_chatbot_avatar_id = 0;" class="px-5 py-2.5 bg-white hover:bg-rose-50 text-rose-500 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all border border-rose-100">Remover</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: SMTP -->
            <div x-show="tab === 'smtp'" 
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-8">
                <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold mb-8 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-sm"><i class="bi bi-shield-lock-fill"></i></span>
                        Autenticação SMTP
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                        <div class="md:col-span-8">
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Host do Servidor</label>
                            <input type="text" x-model="settings.afirma_smtp_host" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-amber-50 outline-none transition-all font-medium" placeholder="smtp.dominio.com">
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Porta</label>
                            <input type="text" x-model="settings.afirma_smtp_port" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-amber-50 outline-none transition-all font-medium">
                        </div>
                        <div class="md:col-span-6">
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Usuário / Login</label>
                            <input type="text" x-model="settings.afirma_smtp_user" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-amber-50 outline-none transition-all font-medium">
                        </div>
                        <div class="md:col-span-6">
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Senha</label>
                            <input type="password" x-model="settings.afirma_smtp_pass" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-amber-50 outline-none transition-all font-medium">
                        </div>
                        <div class="md:col-span-12">
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Criptografia</label>
                            <div class="flex gap-4">
                                <template x-for="mode in ['tls', 'ssl', 'none']">
                                    <button @click="settings.afirma_smtp_secure = mode" 
                                            :class="settings.afirma_smtp_secure === mode ? 'bg-amber-600 text-white' : 'bg-slate-50 text-slate-500'"
                                            class="px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-widest transition-all"
                                            x-text="mode"></button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Newsletter -->
            <div x-show="tab === 'newsletter'" 
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-8">
                
                <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold mb-8 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center text-sm"><i class="bi bi-mailbox2"></i></span>
                        Configurações da Newsletter
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Título do Card</label>
                            <input type="text" x-model="settings.afirma_newsletter_title" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-orange-50 outline-none transition-all font-medium">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Descrição curta</label>
                            <input type="text" x-model="settings.afirma_newsletter_desc" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-orange-50 outline-none transition-all font-medium">
                        </div>
                    </div>

                    <h3 class="text-lg font-bold mb-8 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm"><i class="bi bi-people-fill"></i></span>
                        Inscritos Ativos
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="border-b border-slate-100">
                                    <th class="pb-4 text-[10px] font-black uppercase tracking-widest text-slate-400">E-mail</th>
                                    <th class="pb-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Nome</th>
                                    <th class="pb-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Data</th>
                                    <th class="pb-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Status</th>
                                    <th class="pb-4 text-[10px] font-black uppercase tracking-widest text-slate-400 text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                <?php 
                                global $wpdb;
                                $table_name = $wpdb->prefix . 'afirma_subscribers';
                                $subs = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC LIMIT 50");
                                if($subs): foreach($subs as $sub): ?>
                                <tr class="border-b border-slate-50 last:border-0">
                                    <td class="py-4 font-bold text-slate-700"><?php echo esc_html($sub->email); ?></td>
                                    <td class="py-4 text-slate-500"><?php echo esc_html($sub->name); ?></td>
                                    <td class="py-4 text-slate-400 text-xs"><?php echo date('d/m/Y', strtotime($sub->created_at)); ?></td>
                                    <td class="py-4">
                                        <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest <?php echo $sub->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600'; ?>">
                                            <?php echo $sub->status === 'active' ? 'Ativo' : 'Cancelado'; ?>
                                        </span>
                                    </td>
                                    <td class="py-4 text-right">
                                        <button @click="deleteSubscriber(<?php echo $sub->id; ?>)" class="text-rose-500 hover:text-rose-700 transition-colors"><i class="bi bi-trash3-fill"></i></button>
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="5" class="py-10 text-center text-slate-400 italic">Nenhum inscrito encontrado.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Manual Broadcast Section -->
                <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden relative">
                    <h3 class="text-xl font-black uppercase tracking-tight mb-8 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center text-sm"><i class="bi bi-send-fill"></i></span>
                        Disparo Manual (Broadcast)
                    </h3>
                    
                    <div class="space-y-6 max-w-4xl">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Assunto do E-mail</label>
                            <input type="text" x-model="broadcast.subject" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 ring-orange-50 outline-none transition-all font-medium" placeholder="Ex: Novidades Incríveis no Afirma Sign">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3">Mensagem (Editor Rico)</label>
                            <div class="bg-slate-50 border border-slate-100 rounded-2xl overflow-hidden">
                                <div id="broadcast-editor" style="height: 300px; border: none !important;" class="font-sans"></div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-6">
                            <button @click="sendBroadcast()" 
                                    :disabled="loading"
                                    class="px-10 py-5 bg-slate-900 hover:bg-orange-600 text-white rounded-2xl font-black uppercase tracking-widest transition-all shadow-xl flex items-center gap-3 disabled:opacity-50">
                                <i class="bi bi-rocket-takeoff-fill"></i>
                                <span x-show="!loading">Enviar para todos</span>
                                <span x-show="loading" class="animate-spin h-5 w-5 border-2 border-white border-t-transparent rounded-full"></span>
                            </button>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest italic">O e-mail será enviado com o layout padrão AFIRMA.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        [x-cloak] { display: none !important; }
        #wpcontent { background: #f8fafc; padding-left: 0; }
        #wpbody-content { min-height: 100vh; display: flex; flex-direction: column; padding-bottom: 0; }
        #wpfooter { display: none; }
        .update-nag, .notice, #adminmenuwrap { z-index: 99; }
    </style>
    <?php
}

// LÓGICA SMTP NATIVA (Usando get_option)
add_action( 'phpmailer_init', 'afirma_phpmailer_smtp_setup' );
function afirma_phpmailer_smtp_setup( $phpmailer ) {
    $host = get_option( 'afirma_smtp_host' );
    if ( ! $host ) return;

    $phpmailer->isSMTP();
    $phpmailer->Host       = $host;
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Port       = get_option( 'afirma_smtp_port', '587' );
    $phpmailer->Username   = get_option( 'afirma_smtp_user' );
    $phpmailer->Password   = get_option( 'afirma_smtp_pass' );
    $phpmailer->SMTPSecure = get_option( 'afirma_smtp_secure', 'tls' );
    $phpmailer->From       = get_option( 'afirma_contact_email' );
    $phpmailer->FromName   = get_bloginfo( 'name' );
}

add_action( 'wp_head', function() { ?>
    <style>
        .afirma-whatsapp-btn {
            position: fixed; bottom: 30px; right: 30px;
            width: 60px; height: 60px;
            background: #25d366; color: #fff;
            border-radius: 50%; font-size: 28px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 20px rgba(0,0,0,.18);
            z-index: 9999; text-decoration: none;
            transition: transform .3s ease;
        }
        .afirma-whatsapp-btn:hover { transform: scale(1.1); color: #fff; }
        .afirma-whatsapp-pulse {
            position: absolute; width: 100%; height: 100%;
            background: #25d366; border-radius: 50%; z-index: -1;
            animation: afirma-pulse 2s infinite;
        }
        @keyframes afirma-pulse {
            0%   { transform: scale(1);   box-shadow: 0 0 0 0   rgba(37,211,102,.7); }
            70%  { transform: scale(1.2); box-shadow: 0 0 0 15px rgba(37,211,102,0); }
            100% { transform: scale(1);   box-shadow: 0 0 0 0   rgba(37,211,102,0); }
        }
    </style>
<?php } );

// =============================================================================
// 9. MEGA MENU: CAMPOS CUSTOMIZADOS NO ADMIN E MEDIA MODAL
// =============================================================================
add_action( 'admin_enqueue_scripts', function( $hook ) {
    if ( 'nav-menus.php' === $hook ) {
        wp_enqueue_media();
        wp_enqueue_style(
            'afirma-mega-menu-admin',
            get_template_directory_uri() . '/assets/css/admin-mega-menu.css',
            array(),
            wp_get_theme()->get( 'Version' )
        );
    }
} );

add_filter( 'wp_nav_menu_item_custom_fields', 'afirma_menu_item_fields', 10, 4 );
function afirma_menu_item_fields( $item_id, $item, $depth, $args ) {
    $is_mega    = (bool) get_post_meta( $item_id, '_afirma_is_mega', true );
    $item_type  = get_post_meta( $item_id, '_afirma_item_type', true ) ?: 'link';
    $image      = get_post_meta( $item_id, '_afirma_mega_image', true );
    $desc       = get_post_meta( $item_id, '_afirma_mega_desc', true );
    $uid        = 'afirma-' . $item_id;
    $show_extra = ( $depth > 0 && $item_type === 'card' ) || ( $depth === 0 && $is_mega );
    $panel_title = $depth === 0 ? __( 'Mega Menu', 'grupoafirma' ) : __( 'Layout do Item', 'grupoafirma' );
    ?>
    <div class="afirma-menu-fields description description-wide" id="<?php echo esc_attr( $uid ); ?>-wrap">
        <p class="afirma-menu-fields__header">
            <span class="dashicons dashicons-screenoptions" aria-hidden="true"></span>
            <?php echo esc_html( $panel_title ); ?>
        </p>

        <div class="afirma-menu-fields__body">
            <?php if ( $depth === 0 ) : ?>
                <div class="afirma-menu-fields__row">
                    <label class="afirma-menu-fields__checkbox" for="<?php echo esc_attr( $uid ); ?>-mega">
                        <input type="checkbox"
                               id="<?php echo esc_attr( $uid ); ?>-mega"
                               name="menu-item-afirma-is-mega[<?php echo esc_attr( $item_id ); ?>]"
                               value="1"
                               <?php checked( $is_mega, true ); ?> />
                        <span class="afirma-menu-fields__checkbox-text">
                            <?php esc_html_e( 'Ativar Mega Menu (grid de colunas)', 'grupoafirma' ); ?>
                            <span class="afirma-menu-fields__hint">
                                <?php esc_html_e( 'Exibe o submenu em painel largo com múltiplas colunas.', 'grupoafirma' ); ?>
                            </span>
                        </span>
                    </label>
                </div>
            <?php else : ?>
                <div class="afirma-menu-fields__row">
                    <label class="afirma-menu-fields__label" for="<?php echo esc_attr( $uid ); ?>-type">
                        <?php esc_html_e( 'Tipo de exibição', 'grupoafirma' ); ?>
                    </label>
                    <select id="<?php echo esc_attr( $uid ); ?>-type"
                            name="menu-item-afirma-item-type[<?php echo esc_attr( $item_id ); ?>]"
                            class="widefat afirma-menu-fields__select">
                        <option value="link" <?php selected( $item_type, 'link' ); ?>>
                            <?php esc_html_e( 'Link / título de coluna', 'grupoafirma' ); ?>
                        </option>
                        <option value="card" <?php selected( $item_type, 'card' ); ?>>
                            <?php esc_html_e( 'Cartão de destaque com imagem', 'grupoafirma' ); ?>
                        </option>
                    </select>
                    <span class="afirma-menu-fields__hint">
                        <?php esc_html_e( 'Use "cartão" para itens com imagem e texto curto no mega menu.', 'grupoafirma' ); ?>
                    </span>
                </div>
            <?php endif; ?>

            <div id="<?php echo esc_attr( $uid ); ?>-extra"
                 class="afirma-menu-fields__extra"
                 <?php echo $show_extra ? '' : 'style="display:none;"'; ?>>
                <div class="afirma-menu-fields__row">
                    <span class="afirma-menu-fields__label"><?php esc_html_e( 'URL da imagem', 'grupoafirma' ); ?></span>
                    <div class="afirma-menu-fields__image-row">
                        <input type="url"
                               id="<?php echo esc_attr( $uid ); ?>-image"
                               name="menu-item-afirma-mega-image[<?php echo esc_attr( $item_id ); ?>]"
                               value="<?php echo esc_attr( $image ); ?>"
                               placeholder="https://..."
                               class="widefat afirma-img-input" />
                        <button type="button"
                                class="button afirma-img-upload-btn"
                                data-target="<?php echo esc_attr( $uid ); ?>-image"
                                data-preview="<?php echo esc_attr( $uid ); ?>-preview">
                            <?php esc_html_e( 'Selecionar', 'grupoafirma' ); ?>
                        </button>
                    </div>
                    <div id="<?php echo esc_attr( $uid ); ?>-preview" class="afirma-menu-fields__preview">
                        <?php if ( $image ) : ?>
                            <img src="<?php echo esc_url( $image ); ?>" alt="" />
                        <?php else : ?>
                            <span class="afirma-menu-fields__preview-placeholder"><?php esc_html_e( 'Nenhuma imagem selecionada', 'grupoafirma' ); ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="afirma-menu-fields__row">
                    <label class="afirma-menu-fields__label" for="<?php echo esc_attr( $uid ); ?>-desc">
                        <?php esc_html_e( 'Descrição / texto curto', 'grupoafirma' ); ?>
                    </label>
                    <input type="text"
                           id="<?php echo esc_attr( $uid ); ?>-desc"
                           name="menu-item-afirma-mega-desc[<?php echo esc_attr( $item_id ); ?>]"
                           value="<?php echo esc_attr( $desc ); ?>"
                           class="widefat"
                           placeholder="<?php esc_attr_e( 'Texto exibido abaixo do título no cartão', 'grupoafirma' ); ?>" />
                </div>
            </div>
        </div>
    </div>
    <script>
    (function($){
        var $mega  = $('#<?php echo esc_js( $uid ); ?>-mega');
        var $type  = $('#<?php echo esc_js( $uid ); ?>-type');
        var $extra = $('#<?php echo esc_js( $uid ); ?>-extra');

        function toggleExtra() {
            var show = ($mega.length && $mega.is(':checked')) || ($type.length && $type.val() === 'card');
            show ? $extra.slideDown(200) : $extra.slideUp(200);
        }

        $mega.on('change', toggleExtra);
        $type.on('change', toggleExtra);
    })(jQuery);
    </script>
    <?php
}

add_action( 'wp_update_nav_menu_item', 'afirma_save_menu_item_fields', 10, 2 );
function afirma_save_menu_item_fields( $menu_id, $menu_item_db_id ) {
    update_post_meta( $menu_item_db_id, '_afirma_is_mega',
        isset( $_POST['menu-item-afirma-is-mega'][$menu_item_db_id] ) ? 1 : 0 );

    $fields = array(
        'menu-item-afirma-item-type'  => '_afirma_item_type',
        'menu-item-afirma-mega-image' => '_afirma_mega_image',
        'menu-item-afirma-mega-desc'  => '_afirma_mega_desc',
    );
    foreach ( $fields as $post_key => $meta_key ) {
        if ( isset( $_POST[$post_key][$menu_item_db_id] ) ) {
            update_post_meta( $menu_item_db_id, $meta_key, sanitize_text_field( $_POST[$post_key][$menu_item_db_id] ) );
        }
    }
}

// =============================================================================
// 9.1 SCRIPT DO MEDIA MODAL PARA O MEGA MENU
// =============================================================================
add_action( 'admin_print_footer_scripts', function() {
    $screen = get_current_screen();
    if ( ! $screen || $screen->base !== 'nav-menus' ) return;
    ?>
    <script>
    jQuery(document).ready(function($){
        var mediaFrame;
        var activeInput, activePreview;

        $(document).on('click', '.afirma-img-upload-btn', function(e) {
            e.preventDefault();
            activeInput = $('#' + $(this).data('target'));
            activePreview = $('#' + $(this).data('preview'));

            if ( mediaFrame ) {
                mediaFrame.open();
                return;
            }

            mediaFrame = wp.media({
                title: '<?php echo esc_js( __( 'Selecionar imagem do mega menu', 'grupoafirma' ) ); ?>',
                button: { text: '<?php echo esc_js( __( 'Usar esta imagem', 'grupoafirma' ) ); ?>' },
                multiple: false
            });

            mediaFrame.on('select', function() {
                var attachment = mediaFrame.state().get('selection').first().toJSON();
                if ( activeInput ) activeInput.val( attachment.url ).trigger('change');
                if ( activePreview ) {
                    activePreview.html(
                        '<img src="' + attachment.url + '" alt="" />'
                    );
                }
            });

            mediaFrame.open();
        });
    });
    </script>
    <?php
} );

// =============================================================================
// 10. WALKER DESKTOP — MEGA MENU COM SISTEMA DE COLUNAS
// =============================================================================
class AFIRMA_Walker_Nav_Menu extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_lvl( &$output, $depth = 0, $args = null ) {}

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $is_mega  = get_post_meta( $item->ID, '_afirma_is_mega',    true );
        $type     = get_post_meta( $item->ID, '_afirma_item_type',  true ) ?: 'link';
        $image    = get_post_meta( $item->ID, '_afirma_mega_image', true );
        $desc     = get_post_meta( $item->ID, '_afirma_mega_desc',  true );
        $has_kids = in_array( 'menu-item-has-children', $item->classes );

        // Detecta item ativo pelas classes padrão do WordPress
        $active_classes = array( 'current-menu-item', 'current-menu-ancestor', 'current-menu-parent', 'current_page_item', 'current_page_ancestor' );
        $is_active = ! empty( array_intersect( $active_classes, $item->classes ) );

        // Correção para CPTs (Serviços, Portfólio, etc)
        // Se a URL atual começa com o caminho do link do menu (e não for a home), marca como ativo
        if ( ! $is_active && ! empty( $item->url ) ) {
            $item_path = parse_url( $item->url, PHP_URL_PATH );
            $current_path = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
            if ( $item_path && $item_path !== '/' && strpos( $current_path, $item_path ) === 0 ) {
                $is_active = true;
            }
        }

        // Garante item da home ativo na página inicial
        if ( ! $is_active && is_front_page() && ! empty( $item->url ) ) {
            $site_root = trailingslashit( parse_url( home_url( '/' ), PHP_URL_PATH ) ?: '/' );
            $item_path = trailingslashit( parse_url( $item->url, PHP_URL_PATH ) ?: '/' );
            if ( $item_path === $site_root || $item_path === '/' ) {
                $is_active = true;
            }
        }

        if ( $depth === 0 ) {
            // Chevron animado apenas se tiver filhos
            $chevron = $has_kids
                ? ' <i class="bi bi-chevron-down" style="font-size:.6rem;opacity:.5;transition:transform .18s ease;" :style="open ? \'transform:rotate(180deg)\' : \'\'"></i>'
                : '';

            $active_cls = $is_active ? ' is-active' : '';

            $hover_data = $has_kids
                ? '{ open: false, closeTimer: null, openMenu() { clearTimeout(this.closeTimer); this.open = true }, closeMenu() { this.closeTimer = setTimeout(() => { this.open = false }, 200) } }'
                : '{ open: false }';
            $hover_events = $has_kids
                ? ' @mouseenter="openMenu()" @mouseleave="closeMenu()"'
                : '';

            $output .= '<div class="relative" x-data="' . $hover_data . '"' . $hover_events . '>';
            $output .= '<a href="' . esc_url( $item->url ) . '" class="nav-link' . $active_cls . '">'
                     . esc_html( $item->title ) . $chevron . '</a>';

            if ( $has_kids ) {
                if ( $is_mega ) {
                    // Mega menu: slide vertical via max-height (hover, estilo Preline)
                    $output .= '<div class="afirma-mega-menu" :class="{ \'is-open\': open }" :aria-hidden="!open" @mouseenter="openMenu()" @mouseleave="closeMenu()">';
                    $output .= '<div class="afirma-mega-menu__track">';
                    $output .= '<div class="afirma-mega-menu__panel">';
                    $output .= '<div class="pt-0 box-shadow-[0_20px_60px_rgba(0,0,0,.1)]">';
                    $output .= '<div class="bg-white border-t border-gray-100 shadow-[0_20px_60px_rgba(0,0,0,.1)] py-10">';
                    $output .= '<div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-10 items-start">';
                } else {
                    // Dropdown padrão com bordas arredondadas
                    $output .= '<div x-show="open" x-cloak '
                             . 'x-transition:enter="transition ease-out duration-200" '
                             . 'x-transition:enter-start="opacity-0 translate-y-1" '
                             . 'x-transition:enter-end="opacity-100 translate-y-0" '
                             . 'class="absolute left-0 min-w-[200px] pt-3 z-50">';
                    $output .= '<div class="bg-white border border-gray-100 shadow-xl rounded-2xl py-3 flex flex-col overflow-hidden">';
                }
            }

        } elseif ( $depth === 1 ) {
            // Coluna ou Cartão
            if ( $type === 'card' && $image ) {
                $output .= '<div class="col-span-1">';
                $output .= '<a href="' . esc_url( $item->url ) . '" class="group/card block relative overflow-hidden rounded-2xl aspect-[4/3] mb-4">';
                $output .= '<img src="' . esc_url( $image ) . '" alt="' . esc_attr( $item->title ) . '" '
                         . 'class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover/card:scale-105">';
                $output .= '<div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>';
                $output .= '<div class="absolute bottom-0 left-0 p-5">';
                $output .= '<h5 class="text-white font-bold text-sm uppercase tracking-wide">' . esc_html( $item->title ) . '</h5>';
                if ( $desc ) $output .= '<p class="text-white/70 text-[11px] leading-snug mt-1">' . esc_html( $desc ) . '</p>';
                $output .= '</div></a>';
                $output .= '<div class="flex flex-col gap-0.5">';
            } else {
                // Título da coluna com pill azul
                $output .= '<div class="col-span-1">';
                $output .= '<div class="flex items-center gap-2 mb-5">'
                         . '<span class="w-1 h-4 rounded-full bg-brand-orange shrink-0"></span>'
                         . '<span class="text-[10px] font-black uppercase tracking-[.18em] text-gray-800">' . esc_html( $item->title ) . '</span>'
                         . '</div>';
                $output .= '<div class="flex flex-col gap-0.5">';
            }

        } else {
            // Link dentro da coluna com hover bg e seta animada
            $output .= '<a href="' . esc_url( $item->url ) . '" '
                     . 'class="group/link flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-gray-500 font-medium '
                     . 'hover:text-brand-orange hover:bg-orange-50/70 transition-all">'
                     . '<i class="bi bi-arrow-right text-[9px] opacity-0 -translate-x-1 group-hover/link:opacity-100 group-hover/link:translate-x-0 transition-all text-brand-orange"></i>'
                     . esc_html( $item->title ) . '</a>';
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        $is_mega  = get_post_meta( $item->ID, '_afirma_is_mega', true );
        $has_kids = in_array( 'menu-item-has-children', $item->classes );

        if ( $depth === 0 ) {
            if ( $has_kids ) {
                $output .= $is_mega ? '</div></div></div></div></div></div>' : '</div></div>';
            }
            $output .= '</div>';
        } elseif ( $depth === 1 ) {
            $output .= '</div></div>';
        }
    }
}

// =============================================================================
// 11. WALKER MOBILE — OFFCANVAS COM ACORDEÃO (PALETA DARK)
// =============================================================================
class AFIRMA_Mobile_Walker extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" '
                 . 'class="flex flex-col gap-2 mt-2 ml-4 pl-4 border-l border-white/10">';
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</div>';
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $has_kids = in_array( 'menu-item-has-children', $item->classes );

        if ( $depth === 0 ) {
            if ( $has_kids ) {
                $output .= '<div x-data="{ open: false }" class="flex flex-col border-b border-white/5 last:border-0 pb-4 mb-4">';
                $output .= '<div class="flex items-center justify-between">';
                $output .= '<a href="' . esc_url( $item->url ) . '" '
                         . 'class="text-lg font-black uppercase tracking-tighter text-white/90 hover:text-brand-orange transition-colors">'
                         . esc_html( $item->title ) . '</a>';
                $output .= '<button @click="open = !open" '
                         . 'class="flex items-center justify-center w-10 h-10 rounded-xl bg-white/5 text-white/40 hover:text-white transition-all" '
                         . 'aria-label="Expandir">'
                         . '<i class="bi transition-transform duration-300" :class="open ? \'bi-dash-lg rotate-180\' : \'bi-plus-lg\'"></i>'
                         . '</button>';
                $output .= '</div>';
            } else {
                $output .= '<a href="' . esc_url( $item->url ) . '" '
                         . 'class="block py-4 text-lg font-black uppercase tracking-tighter text-white/90 hover:text-brand-orange border-b border-white/5 last:border-0 transition-colors">'
                         . esc_html( $item->title ) . '</a>';
            }
        } else {
            $output .= '<a href="' . esc_url( $item->url ) . '" '
                     . 'class="flex items-center gap-3 py-2 text-sm text-white/50 font-bold hover:text-white transition-colors group">'
                     . '<span class="w-1.5 h-1.5 rounded-full bg-brand-orange/30 group-hover:bg-brand-orange transition-colors"></span>'
                     . esc_html( $item->title ) . '</a>';
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        if ( $depth === 0 && in_array( 'menu-item-has-children', $item->classes ) ) {
            $output .= '</div>';
        }
    }
}

// =============================================================================
// 12. FALLBACK: MENU NÃO CONFIGURADO
// =============================================================================
function afirma_menu_fallback() {
    echo '<span class="text-xs text-orange-400 font-mono px-2 opacity-70">'
       . 'Nenhum menu atribuído &mdash; configure em Aparência &rsaquo; Menus'
       . '</span>';
}

// =============================================================================
// 13. CPT: ORÇAMENTOS (LEADS DO CHATBOT)
// =============================================================================
add_action( 'init', 'afirma_register_orcamentos_cpt' );
function afirma_register_orcamentos_cpt() {
    register_post_type( 'orcamento', array(
        'labels'       => array(
            'name'          => 'Orçamentos',
            'singular_name' => 'Orçamento',
            'menu_name'     => 'Orçamentos',
            'all_items'     => 'Todos os Orçamentos',
            'add_new_item'  => 'Novo Orçamento',
        ),
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'menu_icon'     => 'dashicons-format-chat',
        'supports'      => array( 'title' ),
        'show_in_rest'  => false,
        'capability_type' => 'post',
        'map_meta_cap'  => true,
    ) );
}

// Meta fields para exibição no admin
add_action( 'add_meta_boxes', 'afirma_orcamento_metaboxes' );
function afirma_orcamento_metaboxes() {
    add_meta_box( 'afirma_orcamento_data', 'Dados do Lead', 'afirma_orcamento_metabox_cb', 'orcamento', 'normal', 'high' );
}
function afirma_orcamento_metabox_cb( $post ) {
    $fields = array(
        'nome'             => 'Nome',
        'whatsapp'         => 'WhatsApp',
        'email'            => 'E-mail',
        'endereco'         => 'Endereço',
        'servico'          => 'Serviço',
        'possui_arte'      => 'Possui Arte?',
        'tamanho'          => 'Tamanho',
        'local_instalacao' => 'Local de Instalação',
        'ambiente'         => 'Ambiente',
        'prazo'            => 'Prazo',
        'tipo_projeto'     => 'Tipo de Projeto',
        'objetivo'         => 'Objetivo',
        'observacoes'      => 'Observações',
    );
    echo '<table style="width:100%;border-collapse:collapse;">';
    foreach ( $fields as $key => $label ) {
        $value = get_post_meta( $post->ID, '_afirma_' . $key, true );
        if ( ! $value ) continue;
        echo '<tr style="border-bottom:1px solid #eee;">';
        echo '<td style="padding:10px 12px;font-weight:600;color:#555;width:160px;font-size:11px;text-transform:uppercase;letter-spacing:.04em;">' . esc_html( $label ) . '</td>';
        echo '<td style="padding:10px 12px;font-size:13px;">';
        
        if ( $key === 'whatsapp' ) {
            $clean_wa = preg_replace( '/[^0-9]/', '', $value );
            echo '<a href="https://wa.me/' . esc_attr( $clean_wa ) . '" target="_blank" style="color:#F05C36;text-decoration:none;font-weight:bold;"><i class="dashicons dashicons-whatsapp" style="font-size:16px;margin-right:4px;"></i>' . esc_html( $value ) . '</a>';
        } elseif ( $key === 'endereco' || $key === 'local_instalacao' ) {
            echo '<a href="https://www.google.com/maps/search/' . rawurlencode( $value ) . '" target="_blank" style="color:#F05C36;text-decoration:none;"><i class="dashicons dashicons-location" style="font-size:16px;margin-right:4px;"></i>' . esc_html( $value ) . '</a>';
        } else {
            echo esc_html( $value );
        }
        
        echo '</td>';
        echo '</tr>';
    }
    echo '</table>';
}

// =============================================================================
// 14. REST API: SALVAR ORÇAMENTO
// =============================================================================
add_action( 'rest_api_init', function() {
    register_rest_route( 'afirma/v1', '/orcamento', array(
        'methods'             => 'POST',
        'callback'            => 'afirma_rest_save_orcamento',
        'permission_callback' => '__return_true',
    ) );
} );

function afirma_rest_save_orcamento( WP_REST_Request $request ) {
    $data = $request->get_json_params() ?: $request->get_body_params();
    
    $post_id  = isset( $data['id'] ) ? intval( $data['id'] ) : 0;
    $nome     = sanitize_text_field( $data['nome']     ?? '' );
    $servico  = sanitize_text_field( $data['servico']  ?? '' );
    $is_final = isset( $data['is_final'] ) && $data['is_final'];
    $is_delete = isset( $data['delete'] ) && $data['delete'];

    if ( $is_delete && $post_id > 0 ) {
        wp_delete_post( $post_id, true );
        return new WP_REST_Response( array( 'success' => true ), 200 );
    }

    $post_args = array(
        'post_type'   => 'orcamento',
        'post_status' => 'publish',
    );

    if ( $post_id > 0 ) {
        $post_args['ID'] = $post_id;
        if ( $nome ) $post_args['post_title'] = $nome . ($servico ? ' — ' . $servico : '') . ' — ' . current_time( 'd/m/Y H:i' );
        wp_update_post( $post_args );
    } else {
        if ( ! $nome ) return new WP_REST_Response( array( 'success' => false, 'message' => 'Nome é necessário para criar o registro.' ), 400 );
        $post_args['post_title'] = $nome . ($servico ? ' — ' . $servico : '') . ' — ' . current_time( 'd/m/Y H:i' );
        $post_id = wp_insert_post( $post_args );
    }

    if ( is_wp_error( $post_id ) ) {
        return new WP_REST_Response( array( 'success' => false ), 500 );
    }

    // Flag de conclusão
    update_post_meta( $post_id, '_afirma_is_completed', $is_final ? '1' : '0' );

    $meta_fields = array(
        'nome', 'whatsapp', 'email', 'endereco', 'servico', 'possui_arte',
        'tamanho', 'local_instalacao', 'ambiente', 'prazo',
        'tipo_projeto', 'objetivo', 'observacoes',
    );
    foreach ( $meta_fields as $field ) {
        if ( isset( $data[ $field ] ) ) {
            update_post_meta( $post_id, '_afirma_' . $field, sanitize_text_field( $data[ $field ] ) );
        }
    }

    // Só envia e-mail se for a finalização completa
    if ( $is_final ) {
        $admin_email = get_option( 'admin_email' );
        $subject     = '[AFIRMA Chat] Lead Finalizado: ' . $nome;
        $body        = "Um lead completou o fluxo do chatbot:\n\n";
        foreach ( $meta_fields as $field ) {
            $val = get_post_meta( $post_id, '_afirma_' . $field, true );
            if ( $val ) $body .= strtoupper( $field ) . ': ' . $val . "\n";
        }
        $body .= "\nLink do Admin: " . admin_url( 'post.php?post=' . $post_id . '&action=edit' );
        wp_mail( $admin_email, $subject, $body );
    }

    return new WP_REST_Response( array( 'success' => true, 'id' => $post_id ), 200 );
}

// =============================================================================
// 15. EXPORTAÇÃO DE ORÇAMENTOS (CSV)
// =============================================================================
add_action( 'manage_posts_extra_tablenav', 'afirma_add_export_button_to_orcamentos' );
function afirma_add_export_button_to_orcamentos( $which ) {
    global $typenow;
    if ( 'orcamento' !== $typenow || 'top' !== $which ) return;
    ?>
    <div class="alignleft actions">
        <a href=" echo esc_url( add_query_arg( 'export_afirma_orcamentos', '1', admin_url( 'edit.php?post_type=orcamento' ) ) ); ?>" class="button button-primary">
            Exportar Planilha (CSV)
        </a>
    </div>
    <?php
}

add_action( 'admin_init', 'afirma_handle_orcamento_export' );
function afirma_handle_orcamento_export() {
    if ( ! isset( $_GET['export_afirma_orcamentos'] ) || ! current_user_can( 'edit_posts' ) ) return;

    $args = array(
        'post_type'      => 'orcamento',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    $posts = get_posts( $args );
    if ( ! $posts ) return;

    $filename = 'orcamentos-afirma-' . date( 'd-m-Y' ) . '.csv';
    
    header( 'Content-Type: text/csv; charset=utf-8' );
    header( 'Content-Disposition: attachment; filename=' . $filename );
    
    $output = fopen( 'php://output', 'w' );
    
    // BOM para o Excel abrir com caracteres especiais (UTF-8) corretamente
    fputs( $output, $bom = chr(0xEF) . chr(0xBB) . chr(0xBF) );

    // Cabeçalho da Planilha
    fputcsv( $output, array(
        'Nome', 'WhatsApp', 'Email', 'Endereço', 'Serviço', 'Possui Arte', 
        'Tamanho', 'Local', 'Ambiente', 'Prazo', 'Tipo Projeto', 'Objetivo', 'Observações'
    ), ';' );

    $fields = array(
        'nome', 'whatsapp', 'email', 'endereco', 'servico', 'possui_arte',
        'tamanho', 'local_instalacao', 'ambiente', 'prazo',
        'tipo_projeto', 'objetivo', 'observacoes',
    );

    foreach ( $posts as $post ) {
        $row = array();
        foreach ( $fields as $field ) {
            $row[] = get_post_meta( $post->ID, '_afirma_' . $field, true );
        }
        fputcsv( $output, $row, ';' );
    }

    fclose( $output );
    exit;
}

// =============================================================================
// 16. LIMPEZA AUTOMÁTICA DE LEADS INCOMPLETOS
// =============================================================================
if ( ! wp_next_scheduled( 'afirma_cleanup_leads_cron' ) ) {
    wp_schedule_event( time(), 'hourly', 'afirma_cleanup_leads_cron' );
}

add_action( 'afirma_cleanup_leads_cron', 'afirma_cleanup_incomplete_leads' );
function afirma_cleanup_incomplete_leads() {
    $args = array(
        'post_type'      => 'orcamento',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_query'     => array(
            array(
                'key'   => '_afirma_is_completed',
                'value' => '0',
            ),
        ),
        'date_query'     => array(
            array(
                'before' => '1 hour ago',
            ),
        ),
    );

    $leads = get_posts( $args );

    if ( $leads ) {
        foreach ( $leads as $lead ) {
            wp_delete_post( $lead->ID, true );
        }
    }
}



// =============================================================================
// 11. SISTEMA DE AVALIAÇÕES & RATING (SEO RICH SNIPPETS)
// =============================================================================


// Salva a nota no banco de dados
add_action( 'comment_post', 'afirma_save_comment_rating' );
function afirma_save_comment_rating( $comment_id ) {
    if ( isset( $_POST['rating'] ) && ! empty( $_POST['rating'] ) ) {
        $rating = intval( $_POST['rating'] );
        add_comment_meta( $comment_id, 'afirma_rating', $rating );
    }
}

// Função para pegar a média de avaliação de um post
function afirma_get_post_rating( $post_id ) {
    $comments = get_comments( array( 'post_id' => $post_id, 'status' => 'approve' ) );
    $total = 0;
    $count = 0;
    foreach ( $comments as $comment ) {
        $rating = get_comment_meta( $comment->comment_ID, 'afirma_rating', true );
        if ( $rating ) {
            $total += intval( $rating );
            $count++;
        }
    }
    if ( $count === 0 ) return array( 'average' => 5, 'count' => 1 ); // Fallback para SEO
    return array( 'average' => round( $total / $count, 1 ), 'count' => $count );
}

// =============================================================================
// 12. AJAX COMMENTS HANDLER
// =============================================================================
add_action( 'wp_ajax_afirma_submit_comment', 'afirma_ajax_submit_comment' );
add_action( 'wp_ajax_nopriv_afirma_submit_comment', 'afirma_ajax_submit_comment' );

function afirma_ajax_submit_comment() {
    $user = wp_get_current_user();
    
    $comment_post_ID = intval( $_POST['comment_post_ID'] );
    $comment_content = sanitize_textarea_field( $_POST['comment'] );
    $comment_parent  = intval( $_POST['comment_parent'] );

    $comment_data = array(
        'comment_post_ID'      => $comment_post_ID,
        'comment_content'      => $comment_content,
        'comment_type'         => '',
        'comment_parent'       => $comment_parent,
    );

    if ( $user->exists() ) {
        $comment_data['user_id']              = $user->ID;
        $comment_data['comment_author']       = $user->display_name;
        $comment_data['comment_author_email'] = $user->user_email;
        $comment_data['comment_author_url']   = $user->user_url;
    } else {
        $comment_data['comment_author']       = sanitize_text_field( $_POST['author'] );
        $comment_data['comment_author_email'] = sanitize_email( $_POST['email'] );
    }

    $comment_id = wp_new_comment( $comment_data );

    if ( ! is_wp_error( $comment_id ) ) {
        if ( isset( $_POST['rating'] ) ) {
            update_comment_meta( $comment_id, 'afirma_rating', intval( $_POST['rating'] ) );
        }
        
        $status = wp_get_comment_status( $comment_id );
        $message = ( $status === 'approved' ) ? 'Comentário enviado com sucesso!' : 'Comentário aguardando moderação.';
        
        // Render the new comment HTML to return it
        $comment = get_comment( $comment_id );
        $has_parent = $comment->comment_parent !== '0';
        
        // Tree structure classes for AJAX injection
        $margin_left = $has_parent ? 'ml-8 md:ml-16 mt-6 border-l-2 border-brand-gray/50 pl-8' : 'mb-12';
        $avatar_size = $has_parent ? 40 : 56;
        $text_size = $has_parent ? 'text-xs' : 'text-sm';
        
        ob_start();
        ?>
        <li id="comment- echo $comment_id; ?>" class="group opacity-0 translate-y-4 transition-all duration-500  echo $margin_left; ?>  echo $status === '0' ? 'bg-amber-50/50 p-6 rounded-2xl border border-amber-100' : ''; ?> list-none">
            <div class="flex gap-4 md:gap-6">
                <div class="shrink-0">
                    <div class=" echo $has_parent ? 'w-10 h-10' : 'w-14 h-14'; ?> rounded-2xl overflow-hidden bg-brand-gray border-2 border-white shadow-sm">
                         echo get_avatar( $comment, $avatar_size ); ?>
                    </div>
                </div>
                <div class="flex-1">
                    <div class="flex flex-col md:flex-row md:items-center justify-between mb-2 gap-2">
                        <div class="flex items-center gap-3">
                            <h5 class="font-black uppercase tracking-tighter  echo $text_size; ?> text-brand-black"> echo get_comment_author($comment); ?></h5>
                             if ($status === '0') : ?>
                                <span class="bg-amber-500 text-white text-[7px] font-black uppercase px-2 py-0.5 rounded-full tracking-widest">Pendente</span>
                             endif; ?>
                        </div>
                        <time class="text-[8px] text-gray-400 uppercase tracking-widest font-bold italic"> echo get_comment_date('', $comment); ?> às  echo get_comment_time('', $comment); ?></time>
                    </div>
                     if ( $rating = get_comment_meta($comment_id, 'afirma_rating', true) ) : ?>
                         if (!$has_parent) : ?>
                            <div class="flex gap-1 text-amber-400 mb-4 text-[11px]">
                                 for ( $i = 1; $i <= 5; $i++ ) : ?>
                                    <i class="bi  echo $i <= $rating ? 'bi-star-fill' : 'bi-star'; ?>"></i>
                                 endfor; ?>
                            </div>
                         endif; ?>
                     endif; ?>
                    <div class="text-slate-600  echo $text_size; ?> leading-relaxed max-w-none">
                         echo get_comment_text($comment); ?>
                    </div>
                     if ( $status === '0' ) : ?>
                        <p class="text-[9px] text-amber-600 uppercase font-bold mt-4 tracking-widest italic">Aguardando moderação...</p>
                     endif; ?>
                </div>
            </div>
        </li>
    <?php    
        $comment_html = ob_get_clean();
        
        wp_send_json_success( array( 
            'message' => $message,
            'comment_html' => $comment_html
        ) );
    } else {
        wp_send_json_error( array( 'message' => 'Erro ao enviar comentário. Tente novamente.' ) );
    }
}
?>

<?php
// MODERAÇÃO DE COMENTÁRIOS VIA AJAX (FRONTEND)
add_action( 'wp_ajax_afirma_moderate_comment', 'afirma_ajax_moderate_comment' );
function afirma_ajax_moderate_comment() {
    if ( ! current_user_can( 'moderate_comments' ) ) {
        wp_send_json_error( array( 'message' => 'Sem permissão.' ) );
    }

    $comment_id = intval( $_POST['comment_id'] );
    $status = sanitize_text_field( $_POST['status'] );

    if ( $status === 'approve' ) {
        wp_set_comment_status( $comment_id, 'approve' );
        wp_send_json_success();
    } elseif ( $status === 'delete' ) {
        wp_delete_comment( $comment_id, true ); // true = force delete (bypass trash)
        wp_send_json_success();
    }

    wp_send_json_error();
}



// ---------------------------------------------------------
// SMTP CONFIGURATION (PHPMailer)
// ---------------------------------------------------------
add_action( 'phpmailer_init', 'afirma_configure_smtp' );
function afirma_configure_smtp( $phpmailer ) {
    $host = get_option('afirma_smtp_host');
    if (!$host) return;

    $phpmailer->isSMTP();
    $phpmailer->Host       = $host;
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Port       = get_option('afirma_smtp_port', '587');
    $phpmailer->Username   = get_option('afirma_smtp_user', '');
    $phpmailer->Password   = get_option('afirma_smtp_pass', '');
    $phpmailer->SMTPSecure = get_option('afirma_smtp_secure', 'tls');
    $phpmailer->From       = get_option('afirma_smtp_user', '');
    $phpmailer->FromName   = 'Afirma Sign - Site';
}

// ---------------------------------------------------------
// CONTACT FORM HANDLER (REST API)
// ---------------------------------------------------------
add_action( 'rest_api_init', function () {
    register_rest_route( 'afirma/v1', '/contact', array(
        'methods' => 'POST',
        'callback' => 'afirma_handle_contact_form',
        'permission_callback' => '__return_true'
    ) );
} );

function afirma_handle_contact_form( $request ) {
    $params = $request->get_json_params();
    
    $name    = sanitize_text_field( $params['name'] ?? '' );
    $phone   = sanitize_text_field( $params['phone'] ?? '' );
    $service = sanitize_text_field( $params['service'] ?? '' );
    $message = sanitize_textarea_field( $params['message'] ?? '' );
    
    if ( empty($name) || empty($phone) ) {
        return new WP_REST_Response( array( 'success' => false, 'message' => 'Nome e WhatsApp são obrigatórios.' ), 400 );
    }

    $to = get_option('afirma_contact_email', get_option('admin_email'));
    $subject = 'Novo Contato do Site: ' . $name;
    
    $body = "<h2>Novo Lead do Site</h2>";
    $body .= "<p><strong>Nome:</strong> {$name}</p>";
    $body .= "<p><strong>WhatsApp:</strong> {$phone}</p>";
    $body .= "<p><strong>Serviço:</strong> {$service}</p>";
    $body .= "<p><strong>Mensagem:</strong><br>{$message}</p>";
    
    $headers = array('Content-Type: text/html; charset=UTF-8');
    
    $sent = wp_mail( $to, $subject, $body, $headers );
    
    if ( $sent ) {
        return new WP_REST_Response( array( 'success' => true, 'message' => 'Sua mensagem foi enviada com sucesso!' ), 200 );
    } else {
        return new WP_REST_Response( array( 'success' => false, 'message' => 'Erro ao enviar e-mail. Verifique as configurações de SMTP.' ), 500 );
    }
}

/**
 * PERFORMANCE & CACHE SYSTEM
 */

// REST Endpoint: Clear Cache
add_action("rest_api_init", function () {
    register_rest_route("afirma/v1", "/clear-cache", array(
        "methods" => "POST",
        "callback" => "afirma_handle_clear_cache",
        "permission_callback" => function () {
            return current_user_can("manage_options");
        }
    ));
});

function afirma_handle_clear_cache() {
    global $wpdb;
    $wpdb->query("DELETE FROM $wpdb->options WHERE option_name LIKE \"_transient_afirma_frag_%\" OR option_name LIKE \"_transient_timeout_afirma_frag_%\"");
    return new WP_REST_Response(array("message" => "Cache de fragmentos limpo com sucesso!"), 200);
}

/**
 * AFIRMA Fragment Cache Helper
 * Wraps heavy content in a transient cache
 */
function afirma_get_cached_fragment($key, $callback) {
    if (get_option("afirma_enable_cache") !== "1") {
        return $callback();
    }

    $cache_key = "afirma_frag_" . $key;
    $duration = (int)get_option("afirma_cache_duration", 3600);
    $cached = get_transient($cache_key);

    if ($cached !== false) {
        return $cached . "\n<!-- AFIRMA Cache Active: " . $key . " -->";
    }

    $content = $callback();
    set_transient($cache_key, $content, $duration);
    return $content;
}

/**
 * Page Load Time Calculator
 */
add_action("wp_footer", function() {
    if (current_user_can("manage_options")) {
        echo "<!-- Page loaded in " . timer_stop(0, 3) . " seconds -->";
        echo "<div style=\"position:fixed; bottom: 5px; right: 5px; font-size: 8px; color: rgba(255,255,255,0.2); pointer-events:none; z-index:9999;\">AFIRMA Turbo: " . timer_stop(0, 3) . "s</div>";
    }
}, 999);

// =============================================================================
// 17. SISTEMA DE NEWSLETTER (AFIRMA HUB)
// =============================================================================

// Criação da Tabela de Inscritos
function afirma_newsletter_setup_db() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'afirma_subscribers';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        email varchar(100) NOT NULL,
        name varchar(100) DEFAULT '',
        token varchar(64) NOT NULL,
        status varchar(20) DEFAULT 'active',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        UNIQUE KEY email (email)
    ) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql );
}
add_action( 'after_switch_theme', 'afirma_newsletter_setup_db' );
add_action( 'after_switch_theme', function() {
    flush_rewrite_rules( false );
} );
// Executar também no init se a tabela não existir (segurança para ambientes de dev)
add_action( 'init', function() {
    if ( is_admin() && get_option( 'afirma_newsletter_db_version' ) != '1.1' ) {
        afirma_newsletter_setup_db();
        update_option( 'afirma_newsletter_db_version', '1.1' );
    }
} );

// REST API: Inscrição
add_action( 'rest_api_init', function () {
    register_rest_route( 'afirma/v1', '/newsletter/subscribe', array(
        'methods' => 'POST',
        'callback' => 'afirma_handle_newsletter_subscribe',
        'permission_callback' => '__return_true'
    ) );
    
    register_rest_route( 'afirma/v1', '/newsletter/delete/(?P<id>\d+)', array(
        'methods' => 'DELETE',
        'callback' => 'afirma_handle_newsletter_delete',
        'permission_callback' => function () {
            return current_user_can( 'manage_options' );
        }
    ) );

    register_rest_route( 'afirma/v1', '/newsletter/broadcast', array(
        'methods' => 'POST',
        'callback' => 'afirma_handle_newsletter_broadcast',
        'permission_callback' => function () {
            return current_user_can( 'manage_options' );
        }
    ) );
} );

function afirma_handle_newsletter_broadcast( $request ) {
    global $wpdb;
    $params = $request->get_json_params();
    $subject = sanitize_text_field( $params['subject'] ?? '' );
    $message = wp_kses_post( $params['message'] ?? '' );

    if ( empty($subject) || empty($message) ) {
        return new WP_REST_Response( array( 'success' => false, 'message' => 'Assunto e mensagem são necessários.' ), 400 );
    }

    $table_name = $wpdb->prefix . 'afirma_subscribers';
    $subscribers = $wpdb->get_results( "SELECT email, token FROM $table_name WHERE status = 'active'" );

    if ( empty( $subscribers ) ) {
        return new WP_REST_Response( array( 'success' => false, 'message' => 'Nenhum inscrito ativo encontrado.' ), 400 );
    }

    $count = 0;
    foreach ( $subscribers as $sub ) {
        $unsubscribe_url = home_url( '/cancelar-assinatura/?token=' . $sub->token );
        
        $body = "
        <div style='font-family: sans-serif; max-width: 600px; margin: 0 auto; background: #f9f9f9; padding: 20px; border-radius: 10px;'>
            <div style='background: #000; padding: 30px; border-radius: 10px; color: #fff; text-align: center;'>
                <h1 style='text-transform: uppercase; letter-spacing: -1px; margin: 0;'>GRUPO<span style='color: #F05C36;'>AFIRMA</span></h1>
                <p style='font-size: 10px; text-transform: uppercase; letter-spacing: 2px; opacity: 0.5;'>Comunicado Oficial</p>
            </div>
            
            <div style='background: #fff; margin-top: -20px; padding: 40px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);'>
                <div style='color: #333; line-height: 1.8; font-size: 16px;'>
                    " . nl2br($message) . "
                </div>
            </div>
            
            <div style='text-align: center; padding: 20px; color: #999; font-size: 10px; text-transform: uppercase; letter-spacing: 1px;'>
                <p>&copy; " . date('Y') . " Afirma Sign. Todos os direitos reservados.</p>
                <p><a href='{$unsubscribe_url}' style='color: #F05C36; text-decoration: none;'>Não quero mais receber estes e-mails</a></p>
            </div>
        </div>
        ";

        $headers = array('Content-Type: text/html; charset=UTF-8');
        wp_mail( $sub->email, $subject, $body, $headers );
        $count++;
    }

    return new WP_REST_Response( array( 'success' => true, 'message' => "E-mail enviado com sucesso para {$count} inscritos!" ), 200 );
}

function afirma_handle_newsletter_delete( $request ) {
    global $wpdb;
    $id = $request['id'];
    $table_name = $wpdb->prefix . 'afirma_subscribers';
    $wpdb->delete( $table_name, array( 'id' => $id ) );
    return new WP_REST_Response( array( 'success' => true ), 200 );
}

function afirma_handle_newsletter_subscribe( $request ) {
    global $wpdb;
    $params = $request->get_json_params();
    $email = sanitize_email( $params['email'] ?? '' );
    $name  = sanitize_text_field( $params['name'] ?? '' );

    if ( ! is_email( $email ) ) {
        return new WP_REST_Response( array( 'success' => false, 'message' => 'E-mail inválido.' ), 400 );
    }

    $table_name = $wpdb->prefix . 'afirma_subscribers';
    $exists = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table_name WHERE email = %s", $email ) );

    if ( $exists ) {
        $wpdb->update( $table_name, array( 'status' => 'active' ), array( 'id' => $exists ) );
        return new WP_REST_Response( array( 'success' => true, 'message' => 'Bem-vindo de volta! Sua assinatura foi reativada.' ), 200 );
    }

    $token = wp_generate_password( 32, false );
    $inserted = $wpdb->insert( $table_name, array(
        'email' => $email,
        'name'  => $name,
        'token' => $token,
        'status' => 'active'
    ) );

    if ( $inserted ) {
        return new WP_REST_Response( array( 'success' => true, 'message' => 'Inscrição realizada com sucesso! Prepare-se para o Visual Absurdo.' ), 200 );
    }

    return new WP_REST_Response( array( 'success' => false, 'message' => 'Erro ao processar inscrição.' ), 500 );
}

// Automação: Enviar Newsletter ao publicar novo post
add_action( 'transition_post_status', 'afirma_send_newsletter_on_publish', 10, 3 );
function afirma_send_newsletter_on_publish( $new_status, $old_status, $post ) {
    if ( $new_status !== 'publish' || $old_status === 'publish' || $post->post_type !== 'post' ) {
        return;
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'afirma_subscribers';
    $subscribers = $wpdb->get_results( "SELECT email, token FROM $table_name WHERE status = 'active'" );

    if ( empty( $subscribers ) ) return;

    $post_title = get_the_title( $post->ID );
    $post_url   = get_permalink( $post->ID );
    $post_thumb = get_the_post_thumbnail_url( $post->ID, 'medium_large' );
    $post_excerpt = get_the_excerpt( $post->ID );
    
    foreach ( $subscribers as $sub ) {
        $unsubscribe_url = home_url( '/cancelar-assinatura/?token=' . $sub->token );
        
        $subject = "🔥 Novo no Blog AFIRMA: " . $post_title;
        
        $body = "
        <div style='font-family: sans-serif; max-width: 600px; margin: 0 auto; background: #f9f9f9; padding: 20px; border-radius: 10px;'>
            <div style='background: #000; padding: 30px; border-radius: 10px; color: #fff; text-align: center;'>
                <h1 style='text-transform: uppercase; letter-spacing: -1px; margin: 0;'>GRUPO<span style='color: #F05C36;'>AFIRMA</span></h1>
                <p style='font-size: 10px; text-transform: uppercase; letter-spacing: 2px; opacity: 0.5;'>Hub de Conhecimento Visual</p>
            </div>
            
            <div style='background: #fff; margin-top: -20px; padding: 40px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);'>
                " . ($post_thumb ? "<img src='{$post_thumb}' style='width: 100%; border-radius: 10px; margin-bottom: 30px;' alt='{$post_title}'>" : "") . "
                <h2 style='text-transform: uppercase; font-weight: 900; line-height: 1; margin-bottom: 20px; font-size: 24px;'>{$post_title}</h2>
                <p style='color: #666; line-height: 1.6; margin-bottom: 30px;'>{$post_excerpt}</p>
                
                <a href='{$post_url}' style='display: inline-block; background: #000; color: #fff; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; text-transform: uppercase; font-size: 12px; letter-spacing: 1px;'>Ver Artigo Completo</a>
            </div>
            
            <div style='text-align: center; padding: 20px; color: #999; font-size: 10px; text-transform: uppercase; letter-spacing: 1px;'>
                <p>&copy; " . date('Y') . " Afirma Sign. Todos os direitos reservados.</p>
                <p><a href='{$unsubscribe_url}' style='color: #F05C36; text-decoration: none;'>Não quero mais receber estas novidades</a></p>
            </div>
        </div>
        ";

        $headers = array('Content-Type: text/html; charset=UTF-8');
        wp_mail( $sub->email, $subject, $body, $headers );
    }
}

// Handler para Cancelamento de Assinatura
add_action( 'template_redirect', function() {
    if ( strpos( $_SERVER['REQUEST_URI'], '/cancelar-assinatura/' ) !== false ) {
        global $wpdb;
        $token = sanitize_text_field( $_GET['token'] ?? '' );
        
        if ( ! empty( $token ) ) {
            $table_name = $wpdb->prefix . 'afirma_subscribers';
            $wpdb->update( $table_name, array( 'status' => 'unsubscribed' ), array( 'token' => $token ) );
        }
        
        // Carrega o template customizado
        include get_template_directory() . '/newsletter-unsubscribe.php';
        exit;
    }
} );

// =============================================================================
// 18. SISTEMA DE LIKES & COMPARTILHAMENTO
// =============================================================================

// REST API: Like Post
add_action( 'rest_api_init', function () {
    register_rest_route( 'afirma/v1', '/like/(?P<id>\d+)', array(
        'methods' => 'POST',
        'callback' => 'afirma_handle_post_like',
        'permission_callback' => '__return_true'
    ) );
} );

function afirma_handle_post_like( $request ) {
    $post_id = $request['id'];
    $current_likes = (int) get_post_meta( $post_id, '_afirma_likes', true );
    
    // Cookie-based simple protection (can be bypassed but good for UI)
    $cookie_name = 'afirma_liked_' . $post_id;
    if ( isset( $_COOKIE[$cookie_name] ) ) {
        return new WP_REST_Response( array( 'success' => false, 'message' => 'Você já curtiu este artigo.', 'likes' => $current_likes ), 200 );
    }

    $new_likes = $current_likes + 1;
    update_post_meta( $post_id, '_afirma_likes', $new_likes );
    
    // Set cookie for 30 days
    setcookie( $cookie_name, '1', time() + ( 30 * DAY_IN_SECONDS ), COOKIEPATH, COOKIE_DOMAIN );

    return new WP_REST_Response( array( 'success' => true, 'likes' => $new_likes ), 200 );
}

// Helper: Get Share Links
function afirma_get_share_links( $post_id ) {
    $url   = urlencode( get_permalink( $post_id ) );
    $title = urlencode( get_the_title( $post_id ) );
    
    return array(
        'whatsapp' => "https://api.whatsapp.com/send?text={$title}%20{$url}",
        'facebook' => "https://www.facebook.com/sharer/sharer.php?u={$url}",
        'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url={$url}",
        'twitter'  => "https://twitter.com/intent/tweet?text={$title}&url={$url}"
    );
}

// =============================================================================
// 19. METABOX PARA SEO LOCAL (POSTS E PÁGINAS)
// =============================================================================
add_action( 'add_meta_boxes', 'afirma_post_local_seo_metabox' );
function afirma_post_local_seo_metabox() {
    $screens = array( 'post', 'page' );
    foreach ( $screens as $screen ) {
        add_meta_box( 'afirma_post_local_seo', 'Configurações de SEO Local', 'afirma_post_local_seo_cb', $screen, 'normal', 'high' );
    }
}

function afirma_post_local_seo_cb( $post ) {
    wp_nonce_field( 'afirma_post_local_seo_nonce', 'afirma_post_local_seo_nonce_field' );
    $local_enabled     = get_post_meta( $post->ID, '_afirma_post_local_seo_enabled', true );
    $local_locations   = get_post_meta( $post->ID, '_afirma_post_local_seo_locations', true );
    $local_description = get_post_meta( $post->ID, '_afirma_post_local_seo_description', true );
    ?>
    <p>
        <label>
            <input type="checkbox" name="afirma_post_local_seo_enabled" value="1" <?php checked( $local_enabled, '1' ); ?>>
            Ativar páginas locais para este artigo
        </label>
    </p>
    <p>
        <label for="afirma_post_local_seo_locations"><strong>Cidades para SEO local</strong></label><br>
        <textarea id="afirma_post_local_seo_locations" name="afirma_post_local_seo_locations" rows="8" class="widefat" placeholder="Campinas | Cambuí, Centro&#10;São Paulo | Pinheiros, Lapa"><?php echo esc_textarea( $local_locations ); ?></textarea>
        <span class="description">Use uma cidade por linha. Opcionalmente informe bairros ou regiões depois de uma barra vertical: <code>Cidade | Bairro 1, Bairro 2</code>.</span>
    </p>
    <p>
        <label for="afirma_post_local_seo_description"><strong>Texto de apoio local</strong></label><br>
        <textarea id="afirma_post_local_seo_description" name="afirma_post_local_seo_description" rows="4" class="widefat" placeholder="Ex: Dicas e guias de climatização para a região..."><?php echo esc_textarea( $local_description ); ?></textarea>
        <span class="description">Esse texto entra nas páginas locais junto com o conteúdo principal do artigo.</span>
    </p>
<?php }
add_action( 'save_post', 'afirma_save_post_local_seo' );
function afirma_save_post_local_seo( $post_id ) {
    if ( ! isset( $_POST['afirma_post_local_seo_nonce_field'] ) || ! wp_verify_nonce( $_POST['afirma_post_local_seo_nonce_field'], 'afirma_post_local_seo_nonce' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( isset( $_POST['post_type'] ) && in_array( $_POST['post_type'], array( 'post', 'page' ) ) ) {
        if ( 'page' === $_POST['post_type'] ) {
            if ( ! current_user_can( 'edit_page', $post_id ) ) return;
        } else {
            if ( ! current_user_can( 'edit_post', $post_id ) ) return;
        }
    } else {
        return;
    }
    
    update_post_meta( $post_id, '_afirma_post_local_seo_enabled', isset( $_POST['afirma_post_local_seo_enabled'] ) ? '1' : '0' );
    update_post_meta( $post_id, '_afirma_post_local_seo_locations', isset( $_POST['afirma_post_local_seo_locations'] ) ? sanitize_textarea_field( wp_unslash( $_POST['afirma_post_local_seo_locations'] ) ) : '' );
    update_post_meta( $post_id, '_afirma_post_local_seo_description', isset( $_POST['afirma_post_local_seo_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['afirma_post_local_seo_description'] ) ) : '' );
}

// =============================================================================
// 20. FUNÇÕES AUXILIARES DE SEO LOCAL PARA POSTS
// =============================================================================

function afirma_get_post_locations( $post_id ) {
    if ( get_post_meta( $post_id, '_afirma_post_local_seo_enabled', true ) !== '1' ) {
        return array();
    }

    $raw = get_post_meta( $post_id, '_afirma_post_local_seo_locations', true );
    if ( ! $raw ) {
        return array();
    }

    $locations = array();
    $lines = preg_split( '/\r\n|\r|\n/', $raw );

    foreach ( $lines as $line ) {
        $line = trim( $line );
        if ( $line === '' ) continue;

        $parts = array_map( 'trim', explode( '|', $line, 2 ) );
        $city = sanitize_text_field( $parts[0] );
        if ( $city === '' ) continue;

        $city_slug = sanitize_title( $city );
        $locations[ $city_slug ] = array(
            'name'         => $city,
            'neighborhoods'=> isset( $parts[1] ) ? sanitize_text_field( $parts[1] ) : '',
        );
    }

    return $locations;
}

function afirma_get_current_post_location() {
    $city_slug = get_query_var( 'afirma_post_city' );
    if ( ! $city_slug || ! is_singular( array( 'post', 'page' ) ) ) {
        return null;
    }

    $locations = afirma_get_post_locations( get_the_ID() );
    return isset( $locations[ $city_slug ] ) ? $locations[ $city_slug ] : null;
}

function afirma_is_post_local_page() {
    return (bool) afirma_get_current_post_location();
}

function afirma_get_post_local_url( $post_id, $city_slug ) {
    return trailingslashit( trailingslashit( get_permalink( $post_id ) ) . sanitize_title( $city_slug ) );
}

function afirma_get_post_local_title( $post_id = null, $location = null ) {
    $post_id = $post_id ?: get_the_ID();
    $location = $location ?: afirma_get_current_post_location();
    if ( ! $location ) {
        return get_the_title( $post_id );
    }

    return sprintf( '%s em %s', get_the_title( $post_id ), $location['name'] );
}

function afirma_get_post_local_description( $post_id = null, $location = null ) {
    $post_id = $post_id ?: get_the_ID();
    $location = $location ?: afirma_get_current_post_location();
    if ( ! $location ) {
        return '';
    }

    return get_post_meta( $post_id, '_afirma_post_local_seo_description', true );
}

add_action( 'init', function() {
    // Adiciona rota para páginas locais de posts e páginas
    add_rewrite_rule( '^([^/]+)/([^/]+)/?$', 'index.php?name=$matches[1]&afirma_post_city=$matches[2]', 'bottom' );
    add_rewrite_rule( '^(.?.+?)/([^/]+)/?$', 'index.php?pagename=$matches[1]&afirma_post_city=$matches[2]', 'bottom' );
} );

add_filter( 'query_vars', function( $vars ) {
    $vars[] = 'afirma_post_city';
    return $vars;
} );

add_action( 'template_redirect', function() {
    $city_slug = get_query_var( 'afirma_post_city' );
    if ( ! $city_slug || ! is_singular( array( 'post', 'page' ) ) ) {
        return;
    }

    $locations = afirma_get_post_locations( get_the_ID() );
    if ( isset( $locations[ $city_slug ] ) ) {
        return;
    }

    global $wp_query;
    $wp_query->set_404();
    status_header( 404 );
} );

add_filter( 'document_title_parts', function( $parts ) {
    $location = afirma_get_current_post_location();
    if ( $location ) {
        $parts['title'] = afirma_get_post_local_title( get_the_ID(), $location );
    }
    return $parts;
} );

// =============================================================================
// 21. SCHEMA: SITELINKS — WebSite + SiteNavigationElement (menu primary)
// =============================================================================
add_action( 'wp_head', 'afirma_sitelinks_schema', 1 );
function afirma_sitelinks_schema() {

    // ── 1. Pega os itens do menu registrado como 'primary' ──────────────────
    $menu_locations = get_nav_menu_locations();
    if ( empty( $menu_locations['primary'] ) ) {
        return;
    }

    $menu_items = wp_get_nav_menu_items( (int) $menu_locations['primary'] );
    if ( ! $menu_items ) {
        return;
    }

    // Usa os itens diretamente (permitindo que sub-itens como serviços também apareçam)
    // Limitamos a 8 itens para não sobrecarregar o schema do Google
    $sitelink_items = array_slice( $menu_items, 0, 8 );

    // ── 2. Monta os SiteNavigationElement ───────────────────────────────────
    $nav_elements = array();
    foreach ( $sitelink_items as $i => $item ) {
        // Pega a descrição da página vinculada (se existir) para usar como descrição do sitelink
        $desc = '';
        if ( $item->object_id ) {
            $desc = get_post_meta( $item->object_id, '_yoast_wpseo_metadesc', true ); // compatível Yoast
            if ( ! $desc ) {
                $desc = wp_trim_words( get_post_field( 'post_content', $item->object_id ), 20, '...' );
            }
        }

        $nav_elements[] = array(
            '@type'           => 'SiteNavigationElement',
            'position'        => $i + 1,
            'name'            => $item->title,
            'description'     => $desc ?: '',
            'url'             => $item->url,
        );
    }

    // ── 3. Schema WebSite (dispara o Sitelinks Search Box no Google) ────────
    $site_name = get_bloginfo( 'name' );
    $site_desc = get_bloginfo( 'description' );

    $favicon_url = afirma_get_favicon_url( 512 );

    $website_schema = array(
        '@context'        => 'https://schema.org',
        '@type'           => 'WebSite',
        '@id'             => home_url( '/#website' ),
        'url'             => home_url( '/' ),
        'name'            => $site_name,
        'description'     => $site_desc,
        'inLanguage'      => 'pt-BR',
        'potentialAction' => array(
            '@type'       => 'SearchAction',
            'target'      => array(
                '@type'       => 'EntryPoint',
                'urlTemplate' => home_url( '/?s={search_term_string}' ),
            ),
            'query-input' => 'required name=search_term_string',
        ),
    );

    if ( $favicon_url ) {
        $website_schema['publisher'] = array(
            '@type' => 'Organization',
            'name'  => $site_name,
            'logo'  => array(
                '@type'  => 'ImageObject',
                'url'    => $favicon_url,
                'width'  => 512,
                'height' => 512,
            ),
        );
    }

    // ── 4. Schema ItemList com SiteNavigationElement ─────────────────────────
    $nav_schema = array(
        '@context'        => 'https://schema.org',
        '@type'           => 'ItemList',
        'name'            => 'Menu Principal',
        'description'     => 'Links principais de navegação do site ' . $site_name,
        'itemListElement' => $nav_elements,
    );

    // ── 5. Output na <head> ──────────────────────────────────────────────────
    $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT;

    echo "\n<!-- Schema: WebSite + Sitelinks (gerado pelo menu primary) -->\n";
    echo '<script type="application/ld+json">' . "\n";
    echo wp_json_encode( $website_schema, $flags );
    echo "\n</script>\n";

    if ( ! empty( $nav_elements ) ) {
        echo '<script type="application/ld+json">' . "\n";
        echo wp_json_encode( $nav_schema, $flags );
        echo "\n</script>\n";
    }
}
