document.addEventListener('DOMContentLoaded', () => {

  // ========== NAVIGATION SMOOTH SCROLL ==========
  const navLinks = document.querySelectorAll('nav a');
  navLinks.forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      const target = document.querySelector(link.getAttribute('href'));
      if (target) {
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  // ========== HOMEPAGE BUTTONS ==========
  document.querySelector('.viewMenu')?.addEventListener('click', () => {
    document.getElementById('menu')?.scrollIntoView({ behavior: 'smooth' });
  });

  document.querySelector('.customOrder')?.addEventListener('click', () => {
    document.getElementById('custom')?.scrollIntoView({ behavior: 'smooth' });
  });

  // ========== ADD TO CART FUNCTION ==========
  const addToCartButtons = document.querySelectorAll('.addToCart');
  const checkoutForm = document.getElementById('checkoutForm');
  const productNameInput = document.getElementById('productName');
  const priceInput = document.getElementById('price');

  addToCartButtons.forEach(button => {
    button.addEventListener('click', () => {
      const name = button.dataset.name;
      const price = button.dataset.price;

      productNameInput.value = name;
      priceInput.value = price;

      // Show checkout form and payment section
      checkoutForm.style.display = 'block';
      const paymentSection = checkoutForm.querySelector('.payment');
      paymentSection.style.display = 'block';
    });
  });

  // ========== CLOSE BUTTON (X) FOR ALL PAYMENT SECTIONS ==========
  const closeButtons = document.querySelectorAll('.close');
  closeButtons.forEach(close => {
    close.addEventListener('click', () => {
      const paymentSection = close.closest('.payment');
      if (paymentSection) paymentSection.style.display = 'none';

      // Also hide checkout form if it exists
      if (checkoutForm) checkoutForm.style.display = 'none';
    });
  });

  // ========== CUSTOM ORDER FORM: SHOW PAYMENT ==========
  const customOrderButton = document.querySelector('.productButton');
  const customPayment = document.querySelector('#custom .payment');

  if (customOrderButton && customPayment) {
    customOrderButton.addEventListener('click', () => {
      customPayment.style.display = 'block';

      // Optional scroll to payment area
      customPayment.scrollIntoView({ behavior: 'smooth' });
    });
  }

});