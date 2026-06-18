use NEGOCIO_9_10

create table DISPARADOR_ACTUALIZAR_EMPLEADO
(id_actualiza_empleado int primary key not null auto_increment,
Nom_emple varchar (40) not null,
Fecha_naci_empleado Date not null,
Fecha_entra_empleado Date not null,
Rh_empleado varchar (5) not null,
Cargo_empleado varchar (30) not null,
Direccion_empleado varchar (50) not null,
Salario_empleado bigint not null,
ESTADO_EMPLEADO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

select * from DISPARADOR_ACTUALIZAR_EMPLEADO 

DELIMITER //
create trigger ACTUALIZAR_EMPLEADO 
before update on EMPLEADO
for each row
begin
insert into DISPARADOR_ACTUALIZAR_EMPLEADO(Nom_emple,Fecha_naci_empleado,Fecha_entra_empleado,Rh_empleado,Cargo_empleado,Direccion_empleado,Salario_empleado,ESTADO_EMPLEADO) 
Values (OLD.Nom_emple,OLD.Fecha_naci_empleado,OLD.Fecha_entra_empleado,OLD.Rh_empleado,OLD.Cargo_empleado,OLD.Direccion_empleado,OLD.Salario_empleado,OLD.ESTADO_EMPLEADO);
end //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_TELEFONO_EMPLEADO
(id_actualiza_telefono_empleado int primary key not null auto_increment,
Telefono_empleado numeric not null,
Id_empleado_fk_tel int not null,
ESTADO_TELEFONO_EMPLEADO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

select * from DISPARADOR_ACTUALIZAR_TELEFONO_EMPLEADO 

DELIMITER //
create trigger ACTUALIZAR_TELEFONO_EMPLEADO
before update on TELEFONO_EMPLEADO
for each row
begin
insert into DISPARADOR_ACTUALIZAR_TELEFONO_EMPLEADO(Telefono_empleado,Id_empleado_fk_tel,ESTADO_TELEFONO_EMPLEADO) 
Values (OLD.Telefono_empleado,OLD.Id_empleado_fk_tel,OLD.ESTADO_TELEFONO_EMPLEADO);
end //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_EMAIL_EMPLEADO
(id_actualiza_email_empleado int primary key not null auto_increment,
Email_empleado varchar (30) not null,
Id_empleado_fk_email int not null,
ESTADO_EMAIL_EMPLEADO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

select * from DISPARADOR_ACTUALIZAR_EMAIL_EMPLEADO 

DELIMITER //
create trigger ACTUALIZAR_EMAIL_EMPLEADO
before update on EMAIL_EMPLEADO
for each row
begin
insert into DISPARADOR_ACTUALIZAR_TELEFONO_EMPLEADO(Email_empleado,Id_empleado_fk_email,ESTADO_EMAIL_EMPLEADO) 
Values (OLD.Email_empleado,OLD.Id_empleado_fk_email,OLD.ESTADO_EMAIL_EMPLEADO);
end //
DELIMITER ;


create table DISPARADOR_ACTUALIZAR_PRODUCTO
(id_actualiza_producto int primary key not null auto_increment,
precio_producto bigint not null,
Nom_producto varchar (20) not null,
cantidad_producto bigint not null,
id_empleado_fk_producto int not null,
ESTADO_PRODUCTO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

SELECT * FROM DISPARADOR_ACTUALIZAR_PRODUCTO

DELIMITER //
create trigger ACTUALIZAR_PRODUCTO 
before update on PRODUCTO
for each row 
begin
insert into DISPARADOR_ACTUALIZAR_PRODUCTO(precio_productoNom_producto,cantidad_producto,id_empleado_fk_producto,ESTADO_PRODUCTO)
values (OLD.precio_producto,OLD.Nom_producto,OLD.cantidad_producto,OLD.id_empleado_fk_producto,OLD.ESTADO_PRODUCTO);
end //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_ENTRADA_PRODUCTO
(id_actualiza_entrada_producto int primary key not null auto_increment,
Fecha_entrada date not null,
contenido_entrada varchar (60) not null,
valor_entrada bigint not null,
subtotal bigint not null,
Id_producto_fk_entra int not null,
ESTADO_ENTRADA_PRODUCTO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

select * from DISPARADOR_ACTUALIZAR_ENTRADA_PRODUCTO

DELIMITER //
create trigger ACTUALIZAR_ENTRADA_PRODUCTO
before update on ENTRADA_PRODUCTO
for each row
begin
insert into DISPARADOR_ACTUALIZAR_ENTRADA_PRODUCTO(Fecha_entrada,contenido_entrada,valor_entrada,subtotal,Id_producto_fk_entra,ESTADO_ENTRADA_PRODUCTO)
values (OLD.Fecha_entrada,OLD.contenido_entrada,OLD.valor_entrada,OLD.subtotal,OLD.Id_producto_fk_entra,OLD.ESTADO_ENTRADA_PRODUCTO);
end //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_SALIDA_PRODUCTO
(id_actualiza_salida_producto int primary key not null auto_increment,
Fecha_salida date not null,
contenido_salida varchar (60) not null,
valor_salida bigint not null,
subtotal bigint not null,
id_prod_fk_sal int not null,
ESTADO_SALIDA_PRODUCTO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

select * from DISPARADOR_ACTUALIZAR_SALIDA_PRODUCTO

DELIMITER //
create trigger ACTUALIZAR_SALIDA_PRODUCTO
before update on SALIDA_PRODUCTO
for each row
begin
insert into DISPARADOR_ACTUALIZAR_SALIDA_PRODUCTO(Fecha_salida,contenido_salida,valor_salida,subtotal,id_prod_fk_sal,ESTADO_SALIDA_PRODUCTO)
values (OLD.Fecha_salida,OLD.contenido_salida,OLD.valor_salida,OLD.subtotal,OLD.id_prod_fk_sal,OLD.ESTADO_SALIDA_PRODUCTO);
end //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_PROVEEDOR
(id_actualiza_proveedor int primary key not null auto_increment,
Empresa_proveedor varchar (30) not null,
id_empleado_fk_proveedor int not null,
id_producto_fk_proveedor int not null,
ESTADO_PROVEEDOR ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

SELECT * FROM DISPARADOR_ACTUALIZAR_PROVEEDOR

DELIMITER //
create trigger ACTUALIZAR_PROVEEDOR
before update on PROVEEDOR
for each row
begin
insert into DISPARADOR_ACTUALIZAR_PROVEEDOR (Empresa_proveedor,id_empleado_fk_proveedor,id_producto_fk_proveedor,ESTADO_PROVEEDOR)
values(OLD.Empresa_proveedor,OLD.id_empleado_fk_proveedor,OLD.id_producto_fk_proveedor,OLD.ESTADO_PROVEEDOR);
end //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_TELEFONO_PROVEEDOR
(id_actualiza_telefono_proveedor int primary key not null auto_increment,
Telefono_provee numeric not null,
Id_provee_fk_tel int not null,
ESTADO_TELEFONO_PROVEEDOR ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

SELECT * FROM DISPARADOR_ACTUALIZAR_TELEFONO_PROVEEDOR

DELIMITER //
create trigger ACTUALIZAR_TELEFONO_PROVEEDOR
before update on TELEFONO_PROVEEDOR
for each row
begin
insert into DISPARADOR_ACTUALIZAR_TELEFONO_PROVEEDOR (Telefono_provee,Id_provee_fk_tel,ESTADO_TELEFONO_PROVEEDOR)
values(OLD.Telefono_provee,OLD.Id_provee_fk_tel,OLD.ESTADO_TELEFONO_PROVEEDOR);
end //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_EMAIL_PROVEEDOR
(id_actualiza_email_proveedor int primary key not null auto_increment,
Email_proveedor varchar (20) not null,
Id_provee_fk_email int not null,
ESTADO_EMAIL_PROVEEDOR ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

SELECT * FROM DISPARADOR_ACTUALIZAR_EMAIL_PROVEEDOR

DELIMITER //
create trigger ACTUALIZAR_EMAIL_PROVEEDOR
before update on EMAIL_PROVEEDOR
for each row
begin
insert into DISPARADOR_ACTUALIZAR_EMAIL_PROVEEDOR (Email_proveedor,Id_provee_fk_email,ESTADO_EMAIL_PROVEEDOR)
values(OLD.Email_proveedor,OLD.Id_provee_fk_email,OLD.ESTADO_EMAIL_PROVEEDOR);
end //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_VENTA
(id_actualiza_venta int primary key not null auto_increment,
Precio_venta bigint not null,
Nombre_venta varchar (20) not null,
Can_min_venta bigint not null,
Can_max_venta bigint not null,
Id_empleado_fk_pro_venta int not null,
Id_prod_fk_venta int not null,
ESTADO_VENTA ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

SELECT * FROM DISPARADOR_ACTUALIZAR_VENTA

DELIMITER //
create trigger ACTULIZAR_VENTA 
before update on VENTA
for each row
begin
insert into DISPARADOR_ACTUALIZAR_VENTA (Precio_venta,Nombre_venta,Can_min_venta,Can_max_venta,Id_empleado_fk_pro_venta,Id_prod_fk_venta,ESTADO_VENTA)
values (OLD.Precio_venta,OLD.Nombre_venta,OLD.Can_min_venta,OLD.Can_max_venta,OLD.Id_empleado_fk_pro_venta,OLD.Id_prod_fk_venta,OLD.ESTADO_VENTA);
END //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_CLIENTE
(id_actualiza_cliente int primary key not null auto_increment,
Nombre_cliente varchar (20) not null,
Direccion_cliente varchar (50) not null,
Id_empleado_fk_cli int not null,
ESTADO_CLIENTE ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

select * from DISPARADOR_ACTUALIZAR_CLIENTE

DELIMITER //
create trigger ACTUALIZAR_CLIENTE
before update on CLIENTE 
for each row
begin 
insert into DISPARADOR_ACTUALIZAR_CLIENTE (Nombre_cliente,Direccion_cliente,Id_empleado_fk_cli,ESTADO_CLIENTE)
values (OLD.Nombre_cliente,OLD.Direccion_cliente,OLD.Id_empleado_fk_cli,OLD.ESTADO_CLIENTE);
END //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_TELEFONO_CLIENTE
(id_actualiza_telefono_cliente int primary key not null auto_increment,
Telefono_cliente numeric not null,
Id_cli_fk_tel int not null,
ESTADO_TELEFONO_CLIENTE ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

select * from DISPARADOR_ACTUALIZAR_TELEFONO_CLIENTE

DELIMITER //
create trigger ACTUALIZAR_TELEFONO_CLIENTE
before update on TELEFONO_CLIENTE 
for each row
begin 
insert into DISPARADOR_ACTUALIZAR_TELEFONO_CLIENTE (Telefono_cliente,Id_cli_fk_tel,ESTADO_TELEFONO_CLIENTE)
values (OLD.Telefono_cliente,OLD.Id_cli_fk_tel,OLD.ESTADO_TELEFONO_CLIENTE);
END //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_EMAIL_CLIENTE
(id_actualiza_email_cliente int primary key not null auto_increment,
Email_cliente varchar (30) not null,
Id_cli_fk_email int not null,
ESTADO_EMAIL_CLIENTE ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

select * from DISPARADOR_ACTUALIZAR_EMAIL_CLIENTE

DELIMITER //
create trigger ACTUALIZAR_EMAIL_CLIENTE
before update on EMAIL_CLIENTE 
for each row
begin 
insert into DISPARADOR_ACTUALIZAR_EMAIL_CLIENTE (Email_cliente,Id_cli_fk_email,ESTADO_EMAIL_CLIENTE)
values (OLD.Email_cliente,OLD.Id_cli_fk_email,OLD.ESTADO_EMAIL_CLIENTE);
END //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_FACTURA
(id_actualiza_factura int primary key not null auto_increment,
Dir_factura varchar (20) not null,
Fecha_factura date not null,
Total_factura bigint  not null,
Iva_factura bigint not null,
Id_emple_fk_factura int not null,
Id_cliente_fk_factura int not null,
Id_prod_fk_factura int not null,
ESTADO_FACTURA ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

SELECT * FROM DISPARADOR_ACTUALIZAR_FACTURA

DELIMITER //
create trigger ACTUALIZAR_FACTURA
before update on FACTURA 
for each row
begin
insert into DISPARADOR_ACTUALIZAR_FACTURA (Dir_factura,Fecha_factura,Total_factura,Iva_factura,Id_emple_fk_factura,Id_cliente_fk_factura,Id_prod_fk_factura,ESTADO_FACTURA)
values (OLD.Dir_factura,OLD.Fecha_factura,OLD.Total_factura,OLD.Iva_factura,OLD.Id_emple_fk_factura,OLD.Id_cliente_fk_factura,OLD.Id_prod_fk_factura,OLD.ESTADO_FACTURA);
END //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_DETALLE_FACTURA
(id_actualiza_detalle_factura int primary key not null auto_increment,
Cant_detalle varchar (20) not null,
Subtotal bigint not null,
Id_factura_fk_detalle int not null, 
Id_cliente_fk_detalle int not null,
Id_producto_fk_detalle int not null,
ESTADO_DETALLE_FACTURA ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

SELECT * FROM DISPARADOR_ACTUALIZAR_DETALLE_FACTURA

DELIMITER //
create trigger ACTUALIZAR_DETALLE_FACTURA
before update on DETALLE_FACTURA 
for each row
begin
insert into DISPARADOR_ACTUALIZAR_DETALLE_FACTURA (Cant_detalle,Subtotal,Id_factura_fk_detalle,Id_cliente_fk_detalle,Id_producto_fk_detalle,ESTADO_DETALLE_FACTURA)
values (OLD.Cant_detalle,OLD.Subtotal,OLD.Id_factura_fk_detalle,OLD.Id_cliente_fk_detalle,OLD.Id_producto_fk_detalle,OLD.ESTADO_DETALLE_FACTURA);
END //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_PAGO
(id_actualiza_pago int primary key not null auto_increment,
Tipo_pago varchar (20) not null,
Fecha_pago date not null,
Total_pago bigint not null,
Id_empleado_fk_pago int not null,
ESTADO_PAGO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

SELECT * FROM DISPARADOR_ACTUALIZAR_PAGO

DELIMITER //
create trigger ACTUALIZAR_PAGO 
before update on PAGO
for each row
begin
insert into DISPARADOR_ACTUALIZAR_PAGO (Tipo_pago,Fecha_pago,Total_pago,Id_empleado_fk_pago,ESTADO_PAGO)
values (OLD.Tipo_pago,OLD.Fecha_pago,OLD.Total_pago,OLD.Id_empleado_fk_pago,OLD.ESTADO_PAGO);
END //
DELIMITER ;



create table DISPARADOR_ACTUALIZAR_USUARIO
(id_actualiza_usuario int primary key not null auto_increment,
contraseña_usu varchar (20) not null,
Id_empleado_fk_usu int not null,
ESTADO_USUARIO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
) 

select * from DISPARADOR_ACTUALIZAR_USUARIO

DELIMITER //
create trigger ACTUALIZAR_USUARIO
before update on USUARIO
for each row
begin 
insert into DISPARADOR_ACTUALIZAR_USUARIO (contraseña_usu,Id_empleado_fk_usu,ESTADO_USUARIO)
values (OLD.contraseña_usu,OLD.Id_empleado_fk_usu,OLD.ESTADO_USUARIO);
END //
DELIMITER ;