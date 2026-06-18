USE NEGOCIO_9_10

Create table DISPARADOR_ELIMINAR_EMPLEADO
(Id_eliminar int primary key Not null  auto_increment,
Id_empleado int Not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger ELIMINAR_EMPLEADO
After delete on EMPLEADO
For each row
Begin
Insert into DISPARADOR_ELIMINAR_EMPLEADO (Accion, Fecha) Value ( old.Id_empleado, 'Se elimino el empleado', now());
End //
Delimiter ;

delete from EMPLEADO
where Id_empleado=11
Select*from DISPARADOR_ELIMINAR_EMPLEADO





Create table DISPARADOR_ELIMINAR_PRODUCTO
(Id_eliminar int primary key Not null  auto_increment,
Id_producto int Not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger ELIMINAR_PRODUCTO
After delete on PRODUCTO
For each row
Begin
Insert into DISPARADOR_ELIMINAR_PRODUCTO (Accion, Fecha) Value ( old.Id_producto, 'Se elimino el producto', now());
End //
Delimiter ;

delete from PRODUCTO
where Id_producto=11
Select*from DISPARADOR_ELIMINAR_PRODUCTO





Create table DISPARADOR_ELIMINAR_ENTRADA_PRODUCTO
(Id_eliminar int primary key Not null  auto_increment,
Referenia int Not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger ELIMINAR_ENTRADA_PRODUCTO
After delete on ENTRADA_PRODUCTO
For each row
Begin
Insert into DISPARADOR_ELIMINAR_ENTRADA_PRODUCTO (Accion, Fecha) Value ( old.Id_producto, 'Se elimino la entrada del producto', now());
End //
Delimiter ;

delete from ENTRADA_PRODUCTO
where Referencia=11
Select*from DISPARADOR_ELIMINAR_ENTRADA_PRODUCTO





Create table DISPARADOR_ELIMINAR_SALIDA_PRODUCTO
(Id_eliminar int primary key Not null  auto_increment,
Referenia int Not null,
Accion varchar(100) not null,
Fecha datetime not null
)

Delimiter //
Create trigger ELIMINAR_SALIDA_PRODUCTO
After delete on SALIDA_PRODUCTO
For each row
Begin
Insert into DISPARADOR_ELIMINAR_SALIDA_PRODUCTO (Accion, Fecha) Value ( old.Id_producto, 'Se elimino la salida del producto', now());
End //
Delimiter ;

delete from SALIDA_PRODUCTO
where Referencia=11
Select*from DISPARADOR_ELIMINAR_ENTRADA_PRODUCTO