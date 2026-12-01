@php
    $tracerUrl = route('alumni.tracer.form', $a->tracer_token);
    $waText = "Halo {$a->nama}, salam hangat dari Rayon Sukasari 1 SMK Wikrama Bogor! Yuk perbarui data Tracer Study & status kariermu melalui link berikut: {$tracerUrl}";
    $waShareUrl = $a->whatsapp_url
        ? $a->whatsapp_url . '?text=' . rawurlencode($waText)
        : 'https://wa.me/?text=' . rawurlencode($waText);
@endphp
<div class="flex items-center justify-end gap-1.5">
    <button type="button"
            onclick="window.copyTracerLink({{ Js::from($tracerUrl) }}, {{ Js::from($a->nama) }})"
            class="inline-flex items-center justify-center rounded-lg border border-indigo-200 bg-white p-1.5 text-[#4C5DF1] shadow-sm transition hover:bg-indigo-50 dark:border-indigo-900/50 dark:bg-slate-800 dark:text-indigo-400"
            title="Salin link Tracer Study mandiri">
        <i data-lucide="link-2" class="size-4"></i>
    </button>

    <a href="{{ $waShareUrl }}" target="_blank" rel="noopener noreferrer"
       class="inline-flex items-center justify-center rounded-lg border border-emerald-200 bg-white p-1.5 text-emerald-600 shadow-sm transition hover:bg-emerald-50 dark:border-emerald-900/50 dark:bg-slate-800 dark:text-emerald-400"
       title="Kirim link Tracer Study via WhatsApp">
        <i data-lucide="message-circle" class="size-4"></i>
    </a>

    <a href="{{ route($panel . '.alumni.edit', $a) }}"
       class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-1.5 text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
       title="Ubah data alumni">
        <i data-lucide="pencil" class="size-4"></i>
    </a>

    <form method="POST" action="{{ route($panel . '.alumni.destroy', $a) }}"
          data-confirm="Hapus data alumni {{ $a->nama }}?" data-confirm-ok="Ya, hapus">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-white p-1.5 text-red-600 shadow-sm transition hover:bg-red-50 dark:border-red-900/50 dark:bg-slate-800 dark:text-red-400 dark:hover:bg-red-950/40"
                title="Hapus alumni">
            <i data-lucide="trash-2" class="size-4"></i>
        </button>
    </form>
</div>
