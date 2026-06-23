<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cek_login();
    }

    public function index()
    {
        $role = $this->session->userdata('role');
        $data = [];

        if ($role === 'admin') {
            $data['totalProduk'] = $this->db->count_all('produks');
            $data['totalPelanggan'] = $this->db->count_all('pelanggans');
            $data['totalOrder'] = $this->db->count_all('orders');
            $data['totalSales'] = $this->db->count_all('sales');
        } elseif ($role === 'sales') {
            $user_id = $this->session->userdata('user_id');
            $this->db->where('sales_id', $user_id);
            $data['totalOrder'] = $this->db->count_all_results('orders');
        } elseif ($role === 'manager') {
            $data['totalOrder'] = $this->db->count_all('orders');
            $this->db->where('status', 'selesai');
            $query = $this->db->get('orders');
            $data['totalPenjualan'] = 0;
            foreach ($query->result() as $row) {
                $data['totalPenjualan'] += $row->total;
            }
        }

        $data['title'] = 'Dashboard';
        $this->load->view('layouts/main', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('layouts/footer');
    }
}
