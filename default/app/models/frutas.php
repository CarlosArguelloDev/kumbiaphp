<?php
// models/frutas.php
// se llama igual que la tabla

Class Frutas extends ActiveRecord{
    public function initialize() {
        $this->validates_presence_of('fruta.nombre', 'message: El nombre es requerido');
        $this->validates_presence_of('fruta.color', 'message: El color es requerido');
        $this->validates_presence_of('fruta.origen', 'message: El origen es requerido');
    }
}