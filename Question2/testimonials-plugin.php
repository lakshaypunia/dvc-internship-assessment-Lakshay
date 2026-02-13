<?php
/**
 * Plugin Name: Testimonials Management System
 * Description: Custom testimonials system with shortcode display.
 * Version: 1.0
 * Author: Antigravity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * 🧩 PART A — Custom Post Type
 * Register 'testimonials' Custom Post Type.
 */
function dvc_register_testimonials_post_type() {
	$labels = array(
		'name'               => _x( 'Testimonials', 'post type general name', 'testimonials-plugin' ),
		'singular_name'      => _x( 'Testimonial', 'post type singular name', 'testimonials-plugin' ),
		'menu_name'          => _x( 'Testimonials', 'admin menu', 'testimonials-plugin' ),
		'name_admin_bar'     => _x( 'Testimonial', 'add new on admin bar', 'testimonials-plugin' ),
		'add_new'            => _x( 'Add New', 'testimonial', 'testimonials-plugin' ),
		'add_new_item'       => __( 'Add New Testimonial', 'testimonials-plugin' ),
		'new_item'           => __( 'New Testimonial', 'testimonials-plugin' ),
		'edit_item'          => __( 'Edit Testimonial', 'testimonials-plugin' ),
		'view_item'          => __( 'View Testimonial', 'testimonials-plugin' ),
		'all_items'          => __( 'All Testimonials', 'testimonials-plugin' ),
		'search_items'       => __( 'Search Testimonials', 'testimonials-plugin' ),
		'parent_item_colon'  => __( 'Parent Testimonials:', 'testimonials-plugin' ),
		'not_found'          => __( 'No testimonials found.', 'testimonials-plugin' ),
		'not_found_in_trash' => __( 'No testimonials found in Trash.', 'testimonials-plugin' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'testimonial' ),
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => null,
		'menu_icon'          => 'dashicons-testimonial',
		'supports'           => array( 'title', 'editor', 'thumbnail' ), // Featured Image support
		'show_in_rest'       => true, // Enable Gutenberg support
	);

	register_post_type( 'testimonials', $args );
}
add_action( 'init', 'dvc_register_testimonials_post_type' );

/**
 * 🧩 PART B — Custom Meta Fields (Meta Box)
 */

// Add Meta Box
function dvc_add_testimonial_meta_boxes() {
	add_meta_box(
		'dvc_testimonial_details',
		__( 'Testimonial Details', 'testimonials-plugin' ),
		'dvc_render_testimonial_meta_box',
		'testimonials',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'dvc_add_testimonial_meta_boxes' );

// Render Meta Box Content
function dvc_render_testimonial_meta_box( $post ) {
	// Add nonce for security and authentication.
	wp_nonce_field( 'dvc_save_testimonial_meta', 'dvc_testimonial_nonce' );

	// Retrieve existing values from the database.
	$client_name     = get_post_meta( $post->ID, '_dvc_client_name', true );
	$client_position = get_post_meta( $post->ID, '_dvc_client_position', true );
	$company_name    = get_post_meta( $post->ID, '_dvc_company_name', true );
	$rating          = get_post_meta( $post->ID, '_dvc_rating', true );
	?>
	<p>
		<label for="dvc_client_name"><?php _e( 'Client Name (Required)', 'testimonials-plugin' ); ?></label><br>
		<input type="text" name="dvc_client_name" id="dvc_client_name" value="<?php echo esc_attr( $client_name ); ?>" class="widefat" required>
	</p>
	<p>
		<label for="dvc_client_position"><?php _e( 'Client Position/Title', 'testimonials-plugin' ); ?></label><br>
		<input type="text" name="dvc_client_position" id="dvc_client_position" value="<?php echo esc_attr( $client_position ); ?>" class="widefat">
	</p>
	<p>
		<label for="dvc_company_name"><?php _e( 'Company Name', 'testimonials-plugin' ); ?></label><br>
		<input type="text" name="dvc_company_name" id="dvc_company_name" value="<?php echo esc_attr( $company_name ); ?>" class="widefat">
	</p>
	<p>
		<label for="dvc_rating"><?php _e( 'Rating', 'testimonials-plugin' ); ?></label><br>
		<select name="dvc_rating" id="dvc_rating" class="widefat">
			<option value=""><?php _e( 'Select Rating', 'testimonials-plugin' ); ?></option>
			<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
				<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $rating, $i ); ?>><?php echo esc_html( $i ); ?> Star<?php echo $i > 1 ? 's' : ''; ?></option>
			<?php endfor; ?>
		</select>
	</p>
	<?php
}

