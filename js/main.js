function validarFormulario(formId, camposRequeridos) {
    const form = document.getElementById(formId);
    if (!form) return;
  
    form.addEventListener('submit', function(e) {
      let valido = true;
      camposRequeridos.forEach(nombre => {
        const campo = form.querySelector(`[name="${nombre}"]`);
        if (!campo.value.trim()) {
          alert(`El campo ${nombre} es obligatorio.`);
          valido = false;
        }
      });
      if (!valido) e.preventDefault();
    });
  }
  
  function calcularTotal() {
  }

document.addEventListener('DOMContentLoaded', () => {
  const revealElements = document.querySelectorAll('.reveal');

  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(
      entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target);
          }
        });
      },
      {
        threshold: 0.2,
      }
    );

    revealElements.forEach(el => revealObserver.observe(el));
  } else {
    revealElements.forEach(el => el.classList.add('visible'));
  }

  const newsletterForm = document.getElementById('newsletterForm');
  const newsletterEmail = document.getElementById('newsletterEmail');
  const newsletterFeedback = document.getElementById('newsletterFeedback');

  if (newsletterForm) {
    newsletterForm.addEventListener('submit', event => {
      event.preventDefault();
      const email = newsletterEmail?.value.trim();

      if (!email) {
        if (newsletterFeedback) {
          newsletterFeedback.textContent = 'Por favor ingresa un correo válido.';
        }
        return;
      }

      if (newsletterFeedback) {
        newsletterFeedback.textContent = '✅ ¡Gracias por unirte! Pronto recibirás nuestras novedades.';
      }
      newsletterForm.reset();
    });
  }
});