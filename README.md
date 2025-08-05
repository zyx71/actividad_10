# CRUD de Superhéroes

Este proyecto es un sistema CRUD para gestionar superhéroes. Se pueden agregar, editar, eliminar y restaurar registros.

## Funcionalidades principales

- **Carga de fotos locales:**  
  Las imágenes de los superhéroes se suben y almacenan en la carpeta local `public/images/superheroes/` y se guarda la ruta relativa en la base de datos.

- **Borrado lógico (Soft Delete):**  
  Al eliminar un superhéroe, este no se borra físicamente de la base de datos, sino que se marca como eliminado para poder restaurarlo después si es necesario.

- **Visualización diferenciada:**  
  - En la vista principal (`/superheroes`) solo se muestran los superhéroes activos.  
  - Existe una vista para ver y restaurar superhéroes eliminados.

## Instalación y uso

1. Clonar el repositorio:

```bash
git clone https://github.com/tuUsuario/actividad_10.git