// Save Meta Box Data
function dvc_save_testimonial_meta( $post_id ) {
	// 🔒 Security Checks
	if ( ! isset( $_POST['dvc_testimonial_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( $_POST['dvc_testimonial_nonce'], 'dvc_save_testimonial_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Sanitize and Save Data
	if ( isset( $_POST['dvc_client_name'] ) ) {
		update_post_meta( $post_id, '_dvc_client_name', sanitize_text_field( $_POST['dvc_client_name'] ) );
	}
	if ( isset( $_POST['dvc_client_position'] ) ) {
		update_post_meta( $post_id, '_dvc_client_position', sanitize_text_field( $_POST['dvc_client_position'] ) );
	}
	if ( isset( $_POST['dvc_company_name'] ) ) {
		update_post_meta( $post_id, '_dvc_company_name', sanitize_text_field( $_POST['dvc_company_name'] ) );
	}
	if ( isset( $_POST['dvc_rating'] ) ) {
		update_post_meta( $post_id, '_dvc_rating', sanitize_text_field( $_POST['dvc_rating'] ) );
	}
}
add_action( 'save_post', 'dvc_save_testimonial_meta' );

/**
 * 🧩 PART C & D — Frontend Shortcode & Parameters
 * [testimonials count="3" orderby="date" order="DESC"]
 */
function dvc_testimonials_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'count'   => -1,
			'orderby' => 'date',
			'order'   => 'DESC',
		),
		$atts,
		'testimonials'
	);

	$args = array(
		'post_type'      => 'testimonials',
		'posts_per_page' => intval( $atts['count'] ),
		'orderby'        => sanitize_text_field( $atts['orderby'] ),
		'order'          => sanitize_text_field( $atts['order'] ),
	);

	$query = new WP_Query( $args );

	if ( ! $query->have_posts() ) {
		return '';
	}

	// Enqueue Assets only if shortcode is used
	dvc_enqueue_testimonial_assets();

	ob_start();
	?>
	<div class="dvc-testimonials-container">
		<div class="dvc-testimonials-wrapper">
			<?php while ( $query->have_posts() ) : $query->the_post(); 
				$post_id         = get_the_ID();
				$client_name     = get_post_meta( $post_id, '_dvc_client_name', true );
				$client_position = get_post_meta( $post_id, '_dvc_client_position', true );
				$company_name    = get_post_meta( $post_id, '_dvc_company_name', true );
				$rating          = get_post_meta( $post_id, '_dvc_rating', true );
			?>
				<div class="dvc-testimonial-card fade">
					<div class="dvc-testimonial-content">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="dvc-testimonial-image">
								<?php the_post_thumbnail( 'thumbnail' ); ?>
							</div>
						<?php endif; ?>
						
						<div class="dvc-testimonial-rating">
							<?php 
							if ( $rating ) {
								for ( $i = 1; $i <= 5; $i++ ) {
									echo $i <= $rating ? '<span class="dashicons dashicons-star-filled"></span>' : '<span class="dashicons dashicons-star-empty"></span>';
								}
							}
							?>
						</div>

						<div class="dvc-testimonial-text">
							<?php the_content(); ?>
						</div>

						<div class="dvc-testimonial-author">
							<h4><?php echo esc_html( $client_name ); ?></h4>
							<?php if ( $client_position || $company_name ) : ?>
								<p>
									<?php echo esc_html( $client_position ); ?>
									<?php if ( $client_position && $company_name ) echo ' - '; ?>
									<?php echo esc_html( $company_name ); ?>
								</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
		
		<!-- Navigation Buttons -->
		<button class="dvc-prev" aria-label="Previous Testimonial">&#10094;</button>
		<button class="dvc-next" aria-label="Next Testimonial">&#10095;</button>
	</div>
	<?php
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode( 'testimonials', 'dvc_testimonials_shortcode' );

/**
 * 🎨 Frontend Design & Logic (CSS/JS)
 * Enqueued via php to keep single file structure
 */
function dvc_enqueue_testimonial_assets() {
	// Register dummy handle to attach inline styles/scripts
	wp_register_style( 'dvc-testimonials-style', false );
	wp_enqueue_style( 'dvc-testimonials-style' );
	wp_enqueue_style( 'dashicons' ); // Ensure dashicons are loaded for stars

	$custom_css = "
		.dvc-testimonials-container {
			position: relative;
			max-width: 800px;
			margin: auto;
			overflow: hidden;
			padding: 20px 40px;
			background: #f9f9f9;
			border-radius: 8px;
			box-shadow: 0 4px 6px rgba(0,0,0,0.1);
			font-family: inherit;
		}
		.dvc-testimonials-wrapper {
			position: relative;
			min-height: 200px; /* layout stability */
		}
		.dvc-testimonial-card {
			display: none;
			width: 100%;
			text-align: center;
			animation: fadeEffect 0.8s;
		}
		.dvc-testimonial-card.active {
			display: block;
		}
		@keyframes fadeEffect {
			from {opacity: 0.4;}
			to {opacity: 1;}
		}
		.dvc-testimonial-image img {
			width: 80px;
			height: 80px;
			border-radius: 50%;
			object-fit: cover;
			margin-bottom: 15px;
			border: 3px solid #fff;
			box-shadow: 0 2px 4px rgba(0,0,0,0.1);
		}
		.dvc-testimonial-rating {
			color: #FFD700;
			margin-bottom: 10px;
		}
		.dvc-testimonial-text {
			font-style: italic;
			margin-bottom: 20px;
			color: #555;
			font-size: 1.1em;
			line-height: 1.6;
		}
		.dvc-testimonial-author h4 {
			margin: 0;
			color: #333;
			font-weight: bold;
		}
		.dvc-testimonial-author p {
			margin: 5px 0 0;
			font-size: 0.9em;
			color: #777;
		}
		/* Navigation */
		.dvc-prev, .dvc-next {
			cursor: pointer;
			position: absolute;
			top: 50%;
			width: auto;
			padding: 16px;
			margin-top: -22px;
			color: #888;
			font-weight: bold;
			font-size: 20px;
			transition: 0.3s ease;
			border-radius: 0 3px 3px 0;
			user-select: none;
			background: transparent;
			border: none;
			transform: translateY(-50%);
			z-index: 10;
		}
		.dvc-next {
			right: 0;
			border-radius: 3px 0 0 3px;
		}
		.dvc-prev {
			left: 0;
			border-radius: 3px 0 0 3px;
		}
		.dvc-prev:hover, .dvc-next:hover {
			background-color: rgba(0,0,0,0.1);
			color: #333;
		}
		@media (max-width: 600px) {
			.dvc-testimonials-container {
				padding: 20px 10px;
			}
			.dvc-prev, .dvc-next {
				padding: 10px;
			}
		}
	";
	wp_add_inline_style( 'dvc-testimonials-style', $custom_css );

	// Scripts
	wp_register_script( 'dvc-testimonials-script', false );
	wp_enqueue_script( 'dvc-testimonials-script' );
	
	$custom_js = "
		document.addEventListener('DOMContentLoaded', function() {
			var containers = document.querySelectorAll('.dvc-testimonials-container');
			
			containers.forEach(function(container) {
				var slides = container.querySelectorAll('.dvc-testimonial-card');
				var currentIndex = 0;
				
				if (slides.length === 0) return;
				
				// Show first slide
				slides[currentIndex].classList.add('active');
				
				var prevBtn = container.querySelector('.dvc-prev');
				var nextBtn = container.querySelector('.dvc-next');
				
				function showSlide(index) {
					// Hide all
					slides.forEach(function(slide) {
						slide.classList.remove('active');
					});
					// Show new
					slides[index].classList.add('active');
				}
				
				if (prevBtn) {
					prevBtn.addEventListener('click', function() {
						currentIndex--;
						if (currentIndex < 0) {
							currentIndex = slides.length - 1;
						}
						showSlide(currentIndex);
					});
				}
				
				if (nextBtn) {
					nextBtn.addEventListener('click', function() {
						currentIndex++;
						if (currentIndex >= slides.length) {
							currentIndex = 0;
						}
						showSlide(currentIndex);
					});
				}
			});
		});
	";
	wp_add_inline_script( 'dvc-testimonials-script', $custom_js );
}
