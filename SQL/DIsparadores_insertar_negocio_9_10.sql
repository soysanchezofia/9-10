USE NEGOCIO_9_10

Create table DISPARADOR_INSERTAR_EMPLEADO
( Id_disparador_empleado int primary key auto_increment not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger Insert_empleado
After insert on EMPLEADO
For each row
Begin
Insert into DISPARADOR_INSERTAR_EMPLEADO (Accion, Fecha) Value ('Se inserto un empleado', now());
End //
Delimiter ;

Select*from DISPARADOR_INSERTAR_EMPLEADO
Select*from EMPLEADO





Create table DISPARADOR_INSERTAR_PRODUCTO
( Id_disparador_producto int primary key auto_increment not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger Insert_producto
After insert on PRODUCTO
For each row
Begin
Insert into DISPARADOR_INSERTAR_PRODUCTO (Accion, Fecha) Value ('Se inserto un producto', now());
End //
Delimiter ;

Select*from DISPARADOR_INSERTAR_PRODUCTO
Select*from PRODUCTO





Create table DISPARADOR_INSERTAR_ENTRADA_PRODUCTO
( Id_disparador_entrada int primary key auto_increment not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger Insert_entrada_producto
After insert on ENTRADA_PRODUCTO
For each row
Begin
Insert into DISPARADOR_INSERTAR_ENTRADA_PRODUCTO (Accion, Fecha) Value ('Se inserto la entrada de un producto', now());
End //
Delimiter ;

Select*from DISPARADOR_INSERTAR_PRODUCTO
Select*from ENTRADA_PRODUCTO





Create table DISPARADOR_INSERTAR_SALIDA_PRODUCTO
( Id_disparador_salida int primary key auto_increment not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger Insert_salida_producto
After insert on SALIDA_PRODUCTO
For each row
Begin
Insert into DISPARADOR_INSERTAR_SALIDA_PRODUCTO (Accion, Fecha) Value ('Se inserto la salida de un producto', now());
End //
Delimiter ;

Select*from DISPARADOR_SALIDA_PRODUCTO
Select*from SALIDA_PRODUCTO





Create table DISPARADOR_INSERTAR_PROVEEDOR
( Id_disparador_proveeedor int primary key auto_increment not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger Insert_proveedor
After insert on PROVEEDOR 
For each row
Begin
Insert into DISPARADOR_INSERTAR_PROVEEDOR (Accion, Fecha) Value ('Se inserto la salida de un producto', now());
End //
Delimiter ;

Select*from DISPARADOR_SALIDA_PRODUCTO
Select*from SALIDA_PRODUCTO




Create table DISPARADOR_INSERTAR_TELEFONO_PROVEEDOR
( Id_disparador_ int primary key auto_increment not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger Insert_telefono_proveedor
After insert on TELEFONO_INVENTARIO
For each row
Begin
Insert into DISPARADOR_INSERTAR_TELEFONO_PROVEEDOR (Accion, Fecha) Value ('Se inserto el telefono de un proveedor', now());
End //
Delimiter ;

Select*from DISPARADOR_SALIDA_PRODUCTO_SALIDA_INVENTARIO
Select*from PRODUCTO_SALIDA_INVENTARIO





Create table DISPARADOR_INSERTAR_VENTA
( Id_disparador int primary key auto_increment not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger Insert_venta
After insert on VENTA
For each row
Begin
Insert into DISPARADOR_INSERTAR_VENTA (Accion, Fecha) Value ('Se inserto la venta', now());
End //
Delimiter ;

Insert into VENTA
Value(82, 'Camilo');

Select*from DISPARADOR_VENTA
Select*from VENTA





Create table DISPARADOR_INSERTAR_CLIENTE 
( Id_disparador int primary key auto_increment not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger Insert_cliente
After insert on CLIENTE 
For each row
Begin
Insert into DISPARADOR_INSERTAR_CLIENTE (Accion, Fecha) Value ('Se inserto el cliente', now());
End //
Delimiter ;

Insert into CLIENTE 
Value(97, 'Antonio');

Select*from DISPARADOR_CLIENTE 
Select*from CLIENTE





Create table DISPARADOR_INSERTAR_FACTURA
( Id_disparador int primary key auto_increment not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger Insert_factura
After insert on FACTURA
For each row
Begin
Insert into DISPARADOR_INSERTAR_FACTURA (Accion, Fecha) Value ('Se inserto la factura', now());
End //
Delimiter ;

Insert into FACTURA 
Value(27, 'Andrea');

Select*from DISPARADOR_FACTURA 
Select*from FACTURA





Create table DISPARADOR_INSERTAR_PAGO
( Id_disparador int primary key auto_increment not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger Insert_pago
After insert on PAGO
For each row
Begin
Insert into DISPARADOR_INSERTAR_PAGO (Accion, Fecha) Value ('Se inserto el pago', now());
End //
Delimiter ;

Insert into PAGO
Value(27, 'Andrea');

Select*from DISPARADOR_PAGO
Select*from PAGO





Create table DISPARADOR_INSERTAR_USUARIO 
( Id_disparador int primary key auto_increment not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger Insert_usuario
After insert on USUARIO 
For each row
Begin
Insert into DISPARADOR_INSERTAR_USUARIO  (Accion, Fecha) Value ('Se inserto el usuario', now());
End //
Delimiter ;

Insert into USUARIO 
Value(27, 'Andrea');

Select*from DISPARADOR_USUARIO 
Select*from USUARIO 