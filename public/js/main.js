document.addEventListener('click', function(e){
    const del = e.target.closest('.link-delete');
    if (del) {
        e.preventDefault();
        const url = del.getAttribute('data-delete');
        if (confirm('¿Confirmar eliminación?')) location.href = url;
    }
});

// Simple validations (progressivo)
document.addEventListener('submit', function(e){
    const form = e.target;
    if (form.id === 'registerForm'){
        const p = form.querySelector('input[name=password]').value;
        const pc = (form.querySelector('input[name=password_confirm]') || {value:''}).value;
        if (p.length < 6){ alert('La contraseña debe tener al menos 6 caracteres.'); e.preventDefault(); return; }
        if (p !== pc) { alert('Las contraseñas no coinciden.'); e.preventDefault(); return; }
    }
    if (form.id === 'createEmpleadoForm') {
        const nombre = form.querySelector('input[name=nombre]').value.trim();
        const cargo = (form.querySelector('input[name=cargo]') || {value:''}).value.trim();
        if (!nombre) { alert('El nombre del empleado es obligatorio.'); e.preventDefault(); return; }
        if (cargo.length > 50) { alert('El campo cargo no puede exceder 50 caracteres.'); e.preventDefault(); return; }
    }
});
