<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bitacora_model extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		//Do your magic here
	}

	public function agregar($id, $accion)
	{
		//aquí va la sentencia para la bitacora
		$this->db->insert('bitacora', array(
			'id' => $id,
			'accion' => $accion,
			'fecha' => date("Y-m-d H:i:s", time())
		));
		return $this->db->insert_id();
	}
}