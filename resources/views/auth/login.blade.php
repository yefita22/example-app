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

<div class="flex flex-col justify-between h-screen pt-30">
        <div class="flex justify-center items-center max-w-5xl w-full mx-auto shadow-lg rounded-xl overflow-hidden ">
            <div class="w-1/2 hidden h-100 lg:block">
                <img src="{{ asset('img/batudinding.png') }}" alt="Placeholder Image" class="object-cover h-full">
            </div>
            <!-- Right: Login Form -->
            <div class= "w-full lg:w-1/2">
                <div class="flex flex-col justify-center ">
                    <div class="sm:mx-auto sm:w-full sm:max-w-sm">
                        <h2 class="text-center text-2xl/9 font-bold tracking-tight text-gray-900">Masuk</h2>
                    </div>

                    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
                        <form action="{{ '' }}" method="POST" class="space-y-6">
                            @csrf
                            @method('POST')
                            <div>
                                <label for="email" class="block text-sm/6 font-medium text-gray-900">Email
                                    address</label>
                                <div class="mt-2">
                                    <input id="email" type="email" name="email" required autocomplete="email"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between">
                                    <label for="password" class="block text-sm/6 font-medium text-gray-900">Password</label>
                                    <div class="text-sm">
                                        <a href="#" class="font-semibold text-[#142e50] hover:text-gray-600">Forgot
                                            password?</a>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <input id="password" type="password" name="password" required
                                        autocomplete="current-password"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
                                </div>
                            </div>

                            <div>
                                <button type="submit"
                                    class="flex w-full justify-center rounded-md bg-[#142e50] px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs cursor-pointer hover:scale-101 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Sign
                                    in</button>
                            </div>
                        </form>

                        <p class="mt-5 text-center text-sm/6 text-gray-500">
                            Belum punya akun?
                            <a href="#" class="font-semibold text-[#142e50] hover:text-gray-600">Daftar</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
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
    </div>
    </body>
</html>

