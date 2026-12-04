{{--
    MODAL KONFIRMASI (pengganti confirm() bawaan browser)
    Pakai: @include('components.modal-konfirmasi') sebelum </body>, lalu di JS:

        if (!(await konfirmasi({ judul: 'Hapus alamat?', pesan: 'Alamat akan dihapus permanen.' }))) return;

    Opsi: judul, pesan, teksYa (default 'Hapus'), teksBatal (default 'Batal'),
          bahaya (default true = tombol merah; false = tombol oranye).
--}}
<div id="modalKonfirmasi" role="dialog" aria-modal="true" aria-labelledby="modalKonfirmasiJudul"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/40 p-4 font-['Poppins']">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-xl">
        <div id="modalKonfirmasiIkon"
            class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-[#FDECEC] text-[#E03131]">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                stroke="currentColor" class="h-7 w-7">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v3.75m0 3.75h.008v.008H12v-.008Zm9-3.758a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
        </div>

        <h2 id="modalKonfirmasiJudul" class="mt-4 text-lg font-bold text-[#1E1B18]">Yakin?</h2>
        <p id="modalKonfirmasiPesan" class="mt-1.5 text-sm text-[#6B645D]"></p>

        <div class="mt-6 grid grid-cols-2 gap-3">
            <button type="button" id="modalKonfirmasiBatal"
                class="rounded-xl border border-[#EDE6DF] bg-white py-3 text-sm font-semibold text-[#1E1B18] transition hover:bg-[#F7F3EF]">
                Batal
            </button>
            <button type="button" id="modalKonfirmasiYa"
                class="rounded-xl py-3 text-sm font-semibold text-white transition">
                Hapus
            </button>
        </div>
    </div>
</div>

<script>
    (() => {
        const modal = document.getElementById('modalKonfirmasi');
        const ikon = document.getElementById('modalKonfirmasiIkon');
        const judul = document.getElementById('modalKonfirmasiJudul');
        const pesan = document.getElementById('modalKonfirmasiPesan');
        const btnYa = document.getElementById('modalKonfirmasiYa');
        const btnBatal = document.getElementById('modalKonfirmasiBatal');
        let selesai = null;

        const WARNA_BAHAYA = ['bg-[#E03131]', 'hover:bg-[#C92A2A]'];
        const WARNA_BIASA = ['bg-[#FF8000]', 'hover:bg-[#D96C00]'];

        function tutup(hasil) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (selesai) selesai(hasil);
            selesai = null;
        }

        window.konfirmasi = function (opsi = {}) {
            const bahaya = opsi.bahaya !== false;

            judul.textContent = opsi.judul || 'Yakin?';
            pesan.textContent = opsi.pesan || '';
            btnYa.textContent = opsi.teksYa || 'Hapus';
            btnBatal.textContent = opsi.teksBatal || 'Batal';

            btnYa.classList.remove(...WARNA_BAHAYA, ...WARNA_BIASA);
            btnYa.classList.add(...(bahaya ? WARNA_BAHAYA : WARNA_BIASA));
            ikon.classList.toggle('bg-[#FDECEC]', bahaya);
            ikon.classList.toggle('text-[#E03131]', bahaya);
            ikon.classList.toggle('bg-[#FFF3E6]', !bahaya);
            ikon.classList.toggle('text-[#FF8000]', !bahaya);

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            btnBatal.focus();

            return new Promise(resolve => { selesai = resolve; });
        };

        btnYa.addEventListener('click', () => tutup(true));
        btnBatal.addEventListener('click', () => tutup(false));
        // Klik area gelap di luar kotak atau tekan Esc = batal
        modal.addEventListener('click', e => { if (e.target === modal) tutup(false); });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup(false);
        });
    })();
</script>