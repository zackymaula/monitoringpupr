<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Beranda extends CI_Controller
{

    public function index()
    {
        $data['title'] = 'Monitoring';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_beranda');
        $this->load->view('../../templates/footer');
    }

    public function detail_kegiatan()
    {
        $data['title'] = 'Detail';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_detail');
        $this->load->view('../../templates/footer');
    }

    public function detail_kegiatan_belanja_modal()
    {
        $data['title'] = 'Detail Belanja Modal';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_detail_belanja_modal');
        $this->load->view('../../templates/footer');
    }
}
