<?php
require_once "Modelo/SanitizarEntrada.php";

class ObjProductos {

    private $controlError = array();
    private $id;
    private $Codigo;
    private $Producto;
    private $Precio;
    private $Cantidad;
    private $pdo;
    private $idp;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function DatosRequeridos(array $datos) {
        $this->Codigo   = SanitizarEntrada::limpiarXSS($datos["codigo"]);
        $datos["producto"] = SanitizarEntrada::limpiarXSS($datos["producto"]);
        $this->Producto = SanitizarEntrada::TipoTitulo($datos["producto"]);
        $this->Precio   = $datos["precio"];
        $this->Cantidad = $datos["cantidad"];
    }

    public function setId(int $id) {
        $this->idp = $id;
    }

    public function getCodigo()   { return $this->Codigo; }
    public function getCantidad() { return $this->Cantidad; }
    public function getPrecio()   { return $this->Precio; }
    public function getProducto() { return $this->Producto; }

    public function registrarProductos() {
        $data = [
            "codigo"   => $this->Codigo,
            "producto" => $this->Producto,
            "precio"   => $this->Precio,
            "cantidad" => $this->Cantidad
        ];
        return $this->pdo->insertSeguro("productos", $data);
    }

    public function AllProducts() {
        return $this->pdo->Arreglos("SELECT * FROM productos");
    }

    // PUT — actualizar por id
    public function actualizarProducto() {
        $dataActualizar = [
            "codigo"   => $this->Codigo,
            "producto" => $this->Producto,
            "precio"   => $this->Precio,
            "cantidad" => $this->Cantidad
        ];
        $condicion = ["id" => $this->idp];
        return $this->pdo->updateSeguro("productos", $dataActualizar, $condicion);
    }

    // DELETE — eliminar por id
    public function eliminarProducto(int $id) {
        $this->pdo->del("productos", "id = $id");
        return true;
    }
}