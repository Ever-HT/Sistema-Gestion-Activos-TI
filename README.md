#  Sistema de Gestión de Activos TI

Plataforma web desarrollada para el control, mantenimiento y seguimiento del ciclo de vida de equipos informáticos de oficina (computadoras, routers, monitores, teclados y periféricos). 

##  Metodología de Trabajo
El ciclo de desarrollo de este software fue gestionado e implementado bajo el marco de trabajo ágil **Scrum**, permitiendo un enfoque iterativo, entregas modulares de cada funcionalidad y alta adaptabilidad a los requerimientos.

##  Tecnologías Utilizadas
* **Backend:** PHP
* **Base de Datos:** MySQL 
* **Frontend:** HTML5, CSS3, JavaScript
* **Entorno de pruebas:** XAMPP local

##  Instrucciones para Pruebas Locales
Para visualizar y probar este sistema en tu entorno local:

1. Clona este repositorio dentro de la carpeta `htdocs` de tu servidor XAMPP.
2. Inicia los servicios de **Apache** y **MySQL** en el panel de control.
3. Ingresa a phpMyAdmin y crea una base de datos nueva.
4. Importa el archivo `.sql` que se encuentra dentro de la carpeta `database/` de este repositorio.
5. Verifica que las credenciales de conexión en la carpeta `config/` coincidan con tu entorno (por defecto `root` sin contraseña).
6. Accede desde tu navegador a `http://localhost/tu-carpeta-del-proyecto`.

---
*Demostración en video del sistema en funcionamiento próximamente.*
