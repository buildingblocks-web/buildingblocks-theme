class FadeInOnView {
  constructor(selector, options = {}, activeClass = 'in-view') {
    this.elements = document.querySelectorAll(selector);
    this.activeClass = activeClass;

    const defaultOptions = {
      root: null,
      rootMargin: '0px',
      threshold: 0.1,
    };

    this.options = { ...defaultOptions, ...options };
    this.init();
  }

  init() {
    if (!('IntersectionObserver' in window)) {
      this.elements.forEach(el => el.classList.add(this.activeClass));
      return;
    }

    this.observer = new IntersectionObserver(this.handleIntersect.bind(this), this.options);

    this.elements.forEach(el => {
      this.observer.observe(el);
    });
  }

    handleIntersect(entries, observer) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
            entry.target.classList.add(this.activeClass);
            } else {
            entry.target.classList.remove(this.activeClass);
            }
        });
    }
}

new FadeInOnView('.fade-element', { rootMargin: '0px 0px -50px 0px' }, 'fade-in');
