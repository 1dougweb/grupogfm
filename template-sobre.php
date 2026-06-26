<?php
/**
 * Template Name: Página Sobre Nós (Premium)
 */

get_header(); ?>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <?php
    $img_src = get_template_directory_uri() . '/assets/about-brainstorming-1.webp';
    ?>
    <section class="relative pt-32 pb-24 md:pt-48 md:pb-32 overflow-hidden bg-brand-black flex items-center min-h-[70vh]">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="<?php echo $img_src; ?>" alt="Instalação de Fachada Medsenior - Afirma Sign" class="w-full h-full object-cover opacity-40 mix-blend-luminosity"<?php echo afirma_img_attr_string( false ); ?>>
            <div class="absolute inset-0 bg-gradient-to-r from-brand-black via-brand-black/90 to-brand-black/20"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-3xl reveal-left">
                <div class="mb-8 text-white/80 text-xs md:text-sm font-bold uppercase tracking-widest flex items-center gap-2">
                    <span class="w-6 h-[2px] bg-brand-orange"></span>
                    Sobre Nós
                </div>
                
                <h1 class="text-4xl md:text-5xl lg:text-7xl font-black uppercase tracking-tighter leading-[0.95] mb-8 text-white">
                    EXCELÊNCIA EM <br> <span class="text-brand-orange">SINALIZAÇÃO.</span>
                </h1>
                
                <div class="prose prose-base md:prose-lg prose-invert max-w-none mb-10 md:mb-12 text-gray-300">
                    <?php the_content(); ?>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-8 sm:gap-16 border-t border-white/10 pt-8">
                    <div>
                        <?php $anos_exp = date('Y') - 2014; ?>
                        <span class="text-3xl md:text-5xl font-black block mb-1 text-brand-orange tracking-tighter">+<?php echo $anos_exp; ?> ANOS</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">De Experiência</span>
                    </div>
                    <div>
                        <span class="text-3xl md:text-5xl font-black block mb-1 text-brand-orange tracking-tighter">+500</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Projetos Entregues</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MISSION / VALUES -->
    <section class="py-20 md:py-32 bg-brand-gray/30">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-12">
            <div class="p-8 md:p-10 bg-white rounded-xl border border-brand-gray shadow-sm reveal-top">
                <h3 class="text-2xl font-black uppercase mb-6 tracking-tighter text-brand-orange">Missão</h3>
                <p class="text-gray-500 text-sm md:text-base">Transformar a identidade visual de empresas através de soluções inovadoras e duráveis em São Paulo.</p>
            </div>
            <div class="p-8 md:p-10 bg-white rounded-xl border border-brand-gray shadow-sm reveal-top reveal-delay-100">
                <h3 class="text-2xl font-black uppercase mb-6 tracking-tighter text-brand-orange">Visão</h3>
                <p class="text-gray-500 text-sm md:text-base">Ser a principal referência em fachadas ACM e letras 3D no estado de São Paulo até 2028.</p>
            </div>
            <div class="p-8 md:p-10 bg-white rounded-xl border border-brand-gray shadow-sm reveal-top reveal-delay-200">
                <h3 class="text-2xl font-black uppercase mb-6 tracking-tighter text-brand-orange">Valores</h3>
                <p class="text-gray-500 text-sm md:text-base">Precisão técnica, compromisso com prazos, materiais premium e acabamento cirúrgico.</p>
            </div>
        </div>
    </section>

    <!-- TIMELINE / HISTORY -->
    <?php
    // Carrega a imagem gerada para o fundo da linha do tempo
    $timeline_img_path = 'C:\Users\Usuário\.gemini\antigravity\brain\c49aa992-d5f5-4ed5-8225-3f5ef1ecf1eb\timeline_background_1778259304030.png';
    $timeline_bg = '';
    
    if (file_exists($timeline_img_path)) {
        $timeline_data = base64_encode(file_get_contents($timeline_img_path));
        $timeline_bg = 'data:image/png;base64,' . $timeline_data;
    }
    ?>
    <section class="py-20 md:py-32 relative overflow-hidden bg-white" x-data="{ activeYear: null }">
        <!-- Background Image Clarinha -->
        <div class="absolute inset-0 z-0">
            <?php if($timeline_bg): ?>
                <img src="<?php echo $timeline_bg; ?>" alt="Estruturas e Linha do Tempo"<?php echo afirma_img_attr_string( true ); ?> class="w-full h-full object-cover opacity-30 mix-blend-luminosity">
            <?php else: ?>
                <img src="https://images.unsplash.com/photo-1541888086225-b46ebfbc266f?q=80&w=2000&auto=format&fit=crop" alt="Estruturas e Linha do Tempo"<?php echo afirma_img_attr_string( true ); ?> class="w-full h-full object-cover opacity-30 mix-blend-luminosity">
            <?php endif; ?>
            <div class="absolute inset-0 bg-white/80"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            
            <div class="text-center mb-16 md:mb-24 reveal-top">
                <span class="text-brand-orange font-black tracking-[0.3em] uppercase text-xs mb-4 block">Trajetória</span>
                <h2 class="text-3xl md:text-5xl lg:text-6xl font-black uppercase tracking-tighter mb-4 text-brand-black">Nossa <span class="text-brand-orange">História</span></h2>
                <p class="text-gray-600 max-w-2xl mx-auto md:text-lg">De uma pequena oficina a referência em comunicação visual em São Paulo. Conheça os marcos da nossa trajetória.</p>
            </div>

            <div class="relative max-w-5xl mx-auto">
                <!-- Vertical Line -->
                <div class="absolute left-6 md:left-1/2 top-0 bottom-0 w-[2px] bg-brand-black/10 md:-translate-x-1/2 rounded-full z-0"></div>

                <!-- Timeline Item 1 (Left) -->
                <div class="relative flex flex-col md:flex-row items-center justify-between mb-12 md:mb-24 group reveal"
                     @mouseenter="activeYear = 2014" @mouseleave="activeYear = null">
                    
                    <!-- Left Content (Desktop) -->
                    <div class="w-full md:w-5/12 pl-16 md:pl-0 md:text-right md:pr-12 order-2 md:order-1 mt-0 reveal-left">
                        <div class="bg-white/70 backdrop-blur-md p-6 md:p-8 rounded-2xl border border-white shadow-lg hover:shadow-2xl transition-all duration-500 hover:border-brand-orange/30 relative overflow-hidden group-hover:-translate-y-1">
                            <h4 class="text-xl md:text-2xl font-black uppercase tracking-tight mb-2 text-brand-black group-hover:text-brand-orange transition-colors">Fundação</h4>
                            <p class="text-gray-600 text-sm md:text-base">Iniciamos nossas operações focados em pequenos projetos de sinalização local, com dedicação total à qualidade e prazos no atendimento.</p>
                        </div>
                    </div>

                    <!-- Center Marker -->
                    <div class="absolute left-6 md:left-1/2 flex items-center justify-center w-12 h-12 md:w-16 md:h-16 rounded-full border-[6px] border-white/80 backdrop-blur-sm bg-white -translate-x-1/2 z-10 transition-all duration-500 shadow-xl order-1 md:order-2"
                         :class="activeYear === 2014 ? 'bg-white border-brand-orange text-brand-orange' : 'text-brand-black group-hover:text-brand-orange group-hover:border-brand-orange/30'">
                        <span class="text-xs md:text-sm font-black transition-colors duration-500">2014</span>
                    </div>

                    <!-- Right Space -->
                    <div class="hidden md:block w-full md:w-5/12 order-3"></div>
                </div>

                <!-- Timeline Item 2 (Right) -->
                <div class="relative flex flex-col md:flex-row items-center justify-between mb-12 md:mb-24 group reveal"
                     @mouseenter="activeYear = 2018" @mouseleave="activeYear = null">
                    
                    <!-- Left Space -->
                    <div class="hidden md:block w-full md:w-5/12 order-1"></div>

                    <!-- Center Marker -->
                    <div class="absolute left-6 md:left-1/2 flex items-center justify-center w-12 h-12 md:w-16 md:h-16 rounded-full border-[6px] border-white/80 backdrop-blur-sm bg-white -translate-x-1/2 z-10 transition-all duration-500 shadow-xl order-1 md:order-2"
                         :class="activeYear === 2018 ? 'bg-white border-brand-orange text-brand-orange' : 'text-brand-black group-hover:text-brand-orange group-hover:border-brand-orange/30'">
                        <span class="text-xs md:text-sm font-black transition-colors duration-500">2018</span>
                    </div>

                    <!-- Right Content (Desktop) -->
                    <div class="w-full md:w-5/12 pl-16 md:pl-12 order-2 md:order-3 mt-0 reveal-right">
                        <div class="bg-white/70 backdrop-blur-md p-6 md:p-8 rounded-2xl border border-white shadow-lg hover:shadow-2xl transition-all duration-500 hover:border-brand-orange/30 relative overflow-hidden group-hover:-translate-y-1">
                            <h4 class="text-xl md:text-2xl font-black uppercase tracking-tight mb-2 text-brand-black group-hover:text-brand-orange transition-colors">Expansão de Parque</h4>
                            <p class="text-gray-600 text-sm md:text-base">Aquisição de novas máquinas de corte a laser e roteadoras CNC, aumentando expressivamente nossa capacidade produtiva e precisão técnica.</p>
                        </div>
                    </div>
                </div>

                <!-- Timeline Item 3 (Left) -->
                <div class="relative flex flex-col md:flex-row items-center justify-between mb-12 md:mb-24 group reveal"
                     @mouseenter="activeYear = 2021" @mouseleave="activeYear = null">
                    
                    <!-- Left Content (Desktop) -->
                    <div class="w-full md:w-5/12 pl-16 md:pl-0 md:text-right md:pr-12 order-2 md:order-1 mt-0 reveal-left">
                        <div class="bg-white/70 backdrop-blur-md p-6 md:p-8 rounded-2xl border border-white shadow-lg hover:shadow-2xl transition-all duration-500 hover:border-brand-orange/30 relative overflow-hidden group-hover:-translate-y-1">
                            <h4 class="text-xl md:text-2xl font-black uppercase tracking-tight mb-2 text-brand-black group-hover:text-brand-orange transition-colors">Especialização ACM</h4>
                            <p class="text-gray-600 text-sm md:text-base">Consolidação como referência na instalação de fachadas em ACM e estruturas metálicas de grande porte para grandes marcas.</p>
                        </div>
                    </div>

                    <!-- Center Marker -->
                    <div class="absolute left-6 md:left-1/2 flex items-center justify-center w-12 h-12 md:w-16 md:h-16 rounded-full border-[6px] border-white/80 backdrop-blur-sm bg-white -translate-x-1/2 z-10 transition-all duration-500 shadow-xl order-1 md:order-2"
                         :class="activeYear === 2021 ? 'bg-white border-brand-orange text-brand-orange' : 'text-brand-black group-hover:text-brand-orange group-hover:border-brand-orange/30'">
                        <span class="text-xs md:text-sm font-black transition-colors duration-500">2021</span>
                    </div>

                    <!-- Right Space -->
                    <div class="hidden md:block w-full md:w-5/12 order-3"></div>
                </div>

                <!-- Timeline Item 4 (Right) -->
                <div class="relative flex flex-col md:flex-row items-center justify-between group reveal"
                     @mouseenter="activeYear = 2024" @mouseleave="activeYear = null">
                    
                    <!-- Left Space -->
                    <div class="hidden md:block w-full md:w-5/12 order-1"></div>

                    <!-- Center Marker -->
                    <div class="absolute left-6 md:left-1/2 flex items-center justify-center w-12 h-12 md:w-16 md:h-16 rounded-full border-[6px] border-white/80 backdrop-blur-sm bg-white -translate-x-1/2 z-10 transition-all duration-500 shadow-xl order-1 md:order-2"
                         :class="activeYear === 2024 ? 'bg-white border-brand-orange text-brand-orange' : 'text-brand-black group-hover:text-brand-orange group-hover:border-brand-orange/30'">
                        <span class="text-xs md:text-sm font-black transition-colors duration-500">2024</span>
                    </div>

                    <!-- Right Content (Desktop) -->
                    <div class="w-full md:w-5/12 pl-16 md:pl-12 order-2 md:order-3 mt-0 reveal-right">
                        <!-- Dark mode card with glassmorphism -->
                        <div class="bg-brand-black/80 backdrop-blur-md p-6 md:p-8 rounded-2xl border border-white/10 shadow-2xl transition-all duration-500 relative overflow-hidden group-hover:-translate-y-1 group-hover:border-brand-orange/50">
                            <div class="absolute top-0 right-0 w-64 h-64 bg-brand-orange/10 blur-[80px] rounded-full z-0"></div>
                            <div class="relative z-10">
                                <h4 class="text-xl md:text-2xl font-black uppercase tracking-tight mb-2 text-white group-hover:text-brand-orange transition-colors">Inovação e Crescimento</h4>
                                <p class="text-gray-300 text-sm md:text-base">Inauguração do novo complexo e adoção de painéis de LED integrados, unindo comunicação visual tradicional à tecnologia digital.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- INFRAESTRUTURA -->
    <section class="py-20 md:py-32 bg-brand-gray/30">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 md:mb-24 reveal-top">
                <span class="text-brand-orange font-black tracking-[0.3em] uppercase text-xs mb-4 block">Tecnologia & Precisão</span>
                <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tighter mb-4">Nossa <span class="text-brand-orange">Infraestrutura</span></h2>
                <p class="text-gray-500 max-w-2xl mx-auto">Parque gráfico completo para garantir prazos ágeis e acabamento cirúrgico em cada projeto.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-10 rounded-3xl border border-brand-gray shadow-sm hover:shadow-xl transition-all duration-500 reveal-top">
                    <div class="w-16 h-16 bg-brand-orange/10 rounded-2xl flex items-center justify-center mb-8">
                        <i class="bi bi-cpu-fill text-3xl text-brand-orange"></i>
                    </div>
                    <h3 class="text-xl font-black uppercase tracking-tight text-brand-black mb-4">Usinagem CNC & Laser</h3>
                    <p class="text-gray-500 text-sm">Equipamentos de alta precisão para cortes detalhados em ACM, Acrílico e MDF, garantindo fidelidade absoluta ao design original.</p>
                </div>
                
                <div class="bg-white p-10 rounded-3xl border border-brand-gray shadow-sm hover:shadow-xl transition-all duration-500 reveal-top reveal-delay-100">
                    <div class="w-16 h-16 bg-brand-orange/10 rounded-2xl flex items-center justify-center mb-8">
                        <i class="bi bi-tools text-3xl text-brand-orange"></i>
                    </div>
                    <h3 class="text-xl font-black uppercase tracking-tight text-brand-black mb-4">Serralheria Própria</h3>
                    <p class="text-gray-500 text-sm">Estruturação metálica interna robusta e confiável, produzida "in-house" para assegurar a durabilidade e segurança das fachadas.</p>
                </div>

                <div class="bg-white p-10 rounded-3xl border border-brand-gray shadow-sm hover:shadow-xl transition-all duration-500 reveal-top reveal-delay-200">
                    <div class="w-16 h-16 bg-brand-orange/10 rounded-2xl flex items-center justify-center mb-8">
                        <i class="bi bi-truck text-3xl text-brand-orange"></i>
                    </div>
                    <h3 class="text-xl font-black uppercase tracking-tight text-brand-black mb-4">Logística & Frota</h3>
                    <p class="text-gray-500 text-sm">Equipes de instalação especializadas e frota própria equipada para realizar montagens seguras e rápidas em qualquer lugar de SP.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ÚLTIMOS PROJETOS (PORTFÓLIO) -->
    <section class="py-20 md:py-32 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 md:mb-20 reveal-top">
                <div class="max-w-2xl mb-6 md:mb-0">
                    <span class="text-brand-orange font-black tracking-[0.3em] uppercase text-xs mb-4 block">Portfólio</span>
                    <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tighter mb-4 text-brand-black">Obras em <span class="text-brand-orange">Destaque</span></h2>
                </div>
                <a href="<?php echo get_post_type_archive_link('portfolio'); ?>" class="inline-flex items-center gap-3 px-8 py-4 bg-brand-gray hover:bg-brand-black hover:text-white text-brand-black rounded-xl font-black uppercase tracking-widest text-xs transition-all">
                    Ver Portfólio Completo <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                <?php
                $portfolio_query = new WP_Query(array(
                    'post_type'      => 'portfolio',
                    'posts_per_page' => 3,
                    'post_status'    => 'publish'
                ));
                if ( $portfolio_query->have_posts() ) :
                    $delay = 0;
                    while ( $portfolio_query->have_posts() ) : $portfolio_query->the_post(); 
                    ?>
                    <a href="<?php echo get_permalink(); ?>" class="group block relative overflow-hidden rounded-2xl bg-brand-gray shadow-sm hover:shadow-2xl transition-all duration-500 reveal-top" style="transition-delay: <?php echo $delay; ?>ms">
                        <div class="aspect-[4/3] relative overflow-hidden">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <img src="<?php echo get_the_post_thumbnail_url(null, 'large'); ?>" alt="<?php the_title_attribute(); ?>"<?php echo afirma_img_attr_string( true ); ?> class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <?php else : ?>
                                <div class="w-full h-full flex items-center justify-center text-gray-400"><i class="bi bi-image text-3xl"></i></div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-black/90 via-brand-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            
                            <div class="absolute bottom-0 left-0 w-full p-6 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                                <h3 class="text-white text-lg font-black uppercase tracking-tight"><?php echo get_the_title(); ?></h3>
                            </div>
                        </div>
                    </a>
                    <?php 
                    $delay += 100;
                    endwhile; 
                    wp_reset_postdata();
                else : ?>
                    <div class="col-span-3 text-center py-10 text-gray-500 border border-dashed border-gray-300 rounded-xl">
                        Nenhum projeto cadastrado no portfólio ainda.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- DEPOIMENTOS -->
    <section class="py-20 md:py-32 bg-brand-black text-white relative overflow-hidden" x-data="{ currentSlide: 0, totalSlides: 5 }">
        <div class="absolute top-0 right-0 w-96 h-96 bg-brand-orange/20 blur-[100px] rounded-full z-0"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-brand-orange/10 blur-[100px] rounded-full z-0"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-16 md:mb-24 reveal-top">
                <span class="text-brand-orange font-black tracking-[0.3em] uppercase text-xs mb-4 block">Feedback Real</span>
                <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tighter mb-4">O que dizem nossos <span class="text-brand-orange">Clientes</span></h2>
            </div>

            <!-- Slider Wrapper -->
            <div class="relative max-w-5xl mx-auto reveal-top">
                <div class="overflow-hidden rounded-3xl">
                    <div class="flex transition-transform duration-700 ease-in-out" :style="'transform: translateX(-' + (currentSlide * 100) + '%)'">
                        
                        <!-- Depoimento 1 -->
                        <div class="w-full flex-shrink-0 px-2 md:px-16">
                            <div class="bg-white/5 backdrop-blur-md p-8 md:p-16 rounded-3xl border border-white/10 text-center hover:border-brand-orange/50 transition-colors">
                                <div class="flex justify-center text-yellow-400 mb-6 md:mb-8 text-xl md:text-2xl">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                </div>
                                <p class="text-gray-300 text-base md:text-2xl leading-relaxed mb-8 md:mb-10 italic">"A fachada da nossa nova loja ficou espetacular. O acabamento em ACM é impecável e o prazo foi cumprido rigorosamente. A equipe de instalação foi super profissional."</p>
                                <div class="flex flex-col items-center gap-4">
                                    <img src="https://i.pravatar.cc/150?img=11" alt="Roberto Costa"<?php echo afirma_img_attr_string( true ); ?> class="w-16 h-16 rounded-full object-cover border-2 border-brand-orange">
                                    <div>
                                        <strong class="block text-sm md:text-base font-black uppercase tracking-widest text-white">Roberto Costa</strong>
                                        <span class="text-[10px] text-gray-400 uppercase tracking-widest">Lojista</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Depoimento 2 -->
                        <div class="w-full flex-shrink-0 px-2 md:px-16">
                            <div class="bg-white/5 backdrop-blur-md p-8 md:p-16 rounded-3xl border border-white/10 text-center hover:border-brand-orange/50 transition-colors">
                                <div class="flex justify-center text-yellow-400 mb-6 md:mb-8 text-xl md:text-2xl">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                </div>
                                <p class="text-gray-300 text-base md:text-2xl leading-relaxed mb-8 md:mb-10 italic">"Trabalhamos com o Afirma Sign há anos. A qualidade dos materiais e o atendimento fazem toda a diferença. O letreiro de acrílico chamou muita atenção dos clientes."</p>
                                <div class="flex flex-col items-center gap-4">
                                    <img src="https://i.pravatar.cc/150?img=5" alt="Mariana Lopes"<?php echo afirma_img_attr_string( true ); ?> class="w-16 h-16 rounded-full object-cover border-2 border-brand-orange">
                                    <div>
                                        <strong class="block text-sm md:text-base font-black uppercase tracking-widest text-white">Mariana Lopes</strong>
                                        <span class="text-[10px] text-gray-400 uppercase tracking-widest">Empreendedora</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Depoimento 3 -->
                        <div class="w-full flex-shrink-0 px-2 md:px-16">
                            <div class="bg-white/5 backdrop-blur-md p-8 md:p-16 rounded-3xl border border-white/10 text-center hover:border-brand-orange/50 transition-colors">
                                <div class="flex justify-center text-yellow-400 mb-6 md:mb-8 text-xl md:text-2xl">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                </div>
                                <p class="text-gray-300 text-base md:text-2xl leading-relaxed mb-8 md:mb-10 italic">"O letreiro 3D iluminado mudou a presença do nosso escritório à noite. O projeto foi entregue com excelência, do design à execução final. Recomendo muito."</p>
                                <div class="flex flex-col items-center gap-4">
                                    <img src="https://i.pravatar.cc/150?img=68" alt="Felipe Alves"<?php echo afirma_img_attr_string( true ); ?> class="w-16 h-16 rounded-full object-cover border-2 border-brand-orange">
                                    <div>
                                        <strong class="block text-sm md:text-base font-black uppercase tracking-widest text-white">Felipe Alves</strong>
                                        <span class="text-[10px] text-gray-400 uppercase tracking-widest">Dono de Clínica</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Depoimento 4 -->
                        <div class="w-full flex-shrink-0 px-2 md:px-16">
                            <div class="bg-white/5 backdrop-blur-md p-8 md:p-16 rounded-3xl border border-white/10 text-center hover:border-brand-orange/50 transition-colors">
                                <div class="flex justify-center text-yellow-400 mb-6 md:mb-8 text-xl md:text-2xl">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                </div>
                                <p class="text-gray-300 text-base md:text-2xl leading-relaxed mb-8 md:mb-10 italic">"Impressionada com a rapidez e a limpeza durante a instalação da nossa placa. Preço justo e um material que realmente passa confiança para quem entra na loja."</p>
                                <div class="flex flex-col items-center gap-4">
                                    <img src="https://i.pravatar.cc/150?img=47" alt="Camila Silva"<?php echo afirma_img_attr_string( true ); ?> class="w-16 h-16 rounded-full object-cover border-2 border-brand-orange">
                                    <div>
                                        <strong class="block text-sm md:text-base font-black uppercase tracking-widest text-white">Camila Silva</strong>
                                        <span class="text-[10px] text-gray-400 uppercase tracking-widest">Comerciante</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Depoimento 5 -->
                        <div class="w-full flex-shrink-0 px-2 md:px-16">
                            <div class="bg-white/5 backdrop-blur-md p-8 md:p-16 rounded-3xl border border-white/10 text-center hover:border-brand-orange/50 transition-colors">
                                <div class="flex justify-center text-yellow-400 mb-6 md:mb-8 text-xl md:text-2xl">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                </div>
                                <p class="text-gray-300 text-base md:text-2xl leading-relaxed mb-8 md:mb-10 italic">"Desde o primeiro atendimento via WhatsApp até a montagem final, a equipe AFIRMA foi super atenciosa. A lona durou super bem no sol e na chuva, excelente material!"</p>
                                <div class="flex flex-col items-center gap-4">
                                    <img src="https://i.pravatar.cc/150?img=33" alt="João Batista"<?php echo afirma_img_attr_string( true ); ?> class="w-16 h-16 rounded-full object-cover border-2 border-brand-orange">
                                    <div>
                                        <strong class="block text-sm md:text-base font-black uppercase tracking-widest text-white">João Batista</strong>
                                        <span class="text-[10px] text-gray-400 uppercase tracking-widest">Proprietário de Restaurante</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Navigation Buttons -->
                <button @click="currentSlide = currentSlide > 0 ? currentSlide - 1 : totalSlides - 1" class="absolute left-0 top-1/2 -translate-y-1/2 -ml-3 md:-ml-8 w-10 h-10 md:w-14 md:h-14 bg-brand-orange/90 hover:bg-brand-orange text-white rounded-full flex items-center justify-center transition-all backdrop-blur-md shadow-2xl z-20">
                    <i class="bi bi-chevron-left text-lg md:text-xl"></i>
                </button>
                <button @click="currentSlide = currentSlide < totalSlides - 1 ? currentSlide + 1 : 0" class="absolute right-0 top-1/2 -translate-y-1/2 -mr-3 md:-mr-8 w-10 h-10 md:w-14 md:h-14 bg-brand-orange/90 hover:bg-brand-orange text-white rounded-full flex items-center justify-center transition-all backdrop-blur-md shadow-2xl z-20">
                    <i class="bi bi-chevron-right text-lg md:text-xl"></i>
                </button>
                
                <!-- Dots Indicator -->
                <div class="flex justify-center gap-3 mt-8">
                    <template x-for="i in totalSlides">
                        <button @click="currentSlide = i - 1" :class="currentSlide === i - 1 ? 'bg-brand-orange w-8' : 'bg-white/20 w-3 hover:bg-white/40'" class="h-3 rounded-full transition-all duration-300"></button>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <!-- FINAL CTA -->
    <section class="py-24 md:py-32 bg-white relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10 text-center reveal-top">
            <h2 class="text-4xl md:text-6xl lg:text-7xl font-black uppercase tracking-tighter text-brand-black mb-8 leading-[0.9]">
                Pronto para <br> <span class="text-brand-orange">Transformar</span> sua marca?
            </h2>
            <p class="text-gray-500 max-w-2xl mx-auto mb-10 md:text-lg">Traga o seu projeto para o Afirma Sign. Vamos analisar sua demanda e construir uma solução visual definitiva, com durabilidade e impacto.</p>
            
            <?php
            $wa_number = get_option('afirma_whatsapp_number', '');
            $wa_link = $wa_number ? 'https://api.whatsapp.com/send?phone=' . preg_replace('/[^0-9]/', '', $wa_number) : '/orcamento';
            ?>
            <a href="<?php echo esc_url($wa_link); ?>" target="_blank" class="inline-flex items-center justify-center gap-4 px-10 py-5 bg-brand-orange hover:bg-brand-black text-white rounded-full font-black uppercase tracking-widest text-sm transition-all shadow-xl shadow-brand-orange/30 hover:shadow-2xl hover:-translate-y-1">
                Falar com um Especialista <i class="bi bi-whatsapp text-lg"></i>
            </a>
        </div>
    </section>

<?php endwhile; endif; ?>

<?php get_footer(); ?>
