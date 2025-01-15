<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Login_model extends CI_Model
{

    public function get_data($nip, $passwd)
    {
        $query = $this->db->get_where('pengguna', array('nip' => $nip, 'passwd' => $passwd));
        return $query->row_array();
    }
}
