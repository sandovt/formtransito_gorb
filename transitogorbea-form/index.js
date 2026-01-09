// Alertas
let alertaNombreMostrada = false;
let alertaRutMostrada = false;
let alertaEdadMostrada = false;
let alertaPesoMostrada = false;
let alertaEstaturaMostrada = false;
let alertaCorreoMostrada = false;
let alertaCelularMostrada = false;

// Validación Celular
document.addEventListener('DOMContentLoaded', function () {
  const inputCelular = document.getElementById('celular');
  const validarCelular = function () {
    let valor = inputCelular.value.replace(/\s/g, '');

    let valorFormateado = '';
    if (valor.length > 4) {
      valorFormateado = valor.substring(0, 4) + ' ' + valor.substring(4, 8);
    } else {
      valorFormateado = valor;
    }

    inputCelular.value = valorFormateado;

    if (valor.match(/^\d{8}$/)) {
      inputCelular.classList.remove('is-invalid');
      inputCelular.classList.add('is-valid');
    } else {
      inputCelular.classList.remove('is-valid');
      if (inputCelular.value.length > 0) {
        inputCelular.classList.add('is-invalid');

      } else {
        inputCelular.classList.remove('is-invalid');
        inputCelular.classList.remove('is-valid');
        inputCelular.focus()
        inputCelular.select()
      }
    }
  };

  inputCelular.addEventListener('input', validarCelular);

  inputCelular.addEventListener('keypress', function (e) {
    const charCode = (e.which) ? e.which : e.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 32) {
      e.preventDefault();
    }
  });
});


function limpiarFormatoRut(rut) {
  return rut.replace(/\./g, '').toUpperCase();
}

function validarRut(value) {
  value = limpiarFormatoRut(value);
  if (!/^\d{7,8}-[0-9K]$/.test(value)) {
    throw new Error('El RUT debe ingresarse sin puntos y con guion (ej: 12345678-K).');
  }

  const [rutBase, digitoVerificador] = value.split('-');
  let suma = 0, multiplicador = 2;
  for (let i = rutBase.length - 1; i >= 0; i--) {
    suma += parseInt(rutBase[i]) * multiplicador;
    multiplicador = (multiplicador === 7) ? 2 : multiplicador + 1;
  }

  let dvCalculado = 11 - (suma % 11);
  dvCalculado = dvCalculado === 11 ? '0' : dvCalculado === 10 ? 'K' : dvCalculado.toString();
  if (digitoVerificador !== dvCalculado) {
    throw new Error('El RUT no es válido.');
  }
}

function formatearNombre(texto) {
  return texto.toLowerCase().replace(/(^|\s)[a-záéíóúüñ]/g, l => l.toUpperCase()).trim().replace(/\s+/g, ' ');
}

function nombreValido(texto) {
  return /^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ'\-\s]{3,60}$/.test(texto);
}

function nombreValidoUsuario(nombre) {
  const soloCaracteresPermitidos = /^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]+$/;
  if (!soloCaracteresPermitidos.test(nombre.trim())) {
    return false;
  }

  const palabras = nombre.trim().split(/\s+/).filter(Boolean);
  return palabras.length >= 2;
}

function mostrarInputCondicional(idDiv, idInput, mostrar, limpiarTexto = false) {
  const div = document.getElementById(idDiv);
  const input = document.getElementById(idInput);
  if (mostrar) {
    div.style.display = 'flex';
    input.value = "";
    if (limpiarTexto) document.getElementById(limpiarTexto).value = "";
  } else {
    div.style.display = 'none';
    input.value = "No";
    if (limpiarTexto) document.getElementById(limpiarTexto).value = "";
  }
}

function actualizarCampo(idCampo, valor) {
  document.getElementById(idCampo).value = valor;
}

function agregarFila() {
  const tabla = document.getElementById('tablaMedicamentos').getElementsByTagName('tbody')[0];
  const nuevaFila = tabla.rows[0].cloneNode(true);
  const inputs = nuevaFila.getElementsByTagName('input');
  for (let input of inputs) input.value = "";

  const celdaAccion = nuevaFila.insertCell(-1);
  const btnEliminar = document.createElement('button');
  btnEliminar.type = 'button';
  btnEliminar.textContent = '-';
  btnEliminar.className = 'btn btn-danger btn-sm';
  btnEliminar.onclick = () => eliminarFila(btnEliminar);
  celdaAccion.appendChild(btnEliminar);

  tabla.appendChild(nuevaFila);
}

function eliminarFila(boton) {
  const fila = boton.closest('tr');
  const tabla = document.getElementById('tablaMedicamentos').getElementsByTagName('tbody')[0];
  if (tabla.rows.length > 1) {
    fila.remove();
  } else {
    alert('Debe haber al menos una fila de medicamento.');
  }
}

function validarCamposStep(stepId) {
  const step = document.getElementById(`step${stepId}`);
  const requiredElements = step.querySelectorAll('[required]');
  const checkedRadios = new Set();
  const erroresMostrados = new Set();

  for (let el of requiredElements) {
    if (el.offsetParent === null || el.disabled) continue;

    if (el.type === 'radio') {
      if (checkedRadios.has(el.name)) continue;
      checkedRadios.add(el.name);

      const radios = step.querySelectorAll(`input[name="${el.name}"]`);
      const algunoMarcado = Array.from(radios).some(r => r.checked);
      if (!algunoMarcado) {
        if (!erroresMostrados.has(el.name)) {
          alert(`Por favor, seleccione una opción.`);
          erroresMostrados.add(el.name);
        }
        radios[0].focus();
        return false;
      }

    } else {
      if (!el.value.trim() && !erroresMostrados.has(el.name)) {
        alert(`Por favor complete todos los campos`);
        erroresMostrados.add(el.name);
        el.focus();
        return false;
      }
    }
  }

  return true;
}

function validarTodoAntesDeGuardar() {
  for (let paso = 1; paso <= 9; paso++) {
    const step = document.getElementById(`step${paso}`);
    step.classList.add('active');
    if (!validarCamposStep(paso)) {
      nextStep(paso);
      return false;
    }
    step.classList.remove('active');
  }

  sincronizarCamposLicencia();
  juntarMedicamentos();

  const opcionCapturar = document.getElementById('opcionCapturarRadio');

  if (opcionCapturar && opcionCapturar.checked) {
    if (!validarCedula()) {
      nextStep(7);
      return false;
    }
  }

  const opcionCapturarLicencia = document.getElementById('opcionCapturarRadioLicencia');

  if (opcionCapturarLicencia && opcionCapturarLicencia.checked) {
    if (!validarLicenciaCaptura()) {
      nextStep(8);
      return false;
    }
  }


  if (!signaturePad || signaturePad.isEmpty()) {
    alert("Debe firmar antes de guardar.");
    nextStep(9);
    return false;
  }

  document.getElementById('firmaImg').value = signaturePad.toDataURL('image/png');
  return true;

}

function nextStepValidado(actual, siguiente) {
  if (!validarCamposStep(actual)) {
    return false;
  }

  const tabs = document.querySelectorAll('.tab-pane');
  const navLinks = document.querySelectorAll('#stepTabs .nav-link');
  tabs.forEach(tab => tab.classList.remove('show', 'active'));
  navLinks.forEach(link => link.classList.remove('active'));

  document.getElementById(`step${siguiente}`).classList.add('show', 'active');
  navLinks[siguiente - 1].classList.add('active');

  if (siguiente === 8) setTimeout(resizeFirmaCanvas, 200);

  return true;
}


