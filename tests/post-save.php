<?php
/** Run with PHP CLI to test the registered callbacks without a database. */
declare( strict_types=1 );

if ( 'cli' !== PHP_SAPI ) {
    exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'ADVADS_FILE', __FILE__ );
define( 'OBJECT', 'OBJECT' );

class WP_Error {
    public function get_error_message(): string { return 'Save rejected.'; }
}

function add_action() {}
function add_filter() {}
function wp_register_ability( $name, $args ) {
    global $callbacks;
    $callbacks[ $name ] = $args['execute_callback'];
}
function sanitize_text_field( $text ) { return $text; }
function sanitize_title( $text ) { return $text; }
function sanitize_key( $text ) { return $text; }
function wp_kses_post( $text ) { return $text; }
function get_page_by_path() { return null; }
function is_wp_error( $value ) { return $value instanceof WP_Error; }
function get_post( $id ) {
    global $post_type;
    return (object) array( 'ID' => $id, 'post_type' => $post_type );
}
function wp_insert_post( $post, $wp_error = false ) {
    global $result;
    return is_wp_error( $result ) && ! $wp_error ? 0 : $result;
}
function wp_update_post( $post, $wp_error = false ) {
    return wp_insert_post( $post, $wp_error );
}
function update_post_meta( $id, $key, $value ) {
    global $writes;
    $writes[ $key ] = array( $id, $value );
    return true;
}

require dirname( __DIR__ ) . '/mcp-abilities-advads.php';
mcp_register_advads_abilities();

$cases = array(
    'ad' => array(
        'advanced_ads',
        array( 'title' => 'Example', 'content' => 'Text', 'type' => 'plain', 'options' => array() ),
        array( 'advanced_ads_ad_options' => array( 42, array( 'type' => 'plain' ) ) ),
    ),
    'placement' => array(
        'advanced_ads_plcmnt',
        array( 'slug' => 'top', 'name' => 'Top', 'type' => 'header', 'item' => 'ad_7' ),
        array( 'type' => array( 42, 'header' ), 'item' => array( 42, 'ad_7' ) ),
    ),
);

foreach ( $cases as $kind => list( $post_type, $input, $expected ) ) {
    foreach ( array( 'create', 'update' ) as $action ) {
        $name = "advads/$action-$kind";
        $args = $input;
        if ( 'update' === $action ) {
            $args['id'] = 42;
            if ( 'ad' === $kind ) {
                $args['replace_options'] = true;
            }
        }
        foreach ( array( 0, -1, new WP_Error(), 42 ) as $result ) {
            $writes = array();
            $reply = $callbacks[ $name ]( $args );
            if ( 42 === $result ) {
                $ok = true === $reply['success'] && $writes === $expected
                    && ( 'update' === $action || $result === $reply['id'] );
            } else {
                $ok = false === $reply['success'] && ! $writes && ! array_key_exists( 'id', $reply )
                    && ! array_key_exists( 'slug', $reply ) && ! empty( $reply['message'] )
                    && ( ! is_wp_error( $result ) || $result->get_error_message() === $reply['message'] );
            }
            if ( ! $ok ) {
                throw new RuntimeException( $name . ' returned ' . json_encode( $reply ) );
            }
        }
        echo $name, " passed\n";
    }
}
