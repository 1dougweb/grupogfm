<?php get_header(); ?>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <?php
    $material = get_post_meta( get_the_ID(), '_afirma_material', true );
    $durabilidade = get_post_meta( get_the_ID(), '_afirma_durabilidade', true );
    $service_locations = function_exists( 'afirma_get_service_locations' ) ? afirma_get_service_locations( get_the_ID() ) : array();
    $local_support_text = get_post_meta( get_the_ID(), '_afirma_local_seo_description', true );

    get_template_part( 'template-parts/service-hero-banner', null, afirma_get_service_banner_args() );
    ?>
    <article class="py-16 md:py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">

                <!-- Left: Content -->
                <div class="lg:col-span-7">
                    <div class="prose prose-xl prose-zinc max-w-none mb-16">
                        <?php the_content(); ?>

                        <?php if ( $local_support_text ) : ?>
                            <h2>Atendimento na região</h2>
                            <p><?php echo nl2br( esc_html( $local_support_text ) ); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Technical Specs Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-brand-gray p-8 rounded-md border border-brand-gray">
                            <span class="text-xs font-bold uppercase tracking-widest text-brand-orange mb-2 block">Material Principal</span>
                            <span class="text-2xl font-black uppercase tracking-tighter"><?php echo $material ?: 'Não especificado'; ?></span>
                        </div>
                        <div class="bg-brand-gray p-8 rounded-md border border-brand-gray">
                            <span class="text-xs font-bold uppercase tracking-widest text-brand-orange mb-2 block">Garantia Técnica</span>
                            <span class="text-2xl font-black uppercase tracking-tighter"><?php echo $durabilidade ?: 'Consultar'; ?></span>
                        </div>
                    </div>

                    <?php
                    $service_faqs = function_exists( 'afirma_get_service_faqs' ) ? afirma_get_service_faqs( get_the_ID() ) : array();
                    if ( ! empty( $service_faqs ) ) :
                    ?>
                        <section class="mt-16 bg-white rounded-3xl border border-brand-gray shadow-sm p-8 reveal-top">
                            <span class="text-brand-orange text-[10px] font-black uppercase tracking-[0.3em] mb-4 block">Perguntas Frequentes</span>
                            <h2 class="text-3xl font-black uppercase tracking-tighter mb-8 text-brand-black">Dúvidas sobre <?php echo esc_html( get_the_title() ); ?></h2>

                            <div class="space-y-4" id="service-faq-accordion">
                                <?php foreach ( $service_faqs as $index => $faq ) : ?>
                                    <div class="border border-brand-gray rounded-3xl overflow-hidden">
                                        <button type="button" class="w-full flex items-center justify-between p-6 text-left bg-brand-gray/10 hover:bg-brand-gray transition-all" data-faq-target="faq-<?php echo esc_attr( $index ); ?>">
                                            <span class="font-black text-base text-brand-black"><?php echo esc_html( $faq['question'] ); ?></span>
                                            <span class="text-brand-orange transition-transform duration-300"><i class="bi bi-chevron-down"></i></span>
                                        </button>
                                        <div id="faq-<?php echo esc_attr( $index ); ?>" class="faq-panel max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-white border-t border-brand-gray">
                                            <div class="p-6 leading-relaxed prose prose-sm max-w-none"><?php echo wp_kses_post( nl2br( $faq['answer'] ) ); ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </section>

                        <script>
                        (function() {
                            var accordion = document.getElementById('service-faq-accordion');
                            if (!accordion) return;

                            accordion.addEventListener('click', function(event) {
                                var button = event.target.closest('[data-faq-target]');
                                if (!button) return;

                                var targetId = button.getAttribute('data-faq-target');
                                var panel = document.getElementById(targetId);
                                if (!panel) return;

                                var isOpen = panel.style.maxHeight && panel.style.maxHeight !== '0px';

                                Array.from(accordion.querySelectorAll('.faq-panel')).forEach(function(p) {
                                    if (p.id !== targetId) {
                                        p.style.maxHeight = '0px';
                                        p.style.opacity = '0';
                                        var relatedBtn = accordion.querySelector('[data-faq-target="' + p.id + '"]');
                                        if (relatedBtn) {
                                            var icon = relatedBtn.querySelector('i.bi');
                                            if (icon) {
                                                icon.classList.remove('bi-chevron-up');
                                                icon.classList.add('bi-chevron-down');
                                            }
                                            relatedBtn.querySelector('span.text-brand-orange').style.transform = 'rotate(0deg)';
                                        }
                                    }
                                });

                                if (isOpen) {
                                    panel.style.maxHeight = '0px';
                                    panel.style.opacity = '0';
                                    var icon = button.querySelector('i.bi');
                                    if (icon) {
                                        icon.classList.remove('bi-chevron-up');
                                        icon.classList.add('bi-chevron-down');
                                    }
                                    button.querySelector('span.text-brand-orange').style.transform = 'rotate(0deg)';
                                } else {
                                    var scrollHeight = panel.querySelector('.p-6').scrollHeight;
                                    panel.style.maxHeight = (scrollHeight + 32) + 'px';
                                    panel.style.opacity = '1';
                                    var icon = button.querySelector('i.bi');
                                    if (icon) {
                                        icon.classList.remove('bi-chevron-down');
                                        icon.classList.add('bi-chevron-up');
                                    }
                                    button.querySelector('span.text-brand-orange').style.transform = 'rotate(180deg)';
                                }
                            });

                            Array.from(accordion.querySelectorAll('.faq-panel')).forEach(function(panel) {
                                panel.style.maxHeight = '0px';
                                panel.style.opacity = '0';
                            });
                        })();
                        </script>

                        <script type="application/ld+json">
                        <?php
                        $faq_schema = array(
                            '@context' => 'https://schema.org',
                            '@type'    => 'FAQPage',
                            'mainEntity' => array(),
                        );
                        foreach ( $service_faqs as $faq ) {
                            $faq_schema['mainEntity'][] = array(
                                '@type' => 'Question',
                                'name'  => $faq['question'],
                                'acceptedAnswer' => array(
                                    '@type' => 'Answer',
                                    'text'  => $faq['answer'],
                                ),
                            );
                        }
                        echo wp_json_encode( $faq_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT );
                        ?>
                        </script>
                    <?php endif; ?>
                </div>

                <!-- Right: CTA -->
                <div class="lg:col-span-5 lg:sticky lg:top-24 h-fit">
                    <div class="bg-brand-black text-white p-10 rounded-md">
                        <h3 class="text-2xl font-black uppercase tracking-tighter mb-6">Solicitar Orçamento <br> para <?php the_title(); ?></h3>
                        <p class="text-gray-400 mb-8 text-sm">
                            <?php if ( ! empty( $service_locations ) ) : ?>
                                Fale com um especialista para definir medidas, acabamentos e instalação nas regiões que atendemos.
                            <?php else : ?>
                                Fale com um especialista para definir as medidas e acabamentos do seu projeto em São Paulo.
                            <?php endif; ?>
                        </p>
                        <?php
                        $wa_number = get_option( 'afirma_whatsapp_number', '' );
                        $wa_number_clean = preg_replace( '/\D+/', '', $wa_number );
                        $wa_link = $wa_number_clean ? 'https://wa.me/' . $wa_number_clean : '#';
                        ?>
                        <a href="<?php echo esc_url( $wa_link ); ?>" class="bg-brand-orange text-white w-full py-4 rounded-md font-bold uppercase tracking-widest text-center block hover:bg-white hover:text-brand-orange transition-colors"<?php echo $wa_number_clean ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>WhatsApp Direto</a>
                    </div>
                </div>

            </div>

            <?php if ( ! empty( $service_locations ) ) : ?>
                <section class="mt-16 pt-12 border-t border-brand-gray" aria-label="Regiões atendidas">
                    <span class="text-[10px] font-black uppercase tracking-widest text-brand-orange mb-3 block">Regiões que Atendemos</span>
                    <p class="text-sm text-gray-500 mb-6 max-w-2xl">Atendemos empresas e comércios nas seguintes cidades e bairros:</p>

                    <div id="service-locations-wrap">
                        <style>
                            .service-locations-panel.is-collapsed::after {
                                content: "";
                                position: absolute;
                                left: 0;
                                right: 0;
                                bottom: 0;
                                height: 82px;
                                z-index: 2;
                                pointer-events: none;
                                background: linear-gradient(0deg, #ffffff 0%, rgba(255, 255, 255, 0) 100%);
                            }
                        </style>
                        <div
                            id="service-locations-panel"
                            class="service-locations-panel is-collapsed relative overflow-hidden transition-[max-height] duration-500 ease-in-out"
                            style="max-height: 100px;"
                        >
                            <div class="flex flex-wrap gap-2" id="service-locations-tags">
                                <?php
                                $service_title = get_the_title();
                                foreach ( $service_locations as $location ) :
                                    $city_label = $service_title . ' em ' . $location['name'];
                                    ?>
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wide bg-brand-gray text-brand-black border border-brand-gray/80">
                                        <?php echo esc_html( $city_label ); ?>
                                    </span>
                                    <?php
                                    if ( ! empty( $location['neighborhoods'] ) ) :
                                        $neighborhoods = array_filter( array_map( 'trim', preg_split( '/[,;]/', $location['neighborhoods'] ) ) );
                                        foreach ( $neighborhoods as $neighborhood ) :
                                            $hood_label = $service_title . ' em ' . $neighborhood;
                                            ?>
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[11px] font-medium uppercase tracking-wide bg-white text-gray-600 border border-brand-gray/60">
                                                <?php echo esc_html( $hood_label ); ?>
                                            </span>
                                            <?php
                                        endforeach;
                                    endif;
                                endforeach;
                                ?>
                            </div>
                        </div>

                        <button
                            type="button"
                            id="service-locations-toggle"
                            class="mt-4 inline-flex items-center gap-2 text-[11px] font-black uppercase tracking-widest text-brand-black hover:underline underline-offset-4 transition-all"
                            aria-expanded="false"
                            aria-controls="service-locations-panel"
                            hidden
                        >
                            <span data-label-expand>Ver todas as regiões</span>
                            <span data-label-collapse hidden>Recolher regiões</span>
                            <i class="bi bi-chevron-down transition-transform duration-300" id="service-locations-icon"></i>
                        </button>
                    </div>
                </section>

                <script>
                (function() {
                    var panel = document.getElementById('service-locations-panel');
                    var tags = document.getElementById('service-locations-tags');
                    var toggle = document.getElementById('service-locations-toggle');
                    var icon = document.getElementById('service-locations-icon');
                    if (!panel || !tags || !toggle) return;

                    var collapsedHeight = 100;
                    var fullHeight = tags.scrollHeight;
                    var isExpanded = false;

                    function setCollapsed() {
                        panel.style.maxHeight = collapsedHeight + 'px';
                        panel.classList.add('is-collapsed');
                        toggle.setAttribute('aria-expanded', 'false');
                        toggle.querySelector('[data-label-expand]').hidden = false;
                        toggle.querySelector('[data-label-collapse]').hidden = true;
                        if (icon) icon.style.transform = 'rotate(0deg)';
                        isExpanded = false;
                    }

                    function setExpanded() {
                        panel.style.maxHeight = fullHeight + 'px';
                        panel.classList.remove('is-collapsed');
                        toggle.setAttribute('aria-expanded', 'true');
                        toggle.querySelector('[data-label-expand]').hidden = true;
                        toggle.querySelector('[data-label-collapse]').hidden = false;
                        if (icon) icon.style.transform = 'rotate(180deg)';
                        isExpanded = true;
                    }

                    if (fullHeight <= collapsedHeight) {
                        panel.style.maxHeight = 'none';
                        panel.classList.remove('is-collapsed');
                        return;
                    }

                    toggle.hidden = false;

                    toggle.addEventListener('click', function() {
                        if (isExpanded) {
                            setCollapsed();
                        } else {
                            fullHeight = tags.scrollHeight;
                            setExpanded();
                        }
                    });

                    window.addEventListener('resize', function() {
                        fullHeight = tags.scrollHeight;
                        if (isExpanded) {
                            panel.style.maxHeight = fullHeight + 'px';
                        }
                    });
                })();
                </script>
            <?php endif; ?>
        </div>
    </article>
<?php endwhile; endif; ?>

<?php get_footer(); ?>
