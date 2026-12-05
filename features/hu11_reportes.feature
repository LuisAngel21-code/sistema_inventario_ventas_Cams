# language: es
Característica: Reportes de ventas e inventario
  Como administrador
  Quiero consultar reportes de ventas e inventario
  Para tomar mejores decisiones en el negocio

  Escenario: Ver el resumen de ventas del periodo
    Dado que existen ventas registradas para el reporte
    Cuando consulto el reporte de ventas del periodo
    Entonces el reporte muestra el total y la cantidad de ventas

  Escenario: Agrupar las ventas por sucursal
    Dado que existen ventas registradas para el reporte
    Cuando consulto el reporte de ventas del periodo
    Entonces el reporte agrupa las ventas por sucursal

  Escenario: Detectar productos con stock bajo
    Dado que existen ventas registradas para el reporte
    Cuando consulto el reporte de ventas del periodo
    Entonces el reporte lista los productos con stock bajo
