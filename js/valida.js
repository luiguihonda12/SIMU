function bindPasswordWidget() {
    const toggleIcon = document.getElementById('toggleIcon');
    const passInput = document.getElementById('pass');

    if (toggleIcon && passInput && !toggleIcon.dataset.bound) {
        toggleIcon.dataset.bound = '1';
        toggleIcon.addEventListener('click', function() {
            const type = passInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }

    if (passInput && !passInput.dataset.strengthBound) {
        passInput.dataset.strengthBound = '1';
        const actualizarMedidor = function() {
            const val = passInput.value;
            const bar = document.getElementById('strengthBar');
            const text = document.getElementById('strengthText');

            if (bar && text) {
                let score = 0;
                if (val.length >= 6) score += 25;
                if (val.match(/[A-ZÁÉÍÓÚÜÑ]/)) score += 25;
                if ((val.match(/\d/g) || []).length >= 2) score += 25;
                if (val.match(/[!@#$%]/) || val.match(/[^A-Za-z0-9ÁÉÍÓÚÜÑáéíóúüñ]/)) score += 25;

                bar.style.width = score + '%';

                if (score <= 25) {
                    bar.style.backgroundColor = '#ef4444';
                    text.textContent = 'Seguridad: Baja';
                } else if (score <= 50) {
                    bar.style.backgroundColor = '#f59e0b';
                    text.textContent = 'Seguridad: Media';
                } else if (score <= 75) {
                    bar.style.backgroundColor = '#3b82f6';
                    text.textContent = 'Seguridad: Buena';
                } else {
                    bar.style.backgroundColor = '#22c55e';
                    text.textContent = 'Seguridad: Fuerte';
                }
            }

            if (document.getElementById('reqClave')) {
                pintarRequisitosClave(val);
            }
        };

        passInput.addEventListener('input', actualizarMedidor);
        actualizarMedidor();
    }
}

document.addEventListener('DOMContentLoaded', function() {

    bindPasswordWidget();

    /* ======================================================
       BOTÓN MOSTRAR / OCULTAR CONTRASEÑA
       Funciona en login, registro y confirmación final
       ====================================================== */
    document.querySelectorAll('.js-ver-clave').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const campo = document.getElementById(btn.dataset.target);
            if (!campo) return;

            const oculto = campo.getAttribute('type') === 'password';
            campo.setAttribute('type', oculto ? 'text' : 'password');

            const icono = btn.matches('i') ? btn : btn.querySelector('i');
            if (icono) {
                icono.classList.toggle('fa-eye', !oculto);
                icono.classList.toggle('fa-eye-slash', oculto);
            }
        });
    });

    /* ======================================================
       LISTA DE REQUISITOS DE LA CONTRASEÑA EN VIVO
       ====================================================== */
    const resPasswordInput = document.getElementById('resPassword');
    if (resPasswordInput && document.getElementById('reqClave')) {
        resPasswordInput.addEventListener('input', function() {
            pintarRequisitosClave(this.value);
        });
        pintarRequisitosClave(resPasswordInput.value);
    }

    initDynamicRoleForm();

    /* ======================================================
       CÓDIGO DE VERIFICACIÓN: autofoco entre cajas de 6 dígitos
       ====================================================== */
    const codeInputs = document.querySelectorAll('.code-input');

    codeInputs.forEach(function(input, index) {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length === 1 && index < codeInputs.length - 1) {
                codeInputs[index + 1].focus();
            }
        });

        input.addEventListener('keydown', function(event) {
            if (event.key === 'Backspace' && this.value === '' && index > 0) {
                codeInputs[index - 1].focus();
            }
        });

        input.addEventListener('paste', function(event) {
            event.preventDefault();
            const texto = (event.clipboardData.getData('text') || '').replace(/[^0-9]/g, '').slice(0, codeInputs.length);
            texto.split('').forEach(function(ch, i) {
                codeInputs[i].value = ch;
            });
            if (texto.length > 0) {
                codeInputs[Math.min(texto.length, codeInputs.length) - 1].focus();
            }
        });
    });

});

/* ======================================================
   REQUISITOS DE LA CONTRASEÑA
   ====================================================== */

/*
 * Evalúa la clave y pinta la lista de requisitos.
 * Devuelve true únicamente si cumple los cuatro.
 */
