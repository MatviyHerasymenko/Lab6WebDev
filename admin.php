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
                            <div id="admin-container"
                                style="padding: 20px; text-align: center; font-family: sans-serif;">
                                <h3 style="color: #333; margin-bottom: 20px;">Додавання фото авто</h3>

                                <input type="text" id="inpImg" placeholder="URL картинки"
                                    style="width: 90%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px;">

                                <input type="text" id="inpCap" placeholder="Підпис"
                                    style="width: 90%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px;">

                                <button onclick="addSlide()"
                                    style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">+
                                    Додати в список</button>

                                <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

                                <h4 style="text-align: left; color: #555;">Список до збереження:</h4>
                                <ul id="previewList" style="text-align: left; padding-left: 20px; color: #333;"></ul>

                                <button onclick="saveData()"
                                    style="background: #28a745; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-top: 10px; width: 100%;">ЗБЕРЕГТИ
                                    НА СЕРВЕР</button>
                            </div>

                            <script>
                                let slides = [];

                                function addSlide() {
                                    let url = document.getElementById('inpImg').value;
                                    let txt = document.getElementById('inpCap').value;
                                    if (url) {
                                        slides.push({ img: url, text: txt });
                                        render();
                                        document.getElementById('inpImg').value = '';
                                        document.getElementById('inpCap').value = '';
                                    } else {
                                        alert('Введіть посилання на картинку!');
                                    }
                                }

                                function render() {
                                    document.getElementById('previewList').innerHTML = slides.map((s, i) =>
                                        `<li><b>${i + 1}:</b> ${s.text}</li>`
                                    ).join('');
                                }

                                async function saveData() {
                                    await fetch('backend.php', {
                                        method: 'POST',
                                        body: JSON.stringify(slides)
                                    });
                                    alert('Дані збережено!');
                                }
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