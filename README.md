# 🚀 Portfolio Personal — Laravel 13

Portfolio personal con panel de administración completo, generación automática de CV en PDF y formulario de contacto.

---

## 🛠️ Tecnologías

- **PHP 8.3**
- **Laravel 13**
- **MySQL**
- **Tailwind CSS**
- **Alpine.js**
- **DomPDF** — generación de CV en PDF
- **Laravel Breeze** — autenticación

---

## ⚙️ Instalación Local

### Requisitos previos
- PHP 8.1 o superior
- Composer
- Node.js y npm
- MySQL
- Git

### Pasos

**1. Clonar el repositorio**
```bash
git clone https://github.com/TU_USUARIO/portfolio.git
cd portfolio
```

**2. Instalar dependencias PHP**
```bash
composer install
```

**3. Instalar dependencias JavaScript**
```bash
npm install
```

**4. Configurar el entorno**
```bash
cp .env.example .env
php artisan key:generate
```

**5. Configurar la base de datos**

Edita el archivo `.env` con tus credenciales:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio
DB_USERNAME=root
DB_PASSWORD=
```

**6. Ejecutar migraciones y seeders**
```bash
php artisan migrate
php artisan db:seed
```

**7. Crear enlace de almacenamiento**
```bash
php artisan storage:link
```

**8. Compilar assets**
```bash
npm run dev
```

**9. Iniciar el servidor**
```bash
php artisan serve
```

Abre `http://127.0.0.1:8000` en tu navegador.

---

## 🔐 Acceso al Panel Admin

```
URL:      http://127.0.0.1:8000/admin/profile/1/edit
Email:    admin@portfolio.com
Password: password123
```

> ⚠️ Cambia las credenciales por defecto antes de subir a producción.

---

## 📄 Funcionalidades

- ✅ Portfolio público con diseño dark mode
- ✅ Panel de administración estilo Notion/Linear
- ✅ Gestión de perfil, experiencia, educación, habilidades, proyectos y certificaciones
- ✅ Formulario de contacto con bandeja de mensajes en el admin
- ✅ Redes sociales (GitHub, LinkedIn, Facebook, Instagram, WhatsApp)
- ✅ Generación automática de CV en PDF
- ✅ Botón flotante de WhatsApp
- ✅ Scroll spy en navbar
- ✅ Subida de imágenes y archivos

---

## 📁 Estructura relevante

```
app/
├── Http/Controllers/
│   ├── Admin/          → Controladores del panel admin
│   └── PortfolioController.php
├── Models/             → Profile, Experience, Education, Skill, Project, Certification, Contact
database/
├── migrations/         → Estructura de la base de datos
resources/
├── views/
│   ├── admin/          → Vistas del panel admin
│   ├── pdf/            → Plantilla del CV en PDF
│   └── portfolio/      → Vista pública del portfolio
routes/
└── web.php             → Todas las rutas
```

---

## 🚀 Deploy

Próximamente — instrucciones para Railway y Render.

---

## 📝 Licencia

Uso personal. Todos los derechos reservados.
