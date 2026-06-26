<?php
/**
 * The template for displaying single portfolio projects
 */

get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>

<main class="pt-24 md:pt-32 pb-20 md:pb-32 bg-white">
    <!-- Hero Project -->
    <section class="container mx-auto px-6 mb-16 md:mb-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-end">
            <div class="lg:col-span-8 reveal-top">
                <a href="<?php echo get_post_type_archive_link('portfolio'); ?>" class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-brand-orange transition-colors mb-8">
                    <i class="bi bi-arrow-left"></i> Voltar ao Portfólio
                </a>
                <?php 
                $post_terms = get_the_terms( get_the_ID(), 'categoria_portfolio' );
                if ( $post_terms && ! is_wp_error( $post_terms ) ) : 
                    $term_names = array_map(function($t) { return $t->name; }, $post_terms);
                ?>
                    <span class="text-[10px] font-black tracking-[0.3em] uppercase text-brand-orange mb-4 block">
                        <?php echo esc_html( implode(' • ', $term_names) ); ?>
                    </span>
                <?php endif; ?>
                <h1 class="text-4xl md:text-6xl lg:text-8xl font-black uppercase tracking-tighter text-brand-black leading-[0.9]">
                    <?php the_title(); ?>
                </h1>
            </div>
            <div class="lg:col-span-4 pb-4 reveal-right">
                <div class="prose prose-lg text-gray-500">
                    <?php if (has_excerpt()): ?>
                        <?php the_excerpt(); ?>
                    <?php else: ?>
                        <p>Uma visão detalhada deste projeto de excelência executado pelo Afirma Sign, unindo design de ponta e materiais de alta durabilidade.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Imagem Principal -->
    <?php if ( has_post_thumbnail() ) : ?>
    <section class="container mx-auto px-6 mb-20 md:mb-32 reveal">
        <div class="w-full aspect-[16/9] md:aspect-[21/9] rounded-3xl overflow-hidden shadow-2xl">
            <img src="<?php the_post_thumbnail_url('full'); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover"<?php echo afirma_img_attr_string( false ); ?>>
        </div>
    </section>
    <?php endif; ?>

    <!-- Conteúdo do Projeto -->
    <section class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-24">
            
            <!-- Descrição Completa -->
            <div class="lg:col-span-8 reveal-left">
                <h3 class="text-2xl font-black uppercase tracking-tighter text-brand-black mb-8 border-b-2 border-brand-gray pb-4">O Desafio & Solução</h3>
                <div class="prose prose-lg prose-zinc max-w-none">
                    <?php the_content(); ?>
                </div>
            </div>

            <!-- Meta Informações -->
            <div class="lg:col-span-4 reveal-right">
                <div class="bg-brand-gray/30 p-8 md:p-10 rounded-3xl border border-brand-gray">
                    <h4 class="text-lg font-black uppercase tracking-tight text-brand-black mb-6">Ficha Técnica</h4>
                    
                    <ul class="space-y-6">
                        <li class="border-b border-brand-gray/50 pb-4">
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Cliente</span>
                            <strong class="text-brand-black font-black"><?php echo get_post_meta(get_the_ID(), '_afirma_cliente', true) ?: 'Confidencial'; ?></strong>
                        </li>
                        <li class="border-b border-brand-gray/50 pb-4">
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Serviço Realizado</span>
                            <strong class="text-brand-black font-black">
                                <?php echo $post_terms ? esc_html($post_terms[0]->name) : 'Comunicação Visual'; ?>
                            </strong>
                        </li>
                        <li>
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Ano</span>
                            <strong class="text-brand-black font-black"><?php echo get_the_date('Y'); ?></strong>
                        </li>
                    </ul>

                    <div class="mt-10">
                        <a href="/orcamento" class="block text-center w-full py-4 bg-brand-orange hover:bg-brand-black text-white font-black uppercase tracking-widest text-xs rounded-xl transition-all shadow-lg shadow-brand-orange/20">
                            Solicitar Projeto Parecido
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

</main>

<?php endwhile; ?>

<?php get_footer(); ?>
