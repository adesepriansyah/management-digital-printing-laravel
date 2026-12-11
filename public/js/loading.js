// tampilkan loading di tombol waktu diklik, supaya tidak diklik dua kali

function tombolLoading(tombol) {
    tombol.dataset.teksAsli = tombol.innerHTML;
    tombol.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Loading...';
    tombol.classList.add('disabled');
}

// tombol submit di form
document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (e.submitter) {
            tombolLoading(e.submitter);
            // didisable setelah form terkirim, kalau langsung nanti datanya tidak ikut terkirim
            setTimeout(function () { e.submitter.disabled = true; }, 0);
        }
    });
});

// link yang bentuknya tombol, misalnya Tambah Data dan Edit
document.querySelectorAll('a.btn').forEach(function (link) {
    link.addEventListener('click', function () {
        tombolLoading(link);
    });
});

// kalau user tekan tombol back di browser, tombol dikembalikan seperti semula
window.addEventListener('pageshow', function () {
    document.querySelectorAll('[data-teks-asli]').forEach(function (tombol) {
        tombol.innerHTML = tombol.dataset.teksAsli;
        tombol.classList.remove('disabled');
        tombol.disabled = false;
    });
});
