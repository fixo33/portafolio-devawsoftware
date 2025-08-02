# Tarea 3: Actualización del Controlador PortfolioController

## Descripción

Actualizar el controlador `PortfolioController` para manejar los nuevos campos `description` y `github_repo` en los métodos `store()` y `update()`.

## Objetivos

- Actualizar método `store()` para procesar nuevos campos
- Actualizar método `update()` para procesar nuevos campos
- Mantener funcionalidad existente
- Asegurar validación de datos

## Archivos a Modificar

### Archivos Principales:
- `app/Http/Controllers/PortfolioController.php`

### Archivos Relacionados:
- `app/Models/Portfolio.php` (ya actualizado en Tarea 2)

## Especificaciones Técnicas

### Método store()

```php
// Línea actual:
$portfolio = new Portfolio($request->all());

// No requiere cambios específicos ya que $request->all() incluirá los nuevos campos
// El modelo ya tiene los campos en $fillable
```

### Método update()

```php
// Línea actual:
$portfolio->update($request->all());

// No requiere cambios específicos ya que $request->all() incluirá los nuevos campos
// El modelo ya tiene los campos en $fillable
```

### Validaciones Opcionales (Recomendadas)

```php
// Agregar validaciones en métodos store() y update()
$request->validate([
    'title' => 'required|string|max:255',
    'description' => 'nullable|string',
    'link' => 'nullable|url',
    'github_repo' => 'nullable|url',
    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    'target' => 'required|in:_blank,_self',
    'category_id' => 'required|exists:categories,id',
    'skills' => 'nullable|array',
    'skills.*' => 'exists:skills,id'
]);
```

## Pasos de Implementación

1. **Revisar método store()**
   - Verificar que `$request->all()` incluya los nuevos campos
   - Agregar validaciones si es necesario

2. **Revisar método update()**
   - Verificar que `$request->all()` incluya los nuevos campos
   - Agregar validaciones si es necesario

3. **Agregar validaciones (opcional)**
   - Implementar validaciones para los nuevos campos
   - Asegurar que las URLs sean válidas

4. **Probar funcionalidad**
   - Crear portfolio con nuevos campos
   - Actualizar portfolio con nuevos campos

## Validaciones

- [ ] Método `store()` procesa campos `description` y `github_repo`
- [ ] Método `update()` procesa campos `description` y `github_repo`
- [ ] Los campos se guardan correctamente en la base de datos
- [ ] Funcionalidad existente no se ve afectada
- [ ] Validaciones funcionan correctamente (si se implementan)

## Riesgos y Consideraciones

### Riesgos:
- Campos no se procesan correctamente
- Validaciones pueden ser muy restrictivas
- Conflictos con datos existentes

### Mitigaciones:
- Probar con datos reales
- Validaciones opcionales y flexibles
- Mantener compatibilidad con datos existentes

## Criterios de Aceptación

1. ✅ Se pueden crear portfolios con campos `description` y `github_repo`
2. ✅ Se pueden actualizar portfolios con campos `description` y `github_repo`
3. ✅ Los campos se guardan correctamente en la base de datos
4. ✅ Funcionalidad existente funciona correctamente
5. ✅ Validaciones funcionan (si se implementan)
6. ✅ No hay errores en logs de Laravel

## Comandos de Verificación

```bash
# Probar creación con nuevos campos
curl -X POST /api/portfolios \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Test Project",
    "description": "This is a test description",
    "github_repo": "https://github.com/test/repo",
    "link": "https://example.com",
    "category_id": 1,
    "skills": [1,2]
  }'

# Probar actualización con nuevos campos
curl -X PUT /api/portfolios/1 \
  -H "Content-Type: application/json" \
  -d '{
    "description": "Updated description",
    "github_repo": "https://github.com/test/updated-repo"
  }'
```

## Relaciones con Otras Tareas

- **Depende de**: Tarea 1 (Base de datos), Tarea 2 (Modelo)
- **Necesario para**: Tarea 4 (Panel de administración)

---

**Prioridad**: Alta  
**Estimación**: 1 día  
**Dependencias**: Tarea 1, Tarea 2  
**Responsable**: Desarrollador Backend 