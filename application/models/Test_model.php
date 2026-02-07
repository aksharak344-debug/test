<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Test_model extends CI_Model{
    public function insert($data){
        $this->db->insert('users',$data);
    }
    public function update($id,$data){
        return $this->db->where('id',$id)->update('users',$data);
        
    }
    public function get_all(){
        return $this->db->get('users')->result();
    }
    public function edit($id){
        return $this->db->where('id',$id)->get('users')->row();
    }
    public function delete($id){
        return $this->db->where('id',$id)->delete('users');
    }
}