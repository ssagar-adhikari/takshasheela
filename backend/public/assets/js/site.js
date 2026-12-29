const toggle = document.querySelector('[data-nav-toggle]');
const navigation = document.querySelector('[data-nav]');

if (toggle && navigation) {
  toggle.addEventListener('click', () => {
    const isOpen = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', String(!isOpen));
    navigation.classList.toggle('is-open', !isOpen);
    document.body.classList.toggle('nav-open', !isOpen);
  });

  navigation.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      toggle.setAttribute('aria-expanded', 'false');
      navigation.classList.remove('is-open');
      document.body.classList.remove('nav-open');
    });
  });
}

const navDetails = document.querySelectorAll('.site-nav > ul > .nav-group > details');
navDetails.forEach((details) => {
  details.addEventListener('toggle', () => {
    if (details.open) {
      navDetails.forEach((other) => {
        if (other !== details) other.removeAttribute('open');
      });
    }
  });
});

document.querySelectorAll('.nav-panel--wellness').forEach((panel) => {
  const subgroups = panel.querySelectorAll('.nav-subgroup');
  subgroups.forEach((subgroup) => {
    subgroup.addEventListener('toggle', () => {
      if (subgroup.open) {
        subgroups.forEach((other) => {
          if (other !== subgroup) other.removeAttribute('open');
        });
      }
    });
  });
});

document.querySelectorAll('.nav-submenu').forEach((submenu) => {
  const itemGroups = submenu.querySelectorAll(':scope > .nav-item-group');
  itemGroups.forEach((itemGroup) => {
    itemGroup.addEventListener('toggle', () => {
      if (itemGroup.open) {
        itemGroups.forEach((other) => {
          if (other !== itemGroup) other.removeAttribute('open');
        });
      }
    });
  });
});

const desktopNavigation = window.matchMedia('(min-width: 861px)');
document.querySelectorAll('.site-nav details').forEach((details) => {
  details.addEventListener('mouseenter', () => {
    if (desktopNavigation.matches) details.open = true;
  });
  details.addEventListener('mouseleave', () => {
    if (desktopNavigation.matches) details.open = false;
  });
});

document.addEventListener('click', (event) => {
  if (!event.target.closest('.nav-group')) {
    navDetails.forEach((details) => details.removeAttribute('open'));
  }
});

const header = document.querySelector('[data-header]');
const updateHeader = () => header?.classList.toggle('is-scrolled', window.scrollY > 24);
updateHeader();
window.addEventListener('scroll', updateHeader, { passive: true });

const heroVideo = document.querySelector('[data-hero-video]');
if (heroVideo && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  heroVideo.pause();
  heroVideo.removeAttribute('autoplay');
}

const galleryDialog = document.querySelector('#gallery-dialog');
const galleryItems = Array.from(document.querySelectorAll('[data-lightbox]'));

if (galleryDialog && galleryItems.length) {
  const image = galleryDialog.querySelector('[data-gallery-image]');
  const counter = galleryDialog.querySelector('[data-gallery-counter]');
  const caption = galleryDialog.querySelector('[data-gallery-caption]');
  const status = galleryDialog.querySelector('[data-gallery-status]');
  const previous = galleryDialog.querySelector('[data-gallery-previous]');
  const next = galleryDialog.querySelector('[data-gallery-next]');
  let currentIndex = 0;
  let opener = null;

  previous.hidden = next.hidden = galleryItems.length < 2;
  galleryDialog.querySelector('.gallery-dialog__hint').hidden = galleryItems.length < 2;

  const showImage = (index) => {
    currentIndex = (index + galleryItems.length) % galleryItems.length;
    const item = galleryItems[currentIndex];
    const description = item.dataset.lightboxAlt || item.querySelector('img')?.alt || 'Gallery image';
    image.classList.remove('is-loaded');
    status.hidden = false;
    status.textContent = 'Loading image…';
    counter.textContent = `${currentIndex + 1} / ${galleryItems.length}`;
    caption.textContent = description;
    image.alt = description;
    image.src = item.dataset.lightbox;
  };

  image.addEventListener('load', () => {
    image.classList.add('is-loaded');
    status.hidden = true;
  });
  image.addEventListener('error', () => {
    image.classList.remove('is-loaded');
    status.hidden = false;
    status.textContent = 'This image could not be loaded. Please try another image.';
  });

  galleryItems.forEach((button, index) => {
    button.addEventListener('click', () => {
      opener = button;
      showImage(index);
      galleryDialog.showModal();
      document.body.classList.add('gallery-open');
    });
  });
  previous.addEventListener('click', () => showImage(currentIndex - 1));
  next.addEventListener('click', () => showImage(currentIndex + 1));
  galleryDialog.querySelector('[data-dialog-close]').addEventListener('click', () => galleryDialog.close());
  galleryDialog.addEventListener('keydown', (event) => {
    if (event.altKey || event.ctrlKey || event.metaKey || galleryItems.length < 2) return;
    if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
      event.preventDefault();
      showImage(currentIndex + (event.key === 'ArrowRight' ? 1 : -1));
    }
  });
  galleryDialog.addEventListener('close', () => {
    document.body.classList.remove('gallery-open');
    opener?.focus({ preventScroll: true });
  });

  const outsideDialog = (event) => {
    const bounds = galleryDialog.getBoundingClientRect();
    return event.clientX < bounds.left || event.clientX > bounds.right
      || event.clientY < bounds.top || event.clientY > bounds.bottom;
  };
  let backdropPressed = false;
  galleryDialog.addEventListener('pointerdown', (event) => {
    backdropPressed = event.target === galleryDialog && outsideDialog(event);
  });
  galleryDialog.addEventListener('click', (event) => {
    if (backdropPressed && event.target === galleryDialog && outsideDialog(event)) galleryDialog.close();
    backdropPressed = false;
  });
}

const enquiryType = document.querySelector('[data-enquiry-type]');
const enquiryInterest = document.querySelector('[data-enquiry-interest]');

if (enquiryType && enquiryInterest) {
  const interestPlaceholder = enquiryInterest.querySelector('option[value=""]').cloneNode(true);
  const interestGroups = Array.from(enquiryInterest.querySelectorAll('optgroup'));

  const filterInterests = () => {
    const selectedValue = enquiryInterest.value;
    const placeholder = interestPlaceholder.cloneNode(true);
    if (!enquiryType.value) placeholder.textContent = 'Choose an enquiry type first';
    enquiryInterest.replaceChildren(placeholder);

    interestGroups.forEach((group) => {
      if (group.querySelector('option')?.dataset.enquiryOptionType === enquiryType.value) {
        enquiryInterest.append(group.cloneNode(true));
      }
    });

    const hasSelection = Array.from(enquiryInterest.options).some((option) => option.value === selectedValue);
    enquiryInterest.value = hasSelection ? selectedValue : '';
    enquiryInterest.disabled = enquiryInterest.options.length === 1;
  };

  enquiryType.addEventListener('change', filterInterests);
  filterInterests();
}
