# Tarea 1: Modificaciones en Base de Datos

## Descripción

Crear una nueva migración para agregar los campos `description` y `github_repo` a la tabla `portfolios`.

## Objetivos

- Agregar campo `description` (TEXT, nullable)
- Agregar campo `github_repo` (VARCHAR, nullable)
- Mantener compatibilidad con datos existentes
- Crear migración reversible

## Archivos a Modificar

### Archivos Nuevos:
- `database/migrations/[timestamp]_add_description_and_github_to_portfolios_table.php`

### Archivos Relacionados:
- `database/migrations/2022_05_04_212757_create_portfolios_table.php` (referencia)

## Especificaciones Técnicas

### Nueva Migración

```php
// Estructura de la nueva migración
Schema::table('portfolios', function (Blueprint $table) {
    $table->text('description')->nullable()->after('title');
    $table->string('github_repo')->nullable()->after('link');
});
```

### Campos a Agregar:

1. **description**
   - Tipo: `TEXT`
   - Nullable: `true`
   - Posición: Después de `title`
   - Propósito: Descripción detallada del proyecto

2. **github_repo**
   - Tipo: `VARCHAR(255)`
   - Nullable: `true`
   - Posición: Después de `link`
   - Propósito: URL del repositorio de GitHub

## Pasos de Implementación

1. **Crear migración**
   ```bash
   php artisan make:migration add_description_and_github_to_portfolios_table
   ```

2. **Implementar up() method**
   - Agregar campos description y github_repo
   - Posicionar correctamente en la tabla

3. **Implementar down() method**
   - Eliminar campos agregados
   - Asegurar reversibilidad completa

4. **Ejecutar migración**
   ```bash
   php artisan migrate
   ```

## Validaciones

- [ ] Migración se ejecuta sin errores
- [ ] Campos se crean correctamente en la base de datos
- [ ] Migración es reversible (down() funciona)
- [ ] Datos existentes no se ven afectados
- [ ] Campos son nullable como se especifica

## Riesgos y Consideraciones

### Riesgos:
- Migración puede fallar si hay datos existentes con restricciones
- Posible conflicto con índices existentes

### Mitigaciones:
- Probar migración en entorno de desarrollo primero
- Hacer backup de datos antes de ejecutar en producción
- Verificar que los campos sean nullable para evitar conflictos

## Criterios de Aceptación

1. ✅ Migración se ejecuta exitosamente
2. ✅ Campos `description` y `github_repo` existen en la tabla
3. ✅ Campos son nullable
4. ✅ Migración es reversible
5. ✅ No hay pérdida de datos existentes
6. ✅ Estructura de tabla es consistente

## Comandos de Verificación

```bash
# Verificar estructura de tabla
php artisan tinker
>>> Schema::getColumnListing('portfolios');

# Verificar migración
php artisan migrate:status

# Revertir si es necesario
php artisan migrate:rollback --step=1
```

---

**Prioridad**: Alta  
**Estimación**: 1 día  
**Dependencias**: Ninguna  
**Responsable**: Desarrollador Backend 