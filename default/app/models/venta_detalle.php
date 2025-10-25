<?php
// models/venta_detalle.php
// se llama igual que la tabla

class VentaDetalle extends ActiveRecord
{
    public function initialize(){
        $this->belongs_to('venta', 'model: Ventas', 'fk: venta_id');
        $this->belongs_to('fruta', 'model: Frutas', 'fk: fruta_id');

        $this->validates_presence_of('venta_detalle.venta_id', 'message: El ID de la venta es requerido');
        $this->validates_presence_of('venta_detalle.fruta_id', 'message: El ID de la fruta es requerido');
        $this->validates_presence_of('venta_detalle.descripcion', 'message: La descripción es requerida');
    }
}