(function () {
    'use strict';

    document.querySelectorAll('.atg-services').forEach(function (section) {
        var cards = Array.from(section.querySelectorAll('.atg-service-card'));
        var count = section.querySelector('.atg-services__count');
        var empty = section.querySelector('.atg-services__empty');

        function applyFilters() {
            var selectedCategories = Array.from(
                section.querySelectorAll('[data-filter-kind="category"]:checked')
            ).map(function (input) {
                return input.value;
            });

            var selectedTiming = section.querySelector(
                '[data-filter-kind="timing"]:checked'
            );

            var timingId = selectedTiming ? selectedTiming.value : 'all';
            var visibleCount = 0;

            cards.forEach(function (card) {
                var categories = card.dataset.categories.split(',').filter(Boolean);
                var periods = card.dataset.periods.split(',').filter(Boolean);

                var matchesCategory =
                    selectedCategories.length === 0 ||
                    selectedCategories.some(function (categoryId) {
                        return categories.includes(categoryId);
                    });

                var matchesTiming =
                    timingId === 'all' || periods.includes(timingId);

                var visible = matchesCategory && matchesTiming;
                card.hidden = !visible;

                if (visible) {
                    visibleCount += 1;
                }
            });

            var label = visibleCount === 1
                ? atgServicesText.oneService
                : atgServicesText.manyServices;

            count.textContent = visibleCount + ' ' + label;
            empty.hidden = visibleCount > 0;
        }

        section.querySelector('.atg-services__apply')
            .addEventListener('click', applyFilters);

        section.querySelector('.atg-services__clear')
            .addEventListener('click', function () {
                section.querySelectorAll('[data-filter-kind="category"]')
                    .forEach(function (input) {
                        input.checked = false;
                    });

                var allTiming = section.querySelector(
                    '[data-filter-kind="timing"][value="all"]'
                );

                if (allTiming) {
                    allTiming.checked = true;
                }

                applyFilters();
            });

        applyFilters();
    });
}());