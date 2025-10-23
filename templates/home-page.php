<?php
/*
Template Name: Home Page
*/
?>

<?php get_header(); ?>
<section class="home-content">
    <div class="welcome-message">
        <h1>Bienvenue<br>sur le <span class="highlight">SLAM HUB</span></h1>
        <p>Naviguez à travers les exemples de cours.</p>
        <div class="course-categories">
            <div class="indicator"></div>
            <div class="language">Java</div>
            <div class="language">PHP</div>
            <div class="language">C++</div>
        </div>
    </div>
    <div class="course-examples">
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.querySelector('.course-categories');
        if (!container) return;
        const indicator = container.querySelector('.indicator');
        const items = Array.from(container.querySelectorAll('.language'));
        if (!indicator || items.length === 0) return;
        const selectedColor = '#F8F7FC';

        function moveTo(el, animate = true) {
            const cRect = container.getBoundingClientRect();
            const eRect = el.getBoundingClientRect();
            const left = eRect.left - cRect.left;
            indicator.style.width = eRect.width + 'px';
            indicator.style.transform = `translateX(${left}px)`;
            indicator.style.transition = animate
                ? 'transform 240ms cubic-bezier(.2,.8,.2,1), width 240ms cubic-bezier(.2,.8,.2,1)'
                : 'none';

            items.forEach(i => {
                const isActive = i === el;
                i.classList.toggle('active', isActive);
                i.setAttribute('aria-selected', isActive ? 'true' : 'false');
                // Apply selected text color, reset others
                i.style.color = isActive ? selectedColor : '';
            });
        }

        // Make language items keyboard focusable and clickable
        items.forEach((item, idx) => {
            item.setAttribute('role', 'button');
            item.setAttribute('tabindex', '0');
            item.setAttribute('aria-selected', 'false');
            item.style.cursor = 'pointer';

            item.addEventListener('click', () => moveTo(item));
            item.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ' || e.key === 'Spacebar') {
                    e.preventDefault();
                    moveTo(item);
                } else if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                    e.preventDefault();
                    const nextIdx = e.key === 'ArrowRight' ? (idx + 1) % items.length : (idx - 1 + items.length) % items.length;
                    items[nextIdx].focus();
                    moveTo(items[nextIdx]);
                }
            });
        });

        // Initialize indicator under the first active item or the first item
        const initial = container.querySelector('.language.active') || items[0];
        moveTo(initial, false);

        // Recalculate on resize
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => moveTo(container.querySelector('.language.active') || items[0], false), 80);
        });
    });
</script>
<?php get_footer(); ?>