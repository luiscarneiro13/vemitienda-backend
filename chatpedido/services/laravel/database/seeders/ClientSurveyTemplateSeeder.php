<?php

namespace Database\Seeders;

use App\Domain\Surveys\Models\ClientSurveyTemplate;
use Illuminate\Database\Seeder;

class ClientSurveyTemplateSeeder extends Seeder
{
    public function run(): void
    {
        ClientSurveyTemplate::updateOrCreate(
            ['slug' => 'gimnasio-general'],
            [
                'name' => 'Levantamiento de Requerimientos — Gimnasio',
                'industry' => 'gimnasio',
                'description' => 'Cuestionario integral para levantar requerimientos funcionales, operativos, de hardware, cobros y presupuesto para gimnasios y centros deportivos.',
                'is_active' => true,
                'schema' => [
                    'sections' => [
                        // ───────────────────────── 1. Situación actual ─────────────────────────
                        [
                            'group' => 'negocio',
                            'title' => '1. Situación Actual y Dolores',
                            'description' => 'Herramientas actuales, costos, dolores principales y metas del proyecto.',
                            'fields' => [
                                [
                                    'key' => 'current_system',
                                    'label' => '¿Cómo gestionan el gimnasio actualmente?',
                                    'type' => 'select',
                                    'options' => [
                                        'cuaderno' => 'Cuaderno / papel',
                                        'excel' => 'Excel / Google Sheets',
                                        'software_local' => 'Software local / de escritorio',
                                        'software_nube' => 'Software en la nube (SaaS)',
                                        'nuevo' => 'Gimnasio nuevo (aún no opera)',
                                    ],
                                ],
                                [
                                    'key' => 'current_system_details',
                                    'label' => 'Nombre del sistema actual',
                                    'type' => 'text',
                                    'placeholder' => 'Ej. GymMaster, Trainingym, sistema propio...',
                                    'visible_if' => ['field' => 'current_system', 'in' => ['software_local', 'software_nube']],
                                ],
                                [
                                    'key' => 'current_monthly_cost',
                                    'label' => 'Costo mensual actual del sistema/herramientas',
                                    'type' => 'text',
                                    'placeholder' => 'Ej. $40/mes o $0',
                                    'visible_if' => ['field' => 'current_system', 'in' => ['software_local', 'software_nube']],
                                ],
                                [
                                    'key' => 'main_pain_points',
                                    'label' => 'Principales problemas / dolores actuales',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'morosidad' => 'Miembros vencidos que siguen entrando sin pagar',
                                        'descontrol_caja' => 'Descontrol en caja / cuadre diario',
                                        'perdida_socios' => 'Falta de seguimiento y renovación de membresías',
                                        'colas_recepcion' => 'Colas lentas en recepción / check-in manual',
                                        'agenda_clases' => 'Desorden en cupos de clases grupales',
                                        'sin_reportes' => 'Falta de reportes gerenciales en tiempo real',
                                        'comisiones' => 'Cálculo manual de comisiones de entrenadores',
                                        'verificacion_pagos' => 'Verificación manual de Pago Móvil / transferencias',
                                    ],
                                ],
                                [
                                    'key' => 'primary_goal',
                                    'label' => 'Objetivo principal del nuevo sistema',
                                    'type' => 'textarea',
                                    'placeholder' => 'Describe qué éxito espera lograr el cliente en los primeros 90 días...',
                                ],
                                [
                                    'key' => 'target_launch_date',
                                    'label' => 'Fecha deseada de arranque',
                                    'type' => 'date',
                                ],
                            ],
                        ],

                        // ───────────────────────── 2. Datos del gimnasio ─────────────────────────
                        [
                            'group' => 'negocio',
                            'title' => '2. Datos del Gimnasio y Operación',
                            'description' => 'Volumen actual, sedes, personal, infraestructura y disciplinas ofrecidas.',
                            'fields' => [
                                [
                                    'key' => 'branches_count',
                                    'label' => 'Cantidad de sedes / sucursales',
                                    'type' => 'select',
                                    'options' => [
                                        '1' => '1 sede',
                                        '2_3' => '2 a 3 sedes',
                                        '4_plus' => '4 o más sedes / franquicia',
                                    ],
                                    'complexity_weights' => [
                                        '1' => 0,
                                        '2_3' => 3,
                                        '4_plus' => 6,
                                    ],
                                ],
                                [
                                    'key' => 'active_members',
                                    'label' => 'Miembros activos aproximados',
                                    'type' => 'number',
                                    'placeholder' => 'Ej. 350',
                                    'complexity_ranges' => [[0, 0], [300, 1], [800, 2], [2000, 4]],
                                ],
                                [
                                    'key' => 'historical_members',
                                    'label' => 'Base histórica de miembros (activos + inactivos)',
                                    'type' => 'number',
                                    'placeholder' => 'Ej. 1500',
                                    'complexity_ranges' => [[0, 0], [1000, 1], [5000, 2]],
                                ],
                                [
                                    'key' => 'max_capacity',
                                    'label' => 'Aforo máximo simultáneo',
                                    'type' => 'number',
                                    'placeholder' => 'Ej. 80',
                                ],
                                [
                                    'key' => 'reception_staff_count',
                                    'label' => 'Personal de recepción / caja',
                                    'type' => 'number',
                                    'placeholder' => 'Ej. 3',
                                ],
                                [
                                    'key' => 'reception_points',
                                    'label' => 'Puntos de recepción / cajas simultáneas',
                                    'type' => 'number',
                                    'placeholder' => 'Ej. 1',
                                ],
                                [
                                    'key' => 'trainers_count',
                                    'label' => 'Cantidad de entrenadores / instructores',
                                    'type' => 'number',
                                    'placeholder' => 'Ej. 8',
                                ],
                                [
                                    'key' => 'operating_hours',
                                    'label' => 'Horarios de operación',
                                    'type' => 'text',
                                    'placeholder' => 'Ej. Lun-Vie 6:00am - 10:00pm, Sáb 7:00am - 4:00pm',
                                ],
                                [
                                    'key' => 'internet_quality',
                                    'label' => 'Conectividad e infraestructura del local',
                                    'type' => 'radio',
                                    'options' => [
                                        'estable' => 'Estable (fibra / buena conexión)',
                                        'inestable' => 'Inestable o con cortes frecuentes',
                                        'sin_respaldo' => 'Sin respaldo eléctrico (planta / UPS)',
                                    ],
                                ],
                                [
                                    'key' => 'minors_policy',
                                    'label' => '¿Atienden menores de edad?',
                                    'type' => 'radio',
                                    'options' => [
                                        'no' => 'No atienden menores',
                                        'si_representante' => 'Sí, con representante / pagador responsable',
                                    ],
                                    'complexity_weights' => [
                                        'si_representante' => 1,
                                    ],
                                ],
                                [
                                    'key' => 'disciplines',
                                    'label' => 'Disciplinas y áreas del gimnasio',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'musculacion' => 'Musculación / Pesas',
                                        'cardio' => 'Cardio',
                                        'clases_grupales' => 'Clases grupales (Zumba, Spinning, Pilates, etc.)',
                                        'crossfit' => 'CrossFit / Funcional',
                                        'artes_marciales' => 'Artes marciales / Boxeo',
                                        'natacion' => 'Natación / Piscina',
                                        'personal_training' => 'Entrenamiento personalizado',
                                        'nutricion' => 'Nutrición / Evaluación física',
                                    ],
                                    'complexity_weights' => [
                                        'clases_grupales' => 2,
                                        'crossfit' => 1,
                                        'personal_training' => 2,
                                        'nutricion' => 2,
                                    ],
                                ],
                            ],
                        ],

                        // ───────────────────────── 3. Miembros y membresías ─────────────────────────
                        [
                            'group' => 'miembros',
                            'title' => '3. Gestión de Miembros y Membresías',
                            'description' => 'Reglas de planes, inscripciones, pausas, ventas y comunicaciones automáticas.',
                            'fields' => [
                                [
                                    'key' => 'membership_types',
                                    'label' => 'Tipos de planes / membresías',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'diario' => 'Pase diario / visita',
                                        'semanal_quincenal' => 'Semanal / Quincenal',
                                        'mensual' => 'Mensual',
                                        'trimestral_semestral' => 'Trimestral / Semestral',
                                        'anual' => 'Anual',
                                        'paquete_clases' => 'Paquete por cantidad de sesiones/clases',
                                        'familiar_pareja' => 'Plan pareja / familiar / corporativo',
                                        'horario_restringido' => 'Planes con horario restringido (ej. solo mañana)',
                                    ],
                                    'complexity_weights' => [
                                        'paquete_clases' => 2,
                                        'familiar_pareja' => 2,
                                        'horario_restringido' => 2,
                                    ],
                                ],
                                [
                                    'key' => 'enrollment_fee',
                                    'label' => '¿Cobran matrícula / inscripción inicial?',
                                    'type' => 'radio',
                                    'options' => [
                                        'si' => 'Sí, siempre o según promoción',
                                        'no' => 'No cobran matrícula',
                                    ],
                                ],
                                [
                                    'key' => 'membership_freeze',
                                    'label' => '¿Permiten congelar / pausar membresías?',
                                    'type' => 'radio',
                                    'options' => [
                                        'no' => 'No se permite',
                                        'manual' => 'Sí, con aprobación manual en recepción',
                                        'reglas_auto' => 'Sí, con reglas automáticas (ej. máx. días al año)',
                                    ],
                                    'complexity_weights' => [
                                        'manual' => 1,
                                        'reglas_auto' => 2,
                                    ],
                                ],
                                [
                                    'key' => 'auto_reminders',
                                    'label' => 'Recordatorios automáticos deseados',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'whatsapp' => 'WhatsApp (vencimiento, bienvenida, cumpleaños)',
                                        'email' => 'Correo electrónico',
                                        'sms' => 'SMS',
                                        'push' => 'Notificación Push en App',
                                    ],
                                    'complexity_weights' => [
                                        'whatsapp' => 3,
                                        'email' => 1,
                                        'sms' => 2,
                                        'push' => 3,
                                    ],
                                ],
                                [
                                    'key' => 'member_profile_features',
                                    'label' => 'Datos adicionales en la ficha del miembro',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'foto' => 'Foto del miembro desde webcam/móvil',
                                        'ficha_medica' => 'Ficha médica / antecedentes y contacto de emergencia',
                                        'contrato_digital' => 'Firma de contrato / exoneración digital',
                                        'documentos' => 'Adjuntar cédula / certificado médico',
                                    ],
                                    'complexity_weights' => [
                                        'ficha_medica' => 1,
                                        'contrato_digital' => 2,
                                    ],
                                ],
                                [
                                    'key' => 'sales_and_retention',
                                    'label' => 'Ventas y retención',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'pase_prueba' => 'Pases de prueba / día gratis',
                                        'prospectos' => 'Seguimiento de prospectos (leads)',
                                        'referidos' => 'Programa de referidos',
                                        'promociones' => 'Cupones, promociones y descuentos',
                                        'reactivacion' => 'Campañas para reactivar miembros inactivos',
                                    ],
                                    'complexity_weights' => [
                                        'prospectos' => 2,
                                        'referidos' => 2,
                                        'promociones' => 1,
                                        'reactivacion' => 2,
                                    ],
                                ],
                            ],
                        ],

                        // ───────────────────────── 4. Acceso y hardware ─────────────────────────
                        [
                            'group' => 'miembros',
                            'title' => '4. Control de Acceso y Hardware',
                            'description' => 'Validación de entrada, torniquetes, biometría, equipos y control de aforo.',
                            'fields' => [
                                [
                                    'key' => 'access_control_method',
                                    'label' => 'Método de control de acceso actual o deseado',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'manual' => 'Validación manual por nombre / cédula en recepción',
                                        'qr' => 'Código QR (desde teléfono o carnet)',
                                        'rfid' => 'Tarjeta / pulsera RFID',
                                        'huella' => 'Lector biométrico de huella',
                                        'facial' => 'Reconocimiento facial',
                                        'torniquete' => 'Integración con torniquete o puerta magnética',
                                    ],
                                    'complexity_weights' => [
                                        'qr' => 2,
                                        'rfid' => 3,
                                        'huella' => 4,
                                        'facial' => 5,
                                        'torniquete' => 5,
                                    ],
                                ],
                                [
                                    'key' => 'existing_hardware',
                                    'label' => 'Hardware existente (marca, modelo, cantidad)',
                                    'type' => 'textarea',
                                    'placeholder' => 'Ej. Torniquete ZKTeco TS1000 Pro, lector facial Hikvision, impresora térmica 80mm...',
                                    'visible_if' => ['field' => 'access_control_method', 'in' => ['qr', 'rfid', 'huella', 'facial', 'torniquete']],
                                ],
                                [
                                    'key' => 'hardware_provider',
                                    'label' => 'Compra del hardware',
                                    'type' => 'radio',
                                    'options' => [
                                        'cliente' => 'Lo compra el cliente',
                                        'nosotros' => 'Lo proveemos nosotros (cotizar aparte)',
                                        'ya_tiene' => 'Ya lo tiene instalado',
                                    ],
                                    'visible_if' => ['field' => 'access_control_method', 'in' => ['rfid', 'huella', 'facial', 'torniquete']],
                                ],
                                [
                                    'key' => 'block_overdue_members',
                                    'label' => 'Bloqueo automático a miembros morosos',
                                    'type' => 'radio',
                                    'options' => [
                                        'estricto' => 'Bloqueo estricto el día de vencimiento',
                                        'gracia' => 'Permitir días de gracia configurables',
                                        'alerta' => 'Solo alerta visual/sonora en recepción',
                                    ],
                                    'complexity_weights' => [
                                        'estricto' => 1,
                                        'gracia' => 1,
                                    ],
                                ],
                                [
                                    'key' => 'capacity_control',
                                    'label' => '¿Requiere control de aforo en tiempo real (entrada y salida)?',
                                    'type' => 'radio',
                                    'options' => [
                                        'no' => 'Solo registrar entradas',
                                        'si' => 'Sí, registrar entrada y salida para aforo exacto',
                                    ],
                                    'complexity_weights' => [
                                        'si' => 2,
                                    ],
                                ],
                                [
                                    'key' => 'reception_equipment',
                                    'label' => 'Equipos en recepción',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'pc' => 'PC / laptop',
                                        'tablet' => 'Tablet',
                                        'impresora_termica' => 'Impresora térmica',
                                        'lector_qr' => 'Lector de código QR/barras',
                                        'ninguno' => 'Aún no tiene equipos',
                                    ],
                                ],
                            ],
                        ],

                        // ───────────────────────── 5. Cobros y caja ─────────────────────────
                        [
                            'group' => 'cobros',
                            'title' => '5. Cobros, Caja y Facturación',
                            'description' => 'Métodos de pago, verificación, moneda, caja diaria y facturación fiscal.',
                            'fields' => [
                                [
                                    'key' => 'payment_methods',
                                    'label' => 'Métodos de pago aceptados',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'efectivo_usd' => 'Efectivo USD / divisas',
                                        'efectivo_local' => 'Efectivo moneda local',
                                        'pago_movil' => 'Pago Móvil',
                                        'transferencia' => 'Transferencia bancaria',
                                        'pos_tarjeta' => 'Punto de venta / Tarjeta débito-crédito',
                                        'zelle' => 'Zelle / Binance / PayPal',
                                        'pasarela_online' => 'Pasarela online (Stripe / MercadoPago / Cashea)',
                                    ],
                                    'complexity_weights' => [
                                        'pasarela_online' => 4,
                                    ],
                                ],
                                [
                                    'key' => 'payment_verification',
                                    'label' => 'Verificación de Pago Móvil / transferencias',
                                    'type' => 'radio',
                                    'options' => [
                                        'manual' => 'Manual (revisan el banco)',
                                        'capture' => 'El miembro sube comprobante y recepción aprueba',
                                        'automatica' => 'Automática (conciliación con el banco)',
                                    ],
                                    'complexity_weights' => [
                                        'capture' => 2,
                                        'automatica' => 5,
                                    ],
                                    'visible_if' => ['field' => 'payment_methods', 'in' => ['pago_movil', 'transferencia']],
                                ],
                                [
                                    'key' => 'recurring_billing',
                                    'label' => '¿Requiere cobros recurrentes automáticos con tarjeta?',
                                    'type' => 'radio',
                                    'options' => [
                                        'no' => 'No, el miembro paga al renovar',
                                        'si' => 'Sí, cargo automático mensual',
                                    ],
                                    'complexity_weights' => [
                                        'si' => 4,
                                    ],
                                    'visible_if' => ['field' => 'payment_methods', 'in' => ['pos_tarjeta', 'pasarela_online']],
                                ],
                                [
                                    'key' => 'pricing_currency',
                                    'label' => 'Moneda de los precios',
                                    'type' => 'radio',
                                    'options' => [
                                        'usd' => 'Precios en USD, cobro en Bs a tasa',
                                        'bs' => 'Precios en Bs',
                                        'mixto' => 'Mixto',
                                    ],
                                    'complexity_weights' => [
                                        'usd' => 1,
                                        'mixto' => 2,
                                    ],
                                ],
                                [
                                    'key' => 'exchange_rate_source',
                                    'label' => 'Tasa de cambio',
                                    'type' => 'radio',
                                    'options' => [
                                        'bcv_auto' => 'BCV automática',
                                        'manual' => 'Manual (la carga el dueño)',
                                        'ambas' => 'BCV con opción de ajuste manual',
                                    ],
                                    'complexity_weights' => [
                                        'bcv_auto' => 1,
                                        'ambas' => 2,
                                    ],
                                    'visible_if' => ['field' => 'pricing_currency', 'in' => ['usd', 'mixto']],
                                ],
                                [
                                    'key' => 'igtf',
                                    'label' => '¿Aplican IGTF (3%) a pagos en divisas?',
                                    'type' => 'radio',
                                    'options' => [
                                        'si' => 'Sí',
                                        'no' => 'No',
                                        'no_sabe' => 'No sabe',
                                    ],
                                    'complexity_weights' => [
                                        'si' => 1,
                                    ],
                                ],
                                [
                                    'key' => 'partial_payments',
                                    'label' => '¿Aceptan abonos / pagos parciales o multimoneda?',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'abonos' => 'Abonos / pagos parciales de membresía',
                                        'multimoneda' => 'Pagos mixtos en multimoneda (Bs + USD con tasa BCV)',
                                    ],
                                    'complexity_weights' => [
                                        'abonos' => 2,
                                        'multimoneda' => 2,
                                    ],
                                ],
                                [
                                    'key' => 'cash_register_and_billing',
                                    'label' => 'Funciones de caja, facturación y egresos',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'cierre_caja' => 'Apertura y cierre de caja por turno/cajero',
                                        'recibo_termico' => 'Impresión de recibos en impresora térmica / WhatsApp',
                                        'facturacion_fiscal' => 'Facturación fiscal / electrónica (impresora fiscal o API)',
                                        'egresos' => 'Registro de gastos / egresos operativos',
                                        'comisiones_entrenadores' => 'Cálculo de comisiones y nómina de entrenadores',
                                    ],
                                    'complexity_weights' => [
                                        'cierre_caja' => 1,
                                        'facturacion_fiscal' => 5,
                                        'egresos' => 1,
                                        'comisiones_entrenadores' => 3,
                                    ],
                                ],
                                [
                                    'key' => 'fiscal_method',
                                    'label' => 'Método de facturación fiscal',
                                    'type' => 'radio',
                                    'options' => [
                                        'maquina_fiscal' => 'Máquina / impresora fiscal',
                                        'imprenta_digital' => 'Imprenta digital / proveedor autorizado SENIAT',
                                        'no_aplica' => 'No facturan fiscalmente',
                                        'por_definir' => 'Por definir',
                                    ],
                                    'complexity_weights' => [
                                        'maquina_fiscal' => 4,
                                        'imprenta_digital' => 4,
                                        'por_definir' => 2,
                                    ],
                                    'visible_if' => ['field' => 'cash_register_and_billing', 'in' => ['facturacion_fiscal']],
                                ],
                                [
                                    'key' => 'fiscal_provider',
                                    'label' => 'Marca / proveedor fiscal (si existe)',
                                    'type' => 'text',
                                    'placeholder' => 'Ej. The Factory HKA, Bixolon, proveedor X...',
                                    'visible_if' => ['field' => 'cash_register_and_billing', 'in' => ['facturacion_fiscal']],
                                ],
                            ],
                        ],

                        // ───────────────────────── 6. Clases y entrenadores ─────────────────────────
                        [
                            'group' => 'servicios',
                            'title' => '6. Clases Grupales, Entrenadores y Rutinas',
                            'description' => 'Reservas con cupo, agenda de entrenadores, seguimiento físico y personal.',
                            'fields' => [
                                [
                                    'key' => 'group_classes_features',
                                    'label' => 'Gestión de clases grupales',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'reservas_cupo' => 'Reserva de clases con cupo máximo',
                                        'lista_espera' => 'Lista de espera automática',
                                        'penalizaciones' => 'Penalización por inasistencia / cancelación tardía',
                                        'check_in_clase' => 'Control de asistencia por clase desde el móvil del instructor',
                                    ],
                                    'complexity_weights' => [
                                        'reservas_cupo' => 2,
                                        'lista_espera' => 2,
                                        'penalizaciones' => 2,
                                    ],
                                ],
                                [
                                    'key' => 'trainers_and_routines',
                                    'label' => 'Entrenadores, rutinas y seguimiento físico',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'agenda_pt' => 'Agenda de citas con personal trainers',
                                        'rutinas' => 'Asignación de rutinas de entrenamiento (con ejercicios/videos)',
                                        'medidas_fisicas' => 'Seguimiento físico (peso, IMC, medidas, fotos de progreso)',
                                    ],
                                    'complexity_weights' => [
                                        'agenda_pt' => 2,
                                        'rutinas' => 3,
                                        'medidas_fisicas' => 2,
                                    ],
                                ],
                                [
                                    'key' => 'staff_management',
                                    'label' => 'Gestión del personal',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'turnos' => 'Turnos y horarios del personal',
                                        'asistencia_personal' => 'Control de asistencia de empleados',
                                        'nomina' => 'Cálculo de pagos / nómina',
                                    ],
                                    'complexity_weights' => [
                                        'turnos' => 1,
                                        'asistencia_personal' => 2,
                                        'nomina' => 3,
                                    ],
                                ],
                            ],
                        ],

                        // ───────────────────────── 7. POS e inventario ─────────────────────────
                        [
                            'group' => 'servicios',
                            'title' => '7. Punto de Venta (POS) e Inventario',
                            'description' => 'Venta de productos en recepción, stock y servicios complementarios.',
                            'fields' => [
                                [
                                    'key' => 'sells_products',
                                    'label' => '¿Venden productos o servicios adicionales?',
                                    'type' => 'radio',
                                    'options' => [
                                        'si' => 'Sí',
                                        'no' => 'No',
                                    ],
                                ],
                                [
                                    'key' => 'pos_products',
                                    'label' => 'Productos o servicios vendidos en el gimnasio',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'bebidas' => 'Agua, bebidas hidratantes y café',
                                        'suplementos' => 'Suplementos, proteínas y snacks',
                                        'ropa' => 'Ropa deportiva y accesorios (guantes, termos)',
                                        'lockers_toallas' => 'Alquiler de lockers / toallas',
                                    ],
                                    'complexity_weights' => [
                                        'bebidas' => 1,
                                        'suplementos' => 1,
                                        'ropa' => 1,
                                        'lockers_toallas' => 1,
                                    ],
                                    'visible_if' => ['field' => 'sells_products', 'in' => ['si']],
                                ],
                                [
                                    'key' => 'inventory_control',
                                    'label' => 'Nivel de control de inventario requerido',
                                    'type' => 'radio',
                                    'options' => [
                                        'ninguno' => 'No requiere inventario',
                                        'basico' => 'Stock básico, entradas/salidas y alertas de stock mínimo',
                                        'avanzado' => 'Inventario completo con proveedores, costos y vencimientos',
                                    ],
                                    'complexity_weights' => [
                                        'basico' => 2,
                                        'avanzado' => 4,
                                    ],
                                    'visible_if' => ['field' => 'sells_products', 'in' => ['si']],
                                ],
                            ],
                        ],

                        // ───────────────────────── 8. Plataformas ─────────────────────────
                        [
                            'group' => 'plataformas',
                            'title' => '8. Plataformas, Integraciones y Reportes',
                            'description' => 'Web, app móvil, integraciones, reportes gerenciales y migración de datos.',
                            'fields' => [
                                [
                                    'key' => 'platforms_required',
                                    'label' => 'Plataformas requeridas',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'web_admin' => 'Panel web administrativo y recepción',
                                        'pwa_miembros' => 'Portal web / PWA para miembros (sin tiendas)',
                                        'app_nativa' => 'App móvil nativa para miembros (Android + iOS en tiendas)',
                                        'autoinscripcion' => 'Portal público de autoinscripción y pagos online',
                                    ],
                                    'complexity_weights' => [
                                        'web_admin' => 1,
                                        'pwa_miembros' => 3,
                                        'app_nativa' => 7,
                                        'autoinscripcion' => 3,
                                    ],
                                ],
                                [
                                    'key' => 'branded_app',
                                    'label' => 'App con marca propia del gimnasio',
                                    'type' => 'radio',
                                    'options' => [
                                        'si' => 'Sí, con su logo y nombre en las tiendas',
                                        'no' => 'No es necesario',
                                    ],
                                    'complexity_weights' => [
                                        'si' => 3,
                                    ],
                                    'visible_if' => ['field' => 'platforms_required', 'in' => ['pwa_miembros', 'app_nativa']],
                                ],
                                [
                                    'key' => 'integrations_and_tech',
                                    'label' => 'Integraciones y requisitos técnicos',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'whatsapp_business' => 'Integración con WhatsApp Business API',
                                        'migracion_datos' => 'Migración de miembros desde Excel / base de datos anterior',
                                        'modo_offline' => 'Modo offline / respaldo si se cae internet',
                                        'roles_permisos' => 'Roles y permisos granulares (dueño, gerente, recepcionista, entrenador)',
                                        'multi_sucursal' => 'Gestión multi-sucursal consolidada',
                                        'contabilidad' => 'Exportación a contabilidad / contador',
                                    ],
                                    'complexity_weights' => [
                                        'whatsapp_business' => 3,
                                        'migracion_datos' => 2,
                                        'modo_offline' => 5,
                                        'roles_permisos' => 1,
                                        'multi_sucursal' => 4,
                                        'contabilidad' => 2,
                                    ],
                                ],
                                [
                                    'key' => 'migration_source',
                                    'label' => 'Origen y volumen de datos a migrar',
                                    'type' => 'text',
                                    'placeholder' => 'Ej. Excel con 1.200 miembros, sin fotos',
                                    'visible_if' => ['field' => 'integrations_and_tech', 'in' => ['migracion_datos']],
                                ],
                                [
                                    'key' => 'reports_needed',
                                    'label' => 'Reportes gerenciales necesarios',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'ingresos' => 'Ingresos por día / plan / método de pago',
                                        'morosidad' => 'Morosidad y vencimientos próximos',
                                        'asistencia' => 'Asistencia y horas pico',
                                        'retencion' => 'Retención y bajas',
                                        'ventas_pos' => 'Ventas POS e inventario',
                                        'entrenadores' => 'Desempeño de entrenadores',
                                    ],
                                    'complexity_weights' => [
                                        'ingresos' => 1,
                                        'morosidad' => 1,
                                        'asistencia' => 1,
                                        'retencion' => 1,
                                        'ventas_pos' => 1,
                                        'entrenadores' => 1,
                                    ],
                                ],
                            ],
                        ],

                        // ───────────────────────── 9. Presupuesto ─────────────────────────
                        [
                            'group' => 'plataformas',
                            'title' => '9. Presupuesto y Decisión',
                            'description' => 'Expectativa de inversión, mensualidad, competencia y toma de decisión.',
                            'fields' => [
                                [
                                    'key' => 'commercial_model',
                                    'label' => 'Modelo comercial preferido',
                                    'type' => 'radio',
                                    'options' => [
                                        'saas' => 'Suscripción mensual (SaaS)',
                                        'medida' => 'Desarrollo a medida (pago único / licencia propia)',
                                        'hibrido' => 'Implementación inicial + mensualidad de soporte/hosting',
                                    ],
                                ],
                                [
                                    'key' => 'budget_range',
                                    'label' => 'Rango de presupuesto estimado',
                                    'type' => 'select',
                                    'options' => [
                                        'menos_500' => 'Menos de $500',
                                        'menos_1000' => '$500 – $1,000',
                                        '1000_3000' => '$1,000 – $3,000',
                                        '3000_7000' => '$3,000 – $7,000',
                                        '7000_15000' => '$7,000 – $15,000',
                                        'mas_15000' => 'Más de $15,000',
                                        'por_definir' => 'Por definir según propuesta',
                                    ],
                                ],
                                [
                                    'key' => 'monthly_budget',
                                    'label' => 'Mensualidad dispuesta a pagar (soporte / SaaS)',
                                    'type' => 'select',
                                    'options' => [
                                        'menos_30' => 'Menos de $30',
                                        '30_60' => '$30 – $60',
                                        '60_120' => '$60 – $120',
                                        'mas_120' => 'Más de $120',
                                        'por_definir' => 'Por definir',
                                    ],
                                    'visible_if' => ['field' => 'commercial_model', 'in' => ['saas', 'hibrido']],
                                ],
                                [
                                    'key' => 'delivery_approach',
                                    'label' => 'Enfoque de entrega preferido',
                                    'type' => 'radio',
                                    'options' => [
                                        'mvp_fases' => 'MVP rápido por fases (arrancar con lo esencial)',
                                        'completo' => 'Sistema completo llave en mano',
                                    ],
                                ],
                                [
                                    'key' => 'training_and_support',
                                    'label' => 'Capacitación y soporte esperado',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'capacitacion_presencial' => 'Capacitación presencial al personal',
                                        'capacitacion_remota' => 'Capacitación remota + videos',
                                        'soporte_whatsapp' => 'Soporte continuo por WhatsApp',
                                        'hosting_incluido' => 'Servidor / hosting y respaldos incluidos',
                                    ],
                                ],
                                [
                                    'key' => 'decision_maker',
                                    'label' => '¿Quién toma la decisión final?',
                                    'type' => 'text',
                                    'placeholder' => 'Ej. El dueño junto a su socio',
                                ],
                                [
                                    'key' => 'competing_quotes',
                                    'label' => '¿Tiene otras cotizaciones?',
                                    'type' => 'radio',
                                    'options' => [
                                        'no' => 'No',
                                        'si' => 'Sí',
                                        'evaluando' => 'Está evaluando opciones',
                                    ],
                                ],
                                [
                                    'key' => 'competitor_details',
                                    'label' => 'Competidores / precios que le ofrecieron',
                                    'type' => 'text',
                                    'visible_if' => ['field' => 'competing_quotes', 'in' => ['si', 'evaluando']],
                                ],
                                [
                                    'key' => 'client_extra_notes',
                                    'label' => 'Comentarios adicionales del cliente',
                                    'type' => 'textarea',
                                    'placeholder' => 'Cualquier requerimiento especial, objeciones o detalles relevantes de la reunión...',
                                ],
                            ],
                        ],
                    ],
                ],
            ]
        );
    }
}
