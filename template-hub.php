<?php
/**
 * Template Name: Hub de Conteúdo (Blog)
 */
get_header(); ?>

<!-- BLOG HERO: PILLAR PAGE STYLE -->
<section class="py-20 bg-brand-black text-white relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-4xl">
            <span class="text-brand-orange font-black uppercase tracking-[0.3em] text-sm mb-6 block">Inteligência Visual & SEO</span>
            <h1 class="text-5xl md:text-7xl font-black uppercase tracking-tighter leading-[0.85] mb-10">
                BLOG DE <br> <span class="text-brand-orange">CONHECIMENTO.</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-400 max-w-2xl leading-tight">
                Estratégias de visibilidade, tendências de fachadas e como a Inteligência Artificial está transformando a comunicação visual.
            </p>
        </div>
    </div>
    <!-- Background Decoration -->
    <div class="absolute top-0 right-0 w-1/3 h-full bg-brand-orange/5 -skew-x-12 translate-x-20"></div>
</section>

<!-- FEATURED POSTS / TOPIC CLUSTERS -->
<section class="py-20 bg-white border-b border-brand-gray">
    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-8">
            <h2 class="text-3xl font-black uppercase tracking-tighter">Tópicos em Destaque</h2>
            <div class="flex flex-wrap gap-3">
                <?php
                $categories = get_categories();
                foreach($categories as $category) : ?>
                    <a href="<?php echo get_category_link($category->term_id); ?>" class="px-5 py-2 bg-brand-gray rounded-md text-xs font-bold uppercase tracking-widest hover:bg-brand-orange hover:text-white transition-all">
                        <?php echo $category->name; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- FEATURED GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php 
            $featured_query = new WP_Query(array('posts_per_page' => 2, 'post__in' => get_option('sticky_posts')));
            if ($featured_query->have_posts()) : while ($featured_query->have_posts()) : $featured_query->the_post(); ?>
                <article class="relative group h-[500px] rounded-md overflow-hidden bg-brand-black">
                        <?php the_post_thumbnail('large', array('class' => 'absolute inset-0 w-full h-full object-cover opacity-60 group-hover:scale-105 transition-transform duration-1000')); ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-black via-brand-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 p-10 z-10 w-full">
                        <span class="bg-brand-orange text-white px-3 py-1 text-[10px] font-bold uppercase tracking-widest mb-4 inline-block">Destaque</span>
                        <h3 class="text-4xl font-black text-white uppercase tracking-tighter mb-4 leading-none">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <p class="text-gray-300 text-sm mb-6 line-clamp-2"><?php echo get_the_excerpt(); ?></p>
                        <a href="<?php the_permalink(); ?>" class="text-brand-orange font-black uppercase text-xs tracking-widest border-b border-brand-orange">Ler Artigo Completo</a>
                    </div>
                </article>
            <?php endwhile; wp_reset_postdata(); endif; ?>
        </div>
    </div>
</section>

