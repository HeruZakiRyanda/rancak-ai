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

            <div class="map-image grid gap-4 sm:grid-cols-2" id="wilayahBudaya">
                <article class="rounded-xl border border-stone-200 bg-white p-5" data-region="darek">
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-800">Wilayah inti</span>
                    <h3 class="mt-2 text-xl font-semibold">Darek</h3>
                    <p class="mt-2 text-sm leading-6 text-stone-600">Dikenal dalam ungkapan Luhak Nan Tigo. Pahami sebagai gambaran wilayah budaya, bukan penanda batas yang seragam.</p>
                </article>
                <article class="rounded-xl border border-stone-200 bg-white p-5" data-region="rantau">
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-800">Wilayah persebaran</span>
                    <h3 class="mt-2 text-xl font-semibold">Rantau</h3>
                    <p class="mt-2 text-sm leading-6 text-stone-600">Merujuk pada wilayah di luar kawasan inti tempat masyarakat dan tradisi Minangkabau berkembang dengan ciri setempat.</p>
                </article>
            </div>

            <p class="mt-5 text-sm text-stone-600">Peta geografis dan titik lokasi terverifikasi belum tersedia pada halaman ini.</p>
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