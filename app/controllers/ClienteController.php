<?php
require_once __DIR__ . '/../models/Cliente.php';

class ClienteController
{
    public function crear()
    {
        try {
            $modelcliente = new Cliente();
            $clientes = $modelcliente->getAll();
            require_once __DIR__ . '/../views/cliente/crear.php';
        } catch (Exception $e) {
            echo "Error en la visualización de clientes: " . $e->getMessage();
            exit();
        }
    }

    public function index()
    {
        try {
            $modelcliente = new Cliente();
            $clientes = $modelcliente->getAll();
            require_once __DIR__ . '/../views/cliente/index.php';
        } catch (Exception $e) {
            echo "Error en la visualización de clientes: " . $e->getMessage();
            exit();
        }
    }

    public function Guardar()
    {
        $nDocCliente = $_POST['nDocCliente'];
        $nombreClie = $_POST['nombreClie'];
        $telefonoClie = $_POST['telefonoClie'];
        $direccionClie = $_POST['direccionClie'];
        $correoClie = $_POST['correoClie'];
        $idCiudad = $_POST['idCiudad'];

        $cliente = new Cliente();
        $resultado = $cliente->Guardar($idCiudad, $nDocCliente, $nombreClie, $telefonoClie, $direccionClie, $correoClie);

        if ($resultado) {
            echo "Cliente guardado correctamente";
            $this->index();
        } else {
            echo "El cliente no se pudo guardar";
        }
    }
    public function editar()
    {
        $id = filter_input(INPUT_GET, 'nDocCliente', FILTER_VALIDATE_INT);

        if (!$id) {
            echo "ocurrio un error buscando el id";
        }



        $cliente = new Cliente();
        $cliente = $cliente->getById($id);


        require_once __DIR__ . '/../views/cliente/editar.php';
    }
    public function eliminar()
    {
        $id = $_GET['id'] ?? $_GET['nDocCliente'] ?? null;

        $cliente = new Cliente();
        $resultado = $cliente->eliminar($id);

        header("Location: /cliente/index");
        exit();
    }
    public function listarJson()
    {
        header('Content-Type: application/json; charset=utf-8');

        $cliente = new Cliente();

        $clientes_lista = $cliente->getAll();

        echo json_encode($clientes_lista, JSON_PRETTY_PRINT, JSON_UNESCAPED_UNICODE);
    }
    public function guardarJson()
    {
        header("content-Type: application/json ");
        $json = file_get_contents("php://input");
        $datos = json_decode($json, true);
        $nDocCliente = $datos['nDocCliente'];
        $nombreClie = $datos['nombreClie'];
        $telefonoClie = $datos['telefonoClie'];
        $direccionClie = $datos['direccionClie'];
        $correoClie = $datos['correoClie'];
        $idCiudad = $datos['idCiudad'];

        $cliente = new Cliente();


        $resultado = $cliente->Guardar(
            $idCiudad,
            $nDocCliente,
            $nombreClie,
            $telefonoClie,
            $direccionClie,
            $correoClie

        );

        if ($resultado) {
            echo json_encode([
                "success" => true,
                "mensaje" => "Cliente registrado correctamente"
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "mensaje" => "Error al registrar el cliente"
            ]);
        }
    }
}

