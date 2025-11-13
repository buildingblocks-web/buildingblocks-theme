class PreviewHandler {
    constructor(selector = '.acf-field-preview') {
        this.fields = document.querySelectorAll(selector);
        this.init();
    }

    init() {
        this.fields.forEach(field => {
            this.addToggleButton(field);
            field.style.display = 'none'; // start hidden
        });
    }

  addToggleButton(field) {
      const button = document.createElement('button');
      button.type = 'button';
      button.textContent = 'Show Preview';
      button.classList.add('preview-toggle');

      const wrapper = document.createElement('div');
      wrapper.classList.add('preview-btn-wrapper');

      field.parentNode.insertBefore(wrapper, field);

      wrapper.appendChild(button);

      field.style.display = 'none';

      button.addEventListener('click', () => {
          const isVisible = field.style.display !== 'none';
          field.style.display = isVisible ? 'none' : 'block';
          button.textContent = isVisible ? 'Show Preview' : 'Hide Preview';
      });
  }
}

document.addEventListener('DOMContentLoaded', () => {
  if (document.querySelector('.acf-field-preview')) {
    new PreviewHandler('.acf-field-preview');
  }
});

