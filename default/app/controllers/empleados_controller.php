<?php
class EmpleadosController extends AppController
{
    public function before_filter()
    {


    }

    public function index()
    {
        $this->title = 'Empleados';
        $this->subtitle = 'Sección';
        $this->empleados = (new Empleados())->find();
    }
    public function ver($id)
    {
        $this->empleado = (new Empleados())->find($id);
        $this->title = 'Empleados';
        $this->subtitle = 'Ver Empleado';
    }

    public function registrar()
    {
        $this->empleado = new Empleados();
        $this->title = 'Empleados';
        $this->subtitle = 'Registrar Empleados';

        if (Input::hasPost("empleado")) {
            $params = Input::post("empleado");
            $empleado = new Empleados($params);
            $empleado->create();
        }
    }

    public function editar($id)
    {
        $this->empleado = (new Empleados())->find($id);
        $this->title = 'Empleados';
        $this->subtitle = 'Editar Empleado';

        if (Input::hasPost("empleado")) {
            $params = Input::post("empleado");
            $this->empleado->update($params);
        }
    }

}