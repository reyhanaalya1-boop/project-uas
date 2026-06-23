<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cek_login();
        $this->load->model('Order_model');
        $this->load->model('Order_detail_model');
        $this->load->model('Produk_model');
        $this->load->model('Pelanggan_model');
    }

    public function index()
    {
        $role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');

        if ($role === 'sales') {
            $data['orders'] = $this->Order_model->getBySales($user_id);
        } else {
            $data['orders'] = $this->Order_model->getAll();
        }

        $data['title'] = 'Data Orders';
        $this->load->view('layouts/main', $data);
        $this->load->view('order/index', $data);
        $this->load->view('layouts/footer');
    }

    public function create()
    {
        cek_role(['admin', 'sales']);
        $data['pelanggans'] = $this->Pelanggan_model->getAll();
        $data['produks'] = $this->Produk_model->getAll();
        $data['title'] = 'Buat Order Baru';
        $this->load->view('layouts/main', $data);
        $this->load->view('order/create', $data);
        $this->load->view('layouts/footer');
    }

    public function store()
    {
        cek_role(['admin', 'sales']);

        $this->form_validation->set_rules('pelanggan_id', 'Pelanggan', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['pelanggans'] = $this->Pelanggan_model->getAll();
            $data['produks'] = $this->Produk_model->getAll();
            $data['title'] = 'Buat Order Baru';
            $this->load->view('layouts/main', $data);
            $this->load->view('order/create', $data);
            $this->load->view('layouts/footer');
            return;
        }

        $produk_ids = $this->input->post('produk_id');
        $jumlahs = $this->input->post('jumlah');

        if (empty($produk_ids) || empty($produk_ids[0])) {
            $this->session->set_flashdata('error', 'Minimal harus ada satu produk.');
            redirect('order/create');
        }

        $noOrder = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        $total = 0;
        $items = [];

        foreach ($produk_ids as $i => $produkId) {
            $produk = $this->Produk_model->getById($produkId);
            if (!$produk) continue;
            $jumlah = $jumlahs[$i] ?? 0;
            $hargaSatuan = $produk->harga;
            $subtotal = $hargaSatuan * $jumlah;
            $total += $subtotal;
            $items[] = [
                'produk_id' => $produkId,
                'jumlah' => $jumlah,
                'harga_satuan' => $hargaSatuan,
                'subtotal' => $subtotal,
            ];
        }

        $orderData = [
            'no_order' => $noOrder,
            'tanggal' => date('Y-m-d'),
            'sales_id' => $this->session->userdata('user_id'),
            'pelanggan_id' => $this->input->post('pelanggan_id'),
            'total' => $total,
            'status' => 'draft',
        ];

        $orderId = $this->Order_model->insert($orderData);

        foreach ($items as &$item) {
            $item['order_id'] = $orderId;
        }
        $this->Order_detail_model->insertBatch($items);

        $this->session->set_flashdata('success', 'Order berhasil dibuat');
        redirect('order');
    }

    public function show($id)
    {
        $data['order'] = $this->Order_model->getWithDetails($id);
        if (!$data['order']) show_404();
        $data['title'] = 'Detail Order';
        $this->load->view('layouts/main', $data);
        $this->load->view('order/show', $data);
        $this->load->view('layouts/footer');
    }

    public function updateStatus($id)
    {
        cek_role(['admin', 'sales']);
        $order = $this->Order_model->getWithDetails($id);
        if (!$order) show_404();

        $statusBaru = $this->input->post('status');
        $statusLama = $order->status;

        if ($statusBaru === 'dikirim' && $statusLama !== 'dikirim') {
            foreach ($order->details as $detail) {
                $produk = $this->Produk_model->getById($detail->produk_id);
                if ($produk->stok < $detail->jumlah) {
                    $this->session->set_flashdata('error', "Stok {$produk->nama} tidak mencukupi (sisa: {$produk->stok}, butuh: {$detail->jumlah})");
                    redirect('order/show/' . $id);
                    return;
                }
                $this->db->set('stok', 'stok - ' . (int)$detail->jumlah, FALSE);
                $this->db->where('id', $detail->produk_id);
                $this->db->update('produks');
            }
        }

        if (($statusLama === 'dikirim' || $statusLama === 'selesai') && $statusBaru === 'dibatalkan') {
            foreach ($order->details as $detail) {
                $this->db->set('stok', 'stok + ' . (int)$detail->jumlah, FALSE);
                $this->db->where('id', $detail->produk_id);
                $this->db->update('produks');
            }
        }

        $this->Order_model->update($id, ['status' => $statusBaru]);
        $this->session->set_flashdata('success', 'Status order berhasil diubah');
        redirect('order/show/' . $id);
    }
}