function toggleLicencia(tieneLicencia) {
  const bloque = document.getElementById('bloqueLicencia');
  bloque.style.display = tieneLicencia ? 'block' : 'none';
  if (!tieneLicencia) {
    document.querySelectorAll('#bloqueLicencia input[type=radio]').forEach(el => el.checked = false);
  }
}

function limpiarFirma() {
  if (signaturePad) {
    signaturePad.clear();
    document.getElementById('firmaImg').value = '';
  }
}

function validarCamposStep(stepId) {
  const step = document.getElementById(`step${stepId}`);
  const requiredElements = step.querySelectorAll('[required]');
  const checkedRadios = new Set();
  const erroresMostrados = new Set();

  for (let el of requiredElements) {
    if (el.offsetParent === null || el.disabled) continue;

    if (el.type === 'radio') {
      if (checkedRadios.has(el.name)) continue;
      checkedRadios.add(el.name);
      const radios = step.querySelectorAll(`input[name="${el.name}"]`);
      const algunoMarcado = Array.from(radios).some(r => r.checked);

      if (!algunoMarcado) {
        if (!erroresMostrados.has(el.name)) {
          alert(`Por favor, seleccione una opción.`);
          erroresMostrados.add(el.name);
        }
        radios[0].focus();
        return false;
      }
    } else {
      if (!el.value.trim() && !erroresMostrados.has(el.name)) {
        alert(`Por favor complete todos los campos`);
        erroresMostrados.add(el.name);
        el.focus();
        return false;
      }
    }
  }

  return true;
}

document.addEventListener('DOMContentLoaded', function () {
  const radioButtons = document.querySelectorAll('input[name="opcion_licencia"]');
  const contentPanels = document.querySelectorAll('.content-panel-licencia');

  function showPanel(targetId) {
    contentPanels.forEach(panel => {
      panel.style.display = 'none';
    });

    const targetPanel = document.querySelector(targetId);
    if (targetPanel) {
      targetPanel.style.display = 'block';
    }
  }

  radioButtons.forEach(radio => {
    radio.addEventListener('change', function () {
      if (this.checked) {
        const targetId = this.getAttribute('data-target');
        showPanel(targetId);
      }
    });
  });

  const initialChecked = document.querySelector('input[name="opcion_licencia"]:checked');
  if (initialChecked) {
    showPanel(initialChecked.getAttribute('data-target'));
  }
});

function limpiarFileInputLicencia(inputId, previewId) {
  const fileInput = document.getElementById(inputId);
  if (fileInput) {
    fileInput.value = '';
  }

  const previewImageLicencia = document.getElementById(previewId);
  if (previewImageLicencia) {
    previewImageLicencia.src = '';
    const previewContainer = previewImageLicencia.closest('div[id$="-preview-licencia"]');
    if (previewContainer) {
      previewContainer.style.display = 'none';
    }
  }
}

function limpiarCamposCapturaLicencia() {
  document.getElementById('foto_frente-licencia').value = '';
  document.getElementById('foto_reverso-licencia').value = '';

  document.getElementById('front-image-licencia').src = '';
  document.getElementById('back-image-licencia').src = '';
  document.getElementById('front-preview-licencia').style.display = 'none';
  document.getElementById('back-preview-licencia').style.display = 'none';

  if (typeof window.limpiarCapturaLicencia === 'function') {
    window.limpiarCapturaLicencia();
  }
}


document.addEventListener('DOMContentLoaded', function () {
  const radioButtonsLicencia = document.querySelectorAll('input[name="opcion_licencia"]');
  const contentPanelsLicencia = document.querySelectorAll('.content-panel-licencia');

  const radioSubirLicencia = document.getElementById('opcionSubirRadioLicencia');
  const radioCapturarLicencia = document.getElementById('opcionCapturarRadioLicencia');

  const PANEL_CAPTURAR_LICENCIA_ID = '#panel-capturarLicencia';

  function showPanelLicencia(targetId) {
    contentPanelsLicencia.forEach(panel => {
      panel.style.display = 'none';
    });

    const targetPanel = document.querySelector(targetId);
    if (targetPanel) {
      targetPanel.style.display = 'block';
    }

    const isCapturaPanel = targetId === PANEL_CAPTURAR_LICENCIA_ID;

    if (!isCapturaPanel) {

      if (typeof window.detenerCapturaLicencia === 'function') {
        window.detenerCapturaLicencia();
      }
      if (typeof window.limpiarCapturaLicencia === 'function') {
        window.limpiarCapturaLicencia();
      }
    }
  }

  radioButtonsLicencia.forEach(radio => {
    radio.addEventListener('change', function () {
      if (this.checked) {
        const targetId = this.getAttribute('data-target');
        showPanelLicencia(targetId);

        handleOpcionChangeLicencia(this);
      }
    });
  });

  function handleOpcionChangeLicencia(radioElement) {
    const opcionSeleccionada = radioElement.id;

    if (opcionSeleccionada === 'opcionSubirRadioLicencia') {

      limpiarCamposCapturaLicencia();

    } else if (opcionSeleccionada === 'opcionCapturarRadioLicencia') {

      limpiarFileInputLicencia('fotoLicenciaFrente', 'previewFrente');
      limpiarFileInputLicencia('fotoLicenciaReverso', 'previewReverso');
    }
  }

  if (radioSubirLicencia) {
    radioSubirLicencia.addEventListener('change', function () {
      handleOpcionChangeLicencia(this);
    });
  }

  if (radioCapturarLicencia) {
    radioCapturarLicencia.addEventListener('change', function () {
      handleOpcionChangeLicencia(this);
    });
  }

  const initialCheckedLicencia = document.querySelector('input[name="opcion_licencia"]:checked');
  if (initialCheckedLicencia) {
    showPanelLicencia(initialCheckedLicencia.getAttribute('data-target'));
    handleOpcionChangeLicencia(initialCheckedLicencia);
  }
});


function limpiarFileInput(inputId, previewId) {
  const fileInput = document.getElementById(inputId);
  if (fileInput) {
    fileInput.value = '';
  }
  const previewImage = document.getElementById(previewId);
  if (previewImage) {
    previewImage.src = '';
    previewImage.style.display = 'none';
  }
}

function limpiarCamposCaptura() {
  document.getElementById('foto_frente').value = '';
  document.getElementById('foto_reverso').value = '';

  document.getElementById('front-image').src = '';
  document.getElementById('back-image').src = '';
  document.getElementById('front-preview').style.display = 'none';
  document.getElementById('back-preview').style.display = 'none';

}

document.addEventListener('DOMContentLoaded', function () {
  const radioSubir = document.getElementById('opcionSubirRadio');
  const radioCapturar = document.getElementById('opcionCapturarRadio');

  radioSubir.addEventListener('change', function () {
    if (this.checked) {
      if (typeof window.detenerCapturaCarnet === 'function') {
        window.detenerCapturaCarnet();
      }
      if (typeof window.limpiarCapturaCarnet === 'function') {
        window.limpiarCapturaCarnet();
      }
    }
  });

  function handleOpcionChange(event) {
    const opcionSeleccionada = event.target.id;

    if (opcionSeleccionada === 'opcionSubirRadio') {
      const eventStop = new Event('carnetCaptureStop');
      document.dispatchEvent(eventStop);
      limpiarCamposCaptura();

    } else if (opcionSeleccionada === 'opcionCapturarRadio') {
      limpiarFileInput('fotoCarnetFrente', 'previewCarnetFrente');
      limpiarFileInput('fotoCarnetReverso', 'previewCarnetReverso');

    }
  }

  if (radioSubir) {
    radioSubir.addEventListener('change', handleOpcionChange);
  }
  if (radioCapturar) {
    radioCapturar.addEventListener('change', handleOpcionChange);
  }


});

