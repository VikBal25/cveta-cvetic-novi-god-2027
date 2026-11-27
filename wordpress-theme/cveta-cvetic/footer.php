<?php defined( 'ABSPATH' ) || exit; ?>
	</main>
	<footer class="footer">
		<img class="deco l" src="<?php echo cc_img( 'design/footer-left.jpg' ); ?>" alt="" aria-hidden="true">
		<img class="deco r" src="<?php echo cc_img( 'design/footer-right.jpg' ); ?>" alt="" aria-hidden="true">
		<div class="container inner">
			<div class="socials">
				<a href="<?php echo esc_url( cc_shop( 'facebook' ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php echo cc_icon( 'fb' ); // phpcs:ignore ?></a>
				<span class="sep" aria-hidden="true"></span>
				<a href="<?php echo esc_url( cc_shop( 'instagram' ) ); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php echo cc_icon( 'ig' ); // phpcs:ignore ?></a>
			</div>
			<nav class="footer-links" aria-label="<?php echo esc_attr( cc_t( 'Informacije' ) ); ?>">
				<a href="<?php echo esc_url( cc_page_url( 'o-nama' ) ); ?>"><?php echo esc_html( cc_t( 'O nama' ) ); ?></a>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo esc_html( cc_t( 'Asortiman' ) ); ?></a>
				<a href="<?php echo esc_url( cc_page_url( 'dostava' ) ); ?>"><?php echo esc_html( cc_t( 'Naručivanje, plaćanje i dostava' ) ); ?></a>
				<a href="<?php echo esc_url( cc_page_url( 'cesta-pitanja' ) ); ?>"><?php echo esc_html( cc_t( 'Česta pitanja' ) ); ?></a>
				<a href="<?php echo esc_url( cc_page_url( 'kontakt' ) ); ?>"><?php echo esc_html( cc_t( 'Kontakt' ) ); ?></a>
				<a href="<?php echo esc_url( cc_page_url( 'lista-zelja' ) ); ?>"><?php echo esc_html( cc_t( 'Lista želja' ) ); ?></a>
				<a href="<?php echo esc_url( cc_page_url( 'uslovi' ) ); ?>"><?php echo esc_html( cc_t( 'Uslovi korišćenja i prodaje' ) ); ?></a>
				<a href="<?php echo esc_url( cc_page_url( 'privatnost' ) ); ?>"><?php echo esc_html( cc_t( 'Pravila privatnosti' ) ); ?></a>
				<a href="<?php echo esc_url( cc_page_url( 'mapa-sajta' ) ); ?>"><?php echo esc_html( cc_t( 'Mapa sajta' ) ); ?></a>
			</nav>
			<div class="footer-meta">PIB: <?php echo esc_html( cc_shop( 'pib' ) ); ?> &nbsp;·&nbsp; <?php echo esc_html( cc_t( 'Matični broj' ) ); ?>: <?php echo esc_html( cc_shop( 'mb' ) ); ?></div>
			<div class="footer-small">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( cc_t( 'Cvećara Cveta Cvetić' ) ); ?> – <?php echo esc_html( cc_shop( 'address' ) ); ?> – <a href="<?php echo esc_attr( cc_shop( 'phoneHref' ) ); ?>"><?php echo esc_html( cc_shop( 'phone' ) ); ?></a></div>
		</div>
	</footer>
</div>
<div class="drawer" data-drawer aria-hidden="true">
	<div class="drawer-backdrop" data-menu-close></div>
	<div class="drawer-panel" role="dialog" aria-label="<?php echo esc_attr( cc_t( 'Meni' ) ); ?>">
		<div style="display:flex;justify-content:space-between;align-items:center">
			<span class="logo logo-sm"><?php echo cc_logo(); // phpcs:ignore ?></span>
			<button class="icon-btn" type="button" data-menu-close aria-label="<?php echo esc_attr( cc_t( 'Zatvori meni' ) ); ?>" style="width:48px;height:48px"><?php echo cc_icon( 'close' ); // phpcs:ignore ?></button>
		</div>
		<?php echo cc_lang_switcher( 'menu' ); // phpcs:ignore ?>
		<form action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search" style="margin-top:1rem"><input type="hidden" name="post_type" value="product"><input class="input" type="search" name="s" placeholder="<?php echo esc_attr( cc_t( 'Pretraga proizvoda…' ) ); ?>" aria-label="<?php echo esc_attr( cc_t( 'Pretraga proizvoda' ) ); ?>"></form>
		<ul>
			<?php foreach ( cc_nav_items() as $item ) : ?>
				<li><a href="<?php echo esc_url( $item[0] ); ?>"><?php echo esc_html( $item[1] ); ?></a></li>
				<?php if ( ! empty( $item[3] ) ) : ?>
					<li class="sub-list">
					<?php foreach ( cc_shop_cats() as $c ) : ?>
						<?php if ( get_term_by( 'slug', $c[0], 'product_cat' ) ) : ?><a href="<?php echo esc_url( cc_cat_url( $c[0] ) ); ?>"><?php echo esc_html( cc_t( $c[1] ) ); ?></a><?php endif; ?>
					<?php endforeach; ?>
					</li>
				<?php endif; ?>
			<?php endforeach; ?>
			<li><a href="<?php echo esc_url( cc_page_url( 'lista-zelja' ) ); ?>"><?php echo esc_html( cc_t( 'Lista želja' ) ); ?></a></li>
			<li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php echo esc_html( cc_t( 'Korpa' ) ); ?></a></li>
		</ul>
		<a class="btn btn-primary btn-block" href="<?php echo esc_attr( cc_shop( 'phoneHref' ) ); ?>"><?php echo cc_icon( 'phone' ); // phpcs:ignore ?><?php echo esc_html( cc_shop( 'phone' ) ); ?></a>
	</div>
</div>
<?php wp_footer(); ?>
</body>
</html>
