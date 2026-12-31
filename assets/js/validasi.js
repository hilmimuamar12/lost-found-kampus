const DOMAIN_KAMPUS = ["student.gunadarma.ac.id", "staff.gunadarma.ac.id"];

function tampilError(form, teks) {
  let kotak = form.querySelector(".pesan.error");
  if (!kotak) {
    kotak = document.createElement("div");
    kotak.className = "pesan error";
    form.prepend(kotak);
  }
  kotak.textContent = teks;
}

document.addEventListener("DOMContentLoaded", function () {
  // ---- form daftar ----
  const formDaftar = document.getElementById("form-daftar");
  if (formDaftar) {
    formDaftar.addEventListener("submit", function (e) {
      const email = formDaftar.email.value.trim().toLowerCase();
      const domain = email.split("@").pop();
      if (!DOMAIN_KAMPUS.includes(domain)) {
        e.preventDefault();
        return tampilError(formDaftar, "Gunakan email kampus (@student atau @staff).");
      }
      if (formDaftar.password.value.length < 8) {
        e.preventDefault();
        return tampilError(formDaftar, "Password minimal 8 karakter.");
      }
      if (formDaftar.password.value !== formDaftar.konfirmasi.value) {
        e.preventDefault();
        return tampilError(formDaftar, "Konfirmasi password tidak sama.");
      }
    });
  }

  // ---- form laporan (tambah & edit) ----
  const formLaporan = document.getElementById("form-laporan");
  if (formLaporan) {
    // pratinjau + cek file foto
    const inputFoto = formLaporan.querySelector('input[name="foto"]');
    const pratinjau = document.getElementById("pratinjau");

    if (inputFoto && pratinjau) {
      inputFoto.addEventListener("change", function () {
        const file = inputFoto.files[0];
        if (!file) {
          pratinjau.style.display = "none";
          return;
        }

        const tipeBoleh = ["image/jpeg", "image/png", "image/webp"];
        if (!tipeBoleh.includes(file.type)) {
          inputFoto.value = "";
          pratinjau.style.display = "none";
          return tampilError(formLaporan, "Foto harus berformat JPG, PNG, atau WEBP.");
        }
        if (file.size > 2 * 1024 * 1024) {
          inputFoto.value = "";
          pratinjau.style.display = "none";
          return tampilError(formLaporan, "Ukuran foto maksimal 2 MB.");
        }

        pratinjau.src = URL.createObjectURL(file);
        pratinjau.style.display = "block";
      });
    }

    // cek kolom wajib saat submit
    formLaporan.addEventListener("submit", function (e) {
      const wajib = ["nama_barang", "lokasi", "kontak", "tanggal"];
      for (const nama of wajib) {
        if (formLaporan[nama].value.trim() === "") {
          e.preventDefault();
          return tampilError(formLaporan, "Semua kolom bertanda * wajib diisi.");
        }
      }
      const hariIni = new Date().toISOString().split("T")[0];
      if (formLaporan.tanggal.value > hariIni) {
        e.preventDefault();
        return tampilError(formLaporan, "Tanggal tidak boleh di masa depan.");
      }
    });
  }

  // ---- konfirmasi hapus ----
  document.querySelectorAll(".btn-hapus").forEach(function (tombol) {
    tombol.addEventListener("click", function (e) {
      if (!confirm("Yakin mau menghapus?")) e.preventDefault();
    });
  });
});