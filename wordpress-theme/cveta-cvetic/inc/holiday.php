<?php
/**
 * Praznični režim (holiday mode) for the home page.
 *
 * Izgled → Praznični režim: choose a variant and the dates. Outside the dates (or when "Isključeno"
 * is chosen) the site is exactly as before: no files are loaded, nothing is changed.
 *
 * While active, only decoration files from assets/holiday/ are added on the home page:
 *   sneg  → holiday-v1.css/js   (snow)
 *   bozic → holiday-v2.css/js   (fir garland, baubles, holly)
 *   docek → holiday-v3.css/js   (gold lights, "2027", confetti)
 * Optional holiday photo for the first screen (e.g. made in Higgsfield):
 *   assets/holiday/foto/<variant>.jpg replaces home-hero.jpg while that variant is active.
 *
 * Administrators can preview any variant without switching it on: /?praznik=bozic (and /?praznik=off).
 */
defined( 'ABSPATH' ) || exit;

function cc_holidays() {
	return array(
		'sneg'  => array( 'label' => 'Sneg', 'file' => 'holiday-v1', 'desc' => 'Sneg pada, snežne kape na pločicama i meniju, pahulje umesto latica.' ),
		'bozic' => array( 'label' => 'Božić', 'file' => 'holiday-v2', 'desc' => 'Jelova girlanda sa lampicama, kugle iznad buketa, imela na pločicama.' ),
		'docek' => array( 'label' => 'Doček', 'file' => 'holiday-v3', 'desc' => 'Zlatne lampice, baloni „2027“, konfete i iskre.' ),
		'zima'  => array( 'label' => 'Zima', 'file' => 'holiday-v1', 'desc' => 'Fotografija sa smetovima, jelkom, kuglama i lampicama + sneg na stranici.' ),
		'magija'  => array( 'label' => 'Čarobno veče', 'file' => 'holiday-v1', 'desc' => 'Zlatne lampice, jelka u pozadini, pokloni kod buketa + sneg na stranici.' ),
		'pokloni' => array( 'label' => 'Pokloni', 'file' => 'holiday-v1', 'desc' => 'Šišarke, kugle, mali poklon i lampice u snegu + sneg na stranici.' ),
		// Wide scenes: the photo takes more of the first screen to the left; phones get their own tall photo (<variant>-m.jpg).
		'bajka'    => array( 'label' => 'Zimska bajka', 'file' => 'holiday-v1', 'wide' => true, 'desc' => 'Široka scena: više ukrašenih jelki, pokloni, sneg. Posebna slika za telefon.' ),
		'pokloni2' => array( 'label' => 'Brdo poklona', 'file' => 'holiday-v1', 'wide' => true, 'desc' => 'Široka scena: mnogo poklona oko buketa, velika jelka sa lampicama. Posebna slika za telefon.' ),
		'noc'      => array( 'label' => 'Zimska noć', 'file' => 'holiday-v1', 'wide' => true, 'desc' => 'Široka scena: jelke sa zlatnim lampicama, fenjeri, pokloni u snegu. Posebna slika za telefon.' ),
	);
}

/** Active variant key, or '' when the holiday mode is off. */
function cc_holiday() {
	static $active = null;
	if ( null !== $active ) {
		return $active;
	}
	$active = '';
	// phpcs:ignore WordPress.Security.NonceVerification -- read-only preview for administrators.
	if ( isset( $_GET['praznik'] ) && current_user_can( 'edit_theme_options' ) ) {
		$p = sanitize_key( wp_unslash( $_GET['praznik'] ) );
		$active = isset( cc_holidays()[ $p ] ) ? $p : '';
		return $active;
	}
	$o = get_option( 'cc_holiday', array() );
	$v = $o['variant'] ?? '';
	if ( ! isset( cc_holidays()[ $v ] ) ) {
		return $active;
	}
	$today = wp_date( 'Y-m-d' );
	if ( ( ! empty( $o['from'] ) && $today < $o['from'] ) || ( ! empty( $o['to'] ) && $today > $o['to'] ) ) {
		return $active;
	}
	$active = $v;
	return $active;
}