document.addEventListener('DOMContentLoaded', function () {
  const radioButtons = document.querySelectorAll('input[name="opcion_carnet"]');
  const contentPanels = document.querySelectorAll('.content-panel');

  function showPanel(targetId) {
    contentPanels.forEach(panel => {
      panel.style.display = 'none';
    });

    const targetPanel = document.querySelector(targetId);
    if (targetPanel) {
      targetPanel.style.display = 'block';
    }
  }

  radioButtons.forEach(radio => {
    radio.addEventListener('change', function () {
      if (this.checked) {
        const targetId = this.getAttribute('data-target');
        showPanel(targetId);
      }
    });
  });

  const initialChecked = document.querySelector('input[name="opcion_carnet"]:checked');
  if (initialChecked) {
    showPanel(initialChecked.getAttribute('data-target'));
  }
});


function nextStep(numero) {
  const tabs = document.querySelectorAll('.tab-pane');
  const navLinks = document.querySelectorAll('#stepTabs .nav-link');

  tabs.forEach(tab => tab.classList.remove('show', 'active'));
  navLinks.forEach(link => link.classList.remove('active'));

  if (numero > 1) {
    const previousLink = navLinks[numero - 2];

    previousLink.classList.add('bg-completed-step', 'text-dark');
    previousLink.classList.remove('bg-primary', 'disabled');

    if (!previousLink.querySelector('.step-check-icon')) {
      previousLink.innerHTML += `
                <i class="bi bi-check-circle-fill align-items-end fs-4 step-check-icon text-success"></i>
            `;
    }
  }

  const currentTab = document.getElementById(`step${numero}`);
  const currentLink = navLinks[numero - 1];

  currentTab.classList.add('show', 'active');
  currentLink.classList.add('active');


};

function validarLicencia() {
  const tieneLicencia = document.querySelector('input[name="posee_licencia"]:checked')?.value === 'Si';

  if (tieneLicencia) {
    const categorias = ['profesional', 'no_profesional', 'especiales', 'antes_fecha'];
    let seleccionValida = false;

    for (const nombre of categorias) {
      const opciones = document.getElementsByName(nombre);
      if ([...opciones].some(op => op.checked)) {
        seleccionValida = true;
        break;
      }
    }

    if (!seleccionValida) {
      alert("Debe seleccionar al menos una subcategoría de licencia si indicó que posee una.");
      return false;
    }
  }

  return true;
};

function mostrarCondicional(idContenedor, idCampo, mostrar, limpiarTexto = false) {
  const div = document.getElementById(idContenedor);
  const input = document.getElementById(idCampo);

  if (!div || !input) return;

  if (mostrar) {
    div.style.display = 'flex';
    input.value = "";
    if (limpiarTexto) {
      const campoTexto = document.getElementById(limpiarTexto);
      if (campoTexto) campoTexto.value = '';
    }
  } else {
    div.style.display = 'none';
    input.value = "No";
    if (limpiarTexto) {
      const campoTexto = document.getElementById(limpiarTexto);
      if (campoTexto) campoTexto.value = '';
    }
  }
}

function mostrarInputCancer(mostrar) {
  const inputDiv = document.getElementById('inputTipoCancer');
  const inputHidden = document.getElementById('cancer');
  const textoCancer = document.getElementById('textoCancer');
  inputDiv.style.display = mostrar ? 'flex' : 'none';
  inputHidden.value = mostrar ? (textoCancer.value ? "Si - " + textoCancer.value : "Si") : "No";
}

document.addEventListener('DOMContentLoaded', () => {
  const inputCancer = document.getElementById('textoCancer');
  const inputOperado = document.getElementById('textoOperado');
  const inputOtraEnfermedad = document.getElementById('textoOtraEnfermedad');
  const inputLicenciaMedica = document.getElementById('textoLicenciaMas');


  inputCancer.addEventListener('input', () => {
    inputCancer.value = inputCancer.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]/g, '');
  });

  inputCancer.value = formatearNombre(inputCancer.value);

  inputCancer.addEventListener('blur', () => {
    if (nombreValido(inputCancer.value)) {
      inputCancer.classList.remove('is-invalid');
      inputCancer.classList.add('is-valid');
      alertaCancerMostrada = false;
    } else {
      inputCancer.classList.remove('is-valid');
      inputCancer.classList.add('is-invalid');
    }
  })

  inputOperado.addEventListener('input', () => {
    inputOperado.value = inputOperado.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]/g, '');
  });

  inputOperado.value = formatearNombre(inputOperado.value);

  inputOperado.addEventListener('blur', () => {
    if (nombreValido(inputOperado.value)) {
      inputOperado.classList.remove('is-invalid');
      inputOperado.classList.add('is-valid');
      alertaOperadoMostrada = false;
    } else {
      inputOperado.classList.remove('is-valid');
      inputOperado.classList.add('is-invalid');
    }
  })

  inputOtraEnfermedad.addEventListener('input', () => {
    inputOtraEnfermedad.value = inputOtraEnfermedad.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]/g, '');
  });

  inputOtraEnfermedad.value = formatearNombre(inputOtraEnfermedad.value);

  inputOtraEnfermedad.addEventListener('blur', () => {
    if (nombreValido(inputOtraEnfermedad.value)) {
      inputOtraEnfermedad.classList.remove('is-invalid');
      inputOtraEnfermedad.classList.add('is-valid');
      alertaOtraEnfermedadMostrada = false;
    } else {
      inputOtraEnfermedad.classList.remove('is-valid');
      inputOtraEnfermedad.classList.add('is-invalid');
    }
  })

  inputLicenciaMedica.addEventListener('input', () => {
    inputLicenciaMedica.value = inputLicenciaMedica.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]/g, '');
  });

  inputLicenciaMedica.value = formatearNombre(inputLicenciaMedica.value);

  inputLicenciaMedica.addEventListener('blur', () => {
    if (nombreValido(inputLicenciaMedica.value)) {
      inputLicenciaMedica.classList.remove('is-invalid');
      inputLicenciaMedica.classList.add('is-valid');
      alertaLicenciaMedicaMostrada = false;
    } else {
      inputLicenciaMedica.classList.remove('is-valid');
      inputLicenciaMedica.classList.add('is-invalid');
    }
  })

})


function mostrarOpcionesCataratas(mostrar) {
  const opciones = document.getElementById('opcionesCataratas');
  const inputHidden = document.getElementById('cataratas');

  if (mostrar) {
    opciones.style.display = 'flex';
    inputHidden.value = "Si";
  } else {
    opciones.style.display = 'none';
    inputHidden.value = "No";
    const ojos = document.getElementsByName('cataratas_ojo');
    ojos.forEach((o) => { o.checked = false; });
  }
}

function actualizarCataratas(ojo) {
  const inputHidden = document.getElementById('cataratas');
  inputHidden.value = "Si - " + ojo;
}

function mostrarOpcionesGlaucoma(mostrar) {
  const opciones = document.getElementById('opcionesGlaucoma');
  const inputHidden = document.getElementById('glaucoma');

  if (mostrar) {
    opciones.style.display = 'flex';
    inputHidden.value = "Si";
  } else {
    opciones.style.display = 'none';
    inputHidden.value = "No";
    const ojos = document.getElementsByName('glaucoma_ojo');
    ojos.forEach((o) => { o.checked = false; });
  }
}

