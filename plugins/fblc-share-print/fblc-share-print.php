<?php
/**
 * Plugin Name: FBLC Share & Print
 * Description: Article sharing and native browser printing for FBLC.
 * Version: 1.1.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: fblc-share-print
 */

defined( 'ABSPATH' ) || exit;

final class FBLC_Share_Print {
    const OPTION = 'fblc_share_print';
    const VERSION = '1.1.0';

    public static function init() {
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ) );
        add_filter( 'the_content', array( __CLASS__, 'content' ), 20 );
        add_shortcode( 'fblc_share_print', array( __CLASS__, 'shortcode' ) );
        add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
        add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
    }

    public static function defaults() {
        return array(
            'post_types' => array( 'post' ), 'top' => 1, 'bottom' => 1,
            'print' => 1, 'hide_legacy' => 1,
            'prompt' => 'Know someone who may benefit from this article?',
            'network_schema' => 2,
            'networks' => array_keys( self::networks() ),
        );
    }

    public static function settings() {
        $saved = (array) get_option( self::OPTION, array() );
        // Apply the revised sharing list to existing installs, preserving other settings.
        if ( (int) ( $saved['network_schema'] ?? 0 ) < 2 ) {
            $saved['networks'] = array_keys( self::networks() );
        }
        return wp_parse_args( $saved, self::defaults() );
    }

    public static function networks() {
        return array( 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'x' => 'X (Twitter)', 'whatsapp' => 'WhatsApp', 'reddit' => 'Reddit', 'bluesky' => 'Bluesky', 'threads' => 'Threads', 'pinterest' => 'Pinterest', 'email' => 'Email', 'copy' => 'Copy Link' );
    }

    public static function plain_title( $id ) {
        $title = html_entity_decode( get_the_title( $id ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
        $title = preg_replace( '/<br\s*\/?\s*>/i', ' ', $title );
        return trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $title ) ) );
    }

    public static function eligible() {
        return ! is_admin() && ! is_feed() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST )
            && is_singular() && ! post_password_required();
    }

    public static function assets() {
        // Load on singular views so shortcodes in builders/widgets also work.
        if ( ! self::eligible() ) {
            return;
        }
        $url = plugin_dir_url( __FILE__ );
        wp_enqueue_style( 'fblc-share-print', $url . 'assets/share-print.css', array(), self::VERSION );
        wp_enqueue_script( 'fblc-share-print', $url . 'assets/share-print.js', array(), self::VERSION, true );
    }

    public static function content( $content ) {
        if ( ! self::eligible() || ! in_the_loop() || ! is_main_query() || get_the_ID() !== get_queried_object_id() ) {
            return $content;
        }
        // Tower evaluates the_content more than once: keep this filter repeatable.
        if ( strpos( $content, 'data-fblc-article' ) !== false ) {
            return $content;
        }
        $settings = self::settings();
        $manual = has_shortcode( get_post_field( 'post_content', get_the_ID() ), 'fblc_share_print' );
        $automatic = in_array( get_post_type(), $settings['post_types'], true );
        if ( ! $manual && ! $automatic ) {
            return $content;
        }
        $top = ! $manual && $settings['top'] ? self::controls( 'top' ) : '';
        $bottom = ! $manual && $settings['bottom'] ? self::controls( 'bottom' ) : '';
        if ( ! $manual && ! $top && ! $bottom ) {
            return $content;
        }
        $header = '<header class="fblc-print-heading"><p>' . esc_html( get_bloginfo( 'name' ) ) . '</p><h1>'
            . esc_html( self::plain_title( get_the_ID() ) ) . '</h1><p>' . esc_html( get_the_date() )
            . '</p><p class="fblc-print-url">' . esc_html( get_permalink() ) . '</p></header>';
        return '<div class="fblc-article" data-fblc-article>' . $header . $top . $content . $bottom . '</div>';
    }

    public static function shortcode( $atts = array() ) {
        if ( ! self::eligible() ) {
            return '';
        }
        $atts = shortcode_atts( array( 'placement' => 'inline' ), $atts, 'fblc_share_print' );
        $placement = in_array( $atts['placement'], array( 'top', 'bottom', 'inline' ), true ) ? $atts['placement'] : 'inline';
        return self::controls( $placement );
    }

    public static function controls( $placement ) {
        $settings = self::settings();
        $id = get_the_ID();
        $url = get_permalink( $id );
        $title = self::plain_title( $id );
        $encoded_url = rawurlencode( $url );
        $encoded_title = rawurlencode( $title );
        $share_text = rawurlencode( $title . ' ' . $url );
        $image = get_the_post_thumbnail_url( $id, 'full' );
        $links = array(
            'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . $encoded_url,
            'x' => 'https://twitter.com/intent/tweet?url=' . $encoded_url . '&text=' . $encoded_title,
            'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $encoded_url,
            'whatsapp' => 'https://wa.me/?text=' . $share_text,
            'reddit' => 'https://www.reddit.com/submit?url=' . $encoded_url . '&title=' . $encoded_title,
            'bluesky' => 'https://bsky.app/intent/compose?text=' . $share_text,
            'threads' => 'https://www.threads.com/intent/post?text=' . $encoded_title . '&url=' . $encoded_url,
            'pinterest' => 'https://www.pinterest.com/pin/create/button/?url=' . $encoded_url . '&description=' . $encoded_title . ( $image ? '&media=' . rawurlencode( $image ) : '' ),
            'email' => 'mailto:?subject=' . $encoded_title . '&body=' . rawurlencode( $title . "\n\n" . $url ),
        );
        $icons = array( 'facebook' => 'facebook', 'x' => 'twitter', 'linkedin' => 'linkedin', 'whatsapp' => 'whatsapp', 'reddit' => 'reddit', 'bluesky' => 'cloud', 'threads' => 'at', 'pinterest' => 'pinterest', 'email' => 'envelope', 'copy' => 'link' );
        $has_share = ! empty( $settings['networks'] );
        $has_print = $settings['print'] && 'bottom' !== $placement;
        if ( ! $has_share && ! $has_print ) {
            return '';
        }
        ob_start();
        ?>
        <div class="fblc-tools fblc-tools--<?php echo esc_attr( $placement ); ?>" data-fblc-tools data-hide-legacy="<?php echo esc_attr( $settings['hide_legacy'] ? '1' : '0' ); ?>">
            <?php if ( 'bottom' === $placement && $has_share ) : ?>
                <p class="fblc-prompt"><?php echo esc_html( $settings['prompt'] ); ?></p>
            <?php endif; ?>
            <div class="fblc-actions">
                <?php if ( $has_print ) : ?>
                    <button type="button" class="fblc-button fblc-print" hidden><i class="icon-print" aria-hidden="true"></i> Print</button>
                <?php endif; ?>
                <?php if ( $has_share ) : ?>
                    <details class="fblc-share">
                        <summary class="fblc-button"><i class="icon-share-alt" aria-hidden="true"></i> Share <span class="fblc-chevron" aria-hidden="true">⌄</span></summary>
                        <div class="fblc-share-panel" role="group" aria-label="Share this article">
                            <?php foreach ( self::networks() as $network => $label ) : ?>
                                <?php if ( ! in_array( $network, $settings['networks'], true ) ) { continue; } ?>
                                <?php if ( 'copy' === $network ) : ?>
                                    <button type="button" class="fblc-share-link fblc-copy" data-url="<?php echo esc_url( $url ); ?>" hidden><i class="icon-link" aria-hidden="true"></i> Copy Link</button>
                                <?php else : ?>
                                    <a class="fblc-share-link" href="<?php echo esc_url( $links[ $network ] ); ?>"<?php echo 'email' !== $network ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><i class="icon-<?php echo esc_attr( $icons[ $network ] ); ?>" aria-hidden="true"></i> <?php echo esc_html( $label ); ?><?php if ( 'email' !== $network ) : ?><span class="fblc-sr-only"> (opens in a new tab)</span><?php endif; ?></a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <p class="fblc-status" role="status" aria-live="polite"></p>
                        </div>
                    </details>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public static function menu() {
        add_options_page( 'FBLC Share & Print', 'FBLC Share & Print', 'manage_options', 'fblc-share-print', array( __CLASS__, 'settings_page' ) );
    }

    public static function register_settings() {
        register_setting( self::OPTION, self::OPTION, array( 'type' => 'array', 'sanitize_callback' => array( __CLASS__, 'sanitize' ), 'default' => self::defaults() ) );
    }

    public static function sanitize( $input ) {
        $input = is_array( $input ) ? $input : array();
        $result = self::defaults();
        foreach ( array( 'top', 'bottom', 'print', 'hide_legacy' ) as $key ) {
            $result[ $key ] = empty( $input[ $key ] ) ? 0 : 1;
        }
        $result['post_types'] = array_values( array_intersect( (array) ( $input['post_types'] ?? array() ), array_keys( get_post_types( array( 'public' => true ) ) ) ) );
        $result['networks'] = array_values( array_intersect( (array) ( $input['networks'] ?? array() ), array_keys( self::networks() ) ) );
        $result['prompt'] = sanitize_text_field( $input['prompt'] ?? self::defaults()['prompt'] );
        return $result;
    }

    public static function settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) { return; }
        $settings = self::settings();
        ?>
        <div class="wrap">
            <h1>FBLC Share &amp; Print</h1>
            <p>Print opens the standard browser print dialog. Sharing uses direct links without social tracking scripts.</p>
            <form action="options.php" method="post">
                <?php settings_fields( self::OPTION ); ?>
                <table class="form-table" role="presentation">
                    <tr><th scope="row">Automatically display on</th><td>
                        <?php foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $type ) : ?>
                            <?php if ( 'attachment' === $type->name ) { continue; } ?>
                            <label><input type="checkbox" name="fblc_share_print[post_types][]" value="<?php echo esc_attr( $type->name ); ?>" <?php checked( in_array( $type->name, $settings['post_types'], true ) ); ?>> <?php echo esc_html( $type->labels->name ); ?></label><br>
                        <?php endforeach; ?>
                    </td></tr>
                    <?php foreach ( array( 'top' => 'Show controls at the top right of the article', 'bottom' => 'Show sharing prompt at the bottom', 'print' => 'Enable Print button', 'hide_legacy' => 'Hide Tower sharing and PrintFriendly buttons where these controls appear' ) as $key => $label ) : ?>
                        <tr><th scope="row"><?php echo esc_html( $label ); ?></th><td><label><input type="checkbox" name="fblc_share_print[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( $settings[ $key ], 1 ); ?>> Enabled</label></td></tr>
                    <?php endforeach; ?>
                    <tr><th scope="row"><label for="fblc-prompt">Bottom prompt</label></th><td><input class="large-text" id="fblc-prompt" name="fblc_share_print[prompt]" value="<?php echo esc_attr( $settings['prompt'] ); ?>"></td></tr>
                    <tr><th scope="row">Sharing options</th><td>
                        <?php foreach ( self::networks() as $key => $label ) : ?>
                            <label><input type="checkbox" name="fblc_share_print[networks][]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, $settings['networks'], true ) ); ?>> <?php echo esc_html( $label ); ?></label><br>
                        <?php endforeach; ?>
                    </td></tr>
                </table>
                <?php submit_button(); ?>
            </form>
            <h2>Manual placement</h2>
            <p>Use <code>[fblc_share_print]</code>, <code>[fblc_share_print placement="top"]</code>, or <code>[fblc_share_print placement="bottom"]</code> in page or post content. A shortcode in the content replaces automatic placements for that article.</p>
            <p>When replacing PrintFriendly entirely, deactivate it separately to stop its scripts loading. This plugin only hides its existing buttons.</p>
        </div>
        <?php
    }
}

FBLC_Share_Print::init();