function pintarRequisitosClave(valor) {
    const reglas = {
        reqLong:  valor.length >= 6,
        reqMayus: /[A-ZÁÉÍÓÚÜÑ]/.test(valor),
        reqNums:  (valor.match(/\d/g) || []).length >= 2,
        reqSimb:  /[^A-Za-z0-9ÁÉÍÓÚÜÑáéíóúüñ]/.test(valor)
    };

    let cumpleTodo = true;

    for (const id in reglas) {
        const li = document.getElementById(id);
        if (!li) continue;

        const icono = li.querySelector('i');

        if (reglas[id]) {
            li.classList.remove('text-muted');
            li.classList.add('text-success');
            if (icono) {
                icono.classList.remove('fa-circle-xmark');
                icono.classList.add('fa-circle-check');
            }
        } else {
            cumpleTodo = false;
            li.classList.add('text-muted');
            li.classList.remove('text-success');
            if (icono) {
                icono.classList.add('fa-circle-xmark');
                icono.classList.remove('fa-circle-check');
            }
        }
    }

    return cumpleTodo;
}

/* ======================================================
   Utilidades de mensajes
   ====================================================== */
function mostrarMensaje(elmId, msg, tipo) {
    const box = document.getElementById(elmId);
    if (!box) return;
    box.className = 'alert alert-' + (tipo || 'danger') + ' text-center py-2 small';
    box.textContent = msg;
    box.style.display = 'block';
}

function ocultarMensaje(elmId) {
    const box = document.getElementById(elmId);
    if (!box) return;
    box.style.display = 'none';
}

function mostrarError(msg) {
    const errBox = document.getElementById('regError');
    const errText = document.getElementById('regErrorText');
    if (errBox) errBox.style.display = 'flex';
    if (errText) errText.textContent = msg;
}

function ocultarError() {
    const errBox = document.getElementById('regError');
    if (errBox) errBox.style.display = 'none';
}

/* ======================================================
   REGISTRO GUIADO
   ====================================================== */

function siguientePaso() {
    window.location.href = 'index.php?pg=registro';
}

/**
 * Cambia el paso del formulario paso a paso en los módulos de registro
 * @param {number} step
 */
function nextStep(step) {
    const steps = document.querySelectorAll('.reg-step');
    steps.forEach(s => s.classList.remove('active'));

    const targetStep = document.getElementById('step' + step);
    if (targetStep) {
        targetStep.classList.add('active');
    }

    const regTitle = document.getElementById('regTitle');
    if (regTitle) {
        if (step === 1) regTitle.textContent = 'Crear cuenta';
        else if (step === 2) regTitle.textContent = 'Verificación de perfil';
        else if (step === 3) regTitle.textContent = 'Confirmación';
    }
}

/* ======================================================
   FORMULARIO DINÁMICO POR ROL (Módulo Crear Cuenta)
   ====================================================== */
const creaUsuFormState = {};

function obtenerEsquemaRolActual() {
    const rolEl = document.getElementById('rol');
    if (!rolEl || typeof window.simuResolveRoleSchema !== 'function') {
        return null;
    }

    let rolNombre = '';
    if (rolEl.tagName === 'SELECT' && rolEl.selectedIndex >= 0) {
        const opt = rolEl.options[rolEl.selectedIndex];
        rolNombre = (opt && opt.dataset && opt.dataset.rolNombre) ? opt.dataset.rolNombre : opt.textContent;
    }

    return window.simuResolveRoleSchema(rolEl.value, rolNombre);
}

function capturarEstadoCamposActuales() {
    const contenedor = document.getElementById('dynamicRoleFields');
    if (!contenedor) return;

    contenedor.querySelectorAll('input, select, textarea').forEach(function(el) {
        if (el.id) {
            creaUsuFormState[el.id] = el.value;
        }
    });

    const nombre = (creaUsuFormState.nombre || '').trim();
    const apellidos = (creaUsuFormState.apellidos || '').trim();
    const completo = (creaUsuFormState.nombre_completo || '').trim();

    if (contenedor.querySelector('#nombre') || contenedor.querySelector('#apellidos')) {
        const combinado = [nombre, apellidos].filter(Boolean).join(' ').trim();
        if (combinado !== '') {
            creaUsuFormState.nombre_completo = combinado;
        }
    } else if (contenedor.querySelector('#nombre_completo') && completo !== '') {
        const partes = completo.split(/\s+/);
        creaUsuFormState.nombre = partes[0] || '';
        creaUsuFormState.apellidos = partes.slice(1).join(' ');
    }
}

