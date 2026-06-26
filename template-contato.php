<?php
/**
 * Template Name: Página de Contato (AFIRMA)
 * Description: Modelo com foco em conversão e mapa de São Paulo.
 */

$wa = get_option('afirma_whatsapp_number', '');
$email = get_option('afirma_contact_email', '');
$address = get_option('afirma_address', 'São Paulo, SP');

get_header(); ?>



<section class="py-20 md:py-32 bg-white relative overflow-hidden">
    <div class="container mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 md:gap-24 items-start">
            
            <!-- Left: Info -->
            <div class="reveal">
                <span class="text-brand-orange font-black uppercase tracking-[0.4em] text-[10px] mb-8 block">// CONTATO DIRETO</span>
                <h1 class="text-5xl md:text-8xl lg:text-9xl font-black uppercase tracking-tighter leading-[0.9] md:leading-[0.8] mb-8 md:mb-12">
                    VAMOS <br> <span class="text-brand-orange">TOMAR UM CAFÉ?</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-400 mb-10 md:mb-16 max-w-md">Nossa equipe técnica está pronta para transformar a fachada e a comunicação visual da sua empresa.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-10">
                    <div class="reveal reveal-delay-100">
                        <h4 class="font-black uppercase text-[10px] tracking-[0.3em] text-brand-orange mb-3 md:mb-4">Email Oficial</h4>
                        <p class="text-lg md:text-xl font-bold tracking-tighter text-brand-black"><?php echo esc_html($email); ?></p>
                    </div>
                    <div class="reveal reveal-delay-200">
                        <h4 class="font-black uppercase text-[10px] tracking-[0.3em] text-brand-orange mb-3 md:mb-4">WhatsApp</h4>
                        <p class="text-lg md:text-xl font-bold tracking-tighter text-brand-black"><?php echo esc_html($wa); ?></p>
                    </div>
                    <div class="col-span-1 md:col-span-2 reveal reveal-delay-300">
                        <h4 class="font-black uppercase text-[10px] tracking-[0.3em] text-brand-orange mb-3 md:mb-4">Sede Administrativa</h4>
                        <p class="text-lg md:text-xl font-bold tracking-tighter text-brand-black uppercase"><?php echo esc_html($address); ?></p>
                    </div>
                </div>

                <div class="mt-16 flex gap-6 reveal reveal-delay-400">
                    <a href="https://instagram.com/<?php echo get_option('afirma_social_instagram', ''); ?>" target="_blank" class="w-12 h-12 rounded-full border border-gray-200 flex items-center justify-center hover:bg-brand-orange hover:text-white hover:border-brand-orange transition-all">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="https://facebook.com/<?php echo get_option('afirma_social_facebook', ''); ?>" target="_blank" class="w-12 h-12 rounded-full border border-gray-200 flex items-center justify-center hover:bg-brand-orange hover:text-white hover:border-brand-orange transition-all">
                        <i class="bi bi-facebook"></i>
                    </a>
                </div>
            </div>

            <!-- Right: Form -->
            <div class="bg-brand-gray p-8 md:p-16 rounded-[2rem] md:rounded-[2.5rem] shadow-sm border border-gray-100 reveal reveal-delay-200"
                 x-data="{ 
                    formData: { name: '', phone: '', service: 'Fachada em ACM', message: '' },
                    loading: false,
                    success: false,
                    error: null,
                    async submitForm() {
                        this.loading = true;
                        this.error = null;
                        try {
                            const response = await fetch('<?php echo esc_url( rest_url('afirma/v1/contact') ); ?>', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify(this.formData)
                            });
                            const res = await response.json();
                            if (response.ok) {
                                this.success = true;
                                this.formData = { name: '', phone: '', service: 'Fachada em ACM', message: '' };
                            } else {
                                this.error = res.message;
                            }
                        } catch (e) {
                            this.error = 'Ocorreu um erro ao enviar sua mensagem.';
                        }
                        this.loading = false;
                    }
                 }">
                
                <template x-if="success">
                    <div class="text-center py-10">
                        <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h3 class="text-3xl font-black uppercase tracking-tighter mb-4">Mensagem Enviada!</h3>
                        <p class="text-gray-500 mb-8">Nossa equipe entrará em contato em breve.</p>
                        <button @click="success = false" class="text-brand-orange font-bold uppercase tracking-widest text-xs">Enviar Nova Mensagem</button>
                    </div>
                </template>

                <div x-show="!success">
                    <h3 class="text-3xl font-black uppercase tracking-tighter mb-8 text-brand-black">Solicitar Consultoria</h3>
                    <form @submit.prevent="submitForm" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] mb-3 text-gray-400">Nome / Empresa</label>
                                <input type="text" x-model="formData.name" required placeholder="Ex: Afirma Sign" class="w-full p-5 bg-white rounded-xl border-none outline-none focus:ring-2 ring-brand-orange transition-all">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-[0.2em] mb-3 text-gray-400">WhatsApp</label>
                                <input type="tel" x-model="formData.phone" required placeholder="(11) 99999-9999" class="w-full p-5 bg-white rounded-xl border-none outline-none focus:ring-2 ring-brand-orange transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] mb-3 text-gray-400">Como podemos ajudar?</label>
                            <select x-model="formData.service" class="w-full p-5 bg-white rounded-xl border-none outline-none focus:ring-2 ring-brand-orange transition-all appearance-none">
                                <option>Fachada em ACM</option>
                                <option>Letra Caixa 3D</option>
                                <option>Luminosos & Totens</option>
                                <option>Sinalização Industrial</option>
                                <option>Outros</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-[0.2em] mb-3 text-gray-400">Mensagem</label>
                            <textarea x-model="formData.message" rows="4" placeholder="Descreva brevemente seu projeto..." class="w-full p-5 bg-white rounded-xl border-none outline-none focus:ring-2 ring-brand-orange transition-all resize-none"></textarea>
                        </div>

                        <template x-if="error">
                            <p class="text-brand-orange text-xs font-bold uppercase tracking-widest" x-text="error"></p>
                        </template>

                        <button type="submit" 
                                :disabled="loading"
                                class="w-full bg-brand-black text-white py-6 rounded-xl font-black uppercase tracking-widest hover:bg-brand-orange transform hover:scale-[1.02] transition-all shadow-xl shadow-brand-black/10 flex items-center justify-center gap-4">
                            <span x-show="!loading">Enviar Mensagem</span>
                            <span x-show="loading" class="flex items-center gap-2 italic">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Enviando...
                            </span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- MAP SECTION -->
