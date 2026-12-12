// Skrip halaman publik. Dimuat sekali; aman di semua halaman dan setelah wire:navigate.
function toggleMenu() {
    document.getElementById('navMenu')?.classList.toggle('active');
}

// Halaman Info: sorot menu Biography / Contact sesuai posisi scroll
function initInfoPage() {
    const scrollContent = document.querySelector('.scroll-content');
    const contact = document.querySelector('#contact');
    const links = document.querySelectorAll('.top-menu a');

    if (!scrollContent || !contact || scrollContent.dataset.ready) return;
    scrollContent.dataset.ready = '1';

    const setActive = (section) => {
        links.forEach((link) => link.classList.toggle('active', link.getAttribute('href') === `#${section}`));
    };

    scrollContent.addEventListener('scroll', () => {
        setActive(scrollContent.scrollTop >= contact.offsetTop - 100 ? 'contact' : 'bio');
    });

    links.forEach((link) => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const target = document.querySelector(link.getAttribute('href'));
            if (!target) return;
            scrollContent.scrollTo({ top: target.offsetTop, behavior: 'smooth' });
            setActive(target.id);
        });
    });
}

document.addEventListener('DOMContentLoaded', initInfoPage);
document.addEventListener('livewire:navigated', initInfoPage);

// Tinggi navbar dipakai CSS (--header-h) supaya judul dan kolom sticky berada tepat di bawahnya
function watchHeader() {
    const header = document.querySelector('.site-header');
    if (!header || header.dataset.ready) return;
    header.dataset.ready = '1';

    const measure = (element, name) => {
        if (!element) return;
        new ResizeObserver(() => {
            document.documentElement.style.setProperty(name, `${element.offsetHeight}px`);
        }).observe(element);
    };

    measure(header, '--header-h');
    measure(document.querySelector('.footer'), '--footer-h');
}

document.addEventListener('DOMContentLoaded', watchHeader);
document.addEventListener('livewire:navigated', watchHeader);

// Daftar souvenir: saat disorot, foto berputar SEKALI ke foto kedua; kembali saat kursor pergi
(() => {
    let timer = null;
    let current = null;

    const stop = () => {
        if (!current) return;
        clearTimeout(timer);
        const img = current.querySelector('img');
        img.classList.remove('flip');
        img.src = JSON.parse(current.dataset.photos)[0];
        current = null;
    };

    document.addEventListener('pointerover', (event) => {
        const box = event.target.closest('.mg-photo');
        if (!box || box === current || event.pointerType !== 'mouse') return;
        stop();

        const second = JSON.parse(box.dataset.photos || '[]')[1];
        if (!second) return;

        current = box;
        new Image().src = second; // muat dulu supaya tidak kedip
        timer = setTimeout(() => {
            const img = box.querySelector('img');
            img.src = second;
            img.classList.add('flip');
        }, 200);
    });

    document.addEventListener('pointerout', (event) => {
        if (current && !current.contains(event.relatedTarget)) stop();
    });
})();
