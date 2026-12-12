<?php
/**
 * future functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package future
 */

// define( 'FTR_VERSION', '1.0.0' );
define( 'FTR_VERSION', time() );
define( 'FTR_PATH', get_template_directory() );
define( 'FTR_URI', get_template_directory_uri() );

require FTR_PATH . '/inc/core-functions.php';
require FTR_PATH . '/inc/acf.php';
require FTR_PATH . '/acf-gutenberg/block-definitions.php';
require FTR_PATH . '/admin-menu-setting.php';

require FTR_PATH . '/shortcode/second-menu.php';
require FTR_PATH . '/shortcode/spp-menu.php';

require FTR_PATH . '/shortcode/create-form.php';
require FTR_PATH . '/shortcode/form/tidak_mengikuti_kbm.php';
require FTR_PATH . '/shortcode/form/pengajuan_ppl.php';
require FTR_PATH . '/shortcode/form/pengajuan_penelitian.php';
require FTR_PATH . '/shortcode/form/kelakuan_baik.php';
require FTR_PATH . '/shortcode/form/tamu_mahad.php';
require FTR_PATH . '/shortcode/form/pulang_santri_mahad.php';



/**
 * Enqueue scripts and styles.
 */
function future_scripts() {
	wp_enqueue_style( 'future', get_stylesheet_uri(), [], FTR_VERSION );
	wp_style_add_data( 'future', 'rtl', 'replace' );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// wp_enqueue_style( 'future-style', FTR_URI . '/assets/dist/main.css', [], FTR_VERSION );
	// wp_enqueue_script( 'future-script', FTR_URI . '/assets/dist/main.bundle.js', [], FTR_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'future_scripts' );

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function future_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on future, use a find and replace
		* to change 'future' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'future', FTR_PATH . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		[
			'menu-1'      => esc_html__( 'Primary', 'future' ),
			'second-menu' => esc_html__( 'Second Menu', 'future' ),
			'spp-menu'    => esc_html__( 'SPP Menu', 'future' ),
		]
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'future_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'future_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function future_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'future_content_width', 640 );
}
add_action( 'after_setup_theme', 'future_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function future_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'future' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'future' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'future_widgets_init' );

// svg.
add_filter( 'upload_mimes', function( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';

	return $mimes;
} );

/**
 * Implement the Custom Header feature.
 */
require FTR_PATH . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require FTR_PATH . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require FTR_PATH . '/inc/template-functions.php';

/**
 * Functions grid template campres.
 */
// require FTR_PATH . '/template-parts/content-filter-template.php';

/**
 * Customizer additions.
 */
require FTR_PATH . '/inc/customizer.php';

/**
 * filter content.
 */
// require FTR_PATH . '/template-parts/content-filter.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require FTR_PATH . '/inc/jetpack.php';
}


add_action( 'enqueue_block_editor_assets', 'my_admin_style' );
function my_admin_style() {
    $style_version = filemtime( FTR_PATH . '/dist/css/main.css' );
    $script_version = filemtime( FTR_PATH . '/dist/js/main.bundle.js' );

    wp_enqueue_style( 'style-global', FTR_URI . '/dist/css/main.css', array(), $style_version );
    wp_enqueue_script( 'script-global', FTR_URI . '/dist/js/main.bundle.js', array(), $script_version );
}


function sidebar_set() {
	$text_head    = get_field( 'text_head', 'option' );
	$sidebar_post = get_field( 'sidebar_post', 'option' );
	echo '<div class="text-head heading5">' . $text_head . '</div>';
	echo '<div class="sidebar-single">';
	if ( $sidebar_post ) {
		foreach ( $sidebar_post as $post ) {

			$get_id = $post->ID;
			$title  = get_the_title( $get_id );
			$url    = get_permalink( $get_id );
			$category = category_post( $get_id );

			?>
			<div class="item-post-sidebar">
				<?php echo $category; ?>
				<h3><a href="<?php echo $url; ?>"><?php echo $title; ?></a></h3>
			</div>
			<?php

		}
	}
	echo '</div>';
}


