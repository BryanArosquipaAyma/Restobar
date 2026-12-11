<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173B2F">
    <title>Iniciar sesión | Sagras Restaurant</title>

    <style>
        :root {
            --green: #173B2F;
            --green-light: #315B45;
            --cream: #F5F0E6;
            --gold: #C5A15B;
            --white: #FFFFFF;
            --muted: #78827C;
            --border: #E6DECF;
            --danger: #8A2E24;
            --danger-bg: #FFF0ED;
            --success: #205C35;
            --success-bg: #EAF5EC;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 24px;
            display: grid;
            place-items: center;
            background:
                radial-gradient(ellipse at 10% 10%, #E7EBDD 0%, transparent 40%),
                var(--cream);
            color: var(--green);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI",
                         Roboto, Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, input { font: inherit; }

        .login-shell {
            width: 100%;
            max-width: 1020px;
            min-height: 610px;
            display: grid;
            grid-template-columns: 0.92fr 1.08fr;
            overflow: hidden;
            background: var(--white);
            border: 1px solid rgba(23, 59, 47, .08);
            border-radius: 26px;
            box-shadow: 0 28px 80px rgba(23, 59, 47, .13);
        }

        .brand-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 42px;
            overflow: hidden;
            color: var(--white);
            background:
                radial-gradient(ellipse at 100% 100%,
                    rgba(197, 161, 91, .18), transparent 48%),
                var(--green);
        }

        .brand-panel::before,
        .brand-panel::after {
            position: absolute;
            content: "";
            border: 1px solid rgba(245, 240, 230, .10);
            border-radius: 50%;
            pointer-events: none;
        }

        .brand-panel::before {
            width: 340px;
            height: 340px;
            right: -190px;
            top: 100px;
        }

        .brand-panel::after {
            width: 250px;
            height: 250px;
            right: -145px;
            top: 145px;
        }

        .brand-top, .brand-copy, .brand-footer {
            position: relative;
            z-index: 1;
        }

        .brand-top {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .logo {
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            color: var(--white);
            background: var(--gold);
            font-size: 27px;
            font-weight: 700;
            box-shadow: 0 7px 20px rgba(0, 0, 0, .12);
        }

        .brand-name {
            margin: 0;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-caption {
            margin: 4px 0 0;
            color: #D7DFD7;
            font-size: 12px;
            letter-spacing: .3px;
        }

        .eyebrow {
            margin: 0 0 18px;
            color: #D8BD81;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .brand-copy h2 {
            max-width: 340px;
            margin: 0;
            font-size: clamp(30px, 3.3vw, 43px);
            line-height: 1.13;
            letter-spacing: -1.6px;
        }

        .brand-copy h2 span { color: #D9BC7A; }

        .brand-description {
            max-width: 340px;
            margin: 19px 0 0;
            color: #D9E1DA;
            font-size: 14px;
            line-height: 1.9;
        }

        .features {
            display: grid;
            gap: 13px;
            margin-top: 32px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #F0F2EE;
            font-size: 13px;
        }

        .feature-icon {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(245, 240, 230, .17);
            border-radius: 9px;
            color: #D9BC7A;
            font-size: 14px;
        }

        .brand-footer {
            margin-top: 38px;
            padding-top: 20px;
            border-top: 1px solid rgba(245, 240, 230, .16);
            color: #CBD6CC;
            font-size: 11px;
            line-height: 1.7;
        }

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
            background: var(--white);
        }

        .form-content {
            width: 100%;
            max-width: 365px;
        }

        .mobile-brand { display: none; }

        .form-eyebrow {
            margin: 0 0 11px;
            color: var(--green-light);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .form-content h1 {
            margin: 0;
            color: var(--green);
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1.2px;
        }

        .subtitle {
            margin: 11px 0 28px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .message {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 0 0 20px;
            padding: 13px 14px;
            border: 1px solid transparent;
            border-radius: 11px;
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .error {
            color: var(--danger);
            background: var(--danger-bg);
            border-color: #F2C1B8;
        }

        .success {
            color: var(--success);
            background: var(--success-bg);
            border-color: #B9DCC1;
        }

        .message-icon { font-weight: 900; }

        .field { margin-top: 20px; }

        .field-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 9px;
        }

        label {
            color: #263D32;
            font-size: 13px;
            font-weight: 700;
        }

        .field-box {
            position: relative;
        }

        .field-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #7B897F;
            font-size: 17px;
            pointer-events: none;
        }

        input {
            display: block;
            width: 100%;
            min-height: 51px;
            padding: 13px 15px 13px 44px;
            border: 1px solid #DDDCD4;
            border-radius: 11px;
            outline: none;
            color: var(--green);
            background: #FFFEFC;
            font-size: 14px;
            transition: border-color .2s, box-shadow .2s;
        }

        input::placeholder { color: #A1A69F; }

        input:focus {
            border-color: var(--green-light);
            box-shadow: 0 0 0 4px rgba(49, 91, 69, .10);
        }

        .password-input { padding-right: 48px; }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 9px;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 8px;
            color: #6E7B71;
            background: transparent;
            cursor: pointer;
        }

        .toggle-password:hover { background: var(--cream); }

        .submit-button {
            width: 100%;
            min-height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 28px;
            border: 0;
            border-radius: 11px;
            color: var(--white);
            background: var(--green);
            box-shadow: 0 7px 17px rgba(23, 59, 47, .15);
            font-size: 14px;
            font-weight: 750;
            cursor: pointer;
            transition: background .2s, transform .2s, box-shadow .2s;
        }

        .submit-button:hover {
            background: var(--green-light);
            box-shadow: 0 9px 22px rgba(23, 59, 47, .20);
            transform: translateY(-1px);
        }

        .submit-button:focus-visible,
        .toggle-password:focus-visible {
            outline: 3px solid var(--gold);
            outline-offset: 3px;
        }

        .submit-button:active { transform: translateY(0); }

        .secure-note {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            margin-top: 21px;
            color: #858C85;
            font-size: 11px;
            text-align: center;
        }

        .secure-note span { color: var(--green-light); }

        .role-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 28px;
            color: #9A9E96;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .role-divider::before,
        .role-divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: #ECE8DF;
        }

        .roles {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .role {
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 30px;
            color: #53645A;
            background: #FCFAF6;
            font-size: 11px;
            font-weight: 650;
        }

        .copyright {
            margin: 30px 0 0;
            color: #A0A39D;
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 760px) {
            body { padding: 16px; }

            .login-shell {
                max-width: 480px;
                min-height: auto;
                grid-template-columns: 1fr;
                border-radius: 22px;
            }

            .brand-panel { display: none; }

            .form-panel { padding: 34px 27px; }

            .mobile-brand {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 32px;
            }

            .mobile-brand .logo {
                width: 43px;
                height: 43px;
                flex-basis: 43px;
                border-radius: 13px;
                font-size: 24px;
            }

            .mobile-brand .brand-name { color: var(--green); }
            .mobile-brand .brand-caption { color: var(--muted); }

            .form-content h1 { font-size: 29px; }
        }

        @media (max-width: 380px) {
            body { padding: 9px; }
            .form-panel { padding: 27px 19px; }
            .subtitle { margin-bottom: 23px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* Áreas de acceso interactivas */
        .roles .role {
            appearance: none;
            border: 1px solid #E6DECF;
            background: #fff;
            color: #53645a;
            border-radius: 999px;
            padding: 12px 19px;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, color .2s, border-color .2s, transform .2s;
        }
        .roles .role:hover {
            border-color: #315B45;
            transform: translateY(-1px);
        }
        .roles .role.selected {
            background: #173B2F;
            border-color: #173B2F;
            color: #fff;
            box-shadow: 0 4px 12px rgba(23, 59, 47, .15);
        }
        .roles .role:focus-visible {
            outline: 3px solid #C5A15B;
            outline-offset: 3px;
        }
        .area-description {
            margin: 10px 0 0;
            color: #78827c;
            font-size: 12px;
            text-align: center;
        }

    </style>
</head>
<body>
<?php
    $error = session()->getFlashdata('error');
    $success = session()->getFlashdata('success');
?>

<main class="login-shell">
    <section class="brand-panel" aria-label="Presentación de Sagras Restaurant">
        <div class="brand-top">
            <div class="logo" aria-hidden="true">♨</div>
            <div>
                <p class="brand-name">Sagras Restaurant</p>
                <p class="brand-caption">Sistema de gestión gastronómica</p>
            </div>
        </div>

        <div class="brand-copy">
            <p class="eyebrow">Gestión inteligente</p>
            <h2>Todo tu restaurante, <span>en armonía.</span></h2>
            <p class="brand-description">
                Organiza la atención, coordina las comandas y administra
                las operaciones de tu restaurante desde un solo lugar.
            </p>

            <div class="features">
                <div class="feature">
                    <span class="feature-icon" aria-hidden="true">⌘</span>
                    <span>Atención y gestión de mesas</span>
                </div>
                <div class="feature">
                    <span class="feature-icon" aria-hidden="true">♨</span>
                    <span>Coordinación de comandas de cocina</span>
                </div>
                <div class="feature">
                    <span class="feature-icon" aria-hidden="true">◈</span>
                    <span>Operaciones organizadas por usuario</span>
                </div>
            </div>
        </div>

        <div class="brand-footer">
            Una mejor experiencia para el equipo.<br>
            <span style="color:#D9BC7A">SAGRAS RESTAURANT</span>
        </div>
    </section>

    <section class="form-panel" aria-labelledby="login-title">
        <div class="form-content">
            <div class="mobile-brand">
                <div class="logo" aria-hidden="true">♨</div>
                <div>
                    <p class="brand-name">Sagras Restaurant</p>
                    <p class="brand-caption">Sistema de gestión gastronómica</p>
                </div>
            </div>

            <p class="form-eyebrow">Acceso al sistema</p>
            <h1 id="login-title">Bienvenido</h1>
            <p class="subtitle">
                Ingresa tus credenciales para acceder a tu espacio de trabajo.
            </p>

            <?php if ($error): ?>
                <div class="message error" role="alert" aria-live="assertive">
                    <span class="message-icon" aria-hidden="true">!</span>
                    <span><?= esc($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="message success" role="status" aria-live="polite">
                    <span class="message-icon" aria-hidden="true">✓</span>
                    <span><?= esc($success) ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('login') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="area" id="areaSeleccionada" value="mozo">

                <div class="field">
                    <div class="field-heading">
                        <label for="email">Correo electrónico</label>
                    </div>
                    <div class="field-box">
                        <span class="field-icon" aria-hidden="true">✉</span>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="<?= esc(old('email') ?? '') ?>"
                            placeholder="nombre@restaurante.com"
                            autocomplete="username"
                            autocapitalize="none"
                            spellcheck="false"
                            required
                        >
                    </div>
                </div>

                <div class="field">
                    <div class="field-heading">
                        <label for="password">Contraseña</label>
                    </div>
                    <div class="field-box">
                        <span class="field-icon" aria-hidden="true">⌑</span>
                        <input
                            class="password-input"
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Ingresa tu contraseña"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            class="toggle-password"
                            id="togglePassword"
                            type="button"
                            aria-label="Mostrar contraseña"
                            aria-pressed="false"
                        >◉</button>
                    </div>
                </div>

                <button class="submit-button" type="submit">
                    Iniciar sesión <span aria-hidden="true">→</span>
                </button>
            </form>

            <div class="secure-note">
                <span aria-hidden="true">●</span>
                Acceso exclusivo para personal autorizado
            </div>

            <div class="role-divider">Áreas del sistema</div>

            <div class="roles" role="group" aria-label="Seleccionar área de acceso">
                <button type="button" class="role selected" data-role="mozo"
                        aria-pressed="true">Mozo</button>
                <button type="button" class="role" data-role="cocina"
                        aria-pressed="false">Cocina</button>
                <button type="button" class="role" data-role="caja"
                        aria-pressed="false">Caja</button>
                <button type="button" class="role" data-role="gerencia"
                        aria-pressed="false">Gerencia</button>
            </div>
            <p id="area-description" class="area-description" aria-live="polite">
                Acceso para el personal de atención y servicio.
            </p>

            <p class="copyright">© <?= date('Y') ?> Sagras Restaurant</p>
        </div>
    </section>
</main>

<script>
(() => {
    const password = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');

    if (password && toggle) {
        toggle.addEventListener('click', () => {
            const visible = password.type === 'password';
            password.type = visible ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(visible));
            toggle.setAttribute(
                'aria-label',
                visible ? 'Ocultar contraseña' : 'Mostrar contraseña'
            );
        });
    }

    const hiddenArea = document.getElementById('areaSeleccionada');
    const description = document.getElementById('area-description');
    const buttons = document.querySelectorAll('button.role[data-role]');

    const descriptions = {
        mozo: 'Acceso para el personal de atención y servicio.',
        cocina: 'Acceso para el equipo de preparación de pedidos.',
        caja: 'Acceso para registrar cobros y consultar pedidos pendientes.',
        gerencia: 'Acceso para administración y gerencia.'
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const area = button.dataset.role;
            hiddenArea.value = area;

            buttons.forEach((item) => {
                const active = item === button;
                item.classList.toggle('selected', active);
                item.setAttribute('aria-pressed', String(active));
            });

            if (description) {
                description.textContent = descriptions[area];
            }
        });
    });
})();
</script>
</body>
</html>
