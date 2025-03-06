<!-- <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.1/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.1/js/buttons.dataTables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.1/js/buttons.print.min.js"></script> -->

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