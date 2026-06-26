<?php
/**
 * Template Name: Página de Trabalhos (Portfolio)
 */

get_header(); ?>

<section class="py-20">
    <div class="container mx-auto px-6">
        <header class="mb-20">
            <span class="text-brand-orange font-bold uppercase tracking-widest text-sm mb-6 block">Nosso Portfolio</span>
            <h1 class="text-6xl md:text-5xl font-black uppercase tracking-tighter leading-none mb-10">
                PROJETOS QUE <br> <span class="text-brand-orange">INSPIRAM.</span>
            </h1>
            <p class="text-xl text-gray-500 max-w-2xl">Confira nossa seleção de fachadas, luminosos e sinalização interna executados com precisão.</p>
        </header>

        <!-- FILTERS (Placeholder for Alpine.js logic) -->
        <div class="flex flex-wrap gap-4 mb-16" x-data="{ filter: 'all' }">
            <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-brand-black text-white' : 'bg-brand-gray text-gray-500'" class="px-6 py-3 rounded-md font-bold uppercase text-xs tracking-widest transition-all">Todos</button>
            <button @click="filter = 'acm'" :class="filter === 'acm' ? 'bg-brand-black text-white' : 'bg-brand-gray text-gray-500'" class="px-6 py-3 rounded-md font-bold uppercase text-xs tracking-widest transition-all">Fachadas ACM</button>
            <button @click="filter = '3d'" :class="filter === '3d' ? 'bg-brand-black text-white' : 'bg-brand-gray text-gray-500'" class="px-6 py-3 rounded-md font-bold uppercase text-xs tracking-widest transition-all">Letras 3D</button>
            <button @click="filter = 'adesivos'" :class="filter === 'adesivos' ? 'bg-brand-black text-white' : 'bg-brand-gray text-gray-500'" class="px-6 py-3 rounded-md font-bold uppercase text-xs tracking-widest transition-all">Adesivos</button>
        </div>

        <!-- PORTFOLIO GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            // Mocking projects for visual structure, in real use you'd use a CPT or Posts
            $projects = array(
                array('title' => 'Fachada Corporate Blue', 'cat' => 'ACM'),
                array('title' => 'Logo Inox Backlight', 'cat' => '3D'),
                array('title' => 'Totem Estruturado', 'cat' => 'ACM'),
                array('title' => 'Sinalização Hospitalar', 'cat' => 'Adesivos'),
                array('title' => 'Letra Caixa Dourada', 'cat' => '3D'),
                array('title' => 'Adesivagem de Frota', 'cat' => 'Adesivos'),
            );

            foreach($projects as $p): ?>
                <article class="group relative overflow-hidden rounded-md aspect-square bg-brand-gray border border-brand-gray">
                    <div class="absolute inset-0 bg-brand-black/60 opacity-0 group-hover:opacity-100 transition-opacity z-10 flex flex-col justify-end p-8">
                        <span class="text-brand-orange font-bold uppercase text-[10px] tracking-widest mb-2"><?php echo $p['cat']; ?></span>
                        <h3 class="text-white text-2xl font-black uppercase tracking-tighter leading-none mb-4"><?php echo $p['title']; ?></h3>
                        <a href="#" class="text-white text-xs font-bold uppercase tracking-widest border-b border-white inline-block w-fit">Ver Detalhes</a>
                    </div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/hero-acm.png" alt="<?php echo $p['title']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"<?php echo afirma_img_attr_string( true ); ?>>
                </article>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<?php get_footer(); ?>
