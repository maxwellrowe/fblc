<?php
// Lightweight behavioral checks without a local WordPress installation.
define( 'ABSPATH', __DIR__ );
$state = array( 'admin' => false, 'feed' => false, 'singular' => true, 'locked' => false, 'loop' => true, 'main' => true, 'id' => 42, 'queried' => 42, 'type' => 'post', 'raw' => 'Article body', 'options' => array() );
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function add_shortcode( ...$args ) {}
function get_option( ...$args ) { global $state; return $state['options']; }
function wp_parse_args( $value, $defaults ) { return array_merge( $defaults, $value ); }
function is_admin() { global $state; return $state['admin']; }
function is_feed() { global $state; return $state['feed']; }
function is_singular() { global $state; return $state['singular']; }
function post_password_required() { global $state; return $state['locked']; }
function in_the_loop() { global $state; return $state['loop']; }
function is_main_query() { global $state; return $state['main']; }
function get_the_ID() { global $state; return $state['id']; }
function get_queried_object_id() { global $state; return $state['queried']; }
function get_post_type() { global $state; return $state['type']; }
function get_post_field( ...$args ) { global $state; return $state['raw']; }
function has_shortcode( $text, $tag ) { return strpos( $text, '[' . $tag ) !== false; }
function get_the_title( ...$args ) { return 'FLASHPOINT: IRS guidance <BR> &amp; the industry'; }
function wp_strip_all_tags( $text ) { return strip_tags( $text ); }
function get_permalink( ...$args ) { return 'https://example.com/article/?a=1&b=two'; }
function get_bloginfo( ...$args ) { return 'Ferenczy Benefits Law Center'; }
function get_the_post_thumbnail_url( ...$args ) { global $state; return $state['image'] ?? false; }
function get_the_date() { return 'December 14, 2026'; }
function esc_html( $text ) { return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $text ) { return esc_html( $text ); }
function esc_url( $text ) { return esc_attr( $text ); }
function shortcode_atts( $defaults, $atts, $tag ) { return array_merge( $defaults, (array) $atts ); }
function sanitize_text_field( $text ) { return trim( strip_tags( $text ) ); }
function get_post_types( ...$args ) { return array( 'post' => 'post', 'page' => 'page', 'product' => 'product' ); }
require __DIR__ . '/../plugins/fblc-share-print/fblc-share-print.php';
function check( $value, $message ) { if ( ! $value ) { throw new RuntimeException( $message ); } }
$expected = array( 'facebook', 'linkedin', 'x', 'whatsapp', 'reddit', 'bluesky', 'threads', 'pinterest', 'email', 'copy' );
check( array_keys( FBLC_Share_Print::networks() ) === $expected, 'Requested sharing order.' );
$state['options'] = array( 'networks' => array( 'tumblr' ), 'top' => 0 );
check( FBLC_Share_Print::settings()['networks'] === $expected && FBLC_Share_Print::settings()['top'] === 0, 'Upgrade sharing list while preserving placement.' );
$state['options'] = array( 'network_schema' => 2, 'networks' => array( 'email' ) );
check( FBLC_Share_Print::settings()['networks'] === array( 'email' ), 'Respect subsequent custom choices.' );
$state['options'] = array();
$body = '<p>Article body.</p>';
$html = FBLC_Share_Print::content( $body );
check( substr_count( $html, 'data-fblc-tools ' ) === 2, 'Posts must get two toolbars.' );
check( substr_count( $html, 'class="fblc-button fblc-print"' ) === 1, 'Only top placement prints.' );
check( strpos( $html, 'Know someone who may benefit from this article?' ) !== false, 'Expected exact prompt.' );
foreach ( array( 'wa.me/?text=', 'reddit.com/submit?', 'bsky.app/intent/compose?', 'threads.com/intent/post?', 'pinterest.com/pin/create/button/' ) as $endpoint ) {
    check( strpos( $html, $endpoint ) !== false, 'Missing endpoint: ' . $endpoint );
}
check( strpos( $html, 'tumblr' ) === false, 'Remove Tumblr.' );
$state['image'] = 'https://example.com/photo.jpg';
check( strpos( FBLC_Share_Print::controls( 'top' ), 'media=https%3A%2F%2Fexample.com%2Fphoto.jpg' ) !== false, 'Pinterest featured image must be encoded.' );
unset( $state['image'] );
check( strpos( $html, 'plus.google.com' ) === false, 'No obsolete Google+ link.' );
check( strpos( $html, '%3CBR%3E' ) === false && strpos( $html, '%26amp%3B' ) === false, 'Share titles must be plain text.' );
check( strpos( $html, 'u=https%3A%2F%2Fexample.com%2Farticle%2F%3Fa%3D1%26b%3Dtwo' ) !== false, 'Permalink must be fully encoded.' );
check( FBLC_Share_Print::content( $html ) === $html, 'Filter must not wrap twice.' );
check( FBLC_Share_Print::content( $body ) === $html, 'Repeated Tower filtering must keep controls.' );
foreach ( array( 'admin', 'feed', 'locked' ) as $key ) {
    $state[$key] = true;
    check( FBLC_Share_Print::content( $body ) === $body, 'Excluded context: ' . $key );
    check( FBLC_Share_Print::shortcode() === '', 'Shortcode excluded context: ' . $key );
    $state[$key] = false;
}
foreach ( array( 'singular', 'loop', 'main' ) as $key ) {
    $state[$key] = false;
    check( FBLC_Share_Print::content( $body ) === $body, 'Excluded loop: ' . $key );
    $state[$key] = true;
}
$state['queried'] = 99;
check( FBLC_Share_Print::content( $body ) === $body, 'Related post must not get controls.' );
$state['queried'] = 42;
$state['type'] = 'product';
check( FBLC_Share_Print::content( $body ) === $body, 'Products excluded by default.' );
$state['type'] = 'page';
check( FBLC_Share_Print::content( $body ) === $body, 'Pages excluded by default.' );
$state['raw'] = '[fblc_share_print placement="bottom"]';
$manual = FBLC_Share_Print::content( $body . FBLC_Share_Print::shortcode( array( 'placement' => 'bottom' ) ) );
check( substr_count( $manual, 'data-fblc-tools ' ) === 1 && strpos( $manual, 'data-fblc-article' ) !== false, 'Manual page placement must wrap without duplicate controls.' );
$clean = FBLC_Share_Print::sanitize( array( 'post_types' => array( 'post', 'unknown' ), 'networks' => array( 'facebook', 'google' ), 'prompt' => '<script>bad</script>Hi' ) );
check( $clean['post_types'] === array( 'post' ) && $clean['networks'] === array( 'facebook' ), 'Settings must allowlist types and networks.' );
check( $clean['top'] === 0 && strpos( $clean['prompt'], '<' ) === false, 'Settings must handle unchecked inputs and strip markup.' );
$state['options'] = array( 'top' => 0, 'bottom' => 0 );
$state['type'] = 'post'; $state['raw'] = 'Article body';
check( FBLC_Share_Print::content( $body ) === $body, 'Both placements disabled must leave content alone.' );
$state['options'] = array();
if ( in_array( '--fixture', $argv, true ) ) {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>FBLC plugin preview</title><link rel="stylesheet" href="/themes/tower/css/font-awesome.css"><link rel="stylesheet" href="/plugins/fblc-share-print/assets/share-print.css"><style>body{margin:0;color:#34434b;font:17px/1.7 Georgia,serif}body>header{background:#263e4f;color:white;padding:28px 8%;font:20px Arial}main{max-width:1060px;margin:55px auto;display:flex;gap:50px;padding:0 24px}article{flex:1;min-width:0}aside{width:210px}h1{font-size:32px;line-height:1.3}footer{padding:30px;background:#eee} @media(max-width:700px){aside{display:none}main{margin:25px auto}}</style></head><body><header>FERENCZY BENEFITS LAW CENTER</header><main><article><h1>FLASHPOINT: IRS guidance<br>and the insurance industry</h1>';
    echo FBLC_Share_Print::content( '<p>This is a layout preview of the new sharing and printing plugin, using illustrative article text.</p><h2>What this means for plan sponsors</h2><p>Readers can share the article with a colleague, copy a direct link, or print a clean version for later reference. The controls remain separate from the article itself.</p><p>The bottom prompt offers another opportunity to share after finishing the article.</p><div class="printfriendly">Old PrintFriendly control</div>' );
    echo '<div class="shares_container">Old Tower sharing</div></article><aside>ARTICLE ARCHIVE<hr>Recent insights<br>Firm news<br>Resources</aside></main><footer>Site footer</footer><script src="/plugins/fblc-share-print/assets/share-print.js"></script></body></html>';
} else { echo "Share/print behavioral checks passed.\n"; }
