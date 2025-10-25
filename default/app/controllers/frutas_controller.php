<?php
// app/controllers/frutas_controller.php

// FrutasController -> frutas_controller.php
class FrutasController extends AppController
{
    public function before_filter()
    {


    }
    // Vista: app/views/frutas/index.phtml
    // URL: /frutas ó /frutas/index
    public function index()
    {
        $this->frutas = (new Frutas())->find();
        $this->title = 'Frutas';
        $this->subtitle = 'Sección';
    }
    //vista app/views/frutas/ver.phtml
    //url: frutas/ver/:id -> frutas/ver/5
    public function ver($id)
    {
        $this->fruta = (new Frutas())->find($id);
        $this->title = 'Frutas';
        $this->subtitle = 'Ver Frutas';
    }

    public function registrar(){
        $this->fruta = new Frutas();
        $this->title = 'Frutas';
        $this->subtitle = 'Registrar Frutas';
        if(Input::hasPost("fruta")){
            $params = Input::post("fruta");
            $fruta = new Frutas($params);
            $fruta->create();
        }
    }
    public function editar($id){
        $this->fruta = (new Frutas())->find($id);
        $this->title = 'Frutas';
        $this->subtitle = 'Editar Frutas';
        if(Input::hasPost("fruta")){
            $params = Input::post("fruta");
            $this->fruta->update($params);
        }
    }
}