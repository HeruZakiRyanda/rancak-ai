<div class="slogan-strip" aria-label="Slogan Minangkabau">
    <div class="slogan-track">
        @foreach ([1, 2] as $ulang)
            <div class="slogan-group" @if ($ulang === 2) aria-hidden="true" @endif>
                <span><i class="fa-solid fa-star" aria-hidden="true"></i>Rancak Bana!</span>
                <span><i class="fa-solid fa-star" aria-hidden="true"></i>Onde Mande!</span>
                <span><i class="fa-solid fa-star" aria-hidden="true"></i>Alam Takambang Jadi Guru</span>
                <span><i class="fa-solid fa-star" aria-hidden="true"></i>Adat Basandi Syarak, Syarak Basandi Kitabullah</span>
                <span><i class="fa-solid fa-star" aria-hidden="true"></i>Basamo Mangko Manjadi</span>
            </div>
        @endforeach
    </div>
</div>
