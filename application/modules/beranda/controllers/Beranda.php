<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Beranda extends CI_Controller
{

    public function index()
    {
        $data['title'] = 'Beranda';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_beranda');
        $this->load->view('../../templates/footer');
    }

    public function detail($x)
    {
        if ($x == 0) {
            $this->detail_kegiatan();
        } else if ($x == 1) {
            $this->detail_kegiatan_belanja_sub();
        }
    }

    public function detail_kegiatan()
    {
        $data['title'] = 'Detail';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_detail');
        $this->load->view('../../templates/footer');
    }

    public function detail_kegiatan_belanja_sub()
    {
        $data['title'] = 'Detail';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_detail_belanja_sub');
        $this->load->view('../../templates/footer');
    }
}
