// hamburger

const hamburger = document.querySelector('#hamburger');
const navMenu = document.querySelector('#nav-menu');
hamburger.addEventListener('click', function () {
    hamburger.classList.toggle('hamburger-active');
    navMenu.classList.toggle('hidden')

});

// navbar fixed
window.onscroll = function () {
    const header = document.querySelector('header');
    const fixedNav = header.offsetTop;

    if (window.pageYOffset > fixedNav) {
        header.classList.add('navbar-fixed');
    } else {
        header.classList.remove('navbar-fixed');
    }
}



// Event listener untuk tombol "Detail"
document.querySelectorAll('.detail-career').forEach((detailButton) => {
    detailButton.addEventListener('click', function () {
        const targetModalId = this.getAttribute('target'); // Mendapatkan target modal
        const targetModal = document.querySelector(`.Modal-career[data="${targetModalId}"]`);
        
        if (targetModal) {
            targetModal.classList.remove('hidden'); // Menampilkan modal
        }
    });
});
document.querySelectorAll('.applay').forEach((detailButton) => {
    detailButton.addEventListener('click', function () {
        const targetModalId = this.getAttribute('target'); // Mendapatkan target modal
        const targetModal = document.querySelector(`.applay-cv[data="${targetModalId}"]`);
        
        if (targetModal) {
            targetModal.classList.remove('hidden'); // Menampilkan modal
        }
    });
});

// Event listener untuk tombol "Close"
document.querySelectorAll('.Modal-career .close').forEach((closeButton) => {
    closeButton.addEventListener('click', function () {
        const parentModal = this.closest('.Modal-career'); // Mendapatkan modal terdekat
        if (parentModal) {
            parentModal.classList.add('hidden'); // Menyembunyikan modal
        }
    });
});
document.querySelectorAll('.applay-cv .close').forEach((closeButton) => {
    closeButton.addEventListener('click', function () {
        const parentModal = this.closest('.applay-cv'); // Mendapatkan modal terdekat
        if (parentModal) {
            parentModal.classList.add('hidden'); // Menyembunyikan modal
        }
    });
});

// Menutup modal jika klik di luar konten modal
document.querySelectorAll('.Modal-career').forEach((modal) => {
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.classList.add('hidden'); // Menyembunyikan modal
        }
    });
});
document.querySelectorAll('.applay-cv').forEach((modal) => {
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.classList.add('hidden'); // Menyembunyikan modal
        }
    });
});

function animateCounter(id, start, end, duration) {
    let obj = document.getElementById(id);
    let range = end - start;
    let current = start;
    let increment = end > start ? 1 : -1;
    let stepTime = Math.abs(Math.floor(duration / range));
    let timer = setInterval(() => {
      current += increment;
      obj.textContent = current;
      if (current == end) {
        clearInterval(timer);
      }
    }, stepTime);
}

// Panggil fungsi animasi
animateCounter("counter1", 0, 250, 2000);
animateCounter("counter2", 0, 1000, 2000);
animateCounter("counter3", 0, 300, 2000);
animateCounter("counter4", 0, 100, 2000);
      