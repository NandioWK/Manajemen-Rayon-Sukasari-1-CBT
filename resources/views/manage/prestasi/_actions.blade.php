<div class="flex items-center justify-end gap-1.5">
    @if ($prestasi->sertifikat_url)
        <a href="{{ $prestasi->sertifikat_url }}" target="_blank"
           class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-1.5 text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
           title="Lihat sertifikat">
            <i data-lucide="file-text" class="size-4"></i>
        </a>
    @endif

    @if ($prestasi->status_verifikasi->value === 'pending')
        <button type="button"
                data-url="{{ route($panel . '.prestasi.verify', $prestasi) }}"
                data-judul="{{ $prestasi->judul }}"
                data-siswa="{{ $prestasi->user?->name ?? 'Siswa' }}"
                data-poin="{{ $prestasi->defaultPoinApresiasi() }}"
                @click="verifyUrl = $el.dataset.url; verifyJudul = $el.dataset.judul; verifySiswa = $el.dataset.siswa; verifyPoin = Number($el.dataset.poin); beriPoin = true; $dispatch('open-modal', 'verify-prestasi')"
                class="inline-flex items-center justify-center rounded-lg border border-emerald-200 bg-white p-1.5 text-emerald-600 shadow-sm transition hover:bg-emerald-50 dark:border-emerald-900/50 dark:bg-slate-800 dark:text-emerald-400 dark:hover:bg-emerald-950/40"
                title="Verifikasi &amp; beri poin apresiasi">
            <i data-lucide="check" class="size-4"></i>
        </button>
    @endif

    <a href="{{ route($panel . '.prestasi.edit', $prestasi) }}"
       class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-1.5 text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
       title="Ubah prestasi">
        <i data-lucide="pencil" class="size-4"></i>
    </a>

    <form method="POST" action="{{ route($panel . '.prestasi.destroy', $prestasi) }}"
          data-confirm="Hapus prestasi {{ $prestasi->judul }}?" data-confirm-ok="Ya, hapus">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-white p-1.5 text-red-600 shadow-sm transition hover:bg-red-50 dark:border-red-900/50 dark:bg-slate-800 dark:text-red-400 dark:hover:bg-red-950/40"
                title="Hapus prestasi">
            <i data-lucide="trash-2" class="size-4"></i>
        </button>
    </form>
</div>
