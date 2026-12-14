# Sistema de expedientes clínicos

**Proyecto final de Programación Web Avanzada**
Mateo Estevane Gómez Trejo · Ingeniería en Sistemas Computacionales
Tecnológico Nacional de México, Campus Cd. Victoria · Profesora: Esmeralda Covarrubias Flores · Diciembre 2026

---

## ¿De qué trata?

Hice una aplicación web para una clínica pequeña donde trabajan un administrador, personal de recepción y varios médicos. La idea es que recepción registre a los pacientes y les agende citas, y que el médico, al atenderlos, escriba la consulta y los signos vitales para que todo quede guardado en el expediente del paciente.

Lo programé con:

- **Laravel 12** (PHP 8.2 o superior)
- **Blade** y **Bootstrap 5** para las pantallas (Bootstrap se carga desde Internet y mis estilos están en [public/clinica.css](public/clinica.css))
- **SQLite** como base de datos, aunque también funciona con **MySQL/MariaDB** (lo explico en la sección 6)

No usa Node.js, así que solo hace falta PHP y Composer para correrlo.

## 1. Cómo correrlo en Windows con XAMPP

Lo que se necesita tener instalado:

- **XAMPP** con PHP 8.2 o superior. El instalador 8.2.12 de [apachefriends.org](https://www.apachefriends.org) funciona.
- **Composer** para Windows, de [getcomposer.org](https://getcomposer.org/download/). Cuando el instalador pregunte dónde está PHP, hay que elegir `C:\xampp\php\php.exe`.
- **Git**, o si no, se puede descargar el proyecto en ZIP desde el botón verde **Code** de GitHub.

No es necesario prender Apache ni MySQL en XAMPP. Solo hay que abrir **PowerShell** o el **Símbolo del sistema** y escribir:

```bash
git clone https://github.com/mateoestevane/expediente-clinico.git
cd expediente-clinico
composer setup
php artisan serve
```

Después se abre `http://127.0.0.1:8000` en el navegador. La terminal tiene que quedarse abierta mientras se usa el sistema; para apagarlo se presiona **Ctrl+C**.

El comando `composer setup` hace todo lo de la instalación de una vez: descarga las dependencias, crea el archivo `.env` copiando [.env.example](.env.example), genera la llave de la aplicación, crea la base de datos `database/database.sqlite`, crea las tablas y carga las cuentas de prueba.

### Si algo sale mal

| Error | Cómo lo arreglo |
| --- | --- |
| `could not find driver` | Abrir `C:\xampp\php\php.ini`, quitarle el `;` del inicio a `extension=pdo_sqlite` y a `extension=sqlite3`, guardar y correr `php artisan migrate --seed`. |
| Composer pide `ext-fileinfo` o `ext-zip` | En el mismo `php.ini`, quitarle el `;` a `extension=fileinfo` o `extension=zip` y volver a correr `composer setup`. |
| `"php" no se reconoce como un comando` | Agregar `C:\xampp\php` a la variable de entorno `Path` y abrir una terminal nueva. |
| `Address already in use` / `Failed to listen` | El puerto 8000 ya está ocupado. Se puede usar otro con `php artisan serve --port=8001`. |
| Se corta la descarga en `composer setup` | Normalmente es el Internet. Basta con volver a correr `composer setup`. |

### Cuentas para probar

El [seeder principal](database/seeders/DatabaseSeeder.php) crea la "Clínica Demo" con una cuenta para cada rol, y una cuenta para el panel de la plataforma:

| Rol | Correo | Dónde entra |
| --- | --- | --- |
| Administrador | `administrador@clinica.test` | `/login` |
| Recepción | `recepcion@clinica.test` | `/login` |
| Médico | `medico@clinica.test` | `/login` |
| Dueño de la plataforma | `plataforma@clinica.test` | `/plataforma/login` |

Todas tienen la contraseña `Password123!`. La cuenta de la plataforma solo se crea en entorno local; en producción se crea con `php artisan plataforma:crear-admin`. También se puede registrar una clínica nueva desde `/registro`.

## Plataforma para varias clínicas

El sistema funciona como un servicio en línea (SaaS): cualquier clínica entra a la portada (`/`), se registra en `/registro` con su nombre y su primer administrador, y desde ahí da de alta a su recepción y a sus médicos.

### Cómo se separan los datos de cada clínica

Se usa el modelo **una sola base de datos con columna de clínica** (`clinica_id`), que es el más rápido de poner en marcha y el que usan la mayoría de los SaaS al empezar:

- Las tablas `usuarios`, `pacientes`, `citas`, `consultas` y `bitacora` guardan a qué clínica pertenece cada registro.
- El trait [PerteneceAClinica](app/Models/Concerns/PerteneceAClinica.php) agrega un filtro global: toda consulta de pacientes, citas o consultas solo regresa registros de la clínica del usuario con sesión, y todo registro nuevo se guarda con esa clínica. Si alguien intenta abrir el id de un registro de otra clínica, recibe un 404.
- Los usuarios se filtran con `User::deMiClinica()` y las validaciones (`exists`) también revisan la clínica.

Las otras opciones son una base de datos por clínica (aislamiento más fuerte, pero más difícil de operar y de actualizar) o un esquema por clínica en PostgreSQL. Si más adelante se necesita, se puede migrar con paquetes como `stancl/tenancy`.

### Planes y límites

Los planes están en [config/planes.php](config/planes.php). El plan **Gratuito** permite hasta 5 cuentas activas, 2 médicos, 100 pacientes y 150 citas al mes; el plan **Profesional** está preparado para cuando se cobre. Al llegar al límite, el sistema no deja crear más registros y muestra un mensaje invitando a mejorar el plan. El administrador de cada clínica ve su consumo en **Mi clínica**.

### Panel del dueño de la plataforma (`/plataforma`)

Usa un inicio de sesión separado (guard `plataforma` y tabla `administradores_plataforma`) y muestra:

- Total de clínicas, activas, nuevas en los últimos 30 días y cuentas de usuario creadas.
- Altas de clínicas por mes y clínicas por plan.
- La lista de clínicas con fecha de registro, plan, estado y cuántas cuentas tiene por rol.
- En el detalle de cada clínica: contacto, cuentas creadas, cambiar de plan y suspenderla (su personal ya no puede entrar).

El [PanelController](app/Http/Controllers/Plataforma/PanelController.php) solo lee las tablas `clinicas` y `usuarios`: **nunca consulta pacientes, citas ni expedientes**, y la sesión de la plataforma no sirve para entrar al sistema de una clínica.

### Otras funciones agregadas

- **Receta imprimible** desde cada consulta, con datos de la clínica, cédula profesional del médico, signos vitales y alergias.
- **Bitácora de accesos**: queda registrado quién vio o modificó cada expediente (lo piden la NOM-004 y la NOM-024). El administrador la consulta en **Bitácora**.
- **Agenda con filtros** por fecha, médico y estado, y botón para marcar cuando un paciente **no asistió**.
- Aviso de **alergias** al abrir el expediente y al registrar la consulta, **edad** del paciente e **IMC** calculado.
- Datos de la clínica (nombre, dirección, teléfono) y cédula/especialidad de cada médico.
- Límite de intentos en el inicio de sesión y en el registro.

## Publicarlo gratis en internet (Render + Neon)

La aplicación corre en **Render** (plan gratuito, con el [Dockerfile](Dockerfile)) y la base de datos en **Neon** (PostgreSQL gratuito). Limitaciones del plan gratuito: la app se duerme tras 15 minutos sin visitas y tarda alrededor de un minuto en despertar; es para demostraciones o pruebas, no para datos reales de pacientes.

**1. Base de datos en Neon**

1. Crear una cuenta en [neon.com](https://neon.com) y un proyecto nuevo (región: la más cercana, por ejemplo `AWS US East`).
2. En **Connect**, copiar la cadena de conexión. Se ve así: `postgresql://usuario:contraseña@ep-xxxx.us-east-2.aws.neon.tech/neondb?sslmode=require`.

**2. Llave de la aplicación**

En la carpeta del proyecto correr el comando de abajo y copiar el resultado (empieza con `base64:`). Es secreta: no se comparte ni se sube a GitHub.

```bash
php artisan key:generate --show
```

**3. Servicio en Render**

1. Crear una cuenta en [render.com](https://render.com) entrando con GitHub.
2. **New → Blueprint**, elegir el repositorio `expediente-clinico`. Render lee [render.yaml](render.yaml) (usa la rama `plataforma-multiclinica`).
3. Render pide estos valores:

| Variable | Valor |
| --- | --- |
| `APP_KEY` | La llave del paso 2. |
| `APP_URL` | La dirección que dará Render, por ejemplo `https://expediente-clinico.onrender.com`. Si aún no se conoce, se pone después en **Environment**. |
| `DB_URL` | La cadena de conexión de Neon del paso 1. |
| `PLATAFORMA_ADMIN_CORREO` | El correo con el que entrarás a `/plataforma`. |
| `PLATAFORMA_ADMIN_CONTRASENA` | Una contraseña de al menos 10 caracteres. |

4. Al terminar el despliegue, abrir la dirección de Render. En cada publicación el contenedor crea o actualiza las tablas solo y crea tu cuenta de la plataforma.

Cada vez que se suben cambios a la rama `plataforma-multiclinica`, Render vuelve a publicar automáticamente.

## 2. Qué puede hacer cada rol

| Rol | Qué puede hacer |
| --- | --- |
| Administrador | Ve un resumen de la clínica, da de alta y edita las cuentas del personal, consulta y edita los datos generales de los pacientes y puede programar o cancelar citas. |
| Recepción | Ve la agenda general, registra y edita pacientes, y programa o cancela citas. Del paciente solo ve sus datos generales, no las notas médicas. |
| Médico | Ve solo sus citas, inicia la atención, registra la consulta con signos vitales, actualiza los antecedentes del paciente y revisa su historial clínico. |

Al iniciar sesión en `/login`, el sistema revisa el correo, la contraseña y que la cuenta esté activa, y luego manda a cada quien a la pantalla de su rol. Si alguien intenta entrar a una sección que no le toca, le aparece un error 403.

## 3. Cómo probar todo el flujo

Esta es la forma más rápida de ver el sistema funcionando de principio a fin:

1. Entrar como **recepción** y en **Pacientes** registrar a una persona inventada. El sistema le asigna un folio automáticamente, por ejemplo `EXP-000001`.
2. En **Citas**, agendarle una cita con el médico en un horario futuro. La cita queda como `programada`. Si el médico ya tiene otra cita a esa hora, el sistema no deja guardarla.
3. Cerrar sesión y entrar como **médico**. En **Citas**, darle a **Iniciar atención**. La cita cambia a `en_atencion`.
4. Llenar el motivo y el diagnóstico (con datos inventados). Opcionalmente también síntomas, tratamiento, observaciones y signos vitales.
5. Darle a **Finalizar consulta**. Se guarda la consulta, los signos vitales y la cita pasa a `finalizada`. Todo esto se hace dentro de una transacción, así que si algo falla no se queda nada guardado a medias.
6. Abrir el **Expediente** del paciente para ver su historial y, si se quiere, agregar sus antecedentes (alergias, medicamentos, etc.).

## 4. Cómo está organizado el código

Seguí la estructura normal de Laravel (MVC):

| Archivo o carpeta | Para qué sirve |
| --- | --- |
| [routes/web.php](routes/web.php) | Todas las rutas del sistema. Aquí también se indica qué roles pueden entrar a cada una. |
| [app/Http/Middleware/VerificarRol.php](app/Http/Middleware/VerificarRol.php) | Middleware que hice para revisar que la cuenta esté activa y tenga el rol correcto. |
| [app/Policies/CitaPolicy.php](app/Policies/CitaPolicy.php) | Evita que un médico atienda una cita que le tocaba a otro médico. |
| [app/Http/Controllers](app/Http/Controllers) | Los controladores: reciben lo que manda el formulario, lo validan, lo guardan y regresan la vista. |
| [app/Models](app/Models) | Los modelos de Eloquent, uno por tabla, con sus relaciones. |
| [resources/views](resources/views) | Las vistas en Blade. `plantilla.blade.php` tiene el menú y el diseño que comparten todas las pantallas. |
| [database/migrations](database/migrations) | Las migraciones que crean las tablas, llaves foráneas e índices. |
| [database/seeders](database/seeders) | Los seeders que cargan las cuentas de prueba. |
| [tests/Feature/ClinicaFlujoTest.php](tests/Feature/ClinicaFlujoTest.php) | Las pruebas automáticas. |

Un ejemplo de cómo viaja una petición: cuando entras a `/pacientes`, la ruta llama a `PacienteController::index()`, que busca los pacientes con el modelo `Paciente` y se los manda a la vista `pacientes/index.blade.php` para mostrarlos en una tabla. Cuando guardas el formulario, `POST /pacientes` llama a `store()`, que valida los datos y crea el registro.

Los controladores que hay son:

- `AuthController`: iniciar y cerrar sesión.
- `InicioController`: el panel de inicio de cada rol con sus contadores.
- `PacienteController`: lista, registro, edición y antecedentes de pacientes.
- `CitaController`: agendar (revisando que no se encimen horarios), cancelar e iniciar citas.
- `ConsultaController`: guardar la consulta con sus signos vitales.
- `UsuarioController`: administrar las cuentas del personal.

## 5. Base de datos

### Conexión

La configuración de la base se toma del archivo `.env`. Con `DB_CONNECTION=sqlite`, toda la base queda guardada en un solo archivo (`database/database.sqlite`) y no hace falta instalar un servidor de base de datos. Ese archivo no está en el repositorio porque cada quien genera el suyo al instalar.

### Tablas

| Tabla | Modelo | Qué guarda |
| --- | --- | --- |
| `usuarios` | `User` | Nombre, correo (único), contraseña encriptada, rol y si la cuenta está activa. |
| `pacientes` | `Paciente` | Folio de expediente, nombre, apellidos, fecha de nacimiento, sexo, teléfono, correo y contacto de emergencia. |
| `citas` | `Cita` | Paciente, médico, quién la agendó, hora de inicio y fin, motivo y estado. |
| `antecedentes_clinicos` | `AntecedenteClinico` | Antecedentes personales y familiares, alergias, medicamentos habituales y quién los actualizó. |
| `consultas` | `Consulta` | Cita de la que viene, paciente, médico, fecha, motivo, síntomas, diagnóstico, tratamiento y observaciones. |
| `signos_vitales` | `SignosVitales` | Presión arterial, temperatura, pulso, peso y talla de una consulta. |

### Relaciones

- Un paciente puede tener muchas citas y muchas consultas, pero solo un registro de antecedentes.
- Los médicos son usuarios con rol `medico`, y cada uno puede tener muchas citas.
- Cada consulta sale de una cita, y una cita solo puede tener una consulta.
- Cada consulta tiene como máximo un registro de signos vitales.

Estas reglas no solo están en el código: también están en la base con llaves foráneas y restricciones `unique` en las migraciones.

Además de estas tablas, Laravel crea las suyas para sesiones (`sessions`), caché (`cache`, `cache_locks`), colas (`jobs`, `job_batches`, `failed_jobs`) y el control de migraciones (`migrations`).

Un detalle: la migración [0001_01_01_000000_create_users_table.php](database/migrations/0001_01_01_000000_create_users_table.php) dice `users` en el nombre del archivo, pero en realidad crea la tabla `usuarios`, igual que el resto de las tablas que están en español.

## 6. Usarlo con MySQL de XAMPP en vez de SQLite

Como el código no usa nada exclusivo de una base de datos, también se puede correr con el MySQL/MariaDB de XAMPP:

1. En el panel de XAMPP, prender **MySQL**.
2. Entrar a `http://localhost/phpmyadmin` y crear una base vacía llamada `expediente_clinico` con cotejamiento `utf8mb4_unicode_ci`.
3. En el archivo `.env`, cambiar `DB_CONNECTION=sqlite` por `DB_CONNECTION=mysql` y quitarle el `#` a las líneas `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`. Ya vienen con los valores de XAMPP (usuario `root` sin contraseña).
4. Correr `php artisan migrate --seed` y luego `php artisan serve`.

## 7. Pruebas automáticas

Las pruebas están hechas con PHPUnit y revisan:

- Que sin sesión no se pueda entrar y que cada rol llegue a su pantalla.
- El flujo completo: registrar paciente, agendar cita, atenderla y finalizar la consulta.
- Que no se puedan agendar dos citas encimadas con el mismo médico.
- Que cada rol no pueda entrar a secciones que no le tocan.
- Que un médico no pueda atender la cita de otro.
- Que el administrador pueda crear cuentas y que una cuenta desactivada no pueda entrar.

Las pruebas usan una base SQLite en memoria, así que no afectan los datos del sistema. Se corren con:

```bash
php artisan test
```

## 8. Alcance

La idea original del proyecto está en el [planteamiento](docs/planteamiento.md). Esta versión es para la materia y solo se debe usar con datos inventados. Si se quisiera usar en una clínica de verdad, faltaría trabajar cosas como un registro de quién consulta cada expediente, respaldos de la información y cumplir con las normas de privacidad y de expediente clínico.

---

*Nota: en la computadora donde lo desarrollé usé un MariaDB local que se arranca con [iniciar-proyecto.sh](iniciar-proyecto.sh). Ese script solo sirve en Linux y no se necesita para la instalación de la sección 1.*
