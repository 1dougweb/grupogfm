<?php
/**
 * Sistema nativo de redirecionamentos SEO — tema AFIRMA.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'AFIRMA_REDIRECTS_OPTION', 'theme_redirects' );
define( 'AFIRMA_REDIRECTS_LOG_KEY', 'theme_redirects_log' );
define( 'AFIRMA_REDIRECTS_LOG_MAX', 20 );
define( 'AFIRMA_REDIRECTS_LOG_TTL', 7 * DAY_IN_SECONDS );

/**
 * @return array<int, array{old_url:string,new_url:string,type:int,active:bool}>
 */
function afirma_redirects_get_all() {
    $items = get_option( AFIRMA_REDIRECTS_OPTION, array() );
    return is_array( $items ) ? $items : array();
}

function afirma_redirects_normalize_path( $path ) {
    if ( ! is_string( $path ) ) {
        return '';
    }

    $path = trim( $path );
    if ( '' === $path ) {
        return '';
    }

    // Remove query string e fragmento se vierem na string.
    $parsed = wp_parse_url( $path );
    if ( false !== $parsed && isset( $parsed['path'] ) ) {
        $path = $parsed['path'];
    } elseif ( false === strpos( $path, '://' ) && false !== strpos( $path, '?' ) ) {
        $path = strtok( $path, '?' );
    }

    $path = '/' . ltrim( (string) $path, '/' );
    $path = untrailingslashit( $path );

    return '' === $path ? '/' : $path;
}

/**
 * @param array<string, mixed> $item
 * @return array{old_url:string,new_url:string,type:int,active:bool}|null
 */
function afirma_redirects_sanitize_item( $item ) {
    if ( ! is_array( $item ) ) {
        return null;
    }

    $old_url = afirma_redirects_normalize_path( isset( $item['old_url'] ) ? (string) $item['old_url'] : '' );
    $new_url = afirma_redirects_normalize_path( isset( $item['new_url'] ) ? (string) $item['new_url'] : '' );

    if ( '' === $old_url || '/' === $old_url ) {
        return null;
    }

    if ( '' === $new_url ) {
        return null;
    }

    $type = isset( $item['type'] ) ? (int) $item['type'] : 301;
    if ( ! in_array( $type, array( 301, 302 ), true ) ) {
        $type = 301;
    }

    $active = ! empty( $item['active'] );

    return array(
        'old_url' => sanitize_text_field( $old_url ),
        'new_url' => sanitize_text_field( $new_url ),
        'type'    => $type,
        'active'  => $active,
    );
}

/**
 * @param array<int, array<string, mixed>> $items
 * @return array{errors: string[], warnings: string[], items: array}
 */
function afirma_redirects_validate( $items ) {
    $errors   = array();
    $warnings = array();
    $clean    = array();
    $seen     = array();

    if ( ! is_array( $items ) ) {
        return array(
            'errors'   => array( __( 'Formato de dados inválido.', 'grupoafirma' ) ),
            'warnings' => array(),
            'items'    => array(),
        );
    }

    foreach ( $items as $index => $item ) {
        $row = afirma_redirects_sanitize_item( $item );
        if ( null === $row ) {
            continue;
        }

        $line = $index + 1;

        if ( 0 !== strpos( $row['old_url'], '/' ) ) {
            $errors[] = sprintf(
                /* translators: %d: row number */
                __( 'Linha %d: URL antiga deve começar com /.', 'grupoafirma' ),
                $line
            );
            continue;
        }

        if ( 0 !== strpos( $row['new_url'], '/' ) ) {
            $errors[] = sprintf(
                __( 'Linha %d: URL nova deve começar com /.', 'grupoafirma' ),
                $line
            );
            continue;
        }

        if ( $row['old_url'] === $row['new_url'] ) {
            $errors[] = sprintf(
                __( 'Linha %d: URL antiga e nova não podem ser iguais.', 'grupoafirma' ),
                $line
            );
            continue;
        }

        $key = $row['old_url'];
        if ( isset( $seen[ $key ] ) ) {
            $warnings[] = sprintf(
                __( 'URL antiga duplicada: %s', 'grupoafirma' ),
                $row['old_url']
            );
        }
        $seen[ $key ] = true;

        $clean[] = $row;
    }

    return array(
        'errors'   => $errors,
        'warnings' => $warnings,
        'items'    => $clean,
    );
}

