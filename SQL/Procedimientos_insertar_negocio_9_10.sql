USE NEGOCIO_9_10

DELIMITER //
Create procedure Insertar_Empleado
(in Idemple int,
in Nomemple varchar (40),
in Fechanaciemplea date,
in Fechaentraemple date,
in Rhemple varchar(5),
in Cargoemple varchar (30),
in Direccionemple varchar (50),
in Salarioemple bigint
)
begin
		insert into EMPLEADO (Id_empleado, Nom_empleado, Fecha_naci_empleado, Fecha_entra_empleado, Rh_empleado, Cargo_empleado, Direccion_empleado, Salario_empleado)
        value (Idemple, Nomemple, Fechanaciemplea, Fechaentraemple, Rhemple, Cargoemple, Direccionemple, Salarioemple);
	
end //



DELIMITER //
Create procedure Insertar_telefono_empleado
(in Idteleemp int,
in Telemple numeric,
in Idemplefktel int
)
begin
		insert into TELEFONO_EMPLEADO (Id_telefono_emp, Telefono_empleado, Id_empleado_fk_tel)
        value (Idteleemp, Telemple, Idemplefktel);
	
end //



DELIMITER //
Create procedure Insertar_email_empleado
(in Idemailemple int,
in Emailemple varchar(30),
in Idemplefkemail int
)
begin
		insert into EMAIL_EMPLEADO (Id_email_empleado, Email_empleado, Id_empleado_fk_email)
        value (Idemailemple, Emailemple, Idemplefkemail);
	
end //



DELIMITER //
Create procedure Insertar_producto
(in Idprod int,
in precioprod bigint,
in Nomprod varchar(20),
in cantprod bigint,
in idemplefkprod int
)
begin
        
		insert into PRODUCTO (Id_producto, precio_producto, Nom_producto, cantidad_producto, id_empleado_fk_producto)
        value (Idprod, precioprod, Nomprod, cantprod, idemplefkprod);
	
end //



DELIMITER //
Create procedure Insertar_entrada_producto
(in Identra int,
in Fechaentra date,
in conteentra varchar(60),
in valorentra bigint,
in subto bigint,
in Idprodfkentra int
)
begin
		insert into ENTRADA_PRODUCTO (Id_entrada, Fecha_entrada, contenido_entrada, valor_entrada, subtotal, Id_producto_fk_entra)
        value (Identra, Fechaentra, conteentra, valorentra, subto, Idprodfkentra);
	
end //



DELIMITER //
Create procedure Insertar_salida_producto
(in Idsali int,
in Fechasali date,
in contesali varchar(60),
in valorsali bigint,
in subt bigint,
in idprodfksal int
)
begin
		insert into SALIDA_PRODUCTO (Id_entrada, Fecha_entrada, contenido_entrada, valor_entrada, subtotal, Id_producto_fk_entra)
        value (Idsali, Fechasali, contesali, valorsali, subt, idprodfksal);
	
end //



DELIMITER //
Create procedure Insertar_proveedor
(in Idprove int,
in Empreprove varchar(30),
in idemplefkprove int,
in idprodfkprove int
)
begin
		insert into PROVEEDOR (Id_proveedor, Empresa_proveedor, id_empleado_fk_proveedor, id_producto_fk_proveedor)
        value (Idprove, Empreprove, idemplefkprove, idprodfkprove);
	
end //



DELIMITER //
Create procedure Insertar_telefono_proveedor
(in Idtelprove int,
in Telprove numeric,
in Idprovefktel int
)
begin
		insert into TELEFONO_PROVEEDOR (Id_tel_provee, Telefono_provee, Id_provee_fk_tel)
        value (Idtelprove, Telprove, Idprovefktel);
	
end //



DELIMITER //
Create procedure Insertar_email_proveedor
(in Idemailprove int,
in Emailprove varchar(20),
in Idprovefkemail int
)
begin
		insert into EMAIL_PROVEEDOR (Id_email_provee, Email_proveedor, Id_provee_fk_email)
        value (Idemailprove, Emailprove, Idprovefkemail);
	
end //



DELIMITER //
Create procedure Insertar_venta
(in Idvent int,
in Precvent bigint,
in Nombvent varchar(20),
in Canminvent bigint,
in Canmaxvent bigint,
in Idemplefkprovent int,
in Idprodfkvent int
)
begin
		insert into VENTA (Id_venta, Precio_venta, Nombre_venta, Can_min_venta, Can_max_venta, Id_empleado_fk_pro_venta, Id_prod_fk_venta)
        value (Idvent, Precvent, Nombvent, Canminvent, Canmaxvent, Idemplefkprovent, Idprodfkvent);
	
end //



DELIMITER //
Create procedure Insertar_cliente
(in Idclien int,
in Nomclien varchar(20),
in Dirclien varchar(50),
in Idemplefkcli bigint
)
begin
		insert into CLIENTE (Id_cliente, Nombre_cliente, Direccion_cliente, Id_empleado_fk_cli)
        value (Idclien, Nomclien, Dirclien, Idemplefkcli);
	
end //



DELIMITER //
Create procedure Insertar_telefono_cliente
(in Idtelcli int,
in Telclien numeric,
in Idclifktel int
)
begin
		insert into TELEFONO_CLIENTE (Id_tel_cli, Telefono_cliente, Id_cli_fk_tel)
        value (Idtelcli, Telclien, Idclifktel);
	
end //



DELIMITER //
Create procedure Insertar_email_cliente
(in Idemailcli int,
in Emailclien varchar(30),
in Idclifkemail int
)
begin
		insert into EMAIL_CLIENTE (Id_email_cli, Email_cliente, Id_cli_fk_email)
        value (Idemailcli, Emailclien, Idclifkemail);
	
end //



DELIMITER //
Create procedure Insertar_factura
(in Idfact int,
in Dirfact varchar(20),
in Fechafact date,
in Totalfact bigint,
in Ivafact bigint,
in Idemplefkfact int,
in Idcliefkfact int,
in Idprodfkfact int
)
begin
		insert into FACTURA (Id_factura, Dir_factura, Fecha_factura, Total_factura, Iva_factura, Id_cliente_fk_factura, Id_prod_fk_factura)
        value (Idfact, Dirfact, Fechafact, Totalfact, Ivafact, Idemplefkfact, Idcliefkfact, Idprodfkfact);
	
end //



DELIMITER //
Create procedure Insertar_pago
(in Idpago int,
in Tipopago varchar(20),
in Fechapago date,
in Totalpago bigint,
in Idemplefkpago int
)
begin
		insert into PAGO (Id_pago, Tipo_pago, Fecha_pago, Total_pago, Id_empleado_fk_pago)
        value (Idpago, Tipopago, Fechapago, Totalpago, Idemplefkpago);
	
end //



DELIMITER //
Create procedure Insertar_usuario

(in Usu int,
in contrausu varchar(20),
in Idemplefkusu int
)
begin
		insert into USUARIO (Usuario, contraseña_usu, Id_empleado_fk_usu)
        value (Usu, contrausu, Idemplefkusu);
	
end //