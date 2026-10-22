document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      nav.classList.toggle('open');
    });
    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () { nav.classList.remove('open'); });
    });
  }

  // Gallery filter (client-side, used on gallery.php)
  var filterLinks = document.querySelectorAll('[data-filter]');
  var galleryItems = document.querySelectorAll('[data-category]');
  if (filterLinks.length && galleryItems.length) {
    filterLinks.forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        var filter = link.getAttribute('data-filter');
        filterLinks.forEach(function (l) { l.classList.remove('active'); });
        link.classList.add('active');
        galleryItems.forEach(function (item) {
          var show = filter === 'all' || item.getAttribute('data-category') === filter;
          item.style.display = show ? '' : 'none';
        });
      });
    });
  }
});