/**
 * @param array<int, array<string, mixed>> $items
 * @return array{success:bool, message:string, warnings:string[], active_count:int}
 */
function afirma_redirects_save( $items ) {
    $result = afirma_redirects_validate( $items );

    if ( ! empty( $result['errors'] ) ) {
        return array(
            'success'      => false,
            'message'      => implode( ' ', $result['errors'] ),
            'warnings'     => $result['warnings'],
            'active_count' => 0,
        );
    }

    update_option( AFIRMA_REDIRECTS_OPTION, $result['items'], false );

    $active_count = 0;
    foreach ( $result['items'] as $item ) {
        if ( ! empty( $item['active'] ) ) {
            $active_count++;
        }
    }

    $message = __( 'Redirecionamentos salvos com sucesso!', 'grupoafirma' );
    if ( ! empty( $result['warnings'] ) ) {
        $message .= ' ' . __( 'Atenção: há URLs antigas duplicadas.', 'grupoafirma' );
    }

    return array(
        'success'      => true,
        'message'      => $message,
        'warnings'     => $result['warnings'],
        'active_count' => $active_count,
    );
}

function afirma_redirects_resolve_url( $path ) {
    $path = afirma_redirects_normalize_path( $path );
    if ( '' === $path || '/' === $path ) {
        return home_url( '/' );
    }

    if ( function_exists( 'afirma_get_dynamic_url' ) ) {
        return afirma_get_dynamic_url( $path );
    }

    return home_url( $path );
}

/**
 * Mapa old_url => item (apenas ativos).
 *
 * @return array<string, array{old_url:string,new_url:string,type:int,active:bool}>
 */
function afirma_redirects_get_active_map() {
    $map   = array();
    $items = afirma_redirects_get_all();

    foreach ( $items as $item ) {
        if ( empty( $item['active'] ) || empty( $item['old_url'] ) ) {
            continue;
        }
        $key = afirma_redirects_normalize_path( $item['old_url'] );
        if ( '' !== $key ) {
            $map[ $key ] = $item;
        }
    }

    return $map;
}

function afirma_redirects_get_current_path() {
    $uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
    $uri = strtok( $uri, '?' );
    return afirma_redirects_normalize_path( $uri ?: '/' );
}

function afirma_redirects_should_skip_request() {
    if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
        return true;
    }

    if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
        return true;
    }

    $path = afirma_redirects_get_current_path();
    $skip = array(
        '/wp-admin',
        '/wp-login.php',
        '/robots.txt',
        '/llms.txt',
        '/sitemap.xml',
    );

    foreach ( $skip as $prefix ) {
        if ( $path === $prefix || 0 === strpos( $path, $prefix ) ) {
            return true;
        }
    }

    if ( preg_match( '#^/sitemap-[a-z0-9-]+\.xml$#', $path ) ) {
        return true;
    }

    return false;
}

/**
 * @return array<int, array{old_url:string,new_url:string,type:int,at:string}>
 */
function afirma_redirects_get_log() {
    $log = get_transient( AFIRMA_REDIRECTS_LOG_KEY );
    return is_array( $log ) ? $log : array();
}

function afirma_redirects_log_hit( $old_url, $new_url, $type ) {
    $log = afirma_redirects_get_log();

    array_unshift(
        $log,
        array(
            'old_url' => $old_url,
            'new_url' => $new_url,
            'type'    => (int) $type,
            'at'      => gmdate( 'Y-m-d H:i:s' ),
        )
    );

    $log = array_slice( $log, 0, AFIRMA_REDIRECTS_LOG_MAX );
    set_transient( AFIRMA_REDIRECTS_LOG_KEY, $log, AFIRMA_REDIRECTS_LOG_TTL );
}

