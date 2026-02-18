# 🛒 Almacén Online - Mica & Luna

Tu aplicación de pedidos mejorada está lista para usar.

## ✨ Mejoras Implementadas

### 📱 Para los Clientes
- **Formulario mejorado** con campos: Pedido, Nombre, Teléfono y Dirección
- **Animación de carga** profesional cuando envían el pedido (spinner giratorio)
- **Página de confirmación** con animación de éxito (check animado)
- **Diseño moderno** con gradientes y efectos hover
- **Totalmente responsive** - funciona perfecto en celular, tablet y PC

### 🔐 Para el Administrador
- **Panel de control seguro** - Solo con usuario y contraseña
- **Tabla de pedidos** con información completa:
  - ID del pedido
  - Nombre del cliente
  - Teléfono
  - Dirección de entrega
  - Detalles del pedido
  - Fecha y hora exacta
- **Ordenado por fecha** - Los pedidos más recientes aparecen primero
- **Diseño profesional** con tabla interactiva

## 🔑 Credenciales de Acceso

**Usuario:** `lunamica`  
**Contraseña:** `1234`

⚠️ **IMPORTANTE:** Cambia estas credenciales por motivos de seguridad

### Cómo cambiar las credenciales
Abre `admin.php` y busca esta línea (alrededor de la línea 6):
```php
$USUARIO = "lunamica";
$CLAVE = "1234";
```

Reemplaza con tus nuevas credenciales:
```php
$USUARIO = "tu_usuario";
$CLAVE = "tu_contraseña";
```

## 🌐 URLs de tu Aplicación

- **Tienda (Clientes):** `http://tu-dominio.com/index.html`
- **Admin (Solo tú):** `http://tu-dominio.com/admin.php`

## 📚 Estructura de Archivos

```
📁 Almacen-LunayMica/
├── index.html              → Página principal (formulario de clientes)
├── admin.php               → Panel de administrador
├── guardar_pedido.php      → Procesa y guarda los pedidos
├── logout.php              → Cierra la sesión
├── estilos.css             → Estilos global para toda la app
└── README.md               → Este archivo
```

## 🗄️ Base de Datos

Tu aplicación usa una base de datos remota en **InfinityFree**.

**Tabla requerida:** `pedidos`
**Campos:**
- `id` (INT, autoincrement, PRIMARY KEY)
- `nombre` (VARCHAR)
- `telefono` (VARCHAR)
- `direccion` (VARCHAR)
- `pedido` (TEXT)
- `fecha` (TIMESTAMP, default: CURRENT_TIMESTAMP)

Si aún no tienes la tabla, ejecuta este SQL en tu hosting:
```sql
CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  telefono VARCHAR(20) NOT NULL,
  direccion VARCHAR(255) NOT NULL,
  pedido TEXT NOT NULL,
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 🎨 Animaciones

### Cliente al enviar
- ✅ Spinner giratorio mientras se envía
- ✅ Botón deshabilitado para evitar envíos duplicados
- ✅ Validación de campos vacíos

### Página de confirmación
- ✅ Check animado (bouncing)
- ✅ Título y mensaje con fade-in
- ✅ Botón para hacer otro pedido

## 🔒 Seguridad

✅ Usar credenciales fuertes en admin.php  
✅ Los datos se guardan en una BD protegida  
✅ Las sesiones se destruyen al cerrar  
✅ Validación de campos requeridos  
✅ Protección XSS con htmlspecialchars()  
✅ Prepared statements para prevenir SQL injection

## 📞 Soporte

Si tienes problemas:
1. Verifica que los campos requeridos estén completos
2. Confirma la conexión a la base de datos
3. Revisa que la tabla `pedidos` exista en tu BD

---

**Versión:** 2.0  
**Última actualización:** Febrero 2026  
**Estado:** ✅ Listo para producción
