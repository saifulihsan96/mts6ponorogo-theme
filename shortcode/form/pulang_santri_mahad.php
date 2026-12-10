<?php

register_form('pulang_santri_mahad', function (): SimpleForm {
  return create_form('pulang_santri_mahad')
    ->setPostType('pulang_santri_mahad', [
      'title_field'   => 'nama_santri',
      'post_status'   => 'publish',
    ])
    ->setSuccessMessage('Data SPP PERIJINAN PULANG SANTRI MAHAD Barhasil Dikirim.')
    ->addField('nama_santri', [
      'type'        => 'text',
      'label'       => 'Nama Santri',
      'placeholder' => 'Masukkan nama santri',
      'rules'       => ['required'],
    ])
    ->addField('kelas', [
      'type'        => 'text',
      'label'       => 'Kelas',
      'placeholder' => 'Masukkan nama kelas',
      'rules'       => ['required'],
    ])
    ->addField('asal_santri', [
      'type'        => 'text',
      'label'       => 'Asal Santri',
      'placeholder' => 'Masukkan asal santri',
      'rules'       => ['required'],
    ])
    ->addField('tgl_kembali_pulang', [
      'type'        => 'date',
      'label'       => 'TGL Kembali Pulang',
      'min'         => date('Y-m-d'),
      'placeholder' => 'Masukkan TGL kembali pulang',
      'rules'       => ['required'],
    ])
    ->addField('alasan', [
      'type'        => 'text',
      'label'       => 'Alasan',
      'placeholder' => 'Masukkan alasan',
      'rules'       => ['required'],
    ]);
});

function pulang_santri_mahad(): string {
  $form = get_form('pulang_santri_mahad');
  return $form ? $form->render('Simpan Data') : '';
}

add_shortcode('pulang_santri_mahad', 'pulang_santri_mahad');
