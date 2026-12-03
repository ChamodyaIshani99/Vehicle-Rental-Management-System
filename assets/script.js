const form = document.getElementById('bookForm');
if (form) {
  const pickup = document.getElementById('pickup');
  const ret = document.getElementById('return');
  const cost = document.getElementById('cost');
  const price = parseFloat(form.dataset.price);
  function update() {
    if (pickup.value) ret.min = pickup.value;
    if (!pickup.value || !ret.value || ret.value < pickup.value) {
      cost.textContent = 'Select dates to see the cost.';
      return;
    }
    const days = Math.max(1, (new Date(ret.value) - new Date(pickup.value)) / 86400000);
    cost.textContent = `${days} day(s) × Rs. ${price.toFixed(2)} = Rs. ${(days * price).toFixed(2)}`;
  }
  pickup.addEventListener('change', update);
  ret.addEventListener('change', update);
}
document.querySelectorAll('form[data-confirm]').forEach(f => {
  f.addEventListener('submit', e => {
    if (!confirm(f.dataset.confirm)) e.preventDefault();
  });
});


// Mobile navigation
const navToggle = document.querySelector('.nav-toggle');
const mainNav = document.getElementById('mainNav');
if (navToggle && mainNav) {
  navToggle.addEventListener('click', () => {
    const isOpen = mainNav.classList.toggle('open');
    navToggle.setAttribute('aria-expanded', String(isOpen));
    navToggle.textContent = isOpen ? '✕' : '☰';
  });
}

// Keep return date on or after pickup date in the vehicle search form
const searchFrom = document.getElementById('search-from');
const searchTo = document.getElementById('search-to');
if (searchFrom && searchTo) {
  searchFrom.addEventListener('change', () => {
    searchTo.min = searchFrom.value || searchTo.min;
    if (searchTo.value && searchTo.value < searchFrom.value) searchTo.value = '';
  });
}