function actualizarGlaucoma(ojo) {
  const inputHidden = document.getElementById('glaucoma');
  inputHidden.value = "Si - " + ojo;
}

function mostrarOpcionesRetina(mostrar) {
  const opciones = document.getElementById('opcionesRetina');
  const inputHidden = document.getElementById('enfermedad_retina');

  if (mostrar) {
    opciones.style.display = 'flex';
    inputHidden.value = "Si";
  } else {
    opciones.style.display = 'none';
    inputHidden.value = "No";
    const ojos = document.getElementsByName('enfermedad_retina_ojo');
    ojos.forEach((o) => { o.checked = false; });
  }
}

function actualizarRetina(ojo) {
  const inputHidden = document.getElementById('enfermedad_retina');
  inputHidden.value = "Si - " + ojo;
}

function mostrarInputOperado(mostrar) {
  const inputDiv = document.getElementById('inputOperado');
  const inputHidden = document.getElementById('operado');
  const texto = document.getElementById('textoOperado');
  inputDiv.style.display = mostrar ? 'flex' : 'none';
  inputHidden.value = mostrar ? (texto.value ? "Si - " + texto.value : "Si") : "No";
}

function mostrarInputEnfermedad(mostrar) {
  const inputDiv = document.getElementById('inputOtraEnfermedad');
  const inputHidden = document.getElementById('otra_enfermedad');
  const texto = document.getElementById('textoOtraEnfermedad');
  inputDiv.style.display = mostrar ? 'flex' : 'none';
  inputHidden.value = mostrar ? (texto.value ? "Si - " + texto.value : "Si") : "No";
}

function mostrarInputLicencia(mostrar) {
  const inputDiv = document.getElementById('inputLicenciaMas');
  const inputHidden = document.getElementById('licencia_mas');
  const texto = document.getElementById('textoLicenciaMas');
  inputDiv.style.display = mostrar ? 'flex' : 'none';
  inputHidden.value = mostrar ? (texto.value ? "Si - " + texto.value : "Si") : "No";
}

function mostrarInputAccidente(mostrar) {
  const inputDivAccidente = document.getElementById('inputAccidente');
  const inputHiddenAccidente = document.getElementById('accidente');
  const textoAccidente = document.getElementById('textoAccidente');

  if (mostrar) {
    inputDivAccidente.style.display = 'flex';
    inputHiddenAccidente.value = "Si";
    textoAccidente.value = "";
  } else {
    inputDivAccidente.style.display = 'none';
    textoAccidente.value = "Sin Accidentes";
    inputHiddenAccidente.value = "No";
  }
}

function validarFormularioAccidente(event) {
  const accidenteSi = document.getElementById('accidenteSi').checked;
  const textoAccidente = document.getElementById('textoAccidente').value.trim();
  const inputHiddenAccidente = document.getElementById('accidente');

  if (accidenteSi) {
    if (textoAccidente === "") {
      document.getElementById('textoAccidente').value = "No aplica";
    }
    inputHiddenAccidente.value = "Si";
  } else {
    inputHiddenAccidente.value = "No";
    document.getElementById('textoAccidente').value = "No aplica";
  }
}

function mostrarTablaMedicamentos(mostrar) {
  const container = document.getElementById('tablaMedicamentosContainer');
  const medicamento = document.getElementById('medicamento');
  const cantidad = document.getElementById('cantidad');
  const motivo = document.getElementById('motivo');

  if (mostrar) {
    container.style.display = 'block';
    medicamento.value = "";
    cantidad.value = "";
    motivo.value = "";
  } else {
    container.style.display = 'none';
    medicamento.value = "No";
    cantidad.value = "No";
    motivo.value = "No";
  }
}

function previewImage(inputElement, previewImageId) {
  const preview = document.getElementById(previewImageId);

  if (inputElement.files && inputElement.files[0]) {
    const file = inputElement.files[0];
    const reader = new FileReader();

    if (file.type.startsWith('image/')) {
      reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
      }
      reader.readAsDataURL(file);
    } else {
      preview.src = '';
      preview.style.display = 'none';
      alert('El archivo seleccionado no es una imagen válida (PNG, JPG o JPEG).');
    }
  } else {
    preview.src = '';
    preview.style.display = 'none';
  }
}

function limpiarFotoCarnet(buttonElement) {
  const row = buttonElement.closest('tr');

  const fileInput = row.querySelector('input[type="file"]');

  let previewImageId;
  if (fileInput.id === 'fotoCarnetFrente') {
    previewImageId = 'previewCarnetFrente';
  } else if (fileInput.id === 'fotoCarnetReverso') {
    previewImageId = 'previewCarnetReverso';
  }

  fileInput.value = '';

  if (previewImageId) {
    const preview = document.getElementById(previewImageId);
    if (preview) {
      preview.src = '';
      preview.style.display = 'none';
    }
  }
}

function limpiarFotoLicencia(buttonElement) {
  const row = buttonElement.closest('tr');

  const fileInput = row.querySelector('input[type="file"]');

  let previewImageId;
  if (fileInput.id === 'fotoLicenciaFrente') {
    previewImageId = 'previewFrente';
  } else if (fileInput.id === 'fotoLicenciaReverso') {
    previewImageId = 'previewReverso';
  }

  fileInput.value = '';

  if (previewImageId) {
    const preview = document.getElementById(previewImageId);
    if (preview) {
      preview.src = '';
      preview.style.display = 'none';
    }
  }
}


function toggleAccidente(mostrar) {
  const detalle = document.getElementById('detalleAccidente');
  detalle.style.display = mostrar ? 'block' : 'none';
}

function prevStep(numero) {
  const tabs = document.querySelectorAll('.tab-pane');
  const navLinks = document.querySelectorAll('#stepTabs .nav-link');

  tabs.forEach(tab => tab.classList.remove('show', 'active'));
  navLinks.forEach(link => link.classList.remove('active'));

  const currentTab = document.getElementById(`step${numero}`);
  const currentLink = navLinks[numero - 1];

  currentTab.classList.add('show', 'active');
  currentLink.classList.add('active');

  const nextStepIndex = numero - 1;
  if (nextStepIndex < navLinks.length) {
    const nextLink = navLinks[nextStepIndex];

    nextLink.classList.remove('bg-completed-step', 'text-dark');

    const checkIcon = nextLink.querySelector('.step-check-icon');
    if (checkIcon) {
      checkIcon.remove();
    }
  }


  if (numero === 9) {
  }
}



function nombreValidoDroga(nombre) {
  const soloCaracteresPermitidos = /^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]+$/;
  if (!soloCaracteresPermitidos.test(nombre.trim())) {
    return false;
  }

  const palabras = nombre.trim().split(/\s+/).filter(Boolean);
  return palabras.length >= 2;
}


