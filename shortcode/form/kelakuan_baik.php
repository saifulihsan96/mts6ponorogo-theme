<?php

register_form('kelakuan_baik', function (): SimpleForm {
  return create_form('kelakuan_baik')
    ->setPostType('kelakuan_baik', [
      'title_field'   => 'nama',
      'post_status'   => 'publish',
    ])
    ->setSuccessMessage('Data SPP SURAT KETERANGAN KELAKUAN BAIK SISWA Barhasil Dikirim.')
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
    ->addField('nisn', [
      'type'        => 'number',
      'label'       => 'NISN',
      'placeholder' => 'Masukkan nomer NISN',
      'rules'       => ['required'],
    ])
    ->addField('tempat_tanggal_lahir', [
      'type'        => 'text',
      'label'       => 'Tempat Tanggal Lahir',
      'placeholder' => 'Masukkan TTL',
      'rules'       => ['required'],
    ]);
});

function kelakuan_baik(): string {
  $form = get_form('kelakuan_baik');
  return $form ? $form->render('Simpan Data') : '';
}

add_shortcode('kelakuan_baik', 'kelakuan_baik');
