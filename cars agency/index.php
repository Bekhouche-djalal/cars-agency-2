<?php 
$conn = mysqli_connect("localhost", "root", "", "akli");
if(!$conn){
    die("error");
}
?> 
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car agency</title>
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">






</head>

<body>

    <!-- header section-->
    <header class="header">

            <div id="menu" class="material-symbols-outlined">menu</div>
            <a href="index.html" class="logo"><span>Car</span> agency</a>
            <nav class="navbar">
                <a href="#hero-section">Home</a>
                <a href="#about">About</a>
                <a href="#cars">Cars</a>
                <a href="#contact">Contact</a>
            </nav>
            <div id="login">
                <button class="login" onclick="window.location.href='page1.php'">Login</button>
                <span class="material-symbols-outlined">account_circle</span>
            </div>
    </header>

    <!--hero-section-->
    <section id="hero-section">
            <video autoplay muted loop class="hero-video">
                <source src="vedio/12698078_2036_1080_24fps.mp4" type="video/mp4">
            </video>
            <div class="hero-content">
                <h1>Find <span class="red-text">your ride</span></h1>
                <p>Discover your perfect vehicle from our exclusive collection of premium cars</p>
            </div>

    </section>

    <section class="section-two">
                    <div class="section-two-content">
                        <h2>Why choose us?</h2>
                        <div class="section-two-cards">
                            <div class="child-card">
                            <span class="material-symbols-outlined">star_shine</span>
                            <h3>Premium Selection</h3>
                            <p>Curated collection of luxury and performance vehicles</p>

                            </div>

                            <div class="child-card">
                            <span class="material-symbols-outlined">star_shine</span>
                            <h3>Premium Selection</h3>
                            <p>Curated collection of luxury and performance vehicles</p>

                            </div>

                            <div class="child-card">
                            <span class="material-symbols-outlined">star_shine</span>
                            <h3>Premium Selection</h3>
                            <p>Curated collection of luxury and performance vehicles</p>

                            </div>
                            

                        </div>
                    </div>
                </div>
    </section>

    <section class="section-three">

        <h2>ready to find your <span>dream car</span></h2>
        <p>Contact us today and let our experts help you find the perfect vehicle</p>
        <button>get in touch</button>

    </section>

    <section class="section-four" id="about">
        <div class="section-four-container">

            <div class="four-one">
                <h2>about <span class="red-text">car agency</span></h2>
                <p>For over two decades, we've been connecting discerning customers with their dream vehicles. Our passion for exceptional automobiles and commitment to outstanding service has made us a trusted name in the luxury car market.</p>
                
            </div>
            <div class="four-two">
                <img src="image/Frame 15.png" alt="about us image">
                
            </div>
            <div class="four-three">
                <h2>our <span class="red-text">mission</span></h2>
                <p>We believe that finding your perfect vehicle should be an exciting and rewarding experience. Our mission is to provide a curated selection of premium automobiles backed by expert guidance and exceptional customer service.</p>
                <p>Every car in our collection is carefully selected and thoroughly inspected to ensure it meets our exacting standards. We're not just selling cars – we're helping you find a vehicle that matches your lifestyle and aspirations.</p>
            </div>
            <div class="four-four">
                <div class="static-card">
                    <h3>500+</h3>
                    <p>cars rented</p>
                </div>
                <div class="static-card">
                    <h3>10+</h3>
                    <p>years of experience</p>
                </div>
                <div class="static-card">
                    <h3>24/7</h3>
                    <p>customer support</p>
                </div>
                <div class="static-card">
                    <h3>100%</h3>
                    <p>customer satisfaction</p>
                </div>
            </div>
        </div>
    </section>


    <section class="section-five">
        <div class="section-five-header">
            <h2>Our <span class="red-text">Values</span></h2>
        </div>
        <div class="section-five-container">
            <div class="five-card">
                <span class="material-symbols-outlined">verified</span>
                <h3>Integrity</h3>
                <p>We operate with honesty and transparency, ensuring our customers can trust us to deliver on our promises.</p>
            </div>

            <div class="five-card">
                <span class="material-symbols-outlined">verified</span>
                <h3>Customer Focus</h3>
                <p>Our customers are at the heart of everything we do. We strive to exceed their expectations and provide an exceptional experience.</p>
            </div>

            <div class="five-card">
                <span class="material-symbols-outlined">verified</span>
                <h3>Excellence</h3>
                <p>We are committed to excellence in every aspect of our business, from our vehicle selection to our customer service.</p>
            </div>
        </div>

    </section>
     
    <section class="section-six" id="cars">
        <h2 style="text-align: center; margin-bottom: 3rem; font-size: 2.5rem; color: white;">Our <span class="red-text">Cars</span></h2>
        <div class="cars-container">
            <?php
             $res = mysqli_query($conn, "SELECT * FROM cars");

             while($car = mysqli_fetch_assoc($res)){
            ?>
            <div class="car-card">
                <img src="image/<?php echo $car['image']; ?>">
                <h3>Car Name:<?php echo $car["name"]; ?></h3>
                <p><strong>Price:</strong> <?php echo $car["price"]; ?> DA/day</p>
                <p><strong>Available:</strong> <?php echo $car["quantite"]; ?></p>
                 <a href="booking.php?id=<?php echo $car['id']; ?>">Book</a>
            </div>
            <?php } ?>
        </div>
    </section>


    <section class="section-seven" id="contact">
        <div class="section-seven-one">
            <h2>Get in Touch</h2>
        </div>

        <div class="section-seven-two">
            <div>
                <h2>Contact <span class="red-text">Information</span></h2>
                <p>Reach out to us through any of the following channels, or use the contact form to send us a message directly.</p>
                <div class="adress">
                    <span class="material-symbols-outlined">location_on</span>
                    <h3>Our Location</h3>
                    <p>alger vieux kouba</p>
                </div>
                <div class="phone">
                    <span class="material-symbols-outlined">call</span>
                    <h3>Phone</h3>
                    <p>+213 21 XX XX XX</p>
                </div>
                <div class="email">
                    <span class="material-symbols-outlined">mail</span>
                    <h3>Email</h3>
                    <p>info@caragency.com</p>
                </div>
            </div>
            <div>
                <h2>Contact <span class="red-text">Form</span></h2>
                <p>Have questions or want to learn more about our services? Fill out the form below, and we'll get back to you as soon as possible.</p>
                <form method="POST" action="">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="tel" name="phone" placeholder="Phone Number" required>
                    <textarea name="message" placeholder="Your Message" required></textarea>
                    <button type="submit">Send Message</button>
                </form>
            
        </div>

    </section>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>About <span class="red-text">Car Agency</span></h3>
                <p>Discover premium vehicles and exceptional service. Your trusted partner in finding the perfect car.</p>
                <div class="social-links">
                    <a href="#" class="social-icon">f</a>
                    <a href="#" class="social-icon">t</a>
                    <a href="#" class="social-icon">in</a>
                    <a href="#" class="social-icon">ig</a>
                </div>
            </div>

            <div class="footer-section">
                <h3>Quick <span class="red-text">Links</span></h3>
                <ul>
                    <li><a href="#hero-section">Home</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#cars">Our Cars</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Our <span class="red-text">Services</span></h3>
                <ul>
                    <li><a href="#">Car Rental</a></li>
                    <li><a href="#">Car Sales</a></li>
                    <li><a href="#">Maintenance</a></li>
                    <li><a href="#">Insurance</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Contact <span class="red-text">Info</span></h3>
                <p>📍 Alger, Vieux Kouba</p>
                <p>📞 +213 21 XX XX XX</p>
                <p>📧 info@caragency.com</p>
                <p>🕐 Open 24/7</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Car Agency. All rights reserved.</p>
            <p>Designed with ❤️ by Our Team</p>
        </div>
    </footer>

    <script src="index.js"></script>

</body>

</html>