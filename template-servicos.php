<?php
/**
 * Template Name: Página de Serviços (Overview)
 */

get_header(); ?>

<section class="py-20 bg-brand-black text-white">
    <div class="container mx-auto px-6">
        <header class="mb-20 max-w-4xl">
            <span class="text-brand-orange font-bold uppercase tracking-widest text-sm mb-6 block">Nossa Expertise</span>
            <h1 class="text-6xl md:text-9xl font-black uppercase tracking-tighter leading-none mb-10">
                SOLUÇÕES EM <br> <span class="text-brand-orange">SINALIZAÇÃO.</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-400">Do projeto estrutural à instalação final, garantimos o mais alto padrão de acabamento em comunicação visual.</p>
        </header>
    </div>
</section>

<!-- SERVICES LIST -->
<section class="py-32">
    <div class="container mx-auto px-6 space-y-32">
        
        <!-- SERVICE 1 -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div class="order-2 lg:order-1">
                <h2 class="text-5xl md:text-7xl font-black uppercase tracking-tighter mb-8 leading-none">Fachadas <br> em ACM</h2>
                <p class="text-xl text-gray-500 mb-10 leading-relaxed">O revestimento em Alumínio Composto (ACM) é a solução definitiva para fachadas modernas. Oferece durabilidade contra sol e chuva, além de um acabamento plano e cores vibrantes.</p>
                <ul class="space-y-4 mb-10">
                    <li class="flex items-center gap-3 font-bold uppercase text-xs tracking-widest"><span class="w-2 h-2 bg-brand-orange rounded-full"></span> Durabilidade Extrema</li>
                    <li class="flex items-center gap-3 font-bold uppercase text-xs tracking-widest"><span class="w-2 h-2 bg-brand-orange rounded-full"></span> Isolamento Térmico/Acústico</li>
                    <li class="flex items-center gap-3 font-bold uppercase text-xs tracking-widest"><span class="w-2 h-2 bg-brand-orange rounded-full"></span> Design Arquitetônico</li>
                </ul>
                <a href="#" class="bg-brand-black text-white px-10 py-5 rounded-md font-bold uppercase text-sm tracking-widest hover:bg-brand-orange transition-all inline-block">Ver Projetos em ACM</a>
            </div>
            <div class="order-1 lg:order-2 rounded-md overflow-hidden shadow-2xl">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/hero-acm.png" alt="Fachadas ACM" class="w-full h-[500px] object-cover"<?php echo afirma_img_attr_string( false ); ?>>
            </div>
        </div>

        <!-- SERVICE 2 -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div class="rounded-md overflow-hidden shadow-2xl">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/detail-letters.png" alt="Letras 3D" class="w-full h-[500px] object-cover"<?php echo afirma_img_attr_string( true ); ?>>
            </div>
            <div>
                <h2 class="text-5xl md:text-7xl font-black uppercase tracking-tighter mb-8 leading-none">Letras <br> Caixa 3D</h2>
                <p class="text-xl text-gray-500 mb-10 leading-relaxed">Destaque sua marca com volumetria. Trabalhamos com aço inox polido ou escovado, acrílico, PVC expandido e iluminação em LED com efeito halo.</p>
                <ul class="space-y-4 mb-10">
                    <li class="flex items-center gap-3 font-bold uppercase text-xs tracking-widest"><span class="w-2 h-2 bg-brand-orange rounded-full"></span> Acabamento Cirúrgico</li>
                    <li class="flex items-center gap-3 font-bold uppercase text-xs tracking-widest"><span class="w-2 h-2 bg-brand-orange rounded-full"></span> Iluminação LED Inteligente</li>
                    <li class="flex items-center gap-3 font-bold uppercase text-xs tracking-widest"><span class="w-2 h-2 bg-brand-orange rounded-full"></span> Diversos Materiais</li>
                </ul>
                <a href="#" class="bg-brand-black text-white px-10 py-5 rounded-md font-bold uppercase text-sm tracking-widest hover:bg-brand-orange transition-all inline-block">Consultar Modelos</a>
            </div>
        </div>

    </div>
</section>

<?php get_footer(); ?>
