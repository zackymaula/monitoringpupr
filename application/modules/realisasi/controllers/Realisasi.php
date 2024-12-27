<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Realisasi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('realisasi_model');
    }

    public function index()
    {
        $data['title'] = 'Realisasi';

        $data['anggaran_detail'] = $this->realisasi_model->get_anggaran_detail()->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi');
        $this->load->view('../../templates/footer');
    }

    public function edit_realisasi_belanja()
    {
        $data['title'] = 'Edit Realisasi Belanja';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi_belanja');
        $this->load->view('../../templates/footer');
    }

    public function edit_realisasi_belanja_detail()
    {
        $data['title'] = 'Edit Realisasi Belanja';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi_belanja_detail');
        $this->load->view('../../templates/footer');
    }

    // public function edit_realisasi_belanja_modal()
    // {
    //     $data['title'] = 'Edit Realisasi Belanja Modal';

    //     $this->load->view('../../templates/header', $data);
    //     $this->load->view('../../templates/sidebar', $data);
    //     $this->load->view('v_realisasi_belanja_modal');
    //     $this->load->view('../../templates/footer');
    // }

    // public function edit_realisasi_belanja_modal_sub()
    // {
    //     $data['title'] = 'Edit Realisasi Belanja Modal - Sub';

    //     $this->load->view('../../templates/header', $data);
    //     $this->load->view('../../templates/sidebar', $data);
    //     $this->load->view('v_realisasi_belanja_modal_sub');
    //     $this->load->view('../../templates/footer');
    // }
}
