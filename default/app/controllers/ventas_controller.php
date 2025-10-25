<?php
class VentasController extends AppController
{
    public function before_filter()
    {


    }

    public function index()
    {
        $this->ventas = (new Ventas())->find();
        $this->title = 'Ventas';
        $this->subtitle = 'Inicio';
    }
    public function ver($id)
    {
        $this->venta = (new Ventas())->find($id);
        $this->title = 'Ventas';
        $this->subtitle = 'Ver venta';
    }

    public function registrar()
    {
        $this->venta = new Ventas();
        $this->title = 'Ventas';
        $this->subtitle = 'Registrar venta';

        if (Input::hasPost("venta")) {
            $params = Input::post("venta");
            $venta = new Ventas($params);
            $venta->create();
        }
    }

    public function editar($id)
    {
        $this->venta = (new Ventas())->find($id);
        $this->title = 'Ventas';
        $this->subtitle = 'Editar venta';

        if (Input::hasPost("venta")) {
            $params = Input::post("venta");
            $this->venta->update($params);
        }
    }
}