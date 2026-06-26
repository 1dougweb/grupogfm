<?php
/**
 * Banner hero para páginas de serviços.
 *
 * @var array $args
 */

$title       = $args['title'] ?? get_the_title();
$subtitle    = $args['subtitle'] ?? '';
$badge       = $args['badge'] ?? __( 'Serviço', 'grupoafirma' );
$image_url   = $args['image_url'] ?? '';
$image_alt   = $args['image_alt'] ?? wp_strip_all_tags( $title );

if ( ! $image_url ) {
    $image_url = get_template_directory_uri() . '/assets/hero-banner.webp';
}
?>

<section class="service-page-banner relative overflow-hidden text-white" aria-label="<?php echo esc_attr( $title ); ?>">
    <div class="absolute inset-0 z-0" aria-hidden="true">
        <img
            src="<?php echo esc_url( $image_url ); ?>"
            alt=""
            role="presentation"
            class="w-full h-full object-cover object-center"
            loading="eager"
            fetchpriority="high"
            decoding="async"
        >
    </div>

    <div class="service-page-banner__overlay service-page-banner__overlay--main" aria-hidden="true"></div>
    <div class="service-page-banner__overlay service-page-banner__overlay--bottom" aria-hidden="true"></div>
    <div class="service-page-banner__glow" aria-hidden="true"></div>
    <div class="service-page-banner__dots" aria-hidden="true"></div>
    <div class="service-page-banner__accent" aria-hidden="true"></div>

    <div class="container mx-auto px-6 md:px-12 relative z-10 py-16 md:py-24 lg:py-28">
        <div class="max-w-4xl">
            <?php afirma_breadcrumbs( array( 'variant' => 'dark' ) ); ?>

            <?php if ( $badge ) : ?>
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border text-[10px] font-black uppercase tracking-widest mb-6 service-page-banner__badge">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-orange animate-pulse" aria-hidden="true"></span>
                    <?php echo esc_html( $badge ); ?>
                </span>
            <?php endif; ?>

            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-black uppercase tracking-tighter leading-[0.9] mb-4">
                <?php echo esc_html( $title ); ?>
            </h1>

            <?php if ( $subtitle ) : ?>
                <p class="text-base md:text-lg text-white/70 max-w-2xl leading-relaxed">
                    <?php echo esc_html( $subtitle ); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>
