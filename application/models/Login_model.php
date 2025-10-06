<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		//Do your magic here
	}

	public function login($username, $contra) //Active
	{
		$this->db->select('id_usuario, nombre, appat, apmat, nick, nivel, estatus, domicilio, colonia, foto');
		$this->db->where('nick',$username);
		$this->db->where('password',$contra);
		$result = $this->db->get('usuarios');
		return $result->result();
	}

	public function activar($id) //Active
	{
		if($result=$this->db->query("UPDATE usuarios SET estatus=2 WHERE id_usuario=$id"))
			return true;
		else
			return false;
	}
	
}