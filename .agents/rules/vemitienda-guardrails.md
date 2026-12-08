---
description: Reglas críticas de producción, datos reales y modelo de usuarios/super_admin en Vemitienda.
---

# Reglas de Proyecto — Vemitienda

## 1. Protección de Datos en Producción (Estricto)
- En el servidor de producción existen **encuestas y datos reales activos** que **nunca deben borrarse**.
- **PROHIBIDO** ejecutar o recomendar en producción comandos destructivos de base de datos como `php artisan migrate:fresh`, `migrate:refresh`, `migrate:reset`, `db:wipe` o `TRUNCATE` sobre tablas con datos reales.
- Para despliegues y actualizaciones en producción, usar siempre migraciones incrementales (`php artisan migrate --force`) y limpiezas/seeders dirigidos y no destructivos.

## 2. Reglas del Usuario `super_admin` y Usuarios Base
- El `super_admin` es un rol global con acceso a todas las tiendas: **nunca debe estar asociado a ninguna compañía ni sucursal** (`company_id = null`, `current_company_id = null`, `current_branch_id = null`, sin registro en la tabla pivote `company_user`).
- **Visibilidad:** Ningún usuario (ni dueños, ni admins, ni el propio `super_admin` en el listado de usuarios) puede ver al `super_admin` en los listados de usuarios.
- **Borrado prohibido:** El `super_admin` **no puede ser eliminado bajo ninguna circunstancia**, ni por otros usuarios ni por sí mismo (protegido en `UserResource`, `UserPolicy`, `Gate::before` y en el modelo `User`).
- **Usuarios base del sistema:**
  - `superadmin@example.com` — rol `super_admin` (sin tienda asociada).
  - `admin@example.com` — rol `store_owner` (dueño de la tienda de muestra).
  - `user@example.com` — rol `user` (usuario común, sin tienda asociada).
- **Tienda de muestra oficial:** `Donatello's Pizza` (`donatellos-pizza`, sembrada por `DonatellosPizzaSeeder`). No volver a incluir tiendas demo antiguas (`acme-demo`, `burger-demo`) en `DatabaseSeeder`.

## 3. Estándares de UI para Pantallas con Cards (Solo Panel Administrativo)
- **Alcance:** Estas reglas aplican **únicamente a las pantallas del panel administrativo (Filament)** — **NO** se aplican a las plantillas ni vistas públicas de catálogos de tienda.
- **Regla obligatoria para toda pantalla administrativa que muestre listados en cards (y todas las pantallas del dueño):**
  1. **Buscador (`search`) a 3 columnas en vista grande:** sobre un grid de 12 columnas, el campo de búsqueda ocupa **12 columnas (100%)** en móvil/tablet y exactamente **3 columnas (`span 3`)** en pantallas grandes (`>= 1024px`).
  2. **Múltiples cards por fila en vista grande:** grilla responsiva de **1 columna** en móvil, **2 columnas** en tablet (`>= 640px`), **3 columnas** en escritorio (`>= 1280px`) y **4 columnas** en pantallas anchas (`>= 1536px`).
  3. **Botones de acción en el footer:** todos los botones/enlaces de acción de la card (ej. `Editar`, `Borrar`, etc.) deben ir siempre en el **footer de la card** (`<footer>` separado por `border-top`, alineados a la derecha).
  4. **Scroll infinito obligatorio:** siempre implementar scroll infinito (sin paginación tradicional) usando el patrón global reutilizable (`App\Livewire\Concerns\HasInfiniteScroll` en PHP + `<x-infinite-scroll :has-more="$hasMore" />` en Blade), reseteando el scroll al cambiar búsqueda o filtros.
