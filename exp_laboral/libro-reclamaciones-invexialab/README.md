# Libro de Reclamaciones Virtual e Inteligente 🇵🇪

Un aplicativo web moderno, interactivo y sumamente estético diseñado en cumplimiento estricto con las normativas del **Reglamento del Libro de Reclamaciones del Perú (D.S. N° 011-2011-PCM)** y regulaciones de **INDECOPI**.

Este proyecto es 100% estático (HTML5, CSS3, JS nativo), lo que significa que no requiere servidores web complejos ni base de datos de pago. Utiliza una arquitectura moderna conectada de forma directa y gratuita a **Google Sheets** mediante Google Apps Script.

---

## ✨ Características Destacadas

*   **Diseño Premium y Responsivo:** Estética corporativa de vanguardia con paleta de colores HSL, efectos de cristal translúcido (*glassmorphism*), transiciones fluidas y soporte completo de **Modo Oscuro / Modo Claro** con persistencia local.
*   **Asistente Dinámico en Pasos (Wizard):** Formulario segmentado en 4 secciones intuitivas para evitar abrumar al consumidor.
*   **Validación de Datos en Tiempo Real:** 
    *   Filtrado de entradas (bloqueo automático de letras en campos de número).
    *   Validación estricta de formatos: DNI (8 dígitos), C.E. (9 caracteres), RUC (11 dígitos, inicia con 10, 15, 17 o 20) y Correo Electrónico.
*   **Sección Condicional de Menor de Edad:** Panel dinámico que se despliega si el reclamante es menor de edad, exigiendo y validando los campos del Padre, Madre o Apoderado legal.
*   **Generador de PDF / Impresión Nativo (Cero JS):** Estilos avanzados de impresión (`@media print`) que ocultan la interfaz de usuario interactiva y formatean el reclamo en una **Hoja de Reclamación oficial en tamaño A4** lista para descargar como PDF.
*   **Integración Segura con Google Sheets:** API Serverless que registra cada reclamo en tiempo real en una hoja de cálculo.
*   **Confirmación Automatizada por Correo:** Envía un correo electrónico estilizado en HTML con toda la información formal y el código de seguimiento único (`REC-2026-XXXX`) de forma automatizada al cliente.

---

## 📂 Estructura del Proyecto

```text
libro-reclamaciones/
├── index.html            # Formulario interactivo del Libro de Reclamaciones
├── style.css             # Estilos del sitio web (interfaz, temas y hoja de impresión)
├── app.js                # Lógica del cliente, validaciones y conectividad API
├── google-apps-script.js # Código listo para Apps Script en Google Sheets
└── README.md             # Documentación del proyecto (este archivo)
```

---

## 🚀 Guía de Configuración e Implementación

### 1. Adaptar los Datos de tu Empresa
Abre el archivo `index.html` y dirígete a la sección en la cabecera (aproximadamente en la línea 38). Modifica los datos de los siguientes campos para que coincidan con la identidad de tu empresa:
```html
<div class="company-details-card">
  <div>
    <strong>RAZÓN SOCIAL</strong>
    <span id="comp-name">TU RAZÓN SOCIAL S.A.C.</span>
  </div>
  <div>
    <strong>RUC</strong>
    <span id="comp-ruc">20XXXXXXXXX</span>
  </div>
  <div>
    <strong>DIRECCIÓN FISCAL</strong>
    <span id="comp-address">Tu Dirección Fiscal, Distrito, Provincia, Departamento</span>
  </div>
</div>
```

---

### 2. Implementar la Integración con Google Sheets

Sigue estos pasos sencillos para conectar tu Libro de Reclamaciones con tu cuenta de Google Drive:

1.  **Crear la Hoja de Cálculo:**
    *   Ingresa a tu cuenta de Google Drive y crea una nueva **Hoja de Cálculo de Google**.
    *   Dale un nombre descriptivo (ej: *Base de Datos - Libro de Reclamaciones*).