function construirCampoHtml(field, schema) {
    const wrap = document.createElement('div');
    wrap.className = 'input-group';

    const label = document.createElement('label');
    label.setAttribute('for', field.id);
    label.appendChild(document.createTextNode(field.label + ' '));

    if (field.optionalTag) {
        const optSpan = document.createElement('span');
        optSpan.className = 'text-muted font-normal';
        optSpan.textContent = field.optionalTag;
        label.appendChild(optSpan);
    } else if (schema.showRequiredAsterisk && field.required) {
        const reqSpan = document.createElement('span');
        reqSpan.className = 'text-danger';
        reqSpan.textContent = '*';
        label.appendChild(reqSpan);
    }
    wrap.appendChild(label);

    const valorGuardado = creaUsuFormState[field.id];
    const valorInicial = valorGuardado !== undefined ? valorGuardado : (field.defaultValue !== undefined ? field.defaultValue : '');

    if (field.type === 'select') {
        const select = document.createElement('select');
        select.id = field.id;
        select.name = field.name || field.id;
        if (field.required) select.required = true;

        if (field.emptyOption) {
            const emptyOpt = document.createElement('option');
            emptyOpt.value = '';
            emptyOpt.textContent = field.emptyOption;
            select.appendChild(emptyOpt);
        }

        let optionsList = Array.isArray(field.options) ? field.options : [];
        if (field.dynamicOptions === 'usuariosConductores') {
            const lista = (window.SIMU_CREA_USU_DATA && Array.isArray(window.SIMU_CREA_USU_DATA.usuariosConductores))
                ? window.SIMU_CREA_USU_DATA.usuariosConductores
                : [];
            optionsList = lista.map(function(u) {
                return { value: String(u.id_usuario), label: u.nombre };
            });
        }

        optionsList.forEach(function(opt) {
            const optionEl = document.createElement('option');
            if (typeof opt === 'object' && opt !== null) {
                optionEl.value = String(opt.value);
                optionEl.textContent = opt.label;
            } else {
                optionEl.value = String(opt);
                optionEl.textContent = String(opt);
            }
            if (String(valorInicial) === optionEl.value) {
                optionEl.selected = true;
            }
            select.appendChild(optionEl);
        });

        wrap.appendChild(select);
    } else if (field.type === 'password') {
        const passWrap = document.createElement('div');
        passWrap.className = 'password-wrapper';

        const input = document.createElement('input');
        input.type = 'password';
        input.id = field.id;
        input.name = field.name || field.id;
        input.placeholder = field.placeholder || '';
        input.value = valorInicial;
        input.autocomplete = 'new-password';
        if (field.required) input.required = true;

        const eye = document.createElement('i');
        eye.className = 'fas fa-eye eye-toggle';
        eye.id = 'toggleIcon';

        passWrap.appendChild(input);
        passWrap.appendChild(eye);
        wrap.appendChild(passWrap);

        if (field.passwordStrength) {
            const meter = document.createElement('div');
            meter.className = 'strength-meter';
            const bar = document.createElement('div');
            bar.id = 'strengthBar';
            meter.appendChild(bar);
            wrap.appendChild(meter);

            const stText = document.createElement('small');
            stText.id = 'strengthText';
            stText.textContent = 'Seguridad: Baja';
            wrap.appendChild(stText);

            const ul = document.createElement('ul');
            ul.className = 'list-unstyled small mt-2 mb-0';
            ul.id = 'reqClave';

            const criterios = [
                { id: 'reqLong', text: 'Mínimo 6 caracteres' },
                { id: 'reqMayus', text: 'Al menos una letra mayúscula' },
                { id: 'reqNums', text: 'Mínimo 2 números' },
                { id: 'reqSimb', text: 'Al menos un símbolo (! @ # $ %)' }
            ];

            criterios.forEach(function(c) {
                const li = document.createElement('li');
                li.id = c.id;
                li.className = 'text-muted';
                const ic = document.createElement('i');
                ic.className = 'fas fa-circle-xmark me-1';
                li.appendChild(ic);
                li.appendChild(document.createTextNode(c.text));
                ul.appendChild(li);
            });

            wrap.appendChild(ul);
        }
    } else {
        const input = document.createElement('input');
        input.type = field.type || 'text';
        input.id = field.id;
        input.name = field.name || field.id;
        input.placeholder = field.placeholder || '';
        input.value = valorInicial;
        if (field.required) input.required = true;
        wrap.appendChild(input);
    }

    if (field.helperText) {
        const help = document.createElement('small');
        help.className = 'text-muted mt-1';
        help.textContent = field.helperText;
        wrap.appendChild(help);
    }

    return wrap;
}

