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

    public function edit($x)
    {
        if ($x == 0) {
            $this->edit_realisasi_belanja();
        } else if ($x == 1) {
            $this->edit_realisasi_belanja_sub();
        } else if ($x == 2) {
            $this->edit_realisasi_belanja_sub_sub();
        }
    }

    public function edit_realisasi_belanja()
    {
        $data['title'] = 'Edit Realisasi Belanja';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi_belanja_edit');
        $this->load->view('../../templates/footer');
    }

    public function edit_realisasi_belanja_sub()
    {
        $data['title'] = 'Edit Realisasi Belanja';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi_belanja_edit_sub');
        $this->load->view('../../templates/footer');
    }

    public function edit_realisasi_belanja_sub_sub()
    {
        $data['title'] = 'Edit Realisasi Belanja';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi_belanja_edit_sub_sub');
        $this->load->view('../../templates/footer');
    }
}
