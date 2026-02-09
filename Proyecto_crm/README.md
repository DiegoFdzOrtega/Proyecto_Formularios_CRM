# 📊 CRM - Sistema de Gestión de Contactos

Este es un proyecto de CRM (Customer Relationship Management) ligero desarrollado como parte de mi formación en **DAM (Desarrollo de Aplicaciones Multiplataforma)**. La aplicación permite gestionar clientes, realizar seguimientos de estados y visualizar métricas clave en tiempo real.

## 🚀 Características

- **Gestión CRUD**: Alta y eliminación de contactos de forma dinámica.
- **Persistencia Local**: Uso de `LocalStorage` para que los datos no se borren al recargar la página.
- **Modo Oscuro/Claro**: Interfaz adaptable para mejorar la experiencia de usuario (UX).
- **Filtrado en Tiempo Real**: Buscador inteligente para localizar contactos por nombre, empresa o email.
- **Dashboard de Estadísticas**: Contadores automáticos segmentados por estado (Leads, En Proceso, Clientes).
- **Diseño Responsive**: Adaptado para su uso en diferentes tamaños de pantalla.

## 🛠️ Tecnologías Utilizadas

- **HTML5**: Estructura semántica del sistema.
- **CSS3**: Diseño moderno con uso de variables para el cambio de temas.
- **JavaScript (Vanilla)**: Lógica de negocio, manipulación del DOM y persistencia de datos.

## 📂 Estructura del Proyecto

```text
├── index.html   # Estructura principal y formularios
├── style.css    # Estilos, temas (dark/light) y componentes
└── script.js    # Lógica, gestión de eventos y almacenamiento