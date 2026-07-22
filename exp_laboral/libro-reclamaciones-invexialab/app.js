/**
 * ==========================================================================
 * APP.JS - CORE LOGIC & VALIDAIONS FOR COMPLAINTS BOOK (LIBRO DE RECLAMACIONES)
 * ==========================================================================
 */

// [CONFIGURACIÓN] URL de Google Apps Script Web App
const GOOGLE_SCRIPT_URL = "https://script.google.com/macros/s/AKfycbzVMQsMYjekCUY6e0TTP124-xOcbr5KL4PonRVmEzGGihFeo-eliVX8QKZu5TVhE-EP/exec";

document.addEventListener('DOMContentLoaded', () => {
  // --- ELEMENTOS DEL DOM ---
  const form = document.getElementById('reclamaciones-form');
  const sections = document.querySelectorAll('.form-section');
  const stepIndicators = document.querySelectorAll('.step-indicator');
  const btnBack = document.getElementById('btn-back');
  const btnNext = document.getElementById('btn-next');

  // Minor section elements
  const isMinorCheckbox = document.getElementById('is-minor');
  const minorPanel = document.getElementById('minor-panel');
  const parentName = document.getElementById('parent-name');
  const parentDocType = document.getElementById('parent-doc-type');
  const parentDocNumber = document.getElementById('parent-doc-number');
  const parentPhone = document.getElementById('parent-phone');
  const parentEmail = document.getElementById('parent-email');

  // Input fields validation tracking
  const docType = document.getElementById('doc-type');
  const docNumber = document.getElementById('doc-number');
  const phoneInput = document.getElementById('phone');
  const emailInput = document.getElementById('email');

  // Character counters
  const assetDesc = document.getElementById('asset-description');
  const descCharCount = document.getElementById('desc-char-count');
  const claimDetail = document.getElementById('claim-detail');
  const detailRestantes = document.getElementById('idDetalleRestantes');
  const claimRequest = document.getElementById('claim-request');
  const pedidoRestantes = document.getElementById('idPedidoRestantes');

  // Modals & triggers
  const openPrivacyModal = document.getElementById('open-privacy-modal');
  const privacyModal = document.getElementById('privacy-modal');
  const btnClosePrivacy = document.getElementById('btn-close-privacy');
  const btnAcceptPrivacy = document.getElementById('btn-accept-privacy');
  const chkPrivacy = document.getElementById('chkPoliticaPrivacidad');

  const successModal = document.getElementById('success-modal');
  const btnCloseSuccess = document.getElementById('btn-close-success');
  const btnPrintReceipt = document.getElementById('btn-print-receipt');
  const successCodeElement = document.getElementById('success-code');

  // Theme toggle
  const themeToggleBtn = document.getElementById('theme-toggle-btn');

  let currentStep = 1;
  const totalSteps = 4;

  // --- MODO OSCURO / CLARO ---
  const savedTheme = localStorage.getItem('theme') || 'dark';
  document.documentElement.setAttribute('data-theme', savedTheme);
  updateThemeButton(savedTheme);

  themeToggleBtn.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    updateThemeButton(newTheme);
  });

  function updateThemeButton(theme) {
    if (theme === 'light') {
      themeToggleBtn.querySelector('i').className = 'fa-solid fa-sun';
      themeToggleBtn.querySelector('span').textContent = 'Modo Claro';
    } else {
      themeToggleBtn.querySelector('i').className = 'fa-solid fa-moon';
      themeToggleBtn.querySelector('span').textContent = 'Modo Oscuro';
    }
  }

  // --- COMPORTAMIENTO APODERADO (MENOR DE EDAD) ---
  isMinorCheckbox.addEventListener('change', (e) => {
    if (e.target.checked) {
      minorPanel.classList.add('show');
      toggleMinorFields(true);
    } else {
      minorPanel.classList.remove('show');
      toggleMinorFields(false);
      clearMinorFields();
    }
  });

  function toggleMinorFields(required) {
    const fields = [parentName, parentDocNumber, parentPhone, parentEmail];
    fields.forEach(field => {
      if (required) {
        field.setAttribute('required', 'required');
      } else {
        field.removeAttribute('required');
        removeErrorState(field);
      }
    });
  }

  function clearMinorFields() {
    parentName.value = '';
    parentDocNumber.value = '';
    parentPhone.value = '';
    parentEmail.value = '';
  }

  // --- ENTRADA DE NÚMERO DE DOCUMENTO RESTREÑIDA A NÚMEROS SI DNI/RUC ---
  docNumber.addEventListener('keypress', (e) => {
    if (docType.value === 'DNI' || docType.value === 'RUC') {
      if (e.key < '0' || e.key > '9') {
        e.preventDefault();
      }
    }
  });

  parentDocNumber.addEventListener('keypress', (e) => {
    if (parentDocType.value === 'DNI') {
      if (e.key < '0' || e.key > '9') {
        e.preventDefault();
      }
    }
  });

  phoneInput.addEventListener('keypress', (e) => {
    if (e.key < '0' || e.key > '9') {
      e.preventDefault();
    }
  });

  if (parentPhone) {
    parentPhone.addEventListener('keypress', (e) => {
      if (e.key < '0' || e.key > '9') {
        e.preventDefault();
      }
    });
  }

  // --- CONTADORES DE CARACTERES EN TIEMPO REAL ---
  assetDesc.addEventListener('input', () => {
    const len = assetDesc.value.length;
    descCharCount.textContent = `${len} / 200`;
    if (len > 200) {
      assetDesc.value = assetDesc.value.substring(0, 200);
      descCharCount.textContent = `200 / 200`;
    }
  });

  claimDetail.addEventListener('input', () => {
    const remaining = 5000 - claimDetail.value.length;
    detailRestantes.textContent = remaining;
  });

  claimRequest.addEventListener('input', () => {
    const remaining = 5000 - claimRequest.value.length;
    pedidoRestantes.textContent = remaining;
  });

  // --- MODAL DE POLÍTICAS DE PRIVACIDAD ---
  openPrivacyModal.addEventListener('click', (e) => {
    e.preventDefault();
    privacyModal.classList.add('show');
  });

  btnClosePrivacy.addEventListener('click', () => {
    privacyModal.classList.remove('show');
  });

  btnAcceptPrivacy.addEventListener('click', () => {
    chkPrivacy.checked = true;
    privacyModal.classList.remove('show');
    removeErrorState(chkPrivacy);
  });

  // --- NAVEGACIÓN Y WIZARD DEL FORMULARIO ---
  btnNext.addEventListener('click', () => {
    if (validateStep(currentStep)) {
      if (currentStep < totalSteps) {
        currentStep++;
        updateWizardUI();
      } else {
        // En el último paso, se realiza el envío formal
        submitComplaint();
      }
    }
  });

  btnBack.addEventListener('click', () => {
    if (currentStep > 1) {
      currentStep--;
      updateWizardUI();
    }
  });

  function updateWizardUI() {
    // Se alternan las secciones visibles
    sections.forEach((sec, idx) => {
      if (idx === currentStep - 1) {
        sec.classList.add('active');
      } else {
        sec.classList.remove('active');
      }
    });

    // Se actualizan los indicadores visuales superiores
    stepIndicators.forEach((ind, idx) => {
      const stepNum = idx + 1;
      if (stepNum === currentStep) {
        ind.className = 'step-indicator active';
      } else if (stepNum < currentStep) {
        ind.className = 'step-indicator completed';
      } else {
        ind.className = 'step-indicator';
      }
    });

    // Estado de los botones
    btnBack.disabled = currentStep === 1;

    if (currentStep === totalSteps) {
      btnNext.innerHTML = 'Enviar Reclamación <i class="fa-solid fa-paper-plane"></i>';
      btnNext.classList.add('btn-primary');
    } else {
      btnNext.innerHTML = 'Siguiente <i class="fa-solid fa-arrow-right"></i>';
    }

    // Scroll suave arriba
    window.scrollTo({ top: 100, behavior: 'smooth' });
  }

  // --- VALIDACIÓN DE CAMPOS ---
  function validateStep(step) {
    let isValid = true;
    const currentSection = sections[step - 1];
    const inputsToValidate = currentSection.querySelectorAll('[required]');

    inputsToValidate.forEach(input => {
      if (!validateField(input)) {
        isValid = false;
      }
    });

    // Validaciones lógicas personalizadas avanzadas
    if (step === 1) {
      // Validar Documento del Consumidor
      if (!validateDocumentNumber(docType.value, docNumber.value)) {
        showErrorState(docNumber, document.getElementById('doc-error'));
        isValid = false;
      } else {
        hideErrorState(docNumber, document.getElementById('doc-error'));
      }

      // Validar Correo Electrónico
      if (!validateEmail(emailInput.value)) {
        showErrorState(emailInput);
        isValid = false;
      }

      // Validar Teléfono
      if (phoneInput.value.trim().length < 7) {
        showErrorState(phoneInput);
        isValid = false;
      }

      // Validar datos de Apoderado si aplica
      if (isMinorCheckbox.checked) {
        if (!validateDocumentNumber(parentDocType.value, parentDocNumber.value)) {
          showErrorState(parentDocNumber);
          isValid = false;
        }
        if (!validateEmail(parentEmail.value)) {
          showErrorState(parentEmail);
          isValid = false;
        }
        if (parentPhone.value.trim().length < 7) {
          showErrorState(parentPhone);
          isValid = false;
        }
      }
    }

    return isValid;
  }

  function validateField(input) {
    if (input.type === 'checkbox') {
      if (!input.checked) {
        showErrorState(input);
        return false;
      }
    } else if (input.value.trim() === '') {
      showErrorState(input);
      return false;
    }

    removeErrorState(input);
    return true;
  }

  function showErrorState(input, errorElement = null) {
    const parent = input.closest('.form-group');
    if (parent) {
      parent.classList.add('has-error');
      if (errorElement) {
        errorElement.style.display = 'block';
      } else {
        const defaultErr = parent.querySelector('.error-message');
        if (defaultErr) defaultErr.style.display = 'block';
      }
    }
  }

  function removeErrorState(input, errorElement = null) {
    const parent = input.closest('.form-group');
    if (parent) {
      parent.classList.remove('has-error');
      if (errorElement) {
        errorElement.style.display = 'none';
      } else {
        const defaultErr = parent.querySelector('.error-message');
        if (defaultErr) defaultErr.style.display = 'none';
      }
    }
  }

  function hideErrorState(input, errorElement) {
    removeErrorState(input, errorElement);
  }

  // Escuchar inputs erróneos para limpiar el estado al escribir
  form.addEventListener('input', (e) => {
    if (e.target.required || e.target.type === 'checkbox') {
      validateField(e.target);
    }
  });

  // Validaciones RegEx auxiliares
  function validateEmail(email) {
    const re = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return re.test(String(email).toLowerCase());
  }

  function validateDocumentNumber(type, number) {
    number = number.trim();
    if (type === 'DNI') {
      return /^\d{8}$/.test(number);
    } else if (type === 'RUC') {
      // 11 dígitos y debe iniciar con 10, 15, 17 o 20
      return /^(10|15|17|20)\d{9}$/.test(number);
    } else if (type === 'CE') {
      return /^[a-zA-Z0-9]{9}$/.test(number);
    } else {
      // Pasaporte u otros
      return number.length >= 5 && number.length <= 15;
    }
  }

  // --- ENVÍO DE DATOS Y GENERACIÓN DE CORRELATIVO ---
  function submitComplaint() {
    btnNext.disabled = true;
    btnNext.innerHTML = 'Enviando... <i class="fa-solid fa-spinner fa-spin"></i>';

    // 1. Generar número único de reclamo correlativo
    const claimCode = generateClaimCode();
    const currentDate = getFormattedDate();

    // 2. Extraer metadatos de la empresa configurados en el HTML
    const compName = document.getElementById('comp-name').textContent;
    const compRuc = document.getElementById('comp-ruc').textContent;
    const compAddress = document.getElementById('comp-address').textContent;

    // 3. Empaquetar datos del formulario
    const claimData = {
      id: claimCode,
      fecha: currentDate,
      estado: 'Pendiente',

      // Datos del Proveedor
      proveedorNombre: compName,
      proveedorRuc: compRuc,
      proveedorDireccion: compAddress,

      // Datos del Consumidor
      consumidorNombre: document.getElementById('fullname').value.trim(),
      consumidorDocTipo: docType.value,
      consumidorDocNro: docNumber.value.trim(),
      consumidorTelefono: phoneInput.value.trim(),
      consumidorEmail: emailInput.value.trim(),
      consumidorDomicilio: document.getElementById('address').value.trim(),
      consumidorEsMenor: isMinorCheckbox.checked ? 'SÍ' : 'NO',

      // Datos del Apoderado (opcional)
      apoderadoNombre: isMinorCheckbox.checked ? parentName.value.trim() : '-',
      apoderadoDocTipo: isMinorCheckbox.checked ? parentDocType.value : '-',
      apoderadoDocNro: isMinorCheckbox.checked ? parentDocNumber.value.trim() : '-',
      apoderadoTelefono: isMinorCheckbox.checked ? parentPhone.value.trim() : '-',
      apoderadoEmail: isMinorCheckbox.checked ? parentEmail.value.trim() : '-',

      // Bien Contratado
      bienTipo: document.querySelector('input[name="asset-type"]:checked').value,
      bienMonto: document.getElementById('claimed-amount').value || '0.00',
      bienDescripcion: assetDesc.value.trim(),

      // Reclamación
      incidenciaTipo: document.querySelector('input[name="claim-type"]:checked').value,
      incidenciaDetalle: claimDetail.value.trim(),
      incidenciaPedido: claimRequest.value.trim()
    };

    // 4. Guardar localmente de inmediato (Garantiza funcionalidad sin backend)
    saveClaimLocal(claimData);

    // 5. Enviar a Google Sheets de manera asíncrona si hay URL
    if (GOOGLE_SCRIPT_URL && GOOGLE_SCRIPT_URL.trim() !== "") {
      sendToGoogleSheets(claimData)
        .then(response => {
          console.log("Sincronización con Google Sheets exitosa", response);
          finalizeSubmission(claimData);
        })
        .catch(err => {
          console.warn("Fallo al conectar con Google Sheets. Se guardó localmente.", err);
          // Aún así finalizamos con éxito porque tenemos el respaldo local
          finalizeSubmission(claimData);
        });
    } else {
      // Simulación offline instantánea
      setTimeout(() => {
        finalizeSubmission(claimData);
      }, 1000);
    }
  }

  function generateClaimCode() {
    const dateObj = new Date();
    const year = dateObj.getFullYear();

    // incremental en localStorage
    let currentCounter = parseInt(localStorage.getItem('claim_counter') || '0');
    currentCounter++;
    localStorage.setItem('claim_counter', currentCounter);

    // padding a 4 dígitos
    const paddedNum = String(currentCounter).padStart(4, '0');
    return `REC-${year}-${paddedNum}`;
  }

  function getFormattedDate() {
    const today = new Date();
    const dd = String(today.getDate()).padStart(2, '0');
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const yyyy = today.getFullYear();
    return `${dd}/${mm}/${yyyy}`;
  }

  function saveClaimLocal(claim) {
    const localClaims = JSON.parse(localStorage.getItem('claims_db') || '[]');
    localClaims.push(claim);
    localStorage.setItem('claims_db', JSON.stringify(localClaims));
  }

  function sendToGoogleSheets(claim) {
    // Usamos fetch con modo cors y enviamos como POST codificado
    // Para simplificar la recepción en Google Apps Script, enviamos como texto JSON
    return fetch(GOOGLE_SCRIPT_URL, {
      method: 'POST',
      mode: 'no-cors', // Evita bloqueos de origen cruzado de Apps Script básico
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(claim)
    });
  }

  function finalizeSubmission(claim) {
    // 1. Mostrar código de éxito en modal
    successCodeElement.textContent = claim.id;

    // 2. Rellenar los campos invisibles del formato de impresión oficial
    populatePrintReceipt(claim);

    // 3. Mostrar el Modal de éxito
    successModal.classList.add('show');

    // 4. Restaurar formulario
    form.reset();
    currentStep = 1;
    updateWizardUI();
    minorPanel.classList.remove('show');
    toggleMinorFields(false);
    descCharCount.textContent = '0 / 200';
    detailRestantes.textContent = '5000';
    pedidoRestantes.textContent = '5000';
  }

  function populatePrintReceipt(claim) {
    // Datos del Proveedor
    document.getElementById('pr-comp-name').textContent = claim.proveedorNombre;
    document.getElementById('pr-comp-ruc').textContent = claim.proveedorRuc;
    document.getElementById('pr-comp-address').textContent = claim.proveedorDireccion;

    // Código y Fecha
    document.getElementById('pr-code').textContent = claim.id;
    document.getElementById('pr-date').textContent = claim.fecha;

    // Consumidor
    document.getElementById('pr-fullname').textContent = claim.consumidorNombre;
    document.getElementById('pr-doc-type-num').textContent = `${claim.consumidorDocTipo} - ${claim.consumidorDocNro}`;
    document.getElementById('pr-address').textContent = claim.consumidorDomicilio;
    document.getElementById('pr-phone').textContent = claim.consumidorTelefono;
    document.getElementById('pr-email').textContent = claim.consumidorEmail;

    // Menor de edad condicional
    const prMinorSec = document.getElementById('pr-minor-section');
    if (claim.consumidorEsMenor === 'SÍ') {
      prMinorSec.style.display = 'block';
      document.getElementById('pr-parent-name').textContent = claim.apoderadoNombre;
      document.getElementById('pr-parent-doc').textContent = `${claim.apoderadoDocTipo} - ${claim.apoderadoDocNro}`;
      document.getElementById('pr-parent-phone').textContent = claim.apoderadoTelefono;
      document.getElementById('pr-parent-email').textContent = claim.apoderadoEmail;
    } else {
      prMinorSec.style.display = 'none';
    }

    // Bien Contratado
    document.getElementById('pr-asset-type').textContent = claim.bienTipo;
    document.getElementById('pr-claimed-amount').textContent = `S/. ${parseFloat(claim.bienMonto).toFixed(2)}`;
    document.getElementById('pr-asset-description').textContent = claim.bienDescripcion;

    // Reclamación
    document.getElementById('pr-claim-type').textContent = claim.incidenciaTipo.toUpperCase();
    document.getElementById('pr-claim-detail').textContent = claim.incidenciaDetalle;
    document.getElementById('pr-claim-request').textContent = claim.incidenciaPedido;
  }

  // --- ACCIONES DE LOS MODALES DE ÉXITO ---
  btnCloseSuccess.addEventListener('click', () => {
    successModal.classList.remove('show');
  });

  btnPrintReceipt.addEventListener('click', () => {
    window.print();
  });
});
