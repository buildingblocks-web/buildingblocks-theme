class MobileMenu {
  constructor(menuSelector = '.bb-mobile-menu', toggleSelector = '.bb-mobile-menu-toggle', closeSelector = '.bb-mobile-menu-close') {
    this.menu = document.querySelector(menuSelector);
    this.toggleBtn = document.querySelector(toggleSelector);
    this.closeBtn = document.querySelector(closeSelector);

    this.handleToggle = this.handleToggle.bind(this);
    this.handleOutsideClick = this.handleOutsideClick.bind(this);

    this.init();
  }

  init() {
    if (!this.menu || !this.toggleBtn) return;

    this.toggleBtn.addEventListener('click', this.handleToggle);
    if (this.closeBtn) {
      this.closeBtn.addEventListener('click', () => this.closeMenu());
    }

    document.addEventListener('click', this.handleOutsideClick);
  }

  handleToggle(e) {
    e.stopPropagation();
    this.menu.classList.toggle('is-open');
  }

  closeMenu() {
    this.menu.classList.remove('is-open');
  }

  handleOutsideClick(e) {
    const isClickInsideMenu = this.menu.contains(e.target);
    const isClickOnToggle = this.toggleBtn.contains(e.target);

    if (!isClickInsideMenu && !isClickOnToggle) {
      this.closeMenu();
    }
  }
}