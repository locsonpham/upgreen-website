// Menu mobile, tìm kiếm, lên đầu trang (bản rút gọn của main.js cho trang con)
const menu = document.getElementById('menu');
document.getElementById('burger').onclick = () => menu.classList.toggle('open');
document.getElementById('searchToggle').onclick = () => document.getElementById('searchBar').classList.toggle('open');
const toTop = document.getElementById('toTop');
addEventListener('scroll', () => toTop.classList.toggle('show', scrollY > 500));
