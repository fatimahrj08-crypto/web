<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Veloura Coffee</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    scroll-behavior: smooth;
}

body{
    background: linear-gradient(to bottom, #fff8f2, #fbe9dc);
    color: #2d2d2d;
    overflow-x: hidden;
}

/* HEADER */

header{
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 22px 80px;
    position: fixed;
    top: 0;
    z-index: 1000;

    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

.logo{
    font-size: 32px;
    font-weight: 700;
    color: white;
    letter-spacing: 1px;
}

nav a{
    text-decoration: none;
    color: white;
    margin-left: 30px;
    font-size: 16px;
    font-weight: 500;
    transition: 0.3s;
    position: relative;
}

nav a::after{
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    background: #ffd29d;
    left: 0;
    bottom: -5px;
    transition: 0.3s;
}

nav a:hover::after{
    width: 100%;
}

nav a:hover{
    color: #ffe0bd;
}

/* HERO */

.hero{
    height: 100vh;

    background:
    linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
    url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1400');

    background-size: cover;
    background-position: center;

    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;

    padding: 20px;
}

.hero-content{
    color: white;
    max-width: 850px;
}

.hero-content h1{
    font-size: 85px;
    line-height: 1.1;
    margin-bottom: 25px;
    text-shadow: 0 5px 20px rgba(0,0,0,0.3);
}

.hero-content p{
    font-size: 20px;
    margin-bottom: 40px;
    line-height: 1.8;
}

/* BUTTON */

.btn{
    display: inline-block;
    padding: 15px 40px;
    background: linear-gradient(to right, #ffb36b, #ff8c42);
    color: white;
    text-decoration: none;
    border-radius: 50px;
    transition: 0.4s;
    border: none;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;

    box-shadow: 0 10px 25px rgba(255,140,66,0.3);
}

.btn:hover{
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 15px 35px rgba(255,140,66,0.4);
}

/* SECTION TITLE */

.section-title{
    text-align: center;
    padding-top: 120px;
    margin-bottom: 60px;
}

.section-title h1{
    font-size: 50px;
    color: #5b3b2b;
    position: relative;
    display: inline-block;
}

.section-title h1::after{
    content: "";
    width: 60%;
    height: 4px;
    background: linear-gradient(to right, #ffb36b, #ff8c42);
    position: absolute;
    left: 20%;
    bottom: -10px;
    border-radius: 10px;
}

/* CARDS */

.cards{
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px,1fr));
    gap: 35px;
    padding: 0 90px 100px;
}

.card{
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(10px);

    border-radius: 30px;
    overflow: hidden;

    box-shadow: 0 10px 30px rgba(0,0,0,0.08);

    transition: 0.4s;
}

.card:hover{
    transform: translateY(-12px);
}

.card img{
    width: 100%;
    height: 260px;
    object-fit: cover;
}

.card h3{
    padding: 25px 25px 10px;
    font-size: 26px;
    color: #5b3b2b;
}

.card p{
    padding: 0 25px 30px;
    font-size: 17px;
    color: #666;
}

/* FAVORITE & ABOUT */

.favorite,
.about{
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 70px;

    padding: 100px 90px;
    flex-wrap: wrap;
}

.favorite-text,
.about-text{
    flex: 1;
}

.favorite-text h1,
.about-text h1,
.detail h1,
.contact h1{
    font-size: 55px;
    color: #5b3b2b;
    margin-bottom: 25px;
}

.favorite-text p,
.about-text p,
.detail p{
    font-size: 18px;
    line-height: 1.9;
    margin-bottom: 30px;
    color: #555;
}

.favorite-image,
.about-image{
    flex: 1;
}

.favorite-image img,
.about-image img{
    width: 100%;
    border-radius: 35px;

    box-shadow: 0 10px 35px rgba(0,0,0,0.12);

    transition: 0.4s;
}

.favorite-image img:hover,
.about-image img:hover{
    transform: scale(1.03);
}

.gallery{
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
    gap: 25px;

    padding: 0 90px 100px;
}

.gallery img{
    width: 100%;
    height: 300px;
    object-fit: cover;

    border-radius: 30px;

    transition: 0.4s;
}

.gallery img:hover{
    transform: scale(1.04);
}

.detail{
    text-align: center;
    padding: 120px 90px;
}

.contact{
    padding: 120px 20px;
    text-align: center;
}

form{
    max-width: 700px;
    margin: auto;

    display: flex;
    flex-direction: column;
    gap: 25px;
}

form input,
form textarea{
    padding: 20px;

    border: none;
    border-radius: 20px;

    background: rgba(255,255,255,0.8);

    box-shadow: 0 8px 25px rgba(0,0,0,0.08);

    font-size: 16px;
}

textarea{
    height: 170px;
    resize: none;
}

footer{
    background: linear-gradient(to right, #4b2e2e, #6f4e37);

    color: white;
    text-align: center;

    padding: 30px;
}

</style>
</head>

<body>

<?php

$menu = [
    ["Espresso", "Rp 18.000", "https://images.unsplash.com/photo-1517701604599-bb29b565090c?q=80&w=800"],
    ["Latte", "Rp 28.000", "https://images.unsplash.com/photo-1497636577773-f1231844b336?q=80&w=800"],
    ["Cappuccino", "Rp 25.000", "https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=800"]
];

?>

<header>

    <div class="logo">☕ Veloura Coffee</div>

    <nav>
        <a href="#home">Home</a>
        <a href="#menu">Menu</a>
        <a href="#favorite">Favorite</a>
        <a href="#gallery">Gallery</a>
        <a href="#detail">Detail</a>
        <a href="#promo">Promo</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
    </nav>

</header>

<section class="hero" id="home">

    <div class="hero-content">

        <h1>Feel The Real Taste of Coffee</h1>

        <p>
            Nikmati kopi premium dengan suasana aesthetic,
            nyaman, dan modern.
        </p>

        <a href="#menu" class="btn">Explore Menu</a>

    </div>

</section>

<section class="section-title" id="menu">
    <h1>Our Menu</h1>
</section>

<section class="cards">

<?php foreach($menu as $item){ ?>

    <div class="card">

        <img src="<?php echo $item[2]; ?>">

        <h3><?php echo $item[0]; ?></h3>

        <p><?php echo $item[1]; ?></p>

    </div>

<?php } ?>

</section>

<section class="favorite" id="favorite">

    <div class="favorite-text">

        <h1>Customer Favorite</h1>

        <p>
            Signature Caramel Latte menjadi minuman favorit
            pelanggan karena rasa creamy dan aroma kopi yang khas.
        </p>

        <a href="#detail" class="btn">See Detail</a>

    </div>

    <div class="favorite-image">

        <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?q=80&w=800">

    </div>

</section>

<section class="section-title" id="gallery">
    <h1>Coffee Gallery</h1>
</section>

<section class="gallery">

    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=800">

    <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=800">

    <img src="https://images.unsplash.com/photo-1517701604599-bb29b565090c?q=80&w=800">

    <img src="https://images.unsplash.com/photo-1497636577773-f1231844b336?q=80&w=800">

</section>

<section class="detail" id="detail">

    <h1>Caramel Latte</h1>

    <p>
        Perpaduan espresso premium, susu creamy,
        dan caramel manis yang memberikan rasa lembut
        dan elegan.
    </p>

    <h3>Harga : Rp 32.000</h3>

</section>

<section class="contact" id="contact">

    <h1>Contact Us</h1>

    <form method="POST">

        <input type="text" name="nama" placeholder="Your Name">

        <input type="email" name="email" placeholder="Your Email">

        <textarea name="pesan" placeholder="Your Message"></textarea>

        <button type="submit" class="btn">
            Send Message
        </button>

    </form>

</section>

<footer>

    <p>
        © <?php echo date("Y"); ?> Veloura Coffee
    </p>

</footer>

</body>
</html>