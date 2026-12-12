document.addEventListener('DOMContentLoaded', function () {
    var dialog = document.getElementById('galeri-lightbox');
    var links = Array.prototype.slice.call(document.querySelectorAll('.galeri-item'));

    if (!dialog || typeof dialog.showModal !== 'function' || links.length === 0) {
        return;
    }

    var image = dialog.querySelector('img');
    var counter = dialog.querySelector('.lightbox-counter');
    var activeIndex = 0;

    function showImage(index) {
        activeIndex = (index + links.length) % links.length;
        var thumbnail = links[activeIndex].querySelector('img');
        image.src = links[activeIndex].href;
        image.alt = thumbnail.alt;
        counter.textContent = (activeIndex + 1) + ' / ' + links.length;
    }

    links.forEach(function (link, index) {
        link.addEventListener('click', function (event) {
            event.preventDefault();
            showImage(index);
            dialog.showModal();
        });
    });

    dialog.querySelector('[data-action="close"]').addEventListener('click', function () {
        dialog.close();
    });

    dialog.querySelector('[data-action="previous"]').addEventListener('click', function () {
        showImage(activeIndex - 1);
    });

    dialog.querySelector('[data-action="next"]').addEventListener('click', function () {
        showImage(activeIndex + 1);
    });

    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    dialog.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowLeft') {
            showImage(activeIndex - 1);
        } else if (event.key === 'ArrowRight') {
            showImage(activeIndex + 1);
        }
    });

    dialog.addEventListener('close', function () {
        links[activeIndex].focus();
    });
});
