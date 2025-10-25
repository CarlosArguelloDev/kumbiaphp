<?php


Class Empleados extends ActiveRecord{
    public function initialize() {
        $this->has_many('ventas', 'model: Ventas', 'fk: empleado_id');

        $this->validates_presence_of('empleado.nombre', 'message: El nombre es requerido');
        $this->validates_presence_of('empleado.puesto', 'message: El puesto es requerido');
        $this->validates_presence_of('empleado.email', 'message: El email es requerido');
        $this->validates_format_of('empleado.email', '/^[^@\s]+@[^@\s]+\.[^@\s]+$/', 'message: El formato del email no es válido');
        $this->validates_presence_of('empleado.telefono', 'message: El teléfono es requerido');
        $this->validates_format_of('empleado.telefono', '/^[0-9]{7,15}$/', 'message: El teléfono debe contener solo números (7 a 15 dígitos)');

    }
}