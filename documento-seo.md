# Blueprint SEO para Temas WordPress

> **Propósito:** Especificação reutilizável para implementar, manter e evoluir SEO nativo em temas WordPress de **qualquer empresa**. Use este documento ao criar temas novos ou portar funcionalidades entre projetos.
>
> **Público:** Agentes de IA, desenvolvedores WordPress, revisores de código.

---

## Como usar este documento

| Situação | Onde começar |
|----------|--------------|
| Novo tema para outra empresa | [Parte I](#parte-i-fundação) → [Checklist de onboarding](#21-checklist-de-onboarding-novo-projeto) → [Parte II Módulos](#parte-ii-módulos-implementáveis) |
| IA implementando feature SEO | [Parte IV — Guia para IA](#parte-iv-guia-de-implementação-para-ia) |
| Decidir estratégia de URL local | [Parte III — Decisões](#parte-iii-decisões-de-arquitetura) |
| Evitar erros comuns | [Apêndice A — Anti-padrões](#apêndice-a-anti-padrões) |

---

## Índice

**Parte I — Fundação**
1. [Arquitetura padrão](#11-arquitetura-padrão)
2. [Checklist de onboarding (novo projeto)](#21-checklist-de-onboarding-novo-projeto)
3. [Convenções de nomenclatura](#31-convenções-de-nomenclatura)
4. [Camadas de dados](#41-camadas-de-dados)

**Parte II — Módulos implementáveis**
5. [Módulo: Meta tags e canonical](#51-módulo-meta-tags-e-canonical)
6. [Módulo: Sitemaps e arquivos SEO](#52-módulo-sitemaps-e-arquivos-seo)
7. [Módulo: SEO local](#53-módulo-seo-local)
8. [Módulo: Schema JSON-LD](#54-módulo-schema-json-ld)
9. [Módulo: Meta boxes por conteúdo](#55-módulo-meta-boxes-por-conteúdo)
10. [Módulo: Painel admin de configurações](#56-módulo-painel-admin-de-configurações)
11. [Módulo: Redirecionamentos](#57-módulo-redirecionamentos)
12. [Módulo: Tracking e analytics](#58-módulo-tracking-e-analytics)
13. [Módulo: Google Business Profile](#59-módulo-google-business-profile)

**Parte III — Decisões de arquitetura**
14. [Estratégias de URL local](#61-estratégias-de-url-local)
15. [Compatibilidade com plugins SEO](#62-compatibilidade-com-plugins-seo)
16. [Prioridades de hooks WordPress](#63-prioridades-de-hooks-wordpress)

**Parte IV — Guia de implementação para IA**
17. [Regras obrigatórias](#71-regras-obrigatórias)
18. [Onde implementar cada feature](#72-onde-implementar-cada-feature)
19. [Padrões de código](#73-padrões-de-código)
20. [Árvores de decisão](#74-árvores-de-decisão)

**Parte V — Qualidade**
21. [Checklist de testes SEO](#81-checklist-de-testes-seo)
22. [Ferramentas de validação](#82-ferramentas-de-validação)

**Apêndices**
- [A — Anti-padrões](#apêndice-a-anti-padrões)
- [B — Template de configuração por empresa](#apêndice-b-template-de-configuração-por-empresa)
- [C — Mapa de migração entre temas](#apêndice-c-mapa-de-migração-entre-temas)

---

# Parte I — Fundação

## 1.1 Arquitetura padrão

Todo tema com SEO nativo deve seguir **3 camadas desacopladas**. Nunca misturar configuração, lógica e output no mesmo arquivo sem necessidade.

```
┌─────────────────────────────────────────────────────────────┐
│  CAMADA 1 — CONFIGURAÇÃO                                    │
│  wp_options · post_meta · theme_mod · painel admin          │
│  Responsabilidade: armazenar dados, zero HTML               │
└──────────────────────────┬──────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────┐
│  CAMADA 2 — PROCESSAMENTO                                   │
│  includes/seo/*.php ou functions.php (organizado)            │
│  Filtros · rewrite rules · redirects · geradores XML        │
│  Responsabilidade: transformar dados, decidir URLs            │
└──────────────────────────┬──────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────┐
│  CAMADA 3 — OUTPUT                                          │
│  header.php · wp_head hooks · templates · JSON-LD           │
│  Responsabilidade: emitir HTML/meta/schema                  │
└─────────────────────────────────────────────────────────────┘
```

### Estrutura de arquivos recomendada (novo tema)

```
theme/
├── header.php                    # Meta tags (com guard de plugin)
├── functions.php                 # require dos módulos SEO
├── includes/
│   ├── seo/
│   │   ├── class-seo-head.php        # Meta, canonical, OG
│   │   ├── class-seo-sitemap.php     # Sitemap, robots, llms
│   │   ├── class-seo-schema.php      # JSON-LD centralizado
│   │   ├── class-seo-local.php       # Regiões, URLs locais
│   │   ├── class-seo-metaboxes.php   # Meta boxes editor
│   │   └── class-seo-settings.php    # Painel admin
│   └── redirects.php                 # Sistema de redirects
├── template-parts/
│   └── seo/
│       └── local-regions.php         # Bloco reutilizável de regiões
└── documento-seo.md                # Este arquivo (copiar para cada tema)
```

> **Boas práticas:** Evite concentrar todo o SEO em `functions.php` monolítico. Extraia para `includes/seo/` desde o início do projeto.

---

## 2.1 Checklist de onboarding (novo projeto)

Preencher **antes** de escrever código. Copie esta seção para cada cliente.

### Dados da empresa

| Campo | Valor do cliente | Usado em |
|-------|------------------|----------|
| Nome legal / marca | | Schema `name`, OG |
| Prefixo do tema | ex: `acme_` | Options, funções, meta keys |
| Text domain | ex: `acme-theme` | i18n |
| URL canônica do site | | Schema `@id`, sitemap |
| Telefone fixo (E.164) | +55... | Schema `telephone` |
| WhatsApp | | CTAs only — **não** usar como telephone |
| E-mail público | | Schema `email` |
| Endereço completo (NAP) | | Schema `PostalAddress` |
| Lat / Long | | Schema `geo` |
| URL Google Maps / GBP | | Schema `hasMap`, `sameAs` |
| Redes sociais | | Schema `sameAs` |
| Horário de funcionamento | | `openingHoursSpecification` |
| Áreas atendidas (cidades) | | `areaServed`, conteúdo on-page |

### Decisões de produto

| Decisão | Opções | Escolha |
|---------|--------|---------|
| Plugin SEO externo? | Yoast / Rank Math / AIOSEO / Nenhum | |
| Estratégia URL local — CPT principal | **A** On-page only / **B** URLs separadas / **C** Híbrido | |
| Estratégia URL local — blog | A / B / C | |
| Sitemap custom ou plugin? | Custom / Plugin / WP core | |
| llms.txt necessário? | Sim / Não | |
| Redirects no tema ou plugin? | Tema / Plugin | |
| Schema LocalBusiness | Tema / Plugin / Manual | |

### CPTs do site

| CPT | Slug archive | Template singular | SEO local? |
|-----|--------------|-------------------|------------|
| | | | |
| | | | |

### Páginas críticas

| Página | Slug | Prioridade sitemap |
|--------|------|-------------------|
| Home | `/` | 1.0 |
| | | |

---

## 3.1 Convenções de nomenclatura

Use um **prefixo único por tema** para evitar colisão entre plugins e options.

| Elemento | Padrão | Exemplo |
|----------|--------|---------|
| Option global | `{prefix}seo_description` | `acme_seo_description` |
| Post meta SEO | `_{prefix}meta_description` | `_acme_meta_description` |
| Post meta local | `_{prefix}local_seo_enabled` | `_acme_local_seo_enabled` |
| Função helper | `{prefix}_get_*()` | `acme_get_service_locations()` |
| Query var | `{prefix}_sitemap` | `acme_sitemap` |
| REST namespace | `{prefix}/v1` | `acme/v1` |
| Hook admin page | `{prefix}-settings` | `acme-settings` |
| Constante redirects | `{PREFIX}_REDIRECTS_OPTION` | `ACME_REDIRECTS_OPTION` |

### Regras de prefixo

1. Prefixo = slug curto da empresa ou do tema (3–8 chars, lowercase).
2. **Nunca** usar prefixo genérico (`theme_`, `seo_`) — colide com plugins.
3. Meta keys SEO sempre começam com `_` (hidden no admin).
4. Funções sempre com prefixo — nunca `get_locations()` solto.

---

## 4.1 Camadas de dados

### Options globais (`wp_options`) — template

```
{prefix}seo_description          # Meta description global / fallback
{prefix}seo_keywords            # Opcional (Google ignora, pode omitir)
{prefix}seo_image               # OG image padrão
{prefix}google_verify           # Search Console
{prefix}bing_verify             # Bing Webmaster
{prefix}favicon                 # URL
{prefix}favicon_id              # Attachment ID
{prefix}phone                   # Telefone fixo E.164 (schema)
{prefix}whatsapp_number         # CTAs (não schema telephone)
{prefix}contact_email
{prefix}address_street          # Preferir campos estruturados
{prefix}address_city
{prefix}address_state
{prefix}address_postal_code
{prefix}address_country         # Default: BR
{prefix}geo_latitude
{prefix}geo_longitude
{prefix}gbp_maps_url            # Google Maps / GBP
{prefix}gbp_profile_url           # g.page/...
{prefix}social_*                  # Redes sociais
{prefix}gtm_id
{prefix}ga_id
{prefix}custom_head_code
{prefix}custom_body_code
{prefix}seo_rules_version        # Controle de flush rewrite
theme_redirects                   # Pode ser compartilhado ou {prefix}_redirects
```

### Post meta — template

```
_{prefix}seo_title               # Override <title>
_{prefix}meta_description        # Meta description por post
_{prefix}local_seo_enabled       # Ativa bloco de regiões
_{prefix}local_seo_locations      # Textarea: Cidade | Bairros
_{prefix}local_seo_description    # Texto de apoio local
_{prefix}faq                      # Array FAQ (opcional, gera FAQPage schema)
```

### Formato de regiões (`local_seo_locations`)

```
São Paulo | Pinheiros, Lapa, Vila Madalena
Campinas | Cambuí, Centro
Santo André | Centro, Campestre
```

Parser padrão:

```php
function {prefix}_parse_locations( $raw ) {
    $locations = array();
    foreach ( preg_split( '/\r\n|\r|\n/', trim( $raw ) ) as $line ) {
        $line = trim( $line );
        if ( '' === $line ) continue;
        $parts = array_map( 'trim', explode( '|', $line, 2 ) );
        $city  = sanitize_text_field( $parts[0] );
        if ( '' === $city ) continue;
        $slug  = sanitize_title( $city );
        $locations[ $slug ] = array(
            'name'          => $city,
            'neighborhoods' => isset( $parts[1] ) ? sanitize_text_field( $parts[1] ) : '',
        );
    }
    return $locations;
}
```

---

# Parte II — Módulos implementáveis

Cada módulo é **independente**. Implemente na ordem sugerida para novo tema.

| Ordem | Módulo | Dependências |
|-------|--------|--------------|
| 1 | Meta tags e canonical | Options básicas |
| 2 | Meta boxes | — |
| 3 | Painel admin | Options |
| 4 | Sitemaps | CPTs registrados |
| 5 | SEO local | Meta boxes, decisão URL |
| 6 | Schema JSON-LD | Options NAP, SEO local |
| 7 | Redirects | — |
| 8 | Tracking | Painel admin |
| 9 | Google Business Profile | Schema, options geo |

---

## 5.1 Módulo: Meta tags e canonical

### Responsabilidade

Emitir `<title>`, `<meta name="description">`, `<link rel="canonical">`, Open Graph e Twitter Card.

### Requisitos

| Requisito | Implementação |
|-----------|---------------|
| Guard de plugin SEO | Não emitir se Yoast/Rank Math/AIOSEO ativo |
| Canonical único | Uma tag por página, sempre URL absoluta |
| Description override | Post meta > excerpt > global |
| OG image fallback | Featured > option global > asset default |
| Remover canonical WP core | `remove_action('wp_head', 'rel_canonical')` |

### Guard padrão

```php
function {prefix}_has_seo_plugin() {
    return function_exists( 'wpseo_frontend_output' )
        || function_exists( 'rank_math' )
        || function_exists( 'aioseo_init' );
}
```

### Lógica de canonical

```php
if ( is_front_page() ) {
    $canonical = home_url( '/' );
} elseif ( is_singular() ) {
    $canonical = get_permalink(); // Ver decisão URL local — Parte III
} else {
    global $wp;
    $canonical = ! empty( $wp->request )
        ? trailingslashit( home_url( '/' . $wp->request ) )
        : home_url( '/' );
}
```

### Override de título

```php
add_filter( 'pre_get_document_title', function( $title ) {
    if ( is_singular() ) {
        $custom = get_post_meta( get_the_ID(), '_{prefix}seo_title', true );
        if ( $custom ) return $custom;
    }
    return $title;
} );
```

### og:type dinâmico

| Contexto | og:type |
|----------|---------|
| Front page | `website` |
| Post singular | `article` |
| Página / CPT | `website` |

### ⚠️ Usar `$final_desc` em OG e Twitter

Meta description customizada deve ser a **mesma** em `<meta>`, `og:description` e `twitter:description`.

---

## 5.2 Módulo: Sitemaps e arquivos SEO

### Arquivos a servir

| URL | Content-Type | Função |
|-----|--------------|--------|
| `/sitemap.xml` | application/xml | Índice |
| `/sitemap-{tipo}.xml` | application/xml | URLs por tipo |
| `/robots.txt` | text/plain | Crawl rules |
| `/llms.txt` | text/plain | Índice para LLMs (opcional) |

### Desabilitar sitemap WP core

```php
add_filter( 'wp_sitemaps_enabled', '__return_false' );
```

### Duplo mecanismo de entrega (recomendado)

1. **Rewrite rules** em `init`
2. **Fallback via `do_parse_request`** — detecta path e serve sem depender de rewrite

Isso garante sitemap funcional mesmo com permalinks quebrados.

### Versionamento de rewrite

```php
$version = '1';
if ( get_option( '{prefix}seo_rules_version' ) !== $version ) {
    flush_rewrite_rules( false );
    update_option( '{prefix}seo_rules_version', $version );
}
```

Incrementar `$version` a cada mudança de rewrite rule.

### Estrutura do sitemap index

Incluir apenas CPTs **public** e **indexáveis**:

```php
$maps = array( 'page', 'post' ); // + CPTs do cliente
foreach ( $custom_post_types as $cpt ) {
    if ( is_post_type_viewable( $cpt ) ) $maps[] = $cpt;
}
$maps[] = 'category'; // taxonomias relevantes
```

### Regra de ouro — URLs no sitemap

| Tipo de URL | Incluir no sitemap? |
|-------------|-------------------|
| Canonical de post/CPT | ✅ Sempre |
| URL local `/slug/cidade/` | ⚠️ Só se estratégia B (ver Parte III) |
| URL legada redirect 301 | ❌ Nunca |
| Paginação `/page/2/` | ❌ Geralmente não |
| Feeds, preview, admin | ❌ Nunca |
| noindex pages | ❌ Nunca |

### Prioridades sugeridas

| Página | priority | changefreq |
|--------|----------|------------|
| Home | 1.0 | daily |
| CPT principal (serviços/produtos) | 0.9 | weekly |
| Páginas institucionais | 0.8 | monthly |
| Blog posts | 0.7 | weekly |
| Taxonomias | 0.5 | weekly |

### URLs dinâmicas (CDN/proxy)

Sempre resolver scheme/host corretamente em sitemaps:

```php
function {prefix}_get_dynamic_url( $path ) {
    $scheme = is_ssl() ? 'https' : 'http';
    // + suporte X-Forwarded-Proto para proxy
    return $scheme . '://' . $_SERVER['HTTP_HOST'] . $path;
}
```

### robots.txt mínimo

```
User-agent: *
Allow: /
Disallow: /wp-admin/
Disallow: /wp-includes/

Sitemap: https://dominio.com/sitemap.xml
```

### llms.txt (opcional)

Markdown com links principais para crawlers de IA. Usar **apenas URLs canônicas**. Incluir: home, serviços, blog, contato, sitemap.

### Admin: botão flush sitemaps

REST endpoint: `POST /wp-json/{prefix}/v1/flush-sitemaps` → `flush_rewrite_rules( false )`

---

## 5.3 Módulo: SEO local

### Objetivo

Reforçar relevância geográfica **sem** quebrar arquitetura de URLs ou duplicar conteúdo indexável.

### Três estratégias (escolher por CPT)

Ver [Parte III — Estratégias de URL local](#61-estratégias-de-url-local).

### Conteúdo on-page (estratégia A — recomendada para CPT principal)

Template part reutilizável `template-parts/seo/local-regions.php`:

```php
<?php
/**
 * @var array $locations  Resultado de {prefix}_get_locations( $post_id )
 * @var string $post_title
 * @var string $support_text  Meta _{prefix}local_seo_description
 */
if ( empty( $locations ) ) return;
?>
<section class="local-regions" aria-label="<?php esc_attr_e( 'Regiões atendidas', '{textdomain}' ); ?>">
    <h2><?php esc_html_e( 'Regiões que Atendemos', '{textdomain}' ); ?></h2>
    <?php foreach ( $locations as $location ) : ?>
        <article>
            <h3><?php echo esc_html( $post_title . ' em ' . $location['name'] ); ?></h3>
            <?php if ( ! empty( $location['neighborhoods'] ) ) : ?>
                <p><?php echo esc_html( $location['neighborhoods'] ); ?></p>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
    <?php if ( $support_text ) : ?>
        <div class="local-support"><?php echo nl2br( esc_html( $support_text ) ); ?></div>
    <?php endif; ?>
</section>
```

### Meta box admin (padrão)

| Campo | Tipo | Descrição |
|-------|------|-----------|
| Ativar SEO local | checkbox | `_…_local_seo_enabled` |
| Regiões | textarea | Formato `Cidade \| Bairros` |
| Texto de apoio | textarea | Parágrafo complementar |

**Copy obrigatório no admin:** explicar se gera URLs ou só conteúdo on-page.

### Redirect de URLs legadas

Se o projeto **migrou** de estratégia B → A, manter rewrite + redirect 301:

```php
add_action( 'template_redirect', function() {
    $city = get_query_var( '{prefix}_service_city' );
    if ( ! $city || ! is_singular( '{cpt}' ) ) return;
    wp_safe_redirect( get_permalink(), 301 );
    exit;
}, 5 );
```

Prioridade **5** — após redirects admin (prioridade 1).

---

## 5.4 Módulo: Schema JSON-LD

### Princípio: um schema, uma fonte de verdade

| ❌ Não fazer | ✅ Fazer |
|-------------|---------|
| Dois LocalBusiness no header | Um LocalBusiness via função central |
| Hardcodar endereço no template | Ler de `{prefix}_get_local_business_schema()` |
| Emitir schema com plugin SEO ativo | Guard `{prefix}_has_seo_plugin()` |
| telephone = WhatsApp | Campo phone separado, formato E.164 |

### Schemas por contexto

| Página | @type | Onde emitir |
|--------|-------|-------------|
| Global | LocalBusiness + Organization | `wp_head` hook, priority 5 |
| Global | WebSite + SearchAction | `wp_head` hook |
| Home com FAQ | FAQPage | `wp_head` se FAQ ativo |
| CPT serviço/produto | Service + provider → LocalBusiness | `single-{cpt}.php` ou hook |
| Blog post | Article | `single.php` ou hook |
| FAQ por post | FAQPage | Template do CPT |
| Breadcrumbs | BreadcrumbList | Junto com breadcrumbs HTML |

### Função central (implementar em todo tema novo)

```php
function {prefix}_get_local_business_schema() {
    $home = home_url( '/' );
    return array(
        '@context' => 'https://schema.org',
        '@type'    => 'LocalBusiness',
        '@id'      => $home . '#localbusiness',
        'name'     => get_option( '{prefix}business_name', get_bloginfo( 'name' ) ),
        'url'      => $home,
        'telephone'=> get_option( '{prefix}phone', '' ),
        'email'    => get_option( '{prefix}contact_email', '' ),
        'address'  => array(
            '@type'           => 'PostalAddress',
            'streetAddress'   => get_option( '{prefix}address_street', '' ),
            'addressLocality' => get_option( '{prefix}address_city', '' ),
            'addressRegion'   => get_option( '{prefix}address_state', '' ),
            'postalCode'      => get_option( '{prefix}address_postal_code', '' ),
            'addressCountry'  => get_option( '{prefix}address_country', 'BR' ),
        ),
        'geo' => array(
            '@type'     => 'GeoCoordinates',
            'latitude'  => get_option( '{prefix}geo_latitude', '' ),
            'longitude' => get_option( '{prefix}geo_longitude', '' ),
        ),
        'hasMap'  => get_option( '{prefix}gbp_maps_url', '' ),
        'sameAs'  => {prefix}_get_social_urls(),
        'areaServed' => {prefix}_get_area_served_schema(),
        'openingHoursSpecification' => {prefix}_get_opening_hours_schema(),
    );
}

function {prefix}_output_local_business_schema() {
    if ( {prefix}_has_seo_plugin() ) return;
    $schema = {prefix}_get_local_business_schema();
    echo '<script type="application/ld+json">';
    echo wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
    echo '</script>' . "\n";
}
add_action( 'wp_head', '{prefix}_output_local_business_schema', 5 );
```

### Service schema (CPT principal)

```php
function {prefix}_get_service_schema( $post_id ) {
    $locations = {prefix}_get_locations( $post_id );
    $areas = array_map( fn( $l ) => array(
        '@type' => 'City',
        'name'  => $l['name'],
    ), $locations );

    return array(
        '@context'    => 'https://schema.org',
        '@type'       => 'Service',
        'name'        => get_the_title( $post_id ),
        'description' => get_the_excerpt( $post_id ),
        'url'         => get_permalink( $post_id ),
        'provider'    => array( '@id' => home_url( '/#localbusiness' ) ),
        'areaServed'  => $areas,
    );
}
```

### AggregateRating — só emitir com dados reais

```php
if ( $rating_count > 0 && $rating_value > 0 ) {
    $schema['aggregateRating'] = array( /* ... */ );
}
```

---

## 5.5 Módulo: Meta boxes por conteúdo

### Meta box SEO universal

**Post types:** todos os public/indexáveis do cliente.

| Campo | Limite recomendado |
|-------|-------------------|
| Título SEO | 60 chars (aviso visual no admin) |
| Meta description | 160 chars |

Incluir **preview SERP** no admin (título + URL + description simulados).

### Nonce e save

```php
add_action( 'save_post', function( $post_id ) {
    if ( ! isset( $_POST['{prefix}_seo_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['{prefix}_seo_nonce'], '{prefix}_save_seo' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    update_post_meta( $post_id, '_{prefix}seo_title',
        sanitize_text_field( wp_unslash( $_POST['{prefix}_seo_title'] ?? '' ) ) );
    update_post_meta( $post_id, '_{prefix}meta_description',
        sanitize_text_field( wp_unslash( $_POST['{prefix}_meta_description'] ?? '' ) ) );
} );
```

---

## 5.6 Módulo: Painel admin de configurações

### Estrutura de abas recomendada

| Aba | Conteúdo |
|-----|----------|
| Geral | NAP, telefone, WhatsApp, e-mail |
| Google Business | Endereço estruturado, geo, Maps URL, GBP URL, horários |
| SEO | Description global, OG image, favicon, verificação Google/Bing |
| Redirecionamentos | CRUD 301/302 |
| Analytics | GTM, GA4, pixels custom |
| Performance | Cache (se aplicável) |

### Persistência via REST (padrão recomendado)

```php
register_rest_route( '{prefix}/v1', '/settings', array(
    'methods'             => 'POST',
    'callback'            => '{prefix}_save_settings_rest',
    'permission_callback' => fn() => current_user_can( 'manage_options' ),
) );
```

Sanitizar por tipo de campo:

| Tipo | Sanitizer |
|------|-----------|
| Texto | `sanitize_text_field` |
| URL | `esc_url_raw` |
| E-mail | `sanitize_email` |
| HTML/tracking | `wp_kses_post` ou raw se `unfiltered_html` |
| Attachment ID | `absint` |

---

## 5.7 Módulo: Redirecionamentos

### Quando usar redirects no tema vs plugin

| Cenário | Recomendação |
|---------|--------------|
| Migração de URLs antigas | Tema ou Redirection plugin |
| Redirects editáveis pelo cliente | Tema com UI admin |
| Centenas de redirects | Plugin especializado |

### Estrutura de item

```php
array(
    'old_url' => '/url-antiga',
    'new_url' => '/url-nova',
    'type'    => 301, // ou 302
    'active'  => true,
)
```

### Prioridade de execução

```
template_redirect:1  → redirects admin
template_redirect:5  → redirects automáticos (URL local legada)
template_redirect:10 → 404 handler
```

### Paths a ignorar

`/wp-admin`, `/robots.txt`, `/llms.txt`, `/sitemap*.xml`, REST, AJAX, cron

---

## 5.8 Módulo: Tracking e analytics

### Guard

GTM e GA4 nativos: **desligar** se plugin SEO ativo (evita duplicação com GA integrado).

Códigos custom head/body: **sempre** respeitar capability `unfiltered_html`.

### Hooks

| Hook | Prioridade | Conteúdo |
|------|------------|----------|
| `wp_head` | 1 | GTM script |
| `wp_head` | 2 | GA4 gtag |
| `wp_head` | 99 | Pixels custom |
| `wp_body_open` | 0 | GTM noscript |
| `wp_body_open` | default | Body pixels |

---

## 5.9 Módulo: Google Business Profile

### O que o tema pode fazer (sem API)

| Ação | Implementação |
|------|---------------|
| NAP idêntico ao GBP | Options estruturadas + schema |
| `hasMap` → Maps URL | Option `{prefix}gbp_maps_url` |
| `sameAs` → perfil GBP | Option `{prefix}gbp_profile_url` |
| `areaServed` | Agregar cidades dos CPTs |
| Horários | Repeater no admin → `openingHoursSpecification` |
| Link "Ver no Google" | Footer / contato |

### O que requer API ou plugin

- Sync de avaliações
- Posts do GBP no site
- Q&A do GBP
- Alteração de horários bidirecional

### Checklist NAP (Name, Address, Phone)

Antes de publicar qualquer tema:

- [ ] Nome no schema = nome no GBP
- [ ] Endereço no schema = endereço no GBP (mesmo formato)
- [ ] Telefone no schema = telefone fixo GBP (não WhatsApp)
- [ ] URL do site no GBP = URL canônica do WordPress
- [ ] Áreas atendidas no GBP ≈ cidades no admin do tema

---

# Parte III — Decisões de arquitetura

## 6.1 Estratégias de URL local

### Estratégia A — On-page only (recomendada para CPT principal)

```
/servicos/fachada-acm/          ← única URL indexável
/servicos/fachada-acm/sp/        ← 301 → canonical (se legado existir)
```

| Aspecto | Comportamento |
|---------|---------------|
| Sitemap | Só canonical |
| Canonical | `get_permalink()` |
| Conteúdo local | Bloco "Regiões que Atendemos" na página |
| Risco SEO | ✅ Baixo — zero duplicate content |
| Uso ideal | Serviços, produtos, landing pages principais |

### Estratégia B — URLs locais separadas

```
/blog/guia-acm/                 ← canonical base
/blog/guia-acm/campinas/        ← landing local indexável
```

| Aspecto | Comportamento |
|---------|---------------|
| Sitemap | Base + cada cidade |
| Canonical | ⚠️ Decidir: base ou local (deve ser consistente) |
| Rewrite | `{slug}/{city}/` |
| Risco SEO | ⚠️ Médio — thin content se mal implementado |
| Uso ideal | Blog com conteúdo local significativamente diferente |

### Estratégia C — Híbrido

Combina estratégias por CPT quando o site tem necessidades diferentes:

| CPT | Estratégia | Exemplo de uso |
|-----|------------|----------------|
| CPT principal (serviços/produtos) | **A** — on-page only | Evita URLs duplicadas no Search Console |
| Blog / páginas institucionais | **B** — URLs locais | Conteúdo editorial por região |

> **Para novos temas:** documentar explicitamente no onboarding. Evitar híbrido sem necessidade — aumenta complexidade de manutenção.

### Árvore de decisão

```
Precisa rankear "serviço + cidade" como URL separada?
├─ NÃO → Estratégia A (on-page + areaServed schema)
└─ SIM
      ├─ Conteúdo único por cidade? → Estratégia B
      └─ Só mencionar cidades? → Estratégia A (não crie URLs)
```

---

## 6.2 Compatibilidade com plugins SEO

### Matriz universal

| Feature do tema | Plugin ativo |
|-----------------|--------------|
| Meta/canonical/OG no header | ❌ Desligar |
| GTM/GA4 nativos | ❌ Desligar |
| Sitemap custom `/sitemap.xml` | ✅ Manter (independente) |
| Redirects nativos | ✅ Manter |
| JSON-LD global | ❌ Desligar |
| JSON-LD em templates | ❌ Desligar |
| Meta boxes (salvar dados) | ✅ Manter (plugin pode ler) |
| llms.txt | ✅ Manter |

### Função guard (obrigatória em todo tema)

```php
function {prefix}_has_seo_plugin() {
    return function_exists( 'wpseo_frontend_output' )
        || function_exists( 'rank_math' )
        || function_exists( 'aioseo_init' );
}
```

---

## 6.3 Prioridades de hooks WordPress

| Hook | Prioridade | Responsável |
|------|------------|-------------|
| `do_parse_request` | 0 | Servir sitemap/robots/llms |
| `wp_head` | 1 | GTM |
| `wp_head` | 1 | WebSite schema |
| `wp_head` | 2 | GA4 |
| `wp_head` | 5 | LocalBusiness, FAQPage home |
| `wp_head` | 6+ | Service/Article schema |
| `wp_head` | 99 | Custom head code |
| `template_redirect` | -999 | Fallback sitemap |
| `template_redirect` | 1 | Redirects admin |
| `template_redirect` | 5 | Redirect URL local legada |
| `wp_body_open` | 0 | GTM noscript |

---

# Parte IV — Guia de implementação para IA

## 7.1 Regras obrigatórias

1. **Definir prefixo** do tema antes de qualquer código (seção 3.1).
2. **Uma canonical por página** — nunca duplicar `<link rel="canonical">`.
3. **Um LocalBusiness por site** — nunca dois blocos JSON-LD conflitantes.
4. **NAP do schema = NAP do footer = NAP do GBP** — sem hardcode.
5. **telephone ≠ WhatsApp** — campos separados.
6. **Guard de plugin** em todo meta tag e JSON-LD global.
7. **Sitemap:** usar URLs dinâmicas com scheme/host corretos.
8. **Nunca** incluir URL com redirect 301 no sitemap.
9. **Escapar output:** `esc_url()`, `esc_attr()`, `esc_html()`.
10. **Incrementar `{prefix}seo_rules_version`** ao alterar rewrite rules.
11. **Documentar** meta keys e decisões de URL neste arquivo (seção onboarding).
12. **Preferir estratégia A** para CPT principal salvo requisito explícito contrário.

---

## 7.2 Onde implementar cada feature

| Feature | Arquivo alvo (tema novo) |
|---------|--------------------------|
| Meta tags globais | `includes/seo/class-seo-head.php` |
| Canonical override local | Filtro ou `class-seo-head.php` |
| Sitemap XML | `includes/seo/class-seo-sitemap.php` |
| SEO local parser | `includes/seo/class-seo-local.php` |
| Bloco regiões | `template-parts/seo/local-regions.php` |
| Schema central | `includes/seo/class-seo-schema.php` |
| Meta boxes | `includes/seo/class-seo-metaboxes.php` |
| Painel admin | `includes/seo/class-seo-settings.php` |
| Redirects | `includes/redirects.php` |
| Tracking | `includes/seo/class-seo-tracking.php` ou functions |

---

## 7.3 Padrões de código

### Novo campo no painel admin

```php
// 1. Option key: {prefix}campo
// 2. Adicionar ao array $settings na render page
// 3. UI: x-model="settings.{prefix}campo" (Alpine) ou settings API
// 4. REST save com sanitize adequado
// 5. Consumir: get_option('{prefix}campo', 'default')
// 6. Documentar no Apêndice B deste arquivo
```

### Novo post meta

```php
// 1. Meta key: _{prefix}campo
// 2. Meta box com nonce
// 3. save_post com capability check
// 4. Ler em head filter ou template
```

### Novo JSON-LD

```php
function {prefix}_output_{type}_schema() {
    if ( {prefix}_has_seo_plugin() ) return;
    if ( ! is_singular( '{cpt}' ) ) return;
    // build + wp_json_encode + echo script
}
add_action( 'wp_head', '{prefix}_output_{type}_schema', 6 );
```

---

## 7.4 Árvores de decisão

### Canonical em URL local (estratégia B)

```
URL local ativa (/post/cidade/)?
├─ Canonical = URL local
│     → Sitemap inclui URL local
│     → Conteúdo deve ser substancialmente diferente
│
└─ Canonical = URL base (consolidação)
      → Sitemap NÃO inclui URL local (ou redirect 301)
      → Conteúdo local = complemento on-page na base
```

### Emitir schema?

```
Plugin SEO ativo?
├─ SIM → Não emitir schema duplicável pelo tema
└─ NÃO
      ├─ Dados NAP completos no admin?
      │     ├─ SIM → Emitir LocalBusiness
      │     └─ NÃO → Emitir Organization mínimo ou nada
      └─ CPT tem FAQ preenchido? → Emitir FAQPage
```

---

# Parte V — Qualidade

## 8.1 Checklist de testes SEO

### Infraestrutura

- [ ] `/sitemap.xml` → 200, XML válido
- [ ] Sub-sitemaps listados existem e retornam 200
- [ ] `/robots.txt` → 200, aponta sitemap correto
- [ ] `/llms.txt` → 200 (se implementado)
- [ ] Permalinks flush após deploy (`{prefix}seo_rules_version`)

### Meta tags

- [ ] Uma `<link rel="canonical">` por página
- [ ] Canonical = URL esperada (sem parâmetros, HTTPS)
- [ ] Meta description preenchida em posts principais
- [ ] OG image resolve (200)
- [ ] Com Yoast: tema não duplica meta tags

### SEO local

- [ ] CPT principal: regiões visíveis on-page (estratégia A)
- [ ] URLs legadas com cidade → 301 (se aplicável)
- [ ] Sitemap sem URLs redirect 301
- [ ] NAP footer = NAP schema

### Schema

- [ ] Um único LocalBusiness no source
- [ ] Rich Results Test sem erros críticos
- [ ] AggregateRating só com reviewCount > 0
- [ ] Service schema em CPT principal (se implementado)

### Redirects

- [ ] Redirects admin funcionam (301/302)
- [ ] Redirects não capturam sitemap/robots
- [ ] Sem loop de redirect

---

## 8.2 Ferramentas de validação

| Ferramenta | URL | Uso |
|------------|-----|-----|
| Google Search Console | search.google.com/search-console | Sitemaps, indexação |
| Rich Results Test | search.google.com/test/rich-results | JSON-LD |
| Schema Validator | validator.schema.org | Schema syntax |
| Screaming Frog | screamingfrog.co.uk | Crawl canonicals/redirects |
| PageSpeed Insights | pagespeed.web.dev | Core Web Vitals |

---

# Apêndice A — Anti-padrões

> Erros comuns em implementações de SEO nativo. **Não repetir** em novos projetos.

| # | Anti-padrão | Correção |
|---|-------------|----------|
| 1 | Dois blocos LocalBusiness conflitantes no header | Um schema via função central |
| 2 | Endereço/coords hardcoded ignorando admin | Tudo via options |
| 3 | `telephone` = número WhatsApp | Campo phone separado E.164 |
| 4 | og:description ≠ meta description custom | Usar mesma variável `$final_desc` |
| 5 | Schema JSON-LD sem guard de plugin | `{prefix}_has_seo_plugin()` em tudo |
| 6 | URLs locais no sitemap + canonical base | Escolher estratégia e ser consistente |
| 7 | SEO em functions.php monolítico | Extrair `includes/seo/` |
| 8 | Endereço diferente em templates vs options | Uma fonte de verdade |
| 9 | AggregateRating com count 0 | Condicionar emissão |
| 10 | meta keywords (Google ignora) | Omitir em temas novos |
| 11 | Código legado após mudança de estratégia | Remover rewrite/helpers mortos |
| 12 | og:type sempre `website` | `article` em posts |

---

# Apêndice B — Template de configuração por empresa

Copie e preencha para cada novo cliente.

```yaml
projeto:
  nome: ""
  prefixo_tema: ""          # ex: acme_
  text_domain: ""
  url_producao: ""

seo:
  plugin_externo: null      # yoast | rankmath | aioseo | null
  sitemap: custom           # custom | plugin | wp_core
  llms_txt: true
  estrategia_url_local:
    cpt_principal: on_page  # on_page | separate_urls
    blog: separate_urls     # on_page | separate_urls

google_business:
  nome: ""
  telefone: ""              # E.164 fixo
  whatsapp: ""              # só CTAs
  endereco:
    rua: ""
    cidade: ""
    estado: ""
    cep: ""
    pais: "BR"
  geo:
    lat: ""
    lng: ""
  maps_url: ""
  profile_url: ""           # g.page/...
  horarios:
    - dias: [Mon, Tue, Wed, Thu, Fri]
      abre: "08:00"
      fecha: "18:00"

cpts:
  - name: ""
    slug: ""
    seo_local: false
    schema_type: Service    # Service | Product | Article

redes_sociais:
  instagram: ""
  facebook: ""
  linkedin: ""

tracking:
  gtm_id: ""
  ga4_id: ""
```

---

# Apêndice C — Mapa de migração entre temas

Ao portar SEO de um tema existente para outro:

| Origem | Destino | Ação |
|--------|---------|------|
| `{prefix_antigo}_` | `{prefix_novo}_` | Find/replace + revisar colisões |
| `functions.php` blocos SEO | `includes/seo/*.php` | Extrair classes |
| `_{prefix_antigo}_*` meta | `_{prefix_novo}_*` | Script migração DB ou legacy reader |
| `{prefix_antigo}-settings` | `{prefix_novo}-settings` | Copiar UI, trocar namespace REST |
| `theme_redirects` option | `{prefix}_redirects` ou manter | Migração opcional |
| Rewrite rules | Re-registrar com novo prefix | Incrementar seo_rules_version |
| LocalBusiness no header | `class-seo-schema.php` | Unificar blocos |

### Script de migração meta (exemplo)

```php
// Executar uma vez via WP-CLI ou admin tool
$map = array(
    '_acme_seo_title'        => '_nova_seo_title',
    '_acme_meta_description' => '_nova_meta_description',
    // ...
);
foreach ( get_posts( array( 'post_type' => 'any', 'posts_per_page' => -1 ) ) as $post ) {
    foreach ( $map as $old => $new ) {
        $val = get_post_meta( $post->ID, $old, true );
        if ( $val ) update_post_meta( $post->ID, $new, $val );
    }
}
```

---

*Blueprint SEO para Temas WordPress — versão 2.0. Mantenha este arquivo em cada tema e registre as decisões do projeto na seção de onboarding e no Apêndice B.*
