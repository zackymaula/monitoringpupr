<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

require 'vendor/autoload.php';
// Include librari PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportExcel extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('laporan_model');
    }

    public function index()
    {
        $tahun_default = date("Y");
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Buat sebuah variabel untuk menampung pengaturan style dari header tabel
        $style_col = [
            'font' => ['bold' => true], // Set font nya jadi bold
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, // Set text jadi ditengah secara horizontal (center)
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
            ],
            'borders' => [
                'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
                'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
                'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
                'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
            ]
        ];

        // Buat sebuah variabel untuk menampung pengaturan style dari isi tabel
        $style_row = [
            'alignment' => [
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
            ],
            'borders' => [
                'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
                'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
                'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
                'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
            ]
        ];

        $sheet->setCellValue('A1', "DATA LAPORAN DPUPR KOTA KEDIRI TAHUN " . $tahun_default); // Set kolom A1 dengan tulisan "DATA SISWA"
        $sheet->mergeCells('A1:AO1'); // Set Merge Cell pada kolom A1 sampai E1
        $sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1

        $sheet->mergeCells('A2:A3');
        $sheet->mergeCells('B2:B3');
        $sheet->mergeCells('P2:P3');
        $sheet->mergeCells('Q2:Q3');
        $sheet->mergeCells('AD2:AD3');
        $sheet->mergeCells('AE2:AE3');
        $sheet->mergeCells('C2:D2');
        $sheet->mergeCells('E2:O2');
        $sheet->mergeCells('R2:AC2');
        $sheet->mergeCells('AF2:AO2');

        $sheet->setCellValue('A2', "NO");
        $sheet->setCellValue('B2', "NAMA BIDANG");
        $sheet->setCellValue('P2', "TAHUN");
        $sheet->setCellValue('AD2', "NOMINAL ANGGARAN");
        $sheet->setCellValue('AE2', "TOTAL REALISASI");
        $sheet->setCellValue('Q2', "SISA ANGGARAN");
        $sheet->setCellValue('C2', "PPTK");
        $sheet->setCellValue('E2', "REKENING & KEGIATAN RINCIAN");
        $sheet->setCellValue('R2', "REALISASI");
        $sheet->setCellValue('AF2', "DATA KONTRAK");

        $sheet->getStyle('A2:A3')->applyFromArray($style_col);
        $sheet->getStyle('B2:B3')->applyFromArray($style_col);
        $sheet->getStyle('P2:P3')->applyFromArray($style_col);
        $sheet->getStyle('Q2:Q3')->applyFromArray($style_col);
        $sheet->getStyle('AD2:AD3')->applyFromArray($style_col);
        $sheet->getStyle('AE2:AE3')->applyFromArray($style_col);
        $sheet->getStyle('C2:D2')->applyFromArray($style_col);
        $sheet->getStyle('E2:O2')->applyFromArray($style_col);
        $sheet->getStyle('R2:AC2')->applyFromArray($style_col);
        $sheet->getStyle('AF2:AO2')->applyFromArray($style_col);


        // Buat header tabel nya pada baris ke 3
        // $sheet->setCellValue('A3', "NO");
        // $sheet->setCellValue('B3', "NAMA BIDANG"); // Set kolom B3 dengan tulisan "NIS"
        $sheet->setCellValue('C3', "NIP"); // Set kolom C3 dengan tulisan "NAMA"
        $sheet->setCellValue('D3', "NAMA"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
        $sheet->setCellValue('E3', "KODE REKENING PROGRAM"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('F3', "NAMA REKENING PROGRAM"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('G3', "KODE REKENING KEGIATAN"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('H3', "NAMA REKENING KEGIATAN"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('I3', "KODE REKENING SUB KEGIATAN"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('J3', "NAMA REKENING SUB KEGIATAN"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('K3', "KODE REKENING BELANJA"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('L3', "NAMA REKENING BELANJA"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('M3', "SUB BELANJA"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('N3', "RINCIAN"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('O3', "SPESIFIKASI"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('P3', "TAHUN"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('Q3', "NOMINAL ANGGARAN"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('R3', "JANUARI"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('S3', "FEBRUARI"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('T3', "MARET"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('U3', "APRIL"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('V3', "MEI"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('W3', "JUNI"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('X3', "JULI"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('Y3', "AGUSTUS"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('Z3', "SEPTEMBER"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AA3', "OKTOBER"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AB3', "NOVEMBER"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AC3', "DESEMBER"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AD3', "TOTAL REALISASI"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AE3', "SISA ANGGARAN"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AF3', "NILAI KONTRAK"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AG3', "NOMOR SPK"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AH3', "TANGGAL SPK"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AI3', "NOMOR SPMK"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AJ3', "TANGGAL SPMK"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AK3', "TANGGAL AKHIR SPMK"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AL3', "WAKTU PENGERJAAN"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AM3', "NAMA CV"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AN3', "ALAMAT CV"); // Set kolom E3 dengan tulisan "ALAMAT"
        $sheet->setCellValue('AO3', "NOMOR BAST"); // Set kolom E3 dengan tulisan "ALAMAT"


        // Apply style header yang telah kita buat tadi ke masing-masing kolom header
        // $sheet->getStyle('A3')->applyFromArray($style_col);
        // $sheet->getStyle('B3')->applyFromArray($style_col);
        $sheet->getStyle('C3')->applyFromArray($style_col);
        $sheet->getStyle('D3')->applyFromArray($style_col);
        $sheet->getStyle('E3')->applyFromArray($style_col);
        $sheet->getStyle('F3')->applyFromArray($style_col);
        $sheet->getStyle('G3')->applyFromArray($style_col);
        $sheet->getStyle('H3')->applyFromArray($style_col);
        $sheet->getStyle('I3')->applyFromArray($style_col);
        $sheet->getStyle('J3')->applyFromArray($style_col);
        $sheet->getStyle('K3')->applyFromArray($style_col);
        $sheet->getStyle('L3')->applyFromArray($style_col);
        $sheet->getStyle('M3')->applyFromArray($style_col);
        $sheet->getStyle('N3')->applyFromArray($style_col);
        $sheet->getStyle('O3')->applyFromArray($style_col);
        $sheet->getStyle('P3')->applyFromArray($style_col);
        $sheet->getStyle('Q3')->applyFromArray($style_col);
        $sheet->getStyle('R3')->applyFromArray($style_col);
        $sheet->getStyle('S3')->applyFromArray($style_col);
        $sheet->getStyle('T3')->applyFromArray($style_col);
        $sheet->getStyle('U3')->applyFromArray($style_col);
        $sheet->getStyle('V3')->applyFromArray($style_col);
        $sheet->getStyle('W3')->applyFromArray($style_col);
        $sheet->getStyle('X3')->applyFromArray($style_col);
        $sheet->getStyle('Y3')->applyFromArray($style_col);
        $sheet->getStyle('Z3')->applyFromArray($style_col);
        $sheet->getStyle('AA3')->applyFromArray($style_col);
        $sheet->getStyle('AB3')->applyFromArray($style_col);
        $sheet->getStyle('AC3')->applyFromArray($style_col);
        $sheet->getStyle('AD3')->applyFromArray($style_col);
        $sheet->getStyle('AE3')->applyFromArray($style_col);
        $sheet->getStyle('AF3')->applyFromArray($style_col);
        $sheet->getStyle('AG3')->applyFromArray($style_col);
        $sheet->getStyle('AH3')->applyFromArray($style_col);
        $sheet->getStyle('AI3')->applyFromArray($style_col);
        $sheet->getStyle('AJ3')->applyFromArray($style_col);
        $sheet->getStyle('AK3')->applyFromArray($style_col);
        $sheet->getStyle('AL3')->applyFromArray($style_col);
        $sheet->getStyle('AM3')->applyFromArray($style_col);
        $sheet->getStyle('AN3')->applyFromArray($style_col);
        $sheet->getStyle('AO3')->applyFromArray($style_col);

        // Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya
        $pengguna = $this->laporan_model->get_data_laporan_seluruhnnya()->result();

        $no = 1; // Untuk penomoran tabel, di awal set dengan 1
        $numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
        foreach ($pengguna as $data) { // Lakukan looping pada variabel siswa
            $sheet->setCellValue('A' . $numrow, $no);
            $sheet->setCellValue('B' . $numrow, $data->nama_bidang);
            $sheet->setCellValue('C' . $numrow, $data->nip);
            $sheet->setCellValue('D' . $numrow, $data->nama);
            $sheet->setCellValue('E' . $numrow, $data->kode_rekening_program);
            $sheet->setCellValue('F' . $numrow, $data->nama_rekening_program);
            $sheet->setCellValue('G' . $numrow, $data->kode_rekening_kegiatan);
            $sheet->setCellValue('H' . $numrow, $data->nama_rekening_kegiatan);
            $sheet->setCellValue('I' . $numrow, $data->kode_rekening_kegiatan_sub);
            $sheet->setCellValue('J' . $numrow, $data->nama_rekening_kegiatan_sub);
            $sheet->setCellValue('K' . $numrow, $data->kode_rekening_belanja);
            $sheet->setCellValue('L' . $numrow, $data->nama_rekening_belanja);
            $sheet->setCellValue('M' . $numrow, $data->nama_rekening_belanja_sub);
            $sheet->setCellValue('N' . $numrow, $data->nama_rekening_belanja_sub_rincian);
            $sheet->setCellValue('O' . $numrow, $data->spesifikasi);
            $sheet->setCellValue('P' . $numrow, $data->tahun);
            $sheet->setCellValue('Q' . $numrow, $data->nominal_anggaran);
            $sheet->setCellValue('R' . $numrow, $data->nominal_bulan_1);
            $sheet->setCellValue('S' . $numrow, $data->nominal_bulan_2);
            $sheet->setCellValue('T' . $numrow, $data->nominal_bulan_3);
            $sheet->setCellValue('U' . $numrow, $data->nominal_bulan_4);
            $sheet->setCellValue('V' . $numrow, $data->nominal_bulan_5);
            $sheet->setCellValue('W' . $numrow, $data->nominal_bulan_6);
            $sheet->setCellValue('X' . $numrow, $data->nominal_bulan_7);
            $sheet->setCellValue('Y' . $numrow, $data->nominal_bulan_8);
            $sheet->setCellValue('Z' . $numrow, $data->nominal_bulan_9);
            $sheet->setCellValue('AA' . $numrow, $data->nominal_bulan_10);
            $sheet->setCellValue('AB' . $numrow, $data->nominal_bulan_11);
            $sheet->setCellValue('AC' . $numrow, $data->nominal_bulan_12);
            $sheet->setCellValue('AD' . $numrow, $data->total_realisasi);
            $sheet->setCellValue('AE' . $numrow, $data->sisa_anggaran);
            $sheet->setCellValue('AF' . $numrow, $data->nilai_kontrak);
            $sheet->setCellValue('AG' . $numrow, $data->spk_nomor);
            $sheet->setCellValue('AH' . $numrow, $data->spk_tanggal);
            $sheet->setCellValue('AI' . $numrow, $data->spmk_nomor);
            $sheet->setCellValue('AJ' . $numrow, $data->spmk_tanggal);
            $sheet->setCellValue('AK' . $numrow, $data->spmk_tanggal_akhir);
            $sheet->setCellValue('AL' . $numrow, $data->waktu_pengerjaan);
            $sheet->setCellValue('AM' . $numrow, $data->cv_nama);
            $sheet->setCellValue('AN' . $numrow, $data->cv_alamat);
            $sheet->setCellValue('AO' . $numrow, $data->bast_nomor);

            // Apply style row yang telah kita buat tadi ke masing-masing baris (isi tabel)
            $sheet->getStyle('A' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('B' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('C' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('D' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('E' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('F' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('G' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('H' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('I' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('J' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('K' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('L' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('M' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('N' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('O' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('P' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('Q' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('R' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('S' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('T' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('U' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('V' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('W' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('X' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('Y' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('Z' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AA' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AB' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AC' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AD' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AE' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AF' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AG' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AH' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AI' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AJ' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AK' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AL' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AM' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AN' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('AO' . $numrow)->applyFromArray($style_row);

            $no++; // Tambah 1 setiap kali looping
            $numrow++; // Tambah 1 setiap kali looping
        }

        // Set width kolom
        $sheet->getColumnDimension('A')->setWidth(5); // Set width kolom A
        $sheet->getColumnDimension('B')->setWidth(20); // Set width kolom B
        $sheet->getColumnDimension('C')->setWidth(20); // Set width kolom C
        $sheet->getColumnDimension('D')->setWidth(20); // Set width kolom D
        $sheet->getColumnDimension('E')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('F')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('G')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('H')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('I')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('J')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('K')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('L')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('M')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('N')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('O')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('P')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('Q')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('R')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('S')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('T')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('U')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('V')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('W')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('X')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('Y')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('Z')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AA')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AB')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AC')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AD')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AE')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AF')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AG')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AH')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AI')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AJ')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AK')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AL')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AM')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AN')->setWidth(20); // Set width kolom E
        $sheet->getColumnDimension('AO')->setWidth(20); // Set width kolom E

        // Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
        $sheet->getDefaultRowDimension()->setRowHeight(-1);

        // Set orientasi kertas jadi LANDSCAPE
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        // Set judul file excel nya
        $sheet->setTitle("Laporan Data Tahun " . $tahun_default);

        // Proses file excel
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Laporan_Data_Tahun"' . $tahun_default . '".xlsx"'); // Set nama file excel nya
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }
}
