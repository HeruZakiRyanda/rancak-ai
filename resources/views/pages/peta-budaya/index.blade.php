@extends('layouts.main')

@section('title', 'Peta Budaya Minangkabau | RANCAK AI')

@section('content')
<section class="peta-page culture-map-page">
    <header class="page-heading culture-map-heading">
        <span class="catalog-title-icon" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
        <div>
            <p class="catalog-eyebrow">MENYUSURI TANAH MINANG</p>
            <h1>Peta Budaya</h1>
            <p>Temukan kekayaan budaya Minangkabau di Sumatera Barat.</p>
        </div>
    </header>

    <div class="peta-container culture-map-layout">
        <aside class="lokasi-card map-feature-card">
            <img src="{{ asset('images/rumah-gadang2.jpg') }}" alt="Rumah Gadang di Sumatera Barat">
            <div class="map-feature-copy">
                <span>WARISAN MINANGKABAU</span>
                <h2>Budaya yang tumbuh bersama alam</h2>
                <p>Kenali ragam wilayah dan tradisi Minangkabau melalui pengantar budaya ini.</p>
                <a href="{{ route('ensiklopedia.index') }}" class="btn-detail">Jelajahi ensiklopedia <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </aside>

        <section class="map-area culture-map-panel" aria-labelledby="peta-wilayah-heading">
            <div class="culture-map-panel-heading">
                <div>
                    <h2 id="peta-wilayah-heading">Wilayah budaya Minangkabau</h2>
                    <p>Jelajahi istilah wilayah Darek dan Rantau.</p>
                </div>
                <div class="map-filter" role="group" aria-label="Filter wilayah budaya">
                    <button type="button" class="active" data-filter="semua" aria-pressed="true">Semua</button>
                    <button type="button" data-filter="darek" aria-pressed="false">Darek</button>
                    <button type="button" data-filter="rantau" aria-pressed="false">Rantau</button>
                </div>
            </div>

            <div class="map-region-board" id="wilayahBudaya">
                <article class="map-region-card" data-region="darek">
                    <span class="map-region-marker" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
                    <div>
                        <span class="map-region-label">WILAYAH INTI</span>
                        <h3>Darek</h3>
                        <p>Dikenal dalam ungkapan Luhak Nan Tigo. Istilah ini menggambarkan wilayah budaya, bukan batas administratif yang seragam.</p>
                    </div>
                </article>
                <article class="map-region-card" data-region="rantau">
                    <span class="map-region-marker" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
                    <div>
                        <span class="map-region-label">WILAYAH PERSEBARAN</span>
                        <h3>Rantau</h3>
                        <p>Wilayah di luar kawasan inti tempat masyarakat dan tradisi Minangkabau berkembang dengan ciri setempat.</p>
                    </div>
                </article>
            </div>

            <p class="map-disclaimer"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Skema pengenalan wilayah, bukan peta geografis atau titik koordinat.</p>
        </section>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('.map-filter button');
    const regions = document.querySelectorAll('[data-region]');

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const filter = this.dataset.filter;

            filterButtons.forEach(function (item) {
                item.classList.remove('active');
                item.setAttribute('aria-pressed', 'false');
            });

            this.classList.add('active');
            this.setAttribute('aria-pressed', 'true');

            regions.forEach(function (region) {
                region.hidden = filter !== 'semua' && region.dataset.region !== filter;
            });
        });
    });
});
</script>
@endsection