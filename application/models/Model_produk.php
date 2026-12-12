<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_produk extends CI_Model
{
	public function dataProduk()
	{
		$sql = "SELECT produk.id_produk,produk.kode_barang,produk.nama_barang,produk.harga FROM `produk`;";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function jumlahProduk()
	{
		$sql = "SELECT COUNT(*) as jumlah FROM `produk`;";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
}
