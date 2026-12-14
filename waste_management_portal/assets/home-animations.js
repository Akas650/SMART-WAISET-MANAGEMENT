(function () {
    var elements = document.querySelectorAll('[data-reveal]');
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!elements.length || reducedMotion || !('IntersectionObserver' in window)) {
        return;
    }

    document.documentElement.classList.add('has-scroll-reveal');

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -32px 0px'
    });

    elements.forEach(function (element) {
        observer.observe(element);
    });
}());