function renderRoleFormFields(schema) {
    const contenedor = document.getElementById('dynamicRoleFields');
    if (!contenedor || !schema) return;

    contenedor.innerHTML = '';

    let i = 0;
    while (i < schema.fields.length) {
        const current = schema.fields[i];
        if (current.rowGroup) {
            const rowDiv = document.createElement('div');
            rowDiv.className = 'input-row';
            const groupName = current.rowGroup;
            while (i < schema.fields.length && schema.fields[i].rowGroup === groupName) {
                rowDiv.appendChild(construirCampoHtml(schema.fields[i], schema));
                i++;
            }
            contenedor.appendChild(rowDiv);
        } else {
            contenedor.appendChild(construirCampoHtml(current, schema));
            i++;
        }
    }

    if (schema.hasPassword) {
        bindPasswordWidget();
    }
}

function initDynamicRoleForm() {
    const contenedor = document.getElementById('dynamicRoleFields');
    const rolEl = document.getElementById('rol');
    if (!contenedor || !rolEl || typeof window.simuResolveRoleSchema !== 'function') return;

    const schemaInicial = obtenerEsquemaRolActual();
    if (schemaInicial) {
        renderRoleFormFields(schemaInicial);
    }

    if (rolEl.tagName === 'SELECT') {
        rolEl.addEventListener('change', function() {
            capturarEstadoCamposActuales();
            ocultarError();
            const nuevoEsquema = obtenerEsquemaRolActual();
            if (nuevoEsquema) {
                renderRoleFormFields(nuevoEsquema);
            }
        });
    }
}

/**
 * CREAR USUARIO (con selección de rol) -> controllers/cUsuario.php
 */
async function registrarUsuario() {
    const rolEl = document.getElementById('rol');
    const rol = rolEl ? rolEl.value : '3';
    const btn = document.getElementById('btnRegistrar');
    const schema = obtenerEsquemaRolActual();

    const payload = { rol: rol };

    if (schema) {
        for (const field of schema.fields) {
            const el = document.getElementById(field.id);
            const val = el ? (field.type === 'password' ? el.value : el.value.trim()) : '';

            if (field.required && val === '') {
                mostrarError('El campo "' + field.label + '" es obligatorio.');
                if (el) el.focus();
                return;
            }

            if (field.type === 'email' && val !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                mostrarError('El correo electrónico no es válido.');
                if (el) el.focus();
                return;
            }

            payload[field.name || field.id] = val;
        }

        if (schema.hasPassword) {
            const passVal = payload.pass || '';
            if (document.getElementById('reqClave') && !pintarRequisitosClave(passVal)) {
                mostrarError('La contraseña no cumple con todos los requisitos indicados.');
                const passEl = document.getElementById('pass');
                if (passEl) passEl.focus();
                return;
            }
        }
    } else {
        const nombre    = document.getElementById('nombre').value.trim();
        const apellidos = document.getElementById('apellidos').value.trim();
        const email     = document.getElementById('email').value.trim();
        const telefono  = document.getElementById('telefono').value.trim();
        const pass      = document.getElementById('pass').value;

        if (!nombre || !apellidos || !email || !pass) {
            mostrarError('Todos los campos obligatorios deben estar diligenciados.');
            return;
        }
        if (document.getElementById('reqClave') && !pintarRequisitosClave(pass)) {
            mostrarError('La contraseña no cumple con todos los requisitos indicados.');
            return;
        }
        Object.assign(payload, { nombre, apellidos, email, telefono, pass });
    }

    if (btn) btn.disabled = true;
    ocultarError();

    try {
        const resp = await fetch('controllers/cUsuario.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams(payload).toString()
        });
        const json = await resp.json();

        if (json.ok) {
            if (json.skip_verification) {
                const s3Title = document.getElementById('step3Title');
                const s3Desc = document.getElementById('step3Desc');
                if (s3Title) s3Title.textContent = '¡Conductor Registrado!';
                if (s3Desc) s3Desc.textContent = json.msg || 'El conductor fue registrado correctamente.';
                nextStep(3);
                return;
            }

            const correoHidden = document.getElementById('regCorreo');
            if (correoHidden) correoHidden.value = json.correo || payload.email || '';

            const hint = document.getElementById('regCodeHint');
            if (hint) {
                if (json.codigo_debug) {
                    hint.textContent = 'Código: ' + json.codigo_debug + ' — Fallo de envío: ' + (json.error_correo || 'sin detalle');
                    hint.style.display = 'block';
                } else {
                    hint.style.display = 'none';
                }
            }

            nextStep(2);
            const cajas = document.querySelectorAll('#step2 .code-input');
            if (cajas.length > 0) cajas[0].focus();
        } else {
            mostrarError(json.msg || 'No se pudo crear el usuario.');
        }
    } catch (e) {
        mostrarError('Error de conexión con el servidor.');
    } finally {
        if (btn) btn.disabled = false;
    }
}

