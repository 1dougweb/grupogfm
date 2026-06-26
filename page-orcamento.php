<?php
/**
 * Template Name: Orcamento - Chatbot
 * Template Post Type: page
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$wa_number  = get_option( 'afirma_whatsapp_number', '5511999999999' );
$rest_url   = esc_url( rest_url( 'afirma/v1/orcamento' ) );
$nonce_val  = wp_create_nonce( 'wp_rest' );
?>

<style>
    [x-cloak]{display:none!important}
    
    .chatbot-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 0;
        background: #fdfdfd; 
    }

    /* CHAT CARD - LIGHT MODE DESKTOP */
    .chatbot-card {
        width: 100%;
        max-width: 500px;
        height: 700px;
        background: #FFFFFF;
        border-radius: 32px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 40px 80px -15px rgba(0, 0, 0, 0.08);
        border: 1px solid #E5E7EB;
    }

    /* HEADER LIGHT */
    .chat-header {
        background: #FFFFFF;
        border-bottom: 1px solid #F3F4F6;
        padding: 20px 24px;
    }

    /* BUBBLES LIGHT */
    .bubble-bot {
        background: #F3F4F6;
        color: #1F2937;
        border-radius: 20px 20px 20px 4px;
        border: 1px solid #E5E7EB;
    }
    .bubble-user {
        background: #F05C36;
        color: #FFFFFF;
        border-radius: 20px 20px 4px 20px;
    }

    /* MOBILE MODE (Mantém Dark/App-like como solicitado antes) */
    @media (max-width: 768px) {
        .chatbot-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 9999;
            padding: 0;
            background: #0D0D0D;
        }
        .chatbot-card {
            max-width: none;
            height: 100%;
            border-radius: 0;
            border: none;
            background: #0D0D0D;
        }
        .chat-header { background: #0D0D0D; border-bottom: 1px solid #252525; }
        .bubble-bot { background: #1E1E1E; color: #FFFFFF; border: 1px solid #252525; }
        .chat-opt-btn { background: #1A1A1A !important; border-color: #2A2A2A !important; color: #fff !important; }
        .chat-input-area { background: #0D0D0D !important; border-top-color: #252525 !important; }
        .chat-input { background: #1A1A1A !important; border-color: #2A2A2A !important; color: #fff !important; }
    }

    .dot{width:5px;height:5px;border-radius:50%;background:#9CA3AF;animation:tdot 1.2s infinite}
    .dot:nth-child(2){animation-delay:.2s}
    .dot:nth-child(3){animation-delay:.4s}
    @keyframes tdot{0%,60%,100%{transform:translateY(0)}30%{transform:translateY(-4px)}}
    
    .msg-in{animation:msgin .3s cubic-bezier(0.25, 0.46, 0.45, 0.94) both}
    @keyframes msgin{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
    
    #msgs::-webkit-scrollbar{width:4px}
    #msgs::-webkit-scrollbar-thumb{background:#E5E7EB;border-radius:10px}
    
    .chat-opt-btn {
        display: block;
        width: 100%;
        text-align: left;
        padding: 16px 20px;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        color: #374151;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s ease;
        margin-top: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .chat-opt-btn:hover {
        border-color: #F05C36;
        background: #FFF4EC;
        color: #F05C36;
        transform: translateX(4px);
    }
    
    .chat-input:focus { border-color: #F05C36; outline: none; box-shadow: 0 0 0 3px rgba(248,110,8,0.1); }

    /* Efeito de pulso no botão final */
    .whatsapp-finish-btn {
        position: relative;
        z-index: 1;
    }
    .whatsapp-finish-btn::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 16px;
        background: inherit;
        z-index: -1;
        opacity: 0.5;
        animation: wapulse 2s infinite;
    }
    @keyframes wapulse {
        0% { transform: scale(1); opacity: 0.5; }
        100% { transform: scale(1.1, 1.2); opacity: 0; }
    }
</style>

<div class="chatbot-wrapper">
    <div id="chatbot-app" x-data="chatbot()" x-init="init()" class="chatbot-card">
        
        <!-- ── HEADER ── -->
        <div class="shrink-0 flex items-center justify-between chat-header">
            <div class="flex items-center gap-3">
                <?php echo afirma_render_chatbot_avatar( 'md' ); ?>
                <div>
                    <p class="font-bold text-sm transition-colors duration-300" :class="isMobile() ? 'text-white' : 'text-gray-900'">Assistente AFIRMA</p>
                    <p class="text-emerald-500 text-[10px] font-medium flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span x-text="isTyping ? 'Digitando...' : 'Online'"></span>
                    </p>
                </div>
            </div>
            <a href="<?php echo home_url(); ?>" 
               class="transition-colors" 
               :class="isMobile() ? 'text-white/60 hover:text-white' : 'text-gray-400 hover:text-gray-600'">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>

        <!-- ── CHAT CONTENT ── -->
        <div id="msgs" class="flex-1 overflow-y-auto px-6 py-8 space-y-6 scroll-smooth">
            <template x-for="(m, i) in messages" :key="i">
                <div>
                    <div class="msg-in flex items-end" :class="m.from === 'user' ? 'justify-end gap-3' : 'justify-start gap-3'">
                        <div x-show="m.from === 'bot'" class="shrink-0">
                            <?php echo afirma_render_chatbot_avatar( 'sm' ); ?>
                        </div>
                        <div class="max-w-[85%] px-4 py-3.5 text-[14px] leading-relaxed shadow-sm"
                             :class="m.from === 'user' ? 'bubble-user' : 'bubble-bot'"
                             x-html="m.text">
                        </div>
                        <div x-show="m.from === 'user'" class="shrink-0">
                            <template x-if="data.nome && data.nome.trim()">
                                <div class="w-7 h-7 rounded-full bg-brand-orange flex items-center justify-center border border-orange-200 shadow-sm">
                                    <span class="text-white font-black text-[8px]" x-text="data.nome.trim().charAt(0).toUpperCase()"></span>
                                </div>
                            </template>
                            <template x-if="!data.nome || !data.nome.trim()">
                                <div class="w-7 h-7 rounded-full bg-gray-200 flex items-center justify-center border border-gray-300">
                                    <i class="bi bi-person-fill text-gray-500 text-xs" aria-hidden="true"></i>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Inline Options -->
                    <div x-show="m.from === 'bot' && i === messages.length - 1 && mode === 'buttons' && !isTyping" 
                         class="msg-in ml-10 mt-3 flex flex-col gap-1.5 pr-6">
                        <template x-for="btn in buttons" :key="btn.value">
                            <button @click="pick(btn)" class="chat-opt-btn group flex items-center justify-between">
                                <span x-text="btn.label"></span>
                                <i class="bi bi-chevron-right opacity-30 group-hover:opacity-100 transition-all"></i>
                            </button>
                        </template>

                        <!-- Botão Voltar dentro do corpo do chat -->
                        <button x-show="showBackButton()" @click="back()" 
                                class="mt-2 flex items-center justify-center gap-2 w-full py-3 border border-dashed border-gray-300 rounded-xl text-gray-400 text-xs font-bold hover:bg-gray-50 hover:border-brand-orange hover:text-brand-orange transition-all uppercase tracking-widest">
                            <i class="bi bi-arrow-counterclockwise"></i> Alterar resposta anterior
                        </button>
                    </div>
                </div>
            </template>

            <!-- Typing indicator -->
            <div x-show="isTyping" x-cloak class="flex items-end gap-3">
                <?php echo afirma_render_chatbot_avatar( 'sm' ); ?>
                <div class="bubble-bot px-5 py-4 flex items-center gap-1.5">
                    <div class="dot"></div><div class="dot"></div><div class="dot"></div>
                </div>
            </div>
            <div id="anchor" class="h-6"></div>
        </div>

        <!-- ── TEXT INPUT ── -->
        <div x-show="mode === 'text' && !isTyping" x-cloak
             class="shrink-0 px-6 pb-6 md:pb-8 pt-4 border-t border-gray-100 bg-white chat-input-area">
            <form @submit.prevent="send()" class="flex gap-2 items-center">
                <button type="button" x-show="showBackButton()" @click="back()" 
                        class="w-10 h-10 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center hover:text-brand-orange transition-all">
                    <i class="bi bi-arrow-left"></i>
                </button>
                <input x-model="val"
                       :placeholder="placeholder"
                       :type="inputType"
                       autocomplete="off"
                       class="chat-input flex-1 bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-2xl px-5 py-4 transition-all placeholder:text-gray-400"
                       x-ref="inp" />
                <button type="submit"
                        :disabled="!val.trim()"
                        class="w-14 h-14 rounded-2xl bg-brand-orange text-white flex items-center justify-center shrink-0 hover:bg-orange-600 transition-all disabled:opacity-30 shadow-lg shadow-orange-500/20">
                    <i class="bi bi-send-fill text-lg"></i>
                </button>
            </form>
        </div>

        <!-- ── DONE ── -->
        <div x-show="mode === 'done'" x-cloak
             class="shrink-0 px-6 pb-12 pt-6 border-t border-gray-100 bg-gray-50/50">
            <a :href="'https://wa.me/<?php echo esc_js( $wa_number ); ?>?text=' + encodeURIComponent('Olá! Acabei de completar meu orçamento no site.')"
               target="_blank" rel="noopener"
               class="whatsapp-finish-btn flex items-center justify-center gap-3 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white font-extrabold text-sm py-5 rounded-2xl transition-all shadow-2xl shadow-emerald-500/40 relative overflow-hidden group">
                <span class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></span>
                <i class="bi bi-whatsapp text-xl relative z-10"></i> 
                <span class="relative z-10 uppercase tracking-wider">Finalizar no WhatsApp</span>
            </a>
            <p class="text-center text-gray-400 text-[10px] mt-4 uppercase tracking-widest font-medium">Resposta em até 2 horas úteis</p>
        </div>

    </div>
</div>

<script>
const REST_URL = '<?php echo esc_js( $rest_url ); ?>';
const NONCE    = '<?php echo esc_js( $nonce_val ); ?>';
const WA_LINK  = 'https://wa.me/<?php echo esc_js( preg_replace("/[^0-9]/", "", $wa_number) ); ?>';

function chatbot() {
    return {
        messages: [],
        buttons: [],
        isTyping: false,
        mode: null,
        val: '',
        placeholder: '',
        inputType: 'text',
        data: {},
        step: '',
        hasStarted: false,
        postId: null,
        history: [],

        showBackButton() {
            const forbiddenSteps = ['welcome', 'nome', 'whatsapp', 'email', 'endereco', 'servico'];
            return this.history.length > 0 && !forbiddenSteps.includes(this.step);
        },

        flow: {
            welcome: {
                msgs: [
                    'Olá! Seja bem-vindo ao <strong>Afirma Sign</strong>. 👋',
                    'Sou seu assistente virtual. Como posso te ajudar hoje?'
                ],
                mode: 'buttons',
                buttons: [
                    { label: 'Solicitar um orçamento', value: 'orcamento', next: 'nome' },
                    { label: 'Falar com a equipe', value: 'whatsapp', next: 'wa_redirect' }
                ]
            },
            wa_redirect: {
                msgs: ['Com certeza! Te redirecionando para o WhatsApp... 😊'],
                mode: 'action',
                action: function() { 
                    this.deleteLead();
                    setTimeout(() => window.location.href = WA_LINK, 1000);
                }
            },
            nome: {
                msgs: [
                    'Ótimo! 🚀',
                    'Para começar, como podemos te chamar?'
                ],
                key: 'nome',
                mode: 'text',
                placeholder: 'Seu nome...',
                next: 'whatsapp'
            },
            whatsapp: {
                msgs: ['Prazer! Agora, qual seu <strong>WhatsApp</strong> para enviarmos a proposta?'],
                key: 'whatsapp',
                mode: 'text',
                placeholder: '(00) 00000-0000',
                inputType: 'tel',
                next: 'email'
            },
            email: {
                msgs: ['E qual seu melhor <strong>e-mail</strong>?'],
                key: 'email',
                mode: 'text',
                placeholder: 'seu@email.com.br',
                inputType: 'email',
                next: 'endereco'
            },
            endereco: {
                msgs: ['Qual o <strong>endereço ou local</strong> da instalação?'],
                key: 'endereco',
                mode: 'text',
                placeholder: 'Rua, número, bairro...',
                next: 'servico'
            },
            servico: {
                msgs: ['Perfeito! Agora me conte: qual serviço você está buscando?'],
                key: 'servico',
                mode: 'buttons',
                buttons: [
                    { label: 'Fachada em ACM', value: 'ACM', next: 'arte' },
                    { label: 'Letreiro', value: 'Letreiro', next: 'arte' },
                    { label: 'Letras 3D', value: 'Letras 3D', next: 'arte' },
                    { label: 'Cenografia / Especial', value: 'Cenografia', next: 'arte' },
                    { label: 'Painel LED Neon', value: 'LED', next: 'arte' },
                    { label: 'Sinalização Interna', value: 'Sinalização', next: 'arte' },
                    { label: 'Luminoso', value: 'Luminoso', next: 'arte' },
                    { label: 'Impressão Digital', value: 'Impressão', next: 'arte' }
                ]
            },
            arte: {
                msgs: ['Você já possui a arte pronta ou precisa que a gente crie o design?'],
                key: 'possui_arte',
                mode: 'buttons',
                buttons: [
                    { label: 'Já tenho a arte', value: 'Sim', next: 'tamanho' },
                    { label: 'Preciso que criem', value: 'Não', next: 'tamanho' }
                ]
            },
            tamanho: {
                msgs: ['Qual o tamanho aproximado do projeto? <span class="opacity-50">(ex: 3x1m)</span>'],
                key: 'tamanho',
                mode: 'buttons',
                buttons: [
                    { label: 'Preciso de vistoria técnica', value: 'Vistoria', next: 'ambiente' },
                    { label: 'Vou informar as medidas', value: 'Medidas', next: 'tamanho_input' }
                ]
            },
            tamanho_input: {
                msgs: ['Pode digitar as medidas aproximadas:'],
                key: 'tamanho',
                mode: 'text',
                placeholder: 'Ex: 2 metros por 1 metro...',
                next: 'ambiente'
            },
            ambiente: {
                msgs: ['O ambiente de instalação será interno ou externo?'],
                key: 'ambiente',
                mode: 'buttons',
                buttons: [
                    { label: 'Interno', value: 'Interno', next: 'prazo' },
                    { label: 'Externo', value: 'Externo', next: 'prazo' },
                    { label: 'Ambos', value: 'Ambos', next: 'prazo' }
                ]
            },
            prazo: {
                msgs: ['Qual o seu prazo desejado para entrega?'],
                key: 'prazo',
                mode: 'buttons',
                buttons: [
                    { label: 'Urgente (7 dias)', value: 'Urgente', next: 'tipo_projeto' },
                    { label: 'Em até 30 dias', value: '30 dias', next: 'tipo_projeto' },
                    { label: 'Sem pressa', value: 'Sem pressa', next: 'tipo_projeto' }
                ]
            },
            tipo_projeto: {
                msgs: ['Este projeto é para uso empresarial ou pessoal?'],
                key: 'tipo_projeto',
                mode: 'buttons',
                buttons: [
                    { label: 'Empresarial', value: 'Empresa', next: 'objetivo' },
                    { label: 'Pessoal / Evento', value: 'Pessoal', next: 'objetivo' }
                ]
            },
            objetivo: {
                msgs: ['Qual o objetivo principal do projeto?'],
                key: 'objetivo',
                mode: 'buttons',
                buttons: [
                    { label: 'Atrair mais clientes', value: 'Vendas', next: 'finish' },
                    { label: 'Reforçar marca', value: 'Branding', next: 'finish' },
                    { label: 'Decoração', value: 'Decoração', next: 'finish' },
                    { label: 'Outro', value: 'Outro', next: 'finish' }
                ]
            },
            finish: {
                msgs: [],
                mode: 'done'
            }
        },

        isMobile() { return window.innerWidth <= 768; },

        init() {
            if (this.hasStarted) return;
            this.hasStarted = true;
            setTimeout(() => this.run('welcome'), 500);
        },

        run(id, isBack = false) {
            const s = this.flow[id];
            if (!s) return;

            // Gerencia histórico
            if (!isBack && this.step && this.step !== id) {
                this.history.push(this.step);
            }

            this.step = id;
            this.mode = null;
            this.buttons = [];

            if (id === 'finish') {
                this.doFinish();
                return;
            }

            this.typeMsgs(s.msgs || [], () => {
                if (s.mode === 'buttons') {
                    this.buttons = s.buttons;
                    this.mode = 'buttons';
                } else if (s.mode === 'text') {
                    this.placeholder = s.placeholder;
                    this.inputType = s.inputType || 'text';
                    this.mode = 'text';
                    this.$nextTick(() => this.$refs.inp && this.$refs.inp.focus());
                } else if (s.mode === 'action') {
                    s.action();
                }
            });
        },

        back() {
            if (this.history.length === 0) return;
            const prevStep = this.history.pop();
            
            // Remove a resposta do usuário e a pergunta do bot da última etapa
            let botMsgsCount = 0;
            while (this.messages.length > 0) {
                const msg = this.messages.pop();
                if (msg.from === 'bot') botMsgsCount++;
                if (msg.from === 'user') break;
            }
            
            // Remove mensagens da pergunta da etapa que está sendo "desfeita"
            const prevFlow = this.flow[prevStep];
            if (prevFlow && prevFlow.msgs) {
                for(let i=0; i < prevFlow.msgs.length; i++) {
                    if (this.messages.length > 0 && this.messages[this.messages.length-1].from === 'bot') {
                        this.messages.pop();
                    }
                }
            }

            this.run(prevStep, true);
        },

        typeMsgs(msgs, cb) {
            if (!msgs.length) { cb && cb(); return; }
            const [first, ...rest] = msgs;
            this.isTyping = true;
            this.scroll();
            
            setTimeout(() => {
                this.isTyping = false;
                this.messages.push({ from: 'bot', text: first });
                this.scroll();
                if (rest.length) {
                    setTimeout(() => this.typeMsgs(rest, cb), 400);
                } else {
                    cb && cb();
                }
            }, 700);
        },

        pick(btn) {
            this.messages.push({ from: 'user', text: btn.label });
            if (this.flow[this.step].key) this.data[this.flow[this.step].key] = btn.value;
            this.scroll();
            this.saveData();
            setTimeout(() => this.run(btn.next), 300);
        },

        send() {
            const v = this.val.trim();
            if (!v) return;
            this.val = '';
            this.messages.push({ from: 'user', text: v });
            if (this.flow[this.step].key) this.data[this.flow[this.step].key] = v;
            this.scroll();
            this.saveData();
            setTimeout(() => this.run(this.flow[this.step].next), 300);
        },

        doFinish() {
            const nome = this.data.nome || 'cliente';
            const finMsgs = [
                `Perfeito, <strong>${nome}</strong>! Sua solicitação foi enviada com sucesso. 🎉`,
                'Nossa equipe técnica vai analisar seu projeto e entrar em contato em instantes.'
            ];
            this.typeMsgs(finMsgs, () => {
                this.mode = 'done';
                this.saveData(true);
            });
        },

        saveData(isFinal = false) {
            const payload = { ...this.data };
            if (this.postId) payload.id = this.postId;
            if (isFinal) payload.is_final = true;

            // Se ainda não temos nome, usamos um placeholder para o salvamento incremental inicial
            if (!payload.nome) payload.nome = 'Lead em Chat...';

            fetch(REST_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': NONCE },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(res => {
                if (res.id) this.postId = res.id;
            })
            .catch(() => {});
        },

        deleteLead() {
            if (!this.postId) return;
            fetch(REST_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': NONCE },
                body: JSON.stringify({ id: this.postId, delete: true })
            }).catch(() => {});
        },

        scroll() {
            this.$nextTick(() => {
                const el = document.getElementById('msgs');
                if (el) el.scrollTop = el.scrollHeight;
            });
        }
    };
}
</script>

<?php
get_footer();
