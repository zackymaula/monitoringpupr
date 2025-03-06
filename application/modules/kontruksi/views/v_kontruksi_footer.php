<script>
    $(document).ready(function() {

        // CARA 2 - Datatables ServerSide
        table = $('#data_list_kontruksi').DataTable({
            responsive: true,
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "order": [],

            "ajax": {
                "url": "<?= base_url('kontruksi/data_list_kontruksi_Ajax') ?>",
                "type": "POST",
                "data": function(data) {
                    data.FilterTahun = $('#FilterTahun').val();
                    data.FilterNamaBidang = $('#FilterNamaBidang').val();
                    data.FilterMetodePemilihan = $('#FilterMetodePemilihan').val();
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
        $('#FilterMetodePemilihan').change(function() {
            table.draw();
        });
    });
</script>