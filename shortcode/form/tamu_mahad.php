<?php

register_form('tamu_mahad', function (): SimpleForm {
  return create_form('tamu_mahad')
    ->setPostType('tamu_mahad', [
      'title_field'   => 'nama_tamu',
      'post_status'   => 'publish',
    ])
    ->setSuccessMessage('Data SPP PENERIMAAN TAMU MAHAD Barhasil Dikirim.')
    ->addField('nama_tamu', [
      'type'        => 'text',
      'label'       => 'Nama Tamu',
      'placeholder' => 'Masukkan nama tamu',
      'rules'       => ['required'],
    ])
    ->addField('nama_santri', [
      'type'        => 'text',
      'label'       => 'Nama Santri',
      'placeholder' => 'Masukkan nama santri',
      'rules'       => ['required'],
    ])
    ->addField('hubungan_tamu_santri', [
      'type'        => 'text',
      'label'       => 'Hubungan Tamu Dan Santri',
      'placeholder' => 'Apa hubungan tamu dan santri',
      'rules'       => ['required'],
    ])
    ->addField('alasan_tamu', [
      'type'        => 'text',
      'label'       => 'Alasan Tamu',
      'placeholder' => 'Masukkan alasan tamu',
      'rules'       => ['required'],
    ]);
});

function tamu_mahad(): string {
  $form = get_form('tamu_mahad');
  return $form ? $form->render('Simpan Data') : '';
}

add_shortcode('tamu_mahad', 'tamu_mahad');
