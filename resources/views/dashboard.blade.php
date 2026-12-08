@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .dx-grid { display: grid; grid-template-columns: minmax(0, 1fr) 290px; gap: 16px; align-items: start; }
    .dx-center > * + * { margin-top: 14px; }
    .dx-side > * + * { margin-top: 14px; }
    .dx-card { background: #fff; border-radius: 16px; padding: 18px; }
    .dx-head { display: flex; justify-content: space-between; align-items: center; }
    .dx-head h3 { margin: 0; font-size: 15px; font-weight: 600; }
    .dx-muted { color: var(--muted); }
    .dx-sel { color: var(--muted); font-size: 13px; }
    .dx-big { font-size: 26px; font-weight: 600; }

    .dx-cards4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
    .dx-stat .lbl { color: #5f5f5a; font-size: 13px; }
    .dx-stat .bot { display: flex; align-items: flex-end; justify-content: space-between; gap: 6px; margin-top: 14px; }
    .dx-stat .num { font-size: 32px; font-weight: 600; line-height: 1; }
    .dx-pill { display: inline-flex; align-items: center; gap: 3px; font-size: 11px; font-weight: 500; border-radius: 6px; padding: 3px 6px; white-space: nowrap; }
    .p-up { background: #eaf8c8; color: #3a5a00; } .p-down { background: #fde4e4; color: #b42318; } .p-warn { background: #fff1cc; color: #8a5a00; }

    .dx-grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .dx-grid3 { display: grid; grid-template-columns: 5fr 7fr; gap: 14px; }
    .dx-donut { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 16px; margin-top: 12px; }
    .dx-donut svg { width: 130px; height: 130px; flex-shrink: 0; }
    .dx-legend { flex: 1 1 210px; min-width: 0; }
    .dx-lg b { flex-shrink: 0; }
    .dx-total { text-align: right; margin-bottom: 8px; }
    .dx-total small { display: block; color: var(--muted); font-size: 12px; }
    .dx-total b { font-size: 26px; font-weight: 600; }
    .dx-lg { display: flex; justify-content: space-between; align-items: center; gap: 6px; padding: 4px 0; font-size: 12.5px; white-space: nowrap; }
    .dx-lg span:first-child { display: flex; align-items: center; gap: 8px; min-width: 0; }
    .dx-lg em { font-style: normal; color: var(--muted); font-size: 12px; }
    .dx-sq { width: 9px; height: 9px; border-radius: 3px; flex-shrink: 0; }

    .dx-chart { position: relative; margin-top: 8px; }
    .dx-chart svg { display: block; width: 100%; height: auto; }
    .dx-tip { position: absolute; transform: translate(-50%, -118%); background: #0a0a0a; color: #fff; border-radius: 9px; padding: 7px 12px;
        font-size: 12px; text-align: center; white-space: nowrap; pointer-events: none; }
    .dx-tip b { display: block; margin-top: 2px; font-size: 14px; font-weight: 600; }

    .dx-bar { height: 7px; border-radius: 99px; background: #eeeeea; overflow: hidden; }
    .dx-bar i { display: block; height: 100%; border-radius: 99px; }
    .dx-dark { background: #0a0a0a; color: #fff; border-radius: 8px; padding: 4px 11px; font-size: 12px; }
    .dx-kond { margin-top: 16px; }
    .dx-kond .t { display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 13px; }
    .dx-perhatian { margin-top: 20px; padding-top: 14px; border-top: 1px solid var(--line); }
    .dx-perhatian .h { margin-bottom: 8px; font-size: 13px; font-weight: 500; }
    .dx-prow { display: flex; justify-content: space-between; align-items: center; padding: 6px 0; font-size: 13px; }

    .dx-jrow { display: flex; align-items: center; gap: 12px; padding: 11px 0; }
    .dx-jrow + .dx-jrow { border-top: 1px solid var(--line); }
    .dx-jicon { width: 42px; height: 42px; flex-shrink: 0; border-radius: 10px; background: #f2f2ef; color: #444; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .dx-jrow .grow { flex: 1; min-width: 0; }
    .dx-jrow .grow b { display: block; font-weight: 500; }
    .dx-jrow .grow small { color: var(--muted); font-size: 12px; }
    .dx-jrow .end { text-align: right; font-size: 12px; }
    .dx-jrow .end b { display: block; margin-bottom: 3px; font-size: 13px; font-weight: 600; }

    .dx-tools { display: flex; align-items: center; gap: 8px; }
    .dx-tools .s { display: flex; align-items: center; gap: 8px; width: 200px; height: 36px; padding: 0 12px; border-radius: 9px; background: #f4f4f1; color: #9a9a94; }
    .dx-tools input { flex: 1; min-width: 0; border: 0; outline: 0; background: transparent; font: inherit; }
    .dx-tools select { height: 36px; padding: 0 10px; border: 1px solid #e7e7e3; border-radius: 9px; background: #fff; font: inherit; color: #555; }
    .dx-table { width: 100%; margin-top: 12px; border-collapse: collapse; }
    .dx-table th { padding: 10px 8px; border-bottom: 1px solid var(--line); text-align: left; font-size: 12px; font-weight: 500; color: var(--muted); }
    .dx-table td { padding: 12px 8px; border-bottom: 1px solid var(--line); font-size: 13.5px; }
    .dx-table tr:last-child td { border-bottom: 0; }
    .dx-tfoot { display: flex; justify-content: space-between; margin-top: 6px; color: var(--muted); font-size: 12.5px; }

    .dx-srow { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 14px 0; }
    .dx-srow + .dx-srow { border-top: 1px solid var(--line); }
    .dx-srow .n { font-size: 26px; font-weight: 600; line-height: 1; }
    .dx-srow small { display: block; margin-top: 5px; color: var(--muted); font-size: 12px; }
    .dx-spark svg { width: 92px; height: 38px; }
    .dx-grp { margin: 14px 0 10px; font-size: 13px; font-weight: 500; }
    .dx-act { display: flex; gap: 10px; margin-bottom: 16px; }
    .dx-act .avatar { width: 34px; height: 34px; font-size: 13px; }
    .dx-act p { margin: 0; font-size: 13px; line-height: 1.4; }
    .dx-act small { color: var(--muted); font-size: 12px; }

        /* kolom tidak boleh melebar karena isinya */
    .dx-center, .dx-side, .dx-card { min-width: 0; }
    .dx-cards4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .dx-grid2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .dx-grid3 { grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); }

    @media (max-width: 1180px) { .dx-grid { grid-template-columns: minmax(0, 1fr); } .dx-side { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; } .dx-side > * + * { margin-top: 0; } }
    @media (max-width: 900px) { .dx-cards4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } .dx-grid2, .dx-grid3, .dx-side { grid-template-columns: minmax(0, 1fr); } }
    @media (max-width: 600px) {
        .dx-card { padding: 14px; }
        .dx-head { flex-wrap: wrap; gap: 10px; }
        .dx-stat .num { font-size: 26px; }
        .dx-stat .bot { flex-wrap: wrap; }
        .dx-donut { flex-direction: column; align-items: stretch; }
        .dx-donut svg { align-self: center; }
        .dx-tools { flex-wrap: wrap; width: 100%; }
        .dx-tools .s { flex: 1 1 100%; width: auto; }
        .dx-tools select { flex: 1 1 0; min-width: 0; }
        .dx-table { min-width: 560px; }
    }
</style>
@endpush

@section('content')
@php
    $persen = fn ($n, $total) => $total ? round($n / $total * 100) : 0;
    $href = fn ($rute) => Route::has($rute) ? route($rute) : '#';

    $kartu = [
        ['Total Mesin', $totalMesin, $jumlahKategori . ' kategori', 'p-up', 'bi-arrow-up-right'],
        ['Mesin Baik', $mesin['baik'], $persen($mesin['baik'], $totalMesin) . '% dari total', 'p-up', 'bi-arrow-up-right'],
        ['Mesin Rusak', $mesin['rusak'], $persen($mesin['rusak'], $totalMesin) . '% dari total', 'p-down', 'bi-arrow-down-right'],
        ['Dalam Perawatan', $mesin['perawatan'], $persen($mesin['perawatan'], $totalMesin) . '% dari total', 'p-warn', 'bi-arrow-up-right'],
    ];

    $kondisi = [['baik', 'Mesin baik', '#c8f169'], ['rusak', 'Mesin rusak', '#ef6a63'], ['perawatan', 'Dalam perawatan', '#f5c451']];
    $statusLaporan = [['dilaporkan', 'Dilaporkan', '#ef6a63'], ['diproses', 'Diproses', '#f5b730'], ['selesai', 'Selesai', '#8cc63f']];
@endphp

<div class="dx-grid">
    {{-- ===== Kolom tengah ===== --}}
    <div class="dx-center">
        <div class="dx-cards4">
            @foreach ($kartu as [$label, $angka, $ket, $kelas, $ikon])
                <div class="dx-card dx-stat">
                    <div class="dx-head"><span class="lbl">{{ $label }}</span><i class="bi bi-three-dots dx-muted"></i></div>
                    <div class="bot">
                        <span class="num">{{ $angka }}</span>
                        <span class="dx-pill {{ $kelas }}"><i class="bi {{ $ikon }}"></i>{{ $ket }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="dx-grid2">
            <div class="dx-card">
                <div class="dx-head"><h3>Mesin per Kategori</h3><span class="dx-sel">Semua <i class="bi bi-chevron-down"></i></span></div>
                <div class="dx-donut">
                    <svg viewBox="0 0 160 160" id="donut"></svg>
                    <div class="dx-legend">
                        <div class="dx-total"><small>Total mesin</small><b>{{ $totalMesin }} unit</b></div>
                        <div id="legend"></div>
                    </div>
                </div>
            </div>

            <div class="dx-card">
                <div class="dx-head"><h3>Biaya Perbaikan</h3><span class="dx-sel">8 Minggu <i class="bi bi-chevron-down"></i></span></div>
                <div style="margin-top: 8px">
                    <span class="dx-big">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</span>
                    <span class="dx-muted" style="font-size: 12px">total biaya</span>
                </div>
                <div class="dx-chart" id="chart"><div class="dx-tip" id="tip"></div></div>
            </div>
        </div>

        <div class="dx-grid3">
            <div class="dx-card">
                <div class="dx-head"><h3>Kondisi Mesin</h3></div>
                <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 14px">
                    <div>
                        <small class="dx-muted" style="display: block; font-size: 12px">Mesin baik</small>
                        <span class="dx-big">{{ $mesin['baik'] }}</span><span class="dx-muted" style="font-size: 16px">/{{ $totalMesin }}</span>
                    </div>
                    <span class="dx-dark">{{ $mesin['rusak'] === 0 ? 'Aman' : 'Perlu perhatian' }}</span>
                </div>

                @foreach ($kondisi as [$kunci, $nama, $warnaBar])
                    <div class="dx-kond">
                        <div class="t"><span>{{ $nama }}</span><span class="dx-muted">{{ $mesin[$kunci] }} mesin</span></div>
                        <div class="dx-bar"><i style="width: {{ $persen($mesin[$kunci], $totalMesin) }}%; background: {{ $warnaBar }}"></i></div>
                    </div>
                @endforeach

                @if ($mesinRusak->isNotEmpty())
                    <div class="dx-perhatian">
                        <div class="h">Perlu perhatian</div>
                        @foreach ($mesinRusak as $m)
                            <div class="dx-prow">
                                <span><b style="font-weight: 600">{{ $m->kode_mesin }}</b> &middot; {{ $m->nama_mesin }}</span>
                                <x-badge :value="$m->kondisi" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="dx-card">
                <div class="dx-head">
                    <h3>Jadwal Perawatan Mendatang</h3>
                    <a href="{{ $href('jadwal-perawatan.index') }}" class="dx-muted text-decoration-none" style="font-size: 13px">Lihat semua ({{ $jadwalAktif }})</a>
                </div>
                <div style="margin-top: 6px">
                    @forelse ($jadwalMendatang as $j)
                        <div class="dx-jrow">
                            <div class="dx-jicon"><i class="bi bi-gear"></i></div>
                            <div class="grow">
                                <b>{{ $j->mesin->nama_mesin }}</b>
                                <small>{{ $j->jenis_perawatan }} &middot; {{ $j->teknisi->nama_teknisi }} &middot; {{ $j->rentang_waktu }}</small>
                            </div>
                            <div class="end">
                                <b>{{ $j->tanggal_perawatan->format('d-m-Y') }}</b>
                                <x-badge :value="$j->status" />
                            </div>
                        </div>
                    @empty
                        <div class="dx-muted text-center py-4">Tidak ada jadwal mendatang.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="dx-card">
            <div class="dx-head">
                <h3>Daftar Mesin</h3>
                <div class="dx-tools">
                    <div class="s"><i class="bi bi-search"></i><input id="q" placeholder="Cari kode atau nama..."></div>
                    <select id="urut">
                        <option value="terbaru">Urutkan: Terbaru</option>
                        <option value="kode">Urutkan: Kode</option>
                        <option value="kondisi">Urutkan: Kondisi</option>
                    </select>
                    <select id="kat"><option value="">Semua kategori</option></select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="dx-table">
                    <thead><tr><th>#</th><th>Kode</th><th>Nama mesin</th><th>Kategori</th><th>Lokasi</th><th>Kondisi</th></tr></thead>
                    <tbody id="tbody"></tbody>
                </table>
            </div>
            <div class="dx-tfoot">
                <span id="info"></span>
                <a href="{{ $href('mesin.index') }}" class="dx-muted text-decoration-none">Lihat semua mesin</a>
            </div>
        </div>
    </div>

    {{-- ===== Kolom kanan ===== --}}
    <aside class="dx-side">
        <div class="dx-card">
            <div class="dx-head"><h3>Status Laporan</h3><i class="bi bi-three-dots dx-muted"></i></div>
            @foreach ($statusLaporan as [$kunci, $nama, $warnaSpark])
                <div class="dx-srow">
                    <div>
                        <div class="n">{{ $laporan[$kunci] }}</div>
                        <small>{{ $nama }} &middot; {{ $persen($laporan[$kunci], $totalLaporan) }}%</small>
                    </div>
                    <span class="dx-spark" data-warna="{{ $warnaSpark }}" data-nilai='@json($spark[$kunci])'></span>
                </div>
            @endforeach
        </div>

        <div class="dx-card">
            <div class="dx-head"><h3>Aktivitas Terbaru</h3><i class="bi bi-three-dots dx-muted"></i></div>
            <div class="dx-grp">Laporan kerusakan</div>
            @forelse ($laporanTerbaru as $l)
                <div class="dx-act">
                    <div class="avatar">{{ strtoupper(substr($l->pelapor->name, 0, 1)) }}</div>
                    <div>
                        <p><b>{{ $l->pelapor->name }}</b> melaporkan kerusakan <b>{{ $l->mesin->kode_mesin }}</b> ({{ $l->tingkat_kerusakan }}).</p>
                        <small>{{ $l->tanggal_kerusakan->format('d-m-Y') }}</small>
                    </div>
                </div>
            @empty
                <div class="dx-muted small">Belum ada laporan.</div>
            @endforelse
        </div>
    </aside>
</div>
@endsection

@push('scripts')
<script>
    const $ = id => document.getElementById(id);
    const hariIni = new Date(@json($hariIni) + 'T00:00:00');
    const geser = d => { const x = new Date(hariIni); x.setDate(x.getDate() + d); return x; };
    const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
    const warna = ['#0a0a0a', '#c8f169', '#a8d83f', '#e2f6a8', '#f1fbd2'];

    const kategoriData = @json($kategoriData);
    const biaya = @json($biayaMingguan);
    const mesinData = @json($mesinTabel);

    /* Kurva halus (Catmull-Rom ke Bezier), dibatasi agar tidak melewati sumbu. */
    function smooth(p, lo, hi) {
        let d = `M${p[0][0]},${p[0][1]}`;
        for (let i = 0; i < p.length - 1; i++) {
            const a = p[i - 1] || p[i], b = p[i], c = p[i + 1], e = p[i + 2] || c, t = 0.17;
            const y1 = Math.min(hi, Math.max(lo, b[1] + (c[1] - a[1]) * t));
            const y2 = Math.min(hi, Math.max(lo, c[1] - (e[1] - b[1]) * t));
            d += ` C${(b[0] + (c[0] - a[0]) * t).toFixed(1)},${y1.toFixed(1)} ${(c[0] - (e[0] - b[0]) * t).toFixed(1)},${y2.toFixed(1)} ${c[0]},${c[1]}`;
        }
        return d;
    }

    /* ---------- Donut: mesin per kategori ---------- */
    (function () {
        const r = 60, C = 2 * Math.PI * r;
        const total = kategoriData.reduce((a, k) => a + k.jumlah, 0) || 1;
        let off = 0;
        let svg = `<g transform="rotate(-90 80 80)"><circle cx="80" cy="80" r="${r}" fill="none" stroke="#f1f1ee" stroke-width="24"/>`;
        kategoriData.forEach((k, i) => {
            const len = k.jumlah / total * C;
            if (k.jumlah > 0) {
                svg += `<circle cx="80" cy="80" r="${r}" fill="none" stroke="${warna[i % warna.length]}" stroke-width="24" stroke-dasharray="${Math.max(len - 2, 0)} ${C - len + 2}" stroke-dashoffset="${-off}"/>`;
            }
            off += len;
        });
        $('donut').innerHTML = svg + '</g>';
        $('legend').innerHTML = kategoriData.map((k, i) =>
            `<div class="dx-lg"><span><i class="dx-sq" style="background:${warna[i % warna.length]}"></i>${k.nama} <em>(${Math.round(k.jumlah / total * 100)}%)</em></span><b>${k.jumlah}</b></div>`
        ).join('');
    })();

    /* ---------- Grafik biaya perbaikan per minggu ---------- */
    (function () {
        const n = biaya.length, W = 540, H = 215, L = 46, R = 12, T = 12, B = 26, pw = W - L - R, ph = H - T - B;
        const maks = Math.max(...biaya, 0);
        const langkah = [50000, 100000, 200000, 250000, 500000, 1000000, 2000000, 5000000].find(s => s * 4 >= maks) || 10000000;
        const ymax = langkah * 4;
        const X = i => L + i * pw / (n - 1), Y = v => T + ph * (1 - v / ymax);
        const label = v => v === 0 ? '0' : (v >= 1000000 ? (v / 1000000).toLocaleString('id-ID') + ' jt' : (v / 1000) + 'rb');
        const tgl = d => d.getDate() + '/' + (d.getMonth() + 1);
        const akhir = i => geser(-(n - 1 - i) * 7);

        const pts = biaya.map((v, i) => [X(i), Y(v)]);
        const garis = smooth(pts, T, T + ph);
        let s = `<svg viewBox="0 0 ${W} ${H}"><defs><linearGradient id="gbiaya" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#c8f169" stop-opacity=".55"/><stop offset="1" stop-color="#c8f169" stop-opacity="0"/></linearGradient></defs>`;
        for (let k = 0; k <= 4; k++) {
            const v = langkah * k;
            s += `<line x1="${L}" x2="${W - R}" y1="${Y(v)}" y2="${Y(v)}" stroke="#eeeeea"/><text x="${L - 8}" y="${Y(v) + 4}" text-anchor="end" font-size="11" fill="#9a9a94">${label(v)}</text>`;
        }
        biaya.forEach((v, i) => s += `<text x="${X(i)}" y="${H - 6}" text-anchor="middle" font-size="11" fill="#9a9a94">${tgl(akhir(i))}</text>`);
        s += `<path d="${garis} L${X(n - 1)},${T + ph} L${X(0)},${T + ph} Z" fill="url(#gbiaya)"/><path d="${garis}" fill="none" stroke="#9bd12a" stroke-width="2.4" stroke-linecap="round"/>`;
        s += `<line id="vl" y1="${T}" y2="${T + ph}" stroke="#9bd12a" stroke-dasharray="3 3"/><circle id="dot" r="5" fill="#fff" stroke="#9bd12a" stroke-width="2.4"/></svg>`;

        const box = $('chart'), tip = $('tip');
        box.insertAdjacentHTML('afterbegin', s);
        const vl = $('vl'), dot = $('dot');

        function tampil(i) {
            vl.setAttribute('x1', X(i)); vl.setAttribute('x2', X(i));
            dot.setAttribute('cx', X(i)); dot.setAttribute('cy', Y(biaya[i]));
            tip.style.left = (X(i) / W * 100) + '%';
            tip.style.top = (Y(biaya[i]) / H * 100) + '%';
            const a = akhir(i), b = geser(-(n - 1 - i) * 7 - 6);
            tip.innerHTML = `${tgl(b)} - ${tgl(a)}<b>${rp(biaya[i])}</b>`;
        }
        box.addEventListener('mousemove', e => {
            const r = box.getBoundingClientRect(), x = (e.clientX - r.left) / r.width * W;
            tampil(Math.max(0, Math.min(n - 1, Math.round((x - L) / (pw / (n - 1))))));
        });
        box.addEventListener('mouseleave', () => tampil(n - 1));
        tampil(n - 1);
    })();

    /* ---------- Mini grafik status laporan ---------- */
    document.querySelectorAll('.dx-spark').forEach((el, idx) => {
        const v = JSON.parse(el.dataset.nilai), c = el.dataset.warna, W = 92, H = 38, mx = Math.max(...v, 1);
        const p = v.map((x, i) => [i * W / (v.length - 1), H - 4 - (H - 10) * x / mx]);
        const d = smooth(p, 0, H);
        el.innerHTML = `<svg viewBox="0 0 ${W} ${H}"><defs><linearGradient id="sp${idx}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="${c}" stop-opacity=".3"/><stop offset="1" stop-color="${c}" stop-opacity="0"/></linearGradient></defs>`
            + `<path d="${d} L${W},${H} L0,${H} Z" fill="url(#sp${idx})"/><path d="${d}" fill="none" stroke="${c}" stroke-width="2" stroke-linecap="round"/></svg>`;
    });

    /* ---------- Tabel mesin: cari, urutkan, filter ---------- */
    const badge = {
        baik: 'bg-success', rusak: 'bg-danger', perawatan: 'bg-warning',
    };
    const kat = $('kat');
    kategoriData.forEach(k => { const o = document.createElement('option'); o.textContent = k.nama; kat.appendChild(o); });

    function tabel() {
        const q = $('q').value.toLowerCase(), k = kat.value, u = $('urut').value;
        const urutan = ['rusak', 'perawatan', 'baik'];
        let d = mesinData.filter(m => (!k || m[2] === k) && (m[0] + ' ' + m[1]).toLowerCase().includes(q));
        if (u === 'terbaru') d = d.slice().reverse();
        if (u === 'kode') d = d.slice().sort((a, b) => a[0].localeCompare(b[0]));
        if (u === 'kondisi') d = d.slice().sort((a, b) => urutan.indexOf(a[4]) - urutan.indexOf(b[4]));

        $('tbody').innerHTML = d.slice(0, 6).map((m, i) =>
            `<tr><td>${i + 1}</td><td><b style="font-weight:600">${m[0]}</b></td><td>${m[1]}</td><td>${m[2]}</td><td>${m[3]}</td>`
            + `<td><span class="badge ${badge[m[4]] || 'bg-secondary'}">${m[4].charAt(0).toUpperCase() + m[4].slice(1)}</span></td></tr>`
        ).join('') || '<tr><td colspan="6" style="text-align:center;color:#9a9a94;padding:28px">Tidak ada mesin yang cocok.</td></tr>';
        $('info').textContent = Math.min(6, d.length) + ' dari ' + d.length + ' mesin';
    }
    ['q', 'kat', 'urut'].forEach(id => $(id).addEventListener('input', tabel));
    tabel();
</script>
@endpush