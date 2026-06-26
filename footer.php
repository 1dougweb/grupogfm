</main>

<footer class="bg-brand-black text-white pt-20 pb-10" aria-label="Rodapé do site">
    <div class="container mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10 border-b border-white/10 pb-16">

        <!-- COLUNA 1: SOBRE / LOGO -->
        <div>
            <?php if ( is_active_sidebar( 'footer-col-1' ) ) : ?>
                <?php dynamic_sidebar( 'footer-col-1' ); ?>
            <?php else : ?>
                <?php 
                $logo_footer = afirma_get_logo_mod( 'afirma_logo_footer' );
                $col1_title  = get_theme_mod( 'afirma_footer_col1_title', '' );
                if ( $logo_footer ) : ?>
                    <a href="<?php echo home_url(); ?>" class="mb-6 block" aria-label="Página inicial da Afirma Sign">
                        <img src="<?php echo esc_url( $logo_footer ); ?>" alt="Afirma Sign"<?php echo afirma_img_attr_string( true ); ?> class="h-12 w-auto">
                    </a>
                <?php else : ?>
                    <a href="<?php echo home_url(); ?>" class="text-3xl font-black tracking-tighter uppercase mb-6 block" aria-label="Página inicial da Afirma Sign">
                        GRUPO<span class="text-brand-orange" aria-hidden="true">AFIRMA</span>
                    </a>
                <?php endif; ?>
                <?php if ( $col1_title ) : ?>
                    <h4 class="font-bold mb-4 uppercase text-sm tracking-widest text-brand-orange/90"><?php echo esc_html( $col1_title ); ?></h4>
                <?php endif; ?>
                <p class="text-gray-400 leading-relaxed text-sm">
                    <?php echo esc_html( get_theme_mod( 'afirma_footer_about', 'Referência em São Paulo para soluções de alto impacto visual. Transformamos marcas através de fachadas ACM, Letra Caixa e projetos especiais de sinalização.' ) ); ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- COLUNA 2: INSTITUCIONAL -->
        <div>
            <?php if ( is_active_sidebar( 'footer-col-2' ) ) : ?>
                <?php dynamic_sidebar( 'footer-col-2' ); ?>
            <?php else : ?>
                <nav aria-label="<?php echo esc_attr( get_theme_mod( 'afirma_footer_col2_title', 'Institucional' ) ); ?>">
                <h4 class="font-bold mb-6 uppercase text-sm tracking-widest text-brand-orange/90"><?php echo esc_html( get_theme_mod( 'afirma_footer_col2_title', 'Institucional' ) ); ?></h4>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li><a href="<?php echo home_url('#servicos'); ?>" class="hover:text-white transition-colors">Nossos Serviços</a></li>
                    <li><a href="<?php echo home_url('#processos'); ?>" class="hover:text-white transition-colors">Como Trabalhamos</a></li>
                    <li><a href="<?php echo home_url('#blog'); ?>" class="hover:text-white transition-colors">Hub de Conteúdo</a></li>
                    <li><a href="<?php echo get_permalink( get_page_by_path('contato') ); ?>" class="hover:text-white transition-colors">Fale Conosco</a></li>
                </ul>
                </nav>
            <?php endif; ?>
        </div>

        <!-- COLUNA 3: ATENDIMENTO -->
        <div>
            <?php if ( is_active_sidebar( 'footer-col-3' ) ) : ?>
                <?php dynamic_sidebar( 'footer-col-3' ); ?>
            <?php else : ?>
                <h4 class="font-bold mb-6 uppercase text-sm tracking-widest text-brand-orange/90"><?php echo esc_html( get_theme_mod( 'afirma_footer_col3_title', 'Atendimento' ) ); ?></h4>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li class="flex items-start gap-3 italic">
                        <i class="bi bi-geo-alt text-brand-orange"></i>
                        <span><?php echo esc_html( get_option( 'afirma_address', 'São Paulo, SP' ) ); ?></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="bi bi-envelope text-brand-orange"></i>
                        <a href="mailto:<?php echo esc_attr( get_option( 'afirma_contact_email' ) ); ?>" class="hover:text-white transition-colors"><?php echo esc_html( get_option( 'afirma_contact_email', 'contato@grupoafirma.com.br' ) ); ?></a>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="bi bi-whatsapp text-brand-orange"></i>
                        <?php 
                        $phone = get_option( 'afirma_whatsapp_number' );
                        if ( $phone ) : ?>
                            <a href="https://wa.me/<?php echo esc_attr( preg_replace('/[^0-9]/', '', $phone) ); ?>" class="hover:text-white transition-colors">
                                <?php echo esc_html( $phone ); ?>
                            </a>
                        <?php else: ?>
                            (11) XXXX-XXXX
                        <?php endif; ?>
                    </li>
                </ul>
            <?php endif; ?>
        </div>

        <!-- COLUNA 4: REDES SOCIAIS / EXTRA -->
        <div>
            <?php if ( is_active_sidebar( 'footer-col-4' ) ) : ?>
                <?php dynamic_sidebar( 'footer-col-4' ); ?>
            <?php else : ?>
                <nav aria-label="Redes sociais">
                <h4 class="font-bold mb-6 uppercase text-sm tracking-widest text-brand-orange/90"><?php echo esc_html( get_theme_mod( 'afirma_footer_col4_title', 'Siga-nos' ) ); ?></h4>
                <div class="flex flex-col gap-3">
                    <?php
                    $instagram = get_theme_mod( 'afirma_instagram', get_option( 'afirma_instagram', '' ) );
                    $facebook  = get_theme_mod( 'afirma_facebook',  get_option( 'afirma_facebook',  '' ) );
                    $linkedin  = get_theme_mod( 'afirma_linkedin',  get_option( 'afirma_linkedin',  '' ) );
                    $youtube   = get_theme_mod( 'afirma_youtube',   get_option( 'afirma_youtube',   '' ) );
                    if ( $instagram ) : ?>
                        <a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors text-sm" aria-label="Siga-nos no Instagram (abre em nova aba)">
                            <i class="bi bi-instagram text-brand-orange text-base" aria-hidden="true"></i> Instagram
                        </a>
                    <?php endif; ?>
                    <?php if ( $facebook ) : ?>
                        <a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors text-sm" aria-label="Siga-nos no Facebook (abre em nova aba)">
                            <i class="bi bi-facebook text-brand-orange text-base" aria-hidden="true"></i> Facebook
                        </a>
                    <?php endif; ?>
                    <?php if ( $linkedin ) : ?>
                        <a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors text-sm" aria-label="Siga-nos no LinkedIn (abre em nova aba)">
                            <i class="bi bi-linkedin text-brand-orange text-base" aria-hidden="true"></i> LinkedIn
                        </a>
                    <?php endif; ?>
                    <?php if ( $youtube ) : ?>
                        <a href="<?php echo esc_url( $youtube ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors text-sm" aria-label="Assista nosso canal no YouTube (abre em nova aba)">
                            <i class="bi bi-youtube text-brand-orange text-base" aria-hidden="true"></i> YouTube
                        </a>
                    <?php endif; ?>
                    <?php if ( ! $instagram && ! $facebook && ! $linkedin && ! $youtube ) : ?>
                        <p class="text-gray-600 text-xs italic">Configure as redes sociais em <br><strong>Aparência → Personalizar → Rodíapé</strong></p>
                    <?php endif; ?>
                </div>
                </nav>
                <?php
                // Horário de funcionamento (opcional)
                $horario = get_option( 'afirma_horario', '' );
                if ( $horario ) : ?>
                    <div class="mt-6 pt-6 border-t border-white/10">
                        <p class="text-[10px] font-black uppercase tracking-widest text-brand-orange/80 mb-2">Horário</p>
                        <p class="text-gray-400 text-xs leading-relaxed"><?php echo esc_html( $horario ); ?></p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

    </div>

    <div class="container mx-auto px-6 py-8 flex flex-col md:flex-row justify-between items-center text-[10px] text-gray-400 uppercase tracking-[0.2em] gap-6">
        <div class="text-center md:text-left">
            <p class="mb-2">&copy; <?php echo date('Y'); ?> Afirma Sign. TODOS OS DIREITOS RESERVADOS.</p>
            <?php $cnpj = get_theme_mod('afirma_cnpj'); if($cnpj): ?>
                <p>CNPJ: <?php echo esc_html($cnpj); ?></p>
            <?php endif; ?>
        </div>
        <div class="flex items-center gap-2 group">
            <span class="font-black text-white group-hover:text-brand-orange transition-colors tracking-tighter text-xs">DESIGN &amp; DEV BY <span class="text-brand-orange">NICE DESIGNS</span></span>
        </div>
    </div>
