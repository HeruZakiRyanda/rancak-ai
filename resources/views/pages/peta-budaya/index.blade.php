@extends('layouts.main')

@section('title', 'Peta Budaya Minangkabau | RANCAK AI')

@section('content')
<section class="peta-page">
    <header class="page-heading">
        <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>
        <div>
            <h1>Peta Budaya Minangkabau</h1>
            <p>Jelajahi gambaran wilayah budaya Darek dan Rantau.</p>
        </div>
    </header>

    <div class="peta-container">
        <aside class="lokasi-card">
            <img src="{{ asset('images/rumah-gadang2.jpg') }}" alt="Rumah Gadang di Sumatera Barat">
            <h2>Warisan dalam konteks wilayah</h2>
            <p>Budaya Minangkabau berkembang dalam beragam wilayah dan komunitas. Istilah serta batas wilayah adat dapat berbeda menurut sumber dan konteks.</p>
            <a href="{{ route('ensiklopedia.index') }}" class="btn-detail">Jelajahi ensiklopedia</a>
        </aside>

        <section class="map-area" aria-labelledby="peta-wilayah-heading">
            <h2 id="peta-wilayah-heading">Gambaran wilayah budaya</h2>
            <p>Skema berikut memperkenalkan istilah wilayah, bukan peta koordinat atau batas administratif.</p>

            <div class="map-filter" role="group" aria-label="Filter wilayah budaya">
                <button type="button" class="active" data-filter="semua" aria-pressed="true">Semua wilayah</button>
                <button type="button" data-filter="darek" aria-pressed="false">Darek</button>
                <button type="button" data-filter="rantau" aria-pressed="false">Rantau</button>
            </div>

            <div class="peta-layout">
                <div class="peta-svg-wrap">
                    <svg class="peta-svg" viewBox="0 0 620 460" role="img" aria-label="Skema wilayah budaya Minangkabau: Darek dan Rantau">
                        <g class="peta-region peta-region--darek" data-kode="agam" data-jenis="darek" tabindex="0" role="button" aria-label="Luhak Agam" style="--region-color:#8a2f38">
                            <title>Luhak Agam</title>
                            <path d="M50,200 L120,90 L230,40 L210,130 L150,220 Z"/>
                            <text x="148" y="126">Agam</text>
                            <text class="peta-region-sub" x="148" y="143">LUHAK</text>
                        </g>

                        <g class="peta-region peta-region--darek" data-kode="limapuluh-koto" data-jenis="darek" tabindex="0" role="button" aria-label="Luhak Limo Puluah Koto" style="--region-color:#7a2830">
                            <title>Luhak Limo Puluah Koto</title>
                            <path d="M230,40 L360,60 L470,120 L400,210 L290,170 L210,130 Z"/>
                            <text x="328" y="108">Limapuluh</text>
                            <text x="328" y="126">Koto</text>
                            <text class="peta-region-sub" x="328" y="143">LUHAK</text>
                        </g>

                        <g class="peta-region peta-region--darek" data-kode="tanah-datar" data-jenis="darek" tabindex="0" role="button" aria-label="Luhak Tanah Datar" style="--region-color:#9b3a42">
                            <title>Luhak Tanah Datar</title>
                            <path d="M210,130 L290,170 L400,210 L340,290 L250,270 L150,220 Z"/>
                            <text x="272" y="215">Tanah Datar</text>
                            <text class="peta-region-sub" x="272" y="232">LUHAK</text>
                        </g>

                        <g class="peta-region peta-region--rantau" data-kode="pasisia" data-jenis="rantau" tabindex="0" role="button" aria-label="Rantau Pasisia" style="--region-color:#b98550">
                            <title>Rantau Pasisia</title>
                            <path d="M50,200 L150,220 L250,270 L340,290 L420,360 L380,420 L230,380 L110,320 Z"/>
                            <text x="238" y="298">Rantau</text>
                            <text x="238" y="316">Pasisia</text>
                            <text class="peta-region-sub" x="238" y="333">PERSEBARAN</text>
                        </g>

                        <g class="peta-region peta-region--rantau" data-kode="rantau-daratan" data-jenis="rantau" tabindex="0" role="button" aria-label="Rantau Daratan" style="--region-color:#c79a63">
                            <title>Rantau Daratan</title>
                            <path d="M400,210 L470,120 L540,220 L560,330 L500,405 L380,420 L420,360 L340,290 Z"/>
                            <text x="456" y="280">Rantau</text>
                            <text x="456" y="298">Daratan</text>
                            <text class="peta-region-sub" x="456" y="315">PERSEBARAN</text>
                        </g>
                    </svg>

                    <div class="peta-legend" aria-hidden="true">
                        <span><i class="dot-darek"></i> Darek (Luhak Nan Tigo)</span>
                        <span><i class="dot-rantau"></i> Rantau (wilayah persebaran)</span>
                    </div>
                </div>

                @php $wilayahPertama = $wilayah->first(); @endphp
                <aside class="peta-detail" id="petaDetail" aria-live="polite" @if (! $wilayahPertama) hidden @endif>
                    @if ($wilayahPertama)
                        <span class="peta-detail-label" id="petaDetailLabel">{{ $wilayahPertama->label }}</span>
                        <h3 id="petaDetailNama">{{ $wilayahPertama->nama }}</h3>
                        <p id="petaDetailDeskripsi">{{ $wilayahPertama->deskripsi }}</p>
                        <p class="peta-detail-daerah">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            <span id="petaDetailDaerah">{{ $wilayahPertama->daerah }}</span>
                        </p>
                    @endif
                </aside>
            </div>

            <div class="peta-grid" id="wilayahBudaya">
                @forelse ($wilayah as $item)
                    <article class="peta-card {{ $loop->first ? 'is-active' : '' }}" data-kode="{{ $item->slug }}" data-jenis="{{ $item->jenis }}" tabindex="0" role="button" aria-label="Lihat wilayah {{ $item->nama }}">
                        <span class="peta-card-label">{{ $item->label }}</span>
                        <h3>{{ $item->nama }}</h3>
                        <p>{{ $item->deskripsi }}</p>
                        @if ($item->daerah)
                            <div class="peta-card-daerah">
                                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                <span>{{ $item->daerah }}</span>
                            </div>
                        @endif
                    </article>
                @empty
                    <p class="peta-kosong">Belum ada data wilayah budaya yang tersedia.</p>
                @endforelse
            </div>

            <p class="peta-catatan">Skema wilayah ini bersifat gambaran budaya, bukan penanda batas administratif yang resmi.</p>
        </section>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const wilayahData = @json($wilayah->keyBy('slug'));
    const filterButtons = document.querySelectorAll('.map-filter button');
    const cards = document.querySelectorAll('.peta-card');
    const svgRegions = document.querySelectorAll('.peta-region');
    const detailBox = document.getElementById('petaDetail');
    const detailLabel = document.getElementById('petaDetailLabel');
    const detailNama = document.getElementById('petaDetailNama');
    const detailDeskripsi = document.getElementById('petaDetailDeskripsi');
    const detailDaerah = document.getElementById('petaDetailDaerah');

    function pilihWilayah(kode) {
        const data = wilayahData[kode];
        if (!data || !detailBox) return;

        cards.forEach(function (card) {
            card.classList.toggle('is-active', card.dataset.kode === kode);
        });

        svgRegions.forEach(function (region) {
            const active = region.dataset.kode === kode;
            region.classList.toggle('is-active', active);
            region.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        if (detailLabel) detailLabel.textContent = data.label;
        if (detailNama) detailNama.textContent = data.nama;
        if (detailDeskripsi) detailDeskripsi.textContent = data.deskripsi;
        if (detailDaerah) detailDaerah.textContent = data.daerah || '';
        detailBox.hidden = false;
    }

    function terapkanFilter(filter) {
        cards.forEach(function (card) {
            card.hidden = filter !== 'semua' && card.dataset.jenis !== filter;
        });

        svgRegions.forEach(function (region) {
            region.classList.toggle('is-dim', filter !== 'semua' && region.dataset.jenis !== filter);
        });
    }

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            filterButtons.forEach(function (item) {
                item.classList.remove('active');
                item.setAttribute('aria-pressed', 'false');
            });

            this.classList.add('active');
            this.setAttribute('aria-pressed', 'true');
            terapkanFilter(this.dataset.filter);
        });
    });

    function pasangPilihWilayah(element) {
        element.addEventListener('click', function () {
            pilihWilayah(element.dataset.kode);
        });

        element.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                pilihWilayah(element.dataset.kode);
            }
        });
    }

    cards.forEach(pasangPilihWilayah);
    svgRegions.forEach(pasangPilihWilayah);
});
</script>
@endsection
