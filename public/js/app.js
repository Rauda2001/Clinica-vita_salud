(() => {
    const inactividadMaxima = 10 * 60 * 1000;
    const intervaloActividad = 60 * 1000;
    const tokenCsrf = document.body.dataset.sessionCsrf;
    const claveUltimaActividad = 'vitasalud:last-user-activity';
    const ultimaActividadGuardada = Number(localStorage.getItem(claveUltimaActividad));
    let ultimaActividad = Number.isFinite(ultimaActividadGuardada) && ultimaActividadGuardada > 0
        ? ultimaActividadGuardada
        : Date.now();
    let ultimoEnvioActividad = Date.now();
    let ultimoMovimiento = 0;
    let temporizadorCierre;
    let enviandoActividad = false;

    const cerrarPorInactividad = () => {
        window.location.replace('index.php?action=logout&expired=1');
    };

    const programarCierre = () => {
        window.clearTimeout(temporizadorCierre);
        const restante = inactividadMaxima - (Date.now() - ultimaActividad);
        if (restante <= 0) {
            cerrarPorInactividad();
            return;
        }
        temporizadorCierre = window.setTimeout(programarCierre, restante);
    };

    const enviarActividad = async () => {
        if (!tokenCsrf || enviandoActividad || Date.now() - ultimoEnvioActividad < intervaloActividad) return;
        enviandoActividad = true;
        try {
            const respuesta = await fetch('index.php?action=actividad_sesion', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Background-Request': '1'
                },
                body: new URLSearchParams({ csrf_token: tokenCsrf })
            });
            if (respuesta.status === 401) {
                cerrarPorInactividad();
                return;
            }
            if (!respuesta.ok) throw new Error('No fue posible renovar la sesión.');
            ultimoEnvioActividad = Date.now();
        } catch (error) {
            console.error('Error al renovar la sesión:', error);
        } finally {
            enviandoActividad = false;
        }
    };

    const registrarActividad = () => {
        const ahora = Date.now();
        if (ahora - ultimaActividad >= inactividadMaxima) {
            cerrarPorInactividad();
            return;
        }
        ultimaActividad = ahora;
        localStorage.setItem(claveUltimaActividad, String(ultimaActividad));
        programarCierre();
        enviarActividad();
    };

    ['pointerdown', 'keydown', 'input', 'change', 'touchstart', 'scroll'].forEach(evento => {
        document.addEventListener(evento, registrarActividad, { passive: true });
    });
    document.addEventListener('pointermove', () => {
        const ahora = Date.now();
        if (ahora - ultimoMovimiento >= 1000) {
            ultimoMovimiento = ahora;
            registrarActividad();
        }
    }, { passive: true });
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') registrarActividad();
    });
    window.addEventListener('storage', evento => {
        if (evento.key !== claveUltimaActividad || !evento.newValue) return;
        const actividadCompartida = Number(evento.newValue);
        if (Number.isFinite(actividadCompartida) && actividadCompartida > ultimaActividad) {
            ultimaActividad = actividadCompartida;
            programarCierre();
        }
    });

    const urlActual = new URL(window.location.href);
    if (urlActual.searchParams.has('background_refresh')) {
        urlActual.searchParams.delete('background_refresh');
        window.history.replaceState(window.history.state, '', urlActual.toString());
    }

    if (Date.now() - ultimaActividad >= inactividadMaxima) {
        cerrarPorInactividad();
        return;
    }
    programarCierre();
})();

