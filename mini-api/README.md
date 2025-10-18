
## Mini Api con PHP PDO Y SQLITE

## RECOMENDACION -> PARA WINDOWS TRABAJAR CON TERMINAL CMD O POWERSHELL

 **Ubica los archivos en tu servidor local**

 Debes clonar el repositorio en C:\xampp\htdocs\api-ciomprix

**PHP INSTALADO**

verifica que tengas php instalado
- ingresas a la terminal ingresas el comando php -v 

Nos aseguramos de tener la extension de pdo_sqlite habilitada

opcion1 - ingresas a la terminal y corres el comando php -m | find "sqlite"

opcion2 - llamas el archivo info.php http://localhost/info.php y validas que se encuentre sqlite


3. **Creamos la base de datos**
   - Ejecuta el script desde la terminal:
    
     php init_db.php
    

4. **Inicia el servidor**
   - Si usas XAMPP,solamente activa Apache.

   - O con el servidor embebido de PHP:
   levantas el servidor por medio del comando 
     php -S localhost:8000
     

5. **Prueba la API en el navegador o Postman**
   - Traer todos los datos:
    
     http://localhost:8000/api.php
    
   - Filtrar por categoría:
   
     http://localhost:8000/api.php?category=grano
    
   - Límite de resultados:
   
    http://localhost:8000/api.php?limit=3

    postmant link api-ciomprix -> https://winter-water-588942.postman.co/workspace/Personal-Workspace~e1bdd94c-017b-4e1b-83e2-266202173315/collection/23225613-0df28013-79ff-472a-8e41-cbf72fd65043?action=share&creator=23225613 