function head_title( $template ) {
	$title2 = '';
	$title  = '';

	if ( $template == 'archive' ) {
		$archive     = get_the_archive_title();
		$title_parts = explode( ':', $archive );

		$title  .= $title_parts[1];
		$title2 .= $title_parts[1];
	} 
	if ( $template == 'page' ) {
		$title  .= get_the_title();
		$title2 .= get_the_title();
	}
	if ( $template == 'search' ) {
		$title  .= 'Search Results for: <span>' . get_search_query() . '</span>';
		$title2 .= get_search_query();

	}
	?>
	<div class="head-page">
		<div class="mts-container">
			<h1><?php echo $title; ?></h1>
			<div class="nav-page">
				<a href="/">Home</a>
				<span><?php echo $title2; ?></span>
			</div>
		</div>
	</div>
	<?php
}


function category_post( $id ) {
	$item_category = '';
	$category = get_the_category( $id );

	if ( $category ) {
		foreach ( $category as $cat ) {
			$id_cat    = $cat->term_id;
			$name_cat  = $cat->name;
			$url_cat   = get_category_link( $id_cat );
			$class     = '';

			if ( $cat->slug == 'event' ) {
				$class .= 'red'; 
			}
			if ( $cat->slug == 'informasi' ) {
				$class .= 'blue'; 
			}
			if ( $cat->slug == 'news' ) {
				$class .= 'green'; 
			}

			$item_category .= '<a href="' . $url_cat . '" class="item-category ' . $class . '">' . $name_cat .  '</a>';
		}
	}

	$html = '<div class="category-post">' . $item_category . '</div>';
	return $html;
}

add_filter('show_admin_bar', function($show) {
  if (is_page('cek-kelulusan')) {
    return false;
  }
  return $show;
});


