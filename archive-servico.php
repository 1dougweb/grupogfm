<?php get_header(); ?>

<?php
$archive_banner_image = '';
$first_service = get_posts( array(
    'post_type'      => 'servico',
    'posts_per_page' => 1,
    'post_status'    => 'publish',
) );

if ( ! empty( $first_service ) && has_post_thumbnail( $first_service[0]->ID ) ) {
    $archive_banner_image = get_the_post_thumbnail_url( $first_service[0]->ID, 'full' );
}

get_template_part( 'template-parts/service-hero-banner', null, array(
    'title'     => __( 'Nossos Serviços', 'grupoafirma' ),
    'subtitle'  => __( 'Soluções completas em comunicação visual, desde projetos estruturais em ACM até letras caixa com acabamento premium.', 'grupoafirma' ),
    'badge'     => __( 'Comunicação Visual', 'grupoafirma' ),
    'image_url' => $archive_banner_image,
    'image_alt' => __( 'Nossos Serviços', 'grupoafirma' ),
) );
?>

<section class="py-16 md:py-20 bg-brand-gray/30">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                <?php
                $material     = get_post_meta( get_the_ID(), '_afirma_material', true );
                $durabilidade = get_post_meta( get_the_ID(), '_afirma_durabilidade', true );
                $excerpt      = wp_trim_words( get_the_excerpt(), 18, '…' );
                ?>
                <article class="group flex flex-col bg-white rounded-2xl border border-brand-gray/70 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-500">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a
                            href="<?php the_permalink(); ?>"
                            class="block relative overflow-hidden aspect-[4/3] bg-brand-gray"
                            tabindex="-1"
                            aria-hidden="true"
                        >
                            <?php the_post_thumbnail( 'large', array(
                                'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700',
                            ) ); ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent opacity-60" aria-hidden="true"></div>
                        </a>
                    <?php endif; ?>

                    <div class="flex flex-col flex-grow p-6 md:p-7">
                        <?php if ( $material || $durabilidade ) : ?>
                            <div class="flex flex-wrap gap-2 mb-4" aria-hidden="true">
                                <?php if ( $material ) : ?>
                                    <span class="px-2.5 py-1 bg-brand-gray text-[10px] font-bold uppercase tracking-widest text-gray-500 rounded-md"><?php echo esc_html( $material ); ?></span>
                                <?php endif; ?>
                                <?php if ( $durabilidade ) : ?>
                                    <span class="px-2.5 py-1 bg-brand-orange/10 text-[10px] font-bold uppercase tracking-widest text-brand-orange rounded-md"><?php echo esc_html( $durabilidade ); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <h2 class="text-xl md:text-2xl font-black mb-3 uppercase tracking-tighter leading-tight group-hover:text-brand-orange transition-colors">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>

                        <?php if ( $excerpt ) : ?>
                            <div class="service-card-excerpt mb-6 flex-grow">
                                <p><?php echo esc_html( $excerpt ); ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="flex items-center justify-between border-t border-brand-gray/60 pt-5 mt-auto">
                            <a href="<?php the_permalink(); ?>" class="text-brand-orange font-bold uppercase text-xs tracking-widest flex items-center gap-2 group/link">
                                Ver Detalhes
                                <svg class="w-4 h-4 transition-transform group-hover/link:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                            <span class="text-[10px] font-bold text-gray-300 uppercase tracking-widest">Afirma Sign</span>
                        </div>
                    </div>
                </article>
            <?php endwhile; endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
