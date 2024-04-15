import './bootstrap';

let setVh = () => {
    let vh = window.innerHeight * .01;

    document.documentElement.style.setProperty('--vh', `${vh}px`);
};

window.addEventListener('load', setVh);
window.addEventListener('resize', setVh, { passive: true });