function check_passed() {
	if (function_exists('mts_check_rate_limit') && !mts_check_rate_limit('check_passed', 15, 300)) {
		wp_send_json([
			'login'       => false,
			'content'     => '',
			'responError' => 'Terlalu banyak percobaan. Silakan coba lagi beberapa menit.',
			'nisnError'   => true,
			'passError'   => false,
			'date'        => date('Y-m-d H:i:s'),
		]);
	}

	$nisn = isset($_POST['nisn']) ? sanitize_text_field(wp_unslash($_POST['nisn'])) : '';
	$password = isset($_POST['password']) ? sanitize_text_field(wp_unslash($_POST['password'])) : '';
	$post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;

	if ($post_id <= 0 || get_post_type($post_id) !== 'data-kelulusan' || get_post_status($post_id) !== 'publish') {
		wp_send_json([
			'login'       => false,
			'content'     => '',
			'responError' => 'Data kelulusan tidak valid.',
			'nisnError'   => true,
			'passError'   => false,
			'date'        => date('Y-m-d H:i:s'),
		]);
	}

	$data = get_field('data_siswa', $post_id);
	$data = is_array($data) ? $data : [];

	date_default_timezone_set("Asia/Jakarta");
	$countDownRaw = get_field('accessible_date', $post_id);
	$dateUTC = new DateTime($countDownRaw, new DateTimeZone('UTC'));
	$dateUTC->setTimezone(new DateTimeZone('Asia/Jakarta'));
	$countDown = $dateUTC->getTimestamp();
	$now = time();
	$isActive = false;
	if ($now >= $countDown) {
		$isActive = true;
	}

	$ttlField = "";
	$nisnField = "";
	$nameField = "";
	$status = "";

	$passed = true;
	$login = false;

	$responError = "";
	$nisnError = false;
	$passError = false;

	foreach ($data as $key => $value) {
		if ((string) ($value['nisn'] ?? '') === $nisn && (string) ($value['password'] ?? '') === $password) {
			$login = true;
			$status = (string) ($value['status'] ?? '');
			$nameField = (string) ($value['nama'] ?? '');
			$nisnField = (string) ($value['nisn'] ?? '');
			$ttlField = (string) ($value['tempat_tanggal_lahir'] ?? '');

			if ($status === "Tidak Lulus") {
				$passed = false;
			}
			break;
		} else {
			$login = false;
		}
	}

	if (!$login) {
    $nisnMatch = false;
    foreach ($data as $value) {
			if ((string) ($value['nisn'] ?? '') === $nisn) {
				$nisnMatch = true;
				if ((string) ($value['password'] ?? '') !== $password) {
					$passError = true;
					$responError = "Password salah";
				}
				break;
			}
    }

    if (!$nisnMatch) {
			$nisnError = true;
			$responError = "NISN tidak terdaftar";
    }
	}

	$homeUrl = esc_url(get_template_directory_uri());
	$checkPassed = $passed ? "" : "no-passed";
	$statusText = $passed ? "Selamat Anda Dinyatakan Lulus" : "Maaf Anda Dinyatakan Tidak Lulus";
	$safeName = esc_html($nameField);
	$safeNisn = esc_html($nisnField);
	$safeStatus = esc_html($status);
	$safeTtl = esc_html($ttlField);
	$content = <<<HTML
	<div class="success-login">
		<div class="success-header {$checkPassed}">
			<div id="lottie-animation"></div>
			<div id="lottie-animation-2"></div>
		</div>
		<div class="status-text {$checkPassed}">{$statusText}</div>
		<div class="success-content">
			<div class="item">
				<div class="label">Nama</div>
				<h2>{$safeName}</h2>
			</div>
			<div class="item">
				<div class="label">NISN</div>
				<div class="nomer-nisn">{$safeNisn}</div>
			</div>
			<div class="item">
				<div class="label">Status</div>
				<p>{$safeStatus}</p>
			</div>
			<div class="item">
				<div class="label">TTL</div>
				<p>{$safeTtl}</p>
			</div>
		</div>
		<div class="success-footer">
			<img src="https://madsanampo.sch.id/wp-content/uploads/2024/01/Logo-mts.svg" alt="logo">
			<div class="text">Madrasah Tsanawiyah Negeri 6 Tahun Ajaran 2024/2025</div>
		</div>
	</div>

	<script>
		const containerLottie = document.getElementById("lottie-animation");
		const containerLottie2 = document.getElementById("lottie-animation-2");
		const anim = lottie.loadAnimation({
			container: containerLottie,
			renderer: "svg",
			loop: true,
			autoplay: true,
			path: "{$homeUrl}/app-passed/assets/animation.json"
		});
		const anim2 = lottie.loadAnimation({
			container: containerLottie2,
			renderer: "svg",
			loop: false,
			autoplay: true,
			path: "{$homeUrl}/app-passed/assets/no2.json"
		});
		anim.setSpeed(0.4);
	</script>
HTML;

	$dateAcessContent = <<<HTML
	<div class="countdown-content">
		<div class="text">
			<h2>Informasi keterangan Kelulusan bisa di akses <span class="count"></span> lagi</h2>
			<div class="success-footer">
				<img src="https://madsanampo.sch.id/wp-content/uploads/2024/01/Logo-mts.svg" alt="logo">
				<div class="text">Madrasah Tsanawiyah Negeri 6 Tahun Ajaran 2024/2025</div>
			</div>
		</div>
	</div>
HTML;

	$isDisplayContent = $isActive ? $content : $dateAcessContent;
	$response = [
		'login'  => $login,
		'content' => $isDisplayContent,
		'responError' => $responError,
		'nisnError' => $nisnError,
		'passError' => $passError,
		'date' => date("Y-m-d H:i:s", $countDown),
	];
	wp_send_json($response);
	exit;
}
add_action('wp_ajax_check_passed', 'check_passed');
add_action('wp_ajax_nopriv_check_passed', 'check_passed');

add_action('add_meta_boxes', function () {
	global $post;
	$post_type = get_post_type($post);

	if ($post_type === 'data-kelulusan') {
		add_meta_box(
			'csv_import_box',
			'Import Data Siswa',
			'csv_import_callback',
			'data-kelulusan',
			'side',
			'default'
		);
	}
});

