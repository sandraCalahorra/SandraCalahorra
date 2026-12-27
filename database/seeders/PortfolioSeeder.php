<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'slug' => 'residencia-educativa',
                'title' => 'Plataforma de gestión de residencia educativa',
                'category' => 'Aplicación web · Gestión',
                'illustration' => 'dashboard',
                'position' => 1,
                'summary' => 'Aplicación web para la residencia del CPIFP Montearagón que reúne expedientes, habitaciones, comedor, permisos y mantenimiento, con acceso para personal, alumnado y familias.',
                'problem' => 'Sustituir documentos sueltos, anotaciones mensuales y avisos dispersos por un único lugar donde consultar y registrar el día a día de la residencia.',
                'role' => 'Diseño de la interfaz y desarrollo frontend y backend.',
                'technologies' => ['Vue 3', 'Laravel', 'Tailwind CSS', 'Element Plus', 'MySQL'],
                'url' => 'https://residencias.cpifpmontearagon.es/login',
                'url_note' => 'Acceso restringido a usuarios del centro.',
                'screenshots' => [
                    ['name' => 'Acceso', 'src' => '/images/residencia/acceso.webp', 'alt' => 'Pantalla de inicio de sesión de la plataforma'],
                    ['name' => 'Alumnado', 'src' => '/images/residencia/alumnado.webp', 'alt' => 'Listado de alumnado con buscador, filtro de menores y paginación', 'note' => 'Datos personales ficticios'],
                    ['name' => 'Expediente', 'src' => '/images/residencia/expediente.webp', 'alt' => 'Ficha de un estudiante con sus datos personales', 'note' => 'Datos personales ficticios'],
                    ['name' => 'Habitaciones', 'src' => '/images/residencia/habitaciones.webp', 'alt' => 'Tablero de revisión semanal de habitaciones con indicadores de ocupación', 'note' => 'Datos personales ficticios'],
                    ['name' => 'Comedor', 'src' => '/images/residencia/comedor.webp', 'alt' => 'Control de comedor con los totales de la semana y el tablero de registro por estudiante', 'note' => 'Datos personales ficticios'],
                    ['name' => 'Permisos', 'src' => '/images/residencia/permisos.webp', 'alt' => 'Agenda semanal de permisos con salidas y pernoctas', 'note' => 'Datos personales ficticios'],
                ],
                'sections' => [
                    ['El reto', 'La información de la residencia estaba repartida entre documentos, anotaciones y comunicaciones sin estructura. La plataforma la reúne en un solo entorno y conserva un histórico de lo que se hace en cada módulo.'],
                    ['Mi participación', 'Diseño de la interfaz y desarrollo frontend y backend.'],
                    ['Qué incluye', 'El expediente del alumnado es el punto de partida; los demás módulos cubren la actividad diaria.', [
                        ['Expedientes', 'Datos personales y académicos, contactos, informe médico en PDF, autorizaciones según la edad y control de pagos.'],
                        ['Habitaciones', 'Ocupación, revisión semanal, inventarios de entrada y salida, y seguimiento de desperfectos.'],
                        ['Comedor', 'Menú semanal, solicitudes por día y servicio, control de asistencia y ficha de alergias e intolerancias.'],
                        ['Permisos y noches', 'Agenda de salidas y pernoctas, con un control semanal de asistencia nocturna.'],
                        ['Mantenimiento', 'Un único listado para las averías y los desperfectos comunicados desde las habitaciones.'],
                        ['Usuarios y soporte', 'Cuentas por rol, vínculo entre familiares y alumnado, incidencias de soporte y manuales integrados.'],
                    ]],
                    ['En el día a día', 'Habitaciones y comedor se trabajan desde tableros semanales: se ve el estado de toda la residencia y se actualiza cada celda sin abrir otra pantalla. En el móvil, varias tablas pasan a tarjetas.'],
                    ['Módulos conectados', 'Si hay una salida nocturna registrada, el control de noches muestra la hora prevista y bloquea el marcado manual. En comedor, lo solicitado y la asistencia real se guardan por separado.'],
                    ['Roles y avisos', 'Cada perfil ve los módulos y las acciones que le corresponden. Los avisos llegan por correo, en la campana de notificaciones o como anuncios dentro de la aplicación.'],
                ],
            ],
            [
                'slug' => 'web-corporativa',
                'title' => 'Rediseño y modernización de web corporativa',
                'category' => 'Web corporativa · Rediseño',
                'illustration' => 'website',
                'position' => 2,
                'summary' => 'Web de Sysecomputer, empresa de ciberseguridad, desarrollada con Vue, Laravel y Tailwind CSS a partir de una propuesta visual.',
                'problem' => 'Convertir una propuesta visual en una web real, con código organizado, componentes propios y herramientas que funcionan.',
                'role' => 'Recreación de la propuesta y desarrollo con Vue, Laravel y Tailwind CSS.',
                'technologies' => ['Vue 3', 'Laravel', 'Tailwind CSS'],
                'url' => 'https://sysecomputer.es/',
                'screenshots' => [
                    ['name' => 'Inicio', 'src' => '/images/sysecomputer/inicio.webp', 'alt' => 'Portada de Sysecomputer con el mensaje principal y el acceso al autodiagnóstico'],
                    ['name' => 'Soluciones', 'src' => '/images/sysecomputer/soluciones.webp', 'alt' => 'Catálogo de servicios de ciberseguridad en tarjetas'],
                    ['name' => 'Sophos', 'src' => '/images/sysecomputer/sophos.webp', 'alt' => 'Sección sobre la protección gestionada con Sophos'],
                    ['name' => 'Formación', 'src' => '/images/sysecomputer/formacion.webp', 'alt' => 'Sección de formación con un ejemplo de correo fraudulento simulado'],
                    ['name' => 'Autodiagnóstico', 'src' => '/images/sysecomputer/autodiagnostico.webp', 'alt' => 'Cuestionario de medidas de seguridad con el nivel de riesgo estimado'],
                    ['name' => 'Presupuesto', 'src' => '/images/sysecomputer/presupuesto.webp', 'alt' => 'Comparativa de los tres planes de protección'],
                    ['name' => 'Proceso', 'src' => '/images/sysecomputer/proceso.webp', 'alt' => 'Los cinco pasos del método de trabajo'],
                ],
                'sections' => [
                    ['El punto de partida', 'Me enviaron una propuesta visual de la web. Servía para ver la idea, pero había que convertirla en un proyecto que se pudiera publicar y mantener.'],
                    ['Mi participación', 'Recrear la propuesta desde el código, con Vue en la interfaz, Laravel como base y Tailwind CSS para los estilos.'],
                    ['Qué incluye', 'Una sola página que lleva de los servicios al contacto, con varias partes interactivas.', [
                        ['Autodiagnóstico', 'Once medidas de seguridad que se marcan y calculan un nivel de riesgo orientativo.'],
                        ['Simulador de presupuesto', 'Tres planes y una estimación mensual según equipos, sedes y buzones de correo.'],
                        ['Rutas según la situación', 'Pasos distintos para quien quiere prevenir, tiene un incidente o necesita cumplir la normativa.'],
                        ['Servicios y Sophos', 'Catálogo de seis soluciones y una sección propia para la protección gestionada.'],
                        ['Formación', 'Ejemplo de correo fraudulento con las señales que ayudan a detectarlo.'],
                        ['Contacto y dudas', 'Formulario de contacto, preguntas frecuentes y páginas legales.'],
                    ]],
                ],
            ],
            [
                'slug' => 'plataforma-kit-digital',
                'title' => 'Plataforma interna de gestión de Kit Digital',
                'category' => 'Aplicación interna · Gestión',
                'illustration' => 'dashboard',
                'position' => 3,
                'summary' => 'Plataforma interna de empresa para gestionar proyectos de Kit Digital de principio a fin. Participé sobre todo en su fase inicial.',
                'problem' => 'Reunir en un mismo sitio los clientes, los proyectos y los trámites de Kit Digital, y automatizar las tareas administrativas que se repiten.',
                'role' => 'Perfil transversal en la fase inicial: frontend, backend y diseño de la interfaz.',
                'technologies' => ['Vue 3', 'Laravel', 'Tailwind CSS'],
                'url_note' => 'Proyecto interno: solo se muestra la pantalla de acceso.',
                'screenshots' => [
                    ['name' => 'Acceso', 'src' => '/images/ekd/acceso.webp', 'alt' => 'Pantalla de inicio de sesión de la plataforma interna'],
                ],
                'sections' => [
                    ['El reto', 'Seguir el ciclo completo de cada proyecto desde una sola herramienta, con muchos datos y muchas gestiones administrativas detrás.'],
                    ['Mi participación', 'No me ocupé de un único módulo: en la primera etapa trabajé en partes muy distintas de la plataforma, según lo que hacía falta. Desarrollé funcionalidades de frontend y backend, di forma a la estructura visual y mejoré la experiencia de uso.'],
                    ['Qué incluye', 'La plataforma cubre la gestión de los proyectos y el trabajo administrativo que los acompaña.', [
                        ['Proyectos', 'Control del ciclo completo de cada proyecto de Kit Digital.'],
                        ['Clientes', 'Gestión de los clientes y de su información.'],
                        ['Automatización', 'Procesos administrativos que dejan de hacerse a mano.'],
                        ['Datos masivos', 'Tratamiento de grandes volúmenes de información.'],
                        ['Correos', 'Envío automatizado de comunicaciones.'],
                        ['Interfaz', 'Estructura visual pensada para facilitar el uso diario.'],
                    ]],
                ],
            ],
        ];

        Project::whereNotIn('slug', array_column($projects, 'slug'))->delete();

        foreach ($projects as $project) {
            Project::updateOrCreate(['slug' => $project['slug']], $project);
        }
    }
}
