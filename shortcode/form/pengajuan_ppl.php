<?php

register_form('pengajuan_ppl', function (): SimpleForm {
  return create_form('pengajuan_ppl')
    ->setPostType('pengajuan_ppl', [
      'title_field'   => 'nama',
      'post_status'   => 'publish',
    ])
    ->setSuccessMessage('Data SPP PENGAJUAN PPL/PLP Barhasil Dikirim.')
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
    ->addField('file_surat', [
      'type'        => 'file',
      'label'       => 'Upload Surat / Foto',
      'rules'       => ['required'],
    ]);
});

function pengajuan_ppl(): string {
  $form = get_form('pengajuan_ppl');
  return $form ? $form->render('Simpan Data') : '';
}

add_shortcode('pengajuan_ppl', 'pengajuan_ppl');
