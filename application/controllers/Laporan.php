<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cek_login();
        cek_role(['manager']);
        $this->load->model('Order_model');
        $this->load->model('Order_detail_model');
        $this->load->model('Sales_model');
        $this->load->model('Produk_model');
    }

    public function index()
    {
        $jenis = $this->input->get('jenis') ?: 'periode';
        $filters = [
            'tanggal_mulai' => $this->input->get('tanggal_mulai'),
            'tanggal_selesai' => $this->input->get('tanggal_selesai'),
            'sales_id' => $this->input->get('sales_id'),
            'produk_id' => $this->input->get('produk_id'),
        ];

        $data['jenis'] = $jenis;
        $data['semuaSales'] = $this->Sales_model->getAll();
        $data['semuaProduk'] = $this->Produk_model->getAll();

        if ($jenis === 'sales') {
            $data['data'] = $this->Order_model->getSalesReport($filters);
            $data['totalKeseluruhan'] = 0;
            foreach ($data['data'] as $d) {
                $data['totalKeseluruhan'] += $d->total_amount;
            }
        } elseif ($jenis === 'produk') {
            $data['data'] = $this->Order_detail_model->getProductReport($filters);
            $data['totalKeseluruhan'] = 0;
            foreach ($data['data'] as $d) {
                $data['totalKeseluruhan'] += $d->total_revenue;
            }
        } else {
            $data['orders'] = $this->Order_model->getFiltered($filters);
            $data['totalPenjualan'] = 0;
            foreach ($data['orders'] as $o) {
                if ($o->status === 'selesai') {
                    $data['totalPenjualan'] += $o->total;
                }
            }
        }

        $data['title'] = 'Laporan Penjualan';
        $this->load->view('layouts/main', $data);
        $this->load->view('laporan/index', $data);
        $this->load->view('layouts/footer');
    }

    public function pdf()
    {
        $jenis = $this->input->get('jenis') ?: 'periode';
        $filters = [
            'tanggal_mulai' => $this->input->get('tanggal_mulai'),
            'tanggal_selesai' => $this->input->get('tanggal_selesai'),
            'sales_id' => $this->input->get('sales_id'),
            'produk_id' => $this->input->get('produk_id'),
        ];

        $data['jenis'] = $jenis;

        if ($jenis === 'sales') {
            $data['data'] = $this->Order_model->getSalesReport($filters);
            $data['totalKeseluruhan'] = 0;
            foreach ($data['data'] as $d) {
                $data['totalKeseluruhan'] += $d->total_amount;
            }
        } elseif ($jenis === 'produk') {
            $data['data'] = $this->Order_detail_model->getProductReport($filters);
            $data['totalKeseluruhan'] = 0;
            foreach ($data['data'] as $d) {
                $data['totalKeseluruhan'] += $d->total_revenue;
            }
        } else {
            $data['orders'] = $this->Order_model->getFiltered($filters);
            $data['totalPenjualan'] = 0;
            foreach ($data['orders'] as $o) {
                if ($o->status === 'selesai') {
                    $data['totalPenjualan'] += $o->total;
                }
            }
        }

        $this->load->library('dompdf_gen');
        $pdf = $this->dompdf_gen->load_view('laporan/pdf', $data);
        $pdf->stream('laporan-penjualan-' . date('Y-m-d') . '.pdf');
    }
}
