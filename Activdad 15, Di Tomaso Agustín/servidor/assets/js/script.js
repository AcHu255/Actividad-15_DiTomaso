// Dark Mode Toggle
document.addEventListener('DOMContentLoaded', function() {
    const darkModeToggle = document.getElementById('darkModeToggle');
    
    // Check for saved dark mode preference
    const darkMode = localStorage.getItem('darkMode');
    if (darkMode === 'enabled') {
        document.body.classList.add('dark-mode');
    }

    // Toggle dark mode
    darkModeToggle.addEventListener('click', function() {
        document.body.classList.toggle('dark-mode');
        
        // Save preference
        if (document.body.classList.contains('dark-mode')) {
            localStorage.setItem('darkMode', 'enabled');
        } else {
            localStorage.setItem('darkMode', 'disabled');
        }
    });

    // Registro AJAX
    const registerForm = document.querySelector('#registerModal form');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(registerForm);
            fetch('registro.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                let msg = registerForm.querySelector('.form-message');
                if (!msg) {
                    msg = document.createElement('div');
                    msg.className = 'form-message';
                    registerForm.prepend(msg);
                }
                msg.textContent = data.message;
                msg.style.color = data.success ? 'green' : 'red';
                if (data.success) {
                    setTimeout(() => {
                        closeModal('registerModal');
                        msg.textContent = '';
                        registerForm.reset();
                        openModal('loginModal');
                    }, 1200);
                }
            });
        });
    }

    updateCartCount();
    updatePendingOrdersIcon();
});

// Modal Login/Registro
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'flex';
        if (modalId === 'paymentModal') {
            initializePaymentForm();
        }
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'none';
    }
}

function switchModal(current, next) {
    closeModal(current);
    openModal(next);
}

// Cerrar modal al hacer clic fuera del contenido
window.onclick = function(event) {
    ['loginModal', 'registerModal'].forEach(function(id) {
        var modal = document.getElementById(id);
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    });
};

// --- Lógica de productos, carrito y login simulado (fusionada del script.js raíz) ---

// Datos de productos
const products = [
    {
        id: 1,
        name: "Europa Clásica",
        description: "Descubre París, Roma, Madrid y Barcelona en un viaje inolvidable de 12 días",
        price: 2850,
        duration: "12 días",
        features: ["Vuelos incluidos", "Hoteles 4★", "Desayuno", "Guía turístico"],
        image: "img/europa.webp"
    },
    // ... (resto de productos) ...
];

let cart = [];
let currentUser = null;

// Elementos del DOM (verifica que existan antes de usarlos)
const productsGrid = document.getElementById('productsGrid');
const cartSidebar = document.getElementById('cartSidebar');
const cartIcon = document.getElementById('cartIcon');
const cartCount = document.getElementById('cartCount');
const cartContent = document.getElementById('cartContent');
const closeCart = document.getElementById('closeCart');
const loginModal = document.getElementById('loginModal');
const loginBtn = document.getElementById('loginBtn');
const userInfo = document.getElementById('userInfo');
const userName = document.getElementById('userName');
const logoutBtn = document.getElementById('logoutBtn');
const searchForm = document.getElementById('searchForm');

// Renderizar productos (si existe productsGrid)
function renderProducts(productsToRender) {
    if (!productsGrid) return;
    productsGrid.innerHTML = '';
    productsToRender.forEach(product => {
        const productCard = createProductCard(product);
        productsGrid.appendChild(productCard);
    });
}

function createProductCard(product) {
    const card = document.createElement('div');
    card.className = 'product-card';
    card.innerHTML = `
        <div class="product-image" style="background-image: url('${product.image}'); background-size: cover; background-position: center;"></div>
        <div class="product-content">
            <h3 class="product-title">${product.name}</h3>
            <p class="product-description">${product.description}</p>
            <div class="product-features">
                ${product.features.map(feature => `<span class="feature-tag">${feature}</span>`).join('')}
            </div>
            <div class="product-footer">
                <span class="product-price">$${product.price.toLocaleString()}</span>
                <button class="add-to-cart" onclick="addToCart(${product.id})">
                    Agregar al Carrito
                </button>
            </div>
        </div>
    `;
    return card;
}

