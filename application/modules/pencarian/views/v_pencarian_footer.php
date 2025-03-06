<script>
    $(document).ready(function() {

        // CARA 1 - Datatables ServerSide
        // $('#data_laporan_seluruhnya').DataTable({

        //     'processing': true,
        //     'serverSide': true,
        //     'serverMethod': 'post',
        //     "ajax": "<?php //echo base_url('laporan/data_laporan_seluruhnya_Ajax') 
                        ?>",
        //     "columns": [{
        //         "data": "nama_bidang"
        //     }, {
        //         "data": "nip"
        //     }, {
        //         "data": "nama"
        //     }, {
        //         "data": "kode_rekening_program"
        //     }]
        // });

        // CARA 2 - Datatables ServerSide
        table = $('#data_pencarian_seluruhnya').DataTable({
            responsive: true,
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "order": [],

            "ajax": {
                "url": "<?= base_url('pencarian/data_pencarian_seluruhnya_Ajax') ?>",
                "type": "POST",
                "data": function(data) {
                    data.FilterTahun = $('#FilterTahun').val();
                    data.FilterNamaBidang = $('#FilterNamaBidang').val();
                    data.FilterPengguna = $('#FilterPengguna').val();
                    data.FilterSubKegiatan = $('#FilterSubKegiatan').val();
                    data.FilterBelanja = $('#FilterBelanja').val();
                }
            },

            "columnDefs": [{
                "targets": [0],
                "orderable": false,
                "width": 5
            }],

            scrollX: true,

            // layout: {
            //     topStart: {
            //         buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            //     }
            // }

        });

        $('#FilterTahun').change(function() {
            table.draw();
        });
        $('#FilterNamaBidang').change(function() {
            table.draw();
        });
        $('#FilterPengguna').change(function() {
            table.draw();
        });
        $('#FilterSubKegiatan').change(function() {
            table.draw();
        });
        $('#FilterBelanja').change(function() {
            table.draw();
        });
    });
</script>