# Tarea 4: Actualización del Panel de Administración

## Descripción

Actualizar el componente Vue.js `PortfolioPage.vue` para incluir los nuevos campos `description` y `github_repo` en el formulario de administración.

## Objetivos

- Agregar campos de descripción y GitHub al formulario
- Actualizar la estructura de datos del componente
- Mantener funcionalidad existente
- Asegurar que los campos se envíen correctamente

## Archivos a Modificar

### Archivos Principales:
- `resources/js/components/pages/PortfolioPage.vue`

### Archivos Relacionados:
- `resources/js/components/partials/EditorPrimary.vue` (puede requerir ajustes)
- `resources/js/components/partials/CustomForm.vue` (puede requerir ajustes)

## Especificaciones Técnicas

### Modificaciones en PortfolioPage.vue

#### 1. Estructura de datos (portfolio object)

```javascript
// Línea actual:
portfolio: {
    id: "",
    title: "",
    link: "",
    target: "",
    image: null,
    url_image: null,
    target: "_blank",
    category_id: "1",
    skills: [],
},

// Línea modificada:
portfolio: {
    id: "",
    title: "",
    description: "", // NUEVO
    link: "",
    github_repo: "", // NUEVO
    target: "",
    image: null,
    url_image: null,
    target: "_blank",
    category_id: "1",
    skills: [],
},
```

#### 2. Columnas de la tabla (cols array)

```javascript
// Línea actual:
cols: [
    { title: "#", key: "id" },
    { title: "Image", key: "image", type: "image" },
    { title: "Title", key: "title", type: "text" },
],

// Línea modificada:
cols: [
    { title: "#", key: "id" },
    { title: "Image", key: "image", type: "image" },
    { title: "Title", key: "title", type: "text" },
    { title: "Description", key: "description", type: "text" }, // NUEVO
    { title: "GitHub", key: "github_repo", type: "link" }, // NUEVO
],
```

#### 3. Columnas del formulario (formCols array)

```javascript
// Línea actual:
formCols: [
    { name: "title", title: "Title", text: "text" },
    { name: "link", title: "Project Link", text: "text" },
],

// Línea modificada:
formCols: [
    { name: "title", title: "Title", text: "text" },
    { name: "description", title: "Description", text: "textarea" }, // NUEVO
    { name: "link", title: "Project Link", text: "text" },
    { name: "github_repo", title: "GitHub Repository", text: "text" }, // NUEVO
],
```

## Pasos de Implementación

1. **Actualizar estructura de datos**
   - Agregar `description` y `github_repo` al objeto `portfolio`
   - Inicializar con valores vacíos

2. **Actualizar columnas de tabla**
   - Agregar columnas para mostrar descripción y GitHub
   - Configurar tipos apropiados para cada columna

3. **Actualizar columnas de formulario**
   - Agregar campos de entrada para descripción y GitHub
   - Usar textarea para descripción y text para GitHub

4. **Probar funcionalidad**
   - Crear nuevo portfolio con todos los campos
   - Editar portfolio existente
   - Verificar que los datos se envíen correctamente

## Validaciones

- [ ] Los nuevos campos aparecen en el formulario
- [ ] Los nuevos campos aparecen en la tabla
- [ ] Se pueden crear portfolios con todos los campos
- [ ] Se pueden editar portfolios con todos los campos
- [ ] Los datos se envían correctamente al backend
- [ ] Funcionalidad existente no se ve afectada

## Riesgos y Consideraciones

### Riesgos:
- Conflictos con componentes parciales existentes
- Campos no se envían correctamente
- Problemas de validación en el frontend

### Mitigaciones:
- Probar cada campo individualmente
- Verificar que los componentes parciales soporten los nuevos tipos
- Validar datos antes de envío

## Criterios de Aceptación

1. ✅ Formulario incluye campos `description` y `github_repo`
2. ✅ Tabla muestra los nuevos campos
3. ✅ Se pueden crear portfolios completos
4. ✅ Se pueden editar portfolios existentes
5. ✅ Los datos se envían correctamente al backend
6. ✅ Funcionalidad existente funciona correctamente
7. ✅ No hay errores en la consola del navegador

## Comandos de Verificación

```bash
# Compilar assets
npm run dev

# Verificar que no hay errores de compilación
npm run build
```

## Pruebas Manuales

1. **Crear nuevo portfolio**
   - Llenar todos los campos incluyendo descripción y GitHub
   - Verificar que se guarda correctamente

2. **Editar portfolio existente**
   - Modificar descripción y GitHub
   - Verificar que se actualiza correctamente

3. **Verificar tabla**
   - Confirmar que los nuevos campos se muestran
   - Verificar que los enlaces funcionan

## Relaciones con Otras Tareas

- **Depende de**: Tarea 1, Tarea 2, Tarea 3
- **Necesario para**: Tarea 5 (Diseño de tarjetas)

---

**Prioridad**: Alta  
**Estimación**: 1.5 días  
**Dependencias**: Tarea 1, Tarea 2, Tarea 3  
**Responsable**: Desarrollador Frontend 