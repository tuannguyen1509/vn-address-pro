<?php
/** Load with WP-CLI --require before running the WPForms integration checks. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || defined( 'ABSPATH' ) ) {
    return;
}

$GLOBALS['wp_filter']['doing_it_wrong_run'][10][] = array(
    'accepted_args' => 2,
    'function'      => static function ( $function, $message ): void {
        if ( '_load_textdomain_just_in_time' === $function && str_contains( $message, '<code>vn-address-pro</code>' ) ) {
            WP_CLI::error( 'VN Address Pro requested its translations too early.' );
        }
    },
);

$GLOBALS['wp_filter']['wpforms_field_registered'][10][] = array(
    'accepted_args' => 1,
    'function'      => static function ( $field ): void {
        if ( $field instanceof \Tunlamweb\VNAddressPro\Integrations\Forms\WPForms\AddressField && ! did_action( 'init' ) ) {
            WP_CLI::error( 'The WPForms address field registered before WordPress init.' );
        }
    },
);
