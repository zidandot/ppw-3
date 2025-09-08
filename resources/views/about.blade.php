@extends('layouts.app')

@section('title', 'About Me')

@section('content')
<utama>
    <div class="nada">
        <h1>{{ $name }}</h1>
        <div class="data">
            <p>{{ $instagram }}</p>
            <p>|</p>
            <p>{{ $telp }}</p>
            <p>|</p>
            <p>{{ $email }}</p>
        </div>
        <div class="about">
            <p>Halo, nama saya Zidan, seorang mahasiswa yang sedang mendalami bidang teknologi dengan fokus utama pada 
                perangkat lunak, pengembangan web, serta ketertarikan pada UI/UX dan kecerdasan buatan. Saya memiliki 
                rasa ingin tahu yang besar terhadap perkembangan dunia digital dan selalu berusaha untuk mengeksplorasi 
                hal-hal baru yang dapat memperluas wawasan serta meningkatkan keterampilan saya, baik melalui pembelajaran 
                mandiri maupun melalui diskusi bersama teman-teman di komunitas kampus. Selain itu, saya aktif mengikuti kegiatan 
                kampus dan komunitas yang bergerak di bidang teknologi, karena bagi saya lingkungan belajar yang positif akan 
                membuat proses pengembangan diri menjadi lebih menyenangkan. Dengan semangat, konsistensi, dan rasa 
                ingin tahu yang tinggi, saya berharap dapat menjadi seorang profesional yang tidak hanya ahli secara teknis, 
                tetapi juga mampu memberikan kontribusi nyata dan solusi bermanfaat bagi banyak orang di masa depan. 
            </p>
        </div>
        <button>
            <p>Next -></p>
        </button>
    </div>
    <div class="poto">
        <img src="poto.png">
    </div>

    <script src="script.js"></script>
</utama>
@endsection