function csv_import_callback($post) {
	?>
	<input type="file" id="csv_file_input" accept=".csv" style="margin-bottom: 10px;">
	<button type="button" class="button button-primary" id="import_csv_button">Import CSV</button>
	<p id="import_status" style="margin-top: 10px;"></p>
	<?php
}

add_action('admin_enqueue_scripts', function ($hook) {
	if ($hook === 'post.php' || $hook === 'post-new.php') {
		wp_enqueue_script('csv-import-script', get_template_directory_uri() . '/js/csv-import.js', ['jquery'], null, true);
		wp_localize_script('csv-import-script', 'csv_import', [
			'ajax_url' => admin_url('admin-ajax.php'),
			'nonce' => wp_create_nonce('csv_import_nonce')
		]);
	}
});

add_action('wp_ajax_import_csv_data', 'handle_import_csv_data');
function handle_import_csv_data() {
	if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'csv_import_nonce')) {
		wp_send_json_error(['message' => 'Nonce tidak valid']);
	}

	if (!isset($_POST['post_id']) || !isset($_FILES['csv'])) {
		wp_send_json_error(['message' => 'Data tidak lengkap']);
	}

	$post_id = intval($_POST['post_id']);
	if ($post_id <= 0 || !current_user_can('edit_post', $post_id) || get_post_type($post_id) !== 'data-kelulusan') {
		wp_send_json_error(['message' => 'Tidak memiliki izin'], 403);
	}

	$csv_name = (string) ($_FILES['csv']['name'] ?? '');
	$csv_file = (string) ($_FILES['csv']['tmp_name'] ?? '');
	$csv_ext  = strtolower(pathinfo($csv_name, PATHINFO_EXTENSION));

	if ($csv_ext !== 'csv' || $csv_file === '' || !is_uploaded_file($csv_file)) {
		wp_send_json_error(['message' => 'File CSV tidak valid']);
	}

	$handle = fopen($csv_file, 'r');
  if (!$handle) {
    return json_encode(['error' => 'Tidak bisa membuka file']);
  }

  $delimiter = ';';
  $header = fgetcsv($handle, 0, $delimiter);
  if (!$header) {
    return json_encode(['error' => 'Tidak bisa baca header CSV']);
  }

  $header = array_map('trim', $header);

  $data = [];
  while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
    $row = array_map('trim', $row);
    if (count($row) !== count($header)) {
        continue;
    }
    $data[] = array_combine($header, $row);
  }

  fclose($handle);
	delete_field('data_siswa', $post_id);
	$repeater_data = [];

	foreach ($data as $row) {
		$password = trim($row['password']);
    if (empty($password)) {
        $password = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    }

		$repeater_data[] = [
			'nama' => sanitize_text_field($row['nama']),
			'tempat_tanggal_lahir' => sanitize_text_field($row['ttl']),
			'nisn' => sanitize_text_field($row['nisn']),
			'status' => sanitize_text_field($row['status'] == 'Lulus' ? 'lulus' : 'tidak-lulus'),
			'password' => sanitize_text_field($password),
		];
	}

	update_field('data_siswa', $repeater_data, $post_id);
	wp_send_json_success(['message' => 'Import berhasil']);
}

function convert_csv_path_to_json($csv_path) {
  if (!file_exists($csv_path)) {
    return json_encode(['error' => 'File tidak ditemukan']);
  }

  $handle = fopen($csv_path, 'r');
  if (!$handle) {
    return json_encode(['error' => 'Tidak bisa membuka file']);
  }

  $delimiter = ';';
  $header = fgetcsv($handle, 0, $delimiter);
  if (!$header) {
    return json_encode(['error' => 'Tidak bisa baca header CSV']);
  }

  $header = array_map('trim', $header);

  $data = [];
  while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
    $row = array_map('trim', $row);
    if (count($row) !== count($header)) {
        continue;
    }
    $data[] = array_combine($header, $row);
  }

  fclose($handle);
  return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}

add_action('add_meta_boxes', function () {
	global $post;
	$post_type = get_post_type($post);

	if ($post_type === 'data-kelulusan') {
		add_meta_box(
			'csv_export_box',
			'Export Data Siswa',
			'export_repeater_callback',
			'data-kelulusan',
			'side',
			'default'
		);
	}
});