/** Holiday photo for the first screen if one is uploaded for the active variant. */
function cc_holiday_photo( $variant, $suffix = '' ) {
	foreach ( array( 'jpg', 'webp', 'png' ) as $ext ) {
		$rel = 'assets/holiday/foto/' . $variant . $suffix . '.' . $ext;
		if ( file_exists( get_theme_file_path( $rel ) ) ) {
			return $rel;
		}
	}
	return '';
}

/** First-screen photo of the home page: the holiday one while active, otherwise the normal one. */
function cc_home_hero_url() {
	$h = cc_holiday();
	if ( $h && ( $rel = cc_holiday_photo( $h ) ) ) {
		return esc_url( get_theme_file_uri( $rel ) . '?ver=' . cc_asset_ver( $rel ) );
	}
	return cc_img( 'design/home-hero.jpg' );
}

/** First-screen <img>; with a phone photo (<variant>-m.jpg) it is wrapped in <picture> so phones load the tall one. */
function cc_home_hero_img() {
	$img = '<img src="' . cc_home_hero_url() . '" alt="Nežan buket roze ruža, lisijantusa i gipsofile" width="770" height="573">';
	$h   = cc_holiday();
	if ( ! $h || ! ( $rel = cc_holiday_photo( $h, '-m' ) ) ) {
		return $img;
	}
	$src = esc_url( get_theme_file_uri( $rel ) . '?ver=' . cc_asset_ver( $rel ) );
	return '<picture style="display:contents"><source media="(max-width: 860px)" srcset="' . $src . '">' . $img . '</picture>';
}

/** Optional "living photo": assets/holiday/video/<variant>.mp4 plays over the photo (same box, same size). */
function cc_holiday_video( $variant ) {
	$rel = 'assets/holiday/video/' . $variant . '.mp4';
	return file_exists( get_theme_file_path( $rel ) ) ? $rel : '';
}

function cc_home_hero_video() {
	$h = cc_holiday();
	if ( ! $h || ! ( $rel = cc_holiday_video( $h ) ) ) {
		return '';
	}
	$src = esc_url( get_theme_file_uri( $rel ) . '?ver=' . cc_asset_ver( $rel ) );
	return '<video class="hd-video" src="' . $src . '" autoplay muted loop playsinline preload="auto" aria-hidden="true" tabindex="-1"></video>';
}

