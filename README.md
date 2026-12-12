# 📘 Plantilla de Documentación Técnica (README.md)
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue  
> **Instrucciones:** Sustituye los textos entre corchetes `[COMPLETAR AQUÍ]` con la información específica de tu sitio web.

---

## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:** `[TencoRyL]`
* **Institución:** `[Centro de Bachillerato Tecnologico Industrial y de Servicios No.49]`
* **Equipo de Desarrollo / Autores:**
  * `[Regina Garcia Orozco - Rol: Líder de Proyecto / Backend]`
  * `[Daila Yanetzi Rojas Diaz  - Rol: Frontend / UI Designer]`
* **Grupo y Turno:** `[5 semestre E]`
* **Profesor(a):** `[Dunia Luna Martinez]`
* **Enlace al Repositorio en GitHub:** `[https://github.com/yanetzirojas/TecnoRyL.git]`
* **Enlace al Sitio Web Publicado:** `[https://bullying.great-site.net/?i=1]`

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
`[Este proyecto consiste en una pagina web dedicada a la prevencion del bullying dentro de las escuelas. Su principal objetivo es informar a los estudiantes sobre que es el acoso escolar, cuales son sus consecuencias y como pueden identificarlo. Tambien busca fomentar el respeto, la igualdad y una buena convivencia entre compañeros. Mediante esta pagina, los usuarios pueden encontrar informaci0n y recomendaciones para saber como actuar ante una situacion de bullying. De esta manera, se pretende crear conciencia y ayudar a prevenir este problema en el entorno escolar]`

### 2.2 Problema que resuelve
* `[Ayuda a identificar las diferentes formas de bullying, como el fisico, verbal y psicologico]`
* `[Proporciona informacion y recomendaciones para prevenir el acoso escolar.]`

### 2.3 Público Objetivo
1. **Estudiantes de 12 a 18 años:**Para conocer el problema y aprender a prevenirlo. .
2. **Docentes y Orientadores:**Para obtener informacion que ayude a identificar y atender situaciones de acoso escolar ,Para conocer las señales del bullying y apoyar a sus hijos.

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

|   Capa / Herramienta     | Tecnología / Programa | Versión Recomendada | Función en el Proyecto |
| :--- | :--- | :--- | :--- |
| **Frontend**|CSS3        |Actual               |Dar diseño,colores y estilo a la pagina|
| **Backend**              |PHP                  |8.x     |Procesar información y conectar las funciones del sito web|
| **Base de Datos**        |JavaScript           |ES6            |Agregar funciones interactivas y validaciones|
| **Servidor Local**       |MySQL                |8x                   |Almacenar la información y los mensajes de los usarios|
| **Hosting Remoto**       |XAMPP                |Actual               |Ejecutar la pagina en la computadora|
| **Gestión BD Remota**    |Infinityfree         |Actual               |Publicar la pagina en internet|
| **Transferencia FTP**    |phpMyAdmin           |Actual               |Administrar la base de datos en el hosting|
| **Control de Versiones** |Git Y GitHub         |Actual               | Guardar y actualizar los cambios del proyecto.|
| **Editor de Código** |Visual Studio Code     |Actual             |Escribir y modificar los codigos|
---

## 📂 4. Estructura de Directorios del Proyecto

```text
mi_proyecto_web/
├── css/
│   └── estilos.css           # Estilos visuales y diseño responsivo
├── js/
│   └── validaciones.js       # Validaciones JavaScript en navegador
├── img/                      # Recursos gráficos optimizados (WebP / JPG)
│   ├── logo.png
│   └── banner.webp
├── db.php                    # Conexión PDO segura a la base de datos MySQL
├── contacto.php              # Formulario y procesador POST de datos
├── index.php                 # Página de inicio / Pantalla principal
├── schema.sql                # Script de creación de tablas para phpMyAdmin
└── README.md                 # Documentación técnica oficial del proyecto
```

### Descripción de Archivos Clave:
* **`index.php`**: 
* **`db.php`**: 
* **`contacto.php`**:
* **`schema.sql`**: 

---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone [https://github.com/yanetzirojas/TecnoRyL.git]
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local e importar `schema.sql`.
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'cbtis_bullying';
   $user = 'root';
   $password = '';
   ```
5. **Prueba en Navegador:** Abrir `https://bullying.great-site.net/?i`

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar script SQL de la tabla.
2. **Actualizar `db.php` para Producción:**
   ```php
   $host     = "sqlXXX.infinityfree.com";
   $dbname   = "epiz_XXXX_web";
   $user     = "epiz_XXXX";
   $password = "CLAVE_ASIGNADA";
   ```
3. **Subir por FTP en FileZilla:**
   * Conectar con Servidor FTP (`ftpupload.net`), Usuario (`epiz_XXXX`), Puerto 21.
   * Transferir todos los archivos locales dentro de la carpeta pública **`htdocs`**.
   * Confirmar que el archivo inicial sea `index.php`.

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla `mensajes`
|    Campo  |       Tipo     |     Llave   |           Descripción            |
| :--- | :--- | :--- | :--- |
| `id`      | `INT`          | Primary Key | Autoincremental                  |
| `mensaje` | `VARCHAR(500)` | NOT NULL    | Texto ingresado por el usuario   |
| `fecha`   | `TIMESTAMP`    | DEFAULT     | Timestamp de registro automático |

### 7.2 Medidas de Seguridad
1. **Consultas Preparadas PDO:** Evitan la manipulación directa de sentencias SQL en PHP.
2. **Sanitización XSS:** Aplicación de `htmlspecialchars()` en salidas de texto.
3. **Validación Doble Capa:** HTML5 en cliente + PHP en servidor.

---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

* **Pruebas Funcionales:** Verificación de envíos correctos y bloqueo de campos vacíos.
* **Auditoría Lighthouse:** Puntuación de rendimiento \(\ge 85\), carga \(< 3\) segundos e imágenes optimizadas en WebP.

---

## 🔄 9. Flujo de Trabajo con Git y GitHub

```bash
git status
git add .
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```

---

## 📝 10. Conclusiones
Este proyecto fue creado con la finalidad de ayudar a las personas que sufren
bullying y que  muchas veces tienen miedo de expresar lo que estan viviendo.
La pagina busca ofrecer un espacio donde puedan compartir sus experiencias, expresar sus sentimientos y recibir informacion sobre como enfrentar el acoso escolar.