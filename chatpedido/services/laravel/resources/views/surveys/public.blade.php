@php
    $client = $survey->prospectClient;
    $template = $survey->template;
    $greetingName = trim((string) ($client?->contact_name ?: $client?->name ?: ''));
    $groupsList = is_array($groups ?? null) ? array_values($groups) : [];
    $totalSteps = count($groupsList);
    $initialAnswers = is_array($answers ?? null) ? $answers : [];
    $isDisabled = (bool) ($disabled ?? false);
    $submittedAtFormatted = $survey->submitted_at ? $survey->submitted_at->format('d/m/Y H:i') : null;
    $storageKey = 'chatpedido_survey_' . ($survey->public_token ?? $survey->id ?? 'draft');
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#6135bc">
    <title>{{ $survey->title ?: 'Cuestionario' }} — Ing. Luis Carneiro</title>
    <style>
        :root {
            --brand: #6135bc;
            --brand-dark: #4c269c;
            --brand-soft: #f3effd;
            --brand-border: #d9cef5;
            --emerald: #10b981;
            --emerald-dark: #059669;
            --emerald-soft: #ecfdf5;
            --emerald-border: #a7f3d0;
            --bg: #faf9fc;
            --surface: #ffffff;
            --ink: #1a162b;
            --ink-soft: #3f3852;
            --muted: #665f74;
            --line: #e3deec;
            --line-strong: #cfc7df;
            --danger: #dc2626;
            --danger-soft: #fef2f2;
            --danger-border: #fecaca;
            --warn: #b45309;
            --warn-soft: #fffbeb;
            --warn-border: #fde68a;
            --radius-sm: 10px;
            --radius-md: 14px;
            --radius-lg: 18px;
            --shadow-sm: 0 1px 2px rgba(26, 22, 43, 0.05);
            --shadow-md: 0 4px 18px rgba(26, 22, 43, 0.06), 0 1px 3px rgba(26, 22, 43, 0.04);
            --font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, "Helvetica Neue", Arial, sans-serif;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            -webkit-text-size-adjust: 100%;
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: var(--font);
            background-color: var(--bg);
            color: var(--ink);
            line-height: 1.5;
            min-height: 100dvh;
            -webkit-font-smoothing: antialiased;
        }

        [hidden] {
            display: none !important;
        }

        .visually-hidden {
            position: absolute !important;
            width: 1px !important;
            height: 1px !important;
            padding: 0 !important;
            margin: -1px !important;
            overflow: hidden !important;
            clip-path: inset(50%) !important;
            white-space: nowrap !important;
            border: 0 !important;
        }

        /* Sticky Topbar */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--line);
        }

        .topbar-inner {
            max-width: 780px;
            margin: 0 auto;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            color: var(--ink);
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: -0.02em;
            flex-shrink: 0;
        }

        .brand-mark {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--brand) 0%, var(--brand-dark) 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 10px rgba(97, 53, 188, 0.28);
        }

        .save-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            border: 1px solid var(--line);
            background: var(--bg);
            color: var(--muted);
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
            max-width: 62%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .save-pill[data-state="saving"] {
            background: var(--brand-soft);
            border-color: var(--brand-border);
            color: var(--brand-dark);
        }

        .save-pill[data-state="saved"] {
            background: var(--emerald-soft);
            border-color: var(--emerald-border);
            color: var(--emerald-dark);
        }

        .save-pill[data-state="offline"],
        .save-pill[data-state="error"] {
            background: var(--warn-soft);
            border-color: var(--warn-border);
            color: var(--warn);
        }

        .save-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
            flex-shrink: 0;
        }

        .save-pill[data-state="saving"] .save-dot {
            animation: pulseDot 1s ease-in-out infinite;
        }

        @keyframes pulseDot {
            0%, 100% { opacity: 0.35; transform: scale(0.85); }
            50% { opacity: 1; transform: scale(1.15); }
        }

        /* Main Container */
        .page-wrap {
            max-width: 780px;
            margin: 0 auto;
            padding: 18px 14px 48px;
        }

        @media (min-width: 640px) {
            .page-wrap {
                padding: 28px 20px 64px;
            }
        }

        /* Hero / Greeting Card */
        .hero-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            padding: 20px 18px;
            box-shadow: var(--shadow-md);
            margin-bottom: 16px;
        }

        @media (min-width: 640px) {
            .hero-card {
                padding: 26px 28px;
            }
        }

        .hero-greeting {
            margin: 0 0 6px;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--brand);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .hero-title {
            margin: 0;
            font-size: 1.35rem;
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ink);
        }

        @media (min-width: 640px) {
            .hero-title {
                font-size: 1.6rem;
            }
        }

        .hero-subtitle {
            margin: 8px 0 0;
            font-size: 0.9rem;
            color: var(--muted);
        }

        .submitted-banner {
            margin-top: 14px;
            padding: 11px 14px;
            border-radius: var(--radius-sm);
            background: var(--emerald-soft);
            border: 1px solid var(--emerald-border);
            color: #065f46;
            font-size: 0.85rem;
            display: flex;
            align-items: flex-start;
            gap: 9px;
            line-height: 1.45;
        }

        .submitted-banner svg {
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* Progress Bar */
        .progress-block {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid var(--line);
        }

        .progress-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
            font-size: 0.84rem;
        }

        .progress-step-label {
            font-weight: 700;
            color: var(--ink);
        }

        .progress-pct {
            font-weight: 700;
            color: var(--brand);
            font-variant-numeric: tabular-nums;
        }

        .progress-track {
            width: 100%;
            height: 8px;
            border-radius: 999px;
            background: var(--brand-soft);
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--brand) 0%, #8356df 100%);
            transition: width 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Step Pills Navigation */
        .step-nav {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding: 4px 2px 10px;
            margin: 0 -2px 12px;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
            scroll-snap-type: x proximity;
        }

        .step-nav::-webkit-scrollbar {
            display: none;
        }

        @media (min-width: 640px) {
            .step-nav {
                flex-wrap: wrap;
                overflow-x: visible;
                padding-bottom: 4px;
            }
        }

        .step-pill {
            appearance: none;
            border: 1px solid var(--line);
            background: var(--surface);
            color: var(--ink-soft);
            border-radius: 999px;
            padding: 9px 14px;
            min-height: 40px;
            font-family: inherit;
            font-size: 0.84rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            white-space: nowrap;
            flex-shrink: 0;
            scroll-snap-align: start;
            transition: all 0.18s ease;
            box-shadow: var(--shadow-sm);
        }

        .step-pill:hover {
            border-color: var(--brand-border);
            color: var(--brand-dark);
        }

        .step-pill:focus-visible {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }

        .step-pill-num {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--bg);
            border: 1px solid var(--line-strong);
            color: var(--muted);
            font-size: 0.74rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .step-pill.is-active {
            background: var(--brand);
            border-color: var(--brand);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(97, 53, 188, 0.26);
        }

        .step-pill.is-active .step-pill-num {
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.35);
            color: #ffffff;
        }

        .step-pill.is-visited:not(.is-active) {
            background: var(--brand-soft);
            border-color: var(--brand-border);
            color: var(--brand-dark);
        }

        .step-pill.is-visited:not(.is-active) .step-pill-num {
            background: var(--emerald);
            border-color: var(--emerald);
            color: #ffffff;
        }

        /* Section Cards */
        .step-panel {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .section-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            padding: 20px 16px;
            box-shadow: var(--shadow-sm);
        }

        @media (min-width: 640px) {
            .section-card {
                padding: 26px 28px;
            }
        }

        .section-header {
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--line);
        }

        .section-title {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.015em;
        }

        .section-desc {
            margin: 6px 0 0;
            font-size: 0.88rem;
            color: var(--muted);
            line-height: 1.5;
        }

        .fields-stack {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        /* Field Styling */
        .field-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .field-fieldset {
            border: 0;
            padding: 0;
            margin: 0;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .field-label,
        .field-legend {
            display: block;
            padding: 0;
            font-size: 0.94rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.4;
        }

        .field-help {
            display: block;
            font-size: 0.81rem;
            color: var(--muted);
            line-height: 1.45;
            margin-top: 2px;
        }

        /* Inputs, Selects, Textareas */
        .form-control {
            width: 100%;
            min-height: 46px;
            padding: 11px 14px;
            border: 1.5px solid var(--line-strong);
            border-radius: var(--radius-sm);
            background: var(--surface);
            color: var(--ink);
            font-family: inherit;
            font-size: 1rem; /* >=16px prevents iOS Safari zoom on focus */
            line-height: 1.45;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
        }

        .form-control::placeholder {
            color: #9b93ab;
        }

        .form-control:hover {
            border-color: #b7aad1;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3.5px rgba(97, 53, 188, 0.15);
        }

        .form-control:is(:user-invalid, .user-invalid-fallback) {
            border-color: var(--danger);
            background-color: var(--danger-soft);
        }

        select.form-control {
            appearance: none;
            padding-right: 40px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='%23665f74' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 13px center;
            cursor: pointer;
        }

        textarea.form-control {
            field-sizing: content;
            width: 100%;
            height: auto;
            min-height: 98px;
            max-height: 360px;
            resize: vertical;
        }

        /* Radio Pill Buttons */
        .radio-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .pill-option {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            min-height: 44px;
            padding: 10px 15px;
            border-radius: 999px;
            border: 1.5px solid var(--line-strong);
            background: var(--surface);
            color: var(--ink-soft);
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
            transition: all 0.16s ease;
        }

        .pill-option:hover {
            border-color: var(--brand);
            background: #faf8ff;
        }

        .pill-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
            margin: 0;
            pointer-events: none;
        }

        .pill-dot {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid var(--line-strong);
            background: var(--surface);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.16s ease;
        }

        .pill-dot::after {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ffffff;
            transform: scale(0);
            transition: transform 0.15s ease;
        }

        .pill-option:has(input:focus-visible) {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }

        .pill-option:has(input:checked),
        .pill-option.is-checked {
            border-color: var(--brand);
            background: var(--brand-soft);
            color: var(--brand-dark);
            box-shadow: 0 2px 8px rgba(97, 53, 188, 0.12);
        }

        .pill-option:has(input:checked) .pill-dot,
        .pill-option.is-checked .pill-dot {
            border-color: var(--brand);
            background: var(--brand);
        }

        .pill-option:has(input:checked) .pill-dot::after,
        .pill-option.is-checked .pill-dot::after {
            transform: scale(1);
        }

        /* Checkbox Cards */
        .check-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 9px;
        }

        @media (min-width: 560px) {
            .check-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .check-card {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 11px;
            min-height: 48px;
            padding: 12px 14px;
            border-radius: var(--radius-md);
            border: 1.5px solid var(--line-strong);
            background: var(--surface);
            color: var(--ink-soft);
            font-size: 0.92rem;
            font-weight: 500;
            line-height: 1.38;
            cursor: pointer;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
            transition: all 0.16s ease;
        }

        .check-card:hover {
            border-color: var(--brand);
            background: #faf8ff;
        }

        .check-card input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
            margin: 0;
            pointer-events: none;
        }

        .check-box {
            width: 20px;
            height: 20px;
            margin-top: 1px;
            border-radius: 6px;
            border: 2px solid var(--line-strong);
            background: var(--surface);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #ffffff;
            transition: all 0.16s ease;
        }

        .check-box svg {
            width: 13px;
            height: 13px;
            opacity: 0;
            transform: scale(0.7);
            transition: all 0.15s ease;
        }

        .check-card:has(input:focus-visible) {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }

        .check-card:has(input:checked),
        .check-card.is-checked {
            border-color: var(--brand);
            background: var(--brand-soft);
            color: var(--brand-dark);
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(97, 53, 188, 0.11);
        }

        .check-card:has(input:checked) .check-box,
        .check-card.is-checked .check-box {
            border-color: var(--brand);
            background: var(--brand);
        }

        .check-card:has(input:checked) .check-box svg,
        .check-card.is-checked .check-box svg {
            opacity: 1;
            transform: scale(1);
        }

        /* Toggle Switch Card */
        .toggle-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            min-height: 54px;
            padding: 12px 16px;
            border-radius: var(--radius-md);
            border: 1.5px solid var(--line-strong);
            background: var(--surface);
            cursor: pointer;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
            transition: border-color 0.16s ease, background-color 0.16s ease;
        }

        .toggle-card:hover {
            border-color: var(--brand);
        }

        .toggle-card:has(input:focus-visible) {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }

        .toggle-card:has(input:checked),
        .toggle-card.is-checked {
            border-color: var(--brand);
            background: var(--brand-soft);
        }

        .toggle-text {
            font-size: 0.94rem;
            font-weight: 600;
            color: var(--ink);
        }

        .toggle-control {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .toggle-state-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--muted);
            min-width: 22px;
            text-align: right;
        }

        .toggle-card:has(input:checked) .toggle-state-label,
        .toggle-card.is-checked .toggle-state-label {
            color: var(--brand-dark);
        }

        .toggle-input {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
            margin: 0;
        }

        .toggle-track {
            width: 48px;
            height: 28px;
            border-radius: 999px;
            background: #d5cee3;
            padding: 3px;
            display: inline-flex;
            align-items: center;
            transition: background-color 0.2s ease;
        }

        .toggle-thumb {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.22);
            transform: translateX(0);
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .toggle-card:has(input:checked) .toggle-track,
        .toggle-card.is-checked .toggle-track {
            background: var(--brand);
        }

        .toggle-card:has(input:checked) .toggle-thumb,
        .toggle-card.is-checked .toggle-thumb {
            transform: translateX(20px);
        }

        /* Bottom Action Bar */
        .wizard-actions {
            margin-top: 22px;
            padding: 16px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .btn {
            appearance: none;
            border: 1.5px solid transparent;
            border-radius: var(--radius-sm);
            min-height: 48px;
            padding: 12px 20px;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.16s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .btn:focus-visible {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }

        .btn:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .btn-secondary {
            background: var(--surface);
            border-color: var(--line-strong);
            color: var(--ink-soft);
        }

        .btn-secondary:hover:not(:disabled) {
            border-color: var(--brand-border);
            background: var(--brand-soft);
            color: var(--brand-dark);
        }

        .btn-primary {
            background: var(--brand);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(97, 53, 188, 0.28);
            margin-left: auto;
        }

        .btn-primary:hover:not(:disabled) {
            background: var(--brand-dark);
        }

        .btn-submit {
            background: var(--emerald);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.32);
            margin-left: auto;
        }

        .btn-submit:hover:not(:disabled) {
            background: var(--emerald-dark);
        }

        .btn-ghost {
            background: transparent;
            color: var(--brand);
            border-color: transparent;
            font-size: 0.88rem;
            min-height: 40px;
            padding: 8px 14px;
        }

        .btn-ghost:hover {
            background: var(--brand-soft);
        }

        @media (max-width: 480px) {
            .wizard-actions {
                padding: 14px;
            }
            .btn {
                padding: 12px 16px;
                font-size: 0.92rem;
            }
        }

        .submit-error-banner {
            margin-top: 14px;
            padding: 12px 14px;
            border-radius: var(--radius-sm);
            background: var(--danger-soft);
            border: 1px solid var(--danger-border);
            color: var(--danger);
            font-size: 0.88rem;
            font-weight: 600;
        }

        /* Status / Confirmation / Disabled Cards */
        .state-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            padding: 36px 22px;
            text-align: center;
            box-shadow: var(--shadow-md);
            max-width: 560px;
            margin: 32px auto;
        }

        @media (min-width: 640px) {
            .state-card {
                padding: 46px 36px;
            }
        }

        .state-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 18px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .state-icon--success {
            background: var(--emerald-soft);
            color: var(--emerald-dark);
            border: 1px solid var(--emerald-border);
        }

        .state-icon--disabled {
            background: var(--brand-soft);
            color: var(--brand);
            border: 1px solid var(--brand-border);
        }

        .state-title {
            margin: 0 0 10px;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.02em;
        }

        .state-text {
            margin: 0 auto;
            max-width: 44ch;
            font-size: 0.98rem;
            color: var(--muted);
            line-height: 1.6;
        }

        .state-actions {
            margin-top: 24px;
            display: flex;
            justify-content: center;
        }

        .page-footer {
            margin-top: 28px;
            text-align: center;
            font-size: 0.8rem;
            color: var(--muted);
        }

        .spinner {
            width: 17px;
            height: 17px;
            border: 2.5px solid rgba(255, 255, 255, 0.35);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand" aria-label="Ing. Luis Carneiro">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                    </svg>
                </span>
                <span>Ing. Luis Carneiro</span>
            </div>

            @if (! $isDisabled && $totalSteps > 0)
                <div id="autosaveStatus" class="save-pill" data-state="idle" role="status" aria-live="polite">
                    <span class="save-dot" aria-hidden="true"></span>
                    <span id="autosaveText">Autoguardado activo</span>
                </div>
            @endif
        </div>
    </header>

    <main class="page-wrap">
        @if ($isDisabled)
            <section class="state-card" aria-labelledby="disabled-title">
                <div class="state-icon state-icon--disabled" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
                <h1 id="disabled-title" class="state-title">Cuestionario no disponible</h1>
                <p class="state-text">
                    Este cuestionario ya no está disponible. Contacta a tu asesor para recibir un nuevo enlace.
                </p>
            </section>
        @else
            <div id="surveyWorkspace">
                <section class="hero-card" aria-labelledby="survey-title">
                    <p class="hero-greeting">
                        Hola{{ $greetingName !== '' ? ' ' . $greetingName : '' }}
                    </p>
                    <h1 id="survey-title" class="hero-title">{{ $survey->title ?: ($template?->name ?: 'Cuestionario de requerimientos') }}</h1>
                    @if ($template?->name && $template->name !== $survey->title)
                        <p class="hero-subtitle">{{ $template->name }}</p>
                    @endif

                    <div id="alreadySubmittedBanner" class="submitted-banner" @if (! $submittedAtFormatted) hidden @endif>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span>
                            Ya enviaste este cuestionario el <strong id="submittedAtLabel">{{ $submittedAtFormatted }}</strong>. Si lo necesitas, puedes actualizar tus respuestas y volver a enviarlo.
                        </span>
                    </div>

                    @if ($totalSteps > 0)
                        <div class="progress-block">
                            <div class="progress-meta">
                                <span id="progressStepText" class="progress-step-label">Paso 1 de {{ $totalSteps }}</span>
                                <span id="progressPctText" class="progress-pct">{{ (int) round(100 / $totalSteps) }}%</span>
                            </div>
                            <div
                                id="progressBar"
                                class="progress-track"
                                role="progressbar"
                                aria-label="Progreso del cuestionario"
                                aria-valuemin="1"
                                aria-valuemax="{{ $totalSteps }}"
                                aria-valuenow="1"
                            >
                                <div id="progressFill" class="progress-fill" style="width: {{ round(100 / $totalSteps, 2) }}%;"></div>
                            </div>
                        </div>
                    @endif
                </section>

                @if ($totalSteps > 1)
                    <nav class="step-nav" aria-label="Pasos del cuestionario" id="stepNav">
                        @foreach ($groupsList as $gIndex => $group)
                            <button
                                type="button"
                                class="step-pill {{ $gIndex === 0 ? 'is-active' : '' }}"
                                data-step-target="{{ $gIndex }}"
                                aria-current="{{ $gIndex === 0 ? 'step' : 'false' }}"
                            >
                                <span class="step-pill-num">{{ $gIndex + 1 }}</span>
                                <span>{{ $group['label'] ?? ('Paso ' . ($gIndex + 1)) }}</span>
                            </button>
                        @endforeach
                    </nav>
                @endif

                <form id="publicSurveyForm" novalidate>
                    @foreach ($groupsList as $gIndex => $group)
                        <div
                            class="step-panel"
                            data-step-panel="{{ $gIndex }}"
                            @if ($gIndex !== 0) hidden @endif
                        >
                            @foreach (($group['sections'] ?? []) as $sIndex => $section)
                                @php
                                    $fields = $section['fields'] ?? $section['questions'] ?? [];
                                @endphp
                                <section class="section-card">
                                    @if (! empty($section['title']) || ! empty($section['description']))
                                        <div class="section-header">
                                            @if (! empty($section['title']))
                                                <h2 class="section-title">{{ $section['title'] }}</h2>
                                            @endif
                                            @if (! empty($section['description']))
                                                <p class="section-desc">{{ $section['description'] }}</p>
                                            @endif
                                        </div>
                                    @endif

                                    <div class="fields-stack">
                                        @foreach ($fields as $field)
                                            @php
                                                if (! is_array($field) || empty($field['key'])) {
                                                    continue;
                                                }
                                                $key = (string) $field['key'];
                                                $label = (string) ($field['label'] ?? $key);
                                                $type = (string) ($field['type'] ?? 'text');
                                                $options = is_array($field['options'] ?? null) ? $field['options'] : [];
                                                $placeholder = isset($field['placeholder']) && trim((string) $field['placeholder']) !== ''
                                                    ? trim((string) $field['placeholder'])
                                                    : null;
                                                $visibleIf = is_array($field['visible_if'] ?? null) ? $field['visible_if'] : null;
                                                $optionVisibleIf = is_array($field['option_visible_if'] ?? null) ? $field['option_visible_if'] : [];
                                                $value = $initialAnswers[$key] ?? null;
                                                $fieldId = 'field_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $key);
                                                $helpId = $placeholder ? ('help_' . $fieldId) : null;
                                            @endphp

                                            <div
                                                class="field-group"
                                                data-field-wrapper="{{ $key }}"
                                                @if ($visibleIf) data-visible-if='@json($visibleIf)' @endif
                                            >
                                                @if ($type === 'select')
                                                    <label class="field-label" for="{{ $fieldId }}">{{ $label }}</label>
                                                    <select
                                                        id="{{ $fieldId }}"
                                                        name="{{ $key }}"
                                                        class="form-control"
                                                        data-field-key="{{ $key }}"
                                                        data-field-type="select"
                                                        @if ($helpId) aria-describedby="{{ $helpId }}" @endif
                                                    >
                                                        <option value="">Selecciona una opción...</option>
                                                        @foreach ($options as $optKey => $optLabel)
                                                            @php
                                                                $optKeyStr = (string) $optKey;
                                                                $optRule = $optionVisibleIf[$optKeyStr] ?? null;
                                                            @endphp
                                                            <option
                                                                value="{{ $optKeyStr }}"
                                                                @selected((string) ($value ?? '') === $optKeyStr)
                                                                @if (is_array($optRule)) data-option-visible-if='@json($optRule)' @endif
                                                            >{{ $optLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                    @if ($placeholder)
                                                        <small id="{{ $helpId }}" class="field-help">{{ $placeholder }}</small>
                                                    @endif

                                                @elseif ($type === 'radio')
                                                    <fieldset class="field-fieldset" @if ($helpId) aria-describedby="{{ $helpId }}" @endif>
                                                        <legend class="field-legend">{{ $label }}</legend>
                                                        <div class="radio-pills">
                                                            @foreach ($options as $optKey => $optLabel)
                                                                @php
                                                                    $optKeyStr = (string) $optKey;
                                                                    $isChecked = (string) ($value ?? '') === $optKeyStr && $value !== null && $value !== '';
                                                                    $optRule = $optionVisibleIf[$optKeyStr] ?? null;
                                                                @endphp
                                                                <label
                                                                    class="pill-option {{ $isChecked ? 'is-checked' : '' }}"
                                                                    data-option-wrapper="{{ $optKeyStr }}"
                                                                    @if (is_array($optRule)) data-option-visible-if='@json($optRule)' @endif
                                                                >
                                                                    <input
                                                                        type="radio"
                                                                        name="{{ $key }}"
                                                                        value="{{ $optKeyStr }}"
                                                                        data-field-key="{{ $key }}"
                                                                        data-field-type="radio"
                                                                        @checked($isChecked)
                                                                    >
                                                                    <span class="pill-dot" aria-hidden="true"></span>
                                                                    <span>{{ $optLabel }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                        @if ($placeholder)
                                                            <small id="{{ $helpId }}" class="field-help">{{ $placeholder }}</small>
                                                        @endif
                                                    </fieldset>

                                                @elseif ($type === 'checkbox_list')
                                                    @php
                                                        $selectedValues = is_array($value)
                                                            ? array_map('strval', $value)
                                                            : [];
                                                    @endphp
                                                    <fieldset class="field-fieldset" @if ($helpId) aria-describedby="{{ $helpId }}" @endif>
                                                        <legend class="field-legend">{{ $label }}</legend>
                                                        <div class="check-grid">
                                                            @foreach ($options as $optKey => $optLabel)
                                                                @php
                                                                    $optKeyStr = (string) $optKey;
                                                                    $isChecked = in_array($optKeyStr, $selectedValues, true);
                                                                    $optRule = $optionVisibleIf[$optKeyStr] ?? null;
                                                                @endphp
                                                                <label
                                                                    class="check-card {{ $isChecked ? 'is-checked' : '' }}"
                                                                    data-option-wrapper="{{ $optKeyStr }}"
                                                                    @if (is_array($optRule)) data-option-visible-if='@json($optRule)' @endif
                                                                >
                                                                    <input
                                                                        type="checkbox"
                                                                        name="{{ $key }}[]"
                                                                        value="{{ $optKeyStr }}"
                                                                        data-field-key="{{ $key }}"
                                                                        data-field-type="checkbox_list"
                                                                        @checked($isChecked)
                                                                    >
                                                                    <span class="check-box" aria-hidden="true">
                                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                                            <polyline points="20 6 9 17 4 12"/>
                                                                        </svg>
                                                                    </span>
                                                                    <span>{{ $optLabel }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                        @if ($placeholder)
                                                            <small id="{{ $helpId }}" class="field-help">{{ $placeholder }}</small>
                                                        @endif
                                                    </fieldset>

                                                @elseif ($type === 'toggle')
                                                    @php
                                                        $boolVal = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                                                    @endphp
                                                    <label class="toggle-card {{ $boolVal ? 'is-checked' : '' }}" for="{{ $fieldId }}">
                                                        <span class="toggle-text">{{ $label }}</span>
                                                        <span class="toggle-control">
                                                            <span class="toggle-state-label" data-toggle-label="{{ $key }}">{{ $boolVal ? 'Sí' : 'No' }}</span>
                                                            <input
                                                                id="{{ $fieldId }}"
                                                                type="checkbox"
                                                                role="switch"
                                                                class="toggle-input"
                                                                name="{{ $key }}"
                                                                data-field-key="{{ $key }}"
                                                                data-field-type="toggle"
                                                                @checked($boolVal)
                                                                @if ($helpId) aria-describedby="{{ $helpId }}" @endif
                                                            >
                                                            <span class="toggle-track" aria-hidden="true">
                                                                <span class="toggle-thumb"></span>
                                                            </span>
                                                        </span>
                                                    </label>
                                                    @if ($placeholder)
                                                        <small id="{{ $helpId }}" class="field-help">{{ $placeholder }}</small>
                                                    @endif

                                                @elseif ($type === 'textarea')
                                                    <label class="field-label" for="{{ $fieldId }}">{{ $label }}</label>
                                                    <textarea
                                                        id="{{ $fieldId }}"
                                                        name="{{ $key }}"
                                                        class="form-control"
                                                        rows="3"
                                                        data-field-key="{{ $key }}"
                                                        data-field-type="textarea"
                                                        @if ($placeholder) placeholder="{{ $placeholder }}" aria-describedby="{{ $helpId }}" @endif
                                                    >{{ is_scalar($value) ? (string) $value : '' }}</textarea>
                                                    @if ($placeholder)
                                                        <small id="{{ $helpId }}" class="field-help">{{ $placeholder }}</small>
                                                    @endif

                                                @elseif ($type === 'number')
                                                    <label class="field-label" for="{{ $fieldId }}">{{ $label }}</label>
                                                    <input
                                                        id="{{ $fieldId }}"
                                                        type="number"
                                                        inputmode="decimal"
                                                        step="any"
                                                        name="{{ $key }}"
                                                        class="form-control"
                                                        value="{{ is_scalar($value) ? (string) $value : '' }}"
                                                        data-field-key="{{ $key }}"
                                                        data-field-type="number"
                                                        @if ($placeholder) placeholder="{{ $placeholder }}" aria-describedby="{{ $helpId }}" @endif
                                                    >
                                                    @if ($placeholder)
                                                        <small id="{{ $helpId }}" class="field-help">{{ $placeholder }}</small>
                                                    @endif

                                                @elseif ($type === 'date')
                                                    <label class="field-label" for="{{ $fieldId }}">{{ $label }}</label>
                                                    <input
                                                        id="{{ $fieldId }}"
                                                        type="date"
                                                        name="{{ $key }}"
                                                        class="form-control"
                                                        value="{{ is_scalar($value) ? (string) $value : '' }}"
                                                        data-field-key="{{ $key }}"
                                                        data-field-type="date"
                                                        @if ($helpId) aria-describedby="{{ $helpId }}" @endif
                                                    >
                                                    @if ($placeholder)
                                                        <small id="{{ $helpId }}" class="field-help">{{ $placeholder }}</small>
                                                    @endif

                                                @else
                                                    <label class="field-label" for="{{ $fieldId }}">{{ $label }}</label>
                                                    <input
                                                        id="{{ $fieldId }}"
                                                        type="text"
                                                        name="{{ $key }}"
                                                        class="form-control"
                                                        value="{{ is_scalar($value) ? (string) $value : '' }}"
                                                        data-field-key="{{ $key }}"
                                                        data-field-type="text"
                                                        @if ($placeholder) placeholder="{{ $placeholder }}" aria-describedby="{{ $helpId }}" @endif
                                                    >
                                                    @if ($placeholder)
                                                        <small id="{{ $helpId }}" class="field-help">{{ $placeholder }}</small>
                                                    @endif
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </section>
                            @endforeach
                        </div>
                    @endforeach

                    <div id="submitErrorBanner" class="submit-error-banner" role="alert" hidden></div>

                    @if ($totalSteps > 0)
                        <div class="wizard-actions">
                            <button type="button" id="btnPrev" class="btn btn-secondary" hidden>
                                &larr; Anterior
                            </button>

                            <button type="button" id="btnNext" class="btn btn-primary" @if ($totalSteps <= 1) hidden @endif>
                                Siguiente &rarr;
                            </button>

                            <button type="submit" id="btnSubmit" class="btn btn-submit" @if ($totalSteps > 1) hidden @endif>
                                <span id="btnSubmitLabel">Enviar cuestionario</span>
                            </button>
                        </div>
                    @endif
                </form>
            </div>

            <section id="thankYouView" class="state-card" aria-labelledby="thanks-title" hidden>
                <div class="state-icon state-icon--success" aria-hidden="true">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <h1 id="thanks-title" class="state-title">¡Gracias! Recibimos tus respuestas correctamente.</h1>
                <p class="state-text">
                    Muy pronto te enviaremos tu propuesta detallada.
                </p>
                @php
                    $clientLabel = $survey->prospectClient?->name ?: ($survey->title ?: 'mi proyecto');
                    $notifyWhatsappUrl = 'https://wa.me/584248807465?text=' . rawurlencode(
                        'Hola Ing. Luis Carneiro, acabo de completar el cuestionario de requerimientos para ' . $clientLabel . '. Quedo atento a la propuesta.'
                    );
                @endphp
                <div class="state-actions" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 12px;">
                    <a
                        href="{{ $notifyWhatsappUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-submit"
                        style="background: #25D366; color: #ffffff; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.07 0C5.5 0 .16 5.34.16 11.91c0 2.1.55 4.15 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.74 1.47h.01c6.57 0 11.91-5.34 11.91-11.91 0-3.18-1.24-6.17-3.47-8.42Zm-8.45 18.32h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.89 9.89 0 0 1-1.52-5.25c0-5.47 4.45-9.92 9.93-9.92 2.65 0 5.14 1.03 7.01 2.91a9.86 9.86 0 0 1 2.9 7.02c0 5.47-4.45 9.92-9.9 9.88Zm5.44-7.43c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
                        </svg>
                        <span>Avisar al Ing. Luis Carneiro por WhatsApp</span>
                    </a>
                    <button type="button" id="btnReviewAnswers" class="btn btn-ghost">
                        Volver a revisar mis respuestas
                    </button>
                </div>
            </section>
        @endif

        <footer class="page-footer">
            <strong>Ing. Luis Carneiro</strong> · Tus respuestas se guardan de forma privada y segura.
        </footer>
    </main>

    @if (! $isDisabled && $totalSteps > 0)
        <script>
            (() => {
                const AUTOSAVE_URL = @json($autosaveUrl);
                const SUBMIT_URL = @json($submitUrl);
                const CSRF_TOKEN = @json(csrf_token());
                const STORAGE_KEY = @json($storageKey);
                const TOTAL_STEPS = {{ $totalSteps }};

                const initialAnswers = @json($initialAnswers);
                const answers = (initialAnswers && typeof initialAnswers === 'object' && !Array.isArray(initialAnswers))
                    ? { ...initialAnswers }
                    : {};

                const form = document.getElementById('publicSurveyForm');
                const workspace = document.getElementById('surveyWorkspace');
                const thankYouView = document.getElementById('thankYouView');
                const stepPanels = Array.from(document.querySelectorAll('[data-step-panel]'));
                const stepPills = Array.from(document.querySelectorAll('[data-step-target]'));
                const btnPrev = document.getElementById('btnPrev');
                const btnNext = document.getElementById('btnNext');
                const btnSubmit = document.getElementById('btnSubmit');
                const btnSubmitLabel = document.getElementById('btnSubmitLabel');
                const btnReviewAnswers = document.getElementById('btnReviewAnswers');
                const progressStepText = document.getElementById('progressStepText');
                const progressPctText = document.getElementById('progressPctText');
                const progressBar = document.getElementById('progressBar');
                const progressFill = document.getElementById('progressFill');
                const autosaveStatus = document.getElementById('autosaveStatus');
                const autosaveText = document.getElementById('autosaveText');
                const submitErrorBanner = document.getElementById('submitErrorBanner');
                const alreadySubmittedBanner = document.getElementById('alreadySubmittedBanner');
                const submittedAtLabel = document.getElementById('submittedAtLabel');

                let currentStep = 0;
                const visitedSteps = new Set([0]);
                let debounceTimer = null;
                let pendingSave = false;
                let isSaving = false;
                let isSubmitting = false;

                function formatLocalTime(date = new Date()) {
                    const hh = String(date.getHours()).padStart(2, '0');
                    const mm = String(date.getMinutes()).padStart(2, '0');
                    return `${hh}:${mm}`;
                }

                function setSaveIndicator(state, message) {
                    if (!autosaveStatus || !autosaveText) return;
                    autosaveStatus.dataset.state = state;
                    autosaveText.textContent = message;
                }

                function persistLocalBackup() {
                    try {
                        window.localStorage.setItem(STORAGE_KEY, JSON.stringify({
                            answers,
                            updatedAt: Date.now(),
                        }));
                    } catch (_) {}
                }

                function matchesRule(rule) {
                    if (!rule || typeof rule !== 'object' || !rule.field) {
                        return true;
                    }
                    const currentVal = answers[rule.field];

                    if (Array.isArray(rule.in)) {
                        const expected = rule.in.map((item) => String(item));
                        if (Array.isArray(currentVal)) {
                            return currentVal.some((v) => expected.includes(String(v)));
                        }
                        if (currentVal === null || currentVal === undefined || currentVal === '') {
                            return false;
                        }
                        if (typeof currentVal === 'boolean') {
                            return expected.includes(currentVal ? '1' : '0')
                                || expected.includes(String(currentVal));
                        }
                        return expected.includes(String(currentVal));
                    }

                    if ('equals' in rule) {
                        return String(currentVal ?? '') === String(rule.equals);
                    }

                    return true;
                }

                function parseRule(el, attrName) {
                    const raw = el.getAttribute(attrName);
                    if (!raw) return null;
                    try {
                        return JSON.parse(raw);
                    } catch (_) {
                        return null;
                    }
                }

                function evaluateVisibility() {
                    // 1. Field-level visible_if
                    document.querySelectorAll('[data-visible-if]').forEach((wrapper) => {
                        const rule = parseRule(wrapper, 'data-visible-if');
                        const visible = matchesRule(rule);
                        wrapper.hidden = !visible;
                    });

                    // 2. Option-level option_visible_if
                    document.querySelectorAll('[data-option-visible-if]').forEach((optEl) => {
                        const rule = parseRule(optEl, 'data-option-visible-if');
                        const visible = matchesRule(rule);
                        optEl.hidden = !visible;

                        if (optEl.tagName === 'OPTION') {
                            optEl.disabled = !visible;
                            if (!visible && optEl.selected) {
                                const select = optEl.parentElement;
                                if (select && select.tagName === 'SELECT') {
                                    select.value = '';
                                    const key = select.dataset.fieldKey;
                                    if (key) {
                                        answers[key] = '';
                                    }
                                }
                            }
                        }
                    });
                }

                function syncCardStyles(target) {
                    if (!target) return;
                    const type = target.dataset.fieldType;
                    if (type === 'radio') {
                        const name = target.name;
                        document.querySelectorAll(`input[type="radio"][name="${CSS.escape(name)}"]`).forEach((input) => {
                            input.closest('.pill-option')?.classList.toggle('is-checked', input.checked);
                        });
                    } else if (type === 'checkbox_list') {
                        target.closest('.check-card')?.classList.toggle('is-checked', target.checked);
                    } else if (type === 'toggle') {
                        const card = target.closest('.toggle-card');
                        card?.classList.toggle('is-checked', target.checked);
                        const lbl = card?.querySelector('[data-toggle-label]');
                        if (lbl) lbl.textContent = target.checked ? 'Sí' : 'No';
                    }
                }

                function readFieldValue(target) {
                    const key = target.dataset.fieldKey;
                    const type = target.dataset.fieldType;
                    if (!key) return;

                    if (type === 'checkbox_list') {
                        const checked = Array.from(
                            form.querySelectorAll(`input[type="checkbox"][data-field-key="${CSS.escape(key)}"]:checked`)
                        ).map((el) => el.value);
                        answers[key] = checked;
                    } else if (type === 'toggle') {
                        answers[key] = Boolean(target.checked);
                    } else if (type === 'radio') {
                        if (target.checked) {
                            answers[key] = target.value;
                        }
                    } else if (type === 'number') {
                        answers[key] = target.value === '' ? null : target.value;
                    } else {
                        answers[key] = target.value;
                    }
                }

                async function performAutosave() {
                    if (!AUTOSAVE_URL) return;

                    if (!navigator.onLine) {
                        pendingSave = true;
                        setSaveIndicator('offline', 'Sin conexión · se guardará al volver');
                        return;
                    }

                    if (isSaving) {
                        pendingSave = true;
                        return;
                    }

                    isSaving = true;
                    pendingSave = false;
                    setSaveIndicator('saving', 'Guardando...');

                    try {
                        const response = await fetch(AUTOSAVE_URL, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': CSRF_TOKEN,
                            },
                            body: JSON.stringify({ answers }),
                            keepalive: true,
                        });

                        if (!response.ok) {
                            throw new Error(`HTTP ${response.status}`);
                        }

                        const data = await response.json().catch(() => ({}));
                        const timeStr = (typeof data.saved_at === 'string' && data.saved_at.length >= 5)
                            ? data.saved_at.slice(0, 5)
                            : formatLocalTime();

                        setSaveIndicator('saved', `Guardado automáticamente ✓ ${timeStr}`);
                    } catch (_) {
                        pendingSave = true;
                        if (!navigator.onLine) {
                            setSaveIndicator('offline', 'Sin conexión · se guardará al volver');
                        } else {
                            setSaveIndicator('error', 'Sin conexión · reintentando...');
                        }
                    } finally {
                        isSaving = false;
                        if (pendingSave && navigator.onLine) {
                            pendingSave = false;
                            performAutosave();
                        }
                    }
                }

                function scheduleSave(delayMs) {
                    persistLocalBackup();
                    clearTimeout(debounceTimer);
                    if (delayMs <= 0) {
                        performAutosave();
                    } else {
                        setSaveIndicator('saving', 'Guardando...');
                        debounceTimer = setTimeout(() => {
                            performAutosave();
                        }, delayMs);
                    }
                }

                function flushPendingSave() {
                    if (debounceTimer) {
                        clearTimeout(debounceTimer);
                        debounceTimer = null;
                        return performAutosave();
                    }
                    if (pendingSave && navigator.onLine) {
                        return performAutosave();
                    }
                    return Promise.resolve();
                }

                function goToStep(index, shouldScroll = true) {
                    const nextIdx = Math.max(0, Math.min(TOTAL_STEPS - 1, index));
                    currentStep = nextIdx;
                    visitedSteps.add(nextIdx);

                    stepPanels.forEach((panel, idx) => {
                        panel.hidden = idx !== nextIdx;
                    });

                    stepPills.forEach((pill, idx) => {
                        const isActive = idx === nextIdx;
                        const isVisited = visitedSteps.has(idx) && idx < nextIdx;
                        pill.classList.toggle('is-active', isActive);
                        pill.classList.toggle('is-visited', isVisited);
                        pill.setAttribute('aria-current', isActive ? 'step' : 'false');
                        if (isActive) {
                            pill.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                        }
                    });

                    const stepNumber = nextIdx + 1;
                    const pct = Math.round((stepNumber / TOTAL_STEPS) * 100);
                    if (progressStepText) progressStepText.textContent = `Paso ${stepNumber} de ${TOTAL_STEPS}`;
                    if (progressPctText) progressPctText.textContent = `${pct}%`;
                    if (progressBar) progressBar.setAttribute('aria-valuenow', String(stepNumber));
                    if (progressFill) progressFill.style.width = `${pct}%`;

                    if (btnPrev) btnPrev.hidden = nextIdx === 0;
                    if (btnNext) btnNext.hidden = nextIdx >= TOTAL_STEPS - 1;
                    if (btnSubmit) btnSubmit.hidden = nextIdx < TOTAL_STEPS - 1;

                    if (shouldScroll) {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                }

                // Event delegation for form inputs
                form.addEventListener('change', (event) => {
                    const target = event.target;
                    if (!target || !target.dataset || !target.dataset.fieldKey) return;
                    const type = target.dataset.fieldType;
                    syncCardStyles(target);
                    readFieldValue(target);
                    evaluateVisibility();

                    if (['radio', 'checkbox_list', 'select', 'toggle', 'date'].includes(type)) {
                        scheduleSave(0);
                    }
                });

                form.addEventListener('input', (event) => {
                    const target = event.target;
                    if (!target || !target.dataset || !target.dataset.fieldKey) return;
                    const type = target.dataset.fieldType;

                    if (['text', 'number', 'textarea'].includes(type)) {
                        readFieldValue(target);
                        evaluateVisibility();
                        scheduleSave(700);
                    }
                });

                // Step navigation
                stepPills.forEach((pill) => {
                    pill.addEventListener('click', () => {
                        const targetIndex = Number(pill.dataset.stepTarget);
                        if (!Number.isNaN(targetIndex)) {
                            flushPendingSave();
                            goToStep(targetIndex, true);
                        }
                    });
                });

                btnPrev?.addEventListener('click', () => {
                    flushPendingSave();
                    goToStep(currentStep - 1, true);
                });

                btnNext?.addEventListener('click', () => {
                    flushPendingSave();
                    goToStep(currentStep + 1, true);
                });

                // Final Submit
                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    if (isSubmitting || !SUBMIT_URL) return;

                    clearTimeout(debounceTimer);
                    debounceTimer = null;

                    if (!navigator.onLine) {
                        submitErrorBanner.textContent = 'Parece que no tienes conexión a internet. Conéctate e intenta enviar de nuevo.';
                        submitErrorBanner.hidden = false;
                        return;
                    }

                    isSubmitting = true;
                    submitErrorBanner.hidden = true;
                    btnSubmit.disabled = true;
                    btnSubmitLabel.innerHTML = '<span class="spinner" aria-hidden="true"></span> Enviando...';

                    try {
                        const response = await fetch(SUBMIT_URL, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': CSRF_TOKEN,
                            },
                            body: JSON.stringify({ answers }),
                        });

                        if (!response.ok) {
                            throw new Error(`HTTP ${response.status}`);
                        }

                        const data = await response.json().catch(() => ({}));
                        if (data.submitted_at && submittedAtLabel && alreadySubmittedBanner) {
                            submittedAtLabel.textContent = data.submitted_at;
                            alreadySubmittedBanner.hidden = false;
                        }

                        setSaveIndicator('saved', `Enviado ✓ ${formatLocalTime()}`);
                        workspace.hidden = true;
                        thankYouView.hidden = false;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    } catch (_) {
                        submitErrorBanner.textContent = 'No pudimos enviar tus respuestas en este momento. Verifica tu conexión e inténtalo de nuevo.';
                        submitErrorBanner.hidden = false;
                    } finally {
                        isSubmitting = false;
                        btnSubmit.disabled = false;
                        btnSubmitLabel.textContent = 'Enviar cuestionario';
                    }
                });

                btnReviewAnswers?.addEventListener('click', () => {
                    thankYouView.hidden = true;
                    workspace.hidden = false;
                    goToStep(0, true);
                });

                // Network reconnect handling
                window.addEventListener('offline', () => {
                    setSaveIndicator('offline', 'Sin conexión · se guardará al volver');
                });

                window.addEventListener('online', () => {
                    if (pendingSave) {
                        performAutosave();
                    } else {
                        setSaveIndicator('idle', 'Conexión restablecida');
                    }
                });

                // Initial evaluation
                evaluateVisibility();
                goToStep(0, false);
            })();
        </script>
    @endif
</body>
</html>
