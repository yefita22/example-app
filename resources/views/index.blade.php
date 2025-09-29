<?php
$link_video=[
  [
    'image'=> 'sungaiketikasurut.png',
    'description'=> 'www.youtube.com',
    'title'=> 'sungai ketika surut'
  ],
  [
    'image'=> 'airterjun1.png',
    'description'=> 'www.youtube.com',
    'title'=> 'airterjun 1'
  ],
  [
    'image'=> 'video3.png',
    'description'=> 'www.youtube.com',
    'title'=> 'video 3'
  ]
  ];

$data_post=[
  [
    'image'=> 'lorongbatu.png',
    'description'=> 'LORONG BATU'
  ],
  [
    'image'=> 'airterjun1.png',
    'description'=> 'AIR TERJUN 1'
  ],
  [
    'image'=> 'batudinding.png',
    'description'=> 'BATU DINDING'
  ],
  [
    'image'=> 'spotfotodisungai.png',
    'description'=> 'SPOT FOTO DI SUNGAI'
  ],
  [
    'image'=> 'fotodiatasbatu1.png',
    'description'=> 'FOTO DI ATAS BATU 1'
  ],
  [
    'image'=> 'sungaiketikasurut.png',
    'description'=> 'SUNGAI KETIKA SURUT'
  ],
  [
    'image'=> 'fotodiatasbatu2.png',
    'description'=> 'FOTO DIATAS BATU 2'
  ],
  [
    'image'=> 'lorongbatu2.png',
    'description'=> 'LORONG BATU 2'
  ],
  [
    'image'=> 'airterjun2.png',
    'description'=> 'AIR TERJUN 2'
  ]
  ];
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Wisata Air Terjun Gulamo Kampar</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com/css2?family=Sansita+Swashed&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles/style.css">
  <link
  rel="stylesheet"
  type="text/css"
  href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css"
/>
<link
  rel="stylesheet"
  type="text/css"
  href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/fill/style.css"
/>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style>
    .Sansita.Swashed {
      font-family: 'Sansita Swashed', cursive;
    }
  </style>
</head>

