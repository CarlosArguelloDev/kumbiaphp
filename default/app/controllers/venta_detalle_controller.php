<?php
class VentaDetalleController extends AppController
{
    public function before_filter()
    {

    }

    public function index()
    {
        $this->venta_detalles = (new VentaDetalle())->find();
        $this->title = 'Venta Detalle';
        $this->subtitle = 'Inicio';
    }

    public function ver($id)
    {
        $this->venta_detalle = (new VentaDetalle())->find($id);
        $this->title = 'Venta Detalle';
        $this->subtitle = 'Ver Venta Detalle';
    }

    public function registrar()
    {
        $this->venta_detalle = new VentaDetalle();
        $this->title = 'Venta Detalle';
        $this->subtitle = 'Registrar Venta Detalle';

        if (Input::hasPost("venta_detalle")) {
            $params = Input::post("venta_detalle");
            $venta_detalle = new VentaDetalle($params);
            $venta_detalle->create();
        }
    }

    public function editar($id)
    {
        $this->venta_detalle = (new VentaDetalle())->find($id);
        $this->title = 'Venta Detalle';
        $this->subtitle = 'Editar Venta Detalle';

        if (Input::hasPost("venta_detalle")) {
            $params = Input::post("venta_detalle");
            $this->venta_detalle->update($params);
        }
    }
}