2.  **Abrir el Editor de Apps Script:**
    *   En el menú superior de la hoja de cálculo, haz clic en **Extensiones** > **Apps Script**.
3.  **Insertar el Código:**
    *   Borra todo el código que aparece por defecto en el archivo `Código.gs`.
    *   Abre el archivo **`google-apps-script.js`** de este proyecto, copia todo su contenido y pégalo en el editor de Apps Script.
    *   Guarda el proyecto haciendo clic en el ícono de disquete (o presiona `Ctrl+S`).
4.  **Desplegar como Aplicación Web:**
    *   En la esquina superior derecha, haz clic en el botón azul **Implementar** > **Nueva implementación**.
    *   Haz clic en el ícono de engranaje (Seleccionar tipo) y elige **Aplicación Web**.
    *   Configura los campos:
        *   **Descripción:** `API Libro de Reclamaciones`
        *   **Ejecutar como:** `Yo (tu.correo@gmail.com)`
        *   **Quién tiene acceso:** `Cualquier persona` *(¡Importante! Esto es necesario para que el formulario web pueda enviar los datos).*
    *   Haz clic en **Implementar**.
5.  **Otorgar Permisos:**
    *   Google te solicitará autorizar accesos para que el script pueda escribir en la hoja y enviar correos electrónicos en tu nombre. Haz clic en **Autorizar acceso**, elige tu cuenta y concede los permisos necesarios.
6.  **Copiar la URL Web:**
    *   Una vez terminada la implementación, Google te proveerá una **URL de la aplicación web** (un enlace que termina en `/exec`). Copia esta dirección completa.
7.  **Vincular en el código:**
    *   Abre el archivo **`app.js`** de tu proyecto.
    *   En la línea 8, busca la constante `GOOGLE_SCRIPT_URL` y pega la URL entre las comillas:
        ```javascript
        const GOOGLE_SCRIPT_URL = "https://script.google.com/macros/s/TU_CODIGO_AQUI/exec";
        ```
    *   Guarda el archivo. ¡Listo! La integración está completada al 100%.

---

## 💻 Ejecución y Pruebas Locales

Para probar el funcionamiento de tu Libro de Reclamaciones:
1.  Haz doble clic en `index.html` o arrástralo directamente a una pestaña de tu navegador web.
2.  Llena campos aleatorios en el formulario y comprueba las validaciones condicionales (ejemplo: marca la casilla *"¿Es menor de edad?"* y observa cómo exige e inspecciona los datos del apoderado).
3.  En el Paso 4, acepta la política y envía el formulario.
4.  Comprobarás que:
    *   Se genera de inmediato una ventana de confirmación indicando el número correlativo único.
    *   Al hacer clic en **"Imprimir / Guardar PDF"**, el navegador abre el menú de impresión mostrando una maquetación impecable y sumamente profesional de la Hoja de Reclamación.
    *   Si vinculaste la URL de Google Sheets, los datos se registrarán en tu hoja y recibirás al instante un hermoso correo electrónico HTML de confirmación en el buzón que ingresaste.

---

## 🛠️ Tecnologías Utilizadas

*   **HTML5:** Estructura semántica avanzada, accesible y SEO-friendly.
*   **CSS3 (Vanilla):** Diseño adaptativo (*responsive*), variables nativas de CSS, temas claro/oscuro integrados y estilos específicos de impresión.
*   **JavaScript (ES6):** Lógica nativa de cliente, validadores Regex personalizados, generador numérico e integración de API asíncrona mediante `fetch()`.
*   **FontAwesome (CDN):** Paquete tipográfico de íconos interactivos de última generación.
*   **Google Fonts ('Outfit'):** Tipografía moderna y de alta legibilidad corporativa.

---

## 📜 Licencia y Uso
Este proyecto es libre para su uso y personalización comercial o académica. Asegúrate de validar los datos fiscales de tu empresa ante INDECOPI para garantizar que la información impresa se adapte correctamente a tus canales de atención físicos u online.
