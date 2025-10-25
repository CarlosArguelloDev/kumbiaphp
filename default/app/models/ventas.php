<?php


Class Ventas extends ActiveRecord{
    public function initialize(){
        $this->belongs_to('vendedor','model: Empleados', 'fk: empleado_id');
        $this->belongs_to('comprador','model: Clientes', 'fk: cliente_id');

        $this->validates_presence_of('venta.folio', 'message: El folio es requerido');
        $this->validates_presence_of('venta.cliente_id', 'message: El ID del cliente es requerido');
        $this->validates_presence_of('venta.empleado_id', 'message: El ID del empleado es requerido');
    }


}