function addToCart(productId, tipo = 'paquete') {
    if (!userLoggedIn) {
        showNotification('Debes iniciar sesión para agregar productos al carrito');
        openModal('loginModal');
        return;
    }
    if (cartCount) {
        let current = parseInt(cartCount.textContent) || 0;
        cartCount.textContent = current + 1;
        cartCount.style.display = 'flex';
    }
    fetch('carrito-ajax.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=add&tipo=${tipo}&paquete_id=${productId}&cantidad=1`
    })
    .then(res => res.json())
    .then(data => {
        showNotification(data.message);
        if (!data.success) {
            updateCartCount();
        }
    });
}

function updateCartCount() {
    fetch('carrito-ajax.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=get'
    })
    .then(res => res.json())
    .then(data => {
        if (data.success && typeof data.count !== 'undefined') {
            if (cartCount) {
                cartCount.textContent = data.count;
                cartCount.style.display = data.count > 0 ? 'flex' : 'none';
            }
        }
    });
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    updateCartUI();
}

function updateCartUI() {
    if (!cartCount || !cartContent) return;
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCount.textContent = totalItems;
    cartCount.style.display = totalItems > 0 ? 'flex' : 'none';
    if (cart.length === 0) {
        cartContent.innerHTML = '<div class="empty-cart">Tu carrito está vacío</div>';
        return;
    }
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    cartContent.innerHTML = `
        ${cart.map(item => `
            <div class="cart-item">
                <div class="cart-item-info">
                    <h4>${item.name}</h4>
                    <p>Cantidad: ${item.quantity}</p>
                    <p class="cart-item-price">$${(item.price * item.quantity).toLocaleString()}</p>
                </div>
                <button class="remove-item" onclick="removeFromCart(${item.id})">
                    Eliminar
                </button>
            </div>
        `).join('')}
        <div class="cart-total">
            <h3>Total: <span>$${total.toLocaleString()}</span></h3>
            <button class="checkout-btn" onclick="checkout()">Proceder al Pago</button>
        </div>
    `;
}

function checkout() {
    if (cart.length === 0) return;
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const orderNumber = 'ORD-' + Date.now();
    alert(`¡Compra realizada con éxito!\n\nNúmero de pedido: ${orderNumber}\nTotal: $${total.toLocaleString()}\n\nRecibirás un email de confirmación.`);
    cart = [];
    updateCartUI();
    if (cartSidebar) cartSidebar.classList.remove('open');
}

function showNotification(message) {
    const toast = document.getElementById('cartToast');
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('show');
    setTimeout(() => {
        toast.classList.remove('show');
    }, 1500);
}

// Funciones para el modal de pago
function initializePaymentForm() {
    const cardNumber = document.getElementById('cardNumber');
    const expiryDate = document.getElementById('expiryDate');
    const cvv = document.getElementById('cvv');
    const cardName = document.getElementById('cardName');

    // Formatear número de tarjeta (simulación)
    if (cardNumber) {
        cardNumber.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            let formattedValue = '';
            for (let i = 0; i < value.length; i++) {
                if (i > 0 && i % 4 === 0) {
                    formattedValue += ' ';
                }
                formattedValue += value[i];
            }
            e.target.value = formattedValue;
        });
    }

    // Formatear fecha de expiración
    if (expiryDate) {
        expiryDate.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2);
            }
            e.target.value = value;
        });
    }

    // Solo permitir números en CVV
    if (cvv) {
        cvv.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    }

    // Cargar nombre del usuario si está disponible
    if (cardName && userLoggedIn) {
        fetch('get-user-info.php')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.user) {
                    cardName.value = data.user.nombre;
                }
            })
            .catch(error => console.error('Error:', error));
    }
}

// Validación simplificada del formulario de pago
document.addEventListener('DOMContentLoaded', function() {
    const paymentForm = document.getElementById('paymentForm');
    if (paymentForm) {
        paymentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validación básica de campos requeridos
            const requiredFields = ['cardName', 'cardNumber', 'expiryDate', 'cvv', 'billingAddress', 'city', 'zipCode'];
            let isValid = true;

            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#ff4757';
                } else {
                    input.style.borderColor = '';
                }
            });

            if (!isValid) {
                alert('Por favor, complete todos los campos requeridos');
                return;
            }

            // Si todo está bien, enviar el formulario
            this.submit();
        });
    }
});

