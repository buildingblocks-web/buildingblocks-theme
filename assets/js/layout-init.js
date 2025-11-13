document.addEventListener("DOMContentLoaded", function() {
    new MobileMenu();

    const layouts = document.querySelectorAll(".page-layout");

    layouts.forEach((layout, index) => {
        if (layout.classList.contains("desktop-scrollers")) {
            new ParallaxImages(layout, '.parallax-image', 0.5); 
        } else if (layout.classList.contains("scrolling-sections")){
            const slider = new SimplestSlider({
                section: '.scrolling-sections',
                container: '.device-slides',
                slideClasss: '.slide',
                horizontal: false
            });

            slider.init();
        }
    });
});