# Tarea 5: Rediseño de Tarjetas de Portafolio

## Descripción

Rediseñar las tarjetas de portafolio en la vista principal para incluir los nuevos campos y mejorar el diseño usando Tailwind CSS. Implementar botones condicionales para "View" y "GitHub".

## Objetivos

- Rediseñar tarjetas con Tailwind CSS
- Mostrar campo descripción en las tarjetas
- Implementar botones condicionales para View y GitHub
- Mejorar la experiencia de usuario
- Hacer el diseño responsive

## Archivos a Modificar

### Archivos Principales:
- `resources/views/home.blade.php` (sección de portafolio)

### Archivos Relacionados:
- `public/css/styles.css` (puede requerir limpieza)
- `resources/sass/app.scss` (puede requerir limpieza)
- `tailwind.config.js` (verificar configuración)

### Nuevos Archivos:
- Agregar script de Iconify en el head del documento

## Especificaciones Técnicas

### 1. Configuración de Iconify

Agregar el script de Iconify en el `<head>` del documento `home.blade.php`:

```html
<!-- Agregar después de los otros links CSS -->
<script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
```

### 2. Nueva Estructura de Tarjeta

```html
<!-- Estructura actual (referencia) -->
<div class="card-item rounded-lg">
    <img src="{{$portfolio->image}}" alt="{{$portfolio->name}}">
    <div class="card-item-content">
        <h3>{{$portfolio->title}}</h3>
        <ul>
            @foreach ($portfolio->skills as $skill)
            <li>{{$skill->name}}</li>
            @endforeach
        </ul>
        <a href="{{$portfolio->link}}" target="{{$portfolio->target}}">View</a>
    </div>
</div>

<!-- Nueva estructura con Tailwind CSS e Iconify -->
<div class="group relative overflow-hidden rounded-xl bg-white shadow-lg transition-all duration-300 hover:shadow-xl">
    <!-- Imagen -->
    <div class="aspect-video overflow-hidden">
        <img src="{{$portfolio->image}}" 
             alt="{{$portfolio->title}}" 
             class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
    </div>
    
    <!-- Overlay con contenido -->
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100">
        <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
            <!-- Título -->
            <h3 class="text-xl font-bold mb-2">{{$portfolio->title}}</h3>
            
            <!-- Descripción -->
            @if($portfolio->description)
            <p class="text-sm text-gray-200 mb-3 line-clamp-2">{{$portfolio->description}}</p>
            @endif
            
            <!-- Skills -->
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach ($portfolio->skills as $skill)
                <span class="inline-block px-2 py-1 text-xs bg-blue-500/80 rounded-full">{{$skill->name}}</span>
                @endforeach
            </div>
            
            <!-- Botones -->
            <div class="flex gap-2">
                @if($portfolio->link && $portfolio->link !== '#')
                <a href="{{$portfolio->link}}" 
                   target="{{$portfolio->target}}" 
                   class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                    <span class="iconify mr-2" data-icon="mdi:open-in-new" data-width="16" data-height="16"></span>
                    View
                </a>
                @endif
                
                @if($portfolio->github_repo)
                <a href="{{$portfolio->github_repo}}" 
                   target="_blank" 
                   class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gray-800 rounded-lg hover:bg-gray-900 transition-colors">
                    <span class="iconify mr-2" data-icon="mdi:github" data-width="16" data-height="16"></span>
                    GitHub
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
```

### Grid Responsive

```html
<!-- Grid container -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    <!-- Tarjetas aquí -->
</div>
```

### 3. Iconos de Iconify Utilizados

| Icono | Código Iconify | Descripción |
|-------|----------------|-------------|
| **View/Open** | `mdi:open-in-new` | Icono de enlace externo para el botón "View" |
| **GitHub** | `mdi:github` | Logo de GitHub para el botón "GitHub" |

**Nota**: Los iconos se cargan automáticamente desde Iconify CDN. Si se requiere cambiar los iconos, simplemente modificar el atributo `data-icon` en el elemento `<span>`.

