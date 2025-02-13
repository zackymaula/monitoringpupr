<!-- <script>
    // new DataTable('#example');

    $(document).ready(function() {

        // CARA 1 - Datatables ServerSide
        // $('#data_laporan_seluruhnya').DataTable({

        //     'processing': true,
        //     'serverSide': true,
        //     'serverMethod': 'post',
        //     "ajax": "<?php echo base_url('laporan/data_laporan_seluruhnya_Ajax') ?>",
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
        table = $('#data_laporan_seluruhnya').DataTable({
            responsive: true,
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "order": [],

            "ajax": {
                "url": "<?= base_url('laporan/data_laporan_seluruhnya_Ajax') ?>",
                "type": "POST"
            },

            "columnDefs": [{
                "targets": [0],
                "orderable": false,
                "width": 5
            }],

            scrollX: true,

            layout: {
                topStart: {
                    buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
                }
            }

        });
    });
</script> -->


<script>
    /*
			Morris: Bar
			*/
    if ($('#morrisBarRekap').get(0)) {
        Morris.Bar({
            resize: true,
            element: 'morrisBarRekap',
            data: morrisBarDataRekap,
            xkey: 'y',
            ykeys: ['a', 'b', 'c', 'd', 'e'],
            labels: ['Sekretariat', 'Tata Ruang', 'Bina Marga', 'Cipta Karya', 'Sumber Daya Air'],
            hideHover: true,
            barColors: ['#0088cc', '#fc8549', '#5ecacc', '#ff5c5c', '#5fdb53']
        });
    }
</script>

<script>
    /*
			Morris: Bar
			*/
    if ($('#morrisBarRangkuman').get(0)) {
        Morris.Bar({
            resize: true,
            element: 'morrisBarRangkuman',
            data: morrisBarDataRangkuman,
            xkey: 'y',
            ykeys: ['x'],
            labels: ['Persentase'],
            hideHover: true,
            barColors: ['#fc8549']
        });
    }
</script>

<script>
    (function() {
        if ($('#flotBarsRekapPersentase').get(0)) {
            var plot = $.plot('#flotBarsRekapPersentase', [flotBarsRekapPersentaseData], {
                colors: ['#fc8549'],
                series: {
                    bars: {
                        show: true,
                        barWidth: 0.8,
                        align: 'center'
                    }
                },
                xaxis: {
                    mode: 'categories',
                    tickLength: 0
                },
                grid: {
                    hoverable: true,
                    clickable: true,
                    borderColor: 'rgba(0,0,0,0.1)',
                    borderWidth: 1,
                    labelMargin: 15,
                    backgroundColor: 'transparent'
                },
                tooltip: true,
                tooltipOpts: {
                    content: '%y',
                    shifts: {
                        x: -10,
                        y: 20
                    },
                    defaultTheme: false
                }
            });
        }
    })();
</script>