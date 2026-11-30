
<?php

return [

    // =====================================
    // RUTAS GET
    // =====================================

    "GET" => [

        // USUARIOS
        "/Usuario" => ['UsuarioController', 'index'],
        "/usuario" => ['UsuarioController', 'index'],

        "/Usuario/crear" => ['UsuarioController', 'crear'],
        "/usuario/crear" => ['UsuarioController', 'crear'],

        "/Usuario/editar" => ['UsuarioController', 'editar'],
        "/usuario/editar" => ['UsuarioController', 'editar'],


        // PRODUCTOS
        "/Producto" => ['ProductoController', 'index'],
        "/producto" => ['ProductoController', 'index'],

        "/Producto/crear" => ['ProductoController', 'crear'],
        "/producto/crear" => ['ProductoController', 'crear'],

        "/Producto/editar" => ['ProductoController', 'editar'],
        "/producto/editar" => ['ProductoController', 'editar'],
        "/api/producto" => ['ProductoController', 'listarJson'],
        "/"=> ['HomeController', 'index'],


        // PROVEEDORES
        "/proveedor" => ['ProveedorController', 'index'],

        "/proveedor/crear" => ['ProveedorController', 'crear'],

        "/proveedor/editar" => ['ProveedorController', 'editar'],


        // CLIENTES
        "/Cliente" => ['ClienteController', 'index'],
        "/cliente" => ['ClienteController', 'index'],

        "/Cliente/crear" => ['ClienteController', 'crear'],
        "/cliente/crear" => ['ClienteController', 'crear'],

        "/Cliente/editar" => ['ClienteController', 'editar'],
        "/cliente/editar" => ['ClienteController', 'editar'],
        "/api/cliente" => ['ClienteController', 'listarJson'],


    ],


    // =====================================
    // RUTAS POST
    // =====================================

    "POST" => [

        // USUARIOS
        "/Usuario/Guardar" => ['UsuarioController', 'Guardar'],
        "/usuario" => ['UsuarioController', 'Guardar'],
        "/usuario/Guardar" => ['UsuarioController', 'Guardar'],

        "/Usuario/actualizar" => ['UsuarioController', 'actualizar'],
        "/usuario/actualizar" => ['UsuarioController', 'actualizar'],


        // PRODUCTOS
        "/Producto/Guardar" => ['ProductoController', 'Guardar'],
        "/producto" => ['ProductoController', 'Guardar'],
        "/producto/Guardar" => ['ProductoController', 'Guardar'],

        "/Producto/actualizar" => ['ProductoController', 'actualizar'],
        "/producto/actualizar" => ['ProductoController', 'actualizar'],
         "/api/producto" => ['ProductoController', 'guardarJson'],


        // PROVEEDORES
        "/proveedor/Guardar" => ['ProveedorController', 'Guardar'],
        "/proveedor" => ['ProveedorController', 'Guardar'],

        "/proveedor/actualizar" => ['ProveedorController', 'actualizar'],


        // CLIENTES
        "/Cliente/Guardar" => ['ClienteController', 'Guardar'],
        "/cliente" => ['ClienteController', 'Guardar'],

        "/Cliente/actualizar" => ['ClienteController', 'actualizar'],
        "/cliente/actualizar" => ['ClienteController', 'actualizar'],
        "/api/cliente" => ['ClienteController', 'guardarJson'],

    ]

];

