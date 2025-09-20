## Proyecto de Reportes y Buscadores con CodeIgniter 4
Este proyecto es una aplicación web desarrollada con el framework CodeIgniter 4 que permite generar reportes en formato PDF y realizar búsquedas de superhéroes de forma asincrónica.

## Instalación y Configuración
Para ejecutar este proyecto, necesitas tener un entorno PHP y una base de datos MySQL configurados.

1. Clonar el repositorio: Si el proyecto está en un repositorio, clónalo en tu máquina.

2. Instalar dependencias: Asegúrate de tener Composer instalado y ejecuta el siguiente comando en la raíz del proyecto para instalar las librerías necesarias, incluyendo spipu/html2pdf para la generación de PDFs.
```
composer install
```
3. Configurar la base de datos:

* Crea una base de datos llamada superhero.

* Importa los archivos SQL proporcionados (01_reference_data.sql, 02_hero_attribute.sql, 03_hero_power.sql) en el orden correcto.

* Copia el archivo env a .env y configura las credenciales de tu base de datos y la baseURL de tu proyecto.

* Por ejemplo: database.default.username = 'root', database.default.password = ''.

4. Configurar el servidor web: Configura tu servidor web (como Apache o Nginx) para que apunte a la carpeta public de este proyecto.

## Funcionalidades del Proyecto
La aplicación consta de varios reportes y un buscador, accesibles a través de diferentes URLs.

Reporte 01: Reporte Estático
Descripción: Un reporte simple y estático en PDF.

URL: http://superhero.test/reportes/r1

Reporte 02: Reporte con Datos de Ejemplo
Descripción: Un reporte en PDF que utiliza datos de un arreglo en el controlador para generar una tabla.

URL: http://superhero.test/reportes/r2

Reporte 03: Reporte de Superhéroes
Descripción: Un reporte en formato PDF que lista los superhéroes, su nombre completo, editorial y alineamiento. Los datos se obtienen directamente de la base de datos.

URL: http://superhero.test/reportes/r3

Reporte 04: Filtro de Héroes por Editorial
Descripción: Permite al usuario seleccionar una editorial de un menú desplegable y generar un reporte en PDF con todos los superhéroes de esa editorial.

URL del formulario: http://superhero.test/reportes/r4

Reporte 05: Buscador de Superhéroes Asincrónico
Descripción: Un buscador dinámico que, a partir del tercer carácter ingresado, busca superhéroes en la base de datos sin recargar la página (usando AJAX). Los resultados se muestran en una tabla. Cada resultado tiene un botón para generar un PDF con los IDs de los poderes del héroe seleccionado.

URL del buscador: http://superhero.test/reportes/r5

Requisitos del buscador:

La búsqueda inicia a partir del tercer carácter.

La búsqueda es asincrónica.

Muestra el nombre, nombre completo y editorial de los héroes encontrados.

Cada héroe tiene un botón para generar un PDF con sus poderes.

Estructura de la Base de Datos
Las tablas principales que se utilizan en los reportes y buscadores son:

superhero: Almacena la información principal de cada superhéroe (nombre, nombre completo, alineamiento, etc.).

hero_power: Tabla puente que relaciona a los superhéroes con sus poderes.

publisher: Contiene el nombre de las editoriales.

alignment: Contiene el tipo de alineamiento (bueno, malo, neutral).

Nota: El reporte de poderes solo muestra los IDs, ya que los archivos SQL provistos no incluyen la tabla superpower con los nombres de los poderes.