/* Tampilan saja (tanpa library). Tidak mengubah data.
   1) Menu samping: di desktop semua grup terbuka; di HP hanya grup halaman aktif.
   2) Tabel lebar (>= 4 kolom) jadi kartu di HP: tiap sel diberi label dari judul kolomnya. */
(function () {
  var lebar = window.matchMedia('(min-width:1000px)');
  function aturGrup() {
    document.querySelectorAll('nav.samping details.grup').forEach(function (d) {
      d.open = lebar.matches || d.classList.contains('on');
    });
  }
  aturGrup();
  if (lebar.addEventListener) lebar.addEventListener('change', aturGrup);

  document.querySelectorAll('main table').forEach(function (t) {
    if (t.closest('.kartu') || t.classList.contains('tetap')) return;
    var baris = t.rows;
    if (!baris.length) return;
    var kepala = baris[0];
    var judul = Array.prototype.filter.call(kepala.cells, function (c) { return c.tagName === 'TH'; });
    if (judul.length < 4 || judul.length !== kepala.cells.length) return;
    var label = [];
    Array.prototype.forEach.call(kepala.cells, function (c) {
      var n = c.colSpan || 1;
      for (var i = 0; i < n; i++) label.push(c.textContent.trim());
    });
    t.classList.add('tabel-hp');
    kepala.classList.add('kepala');
    for (var r = 1; r < baris.length; r++) {
      var kol = 0;
      Array.prototype.forEach.call(baris[r].cells, function (c) {
        if ((c.colSpan || 1) === 1 && label[kol]) c.setAttribute('data-label', label[kol]);
        if (!c.textContent.trim() && !c.querySelector('button,a,input,select,img,form')) c.classList.add('kosong');
        kol += c.colSpan || 1;
      });
    }
  });
})();