</footer>


<!-- WHATSAPP BUTTON -->
<?php
$wa_number = get_option( 'afirma_whatsapp_number' );
if ( $wa_number && ! is_page_template( 'page-orcamento.php' ) ) : ?>
    <a href="https://wa.me/<?php echo esc_attr( $wa_number ); ?>"
       class="afirma-whatsapp-btn"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Falar via WhatsApp">
        <span class="afirma-whatsapp-pulse"></span>
        <i class="bi bi-whatsapp" style="font-size:28px;"></i>
    </a>
<?php endif; ?>


    <!-- SCRIPTS OTIMIZADOS -->
    <script>
    (function() {
        // 1. REVEAL ANIMATIONS (Optimized IntersectionObserver)
        const initReveal = () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

            document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-top').forEach(el => observer.observe(el));
        };

        // 2. MAGIC PILL NAV (Optimized)
        const initPill = () => {
            const nav = document.getElementById('afirma-nav-desktop');
            const slider = document.getElementById('nav-slider');
            if (!nav || !slider) return;

            const moveSlider = (link, instant = false) => {
                const navRect  = nav.getBoundingClientRect();
                const linkRect = link.getBoundingClientRect();
                const sliderH  = slider.offsetHeight;
                const left = linkRect.left - navRect.left;
                const top  = linkRect.top - navRect.top + (linkRect.height - sliderH) / 2;

                const apply = () => {
                    slider.style.left    = `${left}px`;
                    slider.style.top     = `${top}px`;
                    slider.style.width   = `${linkRect.width}px`;
                    slider.style.opacity = '1';
                    slider.style.transform = 'none';
                };

                if (instant) {
                    slider.style.transition = 'none';
                    requestAnimationFrame(() => {
                        apply();
                        requestAnimationFrame(() => { slider.style.transition = ''; });
                    });
                } else {
                    apply();
                }
            };

            const repositionActive = (instant = true) => {
                const active = nav.querySelector('.nav-link.is-active');
                if (active) moveSlider(active, instant);
            };

            const getAllLinks = () => nav.querySelectorAll('.nav-link');

            repositionActive(true);

            getAllLinks().forEach(link => {
                link.addEventListener('mouseenter', () => moveSlider(link));
            });

            nav.addEventListener('mouseleave', () => {
                const active = nav.querySelector('.nav-link.is-active');
                if (active) moveSlider(active);
                else slider.style.opacity = '0';
            });

            window.addEventListener('load', () => repositionActive(true));
            window.addEventListener('resize', () => repositionActive(true));
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(() => repositionActive(true));
            }

            if (typeof ResizeObserver !== 'undefined') {
                const ro = new ResizeObserver(() => repositionActive(true));
                ro.observe(nav);
            }
        };


        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => { initReveal(); initPill(); });
        } else {
            initReveal();
            initPill();
        }
    })();
    </script>

<?php wp_footer(); ?>


</body>
</html>
