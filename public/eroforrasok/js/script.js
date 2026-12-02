document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-megerosites]').forEach(function (urlap) {
        urlap.addEventListener('submit', function (esemeny) {
            if (!confirm(urlap.getAttribute('data-megerosites'))) {
                esemeny.preventDefault();
            }
        });
    });
    document.querySelectorAll('.uzenet-siker, .uzenet-tajekoztato').forEach(function (sav) {
        setTimeout(function () { sav.style.display = 'none'; }, 6000);
    });
});