// --- Lógica multipaso para el modal de pago profesional ---
(function(){
  const steps = Array.from(document.querySelectorAll('.paystep'));
  let currentStep = 0;
  const prevBtn = document.getElementById('paymodalPrev');
  const nextBtn = document.getElementById('paymodalNext');
  const submitBtn = document.getElementById('paymodalSubmit');
  const form = document.getElementById('paymodalForm');
  const summary = document.getElementById('paymodalSummary');

  function showStep(idx) {
    steps.forEach((step, i) => {
      step.classList.toggle('active', i === idx);
    });
    prevBtn.style.display = idx === 0 ? 'none' : 'inline-block';
    nextBtn.style.display = idx === steps.length-1 ? 'none' : 'inline-block';
    submitBtn.classList.toggle('active', idx === steps.length-1);
    // Actualizar resumen si estamos en el último paso
    if (idx === steps.length-1 && summary) fillSummary();
  }

  function validateStep(idx) {
    const step = steps[idx];
    let valid = true;
    step.querySelectorAll('input,select').forEach(input => {
      if (input.required && !input.value) {
        input.style.borderColor = '#ff4757';
        valid = false;
      } else {
        input.style.borderColor = '';
      }
      if (input.type === 'email' && input.value) {
        const re = /^\S+@\S+\.\S+$/;
        if (!re.test(input.value)) {
          input.style.borderColor = '#ff4757';
          valid = false;
        }
      }
    });
    // Validar email confirm
    if (form.email && form.email_confirm && steps[idx].contains(form.email_confirm)) {
      const email = form.email.value;
      const email2 = form.email_confirm.value;
      if (email !== email2) {
        form.email_confirm.style.borderColor = '#ff4757';
        valid = false;
      }
    }
    // Validar checkbox condiciones
    if (form.condiciones && steps[idx].contains(form.condiciones)) {
      if (!form.condiciones.checked) {
        form.condiciones.focus();
        valid = false;
      }
    }
    return valid;
  }

  function fillSummary() {
    if (!summary) return;
    // Recopilar los datos relevantes del formulario
    let tarjeta = form.numero_tarjeta ? form.numero_tarjeta.value : '';
    let vencimiento = form.vencimiento ? form.vencimiento.value : '';
    let provincia = form.provincia ? form.provincia.value : '';
    let ciudad = form.ciudad ? form.ciudad.value : '';
    let calle = form.calle ? form.calle.value : '';
    let numero = form.numero ? form.numero.value : '';
    let piso = form.piso ? form.piso.value : '';
    let depto = form.depto ? form.depto.value : '';
    let razon = form.razon_social ? form.razon_social.value : '';
    let cuil = form.cuil ? form.cuil.value : '';
    let metodo = form.metodo_pago ? (form.metodo_pago.value === 'credito' ? 'Tarjeta de crédito' : 'Tarjeta de débito/prepaga') : '';
    summary.innerHTML = `
      <b>Método de pago:</b> ${metodo}<br>
      <b>Tarjeta:</b> **** **** **** ${tarjeta.slice(-4)}<br>
      <b>Vencimiento:</b> ${vencimiento}<br>
      <b>Facturación:</b> ${razon}, CUIL: ${cuil}<br>
      <b>Dirección:</b> ${calle} ${numero}, Piso: ${piso}, Depto: ${depto}, ${ciudad}, ${provincia}
    `;
  }

  if (prevBtn && nextBtn && submitBtn && steps.length > 0) {
    showStep(currentStep);
    prevBtn.addEventListener('click', function(){
      if (currentStep > 0) {
        currentStep--;
        showStep(currentStep);
      }
    });
    nextBtn.addEventListener('click', function(){
      if (validateStep(currentStep)) {
        if (currentStep < steps.length-1) {
          currentStep++;
          showStep(currentStep);
        }
      }
    });
    // Actualizar resumen dinámicamente en el último paso
    if (summary) {
      form.addEventListener('input', function(){
        if (currentStep === steps.length-1) fillSummary();
      });
    }
    // Formatear número de tarjeta
    const numTarjeta = form.numero_tarjeta;
    if (numTarjeta) {
      numTarjeta.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '').slice(0,16);
        let formatted = '';
        for (let i = 0; i < value.length; i++) {
          if (i > 0 && i % 4 === 0) formatted += ' ';
          formatted += value[i];
        }
        e.target.value = formatted;
      });
      numTarjeta.setAttribute('maxlength', '19'); // 16 dígitos + 3 espacios
      numTarjeta.setAttribute('pattern', '\\d{4} \\d{4} \\d{4} \\d{4}|\\d{16}');
      numTarjeta.setAttribute('inputmode', 'numeric');
      numTarjeta.placeholder = 'XXXX XXXX XXXX XXXX';
    }
    // Formatear vencimiento
    const venc = form.vencimiento;
    if (venc) {
      venc.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '').slice(0,4);
        if (value.length >= 3) value = value.slice(0,2) + '/' + value.slice(2);
        e.target.value = value;
      });
      venc.setAttribute('maxlength', '5');
      venc.setAttribute('pattern', '\\d{2}/\\d{2}');
      venc.setAttribute('inputmode', 'numeric');
      venc.placeholder = 'MM/AA';
    }
  }
})();

