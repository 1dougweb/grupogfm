<?php get_header(); ?>

<section class="min-h-[70vh] flex items-center justify-center text-center py-20">
    <div class="container mx-auto px-6">
        <h1 class="text-[12rem] md:text-[20rem] font-black leading-none tracking-tighter text-brand-orange opacity-10 absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-[-1]">404</h1>
        <div class="relative z-10">
            <h2 class="text-6xl md:text-8xl font-black uppercase tracking-tighter mb-8">PÁGINA NÃO <br><span class="text-brand-orange">ENCONTRADA</span></h2>
            <p class="text-xl text-gray-500 mb-12 max-w-xl mx-auto">O link que você seguiu pode estar quebrado ou a página foi removida da nossa estrutura.</p>
            <a href="<?php echo home_url(); ?>" class="bg-brand-black text-white px-12 py-6 rounded-md font-black text-xl uppercase tracking-widest hover:bg-brand-orange transition-colors inline-block">Voltar ao Início</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
