// Handle Modal Interactions
const cards = document.querySelectorAll('.card');
const carts = document.querySelectorAll('.cart');
const modal = document.getElementById('modal');
const modalTitle = document.getElementById('modal-title');
const modalPrice = document.getElementById('modal-price');
const modalimg = document.getElementById('modal-img');
const closeModal = document.querySelector('.close');

// Open Modal on Card Click
cards.forEach(card => {
  card.querySelector('.view-details').addEventListener('click', () => {
    modalTitle.textContent = card.dataset.title;
    modalPrice.textContent = card.dataset.price;
    modalimg.textContent = card.dataset.img;
    modal.classList.remove('hidden');
  });
});
cards.forEach(card => {
  card.querySelector('.view-detail').addEventListener('click', () => {
    modalTitle.textContent = card.dataset.title;
    modalPrice.textContent = card.dataset.price;
    modalimg.textContent = card.dataset.img;
    modal.classList.remove('hidden');
  });
});

// Close Modal
closeModal.addEventListener('click', () => {
  modal.classList.add('hidden');
});

// Close Modal on Outside Click
window.addEventListener('click', (e) => {
  if (e.target === modal) {
    modal.classList.add('hidden');
  }
});