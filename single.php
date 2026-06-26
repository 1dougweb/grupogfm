<?php get_header(); ?>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <?php get_template_part( 'template-parts/service-hero-banner', null, afirma_get_post_banner_args() ); ?>

    <article id="post-<?php the_ID(); ?>" <?php post_class('pb-20'); ?>>
        <div class="container mx-auto px-6 pt-16 md:pt-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
                
                <!-- Main Content -->
                <div class="lg:col-span-8">
                    <!-- AI SUMMARY BOX (AEO/GEO Optimization) -->
                    <div class="bg-slate-50 border-l-4 border-brand-orange p-8 mb-12 rounded-r-2xl">
                        <div class="flex items-center gap-3 mb-4">
                            <i class="bi bi-robot text-brand-orange"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest text-brand-orange italic">Insight por IA AFIRMA Hub</span>
                        </div>
                        <p class="text-base font-medium text-slate-700 leading-relaxed italic">
                            <?php echo get_the_excerpt(); ?>
                        </p>
                    </div>

                    <div class="prose prose-lg md:prose-xl max-w-none 
                                prose-headings:uppercase prose-headings:font-black prose-headings:tracking-tighter prose-headings:text-brand-black
                                prose-p:text-slate-600 prose-p:leading-relaxed
                                prose-a:text-brand-orange prose-a:no-underline hover:prose-a:underline
                                prose-blockquote:border-l-brand-orange prose-blockquote:bg-slate-50 prose-blockquote:p-6 prose-blockquote:rounded-r-xl prose-blockquote:font-medium prose-blockquote:italic
                                prose-strong:text-brand-black
                                prose-img:rounded-2xl prose-img:shadow-lg prose-img:my-10">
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

                    <!-- SHARE & LIKE BAR: MINIMALIST PREMIUM -->
                    <div class="mt-20 py-10 border-y border-brand-gray/50 flex flex-col md:flex-row items-center justify-between gap-10 reveal"
                         x-data="{ 
                            likes: <?php echo (int) get_post_meta( get_the_ID(), '_afirma_likes', true ) ?: 0; ?>,
                            liked: <?php echo isset($_COOKIE['afirma_liked_' . get_the_ID()]) ? 'true' : 'false'; ?>,
                            async likePost() {
                                if(this.liked) return;
                                try {
                                    const response = await fetch('<?php echo esc_url( rest_url('afirma/v1/like/' . get_the_ID()) ); ?>', { method: 'POST' });
                                    const res = await response.json();
                                    if(res.success) {
                                        this.likes = res.likes;
                                        this.liked = true;
                                    }
                                } catch(e) {}
                            }
                         }">
                        
                        <div class="flex items-center gap-8">
                            <div class="flex items-center gap-4">
                                <button @click="likePost()" 
                                        class="group relative flex items-center justify-center w-14 h-14 rounded-full transition-all duration-500"
                                        :class="liked ? 'bg-brand-orange text-white' : 'bg-brand-gray text-gray-400 hover:bg-brand-black hover:text-white'">
                                    <i class="bi text-xl" :class="liked ? 'bi-heart-fill scale-110' : 'bi-heart group-hover:scale-110 transition-transform'"></i>
                                    <!-- Pulse Effect when liked -->
                                    <template x-if="liked">
                                        <div class="absolute inset-0 rounded-full animate-ping bg-brand-orange opacity-20"></div>
                                    </template>
                                </button>
                                <div class="flex flex-col">
                                    <span class="text-xl font-black text-brand-black leading-none" x-text="likes"></span>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1">Reações</span>
                                </div>
                            </div>
                            
                            <div class="h-10 w-px bg-brand-gray hidden md:block"></div>
                            
                            <div class="hidden sm:block">
                                <h5 class="text-[10px] font-black uppercase tracking-[0.2em] text-brand-black mb-1">Inspirado por este projeto?</h5>
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Sua curtida ajuda a espalhar o Visual Absurdo.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="text-[9px] font-black uppercase tracking-[0.3em] text-gray-400 mr-4">Compartilhar</span>
                            <?php $share = afirma_get_share_links(get_the_ID()); ?>
                            
                            <div class="flex gap-2">
                                <a href="<?php echo $share['whatsapp']; ?>" target="_blank" 
                                   class="w-12 h-12 rounded-full bg-white border border-brand-gray flex items-center justify-center text-gray-400 hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-all hover:-translate-y-1">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                                <a href="<?php echo $share['facebook']; ?>" target="_blank" 
                                   class="w-12 h-12 rounded-full bg-white border border-brand-gray flex items-center justify-center text-gray-400 hover:bg-[#1877F2] hover:text-white hover:border-[#1877F2] transition-all hover:-translate-y-1">
                                    <i class="bi bi-facebook"></i>
                                </a>
                                <a href="<?php echo $share['linkedin']; ?>" target="_blank" 
                                   class="w-12 h-12 rounded-full bg-white border border-brand-gray flex items-center justify-center text-gray-400 hover:bg-[#0A66C2] hover:text-white hover:border-[#0A66C2] transition-all hover:-translate-y-1">
                                    <i class="bi bi-linkedin"></i>
                                </a>
                                <div class="relative" x-data="{ copied: false }">
                                    <button @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)" 
                                            class="w-12 h-12 rounded-full bg-brand-black text-white flex items-center justify-center transition-all hover:bg-brand-orange hover:-translate-y-1">
                                        <i class="bi" :class="copied ? 'bi-check2 text-emerald-400' : 'bi-link-45deg text-xl'"></i>
                                    </button>
                                    <!-- Tooltip -->
                                    <div x-show="copied" 
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 -translate-y-2"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         class="absolute -top-10 left-1/2 -translate-x-1/2 px-3 py-1 bg-brand-black text-white text-[9px] font-black uppercase tracking-widest rounded shadow-xl whitespace-nowrap">
                                        Copiado
                                        <div class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-brand-black rotate-45"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- COMMENTS SECTION -->
                    <div class="mt-20 pt-16 border-t border-brand-gray" id="comments">
                        <h4 class="text-3xl font-black uppercase tracking-tighter mb-10">Opiniões & Avaliações</h4>
                        <?php 
                        if ( comments_open() || get_comments_number() ) :
                            comments_template();
                        endif;
                        ?>
                    </div>

                    <!-- AUTHOR BOX (E-E-A-T & LOCAL SEO) -->
                    <footer class="mt-20 pt-16 border-t border-brand-gray">
                        <div class="bg-brand-gray p-10 rounded-2xl flex flex-col md:flex-row gap-8 items-center">
                            <div class="w-24 h-24 rounded-full overflow-hidden grayscale border-4 border-white shadow-sm">
                                <?php echo get_avatar( get_the_author_meta( 'ID' ), 96 ); ?>
                            </div>
                            <div class="text-center md:text-left">
                                <span class="text-[10px] font-bold text-brand-orange uppercase tracking-widest mb-2 block">Especialista Local Responsável</span>
                                <h4 class="text-2xl font-black uppercase tracking-tighter mb-4"><?php the_author(); ?></h4>
                                <p class="text-slate-500 text-sm mb-6">
                                    <?php 
                                    $author_desc = get_the_author_meta( 'description' );
                                    echo $author_desc ? $author_desc : 'Especialista em climatização atuando em toda a região.';
                                    ?>
                                </p>
                                <div class="flex justify-center md:justify-start gap-4">
                                    <span class="text-brand-black uppercase text-[10px] font-black tracking-widest bg-white px-3 py-1 rounded-full shadow-sm">
                                        <?php 
                                        if ( function_exists('afirma_get_current_post_location') ) {
                                            $location = afirma_get_current_post_location();
                                            if ( $location ) {
                                                $display_location = $location['name'];
                                            } else {
                                                $display_location = get_option('afirma_address') ? get_option('afirma_address') : 'São Paulo e Região';
                                            }
                                        } else {
                                            $display_location = get_option('afirma_address') ? get_option('afirma_address') : 'São Paulo e Região';
                                        }
                                        ?>
                                        <i class="bi bi-geo-alt-fill text-brand-orange mr-1"></i> Atende: <?php echo esc_html($display_location); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </footer>
                </div>

                <!-- Sticky Sidebar -->
                <aside class="lg:col-span-4 lg:sticky lg:top-32 h-fit space-y-12">
                    <!-- CONVERSION CTA -->
                    <div class="bg-brand-black text-white p-10 rounded-2xl shadow-2xl relative overflow-hidden group">
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-brand-orange/20 rounded-full blur-3xl group-hover:bg-brand-orange/40 transition-all"></div>
                        <h4 class="text-2xl font-black uppercase tracking-tighter mb-6 relative z-10">Precisa de um <br> <span class="text-brand-orange">Visual Absurdo?</span></h4>
                        <p class="text-gray-400 text-sm mb-10 leading-relaxed relative z-10">Transforme sua fachada com tecnologia de ponta em São Paulo e Região.</p>
                        
                        <a href="https://wa.me/<?php echo preg_replace('/\D/', '', get_option('afirma_whatsapp_number')); ?>" 
                           target="_blank"
                           class="flex items-center justify-center gap-3 w-full bg-brand-orange text-white py-5 rounded-xl font-black uppercase tracking-widest text-xs hover:scale-[1.02] active:scale-95 transition-all shadow-lg shadow-brand-orange/20">
                            <i class="bi bi-whatsapp text-lg"></i>
                            Orçamento via WhatsApp
                        </a>
                        
                        <p class="text-[9px] text-center text-gray-500 mt-6 uppercase tracking-widest font-bold italic">Resposta em menos de 15 minutos</p>
                    </div>

                    <!-- RELATED POSTS -->
                    <div class="border-l-2 border-brand-gray pl-8 py-4">
                        <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-8">Conteúdo Recomendado</h4>
                        <div class="space-y-8">
                            <?php
                            $related = new WP_Query(array('posts_per_page' => 3, 'post__not_in' => array(get_the_ID()), 'orderby' => 'rand'));
                            if ($related->have_posts()) : while ($related->have_posts()) : $related->the_post(); ?>
                                <a href="<?php the_permalink(); ?>" class="block group">
                                    <h5 class="font-bold uppercase tracking-tight text-sm group-hover:text-brand-orange transition-colors mb-2"><?php the_title(); ?></h5>
                                    <time class="text-[9px] text-gray-400 uppercase tracking-widest"><?php echo get_the_date(); ?></time>
                                </a>
                            <?php endwhile; wp_reset_postdata(); endif; ?>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </article>

    <!-- SEO RATING SCHEMA (AEO/AI/GOOGLE Optimization) -->
    <?php 
    $rating_data = afirma_get_post_rating(get_the_ID());
    ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Article",
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "<?php echo get_permalink(); ?>"
      },
      "headline": "<?php echo get_the_title(); ?>",
      "image": "<?php echo get_the_post_thumbnail_url(null, 'full'); ?>",
      "author": {
        "@type": "Person",
        "name": "<?php echo get_the_author(); ?>"
      },
      "publisher": {
        "@type": "LocalBusiness",
        "@id": "<?php echo home_url(); ?>",
        "name": "<?php echo get_bloginfo('name'); ?>",
        "logo": {
          "@type": "ImageObject",
          "url": "<?php echo get_template_directory_uri(); ?>/assets/logo.png"
        }
      },
      "datePublished": "<?php echo get_the_date('c'); ?>",
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "<?php echo $rating_data['average']; ?>",
        "reviewCount": "<?php echo $rating_data['count']; ?>",
        "bestRating": "5",
        "worstRating": "1"
      }
    }
    </script>

<?php endwhile; endif; ?>

<?php get_footer(); ?>
