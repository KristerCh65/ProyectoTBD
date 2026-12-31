<?php

return [
    'alpha_dash' => 'El campo :attribute solo puede tener letras, números, guiones y guiones bajos.',
    'array' => 'El campo :attribute no es válido.',
    'between' => [
        'numeric' => 'El campo :attribute debe estar entre :min y :max.',
        'string' => 'El campo :attribute debe tener entre :min y :max caracteres.',
    ],
    'confirmed' => 'Las contraseñas no coinciden.',
    'date_format' => 'El campo :attribute no es una fecha válida.',
    'decimal' => 'El campo :attribute puede tener hasta 2 decimales.',
    'email' => 'Escribí un correo válido.',
    'exists' => 'El campo :attribute ya no existe. Elegí otro.',
    'image' => 'El archivo debe ser una imagen.',
    'in' => 'El campo :attribute no es válido.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'max' => [
        'array' => 'El campo :attribute puede tener hasta :max elementos.',
        'file' => 'El archivo puede pesar hasta :max KB.',
        'numeric' => 'El campo :attribute puede ser hasta :max.',
        'string' => 'El campo :attribute puede tener hasta :max caracteres.',
    ],
    'mimes' => 'El archivo debe ser de tipo :values.',
    'min' => [
        'array' => 'Agregá al menos un artículo.',
        'numeric' => 'El campo :attribute debe ser :min o más.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'numeric' => 'El campo :attribute debe ser un número.',
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute no es válido.',
    'unique' => 'Ya existe un registro con ese valor en :attribute.',
    'uploaded' => 'No se pudo subir el archivo. Probá con uno más liviano.',

    'attributes' => [
        'name' => 'nombre', 'last_name' => 'apellido', 'username' => 'usuario', 'type_user' => 'tipo',
        'password' => 'contraseña', 'login' => 'correo o usuario', 'email' => 'correo', 'telefono' => 'teléfono',
        'descripcion' => 'descripción', 'articulo_id' => 'artículo', 'material_id' => 'material',
        'cliente_id' => 'cliente', 'empleado_id' => 'atiende', 'lineas' => 'artículos',
        'lineas.*.inventario_id' => 'artículo', 'lineas.*.cantidad' => 'cantidad', 'lineas.*.servicios.*' => 'servicio',
    ],
];