/**
 * REGISTRO PÚBLICO (sin selección de rol) -> controllers/cregistro.php
 */
async function registrarUsuarioPublico() {
    const nombre    = document.getElementById('nombre').value.trim();
    const apellidos = document.getElementById('apellidos').value.trim();
    const email     = document.getElementById('email').value.trim();
    const telefono  = document.getElementById('telefono').value.trim();
    const pass      = document.getElementById('pass').value;
    const btn       = document.getElementById('btnRegistrar');

    if (!nombre || !apellidos || !email || !pass) {
        mostrarError('Todos los campos obligatorios deben estar diligenciados.');
        return;
    }

    if (!pintarRequisitosClave(pass)) {
        mostrarError('La contraseña no cumple con todos los requisitos indicados.');
        return;
    }

    if (btn) btn.disabled = true;
    ocultarError();

    try {
        const resp = await fetch('controllers/cregistro.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ nombre, apellidos, email, telefono, pass }).toString()
        });
        const json = await resp.json();

        if (json.ok) {
            const correoHidden = document.getElementById('regCorreo');
            if (correoHidden) correoHidden.value = json.correo || email;

            const hint = document.getElementById('regCodeHint');
            if (hint) {
                if (json.codigo_debug) {
                    hint.textContent = 'Código: ' + json.codigo_debug + ' — Fallo de envío: ' + (json.error_correo || 'sin detalle');
                    hint.style.display = 'block';
                } else {
                    hint.style.display = 'none';
                }
            }

            nextStep(2);
            const cajas = document.querySelectorAll('#step2 .code-input');
            if (cajas.length > 0) cajas[0].focus();
        } else {
            mostrarError(json.msg || 'No se pudo crear la cuenta.');
        }
    } catch (e) {
        mostrarError('Error de conexión con el servidor.');
    } finally {
        if (btn) btn.disabled = false;
    }
}

/**
 * Recolecta el código de 6 dígitos de las cajas dentro de un contenedor.
 */
function colectarCodigo(contenedor) {
    let codigo = '';
    contenedor.querySelectorAll('.code-input').forEach(function(i) {
        codigo += i.value.trim();
    });
    return codigo;
}

/**
 * Verifica el código de activación de la cuenta recién creada.
 */
async function verificarCodigo() {
    const correo = document.getElementById('regCorreo').value;
    const codigo = colectarCodigo(document.getElementById('step2'));
    const btn    = document.getElementById('btnVerificar');
    const errBox = document.getElementById('regCodeError');

    if (codigo.length !== 6) {
        if (errBox) {
            errBox.style.display = 'flex';
            document.getElementById('regCodeErrorText').textContent = 'Ingresa los 6 dígitos del código.';
        }
        return;
    }

    if (btn) btn.disabled = true;
    if (errBox) errBox.style.display = 'none';

    try {
        const resp = await fetch('controllers/ccoder.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ correo, codigo }).toString()
        });
        const json = await resp.json();

        if (json.ok) {
            nextStep(3);
        } else {
            if (errBox) {
                errBox.style.display = 'flex';
                document.getElementById('regCodeErrorText').textContent = json.msg || 'El código no es válido.';
            }
        }
    } catch (e) {
        if (errBox) {
            errBox.style.display = 'flex';
            document.getElementById('regCodeErrorText').textContent = 'Error de conexión con el servidor.';
        }
    } finally {
        if (btn) btn.disabled = false;
    }
}

