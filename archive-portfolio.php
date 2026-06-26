<?php
/**
 * The template for displaying portfolio archive pages
 */

get_header();

$current_term = is_tax( 'categoria_portfolio' ) ? get_queried_object() : null;
$current_term_slug = ( $current_term && ! is_wp_error( $current_term ) ) ? $current_term->slug : '';
?>

<main class="pt-32 pb-20 md:pb-32 bg-brand-gray/20 min-h-screen">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16 md:mb-24 reveal-top">
            <span class="text-brand-orange font-black tracking-[0.3em] uppercase text-xs mb-4 block">Nosso Trabalho</span>
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-black uppercase tracking-tighter text-brand-black mb-6">
                Portfólio <span class="text-brand-orange">Premium</span>
            </h1>
            <p class="text-gray-500 max-w-2xl mx-auto text-lg md:text-xl">
                Explore nossos projetos mais recentes. Fachadas em ACM, letras 3D e comunicação visual de alto impacto que transformam negócios.
            </p>
        </div>

        <?php
        // Categorias de Portfólio (Filtro)
        $terms = get_terms( array(
            'taxonomy'   => 'categoria_portfolio',
            'hide_empty' => true,
        ) );
        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
            <div class="flex flex-wrap justify-center gap-3 mb-12 md:mb-16 reveal">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ); ?>"
                   class="px-6 py-2 rounded-full font-bold uppercase tracking-widest text-[10px] transition-all <?php echo $current_term_slug === '' ? 'bg-brand-black text-white shadow-lg' : 'bg-white text-brand-black hover:bg-brand-gray border border-brand-gray'; ?>">
                    Todos
                </a>
                <?php foreach ( $terms as $term ) :
                    $is_active = $current_term_slug === $term->slug;
                ?>
                    <a href="<?php echo esc_url( get_term_link( $term ) ); ?>"
                       class="px-6 py-2 rounded-full font-bold uppercase tracking-widest text-[10px] transition-all <?php echo $is_active ? 'bg-brand-black text-white shadow-lg' : 'bg-white text-brand-black hover:bg-brand-gray border border-brand-gray'; ?>">
                        <?php echo esc_html( $term->name ); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="relative">
            <div id="portfolio-grid"
                 class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 transition-opacity duration-300 opacity-100">
                <?php echo afirma_get_portfolio_grid_html( $current_term_slug ); ?>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