function export_repeater_callback($post) {
	?>
	<form method="post" action="" target="_blank">
		<input type="hidden" name="export_repeater_nonce" value="<?php echo wp_create_nonce('export_repeater_nonce'); ?>">
		<input type="hidden" name="post_id" value="<?php echo $post->ID; ?>">
		<button type="submit" name="export_repeater" class="button button-secondary">Export ke CSV</button>
	</form>
	<?php
}

function mts_sanitize_csv_cell($value): string {
	$str = (string) $value;
	if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str)) {
		return "'" . $str;
	}
	return $str;
}

add_action('admin_init', function () {
	if (isset($_POST['export_repeater'])) {
		if (!isset($_POST['export_repeater_nonce']) || !wp_verify_nonce($_POST['export_repeater_nonce'], 'export_repeater_nonce')) {
			wp_die('Nonce tidak valid');
		}

		$post_id = intval($_POST['post_id'] ?? 0);
		if (!$post_id || !current_user_can('edit_post', $post_id) || get_post_type($post_id) !== 'data-kelulusan') {
			wp_die('Tidak memiliki izin atau Post ID tidak valid');
		}

		$data_siswa = get_field('data_siswa', $post_id);
		if (empty($data_siswa)) {
			wp_die('Data kosong');
		}

		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename=data_siswa_export_' . $post_id . '.csv');

		$output = fopen('php://output', 'w');
		fputcsv($output, ['Nama', 'Tempat & Tanggal Lahir', 'NISN', 'Status', 'Password']);

		foreach ($data_siswa as $row) {
			fputcsv($output, [
				mts_sanitize_csv_cell($row['nama'] ?? ''),
				mts_sanitize_csv_cell($row['tempat_tanggal_lahir'] ?? ''),
				mts_sanitize_csv_cell($row['nisn'] ?? ''),
				mts_sanitize_csv_cell($row['status'] ?? ''),
				mts_sanitize_csv_cell($row['password'] ?? ''),
			]);
		}

		fclose($output);
		exit;
	}
});

add_filter('use_block_editor_for_post_type', 'nonaktifkan_gutenberg_tipe_tertentu', 10, 2);
function nonaktifkan_gutenberg_tipe_tertentu($use_block_editor, $post_type) {
	if ($post_type === 'data-surve' || $post_type === 'buku-tamu') {
		return false;
	}
	return $use_block_editor;
}

add_action('restrict_manage_posts', 'add_download_excel_surve');
function add_download_excel_surve($post_type) {
	if ($post_type === 'data-surve') {
		$download_url = wp_nonce_url(
			add_query_arg(array('action' => 'download_data_surve_excel'), admin_url('admin-ajax.php')),
			'download_surve_nonce'
		);
		echo '<a href="' . esc_url($download_url) . '" class="button button-primary" style="margin-left: 5px; margin-right: 5px;">📥 Download Data Excel</a>';
	}
}