/* ======================================================
   OLVIDÓ SU CONTRASEÑA
   ====================================================== */

async function enviarInstrucciones(event) {
    event.preventDefault();

    const correo = document.getElementById('olvCorreo').value.trim();
    const btn    = document.getElementById('btnOlvido');

    if (!correo) {
        mostrarMensaje('olvMsg', 'Ingresa tu correo electrónico registrado.', 'danger');
        return;
    }

    if (btn) btn.disabled = true;
    ocultarMensaje('olvMsg');

    try {
        const resp = await fetch('controllers/colvid.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ correo }).toString()
        });
        const json = await resp.json();

        if (json.ok) {
            window.location.href = 'index.php?pg=vcoder&correo=' + encodeURIComponent(json.correo || correo);
        } else {
            mostrarMensaje('olvMsg', json.msg || 'No fue posible procesar la solicitud.', 'danger');
        }
    } catch (e) {
        mostrarMensaje('olvMsg', 'Error de conexión con el servidor.', 'danger');
    } finally {
        if (btn) btn.disabled = false;
    }
}

async function verificarCodigoRecuperacion(event) {
    event.preventDefault();

    const correo = document.getElementById('codCorreo').value.trim();
    const codigo = colectarCodigo(document.getElementById('formCodigo'));
    const btn    = document.getElementById('btnCodigo');

    if (!correo || codigo.length !== 6) {
        mostrarMensaje('codMsg', 'Ingresa tu correo y los 6 dígitos del código.', 'danger');
        return;
    }

    if (btn) btn.disabled = true;
    ocultarMensaje('codMsg');

    try {
        const resp = await fetch('controllers/ccoder.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ correo, codigo }).toString()
        });
        const json = await resp.json();

        if (json.ok) {
            if (json.contexto === 'recuperacion' && json.token) {
                window.location.href = 'index.php?pg=vreset&token=' + encodeURIComponent(json.token);
            } else {
                mostrarMensaje('codMsg', json.msg || 'Cuenta verificada correctamente.', 'success');
            }
        } else {
            mostrarMensaje('codMsg', json.msg || 'El código no es válido.', 'danger');
        }
    } catch (e) {
        mostrarMensaje('codMsg', 'Error de conexión con el servidor.', 'danger');
    } finally {
        if (btn) btn.disabled = false;
    }
}

/* ======================================================
   CONFIRMACIÓN FINAL (NUEVA CONTRASEÑA)
   ====================================================== */

async function guardarNuevaPassword(event) {
    event.preventDefault();

    const token    = document.getElementById('resToken').value.trim();
    const password = document.getElementById('resPassword').value;
    const confirm  = document.getElementById('resConfirm').value;
    const btn      = document.getElementById('btnReset');

    if (!token) {
        mostrarMensaje('resMsg', 'Enlace de recuperación inválido.', 'danger');
        return;
    }

    if (!pintarRequisitosClave(password)) {
        mostrarMensaje('resMsg', 'La contraseña no cumple con todos los requisitos indicados.', 'danger');
        return;
    }

    if (password !== confirm) {
        mostrarMensaje('resMsg', 'Las contraseñas no coinciden.', 'danger');
        return;
    }

    if (btn) btn.disabled = true;
    ocultarMensaje('resMsg');

    try {
        const resp = await fetch('controllers/creset.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ token, password, confirm_password: confirm }).toString()
        });
        const json = await resp.json();

        if (json.ok) {
            window.location.href = 'index.php?pg=login&msg=password_reset';
        } else {
            mostrarMensaje('resMsg', json.msg || 'No fue posible cambiar la contraseña.', 'danger');
        }
    } catch (e) {
        mostrarMensaje('resMsg', 'Error de conexión con el servidor.', 'danger');
    } finally {
        if (btn) btn.disabled = false;
    }
}