<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Realisasi extends CI_Controller
{

    public function index()
    {
        $data['title'] = 'Realisasi';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi');
        $this->load->view('../../templates/footer');
    }

    // public function edit($x)
    // {
    //     if ($x == 0) {
    //         $this->edit_realisasi_belanja_operasional();
    //     } else if ($x == 1) {
    //         $this->edit_realisasi_belanja_modal();
    //     } else if ($x == 2) {
    //         $this->edit_realisasi_belanja_modal_sub();
    //     }
    // }

    public function edit_realisasi_belanja_operasional()
    {
        $data['title'] = 'Edit Realisasi Belanja Operasional';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi_belanja_operasional');
        $this->load->view('../../templates/footer');
    }

    public function edit_realisasi_belanja_modal()
    {
        $data['title'] = 'Edit Realisasi Belanja Modal';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi_belanja_modal');
        $this->load->view('../../templates/footer');
    }

    public function edit_realisasi_belanja_modal_sub()
    {
        $data['title'] = 'Edit Realisasi Belanja Modal - Sub';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi_belanja_modal_sub');
        $this->load->view('../../templates/footer');
    }
}
