Galería de imágnes para las reseñas

IA para descifrar la raza del perro

E-Commerce de objetos caninos con carrito y pasarela de pago

Aceptar reservas de hospedaje canino, el administrador debe confirmar la reserva.

Gestión de notificaciones para el tema de pagos(facturas) y reservas(recordatorios).

Panel de administrador para gestionar las reservas, productos, y reseñas.

TEST

Base de datos:
    - PRODUCTOS
        - id
        - nombre
        - imagen
        - descripcion
        - stock
        - precio
    
    - RESEÑA:
        - id
        - fk_usuario
        - imagen
        - descripcion
        - valoración [1-5]
        - estado

    - LOGS  
        - id
        - contenido
        - timestamp
        - where

    - RESERVA
        - id
        - nombre_persona
        - num_telefono (sin prefijo)
        - nombre_animal
        - raza_animal
        - fecha_inicio
        - fecha_fin


./vendor/bin/sail artisan make:controller ProductoController --resource
./vendor/bin/sail artisan make:controller ResenaController --resource
./vendor/bin/sail artisan make:controller ReservaController --resource
./vendor/bin/sail artisan make:controller LogController --resource


Configuracion de FILAMENT:
/pet-hotel/app/Providers/Filament/AdminPanelProvider.php


API Google Maps Platform -> AIzaSyCxHg5e2cshGgsUuw0Ea5yK73exkgWF7E4
Place ID -> ChIJNzs7RIUHnhIRJ0xUq0tjqus

Actualizar Google Reviews:
./vendor/bin/sail artisan google:actualizar-reviews


TODO List

UTILIZAR SUPERVISOR EN PRODUCCION PARA EL WORKER
CAMBIAR RUTAS
revisar rutas del .env al pasar a producción.

DOMPDF


Revisar imagenes de las mascotas, no se introducen bién en la base de datos.

htop ==> admin de tareas del server

Revisar imagenes de las mascotas, no se introducen bién en la base de datos.
TODO:
Implementar cambios Rocío
Revisar Stripe y envio de correos post selección metodo pago.

-- 21/05 --
  

  favicon

    jpeg :check:
    jpg :check:
    png :check: 
    


TODO

eliminar metodo de pago con tarjeta (eliminar opción del desplegable)
captcha anti bots para el formulario de contacto y añadir mail
