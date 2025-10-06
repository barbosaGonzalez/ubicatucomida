<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pedido_model extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		//$this->load->database();
		//Do your magic here
	}

	public function obtener()
	{
		$id = $this->session->userdata('idUser');
		$sql ="SELECT pedido.*,restaurantes.nombre AS 'nombre_res', usuarios.nombre AS 'nombre_user', platillos.nombre AS 'nombre_pla' FROM pedido INNER JOIN usuarios ON pedido.id_usuario = usuarios.id_usuario INNER JOIN platillos ON pedido.id_platillo = platillos.id_platillo INNER JOIN restaurantes ON pedido.id_restaurante = restaurantes.id_restaurante WHERE restaurantes.id_usuario = $id";
		$result = $this->db->query($sql);
		return $result->result_array();
	}

	public function agregar($idPlatillo, $idRestaurante, $idUsuario, $total)
	{
		//ya es active record
		$this->db->insert('pedido', array(
			'id_restaurante' => $idRestaurante,
			'id_usuario' => $idUsuario,
			'id_platillo' => $idPlatillo,
			'estatus' => 1,
			'total' => $total
		));
		return $this->db->insert_id();
	}
}