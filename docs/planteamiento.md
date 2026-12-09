

# Planteamiento: sistema de expedientes clínicos

 Programacion Web Avanzada 
 
 Mateo Estevane Gomez Trejo


## Objetivo

Desarrollar una aplicación web para una clínica pequeña con varios médicos y personal de recepción. El sistema permitirá registrar pacientes, programar citas, consultar expedientes y documentar las atenciones médicas.

## Usuarios y permisos

| Rol | Funciones |
| --- | --- |
| Recepción | Registrar pacientes, actualizar sus datos de contacto, programar y cancelar citas, consultar el estado de las citas. |
| Médico | Ver su agenda, consultar expedientes, registrar consultas y revisar el historial clínico. |
| Administrador | Gestionar usuarios, médicos y configuración básica; supervisar la operación de la clínica. |

Recepción no necesita acceso a las notas clínicas. Las acciones sobre información médica deben estar limitadas a usuarios autorizados.

## Flujo principal

1. Recepción registra al paciente o lo encuentra mediante la búsqueda.
2. Recepción programa una cita con un médico.
3. El médico abre su agenda y consulta el expediente del paciente.
4. Durante la atención, el médico registra signos vitales y una nueva consulta.
5. La consulta queda incorporada al historial del paciente y la cita se marca como finalizada.

Los estados iniciales de una cita serán: programada, cancelada, en atención y finalizada.

## Funciones 

- Inicio de sesión y permisos según el rol.
- Alta, búsqueda y edición de pacientes.
- Programación y seguimiento de citas.
- Agenda por médico y fecha.
- Expediente con antecedentes, alergias, medicamentos habituales y consultas anteriores.
- Registro de consultas y signos vitales.
- Registro del usuario que creó o modificó información clínica.

Las recetas imprimibles, los archivos adjuntos, la facturación y otros módulos especializados quedan como posibles ampliaciones posteriores.

## Tablas

Las relaciones se representarán con claves foráneas terminadas en `_id`.

### `usuarios`

| Campo | Descripción |
| --- | --- |
| `id` | Identificador del usuario. |
| `nombre` | Nombre completo. |
| `correo` | Correo para iniciar sesión; debe ser único. |
| `contrasena` | Contraseña almacenada de forma segura. |
| `rol` | `recepcion`, `medico` o `administrador`. |
| `activo` | Indica si puede acceder al sistema. |
| `created_at`, `updated_at` | Fechas de creación y actualización. |



### `pacientes`

| Campo | Descripción |
| --- | --- |
| `id` | Identificador del paciente. |
| `numero_expediente` | Folio interno único. |
| `nombre`, `apellido_paterno`, `apellido_materno` | Nombre del paciente. |
| `fecha_nacimiento` | Fecha de nacimiento. |
| `sexo` | Dato registrado según el formulario definido por la clínica. |
| `telefono`, `correo` | Datos de contacto. |
| `contacto_emergencia_nombre`, `contacto_emergencia_telefono` | Contacto de emergencia. |
| `created_at`, `updated_at` | Fechas de creación y actualización. |

### `citas`

| Campo | Descripción |
| --- | --- |
| `id` | Identificador de la cita. |
| `paciente_id` | Paciente citado. |
| `medico_id` | Usuario médico asignado. |
| `fecha_hora_inicio`, `fecha_hora_fin` | Horario reservado. |
| `estado` | `programada`, `cancelada`, `en_atencion` o `finalizada`. |
| `motivo_breve` | Descripción corta para la agenda. |
| `creado_por_id` | Usuario que programó la cita. |
| `created_at`, `updated_at` | Fechas de creación y actualización. |


### `antecedentes_clinicos`

| Campo | Descripción |
| --- | --- |
| `id` | Identificador del registro. |
| `paciente_id` | Paciente al que pertenecen los antecedentes; único para la versión inicial. |
| `antecedentes_personales` | Enfermedades y datos relevantes. |
| `antecedentes_familiares` | Datos familiares relevantes. |
| `alergias` | Alergias conocidas. |
| `medicamentos_habituales` | Medicamentos que usa el paciente. |
| `actualizado_por_id` | Médico que actualizó el registro. |
| `created_at`, `updated_at` | Fechas de creación y actualización. |

### `consultas`

| Campo | Descripción |
| --- | --- |
| `id` | Identificador de la consulta. |
| `cita_id` | Cita de origen, cuando exista. |
| `paciente_id` | Paciente atendido. |
| `medico_id` | Médico que realizó la atención. |
| `fecha_hora` | Momento de la atención. |
| `motivo_consulta` | Motivo expresado en la consulta. |
| `sintomas` | Síntomas registrados. |
| `diagnostico` | Evaluación del médico. |
| `tratamiento` | Tratamiento o plan indicado. |
| `observaciones` | Información adicional. |
| `created_at`, `updated_at` | Fechas de creación y actualización. |


### `signos_vitales`

| Campo | Descripción |
| --- | --- |
| `id` | Identificador del registro. |
| `consulta_id` | Consulta a la que pertenecen los signos vitales. |
| `presion_arterial_sistolica`, `presion_arterial_diastolica` | Presión arterial, cuando se mida. |
| `temperatura` | Temperatura corporal. |
| `pulso` | Frecuencia cardiaca. |
| `peso`, `talla` | Peso y talla. |
| `created_at`, `updated_at` | Fechas de creación y actualización. |






## Relaciones principales

- Un paciente puede tener muchas citas y consultas, y un registro de antecedentes clínicos.
- Un médico, representado por un usuario con rol `medico`, puede tener muchas citas y consultas.
- Una cita pertenece a un paciente y a un médico; puede dar origen a una consulta.
- Una consulta pertenece a un paciente y a un médico; puede tener un registro de signos vitales. 

## Vistas 

| Vista | Contenido y acciones principales | Usuarios |
| --- | --- | --- |
| Inicio | Resumen de citas del día y accesos rápidos según el rol. | Todos |
| Agenda de recepción | Citas por fecha, médico y estado; programación y cancelación. | Recepción, administrador |
| Pacientes | Búsqueda, lista y acceso al registro de pacientes. | Recepción, médico, administrador, con acciones limitadas por rol |
| Formulario de paciente | Alta y edición de datos generales y de contacto. | Recepción, administrador |
| Agenda del médico | Citas asignadas y acceso al expediente del paciente. | Médico |
| Expediente del paciente | Datos generales, antecedentes y consultas en orden cronológico. | Médico; recepción solo ve datos administrativos |
| Nueva consulta | Captura de motivo, síntomas, signos vitales, diagnóstico y tratamiento. | Médico |
| Detalle de consulta | Lectura de una atención ya registrada. | Médico |
| Administración de usuarios | Alta, edición y desactivación de cuentas y asignación de roles. | Administrador |


