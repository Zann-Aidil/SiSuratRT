document.addEventListener('DOMContentLoaded', () => {
  const petaSyarat = {
    DOM: {
      judul: 'DOM : Surat Keterangan Domisili',
      masaBerlaku: 'Masa berlaku pengantar: 30 hari kalender',
      syarat: [
        'Fotokopi KTP pemohon',
        'Fotokopi Kartu Keluarga',
        'Surat pindah atau bukti sewa rumah bagi warga kontrak',
      ],
    },
    SKU: {
      judul: 'SKU : Surat Keterangan Usaha',
      masaBerlaku: 'Masa berlaku pengantar: 90 hari kalender',
      syarat: [
        'Fotokopi KTP pemilik usaha',
        'Fotokopi Kartu Keluarga',
        'Foto tampak depan tempat usaha di lingkungan RT',
      ],
    },
    KTM: {
      judul: 'KTM : Surat Keterangan Tidak Mampu',
      masaBerlaku: 'Masa berlaku pengantar: 14 hari kalender',
      syarat: [
        'Fotokopi KTP dan Kartu Keluarga',
        'Surat pengantar dari kepala keluarga',
        'Bukti keperluan sekolah atau layanan kesehatan',
      ],
    },
    SKK: {
      judul: 'SKK : Surat Pengantar Kelahiran / Kependudukan',
      masaBerlaku: 'Masa berlaku pengantar: 30 hari kalender',
      syarat: [
        'Surat keterangan lahir dari bidan atau rumah sakit',
        'Fotokopi KTP kedua orang tua',
        'Fotokopi Kartu Keluarga dan buku nikah',
      ],
    },
  };

  const pilihKode = document.getElementById('kode_jenis');
  const wadahPratinjau = document.getElementById('pratinjau-syarat');

  if (pilihKode && wadahPratinjau) {
    const perbaruiPratinjau = () => {
      const data = petaSyarat[pilihKode.value] || petaSyarat.DOM;
      wadahPratinjau.innerHTML = '';

      const pJudul = document.createElement('p');
      pJudul.className = 'kode-layanan-aktif';
      pJudul.textContent = data.judul;

      const pMasa = document.createElement('p');
      pMasa.className = 'masa-berlaku-teks';
      pMasa.textContent = data.masaBerlaku;

      const ul = document.createElement('ul');
      ul.className = 'daftar-syarat';
      data.syarat.forEach((item) => {
        const li = document.createElement('li');
        li.textContent = item;
        ul.appendChild(li);
      });

      wadahPratinjau.appendChild(pJudul);
      wadahPratinjau.appendChild(pMasa);
      wadahPratinjau.appendChild(ul);
    };

    pilihKode.addEventListener('change', perbaruiPratinjau);
    perbaruiPratinjau();
  }

  document.querySelectorAll('[data-konfirmasi-hapus]').forEach((tombol) => {
    tombol.addEventListener('click', (event) => {
      const nomor = tombol.getAttribute('data-konfirmasi-hapus') || 'ini';
      if (!window.confirm(`Hapus permohonan surat ${nomor} dari buku registrasi?`)) {
        event.preventDefault();
      }
    });
  });

  const tombolCetak = document.getElementById('tombol-cetak');
  if (tombolCetak) {
    tombolCetak.addEventListener('click', () => {
      window.print();
    });
  }
});
