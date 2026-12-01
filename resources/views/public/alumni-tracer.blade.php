<x-layouts.public title="Tracer Study Mandiri" :rayon="$rayon" :bkkUrl="$bkkUrl">
    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 space-y-6">
            <a href="{{ route('alumni.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#FF5500] transition">
                <i data-lucide="arrow-left" class="size-3.5"></i>
                <span>Kembali ke Direktori Alumni</span>
            </a>

            <div class="overflow-hidden rounded-[28px] border border-slate-200/90 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="border-b border-slate-100 bg-slate-950 px-6 py-7 text-white sm:px-8 dark:border-slate-800">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold text-[#FF5500]">
                        <i data-lucide="graduation-cap" class="size-3.5"></i>
                        <span>Tracer Study Mandiri · Sukasari 1</span>
                    </span>
                    <h1 class="font-display mt-3 text-2xl sm:text-3xl font-black text-white">
                        Halo, {{ $alumni->nama }}!
                    </h1>
                    <p class="mt-1.5 text-xs sm:text-sm text-slate-300">
                        Lulusan {{ $alumni->angkatan_lulus }} · {{ $alumni->jurusan?->nama ?? 'SMK Wikrama Bogor' }}. Perbarui informasi karier atau studi terbarumu agar adik kelas &amp; pembimbing tetap terhubung.
                    </p>
                </div>

                <div class="p-6 sm:p-8">
                    @if (session('success'))
                        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-xs sm:text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200">
                            <i data-lucide="check-circle-2" class="mt-0.5 size-5 shrink-0 text-emerald-600"></i>
                            <div>
                                <p class="font-bold">{{ session('success') }}</p>
                                <a href="{{ route('alumni.index') }}" class="mt-1 inline-block font-bold underline hover:text-emerald-950">Lihat Direktori Alumni &rarr;</a>
                            </div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-700 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                            <p class="font-bold mb-1">Periksa kembali isian formulir:</p>
                            <ul class="list-disc pl-4 space-y-0.5">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('alumni.tracer.update', $alumni->tracer_token) }}"
                          x-data="{ isMentor: {{ old('is_mentor', $alumni->is_mentor) ? 'true' : 'false' }} }"
                          class="grid gap-5 sm:grid-cols-2">
                        @csrf

                        <div class="sm:col-span-2">
                            <label for="status" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">Status Aktivitas Saat Ini</label>
                            <select id="status" name="status" required
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm font-medium text-slate-900 focus:border-[#FF5500] focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                @foreach ($statuses as $st)
                                    <option value="{{ $st->value }}" @selected(old('status', $alumni->status?->value ?? $alumni->status) === $st->value)>{{ $st->label() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="instansi" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">Nama Perusahaan / Kampus / Usaha</label>
                            <input type="text" id="instansi" name="instansi" value="{{ old('instansi', $alumni->instansi) }}"
                                   placeholder="Misal: PT Teknologi / IPB University"
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#FF5500] focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>

                        <div>
                            <label for="posisi" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">Jabatan / Posisi / Program Studi</label>
                            <input type="text" id="posisi" name="posisi" value="{{ old('posisi', $alumni->posisi) }}"
                                   placeholder="Misal: Web Developer / Teknik Informatika"
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#FF5500] focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>

                        <div>
                            <label for="kota" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">Kota Domisili / Bekerja</label>
                            <input type="text" id="kota" name="kota" value="{{ old('kota', $alumni->kota) }}"
                                   placeholder="Misal: Bogor / Jakarta"
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#FF5500] focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>

                        <div>
                            <label for="kontak" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">Kontak (No. WhatsApp / Email)</label>
                            <input type="text" id="kontak" name="kontak" value="{{ old('kontak', $alumni->kontak) }}"
                                   placeholder="Misal: 0812xxxxxxxx"
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#FF5500] focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="linkedin_url" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">Tautan LinkedIn / Portofolio (Opsional)</label>
                            <input type="text" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $alumni->linkedin_url) }}"
                                   placeholder="https://linkedin.com/in/username"
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#FF5500] focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>

                        <div class="sm:col-span-2 rounded-2xl border border-emerald-200 bg-emerald-50/50 p-4 dark:border-emerald-900/50 dark:bg-emerald-950/20 space-y-3">
                            <label class="flex items-start gap-2.5 cursor-pointer">
                                <input type="checkbox" name="is_mentor" value="1" x-model="isMentor"
                                       class="mt-0.5 size-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <div>
                                    <span class="block text-sm font-bold text-emerald-900 dark:text-emerald-200">Saya bersedia menjadi Alumni Mentor untuk adik kelas Sukasari 1</span>
                                    <span class="block text-xs text-emerald-700/80 dark:text-emerald-400">Adik kelas dapat melihat pengalamanmu terkait magang PKL, dunia kerja, atau kuliah.</span>
                                </div>
                            </label>

                            <div x-show="isMentor" x-cloak>
                                <label for="topik_mentoring" class="mb-1 block text-xs font-bold text-emerald-900 dark:text-emerald-200">Topik / Pengalaman yang Siap Dibagikan</label>
                                <input type="text" id="topik_mentoring" name="topik_mentoring" value="{{ old('topik_mentoring', $alumni->topik_mentoring) }}"
                                       placeholder="Misal: Tips lolos magang & interview Fullstack Developer"
                                       class="w-full rounded-xl border border-emerald-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none dark:border-emerald-800 dark:bg-slate-900 dark:text-white">
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="testimoni" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-200">Testimoni / Pesan untuk Siswa Rayon Sukasari 1</label>
                            <textarea id="testimoni" name="testimoni" rows="3"
                                      placeholder="Bagikan pesan atau kesan selama dibina di Rayon Sukasari 1..."
                                      class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#FF5500] focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('testimoni', $alumni->testimoni) }}</textarea>
                        </div>

                        <div class="sm:col-span-2 flex items-center justify-between pt-2">
                            <span class="text-[11px] text-slate-400">
                                @if ($alumni->tracer_updated_at)
                                    Terakhir diperbarui: {{ $alumni->tracer_updated_at->translatedFormat('d M Y H:i') }}
                                @endif
                            </span>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-full bg-[#FF5500] px-6 py-2.5 text-xs sm:text-sm font-bold text-white shadow-md transition hover:bg-[#E04B00]">
                                <i data-lucide="save" class="size-4"></i>
                                <span>Simpan Pembaruan Data</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
