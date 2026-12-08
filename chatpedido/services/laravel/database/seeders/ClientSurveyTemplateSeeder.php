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
                        [
                            'title' => '1. Datos del Gimnasio y Operación',
                            'description' => 'Volumen actual, sedes, personal y disciplinas ofrecidas.',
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
                                    'label' => 'Socios activos aproximados',
                                    'type' => 'number',
                                    'placeholder' => 'Ej. 350',
                                ],
                                [
                                    'key' => 'historical_members',
                                    'label' => 'Base histórica de socios (activos + inactivos)',
                                    'type' => 'number',
                                    'placeholder' => 'Ej. 1500',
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
                        [
                            'title' => '2. Situación Actual y Objetivos',
                            'description' => 'Herramientas actuales, dolores principales y metas del proyecto.',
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
                                    'label' => 'Nombre del sistema actual (si aplica)',
                                    'type' => 'text',
                                    'placeholder' => 'Ej. GymMaster, Trainingym, Excel propio...',
                                ],
                                [
                                    'key' => 'main_pain_points',
                                    'label' => 'Principales problemas / dolores actuales',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'morosidad' => 'Socios vencidos que siguen entrando sin pagar',
                                        'descontrol_caja' => 'Descontrol en caja / cuadre diario',
                                        'perdida_socios' => 'Falta de seguimiento y renovación de membresías',
                                        'colas_recepcion' => 'Colas lentas en recepción / check-in manual',
                                        'agenda_clases' => 'Desorden en cupos de clases grupales',
                                        'sin_reportes' => 'Falta de reportes gerenciales en tiempo real',
                                        'comisiones' => 'Cálculo manual de comisiones de entrenadores',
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
                        [
                            'title' => '3. Gestión de Socios y Membresías',
                            'description' => 'Reglas de planes, inscripciones, pausas y comunicaciones automáticas.',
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
                                    'label' => 'Datos adicionales en la ficha del socio',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'foto' => 'Foto del socio desde webcam/móvil',
                                        'ficha_medica' => 'Ficha médica / antecedentes y contacto de emergencia',
                                        'contrato_digital' => 'Firma de contrato / exoneración digital',
                                        'documentos' => 'Adjuntar cédula / certificado médico',
                                    ],
                                    'complexity_weights' => [
                                        'ficha_medica' => 1,
                                        'contrato_digital' => 2,
                                    ],
                                ],
                            ],
                        ],
                        [
                            'title' => '4. Control de Acceso y Hardware',
                            'description' => 'Validación de entrada, torniquetes, biometría y control de aforo.',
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
                                ],
                                [
                                    'key' => 'block_overdue_members',
                                    'label' => 'Bloqueo automático a socios morosos',
                                    'type' => 'radio',
                                    'options' => [
                                        'estricto' => 'Bloqueo estricto el día de vencimiento',
                                        'gracia' => 'Permitir días de gracia configurables',
                                        'alerta' => 'Solo alerta visual/sonora en recepción',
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
                            ],
                        ],
                        [
                            'title' => '5. Cobros, Caja y Facturación',
                            'description' => 'Métodos de pago, recurrencia, caja diaria, facturación y egresos.',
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
                                    'key' => 'recurring_billing',
                                    'label' => '¿Requiere cobros recurrentes automáticos con tarjeta?',
                                    'type' => 'radio',
                                    'options' => [
                                        'no' => 'No, el socio paga al renovar',
                                        'si' => 'Sí, cargo automático mensual',
                                    ],
                                    'complexity_weights' => [
                                        'si' => 4,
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
                            ],
                        ],
                        [
                            'title' => '6. Clases Grupales, Entrenadores y Rutinas',
                            'description' => 'Reservas con cupo, agenda de entrenadores y seguimiento físico.',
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
                            ],
                        ],
                        [
                            'title' => '7. Punto de Venta (POS) e Inventario',
                            'description' => 'Venta de productos en recepción, stock y servicios complementarios.',
                            'fields' => [
                                [
                                    'key' => 'pos_products',
                                    'label' => 'Productos o servicios vendidos en el gimnasio',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'bebidas' => 'Agua, bebidas hidratantes y café',
                                        'suplementos' => 'Suplementos, proteínas y snacks',
                                        'ropa' => 'Ropa deportiva y accesorios (guantes, termos)',
                                        'lockers_toallas' => 'Alquiler de lockers / toallas',
                                        'ninguno' => 'No venden productos',
                                    ],
                                    'complexity_weights' => [
                                        'bebidas' => 1,
                                        'suplementos' => 1,
                                        'ropa' => 1,
                                        'lockers_toallas' => 1,
                                    ],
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
                                ],
                            ],
                        ],
                        [
                            'title' => '8. Plataformas, Integraciones y Migración',
                            'description' => 'Web, app móvil, WhatsApp, migración de datos y arquitectura.',
                            'fields' => [
                                [
                                    'key' => 'platforms_required',
                                    'label' => 'Plataformas requeridas',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'web_admin' => 'Panel web administrativo y recepción',
                                        'pwa_socios' => 'Portal web / PWA para socios (sin tiendas)',
                                        'app_nativa' => 'App móvil nativa para socios (Android + iOS en tiendas)',
                                        'autoinscripcion' => 'Portal público de autoinscripción y pagos online',
                                    ],
                                    'complexity_weights' => [
                                        'web_admin' => 1,
                                        'pwa_socios' => 3,
                                        'app_nativa' => 7,
                                        'autoinscripcion' => 3,
                                    ],
                                ],
                                [
                                    'key' => 'integrations_and_tech',
                                    'label' => 'Integraciones y requisitos técnicos',
                                    'type' => 'checkbox_list',
                                    'options' => [
                                        'whatsapp_business' => 'Integración con WhatsApp Business API',
                                        'migracion_datos' => 'Migración de socios desde Excel / base de datos anterior',
                                        'modo_offline' => 'Modo offline / respaldo si se cae internet',
                                        'roles_permisos' => 'Roles y permisos granulares (dueño, gerente, recepcionista, entrenador)',
                                        'multi_sucursal' => 'Gestión multi-sucursal consolidada',
                                    ],
                                    'complexity_weights' => [
                                        'whatsapp_business' => 3,
                                        'migracion_datos' => 2,
                                        'modo_offline' => 5,
                                        'roles_permisos' => 1,
                                        'multi_sucursal' => 4,
                                    ],
                                ],
                            ],
                        ],
                        [
                            'title' => '9. Presupuesto, Modelo Comercial y Plazos',
                            'description' => 'Expectativa de inversión, fases de entrega y soporte post-lanzamiento.',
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
                                        'menos_1000' => 'Menos de $1,000',
                                        '1000_3000' => '$1,000 – $3,000',
                                        '3000_7000' => '$3,000 – $7,000',
                                        '7000_15000' => '$7,000 – $15,000',
                                        'mas_15000' => 'Más de $15,000',
                                        'por_definir' => 'Por definir según propuesta',
                                    ],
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