add_action('wp_ajax_download_data_surve_excel', 'proses_download_excel_data_surve');
function proses_download_excel_data_surve() {
	if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'download_surve_nonce')) {
		wp_die('Akses ditolak (Invalid Nonce).');
	}

	if (!current_user_can('edit_posts')) {
		wp_die('Anda tidak memiliki izin untuk mengunduh data ini.');
	}

	$args = array(
		'post_type'      => 'data-surve',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC'
	);

	$posts = get_posts($args);

	$filename = 'export-data-surve-' . date('Y-m-d_H-i') . '.csv';
	header('Content-Type: text/csv; charset=utf-8');
	header('Content-Disposition: attachment; filename="' . $filename . '"');
	header('Pragma: no-cache');
	header('Expires: 0');

	$output = fopen('php://output', 'w');
	fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

	$rows = array(
		'id'                 => array('ID'),
		'tanggal'            => array('Tanggal'),
		'nama'               => array('Nama'),
		'kategori'           => array('Kategori'),
		'pekerjaan'          => array('Pekerjaan'),
		'keunggulan'         => array('Keunggulan'),
		'saran'              => array('Saran'),
		'pelayanan_madrasah' => array('Pelayanan Madrasah'),
	);

	$max_pertanyaan = 0;
	$posts_pertanyaan_data = array();

	foreach ($posts as $post) {
		$post_id = $post->ID;

		$rows['id'][]                 = $post_id;
		$rows['tanggal'][]            = get_the_date('Y-m-d H:i', $post_id);
		$rows['nama'][]               = get_field('nama', $post_id) ?: '-';
		$rows['kategori'][]           = get_field('kategori', $post_id) ?: '-';
		$rows['pekerjaan'][]          = get_field('pekerjaan', $post_id) ?: '-';
		$rows['keunggulan'][]         = get_field('keunggulan', $post_id) ?: '-';
		$rows['saran'][]              = get_field('saran', $post_id) ?: '-';
		$rows['pelayanan_madrasah'][] = get_field('pelayanan_madrasah', $post_id) ?: '-';

		$pertanyaan = get_field('pertanyaan', $post_id);
		$pertanyaan_list = array();

		if (!empty($pertanyaan) && is_array($pertanyaan)) {
			foreach ($pertanyaan as $item) {
				$pertanyaan_list[] = is_array($item) ? ($item['text'] ?? '-') : $item;
			}
		}

		$posts_pertanyaan_data[] = $pertanyaan_list;

		if (count($pertanyaan_list) > $max_pertanyaan) {
			$max_pertanyaan = count($pertanyaan_list);
		}
	}

	for ($i = 0; $i < $max_pertanyaan; $i++) {
		$pertanyaan_row = array('Pertanyaan ' . ($i + 1));

		foreach ($posts_pertanyaan_data as $p_data) {
			$pertanyaan_row[] = isset($p_data[$i]) ? $p_data[$i] : '-';
		}

		$rows['pertanyaan_' . $i] = $pertanyaan_row;
	}

	foreach ($rows as $row) {
		fputcsv($output, array_map('mts_sanitize_csv_cell', $row), ';');
	}

	fclose($output);
	exit;
}


add_action('wp_ajax_kirim_survei_layanan', 'proses_kirim_survei_layanan');
add_action('wp_ajax_nopriv_kirim_survei_layanan', 'proses_kirim_survei_layanan');

function proses_kirim_survei_layanan() {
	if (function_exists('mts_check_rate_limit') && !mts_check_rate_limit('kirim_survei_layanan', 10, 300)) {
		wp_send_json_error([
			'message' => 'Terlalu banyak percobaan. Silakan tunggu beberapa menit.'
		], 429);
	}

	$raw_step1 = isset($_POST['step1']) ? stripslashes($_POST['step1']) : '';
	$step1     = is_array($raw_step1) ? $raw_step1 : json_decode($raw_step1, true);

	$raw_step2 = isset($_POST['step2']) ? stripslashes($_POST['step2']) : '';
	$step2     = is_array($raw_step2) ? $raw_step2 : json_decode($raw_step2, true);

	$raw_step3 = isset($_POST['step3']) ? stripslashes($_POST['step3']) : '';
	$step3     = is_array($raw_step3) ? $raw_step3 : json_decode($raw_step3, true);

	if (!is_array($step1) || !is_array($step3)) {
		wp_send_json_error([
			'message' => 'Data survei tidak valid.'
		], 400);
	}

	$survei_title = !empty($step1['nama']) ? $step1['nama'] : ($step1['kategori'] ?? 'Survei');
	$post_data = array(
		'post_title'    => sanitize_text_field($survei_title),
		'post_status'   => 'publish',
		'post_type'     => 'data-surve',
	);

	$post_id = wp_insert_post($post_data);
	if (is_wp_error($post_id) || $post_id === 0) {
		wp_send_json_error([
			'message' => 'Gagal membuat post baru.'
		]);
	}

	$pertanyaan_repeater = array();
	if (!empty($step2) && is_array($step2)) {
		foreach ($step2 as $key => $val) {
			$answer_value = is_array($val) ? ($val['text'] ?? '') : $val;
			$question = sanitize_text_field($key ?? '-');
			$answer = sanitize_text_field($answer_value ?? '-');

			$formatted_text = "{$question} : {$answer}";

			$pertanyaan_repeater[] = array(
				'text' => $formatted_text
			);
		}
	}

	update_field('nama', sanitize_text_field($step1['nama'] ?? ''), $post_id);
	update_field('kategori', sanitize_text_field($step1['kategori'] ?? ''), $post_id);
	update_field('pekerjaan', sanitize_text_field($step1['pekerjaan'] ?? ''), $post_id);
	update_field('keunggulan', sanitize_text_field($step3['keunggulan'] ?? ''), $post_id);
	update_field('saran', sanitize_text_field($step3['perbaikan'] ?? ''), $post_id);
	update_field('pelayanan_madrasah', sanitize_text_field($step3['rekomendasi'] ?? ''), $post_id);
	update_field('pertanyaan', $pertanyaan_repeater, $post_id);

	wp_send_json_success([
		'message' => 'Data survei berhasil disimpan!',
		'post_id' => $post_id,
		'data' => $step2,
	]);

	exit;
}

