USE NEGOCIO_9_10

DELIMITER //
create procedure procedimiento_consultar_Empleado()
begin

select* from EMPLEADO ;

end //

CALL procedimiento_consultar_Empleado()



DELIMITER //
create procedure procedimiento_consultar_TELEFONO_EMPLEADO()
begin

select* from TELEFONO_EMPLEADO ;

end //

CALL procedimiento_consultar_TELEFONO_EMPLEADO()



DELIMITER //
create procedure procedimiento_consultar_EMAIL_EMPLEADO()
begin

select* from EMAIL_EMPLEADO ;

end //

CALL procedimiento_consultar_EMAIL_EMPLEADO()



DELIMITER //
create procedure procedimiento_consultar_PRODUCTO()
begin

select* from PRODUCTO ;

end //

CALL procedimiento_consultar_PRODUCTO()



DELIMITER //
create procedure procedimiento_consultar_ENTRADA_PRODUCTO()
begin

select* from ENTRADA_PRODUCTO ;

end //

CALL procedimiento_consultar_ENTRADA_PRODUCTO()



DELIMITER //
create procedure procedimiento_consultar_SALIDA_PRODUCTO()
begin

select* from SALIDA_PRODUCTO ;

end //

CALL procedimiento_consultar_SALIDA_PRODUCTO()



DELIMITER //
create procedure procedimiento_consultar_PROVEEDOR()
begin

select* from PROVEEDOR ;

end //

CALL procedimiento_consultar_PROVEEDOR()



DELIMITER //
create procedure procedimiento_consultar_TELEFONO_PROVEEDOR()
begin

select* from TELEFONO_PROVEEDOR ;

end //

CALL procedimiento_consultar_TELEFONO_PROVEEDOR()



DELIMITER //
create procedure procedimiento_consultar_EMAIL_PROVEEDOR()
begin

select* from EMAIL_PROVEEDOR ;

end //

CALL procedimiento_consultar_EMAIL_PROVEEDOR()



DELIMITER //
create procedure procedimiento_consultar_VENTA()
begin

select* from VENTA ;

end //

CALL procedimiento_consultar_VENTA()



DELIMITER //
create procedure procedimiento_consultar_CLIENTE()
begin

select* from CLIENTE ;

end //

CALL procedimiento_consultar_CLIENTE()



DELIMITER //
create procedure procedimiento_consultar_TELEFONO_CLIENTE()
begin

select* from TELEFONO_CLIENTE ;

end //

CALL procedimiento_consultar_TELEFONO_CLIENTE()



DELIMITER //
create procedure procedimiento_consultar_EMAIL_CLIENTE()
begin

select* from EMAIL_CLIENTE ;

end //

CALL procedimiento_consultar_EMAIL_CLIENTE()



DELIMITER //
create procedure procedimiento_consultar_FACTURA()
begin

select* from FACTURA ;

end //

CALL procedimiento_consultar_FACTURA()



DELIMITER //
create procedure procedimiento_consultar_PAGO()
begin

select* from PAGO ;

end //

CALL procedimiento_consultar_PAGO()



DELIMITER //
create procedure procedimiento_consultar_USUARIO()
begin

select* from USUARIO ;

end //

CALL procedimiento_consultar_USUARIO()