let alertaNombreDrogasMostrada = false;
let alertaRutDrogasMostrada = false;
document.addEventListener('DOMContentLoaded', () => {
  const inputNombreDroga = document.getElementById('nombre_drogas');
  const inputRutDroga = document.getElementById('rut_drogas');
  const inputDireccion = document.getElementById('direccion');
  const inputCiudad = document.getElementById('ciudad');


  inputNombreDroga.addEventListener('input', () => {
    inputNombreDroga.value = inputNombreDroga.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]/g, '');
  });

  inputNombreDroga.addEventListener('blur', () => {
    inputNombreDroga.value = formatearNombre(inputNombreDroga.value);
    if (nombreValidoDroga(inputNombreDroga.value)) {
      inputNombreDroga.classList.remove('is-invalid');
      inputNombreDroga.classList.add('is-valid');
      alertaNombreDrogasMostrada = false;
    } else {
      inputNombreDroga.classList.remove('is-valid');
      inputNombreDroga.classList.add('is-invalid');
      if (!alertaNombreDrogasMostrada) {
        alert('Por favor, ingrese su primero nombre y ambos apellidos.');
        alertaNombreDrogasMostrada = true;
      }
    }
  });

  inputRutDroga.addEventListener('blur', () => {
    try {
      const limpio = limpiarFormatoRut(inputRutDroga.value.trim());
      validarRut(limpio);
      inputRutDroga.value = limpio;
      inputRutDroga.classList.remove('is-invalid');
      inputRutDroga.classList.add('is-valid');
      alertaRutMostrada = false;
    } catch (error) {
      inputRutDroga.classList.remove('is-valid');
      inputRutDroga.classList.add('is-invalid');
      if (!alertaRutMostrada) {
        alert(error.message);
        alertaRutMostrada = true;
      }
    }
  });

  inputDireccion.addEventListener('input', () => {
    inputDireccion.value = inputDireccion.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9#\s]/g, '');
  })

  inputDireccion.addEventListener('blur', () => {
    inputDireccion.value = formatearNombre(inputDireccion.value);
    if (formatearNombre(inputDireccion.value)) {
      inputDireccion.classList.remove('is-invalid');
      inputDireccion.classList.add('is-valid');
    } else {
      inputDireccion.classList.remove('is-valid');
      inputDireccion.classList.add('is-invalid');
    }
  });

  inputCiudad.addEventListener('input', () => {
    inputCiudad.value = inputCiudad.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]/g, '');
  })

  inputCiudad.addEventListener('blur', () => {
    inputCiudad.value = formatearNombre(inputCiudad.value);
    if (nombreValido(inputCiudad.value)) {
      inputCiudad.classList.remove('is-invalid');
      inputCiudad.classList.add('is-valid');
    } else {
      inputCiudad.classList.remove('is-valid');
      inputCiudad.classList.add('is-invalid');
    }
  });

});



document.addEventListener('DOMContentLoaded', () => {
  const canvas = document.getElementById('firma');
  const firmaImg = document.getElementById('firmaImg');

  function ajustarCanvas() {
    const rect = canvas.getBoundingClientRect();
    const ratio = window.devicePixelRatio || 1;
    canvas.width = rect.width * ratio;
    canvas.height = rect.height * ratio;
    const ctx = canvas.getContext('2d');
    ctx.setTransform(1, 0, 0, 1, 0, 0);
    ctx.scale(ratio, ratio);
  }

  ajustarCanvas();
  window.addEventListener('resize', ajustarCanvas);

  signaturePad = new SignaturePad(canvas, {
    penColor: 'black',
    backgroundColor: 'white'
  });

  canvas.addEventListener('mouseup', () => {
    if (!signaturePad.isEmpty()) {
      firmaImg.value = signaturePad.toDataURL('image/png');
    }
  });

  canvas.addEventListener('touchend', () => {
    if (!signaturePad.isEmpty()) {
      firmaImg.value = signaturePad.toDataURL('image/png');
    }
  });
});


function sincronizarCamposLicencia() {
  const grupos = ['profesional', 'no_profesional', 'especiales', 'antes_fecha'];

  grupos.forEach(grupo => {
    const seleccionados = Array.from(document.querySelectorAll(`input[name="${grupo}"]:not([type="hidden"]):checked`))
      .map(input => input.value);

    const hidden = document.querySelector(`input[type="hidden"][name="${grupo}"]`);
    if (hidden) {
      hidden.value = seleccionados.length > 0 ? seleccionados.join(', ') : "No";
    }
  });
}

document.addEventListener('DOMContentLoaded', function () {
  const formulario = document.querySelector('form');
  if (formulario) {
    formulario.addEventListener('submit', validarTodo);

    inicializarValores();
    inicializarEventListeners();

    document.querySelectorAll('#tablaMedicamentos tbody tr:first-child input').forEach(input => {
      input.addEventListener('input', juntarMedicamentos);
    });
  }

  const radios = document.querySelectorAll('input[type="radio"]');
  radios.forEach(radio => {
    radio.addEventListener('change', function () {
      if (this.name === 'cancer_radio') mostrarInputCancer(this.value === 'Si');
      if (this.name === 'operado_radio') mostrarInputOperado(this.value === 'Si');
      if (this.name === 'otra_enfermedad_radio') mostrarInputEnfermedad(this.value === 'Si');
      if (this.name === 'licencia_mas_radio') mostrarInputLicencia(this.value === 'Si');
      if (this.name === 'uso_medicamento') mostrarTablaMedicamentos(this.value === 'Si');

      const corazonRadios = ['insuficiencia_cardiaca', 'infartos', 'anginas_pecho', 'arritmias'];
      if (corazonRadios.includes(this.name)) {
        juntarEnfermedades();
      }
    });
  });
});

function validarTodo(event) {
  const cancerSi = document.getElementById('cancerSi').checked;
  const textoCancer = document.getElementById('textoCancer').value.trim();
  const inputHiddenCancer = document.getElementById('cancer');
  if (cancerSi && textoCancer === "") {
    alert('Por favor, especifique el tipo de cáncer.');
    event.preventDefault(); return false;
  }
  if (cancerSi) inputHiddenCancer.value = "Si - " + textoCancer;

  const operadoSi = document.getElementById('operadoSi').checked;
  const textoOperado = document.getElementById('textoOperado').value.trim();
  const inputHiddenOperado = document.getElementById('operado');
  if (operadoSi && textoOperado === "") {
    alert('Por favor, especifique el tipo de operación.');
    event.preventDefault(); return false;
  }
  if (operadoSi) inputHiddenOperado.value = "Si - " + textoOperado;

  const otraSi = document.getElementById('otraEnfermedadSi').checked;
  const textoOtra = document.getElementById('textoOtraEnfermedad').value.trim();
  const inputOtra = document.getElementById('otra_enfermedad');
  if (otraSi && textoOtra === "") {
    alert('Por favor, especifique el tipo de enfermedad.');
    event.preventDefault(); return false;
  }
  if (otraSi) inputOtra.value = "Si - " + textoOtra;

  const licenciaSi = document.getElementById('licenciaMasSi').checked;
  const textoLic = document.getElementById('textoLicenciaMas').value.trim();
  const inputLic = document.getElementById('licencia_mas');
  if (licenciaSi && textoLic === "") {
    alert('Por favor, especifique el motivo de licencia.');
    event.preventDefault(); return false;
  }
  if (licenciaSi) inputLic.value = "Si - " + textoLic;

  const usoMedicamento = document.querySelector('input[name="uso_medicamento"]:checked');
  if (usoMedicamento && usoMedicamento.value === 'Si') {
    const medicamentosArray = document.getElementsByName('medicamento_array[]');
    const cantidadesArray = document.getElementsByName('cantidad_array[]');
    const motivosArray = document.getElementsByName('motivo_array[]');

    let algunoCompleto = false;
    for (let i = 0; i < medicamentosArray.length; i++) {
      if (medicamentosArray[i].value.trim() !== '') {
        algunoCompleto = true;
        if (cantidadesArray[i].value.trim() === '') {
          alert('Por favor complete la cantidad diaria para el medicamento ' + medicamentosArray[i].value);
          event.preventDefault(); return false;
        }
        if (motivosArray[i].value.trim() === '') {
          alert('Por favor complete el motivo para el medicamento ' + medicamentosArray[i].value);
          event.preventDefault(); return false;
        }
      }
    }

    if (!algunoCompleto) {
      alert('Por favor, añada al menos un medicamento o seleccione "No" en la pregunta.');
      event.preventDefault(); return false;
    }
  }

  juntarEnfermedades();
  juntarMedicamentos();

  return true;
}

