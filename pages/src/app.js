// menu responsive
let menu_toggle = document.querySelector('.menu_toggle');
let menu = document.querySelector('.menu');
let menu_toggle_span = document.querySelector('.menu_toggle span');

menu_toggle.onclick = function () {
    menu_toggle.classList.toggle('active');
    menu_toggle_span.classList.toggle('active');
    menu.classList.toggle('responsive');
}
// fin