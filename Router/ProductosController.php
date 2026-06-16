<?php
require_once "Modelo/conexion.php";
require_once "Modelo/ValidarForm.php";
require_once "Modelo/Productos.php";

class ProductoController {

    private $db;
    private $myProducto;
    private $misDatos;

    public function __construct() {
        $this->db        = new mod_db();
        $this->misDatos  = new FormValidator();
        $this->myProducto = new ObjProductos($this->db);
    }

    // POST — crear producto
    public function crearProducto() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (is_null($data)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "JSON inválido. Usa Content-Type: application/json"]);
            exit;
        }

        $this->misDatos->enviarDatos($data);
        $this->misDatos->setRequiredFields(['codigo', 'producto', 'precio', 'cantidad']);
        $this->misDatos->validate();

        if ($this->misDatos->getError()) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Datos con errores", "errores" => $this->misDatos->getErrorArray()]);
            return;
        }

        $this->myProducto->DatosRequeridos($data);

        if ($this->myProducto->registrarProductos()) {
            http_response_code(201);
            echo json_encode(["success" => true, "message" => "Producto creado exitosamente"]);
        } else {
            http_response_code(503);
            echo json_encode(["success" => false, "message" => "Error al crear producto"]);
        }
    }

    // GET — listar todos
    public function listarProductos() {
        $resultados = $this->myProducto->AllProducts();

        if (count($resultados) > 0) {
            $product_arr = [];
            foreach ($resultados as $row) {
                $product_arr[] = [
                    "id"       => $row["id"],
                    "codigo"   => $row["codigo"],
                    "producto" => $row["producto"],
                    "precio"   => $row["precio"],
                    "cantidad" => $row["cantidad"]
                ];
            }
            http_response_code(200);
            echo json_encode(["success" => true, "total" => count($product_arr), "data" => $product_arr]);
        } else {
            http_response_code(404);
            echo json_encode(["success" => false, "message" => "No se encontraron productos"]);
        }
    }

    // PUT — actualizar producto
    public function actualizarProducto() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (is_null($data) || empty($data['id'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "JSON inválido o falta el id"]);
            return;
        }

        $this->misDatos->enviarDatos($data);
        $this->misDatos->setRequiredFields(['codigo', 'producto', 'precio', 'cantidad']);
        $this->misDatos->validate();

        if ($this->misDatos->getError()) {
            http_response_code(400);
            echo json_encode(["success" => false, "errores" => $this->misDatos->getErrorArray()]);
            return;
        }

        $this->myProducto->DatosRequeridos($data);
        $this->myProducto->setId((int)$data['id']);

        if ($this->myProducto->actualizarProducto()) {
            http_response_code(200);
            echo json_encode(["success" => true, "message" => "Producto actualizado exitosamente"]);
        } else {
            http_response_code(503);
            echo json_encode(["success" => false, "message" => "Error al actualizar"]);
        }
    }

    // DELETE — eliminar producto
    public function eliminarProducto() {
        $data = json_decode(file_get_contents("php://input"), true);
        $id   = $data['id'] ?? $_GET['id'] ?? null;

        if (!$id || !is_numeric($id)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Se requiere un id válido"]);
            return;
        }

        $this->myProducto->eliminarProducto((int)$id);
        http_response_code(200);
        echo json_encode(["success" => true, "message" => "Producto eliminado exitosamente"]);
    }
}