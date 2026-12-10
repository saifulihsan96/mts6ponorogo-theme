<?php

register_form('tidak_mengikuti_kbm', function (): SimpleForm {
  return create_form('tidak_mengikuti_kbm')
    ->setPostType('tidak_mengikuti_kbm', [
      'title_field'   => 'nama',
      'post_status'   => 'publish',
    ])
    ->setSuccessMessage('Data izin tidak mengikuti KBM berhasil dikirim.')
    ->addField('nama', [
      'type'        => 'text',
      'label'       => 'Nama',
      'placeholder' => 'Masukkan nama lengkap',
      'rules'       => ['required'],
    ])
    ->addField('kelas', [
      'type'        => 'text',
      'label'       => 'Kelas',
      'placeholder' => 'Masukkan nama kelas',
      'rules'       => ['required'],
    ])
    ->addField('alasan', [
      'type'        => 'textarea',
      'label'       => 'Alasan',
      'placeholder' => 'Alasan tidak masuk',
      'rules'       => ['required'],
    ]);
});

function tidak_mengikuti_kbm(): string {
  $form = get_form('tidak_mengikuti_kbm');
  return $form ? $form->render('Simpan Data') : '';
}

add_shortcode('tidak_mengikuti_kbm', 'tidak_mengikuti_kbm');
