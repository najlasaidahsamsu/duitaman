@forelse ($peringatan as $p)
    <div class="notis {{ $p->kelas }}" style="font-weight:400">
        <div class="pager"><strong>{{ $p->nama }} {{ $p->level === 2 ? 'melewati batas' : 'hampir habis' }}</strong><strong>{{ $p->persen }}%</strong></div>
        <div class="jalur" style="background:#fff;margin:6px 0"><div class="isi" style="width:{{ min(100, $p->persen) }}%;background:{{ $p->level === 2 ? '#B42318' : '#B7791F' }}"></div></div>
        <div>@if ($p->sisa < 0) Lebih @rp(-$p->sisa) dari batas @rp($p->batas) @else Tersisa @rp($p->sisa) dari @rp($p->batas) @endif</div>
        <strong>Saran: {{ $p->saran ?: 'tahan dulu belanja di kategori ini.' }}</strong>
    </div>
@empty
    <div class="redup">Tidak ada kategori yang hampir atau sudah melewati batas.</div>
@endforelse