function afirma_redirects_maybe_redirect() {
    if ( afirma_redirects_should_skip_request() ) {
        return;
    }

    $current = afirma_redirects_get_current_path();
    $map     = afirma_redirects_get_active_map();

    if ( ! isset( $map[ $current ] ) ) {
        return;
    }

    $rule    = $map[ $current ];
    $new_path = afirma_redirects_normalize_path( $rule['new_url'] );

    if ( $current === $new_path ) {
        return;
    }

    $target = afirma_redirects_resolve_url( $new_path );
    $type   = in_array( (int) $rule['type'], array( 301, 302 ), true ) ? (int) $rule['type'] : 301;

    afirma_redirects_log_hit( $rule['old_url'], $rule['new_url'], $type );

    wp_safe_redirect( $target, $type );
    exit;
}

add_action( 'template_redirect', 'afirma_redirects_maybe_redirect', 1 );

function afirma_redirects_count_active( $items = null ) {
    if ( null === $items ) {
        $items = afirma_redirects_get_all();
    }
    $count = 0;
    foreach ( $items as $item ) {
        if ( ! empty( $item['active'] ) ) {
            $count++;
        }
    }
    return $count;
}

function afirma_redirects_rest_get( WP_REST_Request $request ) {
    $items = afirma_redirects_get_all();

    return new WP_REST_Response(
        array(
            'success'      => true,
            'redirects'    => $items,
            'log'          => afirma_redirects_get_log(),
            'active_count' => afirma_redirects_count_active( $items ),
        ),
        200
    );
}

function afirma_redirects_rest_save( WP_REST_Request $request ) {
    $params = $request->get_json_params();
    $items  = isset( $params['redirects'] ) && is_array( $params['redirects'] ) ? $params['redirects'] : array();
    $result = afirma_redirects_save( $items );

    if ( ! $result['success'] ) {
        return new WP_REST_Response( $result, 400 );
    }

    // Invalida cache estático forçando nova leitura.
    wp_cache_delete( AFIRMA_REDIRECTS_OPTION, 'options' );

    $result['redirects'] = get_option( AFIRMA_REDIRECTS_OPTION, array() );

    return new WP_REST_Response( $result, 200 );
}

function afirma_redirects_rest_deactivate_all( WP_REST_Request $request ) {
    $items = afirma_redirects_get_all();

    foreach ( $items as &$item ) {
        $item['active'] = false;
    }
    unset( $item );

    update_option( AFIRMA_REDIRECTS_OPTION, $items, false );
    wp_cache_delete( AFIRMA_REDIRECTS_OPTION, 'options' );

    return new WP_REST_Response(
        array(
            'success'      => true,
            'message'      => __( 'Todos os redirecionamentos foram desativados.', 'grupoafirma' ),
            'redirects'    => $items,
            'active_count' => 0,
        ),
        200
    );
}

add_action( 'rest_api_init', function () {
    $permission = function () {
        return current_user_can( 'manage_options' );
    };

    register_rest_route(
        'afirma/v1',
        '/redirects',
        array(
            array(
                'methods'             => WP_REST_Server::READABLE,
                'callback'            => 'afirma_redirects_rest_get',
                'permission_callback' => $permission,
            ),
            array(
                'methods'             => WP_REST_Server::CREATABLE,
                'callback'            => 'afirma_redirects_rest_save',
                'permission_callback' => $permission,
            ),
        )
    );

    register_rest_route(
        'afirma/v1',
        '/redirects/deactivate-all',
        array(
            'methods'             => WP_REST_Server::CREATABLE,
            'callback'            => 'afirma_redirects_rest_deactivate_all',
            'permission_callback' => $permission,
        )
    );
} );
