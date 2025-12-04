<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUTO USA DIRECT - BMW X5</title>
    <link rel="stylesheet" href="style-grid.css">
</head>

<body>
    <main>
        <div class="container">

            <div class="header">
                <div class="x">direct from usa</div>
                <div class="block1">
                    <div class="company-name">AUTO USA DIRECT</div>
                    <div class="phone">+38 (067) 123-45-67</div>
                </div>
            </div>

            <div class="content">
                <div class="block2">
                    <ul class="nav-list">
                        <li class="nav-item">
                            <a href="index.html" class="nav-link active">BMW X5</a>
                        </li>
                        <li class="nav-item">
                            <a href="mercedes_page.html" class="nav-link">Mercedes GLE</a>
                        </li>
                        <li class="nav-item">
                            <a href="audi_page.html" class="nav-link">Audi Q7</a>
                        </li>
                        <li class="nav-item">
                            <a href="lexus_page.html" class="nav-link">Lexus RX</a>
                        </li>
                        <li class="nav-item">
                            <a href="porsche_page.html" class="nav-link">Porsche Cayenne</a>
                        </li>
                    </ul>
                </div>

                <div class="right-section">
                    <div class="block3">
                        <div class="usa-flag">🇺🇸</div>
                        <h1 class="car-title">BMW X5 M50d 2019</h1>
                        <div class="car-details">3.0L Diesel • AWD • Premium Package</div>
                        <div class="car-mileage">ПРОБІГ: 45,000 миль</div>
                    </div>
                    <div class="bottom-row">
                        <div class="block4">
                            <style>
                                .my-carousel {
                                    position: relative;
                                    width: 100%;
                                    height: 100%;
                                    min-height: 400px;
                                    overflow: hidden;
                                    background: #f8f9fa;
                                }

                                .my-slide {
                                    position: absolute;
                                    top: 0;
                                    left: 0;
                                    width: 100%;
                                    height: 100%;
                                    opacity: 0;
                                    transition: opacity 1s ease-in-out;
                                    display: flex;
                                    justify-content: center;
                                    align-items: center;
                                }

                                .my-slide.active {
                                    opacity: 1;
                                    z-index: 2;
                                }

                                .my-slide img {
                                    width: 100%;
                                    height: 100%;
                                    object-fit: cover;
                                }

                                .cap {
                                    position: absolute;
                                    bottom: 20px;
                                    background: rgba(0, 0, 0, 0.7);
                                    color: #fff;
                                    padding: 10px 20px;
                                    border-radius: 20px;
                                    font-family: sans-serif;
                                }
                            </style>

                            <div id="carousel-box" class="my-carousel">
                                <div
                                    style="display:flex; justify-content:center; align-items:center; height:100%; color:#777;">
                                    Очікування завантаження...
                                </div>
                            </div>

                            <script>
                                let currentData = [];
                                let idx = 0;

                                setInterval(loadServerData, 3000);

                                async function loadServerData() {
                                    try {
                                        let res = await fetch('backend.php?t=' + Date.now());
                                        let data = await res.json();

                                        if (JSON.stringify(data) !== JSON.stringify(currentData) && data.length > 0) {
                                            currentData = data;
                                            buildHTML();
                                        }
                                    } catch (e) { }
                                }

                                function buildHTML() {
                                    let html = '';
                                    currentData.forEach((item, i) => {
                                        let active = (i === 0) ? 'active' : '';
                                        html += `<div class="my-slide ${active}">
                        <img src="${item.img}">
                        <div class="cap">${item.text}</div>
                     </div>`;
                                    });
                                    document.getElementById('carousel-box').innerHTML = html;
                                    idx = 0;
                                }

                                setInterval(() => {
                                    let els = document.querySelectorAll('.my-slide');
                                    if (els.length > 0) {
                                        els[idx].classList.remove('active');
                                        idx = (idx + 1) % els.length;
                                        els[idx].classList.add('active');
                                    }
                                }, 3000);

                                loadServerData();
                            </script>
                        </div>
                        <div class="block5">
                            <h2 class="description-title">Преміум якість з США</h2>
                            <p class="description-text">
                                Ми імпортуємо автомобілі прямо з американських дилерів. Гарантуємо якість та повну
                                історію обслуговування.
                            </p>
                            <div class="features-list">
                                ✓ Повна історія обслуговування<br>
                                ✓ Професійна доставка<br>
                                ✓ Оформлення документів<br>
                                ✓ Гарантія якості
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer">
                <div class="block6">
                    <div class="price">$45,900</div>
                    <div class="price-note">+ доставка та митне оформлення</div>
                </div>
                <div class="y">your dream car awaits</div>
            </div>

        </div>

    </main>
</body>

</html>