<?php
// Catálogo de productos (servidor). El precio SIEMPRE se toma de aquí,
// nunca de un campo enviado por el navegador.
//
// Campos: nombre, precio, descripcion (según el documento) y genero
// (solo para distinguir Hombre/Mujer en el carrito).
$productos = [

    1 => [
        'nombre'      => 'Pulsera tejida clásica',
        'precio'      => 70.00,
        'descripcion' => 'Tejida de hilos artesanales 100% algodón y colores oscuros de hilo de seda.',
        'genero'      => 'hombre'
    ],
    2 => [
        'nombre'      => 'Pulsera de ligas',
        'precio'      => 50.00,
        'descripcion' => 'Pulcera de cuentas alusivas a la liga mexicana de su preferencia.',
        'genero'      => 'hombre'
    ],
    3 => [
        'nombre'      => 'Pulsera de cuentas negras',
        'precio'      => 65.00,
        'descripcion' => 'Esferas de barro pintas y barnizadas de color de negro para adornar una masculina mano.',
        'genero'      => 'hombre'
    ],
    4 => [
        'nombre'      => 'Pulsera trenzada',
        'precio'      => 60.00,
        'descripcion' => 'Hilos delgados entretejidos finamente para formar una solida pulcera de colores vibrantes.',
        'genero'      => 'hombre'
    ],
    5 => [
        'nombre'      => 'Collar de hilo',
        'precio'      => 90.00,
        'descripcion' => 'Collar sencillo y masculino de cordones negros y detalles en bronce.',
        'genero'      => 'hombre'
    ],
    6 => [
        'nombre'      => 'Collar de cuentas',
        'precio'      => 110.00,
        'descripcion' => 'Collar de cuentas oscuras de materiales organicos.',
        'genero'      => 'hombre'
    ],
    7 => [
        'nombre'      => 'Anillo de hilo',
        'precio'      => 40.00,
        'descripcion' => 'Anillo de hilo tejido con cuentas doradas para hombre.',
        'genero'      => 'hombre'
    ],
    8 => [
        'nombre'      => 'Anillo de cuentas',
        'precio'      => 55.00,
        'descripcion' => 'Anillo de cuentas oscuras de materiales organicos, delgados y finos.',
        'genero'      => 'hombre'
    ],
    9 => [
        'nombre'      => 'Reloj con correa tejida',
        'precio'      => 180.00,
        'descripcion' => 'Correas de hilos mexicanos tejidos de rigen natural.',
        'genero'      => 'hombre'
    ],
    10 => [
        'nombre'      => 'Reloj con correa de ligas',
        'precio'      => 160.00,
        'descripcion' => 'Correas de ligas de colores para relojes.',
        'genero'      => 'hombre'
    ],
    11 => [
        'nombre'      => 'Pulsera tejida',
        'precio'      => 60.00,
        'descripcion' => 'Pulsera tejida a mano con hilos de colores.',
        'genero'      => 'mujer'
    ],
    12 => [
        'nombre'      => 'Pulsera de cuentas',
        'precio'      => 65.00,
        'descripcion' => 'Pulsera de cuentas coloridas de materiales organicos, emblematicos a el pasi de mexico.',
        'genero'      => 'mujer'
    ],
    13 => [
        'nombre'      => 'Pulsera de ligas de colores',
        'precio'      => 50.00,
        'descripcion' => 'Pulcera de ligas plasticas de colores muy vibrantes y llamativos',
        'genero'      => 'mujer'
    ],
    14 => [
        'nombre'      => 'Pulsera con dije',
        'precio'      => 75.00,
        'descripcion' => 'Pulsera con dije de materiales organicos representando el corazon talavera',
        'genero'      => 'mujer'
    ],
    15 => [
        'nombre'      => 'Collar de cuentas',
        'precio'      => 120.00,
        'descripcion' => 'Collar de cuentas oscuras de materiales organicos, delgados y finos.',
        'genero'      => 'mujer'
    ],
    16 => [
        'nombre'      => 'Collar de hilo',
        'precio'      => 95.00,
        'descripcion' => 'Collar de hilo de materiales organicos, elegante y sencillo adornados con una flor ceramica.',
        'genero'      => 'mujer'
    ],
    17 => [
        'nombre'      => 'Anillo de cuentas',
        'precio'      => 45.00,
        'descripcion' => 'juego de anillos de cuentas de materiales organicos.',
        'genero'      => 'mujer'
    ],
    18 => [
        'nombre'      => 'Anillo tejido',
        'precio'      => 40.00,
        'descripcion' => 'Anillo tejido de materiales organicos.',
        'genero'      => 'mujer'
    ]
];

