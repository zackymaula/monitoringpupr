<?= 'test ';

//echo '<h2>' . $data_pilih['pilih_tahun'] . '</h2>';
//echo '<h2>' . $data_pilih['pilih_bidang'] . '</h2>';

foreach ($data_pilih as $key_data_pilih) :
    echo  $key_data_pilih->nama_bidang;
    echo '<br>';
    echo  $key_data_pilih->nama_rekening_program;
endforeach;

?>