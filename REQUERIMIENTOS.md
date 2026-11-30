# SOFT-04 — Sistema web de reservaciones y citas

**Equipo 3 · Universidad Autónoma de Querétaro · Facultad de Informática**
Proyecto final de Servicios Cloud — edición octubre 2026.

Este archivo concentra los requisitos extraídos de `01_Proyectos_Asignados_Por_Equipo.docx` aplicables a la asignación SOFT-04. Es el contrato de funcionalidad, datos de prueba, demostración y evidencias del proyecto.

---

## 1. Objetivo y alcance

Permitir reservar horarios de un recurso (asesorías, aulas, equipos o espacios), evitando conflictos y administrando cancelaciones.

**Fuera de alcance:** pagos, SMS, cuentas institucionales y sincronización con agendas externas.

## 2. Servicios AWS elegidos y justificación

El documento exige **al menos tres servicios AWS distintos con tareas reales y comprobables**. Se eligieron:

| Servicio | Función en el proyecto | Justificación |
|---|---|---|
| **Amazon EC2** | Ejecuta la aplicación Laravel (Apache + PHP) y sirve las vistas. | Es el único lugar donde corre el código de la aplicación dentro del laboratorio. |
| **Amazon RDS (MySQL)** | Almacena usuarios, recursos, franjas y reservas. | Persistencia comprobable de los datos frente a refresh y nuevas sesiones. |
| **Amazon S3** | Guarda las imágenes de los recursos y los comprobantes PDF de cada reserva. | Persistencia de archivos y evidencia clara de un flujo EC2 → RDS → S3 → usuario. |

> Los usuarios de la aplicación (administrador, solicitante) **no** son usuarios IAM. La memoria técnica debe tratar por separado el diseño hipotético de IAM, sin afirmar que se crearon usuarios o roles en el Learner Lab.

## 3. Funciones obligatorias (checklist)

- [x] Definir al menos dos recursos reservables, con descripción y horarios disponibles.
- [x] Consultar disponibilidad por recurso, fecha y franja horaria desde una interfaz web.
- [x] Registrar una cita con folio único, nombre o usuario, recurso, fecha, hora y estado.
- [x] Impedir que se confirmen dos reservas activas para el mismo recurso y horario.
- [x] Permitir consultar y cancelar una reserva; la cancelación libera nuevamente la franja.
- [x] Ofrecer una vista de administración para consultar las reservas y su estado.
- [x] Conservar las reservaciones al actualizar la página y al acceder desde una segunda sesión.

## 4. Datos mínimos para las pruebas

El seeder `DatabaseSeeder` deja el estado inicial siguiente:

| Concepto | Cantidad | Detalle |
|---|---|---|
| Recursos | 2 | Sala de asesorías; Laboratorio de cómputo (con imagen en el disco configurado). |
| Franjas horarias | 16 | 4 franjas por recurso en cada una de dos fechas (mañana y pasado mañana). |
| Solicitudes de reserva | 3 | 2 activas y 1 cancelada (esta última demuestra que la franja se libera). |
| Usuarios de la app | 4 | 1 administrador y 3 solicitantes (Laravel Breeze). |

**Cuentas de prueba** (contraseña para todas: `password`):

| Correo | Perfil |
|---|---|
| `admin@reservas.test` | Administrador — accede al panel `/admin/reservas`. |
| `ana.torres@reservas.test` | Solicitante |
| `luis.ramirez@reservas.test` | Solicitante |
| `marta.sanchez@reservas.test` | Solicitante |

Los registros se obtienen con:

```bash
php artisan migrate:fresh --seed
```

El caso de conflicto se reproduce intentando reservar una franja ya activa desde otra cuenta.

## 5. Demostración de aceptación en vivo

1. El usuario (por ejemplo `ana.torres@reservas.test`) reserva un horario disponible y obtiene su folio `RES-AAAAMMDD-XXXXXX`.
2. Desde otro navegador o sesión incógnita se intenta reservar **exactamente el mismo recurso y franja**; el sistema debe impedirlo y mostrar un mensaje comprensible.
3. Se cancela la primera reserva y otro usuario (`luis.ramirez@reservas.test`) puede tomar el horario liberado.
4. Se muestran los registros persistentes (refrescar la página y entrar desde otra sesión).
5. Se enseña el papel operativo de los tres servicios AWS integrados: solicitud atendida por EC2, reserva leída/escrita en RDS, comprobante e imágenes recuperados desde S3.

## 6. Evidencias específicas que deben documentarse

- Calendario/listado de disponibilidad.
- Folios de las reservas.
- Resultado del bloqueo de doble reserva (mensaje de error y conteo de registros).
- Cancelación y re-reserva de la franja liberada.
- Prueba de persistencia (refresh + segunda sesión).
- Capturas de los componentes en la nube (EC2, RDS, S3) y del comprobante descargado.
- Diagrama de flujo real de arquitectura y tabla de integración de los tres servicios.

## 7. Reglas comunes y restricciones del laboratorio

- La solución debe ejecutarse y demostrarse dentro de **AWS Academy Learner Lab**; no se exige disponibilidad permanente fuera de la sesión.
- No basta con enumerar servicios o mostrar capturas aisladas: debe demostrarse qué dato o evento pasa de un componente a otro y cuál es el resultado.
- Presupuesto del laboratorio: **50 USD**. Apagar EC2 y RDS cuando no se usen; evitar Multi-AZ y recursos con costo continuo innecesario.
- Diseño adaptado a permisos y cuotas del Learner Lab: **no se crean usuarios ni roles IAM personalizados** ni se modifica en profundidad la VPC.
- Persistencia comprobable de registros y archivos dentro de las condiciones de la sesión.
- Manejo de errores: impedir operaciones inválidas propias del proyecto y mostrar mensajes comprensibles sin corromper datos.
- Seguridad básica: credenciales AWS solamente en `.env`, nunca en código ni en el repositorio; información ficticia.
- Se permite IA, plantillas, bibliotecas y repositorios preexistentes, pero el equipo debe poder explicar, configurar, operar y solucionar fallas de la solución.
- La memoria técnica debe distinguir **arquitectura implementada en Learner Lab** de **arquitectura propuesta sin limitaciones**, e incluir cotización/estimación de costos, cronograma, pruebas y manual de usuario.

## 8. Condición de aprobación técnica

La operación principal debe funcionar, los datos relevantes deben persistir y el equipo debe mostrar, sin sugerencias predeterminadas, el uso real de al menos tres servicios AWS interconectados.

## 9. Lista de verificación antes de entregar

- [ ] El título y la clave coinciden con la asignación (SOFT-04, Equipo 3).
- [ ] Cada función obligatoria se puede demostrar o está documentada como pendiente con explicación.
- [ ] Se reproducen el caso exitoso y la prueba de error (doble reserva).
- [ ] Hay al menos tres servicios AWS realmente utilizados e integrados, identificados en el diagrama y con evidencia.
- [ ] Se muestran persistencia de datos/archivos y los flujos completos.
- [ ] La memoria técnica diferencia arquitectura implementada de arquitectura propuesta.
- [ ] El diseño hipotético de IAM y red se explica sin afirmar que se crearon usuarios/roles o redes restringidas.
- [ ] La guía de despliegue y los pasos de prueba permiten reconstruir el funcionamiento.
- [ ] Se incluyen costos, cronograma, pruebas y manual de usuario.
- [ ] Se revisaron límites, costos y exposición de claves antes de cerrar el laboratorio.
