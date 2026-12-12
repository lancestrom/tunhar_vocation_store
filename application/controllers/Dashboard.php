<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
	public function index()
	{
		$this->Model_keamanan->getKeamanan();
		$isi['produk'] = $this->Model_produk->jumlahProduk();
		$isi['content'] = 'tampilan_home';

		$this->load->view('templates/header');
		$this->load->view('tampilan_dashboard', $isi);
		$this->load->view('templates/footer');
	}

	public function produk()
	{
		$this->Model_keamanan->getKeamanan();
		$isi['produk'] = $this->Model_produk->dataProduk();
		$isi['content'] = 'tampilan_produk';

		$this->load->view('templates/header');
		$this->load->view('tampilan_dashboard', $isi);
		$this->load->view('templates/footer');
	}

	public function simpan_produk()
	{
		$id = rand(111111, 999999);
		$kode_barang = $this->input->post('kode_barang');
		$nama_barang = $this->input->post('nama_barang');
		$harga = $this->input->post('harga');

		$data = array(
			'id_produk' => $id,
			'kode_barang' => $kode_barang,
			'nama_barang' => $nama_barang,
			'harga' => $harga
		);

		$this->db->insert('produk', $data);
		redirect('Dashboard/produk');
	}

	public function hapus_produk($id)
	{
		$this->db->where('id_produk', $id);
		$this->db->delete('produk');
		redirect('Dashboard/produk');
	}

	public function transaksi()
	{
		$this->Model_keamanan->getKeamanan();
		$isi['content'] = 'tampilan_transaksi';

		$this->load->view('templates/header');
		$this->load->view('tampilan_dashboard', $isi);
		$this->load->view('templates/footer');
	}

	public function laporan()
	{
		$this->Model_keamanan->getKeamanan();
		$isi['content'] = 'tampilan_laporan';

		$this->load->view('templates/header');
		$this->load->view('tampilan_dashboard', $isi);
		$this->load->view('templates/footer');
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('login');
	}
}
