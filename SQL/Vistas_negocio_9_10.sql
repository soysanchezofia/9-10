USE NEGOCIO_9_10

Create view Empleado_pro as
select Nom_emple, Nom_producto
from EMPLEADO inner join PRODUCTO
on Id_prducto = id_empleado_fk_producto and
where Id_prducto=1



Create view Fac_cli as
select Nombre_cliente, Fecha_factura, Total_factura
from CLIENTE inner join FACTURA
on Id_factura = Id_cliente_fk_factura and
where Id_factura=1



Create view Factura_emple_pro as
select Nom_emple, Total_factura, Nom_producto
from FACTURA inner join EMPLEADO inner join PRODUCTO
on Id_factura = Id_prod_fk_factura and
   Id_factura = Id_emple_fk_factura
where Id_factura=1



Create view Emp_prd_ent as
select Nom_emple, contenido_entrada, Nom_prduct
from EMPLEAD inner join ENTRADA_PRODUCTO inner join PRODUCTO 
on Id_prducto = Id_empleado_fk_prducto and
   Referencia = Id_producto_fk_entra
where Id_producto=1



Create view provee_prod as
select Empresa_proveedor, Nom-producto
from PROVEEDOR inner join PRODUCTO 
on Id_proveedor = Id_producto_fk_proveedor
where Id_proveedor=1



Create view Vistas_Direcciones_Salarios as
select Id_empleado, Nom_emple, Direccion_empleado, Salario_empleado
from EMPLEADO
where Id_empleado=1



Create view Vista_fecha_entrada_empleado as
select Id_emplead, Nom_emple, Fecha_entra_empleado
from EMPLEADO
where Id_empleado=1



Create view Vista_fecha_entrada_empleado as
select Id_producto, Nom_prducto, Precio_producto
from PRDUCTO
where Id_producto=1



Create view Vista_factura_valor_alto as
select Id_factura, Fecha_factura, Total_factura
from FACTURA
where Total_factura>10000


Create view Vista_proveedor_producto_precios_altos as
select Id_proveedr, Empresa_proveedor, Nom_prducto, Precio_producto
from PROVEEDOR inner join PRODUCTO
on Id_producto_fk_proveedor = Id_proveedor
where Id_proveedor=1



Create view Vistas_empleados_ingreso_reciente as
select Id_empleado, Nom_emple, Fecha_entra_empleado
from  EMPLEADO
where Fecha_entra_empleado>'2020-01-01'