function juntarMedicamentos() {
  const medicamentos = [];
  const cantidades = [];
  const motivos = [];

  document.querySelectorAll('input[name="medicamento_array[]"]').forEach(input => {
    medicamentos.push(input.value.trim());
  });

  document.querySelectorAll('input[name="cantidad_array[]"]').forEach(input => {
    cantidades.push(input.value.trim());
  });

  document.querySelectorAll('input[name="motivo_array[]"]').forEach(input => {
    motivos.push(input.value.trim());
  });

  document.getElementById('medicamento').value = medicamentos.join(', ');
  document.getElementById('cantidad').value = cantidades.join(', ');
  document.getElementById('motivo').value = motivos.join(', ');
}

function inicializarValores() {
  document.getElementById('cancer').value = "No";
  document.getElementById('operado').value = "No";
  document.getElementById('otra_enfermedad').value = "No";
  document.getElementById('licencia_mas').value = "No";
  document.getElementById('medicamento').value = "No";
  document.getElementById('cantidad').value = "No";
  document.getElementById('motivo').value = "No";
}

function inicializarEventListeners() {
  document.getElementById('textoCancer').addEventListener('input', function () {
    if (document.getElementById('cancerSi').checked) {
      document.getElementById('cancer').value = "Si - " + this.value;
    }
  });

  document.getElementById('textoOperado').addEventListener('input', function () {
    if (document.getElementById('operadoSi').checked) {
      document.getElementById('operado').value = "Si - " + this.value;
    }
  });

  document.getElementById('textoOtraEnfermedad').addEventListener('input', function () {
    if (document.getElementById('otraEnfermedadSi').checked) {
      document.getElementById('otra_enfermedad').value = "Si - " + this.value;
    }
  });

  document.getElementById('textoLicenciaMas').addEventListener('input', function () {
    if (document.getElementById('licenciaMasSi').checked) {
      document.getElementById('licencia_mas').value = "Si - " + this.value;
    }
  });
}

function juntarEnfermedades() {
  const enfermedades = [
    { name: 'insuficiencia_cardiaca', label: 'Insuficiencia cardiaca' },
    { name: 'infartos', label: 'Infartos' },
    { name: 'anginas_pecho', label: 'Anginas de pecho' },
    { name: 'arritmias', label: 'Arritmias' }
  ];

  let resultado = [];
  enfermedades.forEach(e => {
    const radios = document.getElementsByName(e.name);
    radios.forEach(radio => {
      if (radio.checked) {
        resultado.push(e.label + ": " + radio.value);
      }
    });
  });

  document.getElementById('enfermedades_corazon').value = resultado.join(', ');
}


document.addEventListener('DOMContentLoaded', () => {
  const grupos = ['profesional', 'no_profesional', 'especiales', 'antes_fecha'];

  grupos.forEach(grupo => {
    const radios = document.querySelectorAll(`input[name="${grupo}"]:not([type="hidden"])`);
    radios.forEach(radio => {
      radio.setAttribute('type', 'checkbox');
    });
  });
});

function validarEdad(value) {
  const edadMinima = 17;
  const edadMaxima = 120;
  const edad = parseInt(value);

  if (isNaN(edad) || edad < edadMinima || edad > edadMaxima) {
    throw new Error('Tu edad no puede ser menor de 17 años')
  }
  return edad;
}

function validarPeso(value) {
  const pesoMinimo = 40;
  const pesoMaximo = 240;
  const peso = parseInt(value);

  if (isNaN(peso) || peso < pesoMinimo || peso > pesoMaximo) {
    throw new Error('Por favor, ingresa un peso válido.')
  }
  return peso;
}

function validarEstatura(value) {
  const estaturaMinima = 150;
  const estaturaMaxima = 250;
  const estatura = parseInt(value);

  if (isNaN(estatura) || estatura < estaturaMinima || estatura > estaturaMaxima) {
    throw new Error('Por favor, ingresa una estatura válida.')
  }
  return estatura;
}


document.addEventListener('DOMContentLoaded', function () {
  const nombrePrimero = document.getElementById('nombre');
  const nombreSegundo = document.getElementById('nombre_drogas');

  if (nombrePrimero && nombreSegundo) {
    nombrePrimero.addEventListener('input', function () {
      nombreSegundo.value = nombrePrimero.value;
    })
  }


});

document.addEventListener('DOMContentLoaded', function () {
  const rutPrimero = document.getElementById('rut');
  const rutSegundo = document.getElementById('rut_drogas');


  if (rutPrimero && rutSegundo) {
    rutPrimero.addEventListener('input', function () {
      rutSegundo.value = rutPrimero.value;
    });
  }


});


document.addEventListener('DOMContentLoaded', () => {
  const oficioInput = document.getElementById('oficio');

  oficioInput.addEventListener('input', () => {
    oficioInput.value = oficioInput.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]/g, '');
  });

  oficioInput.value = formatearNombre(oficioInput.value);

  oficioInput.addEventListener('blur', () => {

    if (nombreValido(oficioInput.value)) {
      oficioInput.classList.remove('is-invalid');
      oficioInput.classList.add('is-valid');
      alertaOficioMostrada = false;
    } else {
      oficioInput.classList.remove('is-valid');
      oficioInput.classList.add('is-invalid');
    }

  });


});

document.addEventListener('DOMContentLoaded', function () {
  const tbody = document.querySelector('#tablaMedicamentos tbody');

  function aplicarRestricciones(input) {
    let valor = input.value;

    if (input.classList.contains('input-medicamento')) {
      input.value = valor.replace(/[^a-zA-ZÁÉÍÓÚÜÑáéíóúüñ\s\(\)]/g, '');
    } else if (input.classList.contains('input-cantidad')) {
      input.value = valor.replace(/[^0-9]/g, '');
    } else if (input.classList.contains('input-motivo')) {
      input.value = valor.replace(/[^a-zA-ZÁÉÍÓÚÜÑáéíóúüñ\s\-]/g, '');
    }
  }

  tbody.addEventListener('input', function (event) {
    if (event.target.tagName === 'INPUT') {
      aplicarRestricciones(event.target);
    }
  });
});


function validarArchivosLicencia() {
  const tieneLicencia = document.querySelector('input[name="posee_licencia"]:checked')?.value === 'Si';

  if (!tieneLicencia) {
    return true;
  }

  const opcionSubir = document.getElementById('opcionSubirRadioLicencia');

  if (!opcionSubir || !opcionSubir.checked) {
    return true;
  }

  const frenteInput = document.getElementById('fotoLicenciaFrente');
  const reversoInput = document.getElementById('fotoLicenciaReverso');

  const frenteSubido = frenteInput && frenteInput.files.length > 0;
  const reversoSubido = reversoInput && reversoInput.files.length > 0;

  if (!frenteSubido || !reversoSubido) {
    const alertaLicencia = document.getElementById('alertaCapturaLicencia');

    let msg = "Por favor, adjunte ";
    if (!frenteSubido && !reversoSubido) msg += "ambos archivos: el frente y el reverso de la licencia.";
    else if (!frenteSubido) msg += "el archivo del **frente** de la licencia.";
    else msg += "el archivo del **reverso** de la licencia.";

    if (alertaLicencia) {
      alertaLicencia.className = 'alert alert-danger';
      alertaLicencia.innerHTML = `<strong>¡Archivos faltantes!</strong> ${msg}`;
    } else {
      alert(`¡Archivos faltantes! ${msg}`);
    }

    return false;
  }

  return true;
}

