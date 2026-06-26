<?php
if ( post_password_required() ) return;
?>

<div id="comments" class="comments-area">

    <?php if ( have_comments() || current_user_can('moderate_comments') ) : ?>
        <ul id="afirma-comments-list" class="space-y-10 mb-16">
            <?php
            wp_list_comments( array(
                'style'      => 'ul',
                'short_ping' => true,
                'status'     => current_user_can('moderate_comments') ? 'all' : 'approve',
                'callback'   => function($comment, $args, $depth) {
                    $rating = get_comment_meta( $comment->comment_ID, 'afirma_rating', true );
                    $is_pending = $comment->comment_approved === '0';
                    $can_moderate = current_user_can('moderate_comments');
                    
                    // Tree structure classes
                    $margin_left = $depth > 1 ? 'ml-8 md:ml-16 mt-6 border-l-2 border-brand-gray/50 pl-8' : 'mb-12';
                    ?>
                    <li id="comment-<?php comment_ID(); ?>" 
                        class="group transition-all duration-500 <?php echo $margin_left; ?> <?php echo $is_pending ? 'bg-amber-50/50 p-6 rounded-2xl border border-amber-100' : ''; ?>"
                        x-data="{ visible: true }" x-show="visible" x-transition>
                        
                        <div class="flex gap-4 md:gap-6">
                            <div class="shrink-0">
                                <div class="<?php echo $depth > 1 ? 'w-10 h-10' : 'w-14 h-14'; ?> rounded-2xl overflow-hidden bg-brand-gray border-2 border-white shadow-sm">
                                    <?php echo get_avatar( $comment, $depth > 1 ? 40 : 56 ); ?>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-col md:flex-row md:items-center justify-between mb-2 gap-2">
                                    <div class="flex items-center gap-3">
                                        <h5 class="font-black uppercase tracking-tighter <?php echo $depth > 1 ? 'text-xs' : 'text-sm'; ?> text-brand-black"><?php comment_author(); ?></h5>
                                        <?php if ($is_pending) : ?>
                                            <span class="bg-amber-500 text-white text-[7px] font-black uppercase px-2 py-0.5 rounded-full tracking-widest">Pendente</span>
                                        <?php endif; ?>
                                    </div>
                                    <time class="text-[8px] text-gray-400 uppercase tracking-widest font-bold italic"><?php comment_date(); ?> às <?php comment_time(); ?></time>
                                </div>
                                
                                <?php if ( $rating && $depth === 1 ) : ?>
                                    <div class="flex gap-1 text-amber-400 mb-4 text-[11px]">
                                        <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                            <i class="bi <?php echo $i <= $rating ? 'bi-star-fill' : 'bi-star'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="text-slate-600 <?php echo $depth > 1 ? 'text-xs' : 'text-sm'; ?> leading-relaxed max-w-none mb-6">
                                    <?php comment_text(); ?>
                                </div>
                                
                                <div class="flex flex-wrap items-center gap-6">
                                    <?php if ($depth < 3) : ?>
                                        <?php comment_reply_link( array_merge( $args, array( 
                                            'depth' => $depth, 
                                            'max_depth' => $args['max_depth'],
                                            'reply_text' => 'Responder',
                                            'before' => '<span class="inline-flex items-center gap-2 text-[9px] font-black uppercase tracking-[0.2em] text-brand-orange/60 hover:text-brand-orange transition-colors cursor-pointer border-b border-transparent hover:border-brand-orange">',
                                            'after' => '</span>'
                                        ) ) ); ?>
                                    <?php endif; ?>

                                    <?php if ($can_moderate) : ?>
                                        <div class="flex items-center gap-4 <?php echo $depth < 3 ? 'border-l border-slate-200 pl-6' : ''; ?>">
                                            <?php if ($is_pending) : ?>
                                                <button @click="
                                                    if(confirm('Aprovar este comentário?')) {
                                                        let fd = new FormData();
                                                        fd.append('action', 'afirma_moderate_comment');
                                                        fd.append('comment_id', '<?php comment_ID(); ?>');
                                                        fd.append('status', 'approve');
                                                        fetch('<?php echo admin_url('admin-ajax.php'); ?>', { method: 'POST', body: fd })
                                                        .then(r => r.json())
                                                        .then(res => {
                                                            if(res.success) {
                                                                $dispatch('toast', { msg: 'Comentário aprovado!', type: 'success' });
                                                                location.reload();
                                                            }
                                                        });
                                                    }
                                                " class="text-[8px] font-black uppercase tracking-widest text-emerald-600 hover:text-emerald-700 transition-colors">Aprovar</button>
                                            <?php endif; ?>

                                            <button @click="
                                                if(confirm('Excluir este comentário permanentemente?')) {
                                                    let fd = new FormData();
                                                    fd.append('action', 'afirma_moderate_comment');
                                                    fd.append('comment_id', '<?php comment_ID(); ?>');
                                                    fd.append('status', 'delete');
                                                    fetch('<?php echo admin_url('admin-ajax.php'); ?>', { method: 'POST', body: fd })
                                                    .then(r => r.json())
                                                    .then(res => {
                                                        if(res.success) {
                                                            $dispatch('toast', { msg: 'Comentário excluído!', type: 'success' });
                                                            visible = false;
                                                        }
                                                    });
                                                }
                                            " class="text-[8px] font-black uppercase tracking-widest text-brand-orange/60 hover:text-brand-orange transition-colors">Excluir</button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </li>
                    <?php
                }
            ) );
            ?>
        </ul>
    <?php else: ?>
        <ul id="afirma-comments-list" class="space-y-10 mb-16"></ul>
    <?php endif; ?>

    <?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
        <p class="no-comments text-gray-400 text-xs italic"><?php _e( 'Comentários encerrados.', 'afirma' ); ?></p>
    <?php endif; ?>

    <div x-data="{ 
        loading: false, 
        rating: 5, 
        hover: 0,
        isReply: false,
        init() {
            // Watch for WordPress moving the form and setting comment_parent
            setInterval(() => {
                const parentInput = document.getElementById('comment_parent');
                this.isReply = parentInput && parentInput.value !== '0';
            }, 500);
        },
        submitComment(el) {
            this.loading = true;
            let formData = new FormData(el);
            formData.append('action', 'afirma_submit_comment');
            fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if(res.success) {
                    $dispatch('toast', { msg: res.data.message, type: 'success' });
                    
                    // AJAX Injection: Add the new comment to the list
                    const parentId = formData.get('comment_parent');
                    const list = document.getElementById('afirma-comments-list');
                    const temp = document.createElement('div');
                    temp.innerHTML = res.data.comment_html;
                    const newComment = temp.firstElementChild;

                    if(parentId !== '0' && parentId !== '') {
                        const parentLi = document.getElementById('comment-' + parentId);
                        if(parentLi) {
                            let childrenList = parentLi.querySelector('ul.children');
                            if(!childrenList) {
                                childrenList = document.createElement('ul');
                                childrenList.className = 'children';
                                parentLi.appendChild(childrenList);
                            }
                            childrenList.appendChild(newComment);
                        }
                    } else if(list) {
                        list.appendChild(newComment);
                    }
                    
                    // Trigger entrance animation
                    setTimeout(() => {
                        newComment.classList.remove('opacity-0', 'translate-y-4');
                        newComment.classList.add('opacity-100', 'translate-y-0');
                    }, 50);
                    
                    el.reset();
                    this.rating = 5;
                    this.isReply = false;
                    // Move form back to root if it was a reply
                    if (window.addComment) window.addComment.cancelReply();
                } else {
                    $dispatch('toast', { msg: res.data.message, type: 'error' });
                }
            })
            .finally(() => this.loading = false);
        }
    }">
        <?php 
        $commenter = wp_get_current_commenter();
        $req = get_option( 'require_name_email' );

        comment_form( array(
            'class_form' => 'space-y-6 bg-slate-50 p-8 md:p-12 rounded-3xl border border-slate-100',
            'id_form' => 'afirma-comment-form',
            'title_reply' => '<span class="text-2xl font-black uppercase tracking-tighter block mb-2">Deixe seu Feedback</span><p class="text-xs text-slate-400 mb-8 uppercase tracking-widest font-bold">Sua avaliação ajuda outros clientes.</p>',
            'label_submit' => 'Enviar Avaliação',
            'submit_button' => '<button :disabled="loading" name="%1$s" type="submit" id="%2$s" 
                                        @click.prevent="submitComment($el.closest(\'form\'))"
                                        class="w-full md:w-auto px-12 py-5 bg-brand-black text-white rounded-xl font-black uppercase tracking-widest text-xs hover:bg-brand-orange transition-all shadow-xl shadow-black/10 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span x-show="!loading" x-text="isReply ? \'Responder\' : \'%4$s\'"></span>
                                    <span x-show="loading" x-cloak>Enviando...</span>
                                </button>',
            'fields' => array(
                'author' => '<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Seu Nome</label>
                                    <input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" class="w-full p-4 bg-white border border-slate-100 rounded-xl outline-none focus:ring-2 ring-brand-orange/10 transition-all shadow-sm" required>
                                </div>',
                'email' => '    <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Seu E-mail</label>
                                    <input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" class="w-full p-4 bg-white border border-slate-100 rounded-xl outline-none focus:ring-2 ring-brand-orange/10 transition-all shadow-sm" required>
                                </div>
                             </div>',
            ),
            'comment_field' => '<div class="mb-8" x-show="!isReply" x-collapse>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Sua Avaliação</label>
                                    <div class="flex items-center gap-3">
                                        <div class="flex gap-2 text-3xl">
                                            <template x-for="i in 5">
                                                <i class="bi cursor-pointer transition-all duration-200" 
                                                   :class="(hover || rating) >= i ? \'bi-star-fill text-amber-400 scale-110\' : \'bi-star text-slate-300\'"
                                                   @click="rating = i"
                                                   @mouseenter="hover = i"
                                                   @mouseleave="hover = 0"></i>
                                            </template>
                                        </div>
                                        <span class="text-xs font-bold text-slate-400 ml-2" x-text="rating + \'/5\'"></span>
                                        <input type="hidden" name="rating" :value="rating">
                                    </div>
                                </div>
                                <div class="mb-6">
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Sua Mensagem</label>
                                    <textarea id="comment" name="comment" rows="4" class="w-full p-4 bg-white border border-slate-100 rounded-xl outline-none focus:ring-2 ring-brand-orange/10 transition-all shadow-sm" required></textarea>
                                </div>',
        ) ); 
        ?>
    </div>
</div>
