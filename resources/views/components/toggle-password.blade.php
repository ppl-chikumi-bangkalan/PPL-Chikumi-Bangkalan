{{--
    TOMBOL MATA UNTUK PASSWORD
    Tombol tampil/sembunyi:  @include('components.toggle-password', ['target' => 'password'])
    (letakkan di dalam div.relative yang sama dengan input-nya; beri input padding kanan pr-12)
--}}
<button type="button" data-toggle-password="{{ $target }}" aria-label="Tampilkan password" aria-pressed="false"
    class="absolute right-3 top-1/2 grid size-8 -translate-y-1/2 place-items-center rounded-lg text-[#A49A92] transition hover:text-[#FF8000] focus-visible:text-[#FF8000] focus-visible:outline-none">
    {{-- mata terbuka: password sedang disembunyikan, klik untuk lihat --}}
    <svg data-ikon="lihat" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6"
        stroke="currentColor" class="size-5">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
    </svg>
    {{-- mata dicoret: password sedang terlihat, klik untuk sembunyikan --}}
    <svg data-ikon="sembunyi" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6"
        stroke="currentColor" class="hidden size-5">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
    </svg>
</button>

@once
    <script>
        document.addEventListener('click', e => {
            const tombol = e.target.closest('[data-toggle-password]');
            if (!tombol) return;

            const input = document.getElementById(tombol.dataset.togglePassword);
            const terlihat = input.type === 'password'; // setelah diklik jadi terlihat

            input.type = terlihat ? 'text' : 'password';
            tombol.setAttribute('aria-pressed', terlihat);
            tombol.setAttribute('aria-label', terlihat ? 'Sembunyikan password' : 'Tampilkan password');
            tombol.querySelector('[data-ikon="lihat"]').classList.toggle('hidden', terlihat);
            tombol.querySelector('[data-ikon="sembunyi"]').classList.toggle('hidden', !terlihat);
        });
    </script>
@endonce