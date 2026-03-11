document.addEventListener("DOMContentLoaded", (event) => {
    // Register GSAP ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    const wrapper = document.querySelector('.horizontal-scroll-wrapper');
    const panels = gsap.utils.toArray('.juice-panel');
    const mainWrapper = document.getElementById('main-wrapper');

    if (!wrapper || panels.length === 0) return;

    // 1. Initial Hero Entrance Animation
    // The first bottle scales down dramatically on load
    const firstBottle = panels[0].querySelector('.gs-bottle');
    const firstText = panels[0].querySelector('.juice-bg-text');
    const firstStaggers = panels[0].querySelectorAll('.gs-reveal-stagger');

    const heroTl = gsap.timeline();

    // Set initial state
    if (firstBottle) gsap.set(firstBottle, { scale: 3, opacity: 0 });
    if (firstText) gsap.set(firstText, { opacity: 0, scale: 0.8 });
    if (firstStaggers) gsap.set(firstStaggers, { opacity: 0, y: 30 });

    // Ensure the very first panel gradient is applied to body immediately
    const initialStart = panels[0].dataset.colorStart || '#31D677';
    const initialEnd = panels[0].dataset.colorEnd || '#259B57';
    mainWrapper.style.background = `radial-gradient(circle at center, ${initialStart} 0%, ${initialEnd} 100%)`;

    // Play entrance
    heroTl.to(firstBottle, { scale: 1, opacity: 1, duration: 1.5, ease: "power3.out" })
        .to(firstText, { opacity: 1, scale: 1, duration: 1, ease: "power2.out" }, "-=1")
        .to(firstStaggers, { opacity: 1, y: 0, duration: 0.8, stagger: 0.2, ease: "power2.out" }, "-=0.5");


    // 2. Horizontal Scroll Setup
    // Pin the container and translate the wrapper horizontally
    const scrollTween = gsap.to(wrapper, {
        xPercent: -100 * (panels.length - 1),
        ease: "none",
        scrollTrigger: {
            trigger: ".pin-container",
            pin: true,
            scrub: 1, // Smooth scrubbing
            snap: 1 / (panels.length - 1), // Optional: snap to sections like fullPage.js did
            end: () => "+=" + wrapper.offsetWidth // Scroll distance = width of all panels
        }
    });

    // 3. Panel Transitions (Background Color & Interior animations)
    panels.forEach((panel, i) => {

        // Skip index 0 gradient change since it's already set on load, but we do need it
        // when scrolling backwards!

        ScrollTrigger.create({
            trigger: panel,
            containerAnimation: scrollTween, // Bind to the horizontal scroll timeline
            start: "left center", // When the panel's left edge hits the center of screen
            end: "right center",
            onEnter: () => changeBackground(panel),
            onEnterBack: () => changeBackground(panel),
        });

        // Stagger inner textual elements as they come into view (left and right columns)
        const staggers = panel.querySelectorAll('.gs-reveal-stagger');
        if (staggers.length > 0 && i !== 0) {
            gsap.from(staggers, {
                y: 50,
                opacity: 0,
                duration: 0.8,
                stagger: 0.2,
                ease: "power2.out",
                scrollTrigger: {
                    trigger: panel,
                    containerAnimation: scrollTween,
                    start: "left 75%", // Trigger relatively early as it enters
                }
            });
        }

        // Slight scale effect on bottles when traversing horizontally
        const bottle = panel.querySelector('.gs-bottle');
        if (bottle && i !== 0) {
            gsap.from(bottle, {
                scale: 0.6,
                rotation: -10,
                duration: 1.2,
                ease: "back.out(1.2)",
                scrollTrigger: {
                    trigger: panel,
                    containerAnimation: scrollTween,
                    start: "left 70%",
                }
            });
        }
    });

    // Helper function to handle radial gradient morphing
    function changeBackground(panel) {
        const startColor = panel.dataset.colorStart;
        const endColor = panel.dataset.colorEnd;
        if (startColor && endColor) {
            mainWrapper.style.background = `radial-gradient(circle at center, ${startColor} 0%, ${endColor} 100%)`;
        }
    }

    // 4. Interactive Bottle Sizing
    const sizeBtns = document.querySelectorAll('.size-btn');
    sizeBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            // Highlight active button
            const siblingBtns = this.parentElement.querySelectorAll('.size-btn');
            siblingBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            // Find the bottle in THIS specific panel
            const currentPanel = this.closest('.juice-panel');
            const targetBottle = currentPanel.querySelector('.gs-bottle');

            if (targetBottle) {
                const targetScale = parseFloat(this.getAttribute('data-scale'));

                // Animate bottle scaling organically
                gsap.to(targetBottle, {
                    scale: targetScale,
                    duration: 0.6,
                    ease: "back.out(1.5)",
                    overwrite: "auto" // cancel any conflicting scroll animations
                });
            }
        });
    });
});
