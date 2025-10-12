<!DOCTYPE html>
<html lang="{{ session('lang', 'id') }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Poppins:wght@300;500;700&display=swap"
        rel="stylesheet">
</head>

<body class="{{ session('theme', 'light') }}">

    <div class="leader" id="leader-data">
        <h1 class="heading">
            {{ session('lang', 'id') === 'id' ? 'Tentang Saya' : 'About Me' }}
        </h1>

        <div class="action-buttons no-print">
            <a href="{{ route('about.toggleTheme') }}" class="btn-baloon">
                {{ session('theme', 'light') === 'light' ? '🌙 Dark Mode' : '☀️ Light Mode' }}
            </a>
            <a href="{{ route('about.setLanguage', session('lang', 'id') === 'id' ? 'en' : 'id') }}" class="btn-baloon">
                {{ session('lang', 'id') === 'id' ? 'English' : 'Bahasa' }}
            </a>
            <a href="{{ route('about.download') }}" class="btn-baloon">📄 Download PDF</a>
        </div>

        <div class="d-baloon">
            <ul class="FAQ-lab">
                <li class="FAQ-gap">
                    <div>
                        <label class="label-baloon">
                            <div class="baloon">
                                <div>
                                    <img src="{{ asset('images/EvaldoRaynardi.jpg') }}" alt="Profile" class="profile">
                                </div>

                                <div class="profile-info">
                                    <div class="wrap-lead">
                                        <i class="fa-solid fa-user fa-xl icon-info"
                                            style="color: #024ec7; position: absolute"></i>
                                        <div class="p-baloon">
                                            <p>{{ $profile['name'] }}</p>
                                        </div>
                                    </div>

                                    <div class="wrap-lead">
                                        <i class="fa-solid fa-cake-candles fa-xl icon-info"
                                            style="color: #024ec7; position: absolute"></i>
                                        <div class="p-baloon">
                                            <p>{{ $profile['age'] }}
                                                {{ session('lang', 'id') === 'id' ? 'tahun' : 'years old' }}</p>
                                        </div>
                                    </div>

                                    <div class="wrap-lead">
                                        <i class="fa-solid fa-yin-yang fa-xl icon-info"
                                            style="color: #024ec7; position: absolute"></i>
                                        <div class="p-baloon">
                                            <p>{{ $profile['religion'] }}</p>
                                        </div>
                                    </div>

                                    <div class="wrap-lead">
                                        <i class="fa-solid fa-phone fa-xl icon-info"
                                            style="color: #024ec7; position: absolute"></i>
                                        <div class="p-baloon">
                                            <p>{{ $profile['phone'] }}</p>
                                        </div>
                                    </div>

                                    <div class="wrap-lead">
                                        <i class="fa-solid fa-envelope fa-xl icon-info"
                                            style="color: #024ec7; position: absolute;"></i>
                                        <div class="p-baloon">
                                            <p>{{ $profile['email'] }}</p>
                                        </div>
                                    </div>

                                    <div class="wrap-lead">
                                        <i class="fa-solid fa-graduation-cap fa-xl icon-info"
                                            style="color: #024ec7; position: absolute; left: -2.5px;"></i>
                                        <div class="p-baloon">
                                            <p>{{ $profile['education'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <label for="1" class="label-baloon">
                            <div class="baloon-info">
                                <div class="wrap-lead-info">
                                    <div class="p-baloon-info">
                                        {{ session('lang', 'id') === 'id' ? 'Info Lainnya' : 'More Info' }}</div>
                                </div>
                                <img src="{{ asset('images/up-arrow.png') }}" alt="" class="arrow1">
                            </div>
                        </label>

                        <input type="checkbox" name="faq" id="1">

                        <div class="faq-info">
                            <div class="faq-center">
                                <i class="fa-solid fa-gamepad" style="position: absolute;"></i>
                                <p style="margin-left: 2rem;">
                                    {{ session('lang', 'id') === 'id' ? 'Hobi: ' : 'Hobby: ' }}{{ $profile['hobby'] }}
                                </p>
                            </div>

                            <div class="faq-center">
                                <i class="fa-solid fa-utensils" style="position: absolute;"></i>
                                <p style="margin-left: 2rem;">
                                    {{ session('lang', 'id') === 'id' ? 'Makanan kesukaan: ' : 'Favorite food: ' }}{{ $profile['food'] }}
                                </p>
                            </div>

                            <div class="faq-center">
                                <i class="fa-solid fa-hourglass-half" style="position: absolute;"></i>
                                <p style="margin-left: 2rem;">To be announced</p>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('JS/List.js') }}"></script>
    <script src="https://kit.fontawesome.com/841fe3b1a2.js" crossorigin="anonymous"></script>
</body>

</html>
