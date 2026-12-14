(function () {
    var chart = document.querySelector('[data-live-chart]');
    if (!chart) {
        return;
    }

    var statusMessage = document.getElementById('live-chart-status');
    var categories = ['pending', 'inProgress', 'completed'];

    function animateCount(element, target) {
        var current = Number(element.textContent);
        if (current === target) {
            return;
        }

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            element.textContent = target;
            return;
        }

        element.classList.remove('is-changing');
        void element.offsetWidth;
        element.classList.add('is-changing');

        var startTime = null;
        function step(timestamp) {
            if (startTime === null) {
                startTime = timestamp;
            }

            var progress = Math.min((timestamp - startTime) / 650, 1);
            var easedProgress = 1 - Math.pow(1 - progress, 3);
            element.textContent = Math.round(current + (target - current) * easedProgress);

            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                element.textContent = target;
                window.setTimeout(function () {
                    element.classList.remove('is-changing');
                }, 450);
            }
        }

        window.requestAnimationFrame(step);
    }

    function updateChart() {
        fetch(chart.dataset.endpoint, {
            headers: { Accept: 'application/json' },
            cache: 'no-store'
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Stats endpoint returned HTTP ' + response.status);
                }

                return response.json();
            })
            .then(function (stats) {
                var validCounts = Number.isSafeInteger(stats.total) && stats.total >= 0 &&
                    categories.every(function (category) {
                        return Number.isSafeInteger(stats[category]) && stats[category] >= 0;
                    });

                if (!validCounts) {
                    throw new Error('Stats endpoint returned invalid counts.');
                }

                var maximum = Math.max(1, stats.pending, stats.inProgress, stats.completed);
                categories.forEach(function (category) {
                    var value = stats[category];
                    animateCount(document.querySelector('[data-chart-count="' + category + '"]'), value);
                    document.querySelector('[data-chart-bar="' + category + '"]').style.height =
                        (value / maximum * 100) + '%';
                });

                animateCount(document.querySelector('[data-live-count="total"]'), stats.total);
                animateCount(document.querySelector('[data-live-count="pending"]'), stats.pending);
                animateCount(document.querySelector('[data-live-count="completed"]'), stats.completed);
                chart.setAttribute(
                    'aria-label',
                    'Waste requests by status: ' +
                        stats.pending + ' pending, ' +
                        stats.inProgress + ' in progress, ' +
                        stats.completed + ' completed.'
                );
                statusMessage.textContent = 'Live · updated at ' + new Date().toLocaleTimeString();
                statusMessage.classList.remove('error');
            })
            .catch(function (error) {
                console.error('Unable to refresh the waste management graph.', error);
                statusMessage.textContent = 'Live updates unavailable. Showing the last loaded counts.';
                statusMessage.classList.add('error');
            })
            .finally(function () {
                window.setTimeout(updateChart, 30000);
            });
    }

    updateChart();
}());
