<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:super_admin,admin');
    }

    public function index()
    {
        return view('sections.admin');
    }

    public function section(string $section)
    {
        $sections = [
            'vista-ejecutiva' => [
                'title' => 'Vista Ejecutiva',
                'description' => 'Resumen estratégico de los principales indicadores de seguridad.',
                'cards' => [
                    ['label' => 'Alertas (24h)', 'value' => '128', 'detail' => 'En riesgo medio'],
                    ['label' => 'Incidentes abiertos', 'value' => '7', 'detail' => 'En contención'],
                    ['label' => 'TTPs detectadas', 'value' => '19', 'detail' => 'MITRE-like'],
                    ['label' => 'Cobertura sensores', 'value' => '92%', 'detail' => 'Fuentes activas'],
                ],
                'table' => [
                    'headers' => ['Indicador', 'Resultado', 'Tendencia'],
                    'rows' => [
                        ['Detecciones', '128', '↑'],
                        ['Falsos positivos', '12%', '↓'],
                        ['Tiempo de respuesta', '1h 24m', '➡'],
                    ],
                ],
            ],
            'centro-de-alertas' => [
                'title' => 'Centro de Alertas',
                'description' => 'Lista de alertas prioritarias y su estado de seguimiento.',
                'table' => [
                    'headers' => ['Alerta', 'Severidad', 'Estado', 'Origen'],
                    'rows' => [
                        ['Acceso anómalo', 'Alto', 'Investigando', 'VPN'],
                        ['Ejecución sospechosa', 'Crítico', 'En cuarentena', 'Endpoint'],
                        ['Dominio malicioso', 'Medio', 'Validado', 'Proxy'],
                    ],
                ],
            ],
            'notificaciones' => [
                'title' => 'Notificaciones',
                'description' => 'Mensajes y avisos de seguridad dirigidos al equipo operativo.',
                'list' => [
                    ['message' => 'Actualización de política de acceso programada para el viernes.', 'time' => 'Hace 12 min'],
                    ['message' => 'Nuevo feed de IoC disponible en el portal de inteligencia.', 'time' => 'Hace 45 min'],
                    ['message' => 'Se completó el escaneo de vulnerabilidades semanales.', 'time' => 'Hace 2h'],
                ],
            ],
            'matriz-de-riesgo' => [
                'title' => 'Matriz de Riesgo',
                'description' => 'Evaluación rápida de riesgos según prioridad y criticidad.',
                'cards' => [
                    ['label' => 'Riesgo alto', 'value' => '5', 'detail' => 'Acceso remoto'],
                    ['label' => 'Riesgo medio', 'value' => '12', 'detail' => 'Phishing'],
                    ['label' => 'Riesgo bajo', 'value' => '24', 'detail' => 'Actualizaciones'],
                ],
                'table' => [
                    'headers' => ['Elemento', 'Impacto', 'Probabilidad'],
                    'rows' => [
                        ['Base de datos', 'Alto', 'Media'],
                        ['VPN corporativa', 'Alto', 'Alta'],
                        ['Correo interno', 'Medio', 'Alta'],
                    ],
                ],
            ],
            'mapa-de-amenazas' => [
                'title' => 'Mapa de Amenazas',
                'description' => 'Distribución geográfica de los eventos y vectores activos.',
                'list' => [
                    ['message' => 'Región Centro: 14 eventos de malware.', 'time' => 'Hoy'],
                    ['message' => 'Región Norte: 9 eventos de phishing.', 'time' => 'Hoy'],
                    ['message' => 'Región Sur: 4 amenazas de RDP.', 'time' => 'Ayer'],
                ],
            ],
            'activos-criticos' => [
                'title' => 'Activos Críticos',
                'description' => 'Elementos clave que deben protegerse con prioridad máxima.',
                'table' => [
                    'headers' => ['Activo', 'Tipo', 'Estado', 'Dueño'],
                    'rows' => [
                        ['Servidor de bases', 'Infraestructura', 'Protegido', 'TI'],
                        ['Controlador de dominio', 'Infraestructura', 'Revisión', 'Seguridad'],
                        ['VPN corporativa', 'Red', 'Monitoreo', 'Infraestructura'],
                    ],
                ],
            ],
            'detalle-de-activo' => [
                'title' => 'Detalle de Activo',
                'description' => 'Ficha técnica con estado y controles aplicados al activo.',
                'details' => [
                    ['label' => 'Activo', 'value' => 'Controlador de dominio'],
                    ['label' => 'IP', 'value' => '10.0.0.5'],
                    ['label' => 'Ubicación', 'value' => 'Centro de datos principal'],
                    ['label' => 'Estado', 'value' => 'Protegido'],
                    ['label' => 'Controles', 'value' => 'Cifrado, MFA, backups diarios'],
                ],
            ],
            'usuarios-soc' => [
                'title' => 'Usuarios SOC',
                'description' => 'Gestión de perfiles y permisos del equipo de seguridad.',
                'table' => [
                    'headers' => ['Nombre', 'Email', 'Rol', 'Activo'],
                    'rows' => User::latest()->take(6)->get()->map(fn($user) => [
                        $user->name,
                        $user->email,
                        $user->role?->label() ?? (string) $user->role,
                        $user->is_active ?? 'Sí',
                    ])->toArray(),
                ],
            ],
            'vulnerabilidades' => [
                'title' => 'Vulnerabilidades',
                'description' => 'Visión de brechas encontradas y su nivel de criticidad.',
                'table' => [
                    'headers' => ['Vulnerabilidad', 'Criticidad', 'Status'],
                    'rows' => [
                        ['CVE-2026-0001', 'Alta', 'Pendiente'],
                        ['CVE-2025-3452', 'Media', 'Mitigada'],
                        ['CVE-2024-8921', 'Baja', 'Revisada'],
                    ],
                ],
            ],
            'dashboard-soc' => [
                'title' => 'Dashboard SOC',
                'description' => 'Panel de operaciones SOC con métricas de detección y respuesta.',
                'cards' => [
                    ['label' => 'Eventos recientes', 'value' => '32', 'detail' => 'Últimas 2h'],
                    ['label' => 'Incidentes críticos', 'value' => '4', 'detail' => 'Escalados'],
                    ['label' => 'Tiempo medio TTR', 'value' => '42m', 'detail' => 'Mejorando'],
                ],
                'list' => [
                    ['message' => 'Alerta de malware contenida.', 'time' => 'Hace 18 min'],
                    ['message' => 'Fallo de sensor en segmento financiero.', 'time' => 'Hace 35 min'],
                ],
            ],
        ];

        if (! array_key_exists($section, $sections)) {
            abort(404);
        }

        return view('sections.placeholder', array_merge([
            'title' => $sections[$section]['title'],
            'description' => $sections[$section]['description'],
            'activeSection' => $section,
        ], $sections[$section]));
    }

    public function export()
    {
        $users = User::orderBy('name')->get();
        $csv = "Nombre,Email,Rol\n";

        foreach ($users as $user) {
            $csv .= sprintf(
                '"%s","%s","%s"\n',
                $user->name,
                $user->email,
                $user->role?->label() ?? (string) $user->role,
            );
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="reporte-administracion.csv"',
        ]);
    }

    public function exportTurno()
    {
        $timestamp = now()->format('Y-m-d H:i:s');
        $csv = "Fecha,Evento,Detalle\n";
        $csv .= "{$timestamp},Turno generado,Reporte de turno creado para revisión.\n";
        $csv .= "{$timestamp},Alertas,8 incidentes priorizados y asignados.\n";
        $csv .= "{$timestamp},Estado de sensores,92% en línea.\n";

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="reporte-turno.csv"',
        ]);
    }
}