add_action('wp_ajax_kirim_tamu', 'proses_kirim_tamu');
add_action('wp_ajax_nopriv_kirim_tamu', 'proses_kirim_tamu');

function proses_kirim_tamu() {
	if (function_exists('mts_check_rate_limit') && !mts_check_rate_limit('kirim_tamu', 10, 300)) {
		wp_send_json_error([
			'message' => 'Terlalu banyak percobaan. Silakan tunggu beberapa menit.'
		], 429);
	}

	$raw_buku_tamu = isset($_POST['bukuTamu']) ? stripslashes($_POST['bukuTamu']) : '';
	$buku_tamu     = is_array($raw_buku_tamu) ? $raw_buku_tamu : json_decode($raw_buku_tamu, true);

	if (!is_array($buku_tamu)) {
		wp_send_json_error([
			'message' => 'Data buku tamu tidak valid.'
		], 400);
	}

	$post_data = array(
		'post_title'    => sanitize_text_field($buku_tamu['nama'] ?? 'Tamu'),
		'post_status'   => 'publish',
		'post_type'     => 'buku-tamu',
	);

	$post_id = wp_insert_post($post_data);
	if (is_wp_error($post_id) || $post_id === 0) {
		wp_send_json_error([
			'message' => 'Gagal membuat post baru.'
		]);
	}

	update_field('nama', sanitize_text_field($buku_tamu['nama'] ?? ''), $post_id);
	update_field('nomer_whatsapp', sanitize_text_field($buku_tamu['whatsapp'] ?? ''), $post_id);
	update_field('asal_instansi__perusahaan', sanitize_text_field($buku_tamu['asal'] ?? ''), $post_id);
	update_field('kategori_kunjungan', sanitize_text_field($buku_tamu['kategori'] ?? ''), $post_id);
	update_field('guru__staf_yang_dituju', sanitize_text_field($buku_tamu['staf'] ?? ''), $post_id);
	update_field('ruangan_atau_tujuan_lain', sanitize_text_field($buku_tamu['ruangan'] ?? ''), $post_id);
	update_field('keperluan_singkat', sanitize_text_field($buku_tamu['keperluan'] ?? ''), $post_id);

	wp_send_json_success([
		'message' => 'Data buku tamu berhasil disimpan!',
		'post_id' => $post_id,
		'data' => $buku_tamu,
	]);

	exit;
}

add_filter('acf/settings/show_admin', function($show_admin) {
	if ($_SERVER['HTTP_HOST'] === 'madsanampo.sch.id') {
		return false;
	}
	return $show_admin;
});

add_action('admin_menu', function() {
	if ($_SERVER['HTTP_HOST'] === 'madsanampo.sch.id') {
		remove_menu_page('greenshift_dashboard');
		remove_menu_page('edit.php?post_type=wp_block');
	}
}, 999);

