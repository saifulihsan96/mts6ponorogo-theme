<?php
add_filter('custom_menu_order', '__return_true');
add_filter('menu_order', function($menu_order) {
	return [
		'index.php', 
		'separator1',
		
		'edit.php?post_type=page',
		'edit.php',
		'upload.php',
		'edit-comments.php',

		'custom-separator-1',

		'edit.php?post_type=buku-tamu',
		'edit.php?post_type=data-kelulusan',
		'edit.php?post_type=data-surve',
		'layanan-spp',
		'theme-settings',

		'custom-separator-2',

		'plugins.php',
		'users.php',
		'options-general.php',
		'tools.php',
		'themes.php',

		'custom-separator-3',
	];
});


// Register postType
register_post_type( 'tidak_mengikuti_kbm', [
  'labels'       => [
    'name'          => 'Izin Tidak Mengikuti KBM',
    'singular_name' => 'Izin Tidak Mengikuti KBM',
  ],
  'public'       => false,
  'show_ui'      => true,
  'show_in_menu' => false,
  'publicly_queryable'  => false,
  'exclude_from_search' => true,
  'supports'     => [ 'title' ],
] );

register_post_type( 'pengajuan_ppl', [
  'labels'       => [
    'name'          => 'Pengajuan PPL/PLP',
    'singular_name' => 'Pengajuan PPL/PLP',
  ],
  'public'       => false,
  'show_ui'      => true,
  'show_in_menu' => false,
  'publicly_queryable'  => false,
  'exclude_from_search' => true,
  'supports'     => [ 'title' ],
] );

register_post_type( 'pengajuan_penelitian', [
  'labels'       => [
    'name'          => 'Pengajuan Penelitian',
    'singular_name' => 'Pengajuan Penelitian',
  ],
  'public'       => false,
  'show_ui'      => true,
  'show_in_menu' => false,
  'publicly_queryable'  => false,
  'exclude_from_search' => true,
  'supports'     => [ 'title' ],
] );

register_post_type( 'kelakuan_baik', [
  'labels'       => [
    'name'          => 'Surat Keterangan Kelakuan Baik Siswa',
    'singular_name' => 'Surat Keterangan Kelakuan Baik Siswa',
  ],
  'public'       => false,
  'show_ui'      => true,
  'show_in_menu' => false,
  'publicly_queryable'  => false,
  'exclude_from_search' => true,
  'supports'     => [ 'title' ],
] );

register_post_type( 'tamu_mahad', [
  'labels'       => [
    'name'          => 'Penerimaan Tamu Mahad',
    'singular_name' => 'Penerimaan Tamu Mahad',
  ],
  'public'       => false,
  'show_ui'      => true,
  'show_in_menu' => false,
  'publicly_queryable'  => false,
  'exclude_from_search' => true,
  'supports'     => [ 'title' ],
] );

register_post_type( 'pulang_santri_mahad', [
  'labels'       => [
    'name'          => 'Perizinan Pulang Santri Mahad',
    'singular_name' => 'Perizinan Pulang Santri Mahad',
  ],
  'public'       => false,
  'show_ui'      => true,
  'show_in_menu' => false,
  'publicly_queryable'  => false,
  'exclude_from_search' => true,
  'supports'     => [ 'title' ],
] );

add_action( 'admin_menu', 'spp_post_types_menu' );
function spp_post_types_menu() {
  $parent_slug = 'layanan-spp';
  $capability  = 'edit_posts';

  add_menu_page(
    'Layanan SPP',
    'Layanan SPP',
    $capability,
    $parent_slug,
    'render_spp_overview',
    'dashicons-screenoptions',
  );

  $post_types = [
    'tidak_mengikuti_kbm',
    'pengajuan_ppl',
    'pengajuan_penelitian',
    'kelakuan_baik',
    'tamu_mahad',
    'pulang_santri_mahad',
  ];

  foreach ( $post_types as $pt ) {
    $pt_obj = get_post_type_object( $pt );
    if ( ! $pt_obj ) {
      continue;
    }

    add_submenu_page(
      $parent_slug,
      $pt_obj->labels->name,
      $pt_obj->labels->name,
      $pt_obj->cap->edit_posts,
      'edit.php?post_type=' . $pt
    );
  }
}

function render_spp_overview() {
  echo '<div class="card">
    <h2 class="title">Categories and Tags Converter</h2>
    <p>
    If you want to convert your categories to tags (or vice versa), use the <a href="import.php">Categories and Tags Converter</a> available from the Import screen.			</p>
  </div>';
}