<body>
  <nav class="fixed ml-0 mr-0 top-0 z-50 w-full bg-white shadow-md">
    <div class="max-w-5xl mx-auto flex justify-between items-center py-3">
      <div class="flex items-center">
        <img img width="180" height="80" src="img/logogulamokampar.png" alt="logo">
      </div>
      <div>
        <ul class="nav-bar-menu">
          <li><a href="/" class>Beranda</a></li>
          <li><a href="/about">Tentang</a></li>
          <li><a href="/kontak">Kontak</a></li>
          <li><a href="/peta">Peta</a></li>
          <li><a href="/user/login">Login</a></li>
          <li class="ID"><a href="">ID</a></li>
        </ul>
      </div>
    </div>
    </div>
  </nav>

  <section
    class="relative w-full h-screen bg-[url('img/background.png')] bg-cover bg-center flex justify-center items-center">
    <div class="absolute bg-black/50 w-full h-full flex justify-center items-center text-[#fff]">
      <h1 class="text-5xl max-w-5xl text-center md:text-6xl font-bold text-white font-Sansita.Swashed">Selamat Datang di Wisata Air Terjun Gulamo
        Kampar</h1>
    </div>
  </section>

  <section>
    <div class="container-2 space-y-15">
      <h3 class="text-center font-bold text-3xl ">"Wisata Air Terjun Gulamo Kampar"</h3>

      <div class="flex justify-center">
        <img src="img/batudinding.png" alt="" class="rounded-full w-65 h-65">
      </div>
      <p class="text-center">Assalamualaikum Warahmatullahi Wabarakatuh.
        Selamat datang di website Wisata Air Terjun Gulamo Kampar Riau.
        Semoga dengan adanya website ini, informasi terkait destinasi wisata air terjun gulamo kampar dapat ter-eksplore
        lebih luas lagi di kalangan masyarakat Indonesia.
        Selamat datang ke Wisata Air Terjun Gulamo Kampar, terima kasih.
        "Wassalamualaikum Warahmatullahi Wabarakatuh."</p>
      <hr>
    </div>
  </section>

  <section>
    <div class="container-3 space-y-15">
      <h4 class="text-center font-bold text-3xl mb-4">"VIDEO PILIHAN"</h4>
      <p class="text-center mb-6">Menampilkan objek wisata yang dapat dikunjungi destinasi wisata andalan wisata alam.</p>
      <div class="flex justify-between items-center">
        <?php
          for($i = 0; $i < count($linkvideo); $i += 1) { 
        ?>
        <img src="img/<?php
        echo $linkvideo[$i]['image'];
        ?>" alt="" class="w-85 h-75">
        
        <?php 
          }
          ?>
      </div>
      <hr>
    </div>
  </section>

  <section class="w-full py-3 bg-white">
    <div class="max-w-5xl mx-auto px-0 text-center">
        <h2 class="text-center font-bold text-3xl mb-4">OBJEK UNGGULAN</h2>
        <p class="text-center mb-6">Menariknya untuk melihat dan dapat objek wisata menarik di destinasi wisata.</p>

        <!--grid class-->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
          for($i = 0; $i < count($datapost); $i += 1) { 
        ?>
        <!--card 1-->  
        <div class="bg-white-100 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition h-100">
          
          <img src="img/<?php echo $datapost[$i]['image'];?>" alt=""class="w-full h-60 object-cover">
          <div class="p-4">
            <h3 class="text-2xl font-semibold mb-5 py-12"><?php echo $datapost[$i]['description'];?></h3>
        </div>
        </div>

        <?php 
          }
          ?>


    </div>
    </div>
  </section>

  <section class="w-full py-5 bg-black justify-between">
    <div class="max-w-5xl mx-auto px-0 text-center">
      <div class="grid grid-cols-3 gap-6">
          <div class="text-left">
              <div>
                  <span class="text-[#fff] text-bold text-2xl">APA ITU WISATA AIR TERJUN GULAMO KAMPAR?:</span>
              </div>
              <div class="flex items-center mb-3">
                  <div class="h-[1px] w-40 bg-[#fff]"></div>
                  <div class="ml-1 h-px w-10 bg-white"></div>
              </div>
              <p class=" text-base mb-2 text-white">Air Terjun Gulamo merupakan salah satu destinasi wisata
                yang menarik untuk dikunjungi di Riau.
                Bagi penggemar wisata alam, Gulamo menawarkan
                pesona ala Arizona dengan alur sungai yang mengalir di antara dua tebing.
                Tak heran jika tempat ini dijuluki sebagai
                Green Canyon-nya Kabupaten Kampar.</p>
              <img width="180" height="90" src="img/logogulamokampar.png" alt="" class="mb-2">
          </div>

          <div class="text-left">
            <div>
                <span class="text-[#fff] text-bold text-2xl">INFORMASI KONTAK</span>
            </div>
            <div class="flex items-center mb-3">
                <div class="h-[1px] w-40 bg-[#fff]"></div>
                <div class="ml-1 h-px w-10 bg-white"></div>
            </div>
            <ul>
              <li><i class="ph ph-envelope text-red-500"></i><a href="#" class="text-base text-white hover:text-red-500">wisatagulamokampar@gmail.com</a></li>
              <li><i class="ph ph-phone text-red-500"></i><a href="#" class="text-base text-white hover:text-red-500">0853-7535-0782</a></li>
              <li><i class="ph ph-map-pin text-red-500"></i><a href="#" class="text-base text-white hover:text-red-500">Jembatan, Tanjung Alai,
                Kec. XIII Koto Kampar, Kabupaten Kampar,
                Riau 28453</a></li>
          </ul>
        </div>

        <div class="text-left">
          <div>
              <span class="text-[#fff] text-bold text-2xl">INFORMASI SOSMED</span>
          </div>
          <div class="flex items-center mb-3">
              <div class="h-[1px] w-40 bg-[#fff]"></div>
              <div class="ml-1 h-px w-10 bg-white"></div>
          </div>
          <ul>
            <li><i class="ph ph-facebook-logo text-red-500"></i><a href="#" class="text-base text-white hover:text-red-500">Wisata Gulamo Kampar</a></li>
            <li><i class="ph ph-instagram-logo text-red-500"></i><a href="#" class="text-base text-white hover:text-red-500">@wisatagulamokampar</a></li>
            <li><i class="ph ph-youtube-logo text-red-500"></i><a href="#" class="text-base text-white hover:text-red-500">Wisata Gulamo Kampar</a></li>
            <li><i class="ph ph-tiktok-logo text-red-500"></i><a href="#" class="text-base text-white hover:text-red-500">@Gulamo_Kampar</a></li>
        </ul>
      </div>
  </section>
</body>
</html>