CREATE DATABASE NEGOCIO_9_10
USE NEGOCIO_9_10
 
CREATE TABLE EMPLEADO
(Id_empleado int primary key not null,
Fecha_naci_empleado Date not null,
Nom_emple varchar (40) not null,
Fecha_entra_empleado Date not null,
Rh_empleado varchar (5) not null,
Cargo_empleado varchar (30) not null,
Direccion_empleado varchar (50) not null,
Salario_empleado bigint not null,
ESTADO_EMPLEADO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)
 
CREATE TABLE TELEFONO_EMPLEADO
(Id_telefono_emp int primary key not null,
Telefono_empleado numeric not null,
Id_empleado_fk_tel int not null,
constraint Id_empleado_fk_tel foreign key (Id_empleado_fk_tel) references EMPLEADO (Id_empleado),
ESTADO_TELEFONO_EMPLEADO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)
 
CREATE TABLE EMAIL_EMPLEADO
(Id_email_empleado int primary key not null,
Email_empleado varchar (30) not null,
Id_empleado_fk_email int not null,
constraint Id_empleado_fk_email foreign key (Id_empleado_fk_email) references EMPLEADO (Id_empleado),
ESTADO_EMAIL_EMPLEADO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)
 
select * from EMPLEADO
 
CREATE TABLE PRODUCTO
(Id_producto int primary key not null,
precio_producto bigint not null,
Nom_producto varchar (20) not null,
cantidad_producto bigint not null,
id_empleado_fk_producto int not null,
constraint Id_empleado_fk_producto Foreign key (Id_empleado_fk_producto) references EMPLEADO (Id_empleado),
ESTADO_PRODUCTO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)
 select * from PRODUCTO
 
