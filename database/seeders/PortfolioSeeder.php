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
                'summary' => 'Aplicación web de gestión de estudiantes, habitaciones, expedientes, autorizaciones, comedor y usuarios con diferentes roles.',
                'problem' => 'Centralizar la gestión diaria de una residencia, desde la asignación de habitaciones hasta las autorizaciones y los permisos de cada perfil.',
                'role' => 'Diseño de la interfaz y desarrollo frontend y backend.',
                'technologies' => ['Vue 3', 'Laravel', 'Tailwind CSS', 'Element Plus', 'MySQL'],
                'sections' => [
                    ['El reto', 'Reunir estudiantes, habitaciones, expedientes, autorizaciones, comedor y usuarios en una misma plataforma, con distintos roles y permisos.'],
                    ['Mi participación', 'Diseño de la interfaz y desarrollo frontend y backend.'],
                    ['Proceso y decisiones', 'Organizar la interfaz en torno a las tareas de la residencia y a los permisos de cada perfil.'],
                ],
            ],
            [
                'slug' => 'web-corporativa',
                'title' => 'Rediseño y modernización de web corporativa',
                'category' => 'Web corporativa · Rediseño',
                'illustration' => 'website',
                'position' => 2,
                'summary' => 'Reconstrucción de una web corporativa enfocada en mejorar la mantenibilidad, la organización del código y la experiencia de usuario.',
                'problem' => 'Una web difícil de mantener y ampliar, con una experiencia de usuario mejorable.',
                'role' => 'Rediseño de la experiencia y reconstrucción del código.',
                'technologies' => [],
                'sections' => [
                    ['El reto', 'Mejorar la mantenibilidad, la organización del código y la experiencia de usuario de una web corporativa existente.'],
                    ['Mi participación', 'Rediseño de la experiencia y reconstrucción del código.'],
                    ['Proceso y decisiones', 'Revisar la estructura de las páginas y reorganizar el código para facilitar su mantenimiento.'],
                ],
            ],
            [
                'slug' => 'componentes-ui',
                'title' => 'Interfaces y componentes UI',
                'category' => 'Sistema visual · Componentes',
                'illustration' => 'components',
                'position' => 3,
                'summary' => 'Colección de diseños, formularios, dashboards y componentes desarrollados para aplicaciones web.',
                'problem' => 'Crear interfaces coherentes y reutilizables que aceleren el desarrollo y mantengan una experiencia consistente.',
                'role' => 'Diseño y desarrollo de los componentes.',
                'technologies' => ['Vue 3', 'Tailwind CSS', 'Element Plus'],
                'sections' => [
                    ['Qué incluye', 'Diseños, formularios, dashboards y componentes desarrollados para aplicaciones web.'],
                    ['Proceso y decisiones', 'Diseñar componentes reutilizables con estados visuales coherentes entre pantallas.'],
                    ['Piezas destacadas', 'Formularios, tarjetas de datos y componentes de paneles.'],
                ],
            ],
        ];

        foreach ($projects as $project) {
            Project::firstOrCreate(['slug' => $project['slug']], $project);
        }
    }
}
