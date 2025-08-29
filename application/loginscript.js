document.addEventListener('DOMContentLoaded', function() {
  const wrapper = document.querySelector('.wrapper');
  const btnPopup = document.querySelector('.btnlogin-popup');
  const iconClose = document.querySelector('.icon-close');

  wrapper.classList.add('active-popup'); // Menampilkan form saat halaman dimuat

  btnPopup.addEventListener('click', () => {
    wrapper.classList.add('active-popup');
  });

  iconClose.addEventListener('click', () => {
    wrapper.classList.remove('active-popup');
  });
});
