<?php
/**
 * Template Name: Página Institucional (Premium)
 * Description: Modelo de página com layout focado em tipografia e legibilidade.
 */

get_header(); ?>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <section class="py-20">
        <div class="container mx-auto px-6 max-w-4xl">
            <?php afirma_breadcrumbs(); ?>
            <header class="mb-16">
                <h1 class="text-6xl md:text-5xl font-black uppercase tracking-tighter leading-none mb-10">
                    <?php the_title(); ?>
                </h1>
            </header>

            <div class="prose prose-xl prose-zinc max-w-none prose-headings:uppercase prose-headings:font-black prose-headings:tracking-tighter prose-a:text-brand-orange">
                <?php the_content(); ?>
            </div>
        </div>
    </section>
<?php endwhile; endif; ?>

<?php get_footer(); ?>
