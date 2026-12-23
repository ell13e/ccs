<?php
/**
 * Theme setup: creates the site's pages, services, areas, articles and menus,
 * and sets Reading and permalinks.
 *
 * It fills in a new site once, from inc/site-content/. After that the words,
 * photos and menus belong to WordPress: a new version of the theme never
 * changes them, and neither does switching the theme off and on. The buttons
 * under Appearance > CCS Theme Setup can bring back something missing; they
 * don't change a page that is already there.
 *
 * @package CCS_WP_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CCS_Theme_Activation {

	const DEMO_META_KEY       = '_ccs_demo_content';
	const ITEM_IDS_OPTION     = 'ccs_site_content_ids'; // "page:faqs" => post ID, for everything created here.
	const MENUS_OPTION        = 'ccs_theme_activation_menus';
	const PAGE_IDS_OPTION     = 'ccs_theme_activation_page_ids';
	const CAREERS_PAGE_OPTION = 'ccs_careers_page_ids';
	const RUN_LOCK_OPTION     = 'ccs_theme_activation_lock'; // Provisioning mutex; see run_with_scope().

	/** Scope steps for run_with_scope(). */
	const SCOPES = array( 'general', 'pages', 'services', 'locations', 'news', 'menus', 'reading', 'permalinks' );

	/** The post type each content step creates. */
	const TYPES = array(
		'pages'     => 'page',
		'services'  => 'service',
		'locations' => 'location',
		'news'      => 'post',
	);

	/**
	 * Page IDs by slug, from ITEM_IDS_OPTION.
	 *
	 * @var array<string, int>
	 */
	private $page_ids = array();

	/**
	 * Constructor: hook activation and admin UI.
	 */
	public function __construct() {
		add_action( 'after_switch_theme', array( $this, 'run_once' ) );
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'handle_reset_request' ) );
		add_action( 'admin_init', array( $this, 'handle_populate_request' ) );
	}

	/**
	 * Fill in a new site when the theme is switched on. A site that already has
	 * its content is left as it is.
	 */
	public function run_once() {
		if ( ! get_option( self::PAGE_IDS_OPTION ) ) {
			$this->run();
		}
	}

	/**
	 * Run every setup step.
	 */
	public function run() {
		$this->run_with_scope( self::SCOPES );
	}

	/**
	 * Run setup steps. Used in full on activation, and in part from the Welcome Screen.
	 *
	 * @param array $scope Steps, from self::SCOPES.
	 */
	public function run_with_scope( array $scope ) {
		$scope = array_intersect( $scope, self::SCOPES );
		if ( empty( $scope ) ) {
			return;
		}

		/*
		 * One run at a time. Every step below is idempotent, which makes a
		 * second run safe, but not a concurrent one: after_switch_theme fires on
		 * the first request(s) after activation, and when several PHP workers
		 * take those requests at once each one runs this method in parallel.
		 * Each clears the (still empty) menus and then adds its own items, so
		 * the primary nav came out doubled, and on a six-worker WordPress
		 * Playground boot tripled: eighteen items running off both edges of the
		 * header. footer.php's dedupe of the area list was written around the
		 * same fault rather than fixing it. The lock fixes it at source; a
		 * worker that loses the race skips, because the winner is already doing
		 * exactly this work.
		 */
		if ( ! $this->acquire_run_lock() ) {
			return;
		}

		try {
			$this->run_scope_steps( $scope );
		} finally {
			$this->release_run_lock();
		}
	}

	/**
	 * Take the provisioning lock: one atomic INSERT IGNORE of an options row.
	 *
	 * The same pattern WordPress core uses for its own update lock
	 * (WP_Upgrader::create_lock(), which is not loaded on front-end requests,
	 * where after_switch_theme usually fires). add_option() cannot be used: it
	 * upserts, so two workers would both "succeed". A lock older than the
	 * timeout is treated as abandoned by a crashed run and taken over, with an
	 * UPDATE conditioned on the old value so only one worker can take it.
	 *
	 * @param int $timeout Seconds after which a held lock is considered stale.
	 * @return bool True if this request now holds the lock.
	 */
	private function acquire_run_lock( $timeout = 300 ) {
		global $wpdb;

		$now      = (string) time();
		$acquired = $wpdb->query(
			$wpdb->prepare(
				"INSERT IGNORE INTO `{$wpdb->options}` ( `option_name`, `option_value`, `autoload` ) VALUES ( %s, %s, 'no' )",
				self::RUN_LOCK_OPTION,
				$now
			)
		);
		if ( $acquired ) {
			return true;
		}

		$held_since = $wpdb->get_var(
			$wpdb->prepare( "SELECT `option_value` FROM `{$wpdb->options}` WHERE `option_name` = %s", self::RUN_LOCK_OPTION )
		);
		if ( null === $held_since || (int) $held_since > time() - (int) $timeout ) {
			return false;
		}

		return (bool) $wpdb->query(
			$wpdb->prepare(
				"UPDATE `{$wpdb->options}` SET `option_value` = %s WHERE `option_name` = %s AND `option_value` = %s",
				$now,
				self::RUN_LOCK_OPTION,
				$held_since
			)
		);
	}

	/**
	 * Release the provisioning lock.
	 */
	private function release_run_lock() {
		global $wpdb;
		$wpdb->delete( $wpdb->options, array( 'option_name' => self::RUN_LOCK_OPTION ) );
	}

	/**
	 * The provisioning steps for a scope. Only ever called with the run lock held.
	 *
	 * @param array $scope Steps, already validated against self::SCOPES.
	 */
	private function run_scope_steps( array $scope ) {
		if ( in_array( 'general', $scope, true ) ) {
			$this->ensure_general_settings();
		}
		if ( in_array( 'news', $scope, true ) ) {
			$this->remove_default_wordpress_content();
		}
		foreach ( self::TYPES as $step => $type ) {
			if ( in_array( $step, $scope, true ) ) {
				$this->ensure_items( $type );
			}
		}
		$this->store_page_ids();
		if ( in_array( 'menus', $scope, true ) ) {
			$this->ensure_menus();
		}
		if ( in_array( 'reading', $scope, true ) ) {
			$this->ensure_reading_settings();
		}
		if ( in_array( 'permalinks', $scope, true ) ) {
			$this->ensure_permalinks();
		}
	}

	/**
	 * The content index (inc/site-content/index.php).
	 *
	 * @return array<string, array>
	 */
	private function content() {
		static $content = null;
		if ( null === $content ) {
			$content = require THEME_DIR . '/inc/site-content/index.php';
		}
		return $content;
	}

	/**
	 * Create what is missing of one post type. What is already there is left alone.
	 *
	 * @param string $type Post type.
	 */
	private function ensure_items( $type ) {
		$ids = (array) get_option( self::ITEM_IDS_OPTION, array() );
		foreach ( $this->content()['posts'] as $key => $item ) {
			list( $item_type, $slug ) = explode( ':', $key );
			if ( $item_type !== $type ) {
				continue;
			}
			$parent = empty( $item['parent'] ) ? 0 : (int) ( $ids[ 'page:' . $item['parent'] ] ?? 0 );
			$post   = $this->find_item( (int) ( $ids[ $key ] ?? 0 ), $type, $slug, $parent );
			if ( ! $post || $this->is_core_privacy_draft( $post ) ) {
				// WordPress makes its own draft Privacy Policy on every install: that one is filled in and published.
				$post = $this->create_item( $type, $slug, $parent, $item, $post ? $post->ID : 0 );
				if ( ! $post ) {
					continue;
				}
				update_post_meta( $post->ID, self::DEMO_META_KEY, 1 );
			}
			$ids[ $key ] = $post->ID;
			update_option( self::ITEM_IDS_OPTION, $ids, false );
		}
	}

	/**
	 * An item already on the site: by the ID recorded when it was created (so a
	 * new address is no obstacle), or by its slug and parent.
	 *
	 * @param int    $id     Recorded ID, or 0.
	 * @param string $type   Post type.
	 * @param string $slug   Post name.
	 * @param int    $parent Parent page ID.
	 * @return WP_Post|null
	 */
	private function find_item( $id, $type, $slug, $parent ) {
		$post = $id ? get_post( $id ) : null;
		if ( $post instanceof WP_Post && $type === $post->post_type && 'trash' !== $post->post_status ) {
			return $post;
		}
		$found = get_posts(
			array(
				'post_type'      => $type,
				'name'           => $slug,
				'post_parent'    => $parent,
				'post_status'    => array( 'publish', 'future', 'draft', 'pending', 'private' ),
				'posts_per_page' => 1,
			)
		);
		return $found ? $found[0] : null;
	}

	/**
	 * Create one item, with its text, details and photos.
	 *
	 * @param string $type   Post type.
	 * @param string $slug   Post name.
	 * @param int    $parent Parent page ID.
	 * @param array  $item   Index entry.
	 * @param int    $id     An empty draft to fill in, or 0 for a new post.
	 * @return WP_Post|null
	 */
	private function create_item( $type, $slug, $parent, $item, $id = 0 ) {
		$now  = current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested -- post_date is in local time.
		$date = strtotime( $item['date'] ?? 'now', $now );
		// An article planned for after launch whose day has passed is published today, not back-dated.
		if ( ! empty( $item['planned'] ) && $date < $now ) {
			$date = $now;
		}
		$post = array(
			'post_type'    => $type,
			'post_name'    => $slug,
			'post_title'   => $item['title'],
			'post_excerpt' => $item['excerpt'] ?? '',
			'post_content' => $this->from_file( $this->content_file( $type, $slug ) ),
			'post_status'  => $date > $now ? 'future' : 'publish',
			'post_date'    => gmdate( 'Y-m-d H:i:s', $date ),
			'post_author'  => $this->get_author_id(),
			'post_parent'  => $parent,
			'menu_order'   => (int) ( $item['order'] ?? 0 ),
		);
		$id   = $id ? wp_update_post( wp_slash( array( 'ID' => $id ) + $post ), true ) : wp_insert_post( wp_slash( $post ), true );
		if ( is_wp_error( $id ) ) {
			return null;
		}
		if ( ! empty( $item['category'] ) ) {
			$term = $this->ensure_category( $item['category'] );
			if ( $term ) {
				wp_set_post_categories( $id, array( $term ), false );
			}
		}
		foreach ( $item['meta'] ?? array() as $key => $value ) {
			update_post_meta( $id, $key, wp_slash( $this->from_file( $value ) ) );
		}
		foreach ( array( 'photo' => '_thumbnail_id', 'share_photo' => '_ccs_seo_share_image' ) as $name => $key ) {
			$photo = isset( $item[ $name ] ) ? $this->import_photo( $item[ $name ] ) : 0;
			if ( $photo ) {
				update_post_meta( $id, $key, $photo );
			}
		}
		return get_post( $id );
	}

	/**
	 * An item's text, without the file's first line (which stops it being opened directly).
	 *
	 * @param string $type Post type.
	 * @param string $slug Post name.
	 * @return string
	 */
	private function content_file( $type, $slug ) {
		$file = THEME_DIR . '/inc/site-content/' . $type . '/' . $slug . '.php';
		$text = is_readable( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a theme file.
		return (string) substr( $text, (int) strpos( $text, "\n" ) + 1 );
	}

	/**
	 * Add one of the theme's photos to the media library, with its description.
	 *
	 * @param string $path Path in the theme.
	 * @return int Attachment ID, or 0.
	 */
	private function import_photo( $path ) {
		$about = $this->content()['photos'][ $path ] ?? array();
		$photo = $this->import_theme_image_as_attachment( $path, $about['title'] ?? '' );
		// Most descriptions come from the photo sheet (inc/theme-images.php); a few are only here.
		if ( $photo && ! empty( $about['alt'] ) && ! get_post_meta( $photo, '_wp_attachment_image_alt', true ) ) {
			update_post_meta( $photo, '_wp_attachment_image_alt', wp_slash( $about['alt'] ) );
		}
		return $photo;
	}

	/**
	 * Put the site's own address in place of {home}.
	 *
	 * @param mixed $value Text, or a list of texts.
	 * @return mixed
	 */
	private function from_file( $value ) {
		return map_deep( $value, static function ( $text ) {
			return is_string( $text ) ? str_replace( '{home}', untrailingslashit( home_url() ), $text ) : $text;
		} );
	}

	/**
	 * Get (or create) a category by slug, returning its term ID.
	 *
	 * @param string $slug Category slug, named in the content index.
	 * @return int Term ID, or 0 on failure.
	 */
	private function ensure_category( $slug ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( $term instanceof WP_Term ) {
			return (int) $term->term_id;
		}
		$made = wp_insert_term( $this->content()['categories'][ $slug ] ?? $slug, 'category', array( 'slug' => $slug ) );
		return is_wp_error( $made ) ? 0 : (int) $made['term_id'];
	}

	/**
	 * Whether a page is WordPress's own untouched Privacy Policy draft: the
	 * site's privacy page, still a draft, and never modified.
	 *
	 * @param WP_Post $page Page.
	 * @return bool
	 */
	private function is_core_privacy_draft( $page ) {
		return 'draft' === $page->post_status
			&& (int) get_option( 'wp_page_for_privacy_policy' ) === (int) $page->ID
			&& $page->post_modified_gmt === $page->post_date_gmt;
	}

	/**
	 * Load the page IDs, and save the lists the header and careers pages read.
	 */
	private function store_page_ids() {
		$this->page_ids = array();
		foreach ( (array) get_option( self::ITEM_IDS_OPTION, array() ) as $key => $id ) {
			if ( 0 === strpos( $key, 'page:' ) ) {
				$this->page_ids[ substr( $key, 5 ) ] = (int) $id;
			}
		}
		if ( ! $this->page_ids ) {
			return;
		}
		update_option( self::PAGE_IDS_OPTION, $this->page_ids );
		update_option( self::CAREERS_PAGE_OPTION, array_intersect_key( $this->page_ids, array_flip( array( 'careers', 'professional-development', 'current-vacancies', 'working-with-us' ) ) ) );
	}

	/**
	 * Is a site title/tagline still an untouched installer placeholder?
	 *
	 * Matching is trimmed and case-insensitive, and limited to a known placeholder
	 * list: anything a human has typed is left untouched.
	 *
	 * @param mixed $value Stored option value.
	 * @return bool True when the value is empty or a known placeholder.
	 */
	private static function is_placeholder_site_value( $value ) {
		if ( ! is_string( $value ) ) {
			return true;
		}

		$value = trim( $value );
		if ( $value === '' ) {
			return true;
		}

		$placeholders = array(
			'just another wordpress site',
			'my wordpress website',
			'my wordpress site',
			'my blog',
			'my site',
			'wordpress',
			'wordpress site',
			'site title',
			'blog',
		);

		return in_array( strtolower( $value ), $placeholders, true );
	}

	/**
	 * Set General settings from content guide (only if still at defaults).
	 */
	private function ensure_general_settings() {
		if ( self::is_placeholder_site_value( get_option( 'blogname', '' ) ) ) {
			update_option( 'blogname', 'Continuity of Care Services' );
		}
		if ( self::is_placeholder_site_value( get_option( 'blogdescription', '' ) ) ) {
			update_option( 'blogdescription', 'Home Care in Maidstone & Kent - Your Team, Your Time, Your Life' );
		}
		$admin_email = get_option( 'admin_email', '' );
		if ( $admin_email === '' || strpos( $admin_email, 'wordpress' ) !== false ) {
			update_option( 'admin_email', 'office@continuitycareservices.co.uk' );
		}

		/*
		 * British English. WordPress installs default to en_US, which then
		 * renders <html lang="en-US"> on a Kent care provider whose copy,
		 * spelling, currency and regulator are all British — a wrong locale
		 * signal for a business whose entire proposition is being local, and a
		 * wrong pronunciation hint for screen readers.
		 *
		 * Only applied when the option is still empty (the stored value for a
		 * default en_US install), so a deliberate choice of any other language
		 * is never overwritten. Guarded on the timezone too, for the same
		 * reason: UK offices should not be publishing UTC opening hours.
		 *
		 * WordPress ignores this when the en_GB files aren't installed;
		 * ccs_default_locale() (inc/header-footer-helpers.php) covers that.
		 */
		$this->ensure_author_display_name();

		if ( get_option( 'WPLANG', '' ) === '' ) {
			update_option( 'WPLANG', 'en_GB' );
		}
		if ( get_option( 'timezone_string', '' ) === '' ) {
			update_option( 'timezone_string', 'Europe/London' );
		}

		// The site's SEO lives in the CCS SEO plugin (inc/seo-bridge.php): switch it on if it's installed.
		if ( function_exists( 'ccs_activate_seo_plugin' ) ) {
			ccs_activate_seo_plugin();
		}
	}

	/**
	 * Trash WordPress's default "Hello world!" post and "Sample Page".
	 *
	 * Matched by the IDs WordPress assigns them on install (1 and 2) *and* by
	 * their content, then verified before removal: an install where someone has
	 * since edited post 1 into a real article must not lose it. Trashed rather
	 * than deleted, for the same reason as the de-duplication pass.
	 */
	private function remove_default_wordpress_content() {
		$candidates = array(
			1 => array( 'type' => 'post', 'title' => 'Hello world!' ),
			2 => array( 'type' => 'page', 'title' => 'Sample Page' ),
		);

		foreach ( $candidates as $id => $expected ) {
			$post = get_post( $id );
			if ( ! $post instanceof WP_Post ) {
				continue;
			}
			if ( $post->post_type !== $expected['type'] || $post->post_status === 'trash' ) {
				continue;
			}
			// Only remove it if it is still WordPress's untouched default.
			if ( strcasecmp( trim( $post->post_title ), $expected['title'] ) !== 0 ) {
				continue;
			}
			wp_trash_post( $id );
		}
	}

	/**
	 * Build the three menus from the content index and assign them.
	 */
	private function ensure_menus() {
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		$stored    = (array) get_option( self::MENUS_OPTION, array() );
		$built     = array();
		foreach ( $this->content()['menus'] as $location => $items ) {
			$menu_id = $this->get_or_create_menu( ucfirst( $location ), $location, $stored );
			if ( $menu_id ) {
				$this->fill_menu( $menu_id, $items );
			}
			$built[ $location ]     = $menu_id;
			$locations[ $location ] = $menu_id;
		}
		set_theme_mod( 'nav_menu_locations', $locations );
		update_option( self::MENUS_OPTION, $built );
	}

	/**
	 * Fill an empty menu. A link to something this site doesn't have is left out.
	 *
	 * @param int   $menu_id Menu term ID.
	 * @param array $items   Entries from the content index.
	 */
	private function fill_menu( $menu_id, $items ) {
		$ids     = (array) get_option( self::ITEM_IDS_OPTION, array() );
		$parents = array();
		foreach ( $items as $position => $item ) {
			$args = array(
				'menu-item-title'       => $item['label'],
				'menu-item-status'      => 'publish',
				'menu-item-position'    => $position + 1,
				'menu-item-parent-id'   => isset( $item['under'] ) ? ( $parents[ $item['under'] ] ?? 0 ) : 0,
				'menu-item-description' => $item['desc'] ?? '',
				'menu-item-classes'     => $item['class'] ?? '',
			);
			if ( isset( $item['to'] ) ) {
				if ( empty( $ids[ $item['to'] ] ) ) {
					continue;
				}
				$args['menu-item-type']      = 'post_type';
				$args['menu-item-object']    = strtok( $item['to'], ':' );
				$args['menu-item-object-id'] = (int) $ids[ $item['to'] ];
			} elseif ( isset( $item['archive'] ) ) {
				$args['menu-item-type']   = 'post_type_archive';
				$args['menu-item-object'] = $item['archive'];
			} else {
				$args['menu-item-type'] = 'custom';
				$args['menu-item-url']  = $this->from_file( $item['url'] );
			}
			$id = wp_update_nav_menu_item( $menu_id, 0, wp_slash( $args ) );
			if ( ! is_wp_error( $id ) && ! isset( $item['under'] ) ) {
				// An empty label shows the page's own title, so its children name that.
				$label             = $item['label'] ? $item['label'] : get_the_title( (int) ( $args['menu-item-object-id'] ?? 0 ) );
				$parents[ $label ] = (int) $id;
			}
		}
	}

	/**
	 * Get existing menu by location or name, or create one. Clears existing items so menu can be rebuilt.
	 *
	 * @param string $name     Menu name.
	 * @param string $location Theme location key.
	 * @param array  $stored   Stored term IDs from option.
	 * @return int Menu term_id.
	 */
	private function get_or_create_menu( $name, $location, $stored ) {
		if ( ! empty( $stored[ $location ] ) ) {
			$term = get_term( $stored[ $location ], 'nav_menu' );
			if ( $term && ! is_wp_error( $term ) ) {
				$this->clear_menu_items( $term->term_id );
				return (int) $term->term_id;
			}
		}

		$menus = wp_get_nav_menus();
		foreach ( $menus as $menu ) {
			if ( $menu->name === $name ) {
				$this->clear_menu_items( $menu->term_id );
				return (int) $menu->term_id;
			}
		}

		$term_id = wp_create_nav_menu( $name );
		return is_wp_error( $term_id ) ? 0 : (int) $term_id;
	}

	/**
	 * Remove all items from a nav menu.
	 *
	 * @param int $menu_id Nav menu term_id.
	 */
	private function clear_menu_items( $menu_id ) {
		$items = wp_get_nav_menu_items( $menu_id );
		if ( ! is_array( $items ) ) {
			return;
		}
		foreach ( $items as $item ) {
			wp_delete_post( (int) $item->ID, true );
		}
	}

	/**
	 * Give the seeding author a display name fit to appear as a byline: news
	 * articles print "By {author}" and publish a schema.org author node, and the
	 * WordPress default read "By admin".
	 *
	 * Only touched while it is still the username-derived default. Falls back to
	 * the business name, since these are updates published by the organisation.
	 */
	private function ensure_author_display_name() {
		$user_id = $this->get_author_id();
		if ( ! $user_id ) {
			return;
		}

		$user = get_userdata( $user_id );
		if ( ! $user instanceof WP_User ) {
			return;
		}

		$display  = trim( (string) $user->display_name );
		$defaults = array( '', strtolower( $user->user_login ), 'admin', 'administrator' );
		if ( ! in_array( strtolower( $display ), $defaults, true ) ) {
			return;
		}

		$name = get_option( 'blogname', '' );
		$name = is_string( $name ) && trim( $name ) !== '' ? trim( $name ) : 'Continuity of Care Services';

		wp_update_user( array(
			'ID'           => $user_id,
			'display_name' => $name,
		) );
	}

	/**
	 * Set Reading: static front page = Home, posts page = News & Updates.
	 */
	private function ensure_reading_settings() {
		if ( isset( $this->page_ids['home'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $this->page_ids['home'] );
		}
		if ( isset( $this->page_ids['news-and-updates'] ) ) {
			update_option( 'page_for_posts', $this->page_ids['news-and-updates'] );
		}
	}

	/**
	 * Set permalink structure to /%postname%/ and flush rules.
	 *
	 * Through $wp_rewrite->set_permalink_structure(), not update_option(). The
	 * option alone left the in-memory $wp_rewrite on the old (plain) structure,
	 * so the flush straight after rebuilt rules with no post rule at all: every
	 * blog post URL, and every unknown URL, parsed as the front page and
	 * redirect_canonical() sent it to the homepage with a 301. Pages, terms
	 * and the CPTs carry their own rules, which is why only posts broke.
	 */
	private function ensure_permalinks() {
		global $wp_rewrite;
		if ( get_option( 'permalink_structure' ) !== '/%postname%/' ) {
			$wp_rewrite->set_permalink_structure( '/%postname%/' );
			flush_rewrite_rules();
		}
	}

	/**
	 * Get first available admin user ID.
	 *
	 * @return int
	 */
	private function get_author_id() {
		$users = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
		return ! empty( $users ) ? (int) $users[0]->ID : 1;
	}

	/**
	 * Import a theme-bundled image into the media library, so it can be used as a
	 * real featured image (has_post_thumbnail(), get_the_post_thumbnail(), etc.)
	 * rather than a hardcoded <img> tag. Idempotent: re-running activation finds
	 * the same attachment by its recorded source path instead of duplicating it.
	 *
	 * @param string $relative_path Path relative to the theme root, e.g. 'assets/images/site-photos/foo.webp'.
	 * @param string $title         Optional attachment title.
	 * @return int Attachment ID, or 0 on failure.
	 */
	private function import_theme_image_as_attachment( $relative_path, $title = '' ) {
		$existing = get_posts( array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'meta_key'       => '_ccs_source_theme_path',
			'meta_value'     => $relative_path,
		) );
		if ( ! empty( $existing ) ) {
			return (int) $existing[0]->ID;
		}

		$source_path = get_template_directory() . '/' . $relative_path;
		if ( ! file_exists( $source_path ) ) {
			return 0;
		}

		$upload_dir = wp_upload_dir();
		if ( ! empty( $upload_dir['error'] ) ) {
			return 0;
		}

		$filename        = wp_unique_filename( $upload_dir['path'], wp_basename( $source_path ) );
		$destination     = trailingslashit( $upload_dir['path'] ) . $filename;
		$file_contents   = file_get_contents( $source_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if ( $file_contents === false || file_put_contents( $destination, $file_contents ) === false ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			return 0;
		}

		$filetype   = wp_check_filetype( $filename, null );
		$attach_id  = wp_insert_attachment(
			array(
				'post_mime_type' => $filetype['type'],
				'post_title'     => $title !== '' ? $title : preg_replace( '/\.[^.]+$/', '', $filename ),
				'post_content'   => '',
				'post_status'    => 'inherit',
				'post_author'    => $this->get_author_id(),
			),
			$destination
		);
		if ( is_wp_error( $attach_id ) || ! $attach_id ) {
			return 0;
		}

		if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
		}
		wp_update_attachment_metadata( $attach_id, wp_generate_attachment_metadata( $attach_id, $destination ) );
		update_post_meta( $attach_id, '_ccs_source_theme_path', $relative_path );

		return (int) $attach_id;
	}

	/**
	 * Register admin menu for Reset Demo Content.
	 * Skipped when CCS_Welcome_Screen is present (it registers "CCS Theme Setup" under Appearance).
	 */
	public function register_admin_menu() {
		if ( class_exists( 'CCS_Welcome_Screen' ) ) {
			return;
		}
		add_theme_page(
			__( 'Theme Setup', 'ccs-wp-theme' ),
			__( 'Theme Setup', 'ccs-wp-theme' ),
			'manage_options',
			'ccs-theme-setup',
			array( $this, 'render_setup_page' )
		);
	}

	/**
	 * Handle Populate (pages / services / locations / menus / entire) from Welcome Screen.
	 */
	public function handle_populate_request() {
		if ( ! isset( $_GET['ccs_populate'] ) || ! isset( $_GET['_wpnonce'] ) ) {
			return;
		}
		$scope = sanitize_text_field( wp_unslash( $_GET['ccs_populate'] ) );
		$allowed = array( 'pages', 'services', 'locations', 'news', 'menus', 'entire' );
		if ( ! in_array( $scope, $allowed, true ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'ccs_populate_' . $scope ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'ccs-wp-theme' ) );
		}
		if ( $scope === 'entire' ) {
			$this->run_with_scope( self::SCOPES );
		} elseif ( $scope === 'pages' ) {
			$this->run_with_scope( array( 'general', 'pages' ) );
		} elseif ( $scope === 'services' ) {
			$this->run_with_scope( array( 'services' ) );
		} elseif ( $scope === 'locations' ) {
			$this->run_with_scope( array( 'locations' ) );
		} elseif ( $scope === 'news' ) {
			$this->run_with_scope( array( 'news' ) );
		} else {
			$this->run_with_scope( array( 'menus', 'reading', 'permalinks' ) );
		}
		wp_safe_redirect( add_query_arg( 'ccs_populate_done', $scope, admin_url( 'themes.php?page=ccs-theme-setup' ) ) );
		exit;
	}

	/**
	 * Handle Reset Demo Content button (nonce + redirect).
	 */
	public function handle_reset_request() {
		if ( ! isset( $_GET['ccs_reset_demo'] ) || ! isset( $_GET['_wpnonce'] ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'ccs_reset_demo' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'ccs-wp-theme' ) );
		}
		$this->reset_demo_content();
		wp_safe_redirect( add_query_arg( 'ccs_demo_reset', '1', admin_url( 'themes.php?page=ccs-theme-setup' ) ) );
		exit;
	}

	/**
	 * Delete everything the theme created, and the menus, then set up again.
	 */
	private function reset_demo_content() {
		$ids = get_posts(
			array(
				'post_type'      => array_values( self::TYPES ),
				'post_status'    => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash' ),
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => self::DEMO_META_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- an admin action.
				'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		foreach ( $ids as $id ) {
			wp_delete_post( (int) $id, true );
		}
		foreach ( (array) get_option( self::MENUS_OPTION, array() ) as $menu_id ) {
			if ( $menu_id ) {
				wp_delete_nav_menu( (int) $menu_id );
			}
		}
		foreach ( array( self::MENUS_OPTION, self::PAGE_IDS_OPTION, self::CAREERS_PAGE_OPTION, self::ITEM_IDS_OPTION ) as $option ) {
			delete_option( $option );
		}
		$this->run();
	}

	/**
	 * Render Theme Setup admin page with Reset button.
	 */
	public function render_setup_page() {
		$reset_url = wp_nonce_url( add_query_arg( 'ccs_reset_demo', '1', admin_url( 'themes.php?page=ccs-theme-setup' ) ), 'ccs_reset_demo' );
		$message   = isset( $_GET['ccs_demo_reset'] ) ? __( 'Demo content has been reset and recreated.', 'ccs-wp-theme' ) : '';
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Theme Setup', 'ccs-wp-theme' ); ?></h1>
			<?php if ( $message ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $message ); ?></p></div>
			<?php endif; ?>
			<p><?php esc_html_e( 'On theme activation, the theme creates demo pages, service posts, menus, and configures Reading and permalinks. You can reset that demo content below and have it recreated.', 'ccs-wp-theme' ); ?></p>
			<p>
				<a href="<?php echo esc_url( $reset_url ); ?>" class="button button-primary" onclick="return confirm('<?php echo esc_js( __( 'This will delete all demo pages, the three care service posts, and the Primary/Footer menus, then recreate them. Continue?', 'ccs-wp-theme' ) ); ?>');"><?php esc_html_e( 'Reset Demo Content', 'ccs-wp-theme' ); ?></a>
			</p>
		</div>
		<?php
	}
}