function validarArchivosCarnet() {
  const opcionSubirCarnet = document.getElementById('opcionSubirRadio');

    if (!opcionSubirCarnet || !opcionSubirCarnet.checked) {
    return true;
  }

  const frenteInput = document.getElementById('fotoCarnetFrente');
  const reversoInput = document.getElementById('fotoCarnetReverso');

  const frenteSubido = frenteInput && frenteInput.files.length > 0;
  const reversoSubido = reversoInput && reversoInput.files.length > 0;

  if (!frenteSubido || !reversoSubido) {
    const alertaLicencia = document.getElementById('alertaCaptura');

    let msg = "Por favor, adjunte ";
    if (!frenteSubido && !reversoSubido) msg += "ambos archivos: el frente y el reverso del carnet.";
    else if (!frenteSubido) msg += "el archivo del <b>frente</b> del carnet.";
    else msg += "el archivo del <b>reverso</b> de la licencia.";

    if (alertaLicencia) {
      alertaLicencia.className = 'alert alert-danger';
      alertaLicencia.innerHTML = `<strong>¡Archivos faltantes!</strong> ${msg}`;
    } else {
      alert(`¡Archivos faltantes! ${msg}`);
    }

    return false;
  }

  return true;
}


function validarAcuerdoDeSalud() {
  const radioSi = document.getElementById('acuerdoSaludSi');
  const radioNo = document.getElementById('acuerdoSaludNo');

  if (radioNo && radioNo.checked) {
    alert("Debes estar de acuerdo con la Declaración de Estado de Salud para poder avanzar.");
    radioNo.focus();
    return false;
  }

  if (radioSi && radioSi.checked) {
    return true;
  }

  alert("Por favor, selecciona si estás de acuerdo con la Declaración de Estado de Salud.");
  return false;
}

function validarAcuerdoDeDrogas() {
  const radioSi = document.getElementById('acuerdoDrogasSi');
  const radioNo = document.getElementById('acuerdoDrogasNo');

  if (radioNo && radioNo.checked) {
    alert("Debes estar de acuerdo con la Declaración de No Consumidor de Drogas para poder avanzar.");
    radioNo.focus();
    return false;
  }

  if (radioSi && radioSi.checked) {
    return true;
  }

  alert("Por favor, selecciona si estás de acuerdo con la Declaración de Estado de Salud.");
  return false;
}


function validarEmail(email) {
  const regex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;

  if (!regex.test(email)) {
    throw new Error("Por favor, ingrese un correo electrónico válido.");
  }
  return true;
}

function redirigirConRetardo(url, milisegundos) {
  setTimeout(function () {
    window.location.href = url;
  }, milisegundos);
}

function validarCelular(celular) {
  const valorLimpio = celular.replace(/\s/g, '');
  if (!valorLimpio || !valorLimpio.match(/^\d{8}$/)) {
    throw new Error("El celular debe contener exactamente 8 dígitos.");
  }
  return true;
}


document.addEventListener('DOMContentLoaded', () => {
  const estaturaInput = document.getElementById('estatura');
  const pesoInput = document.getElementById('peso');
  const edadInput = document.getElementById('edad');
  const formulario = document.getElementById('formularioTotal');
  const rutInput = document.getElementById('rut');
  const nombreInput = document.getElementById('nombre');
  const firmaImg = document.getElementById('firmaImg');
  const correoInput = document.getElementById('correo');
  const celularInput = document.getElementById('celular');
  const loadingOverlay = document.getElementById('cargarOver');



  estaturaInput.addEventListener('blur', () => {
    try {
      validarEstatura(estaturaInput.value.trim());
      estaturaInput.classList.remove('is-invalid');
      estaturaInput.classList.add('is-valid')
      alertaEstaturaMostrada = false;
    } catch (error) {
      estaturaInput.classList.remove('is-valid');
      estaturaInput.classList.add('is-invalid')

      if (!alertaEstaturaMostrada) {
        alert(error.message);
        alertaEstaturaMostrada = true;
      }
    }

  });

  pesoInput.addEventListener('blur', () => {
    try {
      validarPeso(pesoInput.value.trim());
      pesoInput.classList.remove('is-invalid');
      pesoInput.classList.add('is-valid')
      alertaPesoMostrada = false;
    } catch (error) {
      pesoInput.classList.remove('is-valid');
      pesoInput.classList.add('is-invalid')

      if (!alertaPesoMostrada) {
        alert(error.message);
        alertaPesoMostrada = true;
      }
    }

  });


  edadInput.addEventListener('blur', () => {
    try {
      validarEdad(edadInput.value.trim());
      edadInput.classList.remove('is-invalid');
      edadInput.classList.add('is-valid')
      alertaEdadMostrada = false;
    } catch (error) {
      edadInput.classList.remove('is-valid');
      edadInput.classList.add('is-invalid')

      if (!alertaEdadMostrada) {
        alert(error.message);
        alertaEdadMostrada = true;
      }

    }

  });

  formulario.addEventListener('submit', async (e) => {
    e.preventDefault();

    const radioNo = document.getElementById('acuerdoSaludNo');

    if (radioNo && radioNo.checked) {
      alert("Debes estar de acuerdo con la Declaración de Estado de Salud para poder enviar el formulario.");

      return;
    }
  });

  formulario.addEventListener('submit', async (e) => {
    e.preventDefault();

    const radioNo = document.getElementById('acuerdoDrogasNo');

    if (radioNo && radioNo.checked) {
      alert("Debes estar de acuerdo con la Declaración de No Consumidor de Drogas para poder enviar el formulario.");

      return;
    }
  });

  rutInput.addEventListener('input', () => {
    rutInput.value = rutInput.value.replace(/[^0-9kK-\s]/g, '');
  });


  rutInput.addEventListener('blur', () => {
    try {
      const limpio = limpiarFormatoRut(rutInput.value.trim());
      validarRut(limpio);
      rutInput.value = limpio;
      rutInput.classList.remove('is-invalid');
      rutInput.classList.add('is-valid');
      alertaRutMostrada = false;
    } catch (error) {
      rutInput.classList.remove('is-valid');
      rutInput.classList.add('is-invalid');
      if (!alertaRutMostrada) {
        alert(error.message);
        alertaRutMostrada = true;
      }

    }
  });

  nombreInput.addEventListener('input', () => {
    nombreInput.value = nombreInput.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]/g, '');
  });

  nombreInput.addEventListener('blur', () => {
    nombreInput.value = formatearNombre(nombreInput.value);
    if (nombreValidoUsuario(nombreInput.value)) {
      nombreInput.classList.remove('is-invalid');
      nombreInput.classList.add('is-valid');
      alertaNombreMostrada = false;
    } else {
      nombreInput.classList.remove('is-valid');
      nombreInput.classList.add('is-invalid');
      if (!alertaNombreMostrada) {
        alert('Por favor, ingresa tu nombre y apellido.');
        alertaNombreMostrada = true;
      }
    }
  });



  correoInput.addEventListener('blur', () => {
    try {
      validarEmail(correoInput.value.trim());
      correoInput.classList.remove('is-invalid');
      correoInput.classList.add('is-valid');
      alertaCorreoMostrada = false;
    } catch (error) {
      correoInput.classList.remove('is-valid');
      correoInput.classList.add('is-invalid');

      if (!alertaCorreoMostrada) {
        alert(error.message);
        alertaCorreoMostrada = true;
      }

    }
  });

  celularInput.addEventListener('blur', () => {
    try {
      validarCelular(celularInput.value.trim());

      celularInput.classList.remove('is-invalid');
      celularInput.classList.add('is-valid');
      alertaCelularMostrada = false;
    } catch (error) {
      celularInput.classList.remove('is-valid');
      celularInput.classList.add('is-invalid');

      if (!alertaCelularMostrada) {
        alert(error.message);
        alertaCelularMostrada = true;
      }
    }
  });

  formulario.addEventListener('submit', async (e) => {
    e.preventDefault();

    const totalPasos = 9;
    let errores = false;
    for (let paso = 1; paso <= totalPasos; paso++) {
      const seccion = document.getElementById(`step${paso}`);
      seccion.classList.add('show', 'active');
      if (!validarCamposStep(paso)) {
        nextStep(paso);
        errores = true;
        break;
      }
      seccion.classList.remove('show', 'active');
    }
    if (errores) {
      alert("Debes completar todos los campos requeridos en todas las secciones.");
      return;
    }

    juntarMedicamentos();
    sincronizarCamposLicencia();

    if (signaturePad && !signaturePad.isEmpty()) {
      firmaImg.value = signaturePad.toDataURL('image/png');
    } else {
      alert("Debe firmar antes de guardar.");
      nextStep(9);
      return;
    }

    const opcionCapturar = document.getElementById('opcionCapturarRadio');

    if (opcionCapturar && opcionCapturar.checked) {
      if (!validarCedula()) {
        nextStep(7);
        return;
      }
    }


    const opcionCapturarLicencia = document.getElementById('opcionCapturarRadioLicencia');

    if (opcionCapturarLicencia && opcionCapturarLicencia.checked) {
      if (!validarLicenciaCaptura()) {
        nextStep(8);
        return;
      }
    }

    const formData = new FormData(formulario);
    try {
      validarRut(formData.get('rut').trim());
    } catch (err) {
      alert(err.message);
      return;
    }

    // 1. Mostrar el overlay de carga
    if (loadingOverlay) {
      loadingOverlay.style.display = 'flex'; // O 'block', dependiendo de cómo esté diseñado tu overlay
    }

    try {
      const response = await fetch('guardar.php', {
        method: 'POST',
        body: formData
      });
      const resultado = await response.text();
      console.log('Resultado del servidor:', resultado);

      if (response.ok && /guardado|correctamente/i.test(resultado)) {
        formulario.style.display = 'none';
        const boxGracias = document.getElementById('boxGracias');
        if (boxGracias) {
          boxGracias.style.display = 'block';
        }
        alert('Formulario enviado correctamente:\n' + resultado);
        redirigirConRetardo("https://municipalidadgorbea.cl", 5000);
      }
    } catch (error) {

      alert('Error de red o servidor:\n' + error.message);
    } finally {
      if (loadingOverlay) {
        loadingOverlay.style.display = 'none';
      }
    }


  });

  document.querySelectorAll('#bloqueLicencia input[type=radio]').forEach(radio => {
    radio.addEventListener('click', function () {
      if (this.previousChecked) this.checked = false;
      document.querySelectorAll(`#bloqueLicencia input[name="${this.name}"]`).forEach(el => el.previousChecked = false);
      this.previousChecked = this.checked;
    });
  });

  const radios = document.getElementsByName('posee_licencia');
  let checked = Array.from(radios).find(r => r.checked);
  toggleLicencia(checked && checked.value === 'Si');
});

