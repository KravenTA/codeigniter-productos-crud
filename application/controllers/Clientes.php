<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Clientes extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Cliente_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['clientes'] = $this->Cliente_model->obtener_todos();
        $this->load->view('templates/header', ['titulo' => 'Clientes']);
        $this->load->view('clientes/index', $data);
        $this->load->view('templates/footer');
    }

    public function crear()
    {
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('nombre', 'Nombre', 'required|max_length[100]');
            $this->form_validation->set_rules('direccion', 'Dirección', 'required|max_length[200]');
            $this->form_validation->set_rules('telefono', 'Teléfono', 'required|max_length[20]');
            $this->form_validation->set_rules('numero_cuenta', 'Número de cuenta', 'required|max_length[20]');

            if ($this->form_validation->run()) {
                $this->Cliente_model->crear([
                    'nombre' => $this->input->post('nombre'),
                    'direccion' => $this->input->post('direccion'),
                    'telefono' => $this->input->post('telefono'),
                    'numero_cuenta' => $this->input->post('numero_cuenta'),
                ]);

                $this->session->set_flashdata('mensaje', 'Cliente creado correctamente.');
                redirect('clientes');
                return;
            }
        }

        $this->load->view('templates/header', ['titulo' => 'Nuevo cliente']);
        $this->load->view('clientes/crear');
        $this->load->view('templates/footer');
    }

    public function editar($id)
    {
        $cliente = $this->Cliente_model->obtener($id);

        if (!$cliente) {
            show_404();
            return;
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('nombre', 'Nombre', 'required|max_length[100]');
            $this->form_validation->set_rules('direccion', 'Dirección', 'required|max_length[200]');
            $this->form_validation->set_rules('telefono', 'Teléfono', 'required|max_length[20]');
            $this->form_validation->set_rules('numero_cuenta', 'Número de cuenta', 'required|max_length[20]');

            if ($this->form_validation->run()) {
                $this->Cliente_model->actualizar($id, [
                    'nombre' => $this->input->post('nombre'),
                    'direccion' => $this->input->post('direccion'),
                    'telefono' => $this->input->post('telefono'),
                    'numero_cuenta' => $this->input->post('numero_cuenta'),
                ]);

                $this->session->set_flashdata('mensaje', 'Cliente actualizado correctamente.');
                redirect('clientes');
                return;
            }

            $cliente->nombre = $this->input->post('nombre');
            $cliente->direccion = $this->input->post('direccion');
            $cliente->telefono = $this->input->post('telefono');
            $cliente->numero_cuenta = $this->input->post('numero_cuenta');
        }

        $this->load->view('templates/header', ['titulo' => 'Editar cliente']);
        $this->load->view('clientes/editar', ['cliente' => $cliente]);
        $this->load->view('templates/footer');
    }

    public function eliminar($id)
    {
        $this->Cliente_model->eliminar($id);
        $this->session->set_flashdata('mensaje', 'Cliente eliminado correctamente.');
        redirect('clientes');
    }
}