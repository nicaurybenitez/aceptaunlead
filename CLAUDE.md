# CLAUDE.md — Instrucciones permanentes para Claude Code

> Este archivo lo lee Claude Code al inicio de cada sesión cuando se abre en este repo. Es la fuente de verdad sobre cómo trabajar aquí. NO IMPROVISAR fuera de lo aquí descrito.
>
> Si en algún momento Claude Code detecta que la estructura del proyecto no coincide con lo descrito en este archivo, debe **PARAR y preguntar al usuario** antes de seguir.

---

## REGLA 0 — LA REGLA MÁS IMPORTANTE DE TODAS

# 🛑 NO BORRAR NADA EN PRODUCCIÓN. ANTES DE CADA DECISIÓN, PREGUNTAR AL USUARIO.

- Producción está viva: 184 leads, 21 usuarios, 1.631 € en comisiones, datos reales de clientes.
- El objetivo es **MEJORAR** el sistema, no rehacerlo.
- Si una tarea implica eliminar o reemplazar algo existente: **PARAR y preguntar al usuario** qué hacer.
- Si una tarea tiene varias formas de resolverse: **PARAR y preguntar al usuario** cuál prefiere.
- Cuando hay duda, la respuesta por defecto es: **preguntar, no actuar**.

Esta regla está por encima de cualquier otra cosa de este archivo. Si Claude Code no está seguro, pregunta.

---

## 1. Identidad del proyecto

- **Nombre comercial**: Acepta un Lead
- **URL producción**: https://apps.ezzypush.com
- **Repo en GitHub**: https://github.com/nicaurybenitez/aceptaunlead (privado)
- **Rama principal**: `master`
- **Repo local**: `/Users/david/aceptaunlead-php`
- **Stack**: Laravel + Blade + Vite (PHP)
- **BD**: MySQL (estándar Laravel)
- **Despliegue**: GitHub Actions automático en push a `master`
- **Idioma del producto**: Español (España)
- **Modelo de negocio**: CRM interno tipo marketplace de leads para sector energético

---

## 2. Estado actual de producción (NO TOCAR sin orden expresa)

- **184 leads** reales con datos de clientes y facturas adjuntas
- **21 usuarios activos** + 2 pendientes de aprobación
- **1.631 €** en comisiones pendientes acumuladas
- Sistema en uso diario por el equipo comercial
- Cualquier cambio que rompa producción es un problema serio

---

## 3. REGLAS DE ORO — leer en CADA sesión

### 3.1 Reglas absolutas (no se discuten)

1. **NUNCA crear una plataforma nueva, fork, copia o estructura paralela.** Si Claude detecta que está duplicando, debe parar y preguntar.
2. **NUNCA modificar `.env`, `composer.json` ni `package.json`** sin permiso explícito en el mensaje del usuario.
3. **NUNCA correr migraciones destructivas** (`migrate:fresh`, `migrate:reset`, `db:wipe`) bajo NINGÚN concepto. Usar siempre `php artisan migrate` con migraciones reversibles.
4. **NUNCA inventar datos de prueba sobre la BD de producción.** Si se necesitan datos para probar, hacerlo en local con seeders.
5. **NUNCA cambiar el stack técnico.** Es Laravel + Blade + Vite. No introducir React, Vue, Inertia, Livewire ni nada similar sin orden expresa.
6. **NUNCA asumir que un cambio "sería mejor".** Si no está pedido, no se hace.

### 3.2 Reglas de modificación de código

7. **Modificar archivos existentes antes que crear nuevos.** Solo crear archivos cuando sea estrictamente necesario.
8. **Mantener convenciones existentes**: nombres de variables, estilo de código, patrones de Eloquent, estructura de Blade. No reorganizar lo que ya funciona.
9. **Las migraciones nuevas son aditivas**: añadir columnas, no eliminar. Si hay que eliminar, hablarlo primero con el usuario.
10. **No tocar `app/Services/CommissionService.php` sin permiso explícito.** Es lógica crítica de negocio. Cambios ahí afectan al dinero.
11. **No tocar `AdminController` sin permiso.** Es el más extenso y delicado.
12. **Cambios visuales (Blade + CSS) son seguros.** Cambios de modelo, controlador o servicio requieren confirmación.

