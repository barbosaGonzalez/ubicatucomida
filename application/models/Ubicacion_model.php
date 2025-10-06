<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ubicacion_model extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		//$this->load->database();
		//Do your magic here
	}

	public function agregarUbicacion($idRestaurante, $lat, $lng, $calleNumero)
	{  //ya es active record
		$this->db->insert('ubicacion', array(
				'id_restaurante' => $idRestaurante,
				'latitud' => $lat,
				'longitud' => $lng,
				'calle_numero' => $calleNumero
			));
		return $this->db->insert_id();
	}

	public function obtenerMunicipios()
	{
		$this->db->select('id_municipio, Municipio');
		$this->db->where('Estado',6);
		$result = $this->db->get('municipios');
		return $result->result();
	}

	public function obtenerCodigos($idMunicipio)
	{
		$sql = "SELECT DISTINCT (codigo) FROM colonias WHERE municipio = ".$idMunicipio;
		$result = $this->db->query($sql);
		return $result->result();
	}

	public function obtenerColonias($idCodigo)
	{
		$sql= "SELECT idColonia, UPPER(colonia) AS colonia FROM colonias WHERE codigo = $idCodigo ORDER BY colonia ASC";
		$result = $this->db->query($sql);
		return $result->result();
	}
}