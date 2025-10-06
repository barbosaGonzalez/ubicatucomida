<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Complementos_model extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		//Do your magic here
	}

	public function registrar($nombre, $precio, $idRestaurante)
	{//ya es active record
		$this->db->insert('complementos', array(
				'nombre' => $nombre,
				'precio' => $precio,
				'id_restaurante' => $idRestaurante
			));
		return $this->db->insert_id();
	}

	public function eliminar($idComplemento)
	{  //ya es active record
		if($this->db->delete('complementos', array('id_complemento' => $idComplemento)))
			return true;
		else
			return false;
	}

	public function obtener($idRestaurantero)
	{
		//$this->db->select('id_complemento, nombre, precio');
		//$result = $this->db->get('complementos');
		//$result = $this->db->query("SELECT id_restaurante, nombre, domicilio, encargado, zona, precios_rango FROM restaurantes WHERE id_usuario=$id_restaurantero");
		$result = $this->db->query("SELECT id_complemento, nombre, precio FROM complementos WHERE id_restaurante IN (SELECT id_restaurante FROM restaurantes WHERE id_usuario = $idRestaurantero)");
		return $result->result_array();
	}
}