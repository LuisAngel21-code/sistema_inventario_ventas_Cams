# language: es
Característica: Dashboard con indicadores y gráficos
  Como administrador
  Quiero ver un dashboard con indicadores y gráficos
  Para monitorear el estado del negocio

  Escenario: Ver las ventas del mes
    Dado que existen ventas del mes para el dashboard
    Cuando consulto el dashboard
    Entonces el dashboard muestra las ventas del mes

  Escenario: Ver la evolución mensual de las ventas
    Dado que existen ventas del mes para el dashboard
    Cuando consulto el dashboard
    Entonces el dashboard muestra la evolucion mensual
