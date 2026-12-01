/* ==========================================================
   SIMU - Utilidades de carné (frente, reverso y código 128)
   ========================================================== */

(function (global) {
    function esc(valor) {
        return String(valor == null ? '' : valor)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function iniciales(nombre) {
        var partes = String(nombre || '')
            .trim()
            .split(/\s+/)
            .filter(Boolean);

        if (!partes.length) {
            return '?';
        }

        if (partes.length === 1) {
            return partes[0].substring(0, 2).toUpperCase();
        }

        return (partes[0][0] + partes[partes.length - 1][0]).toUpperCase();
    }

    function fecha(valor) {
        if (!valor) {
            return '—';
        }

        var limpio = String(valor).substring(0, 10);
        var partes = limpio.split('-');

        if (partes.length === 3) {
            return partes[2] + '/' + partes[1] + '/' + partes[0];
        }

        return valor;
    }

    function fechaHora(valor) {
        if (!valor) {
            return '—';
        }

        var normalizado = String(valor).replace(' ', 'T');
        var d = new Date(normalizado);

        if (isNaN(d.getTime())) {
            return valor;
        }

        return d.toLocaleDateString('es-CO', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        }) + ' ' + d.toLocaleTimeString('es-CO', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    /**
     * Construye el frente y el reverso del carné.
     * trab = fila de trabajador, carnet = fila de carnet (puede ser null).
     */
    function carnetHTML(trab, carnet) {
        trab = trab || {};
        carnet = carnet || {};

        var nombre = trab.nombre_completo || 'Sin nombre';
        var empresa = trab.empresa || 'Empresa';
        var cargo = trab.cargo || 'Sin cargo';
        var foto = carnet.foto_oficial || trab.foto_oficial || '';
        var tipoDoc = (trab.tipo_documento || 'CC') + ' ' + (trab.documento || '');
        var sangre = '';

        if (trab.grupo_sanguineo) {
            sangre = trab.grupo_sanguineo + (trab.factor_rh ? (' ' + trab.factor_rh) : '');
        }

        var codigo = carnet.codigo_barras || trab.codigo_barras || '';
        var numero = carnet.numero_interno || trab.numero_interno || 'Sin emitir';
        var expedicion = carnet.fecha_expedicion || trab.fecha_expedicion || '';
        var vigencia = carnet.fecha_vigencia || trab.fecha_vigencia || '';
        var telefono = trab.empresa_telefono || 'Línea institucional';
        var correo = trab.empresa_correo || 'contacto@empresa.com';
        var autoridad = carnet.autoridad_nombre || trab.autoridad_nombre || 'Autoridad de emisión';
        var autoridadDoc = carnet.autoridad_documento || trab.autoridad_documento || '';

        var fotoHTML = foto
            ? '<img src="' + esc(foto) + '" alt="Foto oficial">'
            : '<span>' + esc(iniciales(nombre)) + '</span>';

        var frente = ''
            + '<div class="simu-card-face simu-card-front">'
            + '  <div class="sc-head">'
            + '    <div class="sc-logo">SIMU</div>'
            + '    <div class="sc-company">'
            + '      <strong>' + esc(empresa) + '</strong>'
            + '      <small>Carné institucional</small>'
            + '    </div>'
            + '    <div class="sc-type">Personal</div>'
            + '  </div>'
            + '  <div class="sc-body">'
            + '    <div class="sc-photo">' + fotoHTML + '</div>'
            + '    <div class="sc-data">'
            + '      <div class="sc-name">' + esc(nombre) + '</div>'
            + '      <div class="sc-role">' + esc(cargo) + '</div>'
            + '      <div class="sc-row"><span>Documento</span><strong>' + esc(tipoDoc) + '</strong></div>'
            + (sangre ? '      <div class="sc-row"><span>Sangre / Rh</span><strong>' + esc(sangre) + '</strong></div>' : '')
            + '    </div>'
            + '  </div>'
            + '  <div class="sc-barcode">'
            + '    <svg class="simu-barcode" data-codigo="' + esc(codigo) + '"></svg>'
            + '    <span class="sc-code">' + esc(codigo || 'SIN CÓDIGO') + '</span>'
            + '  </div>'
            + '</div>';

        var reverso = ''
            + '<div class="simu-card-face simu-card-back">'
            + '  <div class="sc-back-title">Este carné es personal e intransferible</div>'
            + '  <div class="sc-back-row"><span>Número interno</span><strong>' + esc(numero) + '</strong></div>'
            + '  <div class="sc-back-row"><span>Expedición</span><strong>' + esc(fecha(expedicion)) + '</strong></div>'
            + '  <div class="sc-back-row"><span>Vigencia</span><strong>' + esc(fecha(vigencia)) + '</strong></div>'
            + '  <div class="sc-back-contact">'
            + '    En caso de pérdida o devolución comunícate al <strong>' + esc(telefono) + '</strong>'
            + '    o escribe a <strong>' + esc(correo) + '</strong>.'
            + '  </div>'
            + '  <div class="sc-sign">'
            + '    <span>Emitido por: <strong>' + esc(autoridad) + '</strong></span>'
            + '    <span>' + esc(autoridadDoc) + '</span>'
            + '  </div>'
            + '</div>';

        return '<div class="simu-cards-grid">' + frente + reverso + '</div>';
    }

    function renderBarcodes(scope) {
        var contenedor = scope || document;

        if (typeof global.JsBarcode !== 'function') {
            return;
        }

        contenedor.querySelectorAll('.simu-barcode[data-codigo]').forEach(function (svg) {
            var codigo = svg.getAttribute('data-codigo');

            if (!codigo) {
                return;
            }

            try {
                global.JsBarcode(svg, codigo, {
                    format: 'CODE128',
                    displayValue: false,
                    margin: 0,
                    height: 40,
                    width: 1.6,
                    background: '#ffffff',
                    lineColor: '#0f172a'
                });
            } catch (error) {
                // Si el código no es válido se deja el espacio en blanco.
            }
        });
    }

    global.SimuCarnet = {
        esc: esc,
        iniciales: iniciales,
        fecha: fecha,
        fechaHora: fechaHora,
        html: carnetHTML,
        renderBarcodes: renderBarcodes
    };
})(window);
