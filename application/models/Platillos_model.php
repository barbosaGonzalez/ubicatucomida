<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Platillos_model extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		//Do your magic here
	}

	public function registrar($idRestaurante, $nombre, $precio, $ingredientes, $personas, $calorias) //Active
	{
		$this->db->insert('platillos', array(
				'id_restaurante' => $idRestaurante,
				'nombre' => $nombre,
				'precio' => $precio,
				'ingredientes' => $ingredientes,
				'num_personas' => $personas,
				'calorias' => $calorias,
				'estatus' => 1
			));
		return $this->db->insert_id();
	}

	public function eliminar($idPlatillo)  //ya es active record
	{
		if($this->db->delete('platillos', array('id_platillo' => $idPlatillo)))
			return true;
		else
			return false;
	}

	public function obtener($idRestaurantero)
	{
		//$this->db->select('id_platillo, nombre, precio, ingredientes, num_personas, calorias');
		//$result = $this->db->get('platillos');
		$result = $this->db->query("SELECT id_platillo, nombre, precio, ingredientes, num_personas, calorias FROM platillos WHERE id_restaurante IN (SELECT id_restaurante FROM restaurantes WHERE id_usuario = $idRestaurantero)");
		return $result->result_array();
	}

	public function obtenerMisPlatillos2($idRestaurante)
	{
		//$this->db->select('id_platillo, nombre, precio, ingredientes, num_personas, calorias');
		//$result = $this->db->get('platillos');
		$result = $this->db->query("SELECT id_platillo, nombre, precio, ingredientes, num_personas, calorias FROM platillos WHERE id_restaurante = $idRestaurante");
		return $result->result_array();
	}

}