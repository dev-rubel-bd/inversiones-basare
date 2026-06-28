const header = document.querySelector('[data-header]');
const toggle = document.querySelector('.nav-toggle');
const nav = document.querySelector('.site-nav');

if (toggle && nav) {
  toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(open));
  });
}

document.querySelectorAll('.site-nav a').forEach((link) => {
  link.addEventListener('click', () => {
    nav?.classList.remove('is-open');
    toggle?.setAttribute('aria-expanded', 'false');
  });
});

const setHeader = () => {
  header?.classList.toggle('is-scrolled', window.scrollY > 12);
};

setHeader();
window.addEventListener('scroll', setHeader);

const categoryEditor = document.querySelector('[data-category-editor]');
const categoryTemplate = document.querySelector('#category-template');
const addCategoryButton = document.querySelector('[data-add-category]');

const reindexCategories = () => {
  categoryEditor?.querySelectorAll('[data-category-row]').forEach((row, index) => {
    row.querySelector('[data-field="name"], input[name$="[name]"]')?.setAttribute('name', `categories[${index}][name]`);
    row.querySelector('[data-field="image"], input[name$="[image]"]')?.setAttribute('name', `categories[${index}][image]`);
    row.querySelector('[data-field="products"], textarea[name$="[products]"]')?.setAttribute('name', `categories[${index}][products]`);
  });
};

categoryEditor?.addEventListener('click', (event) => {
  if (!(event.target instanceof Element)) return;
  const removeButton = event.target.closest('[data-remove-category]');
  if (!removeButton) return;

  const rows = categoryEditor.querySelectorAll('[data-category-row]');
  if (rows.length <= 1) return;

  removeButton.closest('[data-category-row]')?.remove();
  reindexCategories();
});

addCategoryButton?.addEventListener('click', () => {
  if (!categoryTemplate || !categoryEditor) return;

  const row = categoryTemplate.content.firstElementChild.cloneNode(true);
  categoryEditor.append(row);
  reindexCategories();
});

reindexCategories();

const productModal = document.querySelector('[data-product-modal]');
const modalTitle = document.querySelector('[data-modal-title]');
const modalImage = document.querySelector('[data-modal-image]');
const modalProducts = document.querySelector('[data-modal-products]');
let lastFocusedProductCard = null;

const openProductModal = (card) => {
  if (!productModal || !modalTitle || !modalImage || !modalProducts) return;

  const title = card.dataset.title || 'Product details';
  const image = card.dataset.image || '';
  let products = [];

  try {
    products = JSON.parse(card.dataset.products || '[]');
  } catch {
    products = [];
  }

  lastFocusedProductCard = card;
  modalTitle.textContent = title;
  modalImage.src = image;
  modalImage.alt = title;
  modalImage.hidden = !image;
  modalProducts.innerHTML = '';

  products.forEach((product) => {
    const item = document.createElement('li');
    item.textContent = product;
    modalProducts.append(item);
  });

  productModal.hidden = false;
  document.body.classList.add('modal-open');
  productModal.querySelector('.modal-close')?.focus();
};

const closeProductModal = () => {
  if (!productModal || productModal.hidden) return;

  productModal.hidden = true;
  document.body.classList.remove('modal-open');
  lastFocusedProductCard?.focus();
};

document.querySelectorAll('[data-product-card]').forEach((card) => {
  card.addEventListener('click', () => openProductModal(card));
  card.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' || event.key === ' ') {
      event.preventDefault();
      openProductModal(card);
    }
  });
});

productModal?.addEventListener('click', (event) => {
  if (!(event.target instanceof Element)) return;
  if (event.target.closest('[data-close-modal]')) {
    closeProductModal();
  }
});

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') {
    closeProductModal();
  }
});
