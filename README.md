# Gestor de Tareas - Prueba Técnica 
Este proyecto fue desarrollado como parte de una prueba técnica. El objetivo es diseñar una base de datos para almacenar información sobre usuarios, proyectos, tareas y tarifas, donde un usuario puede pertenecer a múltiples proyectos y fijar una tarifa diferente para cada uno, y registrar múltiples tareas en los proyectos.

## Tecnologías utilizadas 
- Symfony (framework principal)
- Doctrine ORM (modelado y persistencia de datos)
- Twig + Bootstrap (frontend y estilos)
- MySQL (base de datos relacional)

## Estructura del proyecto
- `src/` → Código fuente (controladores, entidades, servicios)
- `templates/` → Vistas en Twig
- `public/` → Punto de entrada de la aplicación
- `config/` → Configuración de Symfony y bundles

## Cómo ejecutar el proyecto 
1.  Clonar el repositorio:  git clone https://github.com/JudVargas/tasks-webapp.git
2.  cd tasks-webapp
3.  Instalar dependencias: composer install
4.  Configurar la base de datos en .env
5.  Ejecutar migraciones: php bin/console doctrine:migrations:migrate
6.  Levantar servidor: symfony serve

 
