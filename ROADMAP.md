# ROADMAP.md — Plan de trabajo de Acepta un Lead

> Este archivo es el plan operativo de mejoras del CRM. Se actualiza después de cada cambio completado. Claude Code lo lee al inicio de cada sesión para saber dónde estamos.

---

## Estado general

**Versión actual del CRM en producción**: roles JUNIOR/SENIOR/ADMIN, 11 estados de lead (uno de ellos llamado `ACEPTADO`).

**Versión objetivo**: roles SETTER/CLOSER/FULL_CYCLE/ADMIN, mismos 11 estados pero con `ACEPTADO` renombrado a `ACEPTADO_CLIENTE`, marketplace mejorado, agenda, billetera, gamificación.

**Estrategia**: avanzar paso a paso. Una tarea pequeña a la vez. Cada tarea se completa, se verifica en producción, y solo entonces se pasa a la siguiente.

---

## Leyenda de estados

- 🔴 **PENDIENTE** — sin empezar
- 🟡 **EN CURSO** — en desarrollo activo
- 🟢 **COMPLETADO** — desplegado y verificado en producción
- ⚫ **BLOQUEADO** — depende de algo externo
- ⚪ **DESCARTADO** — decidimos no hacerlo

---

## BLOQUE 1 — Fundamentos: roles y estado ACEPTADO_CLIENTE

> 🟡 **PRÓXIMO BLOQUE A EJECUTAR — paso a paso, una tarea cada vez**
>
> **Por qué primero**: estos cambios afectan al modelo de datos (roles y un nombre de estado). Si se hacen después de los cambios visuales, hay que rehacer pantallas. Además, este bloque RESUELVE el bug del seeder de roles (sección 7.1 de CLAUDE.md).

### 1.1 Renombrar JUNIOR → SETTER y SENIOR → CLOSER + arreglar seeder 🔴

**Una sola tarea técnica que se hace de golpe porque están relacionadas:**

- [ ] Modificar `app/Enums/UserRole.php`: añadir `SETTER`, `CLOSER`. Mantener `ADMIN`. Mantener temporalmente `JUNIOR` y `SENIOR` para compatibilidad durante la migración.
- [ ] Crear migración `rename_user_roles` que actualice los registros de la tabla `role_user`:
  - `JUNIOR` → `SETTER`
  - `SENIOR` → `CLOSER`
  - `ADMIN` se mantiene
- [ ] **Arreglar bug del seeder** (`database/seeders/AdminSeeder.php`): que cree usuarios usando `syncRoles([...])` en lugar del campo `role` que se ignora silenciosamente.
- [ ] Actualizar referencias a `UserRole::JUNIOR` y `UserRole::SENIOR` en controladores (`LeadController`, `AdminController`, `AuthController`).
- [ ] Renombrar métodos `isJunior()` → `isSetter()` e `isSenior()` → `isCloser()` en User model. Mantener los antiguos como alias temporales que llaman a los nuevos.
- [ ] Actualizar vistas Blade que muestran el nombre del rol o usan `isJunior()`/`isSenior()`.
- [ ] Verificar que los 21 usuarios actuales se migran correctamente.
- [ ] Verificar que el admin admin@ezzypush.com tiene rol ADMIN en `role_user` y que `isAdmin()` devuelve `true`.
- [ ] Una vez validado en producción, en una segunda iteración: eliminar `JUNIOR` y `SENIOR` del Enum y los métodos alias.

**Criterio de éxito**:
1. Los 21 usuarios actuales tienen su nuevo rol asignado correctamente.
2. El admin puede hacer todo lo que hacía antes.
3. El sistema sigue funcionando exactamente igual que antes (estados de lead intactos, comisiones intactas, vistas intactas).
4. **El dropdown inline de estado del lead aparece correctamente para el admin** (lo que confirma que el bug del seeder está arreglado).

### 1.2 Renombrar ACEPTADO → ACEPTADO_CLIENTE 🔴

**Una vez la 1.1 esté en producción y verificada.**

