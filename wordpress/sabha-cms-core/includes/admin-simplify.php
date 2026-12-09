<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. Create / update the simplified "Isai Palli Manager" role for client staff.
 */
function taip_register_manager_role() {
	$caps = array(
		'read'                 => true,
		'upload_files'         => true,
		'edit_posts'           => true,
		'edit_others_posts'    => true,
		'edit_published_posts' => true,
		'publish_posts'        => true,
		'delete_posts'         => true,
		'delete_others_posts'  => true,
		'delete_published_posts' => true,
		'edit_pages'             => true,
	);

	$role = get_role( 'taip_manager' );
	if ( ! $role ) {
		add_role( 'taip_manager', 'Isai Palli Manager', $caps );
	} elseif ( $role->has_cap( 'taip_manage_settings' ) ) {
		$role->remove_cap( 'taip_manage_settings' );
	}
}
add_action( 'init', 'taip_register_manager_role' );

/**
 * 2. Disable Gutenberg Block Editor for Courses, News & Updates, and Faculty
 *    so editors get a clean, straightforward form instead of block toolbars.
 */
function taip_disable_gutenberg_for_cpts( $use_block_editor, $post_type ) {
	if ( in_array( $post_type, array( 'taip_course', 'taip_news', 'taip_faculty' ), true ) ) {
		return false;
	}
	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post_type', 'taip_disable_gutenberg_for_cpts', 10, 2 );

/**
 * 3. Simplify the WP Admin left sidebar:
 *    - Everyone: hide unused Posts and Comments.
 *    - Isai Palli Manager (non-admin): also hide Pages, Appearance, Plugins, Users, Tools, Settings.
 */
function taip_simplify_admin_menus() {
	remove_menu_page( 'edit.php' );          // Default Blog Posts
	remove_menu_page( 'edit-comments.php' ); // Comments

	if ( ! current_user_can( 'manage_options' ) ) {
		remove_menu_page( 'edit.php?post_type=page' );
		remove_menu_page( 'themes.php' );
		remove_menu_page( 'plugins.php' );
		remove_menu_page( 'users.php' );
		remove_menu_page( 'tools.php' );
		remove_menu_page( 'options-general.php' );
	}
}
add_action( 'admin_menu', 'taip_simplify_admin_menus', 999 );

/**
 * 4. Remove clutter from the top Admin Bar (+ New Post/Comment).
 */
function taip_simplify_admin_bar( $wp_admin_bar ) {
	$wp_admin_bar->remove_node( 'comments' );
	$wp_admin_bar->remove_node( 'new-post' );
	if ( ! current_user_can( 'manage_options' ) ) {
		$wp_admin_bar->remove_node( 'new-page' );
	}
}
add_action( 'admin_bar_menu', 'taip_simplify_admin_bar', 999 );

/**
 * 5. Replace default WordPress Dashboard widgets with a clean Quick Actions panel.
 */
function taip_clean_dashboard_widgets() {
	remove_action( 'welcome_panel', 'wp_welcome_panel' );
	remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
	remove_meta_box( 'dashboard_activity', 'dashboard', 'normal' );
	remove_meta_box( 'dashboard_right_now', 'dashboard', 'normal' );
	remove_meta_box( 'dashboard_site_health', 'dashboard', 'normal' );

	wp_add_dashboard_widget(
		'taip_quick_actions_widget',
		'Thiruvavaduthurai Adheenam Isai Palli — Quick Actions',
		'taip_render_dashboard_widget'
	);
}
add_action( 'wp_dashboard_setup', 'taip_clean_dashboard_widgets' );

function taip_render_dashboard_widget() {
	$news_count    = wp_count_posts( 'taip_news' )->publish ?? 0;
	$course_count  = wp_count_posts( 'taip_course' )->publish ?? 0;
	$faculty_count = wp_count_posts( 'taip_faculty' )->publish ?? 0;
	$inquiry_count = wp_count_posts( 'inquiry' )->publish ?? 0;
	?>
	<div style="padding:4px 0;">
		<p style="margin-top:0;color:#5a4636;">Manage your website content from one simple place:</p>

		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px;margin-bottom:18px;">
			<div style="background:#fff9ec;border:1px solid #d99b26;border-radius:8px;padding:12px;text-align:center;">
				<strong style="font-size:20px;color:#8B1420;display:block;"><?php echo (int) $news_count; ?></strong>
				<span style="font-size:12px;color:#5a4636;">News &amp; Updates</span>
			</div>
			<div style="background:#fff9ec;border:1px solid #d99b26;border-radius:8px;padding:12px;text-align:center;">
				<strong style="font-size:20px;color:#8B1420;display:block;"><?php echo (int) $course_count; ?></strong>
				<span style="font-size:12px;color:#5a4636;">Courses</span>
			</div>
			<div style="background:#fff9ec;border:1px solid #d99b26;border-radius:8px;padding:12px;text-align:center;">
				<strong style="font-size:20px;color:#8B1420;display:block;"><?php echo (int) $faculty_count; ?></strong>
				<span style="font-size:12px;color:#5a4636;">Faculty</span>
			</div>
			<div style="background:#fff9ec;border:1px solid #d99b26;border-radius:8px;padding:12px;text-align:center;">
				<strong style="font-size:20px;color:#8B1420;display:block;"><?php echo (int) $inquiry_count; ?></strong>
				<span style="font-size:12px;color:#5a4636;">Inquiries</span>
			</div>
		</div>

		<div style="display:flex;flex-wrap:wrap;gap:8px;">
			<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=taip_news' ) ); ?>" class="button button-primary">+ Add News &amp; Updates</a>
			<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=taip_course' ) ); ?>" class="button">+ Add Course</a>
			<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=taip_faculty' ) ); ?>" class="button">+ Add Faculty</a>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=inquiry' ) ); ?>" class="button">View Inquiries</a>
			<?php if ( current_user_can( 'manage_options' ) ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=sabha-brand-settings' ) ); ?>" class="button">Isai Palli Settings</a>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