CREATE TABLE ENTRADA_PRODUCTO
(Id_entrada int primary key  not null,
Fecha_entrada date not null,
contenido_entrada varchar (60) not null,
valor_entrada bigint not null,
subtotal bigint not null,
Id_producto_fk_entra int not null,
constraint Id_producto_fk_entra Foreign key (Id_producto_fk_entra) references PRODUCTO (Id_producto),
ESTADO_ENTRADA_PRODUCTO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

select * from ENTRADA_PRODUCTO
 
CREATE TABLE SALIDA_PRODUCTO
(Id_salida int primary key  not null,
Fecha_salida date not null,
contenido_salida varchar (60) not null,
valor_salida bigint not null,
subtotal bigint not null,
id_prod_fk_sal int not null,
constraint id_prod_fk_sal Foreign key (id_prod_fk_sal) references PRODUCTO (Id_producto),
ESTADO_SALIDA_PRODUCTO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)
 
select * from PRODUCTO_SALIDA_INVENTARIO
 
CREATE TABLE PROVEEDOR
(Id_proveedor int primary key not null,
Empresa_proveedor varchar (30) not null,
id_empleado_fk_proveedor int not null,
constraint id_empleado_fk_proveedor Foreign Key (id_empleado_fk_proveedor) references EMPLEADO (Id_empleado),
id_producto_fk_proveedor int not null,
constraint id_producto_fk_proveedor Foreign Key (id_producto_fk_proveedor) references producto (Id_producto),
ESTADO_PROVEEDOR ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

CREATE TABLE TELEFONO_PROVEEDOR
(Id_tel_provee int primary key not null,
Telefono_provee numeric not null,
Id_provee_fk_tel int not null,
constraint Id_provee_fk_tel Foreign key (Id_provee_fk_tel) references PROVEEDOR (Id_proveedor),
ESTADO_TELEFONO_PROVEEDOR ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

CREATE TABLE EMAIL_PROVEEDOR
(Id_email_provee int primary key not null,
Email_proveedor varchar (20) not null,
Id_provee_fk_email int not null,
constraint Id_provee_fk_email Foreign key (Id_provee_fk_email) references PROVEEDOR (Id_proveedor),
ESTADO_EMAIL_PROVEEDOR ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)
 
CREATE TABLE VENTA
(Id_venta int primary key not null,
Precio_venta bigint not null,
Nombre_venta varchar (20) not null,
Can_min_venta bigint not null,
Can_max_venta bigint not null,
Id_empleado_fk_pro_venta int not null,
constraint Id_empleado_fk_pro_venta Foreign key (Id_empleado_fk_pro_venta) references EMPLEADO (Id_empleado),
Id_prod_fk_venta int not null,
constraint Id_prod_fk_venta Foreign key (Id_prod_fk_venta) references PRODUCTO (Id_producto),
ESTADO_VENTA ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

select * from PRODUCTO
 
CREATE TABLE CLIENTE
(Id_cliente int primary key not null,
Nombre_cliente varchar (20) not null,
Direccion_cliente varchar (50) not null,
Id_empleado_fk_cli int not null,
constraint Id_empleado_fk_cli Foreign Key (Id_empleado_fk_cli) references EMPLEADO (Id_empleado),
ESTADO_CLIENTE ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

CREATE TABLE TELEFONO_CLIENTE
(Id_tel_cli int primary key not null,
Telefono_cliente numeric not null,
Id_cli_fk_tel int not null,
constraint Id_cli_fk_tel Foreign Key (Id_cli_fk_tel) references CLIENTE (Id_cliente),
ESTADO_TELEFONO_CLIENTE ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

CREATE TABLE EMAIL_CLIENTE
(Id_email_cli int primary key not null,
Email_cliente varchar (30) not null,
Id_cli_fk_email int not null,
constraint Id_cli_fk_email Foreign Key (Id_cli_fk_email) references CLIENTE (Id_cliente),
ESTADO_EMAIL_CLIENTE ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

 SELECT * FROM CLIENTE
 
CREATE TABLE FACTURA
(Id_factura int primary key not null,
Dir_factura varchar (20) not null,
Fecha_factura date not null,
Total_factura bigint  not null,
Iva_factura bigint not null,
Id_emple_fk_factura int not null,
constraint Id_emple_fk_factura Foreign key (Id_emple_fk_factura) references EMPLEADO (Id_empleado),
Id_cliente_fk_factura int not null,
constraint Id_cliente_fk_factura Foreign key (Id_cliente_fk_factura) references CLIENTE (Id_cliente),
Id_prod_fk_factura int not null,
constraint Id_prod_fk_factura Foreign key (Id_prod_fk_factura) references PRODUCTO (Id_producto),
ESTADO_FACTURA ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)

CREATE TABLE DETALLE_FACTURA
(Id_detalle int primary key not null,
Cant_detalle varchar (20) not null,
Subtotal bigint not null,
Id_factura_fk_detalle int not null, 
constraint Id_factura_fk_detalle Foreign key (Id_factura_fk_detalle) references FACTURA (Id_factura),
Id_cliente_fk_detalle int not null,
constraint Id_cliente_fk_detalle Foreign key (Id_cliente_fk_detalle) references CLIENTE (Id_cliente),
Id_producto_fk_detalle int not null,
constraint Id_producto_fk_detalle Foreign key (Id_producto_fk_detalle) references PRODUCTO (Id_producto),
ESTADO_DETALLE_FACTURA ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)
 
CREATE TABLE PAGO
(Id_pago int primary key not null,
Tipo_pago varchar (20) not null,
Fecha_pago date not null,
Total_pago bigint not null,
Id_empleado_fk_pago int not null,
constraint Id_empleado_fk_pago Foreign key (Id_empleado_fk_pago) references EMPLEADO (Id_empleado),
ESTADO_PAGO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)
 
CREATE TABLE USUARIO
(Usuario int Primary Key not null,
contraseña_usu varchar (20) not null,
Id_empleado_fk_usu int not null,
constraint Id_empleado_fk_usu Foreign key (Id_empleado_fk_usu) references EMPLEADO (Id_empleado),
ESTADO_USUARIO ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE'
)