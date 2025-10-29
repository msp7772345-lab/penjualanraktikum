<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model {
    protected $_table = "kategori";
    protected $_primary = "id";

    public function getAll()
    {
        return $this->db->get($this->_table)->result();
    }

    public function save()
    {
        $data = array(
            'name' => htmlspecialchars($this->input->post('name')),
        );
        return $this->db->insert($this->_table, $data);
    }

    public function getById($id)
    {
        return $this->db->get_where($this->_table, array($this->_primary => $id))->row();
    }

    public function editData()
    {
        $data = array(
            'name' => htmlspecialchars($this->input->post('name')),
        );

        $this->db->where($this->_primary, $this->input->post('id'));
        return $this->db->update($this->_table, $data);
    }

    public function delete($id)
    {
        return $this->db->delete($this->_table, array($this->_primary => $id));
    }
}
