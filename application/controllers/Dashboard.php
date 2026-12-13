<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
	public function index()
	{
		$this->Model_keamanan->getKeamanan();
		$isi['produk'] = $this->Model_produk->jumlahProduk();
		$isi['transaksi'] = $this->Model_produk->jumlahTransaksi();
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
		$kuantitas = $this->input->post('kuantitas');

		$data = array(
			'id_produk' => $id,
			'kode_barang' => $kode_barang,
			'nama_barang' => $nama_barang,
			'harga' => $harga,
			'kuantitas' => $kuantitas
		);

		$this->db->insert('produk', $data);
		redirect('Dashboard/produk');
	}

	public function ubah_produk()
	{
		$id = $this->input->post('id_produk');
		$kode_barang = $this->input->post('kode_barang');
		$nama_barang = $this->input->post('nama_barang');
		$harga = filter_var($this->input->post('harga'), FILTER_VALIDATE_INT);
		$kuantitas = filter_var($this->input->post('kuantitas'), FILTER_VALIDATE_INT);

		if (
			!is_string($id) || !ctype_digit($id) ||
			!is_string($kode_barang) || trim($kode_barang) === '' ||
			!is_string($nama_barang) || trim($nama_barang) === '' ||
			$harga === false || $harga < 0 ||
			$kuantitas === false || $kuantitas < 0
		) {
			$this->session->set_flashdata('product_error', 'Data produk tidak valid. Silakan periksa kembali.');
			redirect('Dashboard/produk');
			return;
		}

		$produk = $this->db->where('id_produk', $id)->get('produk')->row_array();
		if (empty($produk)) {
			$this->session->set_flashdata('product_error', 'Produk tidak ditemukan.');
			redirect('Dashboard/produk');
			return;
		}

		$kode_lain = $this->db
			->where('kode_barang', trim($kode_barang))
			->where('id_produk !=', $id)
			->count_all_results('produk');
		if ($kode_lain > 0) {
			$this->session->set_flashdata('product_error', 'Kode produk sudah digunakan. Silakan gunakan kode lain.');
			redirect('Dashboard/produk');
			return;
		}

		$this->db->trans_start();
		$this->db
			->where('id_produk', $id)
			->update('produk', array(
				'kode_barang' => trim($kode_barang),
				'nama_barang' => trim($nama_barang),
				'harga' => $harga,
				'kuantitas' => $kuantitas
			));
		if ($produk['kode_barang'] !== trim($kode_barang)) {
			$this->db
				->where('kode_barang', $produk['kode_barang'])
				->update('transaksi', array('kode_barang' => trim($kode_barang)));
		}
		$this->db->trans_complete();

		if (!$this->db->trans_status()) {
			$this->session->set_flashdata('product_error', 'Produk gagal diperbarui. Silakan coba kembali.');
		}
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
		$isi['produk'] = $this->Model_produk->dataProduk();
		$isi['transaksi'] = $this->Model_produk->dataTransaksi();
		$isi['content'] = 'tampilan_transaksi';

		$this->load->view('templates/header');
		$this->load->view('tampilan_dashboard', $isi);
		$this->load->view('templates/footer');
	}

	public function hapus_transaksi($id)
	{
		$this->db->where('id_pelanggan', $id);
		$this->db->delete('transaksi');
		redirect('Dashboard/transaksi');
	}

	public function kwitansi($id_pelanggan)
	{
		$this->Model_keamanan->getKeamanan();
		if (!preg_match('/^[0-9]{6}$/', $id_pelanggan)) {
			show_404();
		}

		$isi['items'] = $this->Model_produk->detailTransaksi($id_pelanggan);
		if (empty($isi['items'])) {
			show_404();
		}

		$isi['id_pelanggan'] = $id_pelanggan;
		$isi['content'] = 'tampilan_kwitansi';

		$this->load->view('templates/header');
		$this->load->view('tampilan_dashboard', $isi);
		$this->load->view('templates/footer');
	}

	public function simpan_transaksi()
	{
		$kode_barang = $this->input->post('kode_barang');
		$id_transaksi = $this->input->post('id_transaksi');
		$kuantitas = $this->input->post('kuantitas');
		$id_pelanggan = $this->input->post('id_pelanggan');

		if (!is_string($id_pelanggan) || !preg_match('/^[0-9]{6}$/', $id_pelanggan)) {
			$this->session->set_flashdata('transaction_error', 'ID pelanggan tidak valid. Silakan coba kembali.');
			redirect('Dashboard/transaksi');
			return;
		}

		if (!is_array($kode_barang)) {
			$kode_barang = array($kode_barang);
		}
		if (!is_array($id_transaksi)) {
			$id_transaksi = array($id_transaksi);
		}
		if (!is_array($kuantitas)) {
			$kuantitas = array($kuantitas);
		}
		$kode_barang = array_values($kode_barang);
		$id_transaksi = array_values($id_transaksi);
		$kuantitas = array_values($kuantitas);

		if (empty($kode_barang) || count($kode_barang) !== count($id_transaksi) || count($kode_barang) !== count($kuantitas)) {
			$this->session->set_flashdata('transaction_error', 'Data transaksi tidak valid. Silakan pilih kembali.');
			redirect('Dashboard/transaksi');
			return;
		}

		$id_unik = array();
		foreach ($id_transaksi as $id) {
			if (!is_string($id) || !preg_match('/^[0-9]{6}$/', $id) || isset($id_unik[$id])) {
				$this->session->set_flashdata('transaction_error', 'ID transaksi tidak valid. Silakan pilih kembali.');
				redirect('Dashboard/transaksi');
				return;
			}
			$id_unik[$id] = true;
		}

		$id_terpakai = $this->db->select('id_transaksi')
			->where_in('id_transaksi', $id_transaksi)
			->get('transaksi')
			->result_array();
		if (!empty($id_terpakai)) {
			$this->session->set_flashdata('transaction_error', 'ID transaksi sudah digunakan. Silakan coba lagi.');
			redirect('Dashboard/transaksi');
			return;
		}

		foreach ($kode_barang as $kode) {
			if (!is_string($kode) || trim($kode) === '') {
				$this->session->set_flashdata('transaction_error', 'Pilih setidaknya satu produk untuk disimpan.');
				redirect('Dashboard/transaksi');
				return;
			}
		}

		$produk = $this->db->select('kode_barang, kuantitas')
			->where_in('kode_barang', $kode_barang)
			->get('produk')
			->result_array();
		$stok_produk = array();
		foreach ($produk as $item) {
			$stok_produk[$item['kode_barang']] = (int) $item['kuantitas'];
		}
		if (count(array_diff($kode_barang, array_keys($stok_produk))) > 0) {
			$this->session->set_flashdata('transaction_error', 'Ada produk yang tidak valid. Silakan pilih kembali.');
			redirect('Dashboard/transaksi');
			return;
		}

		$jumlah_diminta = array();
		foreach ($kode_barang as $index => $kode) {
			$qty = filter_var($kuantitas[$index], FILTER_VALIDATE_INT);
			if ($qty === false || $qty < 1) {
				$this->session->set_flashdata('transaction_error', 'Kuantitas produk tidak valid.');
				redirect('Dashboard/transaksi');
				return;
			}
			if (!isset($jumlah_diminta[$kode])) {
				$jumlah_diminta[$kode] = 0;
			}
			$jumlah_diminta[$kode] += $qty;
			if ($jumlah_diminta[$kode] > $stok_produk[$kode]) {
				$this->session->set_flashdata('transaction_error', 'Kuantitas melebihi stok tersedia.');
				redirect('Dashboard/transaksi');
				return;
			}
		}

		$data = array();
		foreach ($kode_barang as $index => $kode) {
			$data[] = array(
				'id_transaksi' => $id_transaksi[$index],
				'id_pelanggan' => $id_pelanggan,
				'kode_barang' => $kode,
				'kuantitas' => (int) $kuantitas[$index],
			);
		}

		$this->db->trans_start();
		$this->db->insert_batch('transaksi', $data);
		foreach ($jumlah_diminta as $kode => $jumlah) {
			$this->db->set('kuantitas', 'kuantitas-' . $jumlah, false)
				->where('kode_barang', $kode)
				->update('produk');
		}
		$this->db->trans_complete();
		if (!$this->db->trans_status()) {
			$this->session->set_flashdata('transaction_error', 'Transaksi gagal disimpan. Silakan coba lagi.');
		}
		redirect('Dashboard/transaksi');
	}

	// public function laporan()
	// {
	// 	$this->Model_keamanan->getKeamanan();
	// 	$isi['content'] = 'tampilan_laporan';

	// 	$this->load->view('templates/header');
	// 	$this->load->view('tampilan_dashboard', $isi);
	// 	$this->load->view('templates/footer');
	// }

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('login');
	}
}
