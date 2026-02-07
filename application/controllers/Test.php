<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Test extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('Test_model');

    }
    public function index(){
        // $data['users']=$this->Test_model->get_all();
        // $this->load->view('test_view',$data);
        $this->load->view('test');
    }
    public function add(){
        $this->load->view('test');
    }
    // public function getdata(){
    //     header('Content-Type: application/json');
    //     $name=json_decode(file_get_contents('php://input'))->name;
        
    //     $response=['message'=>'data fetched successfully for name: '.$name];
    //     echo json_encode($response);
    // }
    public function getdata(){
        echo json_encode(['message'=>'data fetched successfully']);
    }
    // public function insert(){
    //     $config['upload_path']='./uploads/';
    //     $this->load->library('upload', $config);
    //     if(!$this->upload->do_upload('image')){
    //         $error=$this->upload->display_errors();
    //         $this->session->set_flashdata('msg',$error);
    //         redirect('Test');
    //     }
    //     else{
    //         $filedata=$this->upload->data();
    //     }

    //     $data=[
    //         'name'=>$this->input->post('name'),
    //         'email'=>$this->input->post('email'),
    //         'image'=>$filedata['file_name']
    //     ];
    //     print_r($data);
    //     exit;
    //     $this->Test_model->insert($data);
    //     redirect('Test');
    // }
    public function insert()
{
    $this->load->model('Test_model');

    $config['upload_path']   = './uploads/';
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size']      = 2048;

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload('image')) {
        echo $this->upload->display_errors();
        exit;
    }

    $filedata = $this->upload->data();

    $data = [
        'name'  => $this->input->post('name'),
        'email' => $this->input->post('email'),
        'image' => $filedata['file_name']
    ];

    // echo '<pre>';
    // print_r($data);
    // exit;

    $this->Test_model->insert($data);
    redirect('Test');
}

    public function edit($id){
        $data['users']=$this->Test_model->edit($id);
        $this->load->view('test_edit', $data);
    }
    public function update(){
        $id=$this->input->post('id');
        $old_image=$this->input->post('old_image');
        $image=$old_image;
        if(!empty($_FILES['image']['name'])){
           $config['upload_path']='./uploads/';
           $this->load->library('upload',$config);
           if(!$this->upload->do_upload('image')){
            $error=$this->upload->display_errors();
            exit;
           }
        $filename=$this->upload->data();
        if(file_exists('./uploads/'.$old_image)){
            unlink('./uploads/'.$old_image);
        }
    }

        $data=[
            'name'=>$this->input->post('name'),
            'email'=>$this->input->post('email'),
            'image'=>$filename['file_name']
        ];
        $this->Test_model->update($id,$data);
        redirect('Test');
    }
    public function delete($id){
       $this->Test_model->delete($id);
       redirect('Test');
    }
}