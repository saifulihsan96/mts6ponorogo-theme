<?php

register_form('pengajuan_penelitian', function (): SimpleForm {
  return create_form('pengajuan_penelitian')
    ->setPostType('pengajuan_penelitian', [
      'title_field'   => 'nama',
      'post_status'   => 'publish',
    ])
    ->setSuccessMessage('Data SPP PENGAJUAN PENELITIAN Barhasil Dikirim.')
    ->addField('nama', [
      'type'        => 'text',
      'label'       => 'Nama',
      'placeholder' => 'Masukkan nama lengkap',
      'rules'       => ['required'],
    ])
    ->addField('asal_instansi', [
      'type'        => 'text',
      'label'       => 'Asal Instansi',
      'placeholder' => 'Masukkan nama instansi',
      'rules'       => ['required'],
    ])
    ->addField('file_penelitian', [
      'type'        => 'file',
      'label'       => 'Upload File Penelitian',
      'rules'       => ['required'],
    ]);
});

function pengajuan_penelitian(): string {
  $form = get_form('pengajuan_penelitian');
  return $form ? $form->render('Simpan Data') : '';
}

add_shortcode('pengajuan_penelitian', 'pengajuan_penelitian');
