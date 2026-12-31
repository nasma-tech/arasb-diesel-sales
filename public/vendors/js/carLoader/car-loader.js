
$(function () {
    const loader = $('#globalSubmitLoader');

    if (!loader.length) {
        return;
    }

    let pageLoaded = document.readyState === 'complete';
    let pageLoaderTimer;
    let actionLoaderTimer;

    function showLoader() {
        loader.addClass('active');
    }

    function hideLoader() {
        loader.removeClass('active');
    }

    function clearActionTimer() {
        clearTimeout(actionLoaderTimer);
    }

    function hasOpenDialog() {
        return (
            $('.swal2-container:visible').length > 0 ||
            $('.sweet-alert:visible').length > 0 ||
            $('.bootbox:visible').length > 0 ||
            $('.modal.show:visible').length > 0 ||
            $('.iziModal:visible').length > 0
        );
    }

    function scheduleLoader(event, delay = 250) {
        clearActionTimer();

        actionLoaderTimer = setTimeout(function () {
            if (
                event.isDefaultPrevented() ||
                hasOpenDialog()
            ) {
                return;
            }

            showLoader();
        }, delay);
    }

    if (!pageLoaded) {
        pageLoaderTimer = setTimeout(function () {
            if (!pageLoaded) {
                showLoader();
            }
        }, 500);
    }

    $(window).on('load.globalLoader', function () {
        pageLoaded = true;
        clearTimeout(pageLoaderTimer);
        hideLoader();
    });

    $(document).on('submit.globalLoader', 'form', function (e) {
        if (
            this.target === '_blank' ||
            $(this).is('[data-no-loader]')
        ) {
            return;
        }

        scheduleLoader(e, 250);
    });

    $(document).on('click.globalLoader', 'a[href]', function (e) {
        const href = this.getAttribute('href');

        if (
            e.ctrlKey ||
            e.shiftKey ||
            e.altKey ||
            e.metaKey ||
            e.which === 2 ||
            !href ||
            href.startsWith('#') ||
            href.startsWith('javascript:') ||
            href.startsWith('mailto:') ||
            href.startsWith('tel:') ||
            this.target === '_blank' ||
            this.hasAttribute('download') ||
            $(this).is('[data-no-loader]')
        ) {
            return;
        }

        let url;

        try {
            url = new URL(href, window.location.href);
        } catch (error) {
            return;
        }

        if (
            url.origin !== window.location.origin ||
            url.href === window.location.href
        ) {
            return;
        }

        scheduleLoader(e, 250);
    });

    window.addEventListener('pageshow', function () {
        pageLoaded = true;
        clearTimeout(pageLoaderTimer);
        clearActionTimer();
        hideLoader();
    });
});