// --- Pedidos pendientes: actualizar badge e ícono ---
function updatePendingOrdersIcon() {
  fetch('pedidos-pendientes-lista.php')
    .then(res => res.json())
    .then(data => {
      const badge = document.getElementById('pendingOrdersBadge');
      if (badge) {
        if (data && data.length > 0) {
          badge.textContent = data.length;
          badge.style.display = 'inline-block';
        } else {
          badge.style.display = 'none';
        }
      }
    });
}

document.addEventListener('DOMContentLoaded', function() {
  updatePendingOrdersIcon();
  const icon = document.getElementById('pendingOrdersIcon');
  if (icon) {
    icon.addEventListener('click', function() {
      fetch('pedidos-pendientes-lista.php')
        .then(res => res.json())
        .then(data => {
          let html = '<div class="pending-orders-modal"><h3>Pedidos Pendientes y Reservas Confirmadas</h3>';
          if (data && data.length > 0) {
            html += '<ul style="list-style:none;padding:0;">';
            data.forEach(p => {
             if (p.tipo === 'confirmado') {
                html += `<li style='margin-bottom:1.2rem;padding:1rem;background:#1e2e1e;border-radius:8px;box-shadow:0 2px 8px #0001;position:relative;'>
                  <b style='color:#b6ffb6;'>${p.paquete}</b> <span style='color:#aaa;'>(${p.destino})</span><br>
                  <b style='color:#b6ffb6;'>Cantidad:</b> <span style='color:#fff;'>${p.cantidad}</span><br>
                  <b style='color:#b6ffb6;'>Subtotal:</b> <span style='color:#fff;'>$${Number(p.precio_unitario * p.cantidad).toLocaleString()}</span><br>
                  <b style='color:#b6ffb6;'>Fecha:</b> <span style='color:#fff;'>${p.fecha}</span><br>
                  <span style='color:#27ae60;font-weight:bold;'>Reserva Confirmada</span><br>
                  <button onclick="cancelarReservaConfirmada(${p.id}, this)" style='background:#e74c3c;color:#fff;border:none;padding:0.4rem 1.2rem;border-radius:5px;cursor:pointer;margin-top:0.7rem;width:120px;'>Cancelar</button>
                </li>`;
              }
            });
            html += '</ul>';
          } else {
            html += '<p>No tienes pedidos pendientes ni reservas confirmadas.</p>';
          }
          html += '<button onclick="document.getElementById(\'pendingOrdersModal\').remove()">Cerrar</button></div>';
          let modal = document.createElement('div');
          modal.id = 'pendingOrdersModal';
          modal.innerHTML = html;
          Object.assign(modal.style, {position:'fixed',top:'0',left:'0',width:'100vw',height:'100vh',background:'rgba(0,0,0,0.3)',zIndex:9999,display:'flex',alignItems:'center',justifyContent:'center'});
          document.body.appendChild(modal);
        });
    });
  }
});

window.eliminarPedidoPendiente = function(id, btn) {
  if (!confirm('¿Seguro que deseas eliminar este pedido pendiente?')) return;
  fetch('pedidos-pendientes-eliminar.php', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: 'id='+id
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      // Quitar el item del DOM
      btn.closest('li').remove();
      updatePendingOrdersIcon();
    } else {
      alert('No se pudo eliminar el pedido.');
    }
  });
};

window.editarPedidoPendiente = function(id) {
  alert('Funcionalidad de edición: aquí puedes cargar los datos del pedido para editarlo. (Implementación opcional)');
};

window.cancelarReservaConfirmada = function(id, btn) {
  if (!confirm('¿Seguro que deseas cancelar esta reserva confirmada?')) return;
  fetch('reserva-confirmada-eliminar.php', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: 'id='+id
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      btn.closest('li').remove();
    } else {
      alert('No se pudo cancelar la reserva.');
    }
  });
};

// Puedes agregar aquí el resto de funciones de filtro, login simulado, etc., si las necesitas. 