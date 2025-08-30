<?php
namespace App\Models;

class GatoModel {
    private static $gatos = [
        1 => ['id' => 1, 'nombre' => 'Whiskas', 'raza' => 'Calleja'],
        2 => ['id' => 2, 'nombre' => 'Leon', 'raza' => 'Rubio']
    ];

    public function obtenerTodos() {
        return self::$gatos;
    }

    public function obtenerPorId($id) {
        return self::$gatos[$id] ?? null;
    }

    public function agregar($data) {
        $id = max(array_keys(self::$gatos)) + 1;
        self::$gatos[$id] = ['id' => $id, 'nombre' => $data['nombre'], 'raza' => $data['raza']];
    }

    public function actualizar($id, $data) {
        if (isset(self::$gatos[$id])) {
            self::$gatos[$id]['nombre'] = $data['nombre'];
            self::$gatos[$id]['raza'] = $data['raza'];
        }
    }

    public function eliminar($id) {
        unset(self::$gatos[$id]);
    }
}
