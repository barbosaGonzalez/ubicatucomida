<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Restaurantes_model extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	public function registrar($idUsuario, $nombre, $telefono, $descripcion, $horario, $lugar, $zona, $servicio, $precio, $genero, $respuesta)
	{  //ya es active record
		$this->db->insert('restaurantes', array(
				'id_usuario' => $idUsuario,
				'nombre' => $nombre,
				'telefono' => $telefono,
				'imagen' => $respuesta,
				'descripcion' => $descripcion,
				'horarios' => $horario,
				'tipo_lugar' => $lugar,
				'zona' => $zona,
				'servicios' => $servicio,
				'precios_rango' => $precio,
				'genero' => $genero
			));
		return $this->db->insert_id();
	}

	public function eliminar($id)  //ya es active record
	{  //ya es active record
		if($this->db->delete('restaurantes', array('id_restaurante' => $id)))
			return true;
		else
			return false;
	}

	public function validarRestaurante($restaurante)
	{
		$sql = "SELECT COUNT(*) AS result FROM restaurantes WHERE nombre = '".$restaurante."'";
		$query = $this->db->query($sql);
		return $query->row();
	}

	public function obtenerPropiaInformacion($id)
	{   //ya es active record
		//$result=$this->db->get_where('restaurantes', array('id_restaurante' => $id));
		$result=$this->db->query("SELECT r.id_restaurante, r.nombre, r.telefono, r.descripcion, r.horarios, r.tipo_lugar, r.zona, r.genero, r.servicios, r.precios_rango, municipios.Municipio, c.colonia, u.calle_numero, c.codigo, CONCAT(us.nombre,' ',us.appat,' ',us.apmat) AS encargado FROM restaurantes AS r  INNER JOIN ubicacion AS u ON r.id_restaurante = u.id_restaurante INNER JOIN colonias AS c ON u.id_colonia = c.idColonia INNER JOIN municipios ON c.municipio = municipios.id_municipio INNER JOIN usuarios AS us ON us.id_usuario = r.id_usuario WHERE r.id_restaurante=$id");
		return $result->result_array();
	}

	public function obtenerRestaurantes($peticion)
	{  
		if($peticion=='')
			$result = $this->db->query("SELECT * FROM restaurantes");
		elseif(($peticion == 'Americana') || ($peticion == 'Argentina') || ($peticion == 'Mexicana') || ($peticion == 'Italiana') || ($peticion == 'Cubana') || ($peticion == 'China') || ($peticion == 'Francesa') || ($peticion == 'Japonesa') || ($peticion == 'Oaxaquena') || ($peticion == 'Pescados') || ($peticion == 'Cafe'))
			$result = $this->db->query("SELECT * FROM restaurantes WHERE genero LIKE '".$peticion."'");
		else
			$result = $this->db->query("SELECT * FROM restaurantes WHERE nombre LIKE '%".$peticion."%'");
		return $result->result_array();
	}

	public function contarRestaurantes($peticion)
	{  
		if(($peticion == 'Americana') || ($peticion == 'Argentina') || ($peticion == 'Mexicana') || ($peticion == 'Italiana') || ($peticion == 'Cubana') || ($peticion == 'China') || ($peticion == 'Francesa') || ($peticion == 'Japonesa') || ($peticion == 'Oaxaquena') || ($peticion == 'Pescados') || ($peticion == 'Cafe'))
			$this->db->from('restaurantes')->where('genero', $peticion);
		else
			$this->db->from('restaurantes')->like('genero', $peticion, 'both');
		return $this->db->count_all_results();
	}

	public function obtenerRestauranteCorto()
	{   //ya es active record
		$id = $this->session->userdata('idUser');
		//$result=$this->db->get_where('restaurantes', array('id_usuario' => $id));
		$this->db->select('id_restaurante, nombre');
		$this->db->where('id_usuario',$id);
		$result = $this->db->get('restaurantes');
		//$result=$this->db->query("SELECT * FROM restaurantes WHERE id_usuario=$id");
		return $result->result_array();
	}

	public function editar($id, $nombre, $domicilio, $telefono, $descripcion, $horario, $lugar, $zona, $genero, $servicio, $precio, $encargado)
	{
		$data = array(
               'nombre' => $nombre,
               'telefono' => $telefono,
               'descripcion' => $descripcion,
               'horarios' => $horario,
               'tipo_lugar' => $lugar,
               'zona' => $zona,
               'servicios' => $servicio,
               'precios_rango' => $precio,
               'genero' => $genero
            );
		$this->db->where('id_restaurante', $id);
		if($this->db->update('restaurantes', $data))
			return true;
		else
			return false;
	}

	public function obtenerPropioRestaurante($id)
	{
		$result = $this->db->query("SELECT r.id_restaurante, r.nombre, r.telefono, r.imagen, r.descripcion, r.horarios, r.telefono, r.zona, r.tipo_lugar, r.precios_rango, r.genero,u.latitud, u.longitud,  CONCAT(municipios.Municipio, ', ',c.colonia, ', ',u.calle_numero,', ',c.codigo) AS 'domicilio' FROM restaurantes AS r INNER JOIN ubicacion AS u ON r.id_restaurante = u.id_restaurante INNER JOIN colonias AS c ON u.id_colonia = c.idColonia INNER JOIN municipios ON c.municipio = municipios.id_municipio WHERE r.id_restaurante = $id");
		//$result = $this->db->query("SELECT * FROM restaurantes WHERE id_restaurante=$id");
		return $result->result_array();
	}

	public function obtenerMisRestaurantes($idRestaurantero)
	{  //ya es active record
		$result = $this->db->query("SELECT r.id_restaurante, r.nombre, CONCAT(municipios.Municipio, ', ',c.colonia, ', ',u.calle_numero,', ',c.codigo) AS 'domicilio', CONCAT(us.nombre,' ',us.appat,' ',us.apmat) AS encargado, r.zona, r.precios_rango FROM restaurantes AS r INNER JOIN ubicacion AS u ON r.id_restaurante = u.id_restaurante INNER JOIN colonias AS c ON u.id_colonia = c.idColonia INNER JOIN municipios ON c.municipio = municipios.id_municipio INNER JOIN usuarios AS us ON us.id_usuario = r.id_usuario WHERE r.id_usuario=$idRestaurantero");
		return $result->result_array();
	}
}