function toggleHabitos(mostrar) {
  const bloque = document.getElementById('bloqueHabitos');
  if (bloque) {
    bloque.style.display = mostrar ? 'block' : 'none';

    if (!mostrar) {
      document.querySelector('select[name="conduce"]').selectedIndex = 0;
      document.querySelectorAll('input[name="utiliza_trabajo"]').forEach(r => r.checked = false);
      document.querySelectorAll('input[name="evaluacion_medica"]').forEach(r => r.checked = false);
      document.querySelector('select[name="conduce_lugar"]').selectedIndex = 0;
      document.querySelectorAll('input[name="accidente"]').forEach(r => r.checked = false);
      document.querySelector('textarea[name="tenido_accidente"]').value = "";

      document.getElementById('detalleAccidente').style.display = 'none';
    }
  }
}

function toggleFotoLicencia(mostrar) {
  const bloque = document.getElementById('bloqueFotoLicencia');
  const noBloque = document.getElementById('bloqueNoFotoLicencia');
  if (bloque) {
    bloque.style.display = mostrar ? 'block' : 'none';
    noBloque.style.display = mostrar ? 'none' : 'block';

    if (!mostrar) {
      document.querySelector('input[name="fotoLicenciaReverso"]').value = "";
      document.querySelector('input[name="fotoLicenciaFrente"]').value = "";

      const previewReverso = document.getElementById('previewReverso');
      if (previewReverso) {
        previewReverso.src = "";
        previewReverso.style.display = 'none';
      }

      const previewFrente = document.getElementById('previewFrente');
      if (previewFrente) {
        previewFrente.src = "";
        previewFrente.style.display = 'none';
      }
    }
  }
}



function toggleJornadaSegunSituacion(valor) {
  const jornada = document.getElementById('bloqueJornada');
  const horario = document.getElementById('bloqueHorario');
  const profesion = document.getElementById('bloqueProfesion');

  const esActivo = (valor === 'Activo(a)');

  jornada.style.display = esActivo ? 'block' : 'none';
  profesion.style.display = esActivo ? 'block' : 'none';

  horario.style.display = 'none';

  if (!esActivo) {

    document.querySelectorAll('input[name="jornada"]').forEach(el => el.checked = false);
    document.querySelectorAll('input[name="horario"]').forEach(el => el.checked = false);

    const oficioInput = document.getElementById('oficio');
    if (oficioInput) {
      oficioInput.value = '';
      oficioInput.classList.remove('is-valid');
    }

    document.querySelector('input[name="hidden_profesion"]').value = "";
    document.querySelector('input[name="hidden_jornada"]').value = "";
    document.querySelector('input[name="hidden_horario"]').value = "";
  }
}

function checkHorarioVisibility(valorJornada) {
  const horario = document.getElementById('bloqueHorario');

  const debeMostrarHorario = (valorJornada === 'Turno');

  if (debeMostrarHorario) {
    horario.style.display = 'block';
  } else {
    horario.style.display = 'none';
    document.querySelectorAll('input[name="horario"]').forEach(el => el.checked = false);
    document.querySelector('input[name="hidden_horario"]').value = "";
  }
}

function sincronizarCamposLaborales() {
  const jornadaSeleccionada = document.querySelector('input[name="jornada"]:checked');
  const horarioSeleccionado = document.querySelector('input[name="horario"]:checked');

  const inputJornada = document.querySelector('input[name="hidden_jornada"]');
  const inputHorario = document.querySelector('input[name="hidden_horario"]');

  inputJornada.value = jornadaSeleccionada ? jornadaSeleccionada.value : "";
  inputHorario.value = horarioSeleccionado ? horarioSeleccionado.value : "";
}
document.addEventListener('DOMContentLoaded', () => {
  const btnPaso3 = document.querySelector('#step3 .btn.btn-primary.btn-step');

  if (btnPaso3) {
    const originalOnClick = btnPaso3.getAttribute('onclick');

    if (originalOnClick && originalOnClick.includes('validarCamposStep(3)')) {
      btnPaso3.setAttribute('onclick', `
        if (validarCamposStep(3)) {
          sincronizarCamposLaborales();
          nextStep(4);
        }
      `);
    }
  }
});