<?php

declare(strict_types=1);

$camposTienda = [
    'id_tienda' => ['label' => 'ID de tienda', 'max' => 4, 'required' => true],
    'nombre_tienda' => ['label' => 'Nombre', 'max' => 40, 'required' => true],
    'direcc_tienda' => ['label' => 'Dirección', 'max' => 40],
    'ciudad' => ['label' => 'Ciudad', 'max' => 15],
    'estado' => ['label' => 'Estado', 'max' => 2],
    'pais' => ['label' => 'País', 'max' => 3],
    'cod_postal' => ['label' => 'Código postal', 'max' => 5],
    'terminos' => ['label' => 'Términos', 'max' => 6],
];

function validarTienda(array $campos, string $id): array
{
    $datos = [];
    $errores = [];

    foreach ($campos as $nombre => $campo) {
        $valor = $nombre === 'id_tienda' ? $id : postText($nombre);
        $datos[$nombre] = $valor;

        if (($campo['required'] ?? false) && $valor === '') {
            $errores[$nombre] = "Completa el campo «{$campo['label']}».";
        } elseif (textLength($valor) > $campo['max']) {
            $errores[$nombre] = "El campo «{$campo['label']}» admite hasta {$campo['max']} caracteres.";
        }
    }

    return [$datos, $errores];
}
