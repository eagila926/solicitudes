<?php

namespace Database\Seeders;

use App\Models\SolicitudFlujo;
use App\Models\SolicitudFlujoDestinatario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlujosColombiaSeeder extends Seeder
{
    public function run(): void
    {
        $alana = [
            'nombre' => 'Alana Arias',
            'email' => 'alana.arias@escollanos.com.co',
        ];

        $fredy = [
            'nombre' => 'Fredy Cristancho',
            'email' => 'fredy.cristancho@escollanos.com.co',
        ];

        $diana = [
            'nombre' => 'Diana Jiménez',
            'email' => 'diana.jimenez@escollanos.com.co',
        ];

        $fabiola = [
            'nombre' => 'Fabiola Llanos',
            'email' => 'fabiola.llanos@escollanos.com.co',
        ];

        $aura = [
            'nombre' => 'Aura Garzón',
            'email' => 'aura.garzon@escollanos.com.co',
        ];

        $configuraciones = [

            // MEDICAMENTOS

            'medicamentos' => [
                'nombre' => 'Solicitud de medicamentos',
                'requiere_aprobacion' => true,
                'aprobadores' => [$alana],
                'registro' => [],
                'aprobacion' => [
                    $fredy,
                    $diana,
                    $fabiola,
                ],
                'rechazo' => [],
            ],

            // PRÉSTAMOS

            'prestamos' => [
                'nombre' => 'Solicitud de préstamos',
                'requiere_aprobacion' => true,
                'aprobadores' => [$alana],
                'registro' => [],
                'aprobacion' => [
                    $fabiola,
                    $aura,
                ],
                'rechazo' => [],
            ],

            // ANTICIPOS

            'anticipos' => [
                'nombre' => 'Solicitud de anticipos',
                'requiere_aprobacion' => true,
                'aprobadores' => [$alana],
                'registro' => [],
                'aprobacion' => [
                    $fabiola,
                    $aura,
                ],
                'rechazo' => [],
            ],

            // VACACIONES

            'vacaciones' => [
                'nombre' => 'Solicitud de vacaciones',
                'requiere_aprobacion' => true,
                'aprobadores' => [$alana],
                'registro' => [],
                'aprobacion' => [
                    $fabiola,
                    $aura,
                ],
                'rechazo' => [],
            ],

            // PERMISOS

            'permisos' => [
                'nombre' => 'Solicitud de permisos',
                'requiere_aprobacion' => true,
                'aprobadores' => [$alana],
                'registro' => [],
                'aprobacion' => [],
                'rechazo' => [],
            ],

            // TELETRABAJO

            'teletrabajos' => [
                'nombre' => 'Solicitud de teletrabajo',
                'requiere_aprobacion' => true,
                'aprobadores' => [$alana],
                'registro' => [],
                'aprobacion' => [],
                'rechazo' => [],
            ],

            // REGISTRO DE ASISTENCIA

            'asistencias' => [
                'nombre' => 'Registro de asistencia',
                'requiere_aprobacion' => false,
                'aprobadores' => [],
                'registro' => [$alana],
                'aprobacion' => [],
                'rechazo' => [],
            ],

            // HORAS EXTRA

            'horasextras' => [
                'nombre' => 'Solicitud de horas extra',
                'requiere_aprobacion' => true,
                'aprobadores' => [$alana],
                'registro' => [],
                'aprobacion' => [
                    $fabiola,
                    $aura,
                ],
                'rechazo' => [],
            ],
        ];

        DB::transaction(function () use ($configuraciones) {

            foreach ($configuraciones as $tipo => $config) {

                $flujo = SolicitudFlujo::firstOrCreate(
                    [
                        'pais' => 'Colombia',
                        'tipo' => $tipo,
                    ],
                    [
                        'nombre' => $config['nombre'],
                        'requiere_aprobacion' =>
                            $config['requiere_aprobacion'],
                        'notificar_solicitante' => true,
                        'activo' => true,
                    ]
                );

                // No sobrescribir configuraciones existentes
                // que hayan sido modificadas desde administración.

                if (! $flujo->wasRecentlyCreated) {
                    continue;
                }

                $eventos = [
                    'aprobador' => $config['aprobadores'],
                    'registro' => $config['registro'],
                    'aprobacion' => $config['aprobacion'],
                    'rechazo' => $config['rechazo'],
                ];

                foreach ($eventos as $evento => $personas) {

                    foreach ($personas as $persona) {

                        SolicitudFlujoDestinatario::create([
                            'flujo_id' => $flujo->id,
                            'nombre' => $persona['nombre'],
                            'email' => $persona['email'],
                            'evento' => $evento,
                            'activo' => true,
                        ]);
                    }
                }
            }
        });

        $this->command->info(
            'Configuración de flujos de Colombia inicializada correctamente.'
        );
    }
}