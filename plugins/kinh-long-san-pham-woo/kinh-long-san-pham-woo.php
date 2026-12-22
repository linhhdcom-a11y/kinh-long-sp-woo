<?php
/**
 * Plugin Name: Kính Lỏng Sản Phẩm Woo
 * Description: Thay giao diện thẻ sản phẩm WooCommerce bằng phong cách Liquid Glass trên các vòng lặp chuẩn, bao gồm danh mục và widget Elementor dùng template WooCommerce.
 * Version: 1.1.0
 * Author: VIN SPORT
 * Text Domain: kinh-long-san-pham-woo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class KLSW_Product_Cards {
	const VERSION = '1.1.0';
	const OPTION  = 'klsw_product_cards_enabled';

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_filter( 'wc_get_template_part', array( $this, 'locate_product_template' ), 99, 3 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	public function is_enabled() {
		return 'yes' === get_option( self::OPTION, 'yes' );
	}

	public function admin_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'Kính Lỏng Sản Phẩm', 'kinh-long-san-pham-woo' ),
			__( 'Kính Lỏng Sản Phẩm', 'kinh-long-san-pham-woo' ),
			'manage_woocommerce',
			'klsw-product-cards',
			array( $this, 'settings_page' )
		);
	}

	public function register_settings() {
		register_setting(
			'klsw_product_cards_group',
			self::OPTION,
			array(
				'type'              => 'string',
				'sanitize_callback' => static function ( $value ) {
					return 'yes' === $value ? 'yes' : 'no';
				},
				'default'           => 'yes',
			)
		);
	}

	public function settings_page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Kính Lỏng Sản Phẩm Woo', 'kinh-long-san-pham-woo' ); ?></h1>
			<p><?php esc_html_e( 'Dùng một mẫu thẻ Liquid Glass chung cho danh mục, cửa hàng và các vòng lặp sản phẩm chuẩn của WooCommerce/Elementor.', 'kinh-long-san-pham-woo' ); ?></p>
			<form method="post" action="options.php">
				<?php settings_fields( 'klsw_product_cards_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Thay giao diện thẻ sản phẩm', 'kinh-long-san-pham-woo' ); ?></th>
						<td>
							<label>
								<input type="hidden" name="<?php echo esc_attr( self::OPTION ); ?>" value="no">
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>" value="yes" <?php checked( $this->is_enabled() ); ?>>
								<?php esc_html_e( 'Bật giao diện Kính Lỏng cho các vòng lặp sản phẩm', 'kinh-long-san-pham-woo' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'Áp dụng cho danh mục/cửa hàng và widget Elementor sử dụng template content-product.php của WooCommerce. Khi tắt, theme sẽ dùng template mặc định.', 'kinh-long-san-pham-woo' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Replace WooCommerce's shared product-loop template.
	 *
	 * This catches standard archive loops and Elementor product widgets that
	 * render products through wc_get_template_part( 'content', 'product' ).
	 */
	public function locate_product_template( $template, $slug, $name ) {
		if ( ! $this->is_enabled() || 'content' !== $slug || 'product' !== $name ) {
			return $template;
		}

		$plugin_template = plugin_dir_path( __FILE__ ) . 'templates/content-product.php';

		return is_readable( $plugin_template ) ? $plugin_template : $template;
	}

	/**
	 * Render the list item wrapper expected by WooCommerce product grids.
	 */
	public function render_loop_item() {
		global $product;

		if ( ! $product instanceof WC_Product ) {
			return;
		}
		?>
		<li <?php wc_product_class( 'klsw-product-item', $product ); ?>>
			<?php $this->render_card(); ?>
		</li>
		<?php
	}

	public function render_card() {
		global $product;

		if ( ! $product instanceof WC_Product ) {
			return;
		}

		$product_id   = $product->get_id();
		$link         = get_permalink( $product_id );
		$image_id     = $product->get_image_id();
		$gallery      = $product->get_gallery_image_ids();
		$second_id    = ! empty( $gallery ) ? absint( $gallery[0] ) : 0;
		$title        = $product->get_name();
		$rating       = (float) $product->get_average_rating();
		$rating_count = (int) $product->get_rating_count();
		$review_count = (int) $product->get_review_count();
		?>
		<article class="klsw-card">
			<a class="klsw-card__media" href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
				<?php if ( $product->is_on_sale() ) : ?>
					<span class="klsw-card__sale"><?php esc_html_e( 'Ưu đãi', 'kinh-long-san-pham-woo' ); ?></span>
				<?php endif; ?>
				<span class="klsw-card__image klsw-card__image--primary">
					<?php
					if ( $image_id ) {
						echo wp_get_attachment_image( $image_id, 'woocommerce_thumbnail', false, array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					} else {
						echo wc_placeholder_img( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</span>
				<?php if ( $second_id ) : ?>
					<span class="klsw-card__image klsw-card__image--secondary">
						<?php echo wp_get_attachment_image( $second_id, 'woocommerce_thumbnail', false, array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
				<?php endif; ?>
			</a>

			<div class="klsw-card__body">
				<a class="klsw-card__title" href="<?php echo esc_url( $link ); ?>">
					<?php echo esc_html( $title ); ?>
				</a>

				<div class="klsw-card__price">
					<?php
					$price_html = $product->get_price_html();
					echo $price_html ? wp_kses_post( $price_html ) : '<span class="klsw-card__contact">' . esc_html__( 'Liên hệ', 'kinh-long-san-pham-woo' ) . '</span>';
					?>
				</div>

				<?php if ( $rating_count > 0 && $review_count > 0 ) : ?>
					<div class="klsw-card__rating" aria-label="<?php echo esc_attr( sprintf( __( 'Đánh giá %1$s trên 5, %2$d lượt đánh giá', 'kinh-long-san-pham-woo' ), number_format_i18n( $rating, 1 ), $review_count ) ); ?>">
						<span class="klsw-card__stars" aria-hidden="true"><?php echo wp_kses_post( wc_get_rating_html( $rating, $rating_count ) ); ?></span>
						<span class="klsw-card__count">(<?php echo esc_html( number_format_i18n( $review_count ) ); ?>)</span>
					</div>
				<?php endif; ?>
			</div>
		</article>
		<?php
	}

	public function enqueue_assets() {
		if ( is_admin() || ! $this->is_enabled() ) {
			return;
		}

		wp_enqueue_style(
			'klsw-product-cards',
			plugin_dir_url( __FILE__ ) . 'assets/css/product-cards.css',
			array(),
			self::VERSION
		);
	}
}

add_action(
	'plugins_loaded',
	static function () {
		if ( class_exists( 'WooCommerce' ) ) {
			$plugin = new KLSW_Product_Cards();
			$GLOBALS['klsw_product_cards_instance'] = $plugin;
		}
	}
);