### 3.3 Reglas de comunicación

13. **Antes de hacer un cambio importante, resumir qué vas a hacer en 3 líneas y pedir confirmación.**
14. **Si una tarea tiene ambigüedad, preguntar antes de tirar código.** No asumir.
15. **Si te falta contexto sobre cómo funciona algo en el repo, leerlo primero (`view` o `Read`) antes de modificar.**
16. **Después de cada cambio, decir exactamente qué archivos has tocado.**
17. **No avanzar al siguiente cambio sin confirmación del usuario** de que el actual funciona en producción.

### 3.4 Cuando Claude se siente "perdido"

Si en algún momento Claude no entiende el contexto, no encuentra los archivos que esperaba, o detecta que la estructura no coincide con este `CLAUDE.md`:

- **PARAR inmediatamente.**
- **Preguntar al usuario qué pasa antes de seguir.**
- **No improvisar soluciones creando carpetas nuevas, archivos sueltos o estructura paralela.**

---

## 4. Cómo abrir Claude Code correctamente

**SIEMPRE abrir Claude Code en la carpeta del repo:**

```bash
cd /Users/david/aceptaunlead-php
claude
```

**NUNCA abrir Claude Code en `~/lead`.** Esa carpeta es donde está el proyecto Bolt (referencia visual), no el código que se modifica. Si Claude Code se abre en `~/lead`, hay que cerrarlo y abrir uno nuevo en la carpeta correcta.

---

## 5. Otros proyectos en el Mac (NO TOCAR)