add_action('admin_head', function() {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
	echo '<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap" rel="stylesheet">';
	
	echo '<style>
			body, #wpadminbar *, #adminmenu a, .foldertitle, h1, h2, h3, h4, h5, h6 {
					font-family: "Nunito Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
			}
	</style>';
});

add_action('admin_menu', function() {
	$svg_icon = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciLz4=';
	add_menu_page('', '', 'read', 'custom-separator-1', '__return_false', $svg_icon, 21);
	add_menu_page('', '', 'read', 'custom-separator-2', '__return_false', $svg_icon, 22);
	add_menu_page('', '', 'read', 'custom-separator-3', '__return_false', $svg_icon, 23);
}, 999);

add_action('admin_head', function() {
	echo '<style>
		#adminmenu li[class*="toplevel_page_custom-separator-"] {
			min-height: 0px !important;
			height: 0px !important;
			margin: 20px 0 !important;
			border-top: 1px solid rgba(255, 255, 255, 0.15) !important;
			pointer-events: none !important; /* Mencegah pemisah bisa diklik */
		}
		#adminmenu li[class*="toplevel_page_custom-separator-"] a {
			display: none !important;
		}
	</style>';
});

add_filter("manage_buku-tamu_posts_columns", function($columns) {
	$columns['no_hp'] = 'Nomor';
	$columns['asal'] = 'Asal';
	$columns['kategori'] = 'Kategori';
	$columns['dituju'] = 'Guru/Staf';
	$columns['ruangan'] = 'Ruangan';
	$columns['tujuan'] = 'Tujuan';
	return $columns;
});

add_action("manage_buku-tamu_posts_custom_column", function($column, $post_id) {
	if ($column === 'no_hp') {
		$no_hp = get_field('nomer_whatsapp', $post_id);
		echo $no_hp ? esc_html($no_hp) : '—';
	}

	if ($column === 'asal') {
		$asal = get_field('asal_instansi__perusahaan', $post_id);
		echo $asal ? esc_html($asal) : '—';
	}

	if ($column === 'kategori') {
		$kategori = get_field('kategori_kunjungan', $post_id);
		echo $kategori ? esc_html($kategori) : '—';
	}

	if ($column === 'dituju') {
		$dituju = get_field('guru__staf_yang_dituju', $post_id);
		echo $dituju ? esc_html($dituju) : '—';
	}

	if ($column === 'ruangan') {
		$ruangan = get_field('ruangan_atau_tujuan_lain', $post_id);
		echo $ruangan ? esc_html($ruangan) : '—';
	}

	if ($column === 'tujuan') {
		$tujuan = get_field('keperluan_singkat', $post_id);
		echo $tujuan ? esc_html($tujuan) : '—';
	}
}, 10, 2);

add_filter("manage_data-surve_posts_columns", function($columns) {
	$columns['kategori'] = 'Kategori';
	$columns['pekerjaan'] = 'Pekerjaan';
	$columns['keunggulan'] = 'Keunggulan';
	$columns['saran'] = 'Saran';
	$columns['pelayanan'] = 'Pelayanan';
	return $columns;
});

add_action("manage_data-surve_posts_custom_column", function($column, $post_id) {
	if ($column === 'kategori') {
		$kategori = get_field('kategori', $post_id);
		echo $kategori ? esc_html($kategori) : '—';
	}

	if ($column === 'pekerjaan') {
		$pekerjaan = get_field('pekerjaan', $post_id);
		echo $pekerjaan ? esc_html($pekerjaan) : '—';
	}

	if ($column === 'keunggulan') {
		$keunggulan = get_field('keunggulan', $post_id);
		echo $keunggulan ? esc_html($keunggulan) : '—';
	}

	if ($column === 'saran') {
		$saran = get_field('saran', $post_id);
		echo $saran ? esc_html($saran) : '—';
	}

	if ($column === 'pelayanan') {
		$pelayanan = get_field('pelayanan_madrasah', $post_id);
		echo $pelayanan ? esc_html($pelayanan) : '—';
	}
}, 10, 2);