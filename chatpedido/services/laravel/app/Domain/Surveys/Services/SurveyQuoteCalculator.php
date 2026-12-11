<?php

namespace App\Domain\Surveys\Services;

use App\Domain\Surveys\Models\ClientQuote;
use App\Domain\Surveys\Models\ClientSurvey;

class SurveyQuoteCalculator
{
    private const DEFAULT_MOBILE_APP_FEATURES = [
        'carnet_qr',
        'historial_pagos',
        'reserva_clases',
        'rutinas_progreso',
    ];

    /**
     * @return array{
     *     title: string,
     *     commercial_model: string,
     *     hourly_rate: float,
     *     monthly_support_fee: float,
     *     phases: array<int, array<string, mixed>>,
     *     external_costs: array<int, array{concept: string, cost: string, notes: string}>,
     *     warnings: array<int, string>,
     *     payment_terms: string
     * }
     */
    public static function calculate(ClientSurvey $survey, float $hourlyRate = 20.0): array
    {
        $answers = is_array($survey->answers) ? $survey->answers : [];

        $integrations = self::asArray($answers['integrations_and_tech'] ?? []);
        $memberProfile = self::asArray($answers['member_profile_features'] ?? []);
        $membershipTypes = self::asArray($answers['membership_types'] ?? []);
        $accessMethods = self::asArray($answers['access_control_method'] ?? []);
        $partialPayments = self::asArray($answers['partial_payments'] ?? []);
        $cashAndBilling = self::asArray($answers['cash_register_and_billing'] ?? []);
        $reportsNeeded = self::asArray($answers['reports_needed'] ?? []);
        $trainingSupport = self::asArray($answers['training_and_support'] ?? []);
        $groupClasses = self::asArray($answers['group_classes_features'] ?? []);
        $trainersRoutines = self::asArray($answers['trainers_and_routines'] ?? []);
        $staffManagement = self::asArray($answers['staff_management'] ?? []);
        $paymentMethods = self::asArray($answers['payment_methods'] ?? []);
        $autoReminders = self::asArray($answers['auto_reminders'] ?? []);
        $platforms = self::asArray($answers['platforms_required'] ?? []);
        $mobileAppFeatures = self::asArray($answers['mobile_app_features'] ?? []);

        $primaryGoal = mb_strtolower((string) ($answers['primary_goal'] ?? ''), 'UTF-8');
        $posProducts = array_map(
            static fn (string $value): string => mb_strtolower($value, 'UTF-8'),
            self::asArray($answers['pos_products'] ?? [])
        );
        $additionalUnitsRaw = $answers['additional_business_units'] ?? [];
        $additionalUnitsText = is_array($additionalUnitsRaw)
            ? mb_strtolower(implode(' ', self::asArray($additionalUnitsRaw)), 'UTF-8')
            : mb_strtolower((string) $additionalUnitsRaw, 'UTF-8');

        $hasRestaurantUnit = self::containsAny($primaryGoal, ['restaurante', 'cocina', 'comanda'])
            || self::containsAny($additionalUnitsText, ['restaurante', 'cocina', 'comanda']);
        $hasRetailUnit = in_array('ropa', $posProducts, true)
            || self::containsAny($primaryGoal, ['tienda de ropa', 'ropa', 'boutique'])
            || self::containsAny($additionalUnitsText, ['tienda de ropa', 'ropa', 'boutique', 'retail']);
        $hasOwnerApp = $hasRestaurantUnit
            || $hasRetailUnit
            || in_array('owner_app', $platforms, true)
            || self::containsAny($primaryGoal, ['owner_app', 'tiempo real']);

        $membershipFreeze = (string) ($answers['membership_freeze'] ?? 'no');
        $exchangeRateSource = (string) ($answers['exchange_rate_source'] ?? '');
        $pricingCurrency = (string) ($answers['pricing_currency'] ?? '');
        $sellsProducts = (string) ($answers['sells_products'] ?? 'no');
        $inventoryControl = (string) ($answers['inventory_control'] ?? 'basico');
        $paymentVerification = (string) ($answers['payment_verification'] ?? 'manual');
        $igtf = (string) ($answers['igtf'] ?? 'no');
        $brandedApp = (string) ($answers['branded_app'] ?? 'no');
        $branchesCount = (string) ($answers['branches_count'] ?? '1');
        $commercialModel = (string) ($answers['commercial_model'] ?? 'medida');
        if (! array_key_exists($commercialModel, ClientQuote::COMMERCIAL_MODEL_LABELS)) {
            $commercialModel = 'medida';
        }

        // ───────────────────────────── FASE 1: MVP OPERATIVO ─────────────────────────────
        $phase1Items = [];

        $phase1Items[] = self::item(
            'Base del sistema (panel administrativo, recepción y autenticación)',
            'Arquitectura base en la nube, autenticación segura de usuarios, dashboard operativo, gestión de catálogo de miembros, búsqueda rápida en recepción y bitácora de auditoría.',
            5.0
        );

        if (in_array('roles_permisos', $integrations, true)) {
            $phase1Items[] = self::item(
                'Roles y permisos granulares',
                'Configuración de perfiles diferenciados (Dueño, Gerente, Recepcionista, Entrenador) con control granular de accesos por módulo y acción para proteger caja y reportes sensibles.',
                2.0
            );
        }

        if (in_array('migracion_datos', $integrations, true)) {
            $sourceDetail = filled($answers['migration_source'] ?? null)
                ? ' Origen indicado: ' . trim((string) $answers['migration_source']) . '.'
                : '';
            $phase1Items[] = self::item(
                'Migración de miembros desde Excel / BD anterior',
                'Limpieza, normalización y carga inicial masiva del padrón de miembros, vigencias activas e históricos desde hojas de cálculo o base de datos previa.' . $sourceDetail,
                2.0
            );
        }

        if (in_array('foto', $memberProfile, true)) {
            $phase1Items[] = self::item(
                'Ficha del miembro: captura de foto desde webcam/móvil',
                'Módulo de captura directa de fotografía desde cámara web en recepción o teléfono móvil, optimización automática de imagen y despliegue en validación de acceso.',
                1.0
            );
        }

        if (in_array('ficha_medica', $memberProfile, true)) {
            $phase1Items[] = self::item(
                'Ficha del miembro: ficha médica y contacto de emergencia',
                'Registro estructurado de antecedentes médicos, alergias, lesiones, tipo de sangre, restricciones físicas y datos de contacto de emergencia en el expediente del socio.',
                1.0
            );
        }

        if (in_array('documentos', $memberProfile, true)) {
            $phase1Items[] = self::item(
                'Ficha del miembro: adjuntar cédula y certificado médico',
                'Carga segura y almacenamiento de documentos digitales (cédula de identidad, constancia médica, exoneración de responsabilidad) con previsualización y control de vencimiento.',
                1.0
            );
        }

        $phase1Items[] = self::item(
            'Gestión de planes y membresías base (matrícula y vigencias)',
            'Configuración de planes (diario, semanal, quincenal, mensual, trimestral, anual), cobro de matrícula inicial, renovaciones, cálculo automático de fechas de vencimiento y estados del socio.',
            4.0
        );

        if (in_array('paquete_clases', $membershipTypes, true)) {
            $phase1Items[] = self::item(
                'Paquetes por cantidad de sesiones / clases',
                'Soporte para membresías por cupos o créditos de sesiones (ej. 8, 12 o 20 clases) con descuento automático por asistencia y control de vigencia del paquete.',
                1.5
            );
        }

        if (in_array('familiar_pareja', $membershipTypes, true)) {
            $phase1Items[] = self::item(
                'Planes pareja, familiar o corporativo',
                'Vinculación de múltiples beneficiarios bajo un titular o convenio empresarial con facturación unificada, tarifas preferenciales y control individual de acceso.',
                1.5
            );
        }

        if (in_array('horario_restringido', $membershipTypes, true)) {
            $phase1Items[] = self::item(
                'Planes con horario restringido',
                'Reglas de franja horaria permitida por plan (ej. solo turno mañana o fines de semana) con validación automática al registrar el check-in.',
                1.0
            );
        }

        if ($membershipFreeze === 'reglas_auto') {
            $phase1Items[] = self::item(
                'Congelamiento / pausa de membresías',
                'Motor de congelamiento con reglas automáticas (días máximos por año, períodos mínimos, reactivación automática y extensión proporcional de la fecha de vencimiento).',
                2.0
            );
        } elseif ($membershipFreeze === 'manual') {
            $phase1Items[] = self::item(
                'Congelamiento / pausa de membresías',
                'Registro manual de pausas en recepción con motivo, rango de fechas, aprobación autorizada y recálculo de días restantes de la membresía.',
                1.0
            );
        }

        if (in_array('qr', $accessMethods, true)) {
            $phase1Items[] = self::item(
                'Check-in por código QR y bloqueo con días de gracia',
                'Generación de código QR único por miembro, escaneo ágil en recepción, validación de estatus de pago, días de gracia configurables y alerta visual/sonora para socios vencidos.',
                2.0
            );
        } elseif (in_array('manual', $accessMethods, true)) {
            $phase1Items[] = self::item(
                'Check-in manual en recepción y control de morosidad',
                'Registro rápido de entradas por nombre o cédula en recepción con verificación de vigencia, días de gracia y alertas de membresía vencida.',
                1.0
            );
        }

        if (in_array($exchangeRateSource, ['bcv_auto', 'ambas'], true)) {
            $phase1Items[] = self::item(
                'Precios en USD y sincronización automática de tasa BCV',
                'Lista de precios referenciada en USD con sincronización automática diaria de la tasa oficial BCV, histórico de tasas y opción de ajuste manual autorizado.',
                2.0
            );
        } elseif ($exchangeRateSource === 'manual' || in_array($pricingCurrency, ['usd', 'mixto'], true)) {
            $phase1Items[] = self::item(
                'Gestión de precios en USD y tasa de cambio manual',
                'Configuración de precios en USD con carga manual de tasa de cambio diaria para cálculo instantáneo del monto equivalente en bolívares.',
                1.0
            );
        }

        if (in_array('abonos', $partialPayments, true)) {
            $phase1Items[] = self::item(
                'Gestión de abonos y pagos parciales',
                'Control de saldos pendientes por membresía, registro de múltiples abonos parciales, historial de cuotas aplicadas y alertas de deuda activa.',
                1.5
            );
        }

        if (in_array('multimoneda', $partialPayments, true)) {
            $phase1Items[] = self::item(
                'Pagos mixtos multimoneda (Bs + USD)',
                'División de un mismo cobro en múltiples métodos y monedas (ej. efectivo USD + Pago Móvil en Bs) con conversión exacta a la tasa del día y cuadre unificado.',
                1.5
            );
        }

        if (in_array('cierre_caja', $cashAndBilling, true)) {
            $phase1Items[] = self::item(
                'Apertura y cierre de caja por turno / cajero',
                'Control de fondo inicial, arqueo de cierre por turno y cajero desglosado por moneda y método de pago, detección de diferencias y reporte de cuadre.',
                1.5
            );
        }

        if (in_array('egresos', $cashAndBilling, true)) {
            $phase1Items[] = self::item(
                'Registro de gastos y egresos operativos',
                'Módulo de egresos categorizados (servicios, mantenimiento, insumos, pagos menores) descontados del flujo de caja para visibilidad del saldo neto diario.',
                1.0
            );
        }

        if (in_array('recibo_termico', $cashAndBilling, true)) {
            $phase1Items[] = self::item(
                'Emisión de recibos (impresora térmica / envío por WhatsApp)',
                'Generación de comprobantes de pago numerados con formato optimizado para impresora térmica (58mm/80mm) y envío rápido en PDF/texto por WhatsApp.',
                1.5
            );
        }

        $reportDefinitions = [
            'ingresos' => [
                'module' => 'Reporte gerencial: ingresos por día, plan y método de pago',
                'description' => 'Dashboard y exportación (Excel/PDF) de ingresos consolidados por rango de fechas, tipo de membresía, moneda y método de pago.',
            ],
            'morosidad' => [
                'module' => 'Reporte gerencial: morosidad y vencimientos próximos',
                'description' => 'Listado accionable de socios vencidos, con saldo pendiente o próximos a vencer (3, 7 y 15 días) para gestión de cobranza.',
            ],
            'asistencia' => [
                'module' => 'Reporte gerencial: asistencia y horas pico',
                'description' => 'Análisis de afluencia por día de la semana y franja horaria para identificar horas pico y frecuencia de visita por socio.',
            ],
            'retencion' => [
                'module' => 'Reporte gerencial: retención y bajas de miembros',
                'description' => 'Indicadores de tasa de renovación, socios nuevos vs. inactivos y detección temprana de deserción.',
            ],
            'ventas_pos' => [
                'module' => 'Reporte gerencial: ventas POS e inventario',
                'description' => 'Resumen de productos vendidos, márgenes, rotación de inventario y alertas de reposición de stock.',
            ],
            'entrenadores' => [
                'module' => 'Reporte gerencial: desempeño de entrenadores',
                'description' => 'Métricas de clases dictadas, asistencias por instructor, sesiones personalizadas y volumen generado por entrenador.',
            ],
        ];

        foreach ($reportsNeeded as $reportKey) {
            if ($reportKey === 'ventas_pos' && $sellsProducts === 'no') {
                continue;
            }

            if (isset($reportDefinitions[$reportKey])) {
                $phase1Items[] = self::item(
                    $reportDefinitions[$reportKey]['module'],
                    $reportDefinitions[$reportKey]['description'],
                    0.5
                );
            }
        }

        if (in_array('capacitacion_presencial', $trainingSupport, true)) {
            $phase1Items[] = self::item(
                'Capacitación del personal y puesta en marcha',
                'Sesiones prácticas presenciales con recepción y administración, acompañamiento en el arranque operativo y guías rápidas de uso.',
                1.5
            );
        } elseif (in_array('capacitacion_remota', $trainingSupport, true)) {
            $phase1Items[] = self::item(
                'Capacitación del personal y puesta en marcha',
                'Sesiones de inducción remota en vivo para el equipo operativo, cápsulas de video grabadas y soporte asistido durante el lanzamiento.',
                1.0
            );
        }

        // ─────────────────────── FASE 2: BANCOS, FISCAL, HARDWARE Y CLASES ───────────────────────
        $phase2Items = [];

        if (in_array('rfid', $accessMethods, true)) {
            $phase2Items[] = self::item(
                'Integración con tarjeta / pulsera RFID',
                'Asignación de códigos RFID por socio, lectura instantánea en recepción/controlador y bloqueo automático de credenciales vencidas o extraviadas.',
                3.0
            );
        }

        if (in_array('huella', $accessMethods, true)) {
            $phase2Items[] = self::item(
                'Integración con lector biométrico de huella',
                'Puente de integración con lector biométrico (ej. ZKTeco/SDK compatible) para enrolamiento de huellas y validación automática contra la vigencia de la membresía.',
                4.0
            );
        }

        if (in_array('torniquete', $accessMethods, true)) {
            $phase2Items[] = self::item(
                'Integración con torniquete o puerta magnética',
                'Servicio local/controlador para apertura automatizada de torniquete o cerradura electromagnética, registro de eventos de paso y control anti-passback.',
                5.0
            );
        }

        if (in_array('reservas_cupo', $groupClasses, true)) {
            $phase2Items[] = self::item(
                'Reserva de clases grupales con cupo máximo',
                'Calendario semanal de clases grupales (Zumba, Spinning, CrossFit, etc.), definición de aforo máximo, ventanas de cancelación y reserva por socio.',
                2.0
            );
        }

        if (in_array('lista_espera', $groupClasses, true)) {
            $phase2Items[] = self::item(
                'Lista de espera automática en clases grupales',
                'Cola automática de espera cuando una clase alcanza cupo lleno, con promoción automática y notificación inmediata al liberarse un lugar.',
                1.5
            );
        }

        if (in_array('check_in_clase', $groupClasses, true)) {
            $phase2Items[] = self::item(
                'Check-in de asistencia desde móvil del instructor',
                'Vista móvil optimizada para instructores que permite pasar asistencia en tiempo real, descontar sesiones de paquetes y cerrar la clase.',
                1.5
            );
        }

        if (in_array('agenda_pt', $trainersRoutines, true)) {
            $phase2Items[] = self::item(
                'Agenda de citas con entrenadores personales (PT)',
                'Gestión de disponibilidad por entrenador personal, agendamiento de sesiones 1-a-1, reprogramaciones y control de sesiones consumidas vs. pagadas.',
                2.0
            );
        }

        if (in_array('rutinas', $trainersRoutines, true)) {
            $phase2Items[] = self::item(
                'Asignación de rutinas de entrenamiento (ejercicios / videos)',
                'Biblioteca de ejercicios con enlaces a video, constructor de planes por días/grupos musculares y asignación personalizada por miembro.',
                2.5
            );
        }

        if (in_array('medidas_fisicas', $trainersRoutines, true)) {
            $phase2Items[] = self::item(
                'Seguimiento físico (peso, IMC, medidas y fotos de progreso)',
                'Registro periódico de evaluaciones antropométricas (peso, IMC, porcentaje de grasa, medidas corporales y fotos comparativas) con evolución histórica.',
                1.5
            );
        }

        if (in_array('turnos', $staffManagement, true)) {
            $phase2Items[] = self::item(
                'Gestión de turnos y horarios del personal',
                'Planificación semanal de turnos de recepción, limpieza y entrenadores con visibilidad de cobertura por horario.',
                1.0
            );
        }

        if (in_array('asistencia_personal', $staffManagement, true)) {
            $phase2Items[] = self::item(
                'Control de asistencia de empleados',
                'Marcaje de entrada y salida del personal, cálculo de horas trabajadas, retardos e inasistencias para respaldo administrativo.',
                1.5
            );
        }

        $hasNomina = in_array('nomina', $staffManagement, true);
        $hasComisiones = in_array('comisiones_entrenadores', $cashAndBilling, true);
        if ($hasNomina && $hasComisiones) {
            $phase2Items[] = self::item(
                'Cálculo de nómina y comisiones de entrenadores',
                'Liquidación periódica de sueldos base, horas/clases dictadas y comisiones porcentuales por ventas o sesiones de entrenamiento personalizado.',
                3.5
            );
        } elseif ($hasNomina || $hasComisiones) {
            $phase2Items[] = self::item(
                $hasComisiones ? 'Cálculo de comisiones de entrenadores' : 'Cálculo de pagos y nómina del personal',
                $hasComisiones
                    ? 'Reglas de comisión por clase dictada, paquete personalizado o referido con resumen liquidable por entrenador.'
                    : 'Cálculo periódico de pagos y nómina del personal integrado con turnos y asistencia registrada.',
                2.0
            );
        }

        if ($paymentVerification === 'automatica') {
            $phase2Items[] = self::item(
                'Conciliación bancaria automática Pago Móvil / transferencias',
                'Integración con API bancaria / notificaciones de banco para validación automática por referencia, monto y fecha de Pago Móvil y transferencias con activación inmediata.',
                7.0
            );
        } elseif ($paymentVerification === 'capture') {
            $phase2Items[] = self::item(
                'Validación de comprobantes (capture) de Pago Móvil y transferencias',
                'Bandeja de comprobantes cargados por los miembros con referencia, banco, monto y flujo de aprobación/rechazo en un clic desde recepción.',
                2.0
            );
        }

        if (in_array('pasarela_online', $paymentMethods, true)) {
            $phase2Items[] = self::item(
                'Integración con pasarela de pagos online',
                'Conexión segura mediante webhooks y checkout con pasarela de pagos online para cobros con tarjeta y confirmación automática de renovaciones.',
                4.0
            );
        }

        if (in_array('whatsapp_business', $integrations, true) || in_array('whatsapp', $autoReminders, true)) {
            $phase2Items[] = self::item(
                'Integración WhatsApp Business API y recordatorios automáticos',
                'Conexión oficial a WhatsApp Business API (Meta) con plantillas aprobadas para recordatorios automáticos de vencimiento, bienvenida, recibos y cumpleaños.',
                4.0
            );
        } elseif (in_array('email', $autoReminders, true)) {
            $phase2Items[] = self::item(
                'Recordatorios automáticos por correo electrónico',
                'Envío programado de correos transaccionales de bienvenida, recibos de pago y avisos previos al vencimiento de membresía.',
                1.0
            );
        }

        if (in_array('facturacion_fiscal', $cashAndBilling, true)) {
            $fiscalDetail = filled($answers['fiscal_provider'] ?? null)
                ? ' Proveedor referido: ' . trim((string) $answers['fiscal_provider']) . '.'
                : '';
            $phase2Items[] = self::item(
                'Facturación fiscal SENIAT (máquina fiscal / imprenta digital)',
                'Integración con protocolo de impresora fiscal o API de imprenta digital autorizada SENIAT para emisión de facturas, notas de crédito y reportes fiscales.' . $fiscalDetail,
                6.0
            );
        }

        if ($igtf === 'si') {
            $phase2Items[] = self::item(
                'Cálculo y control de IGTF (3%) en divisas',
                'Cálculo automático del 3% de IGTF sobre pagos recibidos en efectivo en divisas, desglose en comprobantes y reporte tributario acumulado.',
                1.0
            );
        }

        if ($sellsProducts === 'si' && ! $hasRestaurantUnit && ! $hasRetailUnit) {
            if ($inventoryControl === 'avanzado') {
                $phase2Items[] = self::item(
                    'Punto de Venta (POS) e inventario',
                    'Módulo POS completo en recepción con catálogo de productos/servicios, control avanzado de inventario, proveedores, costos, lotes/vencimientos y kardex.',
                    7.0
                );
            } else {
                $phase2Items[] = self::item(
                    'Punto de Venta (POS) e inventario',
                    'Módulo POS en recepción para venta de bebidas, suplementos, accesorios o alquileres, con control de stock básico, entradas/salidas y alertas de mínimo.',
                    4.0
                );
            }
        }

        if ($hasRestaurantUnit) {
            $phase2Items[] = self::item(
                'Unidad Restaurante: POS táctil y comandas de cocina/barra',
                'Punto de venta táctil optimizado para restaurante y cafetería del club, toma rápida de pedidos, cuentas abiertas/mesas y envío en tiempo real de comandas a cocina y barra.',
                8.0
            );
            $phase2Items[] = self::item(
                'Unidad Restaurante: Recetas / escandallo e inventario avanzado de insumos con vencimientos',
                'Definición de recetas y escandallos por plato/bebida con descuento automático de insumos al vender, control de lotes, fechas de vencimiento y compras a proveedores.',
                7.0
            );
            $phase2Items[] = self::item(
                'Unidad Restaurante: Reportes de ventas por turno, platos más vendidos y mermas',
                'Analítica operativa de restaurante por turno y cajero, ranking de platos y bebidas más vendidos, márgenes de contribución y registro/auditoría de mermas.',
                4.0
            );
        }

        if ($hasRetailUnit) {
            $phase2Items[] = self::item(
                'Unidad Tienda de Ropa / Retail: Catálogo con variantes y código de barras/etiquetas',
                'Gestión de catálogo retail con matriz de variantes (talla, color, modelo), generación e impresión de códigos de barras/etiquetas y cobro ágil en POS con lector.',
                8.0
            );
            $phase2Items[] = self::item(
                'Unidad Tienda de Ropa / Retail: Compras, costos, márgenes, cambios/devoluciones y conteo físico',
                'Flujo completo de órdenes de compra a proveedores, cálculo de costos y márgenes de ganancia, gestión de cambios/devoluciones de prendas y toma de inventario físico.',
                7.0
            );
            $phase2Items[] = self::item(
                'Unidad Tienda de Ropa / Retail: Reportes de rotación de mercancía y stock crítico',
                'Reportes gerenciales de rotación por SKU, talla y color, detección de mercancía de lento movimiento y alertas automáticas de reposición por stock crítico.',
                4.0
            );
        }

        // ─────────────────────── FASE 3: APP MÓVIL, OFFLINE Y ESCALA ───────────────────────
        $phase3Items = [];

        $hasNativeApp = in_array('app_nativa', $platforms, true);
        if ($hasNativeApp) {
            $phase3Items[] = self::item(
                'App Móvil (Android + iOS): estructura base, login, recuperación y perfil',
                'Desarrollo multiplataforma (Android + iOS), autenticación JWT segura, recuperación de contraseña, gestión de perfil del socio y arquitectura de consumo API.',
                8.0
            );

            $effectiveMobileFeatures = $mobileAppFeatures !== []
                ? $mobileAppFeatures
                : self::DEFAULT_MOBILE_APP_FEATURES;

            if (in_array('carnet_qr', $effectiveMobileFeatures, true)) {
                $phase3Items[] = self::item(
                    'App Móvil: carnet digital con código QR y estado de membresía',
                    'Pantalla de carnet digital dinámico con código QR para check-in rápido, indicador visual de estatus activo/vencido y días restantes del plan.',
                    3.0
                );
            }

            if (in_array('historial_pagos', $effectiveMobileFeatures, true)) {
                $phase3Items[] = self::item(
                    'App Móvil: historial de pagos, vencimientos y subida de capture (Pago Móvil)',
                    'Consulta de historial de pagos y recibos, visualización de próximo vencimiento y formulario para reportar Pago Móvil adjuntando comprobante (capture).',
                    4.0
                );
            }

            if (in_array('reserva_clases', $effectiveMobileFeatures, true)) {
                $phase3Items[] = self::item(
                    'App Móvil: reserva de clases grupales y lista de espera',
                    'Explorador de horarios de clases grupales, reserva y cancelación en un toque, consulta de cupos en vivo e inscripción a lista de espera.',
                    4.0
                );
            }

            if (in_array('rutinas_progreso', $effectiveMobileFeatures, true)) {
                $phase3Items[] = self::item(
                    'App Móvil: visualización de rutinas asignadas y gráficas de progreso físico',
                    'Vista interactiva de rutinas asignadas por el entrenador (series, repeticiones y videos) junto a gráficas históricas de peso, IMC y medidas corporales.',
                    5.0
                );
            }

            if ($brandedApp === 'si') {
                $phase3Items[] = self::item(
                    'Personalización de App con marca propia y publicación en Google Play / App Store',
                    'Branding integral (ícono, splash screen, paleta de colores y nombre propio), compilación de builds firmados y gestión del proceso de publicación en Google Play y App Store.',
                    4.0
                );
            }

            if (in_array('push', $autoReminders, true)) {
                $phase3Items[] = self::item(
                    'Notificaciones Push en App móvil (vencimientos, pagos y clases)',
                    'Integración con Firebase Cloud Messaging / APNs para envío de alertas push automáticas de vencimientos, aprobación de pagos y recordatorios de clases.',
                    2.0
                );
            }
        }

        if (in_array('pwa_miembros', $platforms, true)) {
            $phase3Items[] = self::item(
                'Portal web / PWA para miembros',
                'Aplicación web progresiva instalable (sin pasar por tiendas) donde los socios consultan su membresía, carnet QR, historial de pagos y reservas desde el navegador.',
                6.0
            );
        }

        if (in_array('autoinscripcion', $platforms, true)) {
            $phase3Items[] = self::item(
                'Portal público de autoinscripción y pagos online',
                'Landing pública con catálogo de planes, registro guiado de nuevos socios, aceptación de términos y pago inicial en línea.',
                4.0
            );
        }

        if (in_array('modo_offline', $integrations, true)) {
            $phase3Items[] = self::item(
                'Modo offline y respaldo local sin internet',
                'Caché local de socios activos y cola de sincronización automática para continuar validando entradas y registrando cobros ante fallas de internet.',
                8.0
            );
        }

        if (in_array('multi_sucursal', $integrations, true) || ($branchesCount !== '' && $branchesCount !== '1')) {
            $phase3Items[] = self::item(
                'Gestión multi-sucursal consolidada',
                'Arquitectura multi-sede con cajas, horarios y accesos segregados por sucursal, membresías multi-sede y reportes gerenciales consolidados.',
                5.0
            );
        }

        if (in_array('contabilidad', $integrations, true)) {
            $phase3Items[] = self::item(
                'Exportación de datos para contabilidad / contador',
                'Generación de archivos estructurados (Excel/CSV) de ingresos, retenciones, IGTF, egresos y libro de ventas listos para importación contable.',
                2.0
            );
        }

        // ─────────────────────── FASE 4: APP EJECUTIVA DEL DUEÑO (TIEMPO REAL) ───────────────────────
        $phase4Items = [];

        if ($hasOwnerApp) {
            $phase4Items[] = self::item(
                'App Ejecutiva del Dueño (React Native iOS + Android): base, push y WebSockets en vivo',
                'Aplicación móvil nativa multiplataforma (iOS y Android) con autenticación segura para gerencia, notificaciones push (FCM/APNs) y streaming de eventos en vivo mediante Laravel Reverb.',
                14.0
            );
            $phase4Items[] = self::item(
                'App Ejecutiva: Dashboard consolidado por unidad de negocio (USD/Bs), aforo y alertas de caja',
                'Tablero ejecutivo en tiempo real segmentado por unidad (Gimnasio, Restaurante, Tienda), ingresos en USD/Bs, contador de aforo en vivo y alertas inmediatas de cierres o descuadres de caja.',
                8.0
            );
            $phase4Items[] = self::item(
                'App Ejecutiva: Gráficas gerenciales y publicación en tiendas (App Store / Google Play)',
                'Visualización interactiva de tendencias de ventas, morosidad de socios, top productos/platos y stock crítico, incluyendo compilación y publicación en Apple App Store y Google Play.',
                10.0
            );
        }

        // ───────────────────────── ENSAMBLAR FASES ─────────────────────────
        $phases = [];

        $phase1Hours = self::sumHours($phase1Items);
        $phases[] = [
            'name' => 'Fase 1: MVP Operativo',
            'description' => 'Puesta en marcha rápida del núcleo operativo: gestión de miembros, planes, check-in, tasa BCV, caja diaria, reportes gerenciales y capacitación.',
            'weeks' => self::estimateWeeks($phase1Hours, 17.5, 1.0, 2.0),
            'included' => true,
            'items' => $phase1Items,
        ];

        if ($phase2Items !== []) {
            $phase2Hours = self::sumHours($phase2Items);
            $phase2Description = 'Automatización avanzada de operación: conciliación bancaria, facturación fiscal SENIAT, integración de hardware, clases grupales, entrenadores, WhatsApp y POS.';
            if ($hasRestaurantUnit || $hasRetailUnit) {
                $phase2Description .= ' Incluye módulos especializados para unidades de negocio adicionales.';
            }

            $phases[] = [
                'name' => 'Fase 2: Bancos, Fiscal, Hardware y Clases',
                'description' => $phase2Description,
                'weeks' => self::estimateWeeks($phase2Hours, 16.7, 0.5, ($hasRestaurantUnit || $hasRetailUnit) ? 5.0 : 3.0),
                'included' => true,
                'items' => $phase2Items,
            ];
        }

        if ($phase3Items !== []) {
            $phase3Hours = self::sumHours($phase3Items);
            $phases[] = [
                'name' => 'Fase 3: App Móvil, Offline y Escala',
                'description' => 'Experiencia digital para miembros y continuidad operativa: App móvil nativa (Android/iOS), portal web/PWA, modo offline, multi-sucursal y contabilidad.',
                'weeks' => self::estimateWeeks($phase3Hours, 18.3, 0.5, 3.0),
                'included' => true,
                'items' => $phase3Items,
            ];
        }

        if ($phase4Items !== []) {
            $phase4Hours = self::sumHours($phase4Items);
            $phases[] = [
                'name' => 'Fase 4: App Ejecutiva del Dueño (Tiempo Real)',
                'description' => 'Control gerencial en tiempo real desde React Native (iOS/Android) con Laravel Reverb: ventas consolidadas por unidad de negocio, aforo en vivo, alertas de caja y analítica ejecutiva.',
                'weeks' => self::estimateWeeks($phase4Hours, 16.0, 1.0, 3.0),
                'included' => true,
                'items' => $phase4Items,
            ];
        }

        // ───────────────────── EXCLUSIONES Y COSTOS EXTERNOS ─────────────────────
        $externalCosts = [
            [
                'concept' => 'Hosting en la nube, base de datos, respaldos diarios y soporte técnico',
                'cost' => '$50 / mes',
                'notes' => 'Servicio mensual recurrente a partir de la puesta en marcha. Incluye servidor productivo, respaldos automáticos, monitoreo y soporte por WhatsApp.',
            ],
        ];

        $hasHardware = array_intersect(['rfid', 'huella', 'torniquete'], $accessMethods) !== []
            || in_array('recibo_termico', $cashAndBilling, true);
        if ($hasHardware) {
            $externalCosts[] = [
                'concept' => 'Hardware físico (torniquetes, lectores biométricos/RFID, impresoras térmicas, PC/tablets)',
                'cost' => 'Cotizado aparte / provisto por el cliente',
                'notes' => 'La propuesta cubre únicamente el desarrollo e integración de software. La compra, instalación física, cableado y mantenimiento de equipos corre por cuenta del cliente.',
            ];
        }

        if ($hasNativeApp || $hasOwnerApp) {
            $externalCosts[] = [
                'concept' => 'Cuentas de desarrollador en tiendas (Apple App Store y Google Play)',
                'cost' => 'Apple $99/año + Google $25 (pago único)',
                'notes' => 'Licencias pagadas directamente por el cliente a Apple y Google para mantener la titularidad y publicación bajo su marca.',
            ];
        }

        if ($hasNativeApp) {
            $externalCosts[] = [
                'concept' => 'Exclusiones explícitas de la App Móvil',
                'cost' => 'Fuera de alcance',
                'notes' => 'La App Móvil no incluye red social/chat interno, streaming de video en vivo, integración con relojes inteligentes/GPS ni pagos nativos Apple Pay / Google Pay.',
            ];
        }

        if (in_array('whatsapp_business', $integrations, true) || in_array('whatsapp', $autoReminders, true)) {
            $externalCosts[] = [
                'concept' => 'Consumo de conversaciones de WhatsApp Business API (Meta)',
                'cost' => 'Según consumo (facturación directa de Meta)',
                'notes' => 'El costo por plantilla o conversación enviada se factura directamente al método de pago del cliente en Meta Business.',
            ];
        }

        if (in_array('facturacion_fiscal', $cashAndBilling, true)) {
            $externalCosts[] = [
                'concept' => 'Equipo fiscal SENIAT o licenciamiento de imprenta digital autorizada',
                'cost' => 'Según proveedor fiscal autorizado',
                'notes' => 'Adquisición de máquina fiscal, memorias fiscales o planes de documentos digitales ante el proveedor homologado por el SENIAT.',
            ];
        }

        // ───────────────────────── ALERTAS / INCONSISTENCIAS ─────────────────────────
        $warnings = [];

        if ($branchesCount === '1' && in_array('multi_sucursal', $integrations, true)) {
            $warnings[] = 'Inconsistencia detectada: el cliente indicó operar 1 sola sede, pero seleccionó gestión multi-sucursal. Confirmar si proyecta abrir nuevas sedes a corto plazo o si puede excluirse de Fase 3.';
        }

        if ($sellsProducts === 'no' && in_array('ventas_pos', $reportsNeeded, true)) {
            $warnings[] = 'Inconsistencia detectada: el cliente indicó que NO vende productos adicionales (POS), pero marcó el reporte de Ventas POS e inventario. Se omitió automáticamente del cálculo.';
        }

        if ($igtf === 'no_sabe' && in_array('facturacion_fiscal', $cashAndBilling, true)) {
            $warnings[] = 'Validación fiscal pendiente: el cliente requiere facturación fiscal SENIAT pero indicó "No sabe" respecto al cobro de IGTF (3%) en divisas. Confirmar con su contador antes de iniciar Fase 2.';
        }

        $clientName = $survey->prospectClient?->name ?? $survey->title;

        return [
            'title' => 'Propuesta Técnica y Económica — ' . $clientName,
            'commercial_model' => $commercialModel,
            'hourly_rate' => round(max(0.0, $hourlyRate), 2),
            'monthly_support_fee' => 50.00,
            'phases' => $phases,
            'external_costs' => $externalCosts,
            'warnings' => $warnings,
            'payment_terms' => 'Pago por fase ejecutada: 50% al iniciar cada fase y 50% contra entrega y validación funcional de la misma. Validez de la propuesta: 15 días calendario.',
        ];
    }