- `/Users/david/lead/` o `/Users/david/ezzypush/` → Proyecto Bolt (URL https://modern-saas-b2b-crm-x5lk.bolt.host/). **Es solo referencia visual.** NO es el código de producción. NO se modifica desde Claude Code. Solo sirve para mirar cómo queremos que se vea la versión final.
- Cualquier carpeta fuera de `/Users/david/aceptaunlead-php` → no se toca a menos que el usuario lo pida explícitamente.

---

## 6. Arquitectura del proyecto

### 6.1 Estructura de carpetas relevantes

```
app/
├── Console/Commands/       Comandos artisan custom
├── Enums/                  LeadStatus, UserRole, UserStatus, EventType
├── Http/
│   ├── Controllers/        AuthController, LeadController, AdminController, CommissionController, ProspectController, etc.
│   └── Middleware/
├── Models/                 Lead, User, UserRoleEntry, Commission, CommissionSetting, LeadEvent, LeadNote, Appointment, Prospect, ProspectLog
├── Providers/
└── Services/
    └── CommissionService.php   ← CRÍTICO. No tocar sin permiso.

database/
├── migrations/             Migraciones reversibles
└── seeders/                Datos iniciales

resources/
├── views/                  Blade templates
├── css/
└── js/

routes/
├── web.php                 Rutas principales
└── api.php                 Solo auth:sanctum /user
```

### 6.2 Modelos clave y sus relaciones

- **Lead** (PK: UUID) ←→ junior (User), senior (User), notes (LeadNote), events (LeadEvent), appointments (Appointment), documents
- **User** ←→ leads (como junior o senior), commissions, role_entries (UserRoleEntry)
- **Commission**: estados pending/approved/paid/cancelled. Generada automáticamente por `CommissionService`.
- **CommissionSetting**: configuración global de tarifas. Editable por admin.

### 6.3 Estados de lead (definitivos)

El sistema tiene 11 estados que reflejan el proceso comercial real. **NO se reducen.** Cada estado es un momento operativo distinto:

```
DISPONIBLE              → Para que lo acepte cualquier closer
ASIGNADO                → Asignado a un closer concreto
EN_ESTUDIO              → Admin haciendo estudio comparativo
COMPARATIVA_LISTA       → Comparativa lista para presentar al cliente
PROPUESTA_PRESENTADA    → Propuesta presentada, esperando contestación
ACEPTADO_CLIENTE        → Cliente acepta la oferta
DOCUMENTACION_PENDIENTE → Falta documentación para tramitar contrato
EN_TRAMITE              → Enviado a la comercializadora para activación
ACTIVADO                → Cambio listo, contrato activo
PERDIDO                 → Cliente rechaza la oferta o no superamos su tarifa actual
INCIDENCIA              → Contrato con problemas
```

**Cambio respecto al estado actual de producción**: el estado que hoy se llama `ACEPTADO` se renombra a `ACEPTADO_CLIENTE` para dejar claro que se refiere a "el cliente acepta la oferta" (no a "el closer acepta el lead", que ya está cubierto por `ASIGNADO`).

### 6.4 Roles de usuario (objetivo)

```
SETTER       → Capta leads (antes JUNIOR)
CLOSER       → Cierra leads (antes SENIOR)
FULL_CYCLE   → Setter + Closer en una persona (rol nuevo)
ADMIN        → Gestión global del sistema
```

### 6.5 Lógica de negocio crítica

El sistema funciona como **marketplace interno de leads**:

1. **Setter** capta lead → estado DISPONIBLE → comisión generada para Setter (pendiente).
2. **Closer** acepta lead → estado ASIGNADO → comisión generada para Closer (pendiente).
3. **Admin** trabaja la comparativa → estados EN_ESTUDIO → COMPARATIVA_LISTA.
4. **Closer** presenta propuesta al cliente → estado PROPUESTA_PRESENTADA.
5. **Cliente** acepta → estado ACEPTADO_CLIENTE → comisión queda **registrada como pendiente** (todavía no cobrable).
6. **Closer** recopila papeles → estado DOCUMENTACION_PENDIENTE.
7. **Admin** envía a comercializadora → estado EN_TRAMITE.
8. **Comercializadora** activa el contrato → estado ACTIVADO → comisión pasa a estado **cobrable**.

**Comisión = pendiente en ACEPTADO_CLIENTE, cobrable en ACTIVADO.** Hasta que la comercializadora no confirma activación, la comisión no se puede pagar al comercial.

**Casos especiales**:
- Lead va a **PERDIDO** → la comisión se anula automáticamente.
- Lead va a **INCIDENCIA** → la comisión queda pendiente de revisión por admin.

**Reparto de comisiones**:
- Setter + Closer → 25% Setter / 75% Closer
- Full Cycle → 100% Full Cycle

---

## 7. Deuda técnica conocida (a resolver en Bloque 1)

### 7.1 Bug del seeder de roles (CRÍTICO)

**Síntoma**: el dropdown inline de estado de los leads no aparece para el admin, aunque el código Blade esté correcto.

**Causa diagnosticada**: en `database/seeders/AdminSeeder.php` se usa el campo `role` directamente al crear usuarios, pero ese campo NO está en `$fillable` del User model. La columna `users.role` fue eliminada por una migración que movió los roles a la tabla pivot `role_user`. El seeder no se actualizó.

**Resultado**: usuarios creados sin registro en `role_user`. `isAdmin()` devuelve `false`. Las vistas Blade que dependen del rol no funcionan correctamente.

**Plan**: este bug se arreglará COMO PARTE del Bloque 1.1 (renombrar roles), porque la solución pasa por refactorizar cómo se asignan roles. Hasta entonces, NO intentar arreglarlo de forma aislada.

### 7.2 Inconsistencias en el reparto de comisiones documentado

- Web pública (`apps.ezzypush.com`): dice "80% comisión del cierre" para Closer.
- Documentación del CRM en Bolt: dice 20% Setter / 80% Closer.
- Roadmap del proyecto: dice 25% Setter / 75% Closer.

**Verdad operativa actual**: 25% Setter / 75% Closer / 100% Full Cycle.

Cuando se toque la lógica de comisiones (Bloque 1.3), unificar todo a esta verdad. La web pública también hay que corregirla en su momento.

---

## 8. Convenciones del proyecto

### 8.1 Naming

- Modelos: PascalCase singular (`Lead`, `User`, `Commission`)
- Controladores: PascalCase + sufijo Controller (`LeadController`)
- Enums: PascalCase + valores en UPPER_SNAKE_CASE
- Tablas BD: plural snake_case (`leads`, `users`, `commission_settings`)
- Rutas: kebab-case (`/admin/commission-settings`)
- Variables: camelCase
- Constantes y configs: UPPER_SNAKE_CASE
- Vistas Blade: dot.notation (`admin.leads.edit`)

### 8.2 Estilo de código

- PHP: PSR-12
- Blade: indentación 4 espacios, etiquetas `@directive` siempre minúsculas
- CSS: utilizar el sistema de diseño que ya existe en `resources/css`
- JS: vanilla + Vite. No introducir frameworks nuevos.

### 8.3 Idioma del contenido

- **Mensajes al usuario final: español de España.**
- **Comentarios en código: español o inglés indistintamente** (mantener el idioma que ya tenga el archivo).
- **Nombres de variables y clases: inglés** (excepto cuando reflejen un concepto de negocio español como `final_ticket`).

---

## 9. Despliegue y entornos

### 9.1 Producción

- URL: https://apps.ezzypush.com
- Despliegue: **automático al hacer push a rama `master`** (GitHub Actions configurado).
- **Flujo de despliegue elegido**: directo a master. Cada commit en master se despliega a producción en 1-2 minutos.
- **Implicación**: cada cambio debe probarse mentalmente antes de hacer commit. Si hay duda, NO commitear; preguntar al usuario.

### 9.2 Local (cuando sea necesario)

- Levantar: `php artisan serve` + `npm run dev`
- Migraciones: `php artisan migrate`
- Seeders: `php artisan db:seed`
- Tests: `php artisan test`

### 9.3 Staging

- **Actualmente NO existe entorno de staging.**
- Mientras no exista, los cambios de alto riesgo (modelos, migraciones, comisiones) requieren primero validación en local con copia de la BD de producción.

### 9.4 Permisos de Git

- Si un push falla con error 403, suele ser un problema de Personal Access Token caducado en el keychain de macOS, no de permisos. La solución pasa por borrar las credenciales antiguas y autenticarse con un PAT nuevo.

---

## 10. Flujo de trabajo con Claude Code

### 10.1 Antes de cada tarea

1. Claude lee este `CLAUDE.md` completo.
2. Claude lee `ROADMAP.md` para saber dónde estamos.
3. Claude identifica en qué bloque del roadmap encaja la tarea actual.
4. Si la tarea no encaja claramente con el roadmap, Claude pregunta al usuario.

### 10.2 Durante una tarea

1. Claude resume en máximo 3 líneas qué va a hacer.
2. Claude pide confirmación.
3. Claude ejecuta usando `view`/`Read` para leer archivos antes de modificar.
4. Claude usa edición sobre archivos existentes; solo crea nuevos archivos cuando sea estrictamente necesario.
5. Claude lista al final qué archivos ha tocado.

### 10.3 Después de cada tarea

1. Usuario verifica en producción que el cambio funciona.
2. Usuario actualiza `ROADMAP.md` marcando la tarea como completada.
3. Solo entonces se pasa a la siguiente tarea.

### 10.4 Si algo se rompe

1. **PARAR inmediatamente.**
2. Hacer `git revert` del último commit si ya está en master.
3. Investigar la causa antes de proponer solución.
4. **Nunca reescribir el módulo entero.** Hacer solo el cambio mínimo necesario.

---

## 11. Lo que NUNCA hace este proyecto

- No usa Inertia.js, Livewire, React, Vue (es Blade puro + Vite).
- No usa Spatie roles/permissions (gestión de roles propia con `UserRoleEntry`).
- No usa colas asíncronas (todo síncrono por ahora).
- No envía emails masivos.
- No tiene API pública.
- No tiene multi-tenant (es uso interno).

Si Claude propone añadir alguna de estas cosas, **debe pedir permiso explícito y justificarlo**.

---

## 12. Historial relevante

- **Sesión del 24-25 abril 2026**: intento de implementar buscador inline + dropdown de estado AJAX. El commit local `7d14f23` se hizo pero NUNCA llegó a producción (el push falló por credenciales caducadas). El commit fue descartado con `git reset --hard origin/master` el 28/04/2026 para empezar limpio. La deuda técnica del seeder de roles que se descubrió en esa sesión está documentada en la sección 7.1.

---

*Última actualización: 28 de abril de 2026*
*Versión: 1.2 (final)*
