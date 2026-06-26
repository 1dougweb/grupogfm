<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Assinatura Cancelada - Afirma Sign</title>
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() . '/assets/css/main.css' ); ?>">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #000; color: #fff; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full text-center">
        <div class="mb-12">
            <h1 class="text-4xl font-black tracking-tighter uppercase mb-2">GRUPO<span class="text-orange-600">AFIRMA</span></h1>
            <div class="h-1 w-12 bg-orange-600 mx-auto"></div>
        </div>

        <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-12 rounded-[2.5rem] shadow-2xl">
            <div class="w-20 h-20 bg-orange-600/10 text-orange-600 rounded-full flex items-center justify-center mx-auto mb-8 text-3xl">
                <i class="bi bi-envelope-x-fill"></i>
            </div>
            
            <h2 class="text-2xl font-black uppercase tracking-tighter mb-4">Assinatura Cancelada</h2>
            <p class="text-gray-400 text-sm leading-relaxed mb-10">
                Você não receberá mais notificações sobre novos posts do nosso blog. Sentiremos sua falta, mas respeitamos sua decisão.
            </p>

            <a href="<?php echo home_url(); ?>" class="inline-block w-full py-5 bg-white text-black rounded-2xl font-black uppercase tracking-widest hover:bg-orange-600 hover:text-white transition-all text-xs">
                Voltar para o Site
            </a>
        </div>

        <p class="mt-12 text-[10px] font-bold uppercase tracking-[0.3em] text-gray-600">
            &copy; <?php echo date('Y'); ?> Afirma Sign &bull; DESIGN & ENGENHARIA VISUAL
        </p>
    </div>
</body>
</html>
