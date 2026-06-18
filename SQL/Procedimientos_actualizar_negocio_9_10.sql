USE NEGOCIO_9_10

delimiter //
create procedure actualizar_empleado
(in Idemple int,
in Nomemple varchar (40) ,
in Fechanaciemplea date,
in Fechaentraemple date,
in Rhemple varchar (5),
in Cargoemple varchar (30),
in Direccionemple varchar (50),
in Salarioemple bigint
)
begin 
update EMPLEADO
set Id_empleado = Idemple,
 Nom_emple = Nomemple,
 Fecha_naci_empleado = Fechanaciemplea,
 Fecha_entra_empleado = Fechaentraemple,
 Rh_empleado = Rhemple,
 Cargo_empleado = Cargoemple,
 Direccion_empleado = Direccionemple,
 Salario_empleado = Salarioemple
where Id_empleado = Idemple;
end //
delimiter ;



delimiter //
create procedure actualizar_telefono_empleado
(in Idteleemp int,
in Telemple numeric,
in Idemplefktel int
)
begin 
update TELEFONO_EMPLEADO
set Id_telefono_emp = Idteleemp,
 Telefono_empleado = Telemple,
 Id_empleado_fk_tel = Idemplefktel
 where Id_telefono_emp = Idteleemp;
end //
delimiter ;  



delimiter //
create procedure actualizar_email_empleado
(in Idemailemple int,
in Emailemple varchar(30),
in Idemplefkemail int
)
begin 
update EMAIL_EMPLEADO
set Id_email_empleado = Idemailemple,
 Email_empleado = Emailemple,
 Id_empleado_fk_email = Idemplefkemail
 where Id_email_empleado = Idemailemple;
end //
delimiter ;  



delimiter //
create procedure actualizar_producto
(in Idprod int,
in precioprod bigint,
in Nomprod varchar(20),
in cantprod bigint,
in idemplefkprod int
)
begin 
update PRODUCTO
set Id_producto = Idprod,
 precio_producto = precioprod,
 Nom_producto = Nomprod,
 cantidad_producto = cantprod,
 id_empleado_fk_producto = idemplefkprod
 where Id_producto = Idprod;
end //
delimiter ; 



delimiter //
create procedure actualizar_entrada_producto
(in Identra int,
in Fechaentra date,
in conteentra varchar(60),
in valorentra bigint,
in subto bigint,
in Idprodfkentra int
)
begin 
update ENTRADA_PRODUCTO
set Id_entrada = Identra,
 Fecha_entrada = Fechaentra,
 contenido_entrada = conteentra,
 valor_entrada = valorentra,
 subtotal = subto,
 Id_producto_fk_entra = Idprodfkentra
 where Id_entrada = Identra;
end //
delimiter ; 



delimiter //
create procedure actualizar_salidada_producto
(in Idsali int,
in Fechasali date,
in contesali varchar(60),
in valorsali bigint,
in subt bigint,
in idprodfksal int
)
begin 
update SALIDA_PRODUCTO
set Id_salida = Idsali,
 Fecha_salida = Fechasali,
 contenido_salida = contesali,
 valor_salida = valorsali,
 subtotal = subt,
 id_prod_fk_sal = idprodfksal
 where Id_salida = Idsali;
end //
delimiter ; 



delimiter //
create procedure actualizar_proveedor
(in Idprove int,
in Empreprove varchar(30),
in idemplefkprove int,
in idprodfkprove int
)
begin 
update PROVEEDOR
set Id_proveedor = Idprove,
 Empresa_proveedor = Empreprove,
 id_empleado_fk_proveedor = idemplefkprove,
 id_producto_fk_proveedor = idprodfkprove
 where Id_proveedor = Idprove;
end //
delimiter ;



delimiter //
create procedure actualizar_telefono_proveedor
(in Idtelprove int,
in Telprove numeric,
in Idprovefktel int
)
begin 
update TELEFONO_PROVEEDOR
set Id_tel_provee = Idtelprove,
 Telefono_provee = Telprove,
 Id_provee_fk_tel = Idprovefktel
 where Id_tel_provee = Idtelprove;
end //
delimiter ;  



delimiter //
create procedure actualizar_email_proveedor
(in Idemailprove int,
in Emailprove varchar(20),
in Idprovefkemail int
)
begin 
update EMAIL_PROVEEDOR
set Id_email_provee = Idemailprove,
 Email_proveedor = Emailprove,
 Id_provee_fk_email = Idprovefkemail
 where Id_email_provee = Idemailprove;
end //
delimiter ;



delimiter //
create procedure actualizar_venta
(in Idvent int,
in Precvent bigint,
in Nombvent varchar(20),
in Canminvent bigint,
in Canmaxvent bigint,
in Idemplefkprovent int,
in Idprodfkvent int
)
begin 
update VENTA
set Id_venta = Idvent,
 Precio_venta = Precvent,
 Nombre_venta = Nombvent,
 Can_min_venta = Canminvent,
 Can_max_venta = Canmaxvent,
 Id_empleado_fk_pro_venta = Idemplefkprovent,
 Id_prod_fk_venta = Idprodfkvent
 where Id_venta = Idvent;
end //
delimiter ;  



delimiter //
create procedure actualizar_cliente
(in Idclien int,
in Nomclien varchar(20),
in Dirclien varchar(50),
in Idemplefkcli bigint
)
begin 
update CLIENTE
set Id_cliente = Idclien,
 Nombre_cliente = Nomclien,
 Direccion_cliente = Dirclien,
 Id_empleado_fk_cli = Idemplefkcli
 where Id_cliente = Idclien;
end //
delimiter ;



delimiter //
create procedure actualizar_telefono_cliente
(in Idtelcli int,
in Telclien numeric,
in Idclifktel int
)
begin 
update TELEFONO_CLIENTE
set Id_tel_cli = Idtelcli,
 Telefono_cliente = Telclien,
 Id_cli_fk_tel = Idclifktel
 where Id_tel_cli = Idtelcli;
end //
delimiter ;



delimiter //
create procedure actualizar_email_cliente
(in Idemailcli int,
in Emailclien varchar(30),
in Idclifkemail int
)
begin 
update EMAIL_CLIENTE
set Id_email_cli = Idemailcli,
 Email_cliente = Emailclien,
 Id_cli_fk_email = Idclifkemail
 where Id_email_cli = Idemailcli;
end //
delimiter ;



delimiter //
create procedure actualizar_factura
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
update FACTURA
set Id_factura = Idfact,
Dir_factura = Dirfact,
Fecha_factura = Fechafact,
Total_factura = Totalfact, 
Iva_factura = Ivafact,
Id_emple_fk_factura  = Idemplefkfact,
Id_cliente_fk_factura = Idcliefkfact,
Id_prod_fk_factura = Idprodfkfact
 where Id_factura = Idfact;
end //
delimiter ;



delimiter //
create procedure actualizar_pago
(in Idpago int,
in Tipopago varchar(20),
in Fechapago date,
in Totalpago bigint,
in Idemplefkpago int
)
begin 
update PAGO
set Id_pago = Idpago,
Tipo_pago = Tipopago,
Fecha_pago = Fechapago,
Total_pago = Totalpago, 
Id_empleado_fk_pago = Idemplefkpago
 where Id_pago = Idpago;
end //
delimiter ;



delimiter //
create procedure actualizar_usuario
(in Usu int,
in contrausu varchar(20),
in Idemplefkusu int
)
begin 
update USUARIO
set Usuario = Usu,
contraseña_usu = contrausu,
Id_empleado_fk_usu = Idemplefkusu
 where Usuario = Usu;
end //
delimiter ;