## Pasos de Implementación

1. **Configurar Iconify**
   - Agregar script de Iconify en el `<head>` de `home.blade.php`
   - Verificar que los iconos se cargan correctamente

2. **Preparar Tailwind CSS**
   - Verificar que Tailwind esté configurado correctamente
   - Asegurar que las clases estén disponibles

3. **Rediseñar estructura de tarjeta**
   - Implementar nueva estructura HTML
   - Agregar clases de Tailwind CSS
   - Implementar efectos hover
   - Reemplazar SVG con iconos de Iconify

4. **Agregar lógica condicional**
   - Mostrar descripción solo si existe
   - Mostrar botón View solo si link existe y no es '#'
   - Mostrar botón GitHub solo si github_repo existe

5. **Implementar responsive design**
   - Configurar grid responsive
   - Ajustar tamaños para diferentes pantallas

6. **Optimizar imágenes**
   - Usar object-cover para mejor proporción
   - Implementar lazy loading si es necesario

## Validaciones

- [ ] Iconify está configurado correctamente
- [ ] Los iconos se muestran correctamente en los botones
- [ ] Las tarjetas se ven modernas con Tailwind CSS
- [ ] Los botones View y GitHub aparecen condicionalmente
- [ ] La descripción se muestra correctamente
- [ ] El diseño es responsive
- [ ] Los efectos hover funcionan
- [ ] Las imágenes se muestran correctamente

## Riesgos y Consideraciones

### Riesgos:
- Iconify no se carga correctamente
- Conflictos con CSS existente
- Tailwind CSS no esté configurado correctamente
- Problemas de rendimiento con muchas tarjetas

### Mitigaciones:
- Verificar que el script de Iconify se carga antes de usar los iconos
- Usar prefijos específicos para evitar conflictos
- Verificar configuración de Tailwind
- Implementar lazy loading si es necesario

## Criterios de Aceptación

1. ✅ Iconify está configurado y funcionando correctamente
2. ✅ Los iconos se muestran correctamente en los botones
3. ✅ Las tarjetas tienen un diseño moderno con Tailwind CSS
4. ✅ Los botones View y GitHub aparecen solo cuando tienen contenido
5. ✅ La descripción se muestra correctamente en las tarjetas
6. ✅ El diseño es responsive en todos los dispositivos
7. ✅ Los efectos hover funcionan correctamente
8. ✅ Las imágenes se muestran con buena proporción
9. ✅ No hay conflictos con CSS existente

## Comandos de Verificación

```bash
# Compilar Tailwind CSS
npm run dev

# Verificar que las clases están disponibles
npm run build

# Verificar que Iconify se carga correctamente
# Abrir consola del navegador y verificar que no hay errores de carga
```

## Pruebas Manuales

1. **Verificar configuración de Iconify**
   - Script se carga correctamente en el head
   - Los iconos se muestran en los botones
   - No hay errores en la consola del navegador

2. **Verificar botones condicionales**
   - Portfolio con solo link → solo botón View con icono
   - Portfolio con solo GitHub → solo botón GitHub con icono
   - Portfolio con ambos → ambos botones con iconos
   - Portfolio sin ninguno → sin botones

3. **Verificar responsive design**
   - Móvil: 1 columna
   - Tablet: 2 columnas
   - Desktop: 3-4 columnas

4. **Verificar efectos hover**
   - Overlay aparece al hacer hover
   - Imagen se escala ligeramente
   - Transiciones suaves
   - Iconos mantienen su tamaño y color

## Relaciones con Otras Tareas

- **Depende de**: Tarea 1, Tarea 2, Tarea 3, Tarea 4
- **Final**: Última tarea del proyecto

---

**Prioridad**: Media  
**Estimación**: 1 día  
**Dependencias**: Tarea 1, Tarea 2, Tarea 3, Tarea 4  
**Responsable**: Desarrollador Frontend 