- [ ] Modificar `app/Enums/LeadStatus.php`: renombrar el caso `ACEPTADO` a `ACEPTADO_CLIENTE`.
- [ ] Crear migración `rename_lead_status_aceptado` que actualice los leads existentes con estado `ACEPTADO` a `ACEPTADO_CLIENTE`.
- [ ] Actualizar referencias en código (`LeadController`, `CommissionService`, vistas Blade).
- [ ] Verificar que las labels en español muestran "Cliente acepta la oferta" en la UI.
- [ ] Verificar que los leads que estaban en `ACEPTADO` ahora aparecen como `ACEPTADO_CLIENTE` sin perderse.

**Criterio de éxito**: el flujo del lead llega a `ACEPTADO_CLIENTE` con normalidad y la etiqueta es clara para el comercial.

### 1.3 Añadir rol Full Cycle 🔴

**Una vez la 1.2 esté en producción y verificada.**

- [ ] Permitir que un usuario tenga rol `FULL_CYCLE` (ya añadido al Enum en 1.1, ahora se activa).
- [ ] Asignar Full Cycle a Cristina, Fernando y Jaime (los 3 jefes de equipo).
- [ ] Modificar `LeadController` para que los Full Cycle puedan crear y avanzar leads sin pasar por marketplace.
- [ ] Adaptar `CommissionService` para que Full Cycle reciba 100% de la comisión.

**Criterio de éxito**: Cristina, Fernando y Jaime pueden crear un lead y avanzarlo ellos mismos, recibiendo el 100% de la comisión cuando llega a `ACTIVADO`.

### 1.4 Comisión: pendiente en ACEPTADO_CLIENTE, cobrable en ACTIVADO 🔴

**Una vez la 1.3 esté en producción y verificada.**

- [ ] Revisar `CommissionService::onLeadClosed` y la lógica actual de generación de comisiones.
- [ ] Implementar:
  - Lead llega a `ACEPTADO_CLIENTE` → Commission generada con estado `pending`.
  - Lead llega a `ACTIVADO` → Commission cambia a estado `approved` (cobrable).
  - Lead llega a `PERDIDO` → Commission cambia a estado `cancelled`.
  - Lead llega a `INCIDENCIA` → Commission queda en `pending` con flag de revisión.
- [ ] Implementar reparto:
  - Setter + Closer: 25% Setter / 75% Closer.
  - Full Cycle: 100% Full Cycle.
- [ ] Actualizar `CommissionSetting` con los nuevos porcentajes por defecto.
- [ ] **NO afectar las 1.631 € de comisiones pendientes existentes** (usan los porcentajes anteriores guardados en cada Commission individual).

**Criterio de éxito**: las próximas comisiones generadas siguen las nuevas reglas. Las comisiones antiguas pendientes se mantienen tal cual.

---

## BLOQUE 2 — Diseño y navegación 🔴

> Por hacer después de completar el Bloque 1 entero.

### 2.1 Menú lateral fijo
- [ ] Sustituir menú superior actual por menú lateral izquierdo (estilo Bolt).
- [ ] Estructura: PRINCIPAL (Dashboard, Prospectos, Marketplace) + GESTIÓN (Mis Leads, Mi Agenda, Mi Red Comercial, Reportes & KPIs, Billetera, Administración).

### 2.2 Tema dark consistente
- [ ] El Panel de Administración ya tiene buen estilo dark, extenderlo a las demás vistas.
- [ ] Tarjetas de métrica con bordes de color por categoría.
- [ ] Tipografía consistente.

### 2.3 Selector de rol simulado
- [ ] Botón en la barra superior para que el Admin vea la plataforma como Setter, Closer, Full Cycle o Admin.
- [ ] Cambia la vista en tiempo real sin cambiar de cuenta.

### 2.4 Buscador inline en tiempo real
- [ ] Buscador con debounce de 300ms en la lista de leads.
- [ ] Buscar por: empresa, contacto, teléfono, email, referencia/CUPS.
- [ ] Filtrar tabla sin recargar la página.

> Nota: este punto se intentó en la sesión del 24-25 abril 2026 y el commit local nunca llegó a producción. Se rehace limpio sobre la nueva estructura del Bloque 1.

### 2.5 Cambio de estado inline en cards de lead
- [ ] Dropdown sobre la tarjeta de lead (sustituye al badge estático) para admin y para el closer asignado.
- [ ] AJAX al endpoint correspondiente, feedback visual con toast.