document.addEventListener("DOMContentLoaded", function () {
    const camposSoloLetras = [
        "nombres",
        "apellidos",
        "contacto_emergencia_nombre"
    ];
    camposSoloLetras.forEach(nombre => {
        document.querySelectorAll(`[name="${nombre}"]`).forEach(campo => {
            campo.addEventListener("input", function () {
                this.value = this.value.replace(/[0-9]/g, "");
            });
        });
    });

    const camposSoloNumeros = [
        "dui",
        "telefono",
        "contacto_emergencia_telefono"
    ];
    camposSoloNumeros.forEach(nombre => {
        document.querySelectorAll(`[name="${nombre}"]`).forEach(campo => {
            campo.addEventListener("input", function () {
                this.value = this.value.replace(/[^0-9]/g, "");
                if (nombre === "dui" && this.value.length > 8) {
                    this.value = `${this.value.slice(0, 8)}-${this.value.slice(8, 9)}`;
                } else if (nombre !== "dui" && this.value.length > 4) {
                    this.value = `${this.value.slice(0, 4)}-${this.value.slice(4, 8)}`;
                }
            });
        });
    });

    // 1. CALCULO DINÁMICO DE EDAD EN ADMISIÓN
    const fechaNacInput = document.getElementById("fecha_nacimiento");
    const edadInput     = document.getElementById("edad_calculada");

    if (fechaNacInput && edadInput) {
        fechaNacInput.addEventListener("change", function () {
            if (this.value) {
                const nac = new Date(this.value);
                const hoy = new Date();
                let edad = hoy.getFullYear() - nac.getFullYear();
                if (hoy.getMonth() - nac.getMonth() < 0 || (hoy.getMonth() === nac.getMonth() && hoy.getDate() < nac.getDate())) {
                    edad--;
                }
                edadInput.value = edad >= 0 ? edad + " años" : "Fecha Incorrecta";
            }
        });
    }

    // 2. BUSCADOR EN VIVO DE PACIENTES (AJAX)
    const buscador = document.getElementById("buscar_paciente_input");
    const resultados = document.getElementById("tabla_resultados_pacientes");

    if (buscador && resultados) {
        buscador.addEventListener("keyup", function () {
            let query = this.value.trim();
            if (query.length >= 2) {
                fetch(`index.php?action=buscar_paciente_ajax&q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        resultados.innerHTML = "";
                        if(data.length === 0) {
                            resultados.innerHTML = `<tr><td class='text-center text-muted'>No hay coincidencias en Vita-Salud.</td></tr>`;
                            return;
                        }
                        data.forEach(p => {
                            let celdaAccion = "";
                            if(p.cita_hoy_id) {
                                // Si el sistema detecta que tiene cita hoy pero no está en la cola, permite meterlo de inmediato como 'Citado'
                                celdaAccion = `<form action="index.php?action=procesar_cola" method="POST">
                                                <input type="hidden" name="sub_accion" value="mover_a_cola">
                                                <input type="hidden" name="cita_id" value="${p.cita_hoy_id}">
                                                <button type="submit" class="btn btn-xs btn-info text-white py-0 px-2 fw-bold" style="font-size:11px;">Mover a Cola (Citado)</button>
                                               </form>`;
                            } else {
                                // Paciente regular sin cita, pasa por orden de llegada
                                celdaAccion = `<button class="btn btn-xs btn-warning py-0 px-2 fw-bold text-dark" style="font-size:11px;" onclick="abrirModalCola(${p.id})">+ Ingresar a Cola</button>`;
                            }

                            resultados.innerHTML += `
                                <tr>
                                    <td><b>${p.nombres} ${p.apellidos}</b><br><small class="text-muted">${p.expediente}</small></td>
                                    <td>${p.dui ? p.dui : 'Sin DUI'}</td>
                                    <td class="text-end">${celdaAccion}</td>
                                </tr>`;
                        });
                    });
            }
        });
    }
});

function abrirModalCola(id) {
    document.getElementById('modal_paciente_id').value = id;
    var myModal = new bootstrap.Modal(document.getElementById('modalEnviarCola'));
    myModal.show();
}

(() => {
    const iniciarActualizacionGeneral = () => {
        const contenidoActual = document.querySelector('.main-content');
        if (!contenidoActual || document.getElementById('cola-medico-pacientes')) return;

        const estado = document.createElement('div');
        estado.className = 'alert alert-warning py-2 px-3 small position-fixed bottom-0 end-0 m-3 shadow';
        estado.setAttribute('role', 'status');
        estado.textContent = 'No se pudo comprobar si hay cambios nuevos; se volverá a intentar.';
        estado.hidden = true;
        document.body.append(estado);

        let actualizando = false;
        let ultimaInteraccion = 0;
        const claveScroll = `vitasalud:auto-refresh-scroll:${window.location.href}`;
        const scrollGuardado = sessionStorage.getItem(claveScroll);
        const campos = Array.from(document.querySelectorAll('input, textarea, select'));
        const valorInicialCampo = new Map(campos.map(campo => [campo, obtenerValorCampo(campo)]));
        if (scrollGuardado !== null) {
            sessionStorage.removeItem(claveScroll);
            window.requestAnimationFrame(() => window.scrollTo(0, Number(scrollGuardado) || 0));
        }

        function obtenerValorCampo(campo) {
            if (campo.type === 'checkbox' || campo.type === 'radio') return campo.checked;
            if (campo.tagName === 'SELECT') {
                return Array.from(campo.options).map(opcion => opcion.selected);
            }
            return campo.value;
        }

        const tieneDatosSinGuardar = () => {
            for (const campo of document.querySelectorAll('input, textarea, select')) {
                if (campo.disabled || ['button', 'submit', 'reset', 'hidden'].includes(campo.type)) continue;
                if (!valorInicialCampo.has(campo) ||
                    JSON.stringify(obtenerValorCampo(campo)) !== JSON.stringify(valorInicialCampo.get(campo))) return true;
            }
            return false;
        };

        const puedeActualizar = () => {
            const elementoActivo = document.activeElement;
            const estaEditando = elementoActivo
                && ['INPUT', 'TEXTAREA', 'SELECT'].includes(elementoActivo.tagName);
            return document.visibilityState === 'visible'
                && Date.now() - ultimaInteraccion >= 3000
                && !tieneDatosSinGuardar()
                && !estaEditando
                && !document.querySelector('.modal.show, .offcanvas.show');
        };

        const comprobarCambios = async () => {
            if (actualizando || !puedeActualizar()) return;
            actualizando = true;
            try {
                const respuesta = await fetch(window.location.href, {
                    cache: 'no-store',
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-Background-Request': '1'
                    }
                });
                if (!respuesta.ok) throw new Error('No fue posible consultar la página actual.');

                const pagina = new DOMParser().parseFromString(await respuesta.text(), 'text/html');
                const contenidoNuevo = pagina.querySelector('.main-content');
                if (!contenidoNuevo) throw new Error('La respuesta no contiene el panel esperado.');
                estado.hidden = true;

                if (contenidoActual.textContent.replace(/\s+/g, ' ').trim()
                    !== contenidoNuevo.textContent.replace(/\s+/g, ' ').trim()
                    && puedeActualizar()) {
                    sessionStorage.setItem(claveScroll, String(window.scrollY));
                    const urlRecarga = new URL(window.location.href);
                    urlRecarga.searchParams.set('background_refresh', '1');
                    window.location.assign(urlRecarga.toString());
                }
            } catch (error) {
                estado.hidden = false;
            } finally {
                actualizando = false;
            }
        };

        ['pointerdown', 'keydown', 'input', 'change', 'touchstart'].forEach(evento => {
            document.addEventListener(evento, () => {
                ultimaInteraccion = Date.now();
            }, { passive: true });
        });

        window.setInterval(comprobarCambios, 5000);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', iniciarActualizacionGeneral, { once: true });
    } else {
        iniciarActualizacionGeneral();
    }
})();