(function () {
    var root = document.documentElement;
    root.classList.add('is-loading');
    root.setAttribute('aria-busy', 'true');

    function setLoading(isLoading) {
        root.classList.toggle('is-loading', isLoading);
        root.setAttribute('aria-busy', isLoading ? 'true' : 'false');
    }

    function showLoading() {
        setLoading(true);
    }

    window.addEventListener('load', function () {
        setLoading(false);
    }, { once: true });

    window.addEventListener('pageshow', function () {
        setLoading(false);
    });

    window.addEventListener('beforeunload', showLoading);

    document.addEventListener('submit', function (event) {
        if (event.defaultPrevented) {
            return;
        }

        var form = event.target;
        if (form.target && form.target.toLowerCase() !== '_self') {
            return;
        }

        showLoading();
    }, true);

    document.addEventListener('click', function (event) {
        var link = event.target.closest && event.target.closest('a[href]');
        if (!link || event.defaultPrevented || link.hasAttribute('download')) {
            return;
        }

        if (link.target && link.target.toLowerCase() !== '_self') {
            return;
        }

        var destination = new URL(link.href, window.location.href);
        if (destination.origin !== window.location.origin) {
            return;
        }

        if (
            destination.pathname === window.location.pathname &&
            destination.search === window.location.search
        ) {
            return;
        }

        showLoading();
    }, true);
}());