    public static function createQuoteFromSurvey(ClientSurvey $survey, float $hourlyRate = 20.0): ClientQuote
    {
        $survey->loadMissing('prospectClient');
        $calculated = self::calculate($survey, $hourlyRate);

        $quote = ClientQuote::create([
            'client_survey_id' => $survey->id,
            'prospect_client_id' => $survey->prospect_client_id,
            'title' => $calculated['title'],
            'status' => ClientQuote::STATUS_DRAFT,
            'commercial_model' => $calculated['commercial_model'],
            'hourly_rate' => $calculated['hourly_rate'],
            'discount_pct' => 0.00,
            'monthly_support_fee' => $calculated['monthly_support_fee'],
            'phases' => $calculated['phases'],
            'external_costs' => $calculated['external_costs'],
            'warnings' => $calculated['warnings'],
            'payment_terms' => $calculated['payment_terms'],
            'valid_until' => now()->addDays(15),
        ]);

        if ($survey->status !== ClientSurvey::STATUS_QUOTED) {
            $survey->status = ClientSurvey::STATUS_QUOTED;
            $survey->saveQuietly();
        }

        return $quote;
    }

    public static function buildWhatsappText(ClientQuote $quote): string
    {
        $quote->loadMissing('prospectClient');

        $clientName = $quote->prospectClient?->name ?? 'Cliente';
        $hourlyRate = (float) $quote->hourly_rate;
        $phases = is_array($quote->phases) ? $quote->phases : [];

        $lines = [];
        $lines[] = "*PROPUESTA TÉCNICA Y ECONÓMICA ({$quote->quote_number})*";
        $lines[] = "Cliente: *{$clientName}*";
        $lines[] = "Proyecto: {$quote->title}";
        $lines[] = '';
        $lines[] = '*Resumen por Fases:*';

        foreach ($phases as $phase) {
            if (! is_array($phase)) {
                continue;
            }

            $phaseIncluded = array_key_exists('included', $phase)
                ? filter_var($phase['included'], FILTER_VALIDATE_BOOLEAN)
                : true;

            if (! $phaseIncluded) {
                continue;
            }

            $phaseHours = 0.0;
            $includedItemsCount = 0;

            foreach (is_array($phase['items'] ?? null) ? $phase['items'] : [] as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $itemIncluded = array_key_exists('included', $item)
                    ? filter_var($item['included'], FILTER_VALIDATE_BOOLEAN)
                    : true;

                if (! $itemIncluded) {
                    continue;
                }

                $phaseHours += max(0.0, (float) ($item['hours'] ?? 0));
                $includedItemsCount++;
            }

            if ($phaseHours <= 0) {
                continue;
            }

            $phaseTotal = round($phaseHours * $hourlyRate, 2);
            $weeks = number_format((float) ($phase['weeks'] ?? 0), 1);
            $hoursFmt = number_format($phaseHours, 1);
            $amountFmt = number_format($phaseTotal, 2);
            $name = (string) ($phase['name'] ?? 'Fase');

            $lines[] = "• *{$name}* ({$weeks} sem | {$includedItemsCount} módulos | {$hoursFmt} h): *\${$amountFmt} USD*";
        }

        $lines[] = '';
        $lines[] = '⏱ *Esfuerzo total:* ' . number_format((float) $quote->total_hours, 1) . ' horas (~' . number_format((float) $quote->total_weeks, 1) . ' semanas)';

        if ((float) $quote->discount_amount > 0) {
            $lines[] = '💵 *Subtotal:* $' . number_format((float) $quote->subtotal, 2) . ' USD';
            $lines[] = '🏷 *Descuento (' . number_format((float) $quote->discount_pct, 1) . '%):* -$' . number_format((float) $quote->discount_amount, 2) . ' USD';
        }

        $lines[] = '✅ *Inversión Total:* *$' . number_format((float) $quote->total, 2) . ' USD*';

        if ((float) $quote->monthly_support_fee > 0) {
            $lines[] = '☁️ *Hosting + Soporte mensual:* $' . number_format((float) $quote->monthly_support_fee, 2) . ' USD/mes';
        }

        if ($quote->valid_until !== null) {
            $lines[] = '📅 *Válida hasta:* ' . $quote->valid_until->format('d/m/Y');
        }

        if (filled($quote->payment_terms)) {
            $lines[] = '';
            $lines[] = '_Condiciones:_ ' . trim((string) $quote->payment_terms);
        }

        return implode("\n", $lines);
    }

    /**
     * @return array{module: string, description: string, hours: float, included: bool}
     */
    private static function item(string $module, string $description, float $hours): array
    {
        return [
            'module' => $module,
            'description' => $description,
            'hours' => $hours,
            'included' => true,
        ];
    }

    /**
     * @param  mixed  $value
     * @return array<int, string>
     */
    private static function asArray(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_values(array_map('strval', $value));
    }

    /**
     * @param  array<int, array{hours: float}>  $items
     */
    private static function sumHours(array $items): float
    {
        $total = 0.0;
        foreach ($items as $item) {
            $total += (float) ($item['hours'] ?? 0);
        }

        return round($total, 2);
    }

    private static function containsAny(string $haystack, array $needles): bool
    {
        if ($haystack === '') {
            return false;
        }

        foreach ($needles as $needle) {
            if ($needle !== '' && str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }

    private static function estimateWeeks(float $hours, float $hoursPerWeek, float $minWeeks, float $maxWeeks): float
    {
        if ($hours <= 0) {
            return 0.0;
        }

        $raw = $hours / $hoursPerWeek;
        $roundedHalf = round($raw * 2) / 2;

        return max($minWeeks, min($maxWeeks, $roundedHalf));
    }
}
