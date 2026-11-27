<?php
/**
 * Početna (mockup 01): hero, category bento, best sellers (featured products), benefits.
 * Best sellers = products marked with the star (Featured) in Proizvodi.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$tile = function ( $slug, $html, $pos, $extra = '' ) {
	$img = array(
		'buketi'          => 'tile-buketi.jpg',
		'vecna-ruza'      => 'tile-vecna-ruza.jpg',
		'poklon-set'      => 'tile-poklon-set.jpg',
		'mini-buketi'     => 'tile-mini-buketi.jpg',
		'saksijsko-cvece' => 'tile-saksijsko.jpg',
		'helijum-baloni'  => 'tile-helijum.jpg',
	)[ $slug ];
	return '<a class="tile ' . $extra . '" href="' . esc_url( cc_cat_url( $slug ) ) . '" style="background-image:url(' . cc_img( 'design/' . $img ) . ');background-position:' . $pos . '"><h3>' . $html . '</h3><span class="go">' . cc_icon( 'chevron' ) . '</span></a>';
};
$featured = wc_get_products( array( 'featured' => true, 'limit' => 8, 'orderby' => 'menu_order', 'order' => 'ASC', 'status' => 'publish' ) );
if ( ! $featured ) {
	$featured = wc_get_products( array( 'limit' => 8, 'orderby' => 'menu_order', 'order' => 'ASC', 'status' => 'publish' ) );
}
?>
<section class="hero">
	<div class="hero-media"><?php echo cc_home_hero_img(); // phpcs:ignore ?><?php echo cc_home_hero_video(); // phpcs:ignore ?></div>
	<?php echo cc_petals(); // phpcs:ignore ?>
	<div class="container"><div class="hero-text">
		<h1><?php echo wp_kses( cc_t( 'Cveće koje<br>govori više<br>od reči' ), array( 'br' => array() ) ); ?></h1>
		<p class="lead"><?php echo esc_html( cc_t( 'Vaš omiljeni izbor cvetnih aranžmana u Novom Sadu' ) ); ?></p>
		<div class="hero-actions">
			<a class="btn btn-primary btn-hero" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo esc_html( cc_t( 'Poruči buket' ) ); ?> <?php echo cc_icon( 'chevron' ); // phpcs:ignore ?></a>
			<span class="badge-pill"><?php echo esc_html( cc_t( 'Od 2016' ) ); ?></span>
		</div>
	</div></div>
</section>
<section class="section" style="padding-top:0"><div class="container"><div class="bento">
	<?php
	// phpcs:disable
	echo $tile( 'buketi', cc_t( 'Buketi' ), 'right bottom', 'tile-big' );
	echo $tile( 'vecna-ruza', cc_t( 'Večna<br>ruža' ), 'right center' );
	echo $tile( 'poklon-set', cc_t( 'Poklon<br>set' ), 'right center' );
	echo $tile( 'mini-buketi', cc_t( 'Mini buketi<br>već od' ) . '<span class="price-big">800 RSD</span>', 'center bottom', 'tile-violet' );
	echo $tile( 'saksijsko-cvece', cc_t( 'Saksijsko<br>cveće' ), 'right center' );
	echo $tile( 'helijum-baloni', cc_t( 'Helijum<br>baloni' ), 'right center' );
	// phpcs:enable
	?>
</div></div></section>
<section class="section" style="padding-top:.5rem"><div class="container">
	<div class="section-head"><h2><?php echo esc_html( cc_t( 'Najprodavanije' ) ); ?></h2><a class="link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo esc_html( cc_t( 'Pogledaj sve' ) ); ?> <span class="go-sm"><?php echo cc_icon( 'chevron' ); // phpcs:ignore ?></span></a></div>
	<div class="grid">
		<?php foreach ( $featured as $p ) { echo cc_product_card( $p ); } // phpcs:ignore ?>
	</div>
</div></section>
<section class="section" style="padding-top:0"><div class="container"><?php echo cc_benefits(); // phpcs:ignore ?></div></section>
<?php
get_footer();