> Nota: igual que el 2.4, se intentó en abril 2026 y se rehace limpio.

---

## BLOQUE 3 — Marketplace y flujo de leads 🔴

### 3.1 Sección Marketplace
- [ ] Vista pública (para Closers) con leads tasados disponibles.
- [ ] Filtros por ciudad y rango de ticket (<€500, €500-2k, €2k-5k, >€5k).
- [ ] Tarjeta de lead con empresa, servicio, fecha reunión, ticket asignado.
- [ ] Botón "Aceptar lead" → mueve a Mis Leads del Closer.

### 3.2 Flujo Setter → Admin → Marketplace
- [ ] Setter crea lead → estado DISPONIBLE.
- [ ] Admin tasa, sube comparativa, asigna ticket.
- [ ] Admin puede asignar lead directamente a un Closer específico.

### 3.3 Flujo Full Cycle (sin marketplace)
- [ ] Full Cycle crea lead → Admin tasa → vuelve directo al Full Cycle.
- [ ] Full Cycle gestiona todo el ciclo.
- [ ] 100% de la comisión.

---

## BLOQUE 4 — Comisiones y billetera 🔴

### 4.1 Sección Billetera
- [ ] Vista personal por usuario con: Saldo Cobrable, Saldo Pendiente, Total Histórico.
- [ ] Lista de comisiones por estado.
- [ ] Solicitud de cobro con flujo de aprobación.

### 4.2 Configuración de tarifas (mejora del existente)
- [ ] Ya existe `CommissionSetting`. Mejorar la UI de admin para editarlo.
- [ ] Permitir tarifas distintas por servicio (Luz, Gas).

---

## BLOQUE 5 — Agenda, KPIs y reportes 🔴

### 5.1 Mi Agenda
- [ ] Vista mes / semana / hoy.
- [ ] Seguimientos con colores: programado / vencido / completado.
- [ ] Panel lateral con resumen del día.

### 5.2 Reportes & KPIs
- [ ] Dashboard con métricas: Total Leads, Ventas/Mes, Objetivo Mensual, Revenue Total.
- [ ] Embudo de conversión visual.
- [ ] Configuración de objetivos por comercial.

### 5.3 Mi Red Comercial
- [ ] Vista jerárquica del equipo.
- [ ] Métricas por jefe de equipo.

---

## BLOQUE 6 — Onboarding y refinamiento 🔴

### 6.1 Aprobación de usuarios pendientes
- [ ] Mejorar UI de aprobación (los 2 pendientes actuales).

### 6.2 Importación CSV de prospectos
- [ ] Vista para subir CSV con prospectos fríos.
- [ ] Validación, mapeo de columnas, registro en `ProspectLog`.

### 6.3 Notificaciones y alertas
- [ ] Centro de notificaciones (campana en cabecera).
- [ ] Alertas de seguimientos vencidos.

### 6.4 Gamificación
- [ ] Sistema de niveles (Recluta, etc.) basado en cierres.
- [ ] Visible en el Dashboard.

---

## Bloques futuros (no priorizados aún)

- Integración WhatsApp y Email.
- Calculadora de ahorro pública en luzda.es.
- Firma digital de contratos.
- App móvil para comerciales.
- Multi-empresa SaaS externo.
- APIs en tiempo real con comercializadoras.

---

## Histórico de cambios

| Fecha | Bloque | Cambio | Estado |
|---|---|---|---|
| 24/04/2026 | (sin orden) | Intento de buscador inline + dropdown estado AJAX. Commit local hecho, push falló por credenciales caducadas. | ⚪ Descartado el 28/04/2026 con `git reset --hard origin/master` |
| 28/04/2026 | — | Creación de CLAUDE.md y ROADMAP.md v1.2 con disciplina de trabajo. | 🟡 En curso |

---

## Reglas de actualización de este documento

1. **Solo se marca como 🟢 completado** cuando está desplegado en producción y verificado.
2. **El usuario** (David) actualiza este archivo después de cada cambio confirmado.
3. **Si surge un cambio nuevo no planificado**, se añade primero aquí antes de pedírselo a Claude Code.
4. **Si se descarta una tarea**, se marca ⚪ con una nota explicando por qué.

---

*Última actualización: 28 de abril de 2026*
*Versión: 1.2 (final)*
