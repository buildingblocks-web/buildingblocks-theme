document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.bb-background-color-field .acf-radio-list.acf-bl li').forEach(li => {
        const input = li.querySelector('input[type="radio"]');
        const label = li.querySelector('label');

        if (input && label) {
            const swatch = document.createElement('span');
            swatch.style.display = 'inline-block';
            swatch.style.width = '16px';
            swatch.style.height = '16px';
            swatch.style.border = '1px solid #ccc';
            swatch.style.borderRadius = '3px';
            swatch.style.marginRight = '0.5em';
            
            if (input.value.startsWith('--')) {
                swatch.style.backgroundColor = `var(${input.value})`;
            } else {
                swatch.style.backgroundColor = input.value;
            }

            label.prepend(swatch);
        }
    });
});