<section class="h-[600px] relative bg-brand-gray reveal">
    <?php 
    $address_encoded = urlencode($address);
    ?>
<!-- MAP SECTION -->
<section class="h-[600px] relative bg-brand-gray reveal">
    <div id="map" class="absolute inset-0 z-0"></div>
    <div class="absolute inset-0 pointer-events-none bg-gradient-to-t from-white via-transparent to-transparent z-10"></div>
</section>

<!-- Leaflet JS carregado via wp_enqueue_scripts -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Coordenadas exatas: Rua Ataualpa, 31, Parque Novo Mundo, São Paulo
        const lat = -23.5199; 
        const lng = -46.5634;

        const map = L.map('map', {
            center: [lat, lng],
            zoom: 16,
            scrollWheelZoom: false,
            dragging: !L.Browser.mobile,
            zoomControl: false
        });

        // Add Zoom Control to the right
        L.control.zoom({ position: 'bottomright' }).addTo(map);

        // Standard Colorful Tiles (OpenStreetMap)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        // Custom Blue Pin SVG
        const customIcon = L.divIcon({
            className: 'custom-pin',
            html: `
                <div class="relative w-12 h-12">
                    <div class="absolute inset-0 bg-brand-orange rounded-full animate-ping opacity-25"></div>
                    <div class="absolute inset-2 bg-brand-orange rounded-full shadow-lg flex items-center justify-center border-4 border-white">
                        <div class="w-2 h-2 bg-white rounded-full"></div>
                    </div>
                </div>
            `,
            iconSize: [48, 48],
            iconAnchor: [24, 48]
        });

        L.marker([lat, lng], { icon: customIcon }).addTo(map)
            .bindPopup(`
                <div class="font-black uppercase p-2 text-brand-black text-center">
                    Afirma Sign <br> 
                    <span class="text-[10px] text-gray-500 font-bold tracking-widest block mb-3">Sede Administrativa</span>
                    <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode('Rua Ataualpa, 31, Parque Novo Mundo, São Paulo'); ?>" 
                       target="_blank" 
                       class="inline-block bg-brand-black text-white text-[10px] px-6 py-3 rounded-full hover:bg-brand-orange transition-all font-black uppercase tracking-widest mt-2 shadow-lg">
                        Ampliar mapa
                    </a>
                </div>
            `);
    });
</script>





<?php get_footer(); ?>
