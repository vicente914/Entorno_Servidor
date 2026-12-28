<?php
declare(strict_types=1);

namespace Repositories;

use Repositories\ProductoRepositoryInterface;
use Lib\DataBase;
use Models\Producto;

final class ProductoRepository implements ProductoRepositoryInterface{
    
    private const COLUMNAS = 'id, categoria_id, nombre, descripcion, precio, precio_oferta, stock, activo, imagen';
    private DataBase $db;
    
    public function __construct(?DataBase $db = null){
    // TODO: guarda $db, o DataBase::getInstancia() si es null
        $this->db = $db ?? DataBase::getInstancia();
    }
    
    /** @return Producto[] */
    public function findAllActivos(): array{
        $sql = 'SELECT ' . self::COLUMNAS . ' FROM productos WHERE activo = 1 ORDER BY nombre';
        // TODO: ejecuta, lee con fetchAll() y convierte cada fila con hidratar()
        $this->db->execute($sql);
        $filas = $this->db->fetchAll();
        return array_map(fn(array $f): Producto => $this->hidratar($f), $filas);
        
    }
    
    public function findById(int $id): ?Producto{
        $sql = 'SELECT ' . self::COLUMNAS . ' FROM productos WHERE id = :id';
        // TODO: ejecuta con el parámetro :id, lee las filas y devuelve el Producto o null
        $this->db->execute($sql, [':id' => ['value' => $id]]);
        $fila = $this->db->fetchRow();
       
        return $fila === null ? null : $this->hidratar($fila);
    }
    
    /** Convierte una fila de la base de datos en un objeto Producto. */
    private function hidratar(array $fila): Producto{
    // TODO: new Producto(...) con argumentos con nombre
        $p = new Producto(
            id: (int) $fila['id'],
            categoriaId: (int) $fila['categoria_id'],
            nombre: $fila['nombre'],
            descripcion: $fila['descripcion'],
            precio: (string) $fila['precio'],
            precioOferta: $fila['precio_oferta'] === null ? null : (string) $fila['precio_oferta'],
            stock: (int) $fila['stock'],
            activo: (bool) $fila['activo'],
            imagen: $fila['imagen']
        );

        return $p;
    }

    /** CREATE: inserta un producto y devuelve su id. */
    public function create(Producto $producto): int{
        $sql = 'INSERT INTO productos
        (categoria_id, nombre, descripcion, precio, precio_oferta, stock, activo, imagen)
        VALUES
        (:categoria_id, :nombre, :descripcion, :precio, :precio_oferta, :stock, :activo, :imagen)';
        // TODO: $this->db->execute($sql, [ ... ocho parámetros con la forma ['value' => ...] ... ]);
        $this->db->execute($sql, ['categoria_id' => ['value' => $categoriaId], 'nombre' => ['value' => $nombre], 'descripcion' => ['value' => $descripcion], 'precio' => ['value' => $precio], 'precio_oferta' => ['value' => $precioOferta], 'stock' => ['value' => $stock], 'activo' => ['value' => $activo], 'imagen' => ['value' => $imagen]]);
        // TODO: devuelve el id generado
        $id = $this->db->fetchRow();
        return 
    }
}