<!-- MAIN FEED -->
<section class="py-20">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            
            <!-- Posts Loop -->
            <div class="lg:col-span-8 space-y-16">
                <?php 
                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                $args = array(
                    'post_type' => 'post',
                    'posts_per_page' => 5,
                    'paged' => $paged
                );
                $query = new WP_Query($args);
                
                if ( $query->have_posts() ) : while ( $query->have_posts() ) : $query->the_post(); ?>
                    <article class="flex flex-col md:flex-row gap-8 group">
                        <div class="w-full md:w-1/3 h-64 md:h-auto rounded-md overflow-hidden bg-brand-gray">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium_large', array('class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform duration-700')); ?>
                            <?php else: ?>
                                <div class="w-full h-full bg-brand-black/5 flex items-center justify-center">
                                    <span class="text-brand-orange font-black opacity-20">AFIRMA Hub</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="w-full md:w-2/3 py-2">
                            <div class="flex items-center gap-4 mb-4 text-[10px] font-bold uppercase tracking-widest text-gray-400">
                                <span><?php echo get_the_author(); ?></span>
                                <span class="w-1 h-1 bg-brand-orange rounded-full"></span>
                                <time><?php echo get_the_date(); ?></time>
                            </div>
                            <h2 class="text-3xl font-black uppercase tracking-tighter mb-4 leading-tight group-hover:text-brand-orange transition-colors">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <p class="text-gray-500 mb-6 text-sm leading-relaxed line-clamp-3">
                                <?php echo get_the_excerpt(); ?>
                            </p>
                            <a href="<?php the_permalink(); ?>" class="text-brand-black font-bold uppercase text-xs tracking-widest border-b-2 border-brand-black pb-1 hover:border-brand-orange hover:text-brand-orange transition-all">
                                Ler artigo completo
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
                
                <!-- Pagination -->
                <div class="pt-10 border-t border-brand-gray">
                    <?php 
                    echo paginate_links(array(
                        'total' => $query->max_num_pages,
                        'prev_text' => 'Anterior',
                        'next_text' => 'Próximo',
                        'type' => 'list',
                        'class' => 'flex gap-4'
                    )); 
                    ?>
                </div>

                <?php wp_reset_postdata(); else : ?>
                    <p>Nenhum conteúdo encontrado.</p>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <aside class="lg:col-span-4 space-y-12">
                <!-- Search -->
                <div class="bg-brand-gray p-8 rounded-md">
                    <h4 class="font-black uppercase tracking-tighter text-xl mb-6">Pesquisar no Hub</h4>
                    <form role="search" method="get" action="<?php echo home_url('/'); ?>" class="flex">
                        <input type="search" name="s" aria-label="Pesquisar no Hub de Conteúdo" placeholder="Ex: Fachadas ACM..." class="w-full p-4 bg-white rounded-l-md outline-none border-none">
                        <button type="submit" class="bg-brand-black text-white px-6 rounded-r-md">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Newsletter -->
                <div class="bg-brand-orange p-8 rounded-md text-white" x-data="{ 
                    email: '', 
                    loading: false, 
                    success: false, 
                    error: '',
                    async subscribe() {
                        if(!this.email) return;
                        this.loading = true;
                        this.error = '';
                        try {
                            const response = await fetch('<?php echo esc_url( rest_url('afirma/v1/newsletter/subscribe') ); ?>', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ email: this.email, name: '' })
                            });
                            if (response.ok) {
                                this.success = true;
                            } else {
                                const res = await response.json();
                                this.error = res.message;
                            }
                        } catch (e) {
                            this.error = 'Erro na conexão.';
                        }
                        this.loading = false;
                    }
                }">
                    <h4 class="text-2xl font-black uppercase tracking-tighter mb-4">Inscreva-se</h4>
                    <p class="text-sm opacity-80 mb-6" x-show="!success">Receba estratégias de comunicação visual e sinalização de alto impacto diretamente no seu e-mail.</p>
                    
                    <template x-if="success">
                        <div class="py-4 text-center">
                            <i class="bi bi-check-circle-fill text-4xl mb-4 block"></i>
                            <p class="font-bold uppercase tracking-widest text-xs">Inscrição realizada!</p>
                        </div>
                    </template>

                    <form x-show="!success" @submit.prevent="subscribe" class="space-y-4">
                        <input type="email" x-model="email" required aria-label="Seu endereço de e-mail para newsletter" placeholder="Seu e-mail" class="w-full p-4 bg-white/10 rounded-md outline-none focus:bg-white/20 border-white/20 border text-white placeholder:text-white/40 transition-all">
                        <p x-show="error" x-text="error" class="text-[10px] text-orange-300 font-bold uppercase"></p>
                        <button type="submit" :disabled="loading" class="w-full bg-white text-brand-orange py-4 rounded-md font-black uppercase tracking-widest text-xs disabled:opacity-50">
                            <span x-show="!loading">Entrar na Lista</span>
                            <span x-show="loading" class="flex items-center justify-center"><i class="bi bi-arrow-repeat animate-spin"></i></span>
                        </button>
                    </form>
                </div>
            </aside>

        </div>
    </div>
</section>

<?php get_footer(); ?>
