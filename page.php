<?php get_header(); ?>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <section class="py-20">
        <div class="container mx-auto px-6 max-w-4xl">
            <header class="mb-16">
                <h1 class="text-6xl md:text-5xl font-black uppercase tracking-tighter leading-none mb-10">
                    <?php 
                    if ( function_exists('afirma_is_post_local_page') && afirma_is_post_local_page() ) {
                        echo esc_html( afirma_get_post_local_title() );
                    } else {
                        the_title(); 
                    }
                    ?>
                </h1>
            </header>

            <div class="prose prose-xl prose-zinc max-w-none prose-headings:uppercase prose-headings:font-black prose-headings:tracking-tighter prose-a:text-brand-orange">
                <?php the_content(); ?>
                
                <?php 
                if ( function_exists('afirma_get_post_local_description') ) {
                    $local_desc = afirma_get_post_local_description();
                    if ( $local_desc ) {
                        echo '<div class="mt-10 p-6 bg-slate-50 border border-slate-100 rounded-xl shadow-sm">';
                        echo '<p class="text-sm font-medium text-slate-700 m-0"><strong><i class="bi bi-geo-alt-fill text-brand-orange mr-1"></i> Atendimento Local:</strong> ' . nl2br(esc_html($local_desc)) . '</p>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </section>
<?php endwhile; endif; ?>

<?php get_footer(); ?>
