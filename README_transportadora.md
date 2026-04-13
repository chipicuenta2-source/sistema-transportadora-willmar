# 🚚 WillMar — Sistema de Gestión de Transportadora

Sistema web para la gestión integral de una empresa de transporte de encomiendas. Permite registrar y dar seguimiento a envíos entre sucursales, gestionar manifiestos de carga, administrar conductores y vehículos, y generar reportes detallados en PDF.

---

## ✨ Características principales

- **Gestión de encomiendas** — Registro completo con número de guía automático, datos del remitente y destinatario, múltiples paquetes por envío, dimensiones, peso y precio.
- **Seguimiento en tiempo real** — Estados: Registrada → En Camino → En Destino → Entregada, con historial de seguimiento por encomienda.
- **Manifiestos de carga** — Agrupación de encomiendas por viaje, asignación de conductor y vehículo, cálculo automático del precio total.
- **Gestión de sucursales** — Múltiples sucursales con usuarios asignados, estadísticas por sucursal.
- **Conductores y vehículos** — Administración con estados y asignación a manifiestos.
- **Reportes exportables en PDF** — Reporte de encomiendas, reporte de manifiestos, reporte de caja, comprobante de entrega.
- **Panel de estadísticas** — Dashboard con gráficos de encomiendas por período y por tipo.
- **Control de acceso por roles** — Administrador, Operador y Bodeguero con permisos diferenciados.

---

## 🛠️ Stack tecnológico

| Tecnología | Uso |
|---|---|
| **Laravel 10** | Framework principal (PHP) |
| **Filament 3** | Panel de administración |
| **MySQL** | Base de datos |
| **DomPDF / wkhtmltopdf** | Generación de PDFs |
| **Tailwind CSS** | Estilos del panel |

---

## 📋 Requisitos

- PHP >= 8.1
- Composer
- MySQL >= 5.7
- Node.js >= 16
- wkhtmltopdf (para generación de PDFs)

---

## 🚀 Instalación

### 1. Clonar el repositorio
```bash
git clone https://github.com/TU_USUARIO/sistema-transportadora-willmar.git
cd sistema-transportadora-willmar
```

### 2. Instalar dependencias PHP
```bash
composer install
```

### 3. Instalar dependencias JS
```bash
npm install && npm run build
```

### 4. Configurar el entorno
```bash
cp .env.example .env
php artisan key:generate
```

Edita el archivo `.env` con tus datos de base de datos:
```env
DB_DATABASE=transportadora_willmar
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

### 5. Crear la base de datos e importar
```bash
# Crea la base de datos en MySQL, luego importa el archivo SQL:
mysql -u root -p transportadora_willmar < transpor_transportadora_willmar.sql
```

O ejecutar las migraciones desde cero:
```bash
php artisan migrate --seed
```

### 6. Iniciar el servidor
```bash
php artisan serve
```

Accede en: `http://localhost:8000`

---

## 🗂️ Estructura del proyecto

```
app/
├── Filament/
│   ├── Pages/          # Dashboard, reportes, seguimiento, estadísticas
│   └── Resources/      # CRUD de encomiendas, manifiestos, sucursales, etc.
├── Models/             # Encomienda, Manifiesto, Sucursal, Conductor, Vehiculo...
├── Enums/              # Estados de encomiendas, manifiestos, conductores
├── Policies/           # Control de acceso por recurso
resources/
└── views/
    ├── filament/       # Vistas del panel admin
    └── reportes/       # Plantillas PDF
```

---

## 👥 Roles del sistema

| Rol | Acceso |
|---|---|
| **Administrador** | Acceso total: usuarios, sucursales, reportes, configuración |
| **Operador** | Registro y gestión de encomiendas y manifiestos |
| **Bodeguero** | Vista limitada, solo operaciones de almacén |

---

## 📊 Módulos del sistema

### Encomiendas
- Registro con número de guía auto-generado (`G-00000001`)
- Múltiples paquetes por encomienda con cálculo automático de totales
- Control de pago: monto pagado, descuentos, saldo pendiente
- Seguimiento del estado en cada etapa del envío

### Manifiestos
- Agrupación de encomiendas en un viaje
- Asignación de conductor y vehículo
- Código auto-generado (`M-00000001`)
- Precio total calculado automáticamente

### Reportes
- **Reporte de encomiendas**: filtros por fecha, sucursal y estado de pago, exportable a PDF
- **Reporte de manifiestos**: resumen de viajes y cargas
- **Reporte de caja**: ingresos por período
- **Comprobante de entrega**: documento para el destinatario

---

## 📸 Capturas de pantalla

> *Próximamente*

---

## 📄 Licencia

Este proyecto fue desarrollado como proyecto personal. Uso libre para fines educativos.

---

## 👤 Autor

Desarrollado por **[Tu Nombre]**
- GitHub: [@tu_usuario](https://github.com/tu_usuario)
- LinkedIn: [tu-perfil](https://linkedin.com/in/tu-perfil)
