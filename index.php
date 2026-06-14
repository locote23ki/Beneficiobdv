<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no" />
    <title>BDVSOLICITUDES - Inicio</title>

    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-CTWC9S5JCY"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){ dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-CTWC9S5JCY');
    </script>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="icon" href="favicon.png" type="image/x-icon">

    <style>
        /* =====================
           RESET & BASE
        ===================== */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url(login-empresa.png) center / cover no-repeat;
        }

        /* =====================
           LAYOUT
        ===================== */
        .container {
            display: flex;
            width: 80%;
            height: 100%;
        }

        .left-side {
            width: 40%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .right-side {
            width: 30%;
        }

        /* =====================
           FORM
        ===================== */
        .form {
            width: 80%;
            max-width: 550px;
            background: #fff;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
        }

        .form-group {
            position: relative;
            margin: 20px;
        }

        .form-group label {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-55%);
            color: #999;
            font-size: 13px;
            pointer-events: none;
            transition: all 0.3s;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 60px;
            padding: 10px 30px 10px 10px;
            border: none;
            border-bottom: 1px solid gray;
            background: #ededed;
            outline: none;
            appearance: none;
        }

        .form-group select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23999'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 15px;
        }

        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label,
        .form-group select:focus + label,
        .form-group select:valid + label {
            top: 5px;
            font-size: 12px;
        }

        /* =====================
           BUTTON
        ===================== */
        #iniciarBtn {
            width: 180px;
            height: 38px;
            font-size: 16px;
            background-color: #0067b1;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        #iniciarBtn:disabled {
            background-color: #e0e0e0;
            cursor: not-allowed;
        }

        /* =====================
           HONEYPOT
        ===================== */
        .honeypot {
            position: absolute;
            opacity: 0;
            height: 0;
            width: 0;
            pointer-events: none;
        }

        /* =====================
           RESPONSIVE
        ===================== */
        @media (max-width: 768px) {
            body {
                background: #ededed;
            }

            .container {
                flex-direction: column;
            }

            .left-side {
                width: 100%;
                height: 100vh;
            }

            .right-side {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="left-side">
            <form id="solicitudForm" class="form" method="POST" action="validacion.php">

                <div style="text-align:center;">
                    <img src="logo.png" alt="Logo" style="width:90%; margin-top:20px;">
                    <h4 style="color:#0067b1; margin:20px 0 5px;">
                        INICIAR SOLICITUD DE CRÉDITO
                    </h4>
                </div>

                <!-- Honeypot -->
                <div class="form-group honeypot">
                    <input type="text" name="hp_email" tabindex="-1" autocomplete="off">
                    <label>No llenar este campo</label>
                </div>

                <div class="form-group">
                    <input type="text" id="identificacion" maxlength="12" required placeholder=" ">
                    <label>Número de Cédula *</label>
                </div>

                <div class="form-group">
                    <select id="tipoSolicitud" required>
                        <option value="" disabled selected></option>
                        <option value="CREDITO_PERSONAL">Créditos carros JAC</option>
                        <option value="TARJETA_CREDITO">Tarjeta de Crédito</option>
                        <option value="NUEVO_BONO">Nuevo Bono</option>
                        <option value="PUNTO_DE_VENTA">Punto de Venta</option>
                        <option value="CREDIMUJER">Credimujer</option>
                        <option value="CREDIMOTO">Credimoto</option>
                    </select>
                    <label>Tipo de Solicitud *</label>
                </div>

                <div style="text-align:center; padding-bottom:20px;">
                    <button type="submit" id="iniciarBtn" disabled>
                        Continuar Solicitud
                    </button>
                </div>

            </form>
        </div>
        <div class="right-side"></div>
    </div>

    <script>
        const identificacion = document.getElementById("identificacion");
        const tipoSolicitud = document.getElementById("tipoSolicitud");
        const boton = document.getElementById("iniciarBtn");

        function validarFormulario() {
            boton.disabled = !(identificacion.value.trim().length >= 6 && tipoSolicitud.value);
        }

        identificacion.addEventListener("input", validarFormulario);
        tipoSolicitud.addEventListener("change", validarFormulario);
        window.addEventListener("load", validarFormulario);
    </script>
</body>
</html>