add_action( 'wp_enqueue_scripts', function () {
	$h = cc_holiday();
	if ( ! $h ) {
		return;
	}
	if ( ! is_front_page() ) {
		// Every other page: falling snow, the snow drift on the menu and snowflakes instead of petals.
		wp_enqueue_style( 'cc-holiday', get_theme_file_uri( 'assets/holiday/holiday-common.css' ), array( 'cc-woo' ), cc_asset_ver( 'assets/holiday/holiday-common.css' ) );
		wp_enqueue_script( 'cc-holiday', get_theme_file_uri( 'assets/holiday/holiday-v1.js' ), array(), cc_asset_ver( 'assets/holiday/holiday-v1.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		return;
	}
	$f = cc_holidays()[ $h ]['file'];
	wp_enqueue_style( 'cc-holiday', get_theme_file_uri( "assets/holiday/$f.css" ), array( 'cc-woo' ), cc_asset_ver( "assets/holiday/$f.css" ) );
	wp_enqueue_script( 'cc-holiday', get_theme_file_uri( "assets/holiday/$f.js" ), array(), cc_asset_ver( "assets/holiday/$f.js" ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	// Greeting card "Srećna Nova 2027!" (text follows the Serbian holiday dates), every variant.
	wp_enqueue_style( 'cc-holiday-greet', get_theme_file_uri( 'assets/holiday/holiday-greet.css' ), array( 'cc-holiday' ), cc_asset_ver( 'assets/holiday/holiday-greet.css' ) );
	wp_enqueue_script( 'cc-holiday-greet', get_theme_file_uri( 'assets/holiday/holiday-greet.js' ), array(), cc_asset_ver( 'assets/holiday/holiday-greet.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
}, 30 );

// Holiday photos have the bouquet on the right with empty background on the left (desktop text sits there).
// On narrow screens the first-screen photo is a short band, so it is aimed at the bouquet instead of the left edge.
add_filter( 'body_class', function ( $classes ) {
	$h = cc_holiday();
	if ( $h && is_front_page() && cc_holiday_photo( $h ) ) {
		$classes[] = 'cc-holiday-photo';
		if ( ! empty( cc_holidays()[ $h ]['wide'] ) ) {
			$classes[] = 'cc-holiday-wide';
		}
		if ( cc_holiday_photo( $h, '-m' ) ) {
			$classes[] = 'cc-holiday-mphoto';
		}
	}
	return $classes;
} );
add_action( 'wp_head', function () {
	$h = cc_holiday();
	if ( $h && is_front_page() && cc_holiday_photo( $h ) ) {
		// The photo already has its own ornaments, so the drawn baubles over it are not shown.
		// A "living photo" video lies exactly over the photo with the same crop and fade; hidden for "reduce motion".
		echo '<style id="cc-holiday-video">'
			. '.hero-media .hd-video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:left center;pointer-events:none;'
			. '-webkit-mask-image:linear-gradient(90deg,transparent 0,#000 22%);mask-image:linear-gradient(90deg,transparent 0,#000 22%)}'
			. '@media (max-width:860px){.hero-media .hd-video{object-position:78% 55%;'
			. '-webkit-mask-image:linear-gradient(180deg,#000 75%,transparent);mask-image:linear-gradient(180deg,#000 75%,transparent)}}'
			. '@media (prefers-reduced-motion:reduce){.hero-media .hd-video{display:none}}</style>' . "\n";
		// Phones: the holiday photo fills the whole first screen and the heading sits on it, over a soft pink fade.
		echo '<style id="cc-holiday-mobile">@media (max-width:860px){'
			. '.cc-holiday-photo .hero-media{position:absolute;inset:0;width:100%;height:100%}'
			. '.cc-holiday-photo .hero-media img,.cc-holiday-photo .hero-media .hd-video{-webkit-mask-image:none;mask-image:none;object-position:72% 25%}'
			. '.cc-holiday-photo .hero::after{content:"";position:absolute;inset:0;z-index:1;pointer-events:none;'
			. 'background:linear-gradient(180deg,rgba(246,221,227,.75) 0,rgba(246,221,227,0) 150px,rgba(246,221,227,0) 42%,rgba(246,221,227,.82) 64%,rgb(246,221,227) 100%)}'
			. '.cc-holiday-photo .hero .container{padding-top:250px}}</style>' . "\n";
		echo '<style id="cc-holiday-photo">.cc-holiday-photo .hd-baubles{display:none}@media (max-width:860px){.cc-holiday-photo .hero-media img{object-position:78% 55%}}</style>' . "\n";
		// Wide scenes on desktop: the photo reaches further left under the heading (its left part is light), with a soft pink veil.
		// Phones with their own tall photo: no off-centre aiming needed.
		echo '<style id="cc-holiday-wide">@media (min-width:861px){'
			. '.cc-holiday-wide .hero-media{width:82%}'
			. '.cc-holiday-wide .hero-media img{object-position:right center;-webkit-mask-image:linear-gradient(90deg,transparent 0,rgba(0,0,0,.55) 10%,#000 30%);mask-image:linear-gradient(90deg,transparent 0,rgba(0,0,0,.55) 10%,#000 30%)}'
			. '.cc-holiday-wide .hero::after{content:"";position:absolute;inset:0;z-index:1;pointer-events:none;background:linear-gradient(90deg,rgba(246,221,227,.6) 0,rgba(246,221,227,.35) 30%,rgba(246,221,227,0) 48%)}}'
			. '@media (max-width:860px){.cc-holiday-mphoto .hero-media img{object-position:50% 20%}'
			. '.cc-holiday-mphoto .hero::after{background:linear-gradient(180deg,rgba(246,221,227,.9) 0,rgba(246,221,227,.55) 110px,rgba(246,221,227,0) 190px,rgba(246,221,227,0) 48%,rgba(246,221,227,.8) 64%,rgb(246,221,227) 100%)}}</style>' . "\n";
	}
}, 20 );

/* ---------- Admin: Izgled → Praznični režim ---------- */

add_action( 'admin_menu', function () {
	add_theme_page( 'Praznični režim', 'Praznični režim', 'edit_theme_options', 'cc-praznik', 'cc_holiday_admin_page' );
} );

function cc_holiday_admin_page() {
	$o    = wp_parse_args( get_option( 'cc_holiday', array() ), array( 'variant' => '', 'from' => '', 'to' => '' ) );
	$now  = cc_holiday();
	$home = home_url( '/' );
	?>
	<div class="wrap">
		<h1>Praznični režim početne stranice</h1>
		<p>Dodaje samo praznične ukrase na početnu stranicu. Raspored, tekstovi i dugmad ostaju isti. Van izabranih datuma sajt izgleda kao i pre.</p>
		<p><strong>Trenutno:</strong> <?php echo $now ? esc_html( cc_holidays()[ $now ]['label'] ) . ' — uključeno' : 'isključeno'; ?></p>
		<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore ?><div class="notice notice-success"><p>Sačuvano.</p></div><?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="cc_save_holiday">
			<?php wp_nonce_field( 'cc_save_holiday' ); ?>
			<table class="form-table" role="presentation">
				<tr><th scope="row">Varijanta</th><td>
					<label style="display:block;margin-bottom:8px"><input type="radio" name="variant" value="" <?php checked( $o['variant'], '' ); ?>> <strong>Isključeno</strong> — obična početna</label>
					<?php foreach ( cc_holidays() as $k => $h ) : ?>
						<label style="display:block;margin-bottom:8px"><input type="radio" name="variant" value="<?php echo esc_attr( $k ); ?>" <?php checked( $o['variant'], $k ); ?>> <strong><?php echo esc_html( $h['label'] ); ?></strong> — <?php echo esc_html( $h['desc'] ); ?>
							· <a href="<?php echo esc_url( add_query_arg( 'praznik', $k, $home ) ); ?>" target="_blank">pregled ↗</a>
							<?php echo cc_holiday_photo( $k ) ? ' · <em>praznična fotografija: da</em>' : ''; ?></label>
					<?php endforeach; ?>
				</td></tr>
				<tr><th scope="row"><label for="cc-from">Od</label></th><td><input type="date" id="cc-from" name="from" value="<?php echo esc_attr( $o['from'] ); ?>"> <span class="description">prazno = odmah</span></td></tr>
				<tr><th scope="row"><label for="cc-to">Do</label></th><td><input type="date" id="cc-to" name="to" value="<?php echo esc_attr( $o['to'] ); ?>"> <span class="description">posle ovog dana se samo isključuje, npr. 15.01.</span></td></tr>
			</table>
			<?php submit_button( 'Sačuvaj' ); ?>
		</form>
	</div>
	<?php
}

add_action( 'admin_post_cc_save_holiday', function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( 'Nemate dozvolu.' );
	}
	check_admin_referer( 'cc_save_holiday' );
	$v    = sanitize_key( wp_unslash( $_POST['variant'] ?? '' ) );
	$date = function ( $k ) {
		$d = sanitize_text_field( wp_unslash( $_POST[ $k ] ?? '' ) );
		return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) ? $d : '';
	};
	update_option( 'cc_holiday', array( 'variant' => isset( cc_holidays()[ $v ] ) ? $v : '', 'from' => $date( 'from' ), 'to' => $date( 'to' ) ), false );
	wp_safe_redirect( admin_url( 'themes.php?page=cc-praznik&saved=1' ) );
	exit;
} );
