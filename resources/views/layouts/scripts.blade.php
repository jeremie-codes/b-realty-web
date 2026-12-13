<script>
    (function() {
        var header = document.getElementById('rhHeader');
        var burger = document.getElementById('rhBurger');
        var menus = document.querySelectorAll('.rh-header .rh-dd');

        function closeMenus(except) {
            menus.forEach(function(dd) {
                if (dd !== except && dd.classList.contains('is-open')) {
                    dd.classList.remove('is-open');
                    dd.querySelector('.rh-dd-btn').setAttribute('aria-expanded', 'false');
                }
            });
        }

        function closeMobile() {
            header.classList.remove('is-menu-open');
            burger.setAttribute('aria-expanded', 'false');
        }

        menus.forEach(function(dd) {
            var btn = dd.querySelector('.rh-dd-btn');
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                var open = !dd.classList.contains('is-open');
                closeMenus(dd);
                dd.classList.toggle('is-open', open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        });
        burger.addEventListener('click', function() {
            var open = !header.classList.contains('is-menu-open');
            header.classList.toggle('is-menu-open', open);
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.rh-dd-menu')) closeMenus();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMenus();
                closeMobile();
            }
        });
    })();
</script>
