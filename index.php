
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width,intial-scale=1.0">
        <title>Car Rental Website</title>
        <title>Signup Page</title>
        <!-- Link To CSS -->
         <Link rel="stylesheet" href="sytle.css">
         <style>
    .form-container form {
        align-items: flex-end ;
    }
    .input-box input,
    .form-container form .btn {
        height: 42px ;
        box-sizing: border-box; 
        margin: 0 ;
    }
</style>
        
            <!-- Box Icons -->
             <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    </head>
    <body>
        <!-- Header -->
    <header>
        <a href="#" class="logo"> <img src="images/jeep.png" alt=""></a>
        <ul class="navbar">
            
            <li><a href="#home">Home</a></li>
            <li><a href="#ride">Ride</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#reviews">Reviews</a></li> 
            <li><a href="login.php">Sign In</a></li>
<li><a href="register.php">Sign Up</a></li>
<li><a href="admin/login.php">Admin Login</a></li>
        </ul>
</header>
      <!-- Home -->
       <section class="home" id="home">
        <div class="text">
            <h1><span>Looking</span> to <br>rent a car</h1>
    <p>Find the perfect ride for your journey. With our easy booking system, you can select location, pick your dates, and reserve your car in just a few clicks.</p>
        <div class="app-stores">
        <img src="images/ios.png" alt="">
        <img src="images/512x512.png" alt="">
    </div>
</div>
    <div class="form-container">
    <form action="search_car.php" method="POST">
        <div class="input-box">
            <span>Location</span>
            <input type="search" 
                   name="location" 
                   placeholder="Search Places"
                   required>
        </div>
        <div class="input-box">
            <span>Pick-Up Date</span>

            <input type="date" 
                   name="pickup_date"
                   required>
        </div>
        <div class="input-box">
<span>Return Date</span>
          <input type="date" 
                   name="return_date"
                   required>
        </div>
        <input type="submit" 
               name="search" 
               value="Search Car"
               class="btn">
    </form>
</div>
       </section>
       <!-- Ride -->
        <section class="ride" id="ride">
<div class="heading">
    <span>How Its Work</span>
    <h1>Rent With 3 Easy Steps</h1>
</div>
<div class="ride-container">
    <div class="box">
        <i class="bx bx-map"></i> 
        <h2>Choose A Location</h2>
  <p>Users can select their desired pickup location from multiple branches. The system provides real-time availability based on the selected location.</p>
    </div>
    <div class="box">
        <i class="bx bx-calendar-check"></i> 
        <h2>Pick-Up Date</h2>
  <p>The user selects rent duration by choosing pickup and return dates. The system calculates cost automatically based on time and car type.</p>
    </div>

    <div class="box">
        <i class="bx bx-calendar-star"></i> 
        <h2>Book A Car</h2>
  <p>Users can view car details, pricing, and availability, then proceed to book by filling in required details and confirming the reservation.</p>
    </div>
</div>
        </section>
        <!-- Services -->
         <section class="services" id="services">
            <div class="heading">
    <span>Best Services</span>
    <h1>Explore Out Top Deals <br> From Top Rated Dealers</h1>
</div>
<div class="services-container">
    <div class="box">
        <div class="box-images">
            <img src="images/wagon r.jpeg" alt="">
           </div>
            <h3>Wagon R</h3>
             <h2>₹1400<span>/per day</span></h2> 
             <a href="cars.php" class="btn">Rent Now</a>
</a>
        </div>
        <div class="box">
        <div class="box-images">
            <img src="images/hondaa.jpeg" alt="">
           </div>   
            <h3> Honda City</h3>
             <h2>₹3000 <span>/per day</span></h2>  
             <a href="cars.php" class="btn">Rent Now</a>
</a>          
        </div>
        <div class="box">
        <div class="box-images">
            <img src="images/tata punch.jpeg" alt="">
           </div>
            <h3>Tata Punch</h3>
             <h2>₹2200 <span>/per day</span></h2>  
             <a href="cars.php" class="btn">Rent Now</a>
</a>
        </div>
        <div class="box">
        <div class="box-images">
            <img src="images/toyota.jpeg" alt="">
           </div>
           <h3>Toyota Innova Crysta</h3>
             <h2>₹4500 <span>/per day</span></h2>  
             <a href="cars.php" class="btn">Rent Now</a>
</a>          
        </div>
        <div class="box">
        <div class="box-images">
            <img src="images/jeep.jpeg" alt="">
           </div>
           <h3>Jeep Compass</h3>
             <h2>₹5000<span>/per day</span></h2>  
             <a href="cars.php" class="btn">Rent Now</a>
</a>           
        </div>
        <div class="box">
        <div class="box-images">
            <img src="images/mahindra.jpeg" alt="">
           </div>
           <h3>Mahindra XUV300</h3>
             <h2>₹2500 <span>/per day</span></h2>  
             <a href="cars.php" class="btn">Rent Now</a>
</a>         
        </div>
    </div>
</div>
         </section>
         <!-- About -->
          <section class="about" id="about">
            <div class="heading">
                <span>About Us</span>
                <h1>Best Customer Experince</h1>
            </div>
            <div class="about-container">
                <div class="about-images">
                    <img src="images/about.png" alt="">
                </div>
                <div class="about-text">
                    <span>About</span>
<p>car rent is reinventing rental to unlock independence for all. By removing the hassles and rigidity of the traditional rental experience, we give you the confidence and flexibility to rent on your terms.

With hundreds of thousands of vehicles listed by a vast network of local hosts, you can choose the exact car you want and pick it up where you want. Whether you are looking for a rugged truck for a weekend escape or a smooth EV for a month-long trip, you can skip the counter and find the perfect car for any purpose or preference.

For our community of local hosts, car rent is an engine for individual agency. We empower entrepreneurs to take the wheel of their futures by turning everyday cars into powerful tools for financial independence.</p>
<a href="#" class="btn">Learn More</a>
                </div>
            </div>
          </section>
          <!-- Reviews -->
           <section class="reviews" id="reviews">
            <div class="heading">
                <span>Reviews</span>
                <h1>Whats Our Customer Say</h1>
            </div>
            <div class="reviews-container">
                <div class="box">
                    <div class="rev-images">
                    <img src="images/rev1.jpg" alt="">
                </div>
                <h2>Aman Varma, Delhi</h2>
                <div class="stars">
                    <i class="bx bx-star"></i>
                    <i class="bx bx-star"></i>
                    <i class="bx bx-star"></i>
                   <i class="bx bx-star"></i>
                   <i class="bx bx-star-half"></i>
                </div>
                <p>The booking process was very smooth and quick. The car was clean and well maintained. I had a great experience and will definietly use the service again.</p>
            </div>

            <div class="box">
                <div class="rev-images">
                    <img src="images/rev2.jpg" alt="">
                </div>
                <h2>Rahul Sharma, Pune</h2>
                <div class="stars">
                    <i class="bx bx-star"></i>
                    <i class="bx bx-star"></i>
                    <i class="bx bx-star"></i>
                   <i class="bx bx-star"></i>
                   <i class="bx bx-star-half"></i>
                </div>
                <p>They were very friendly compared to other rental car companies in Europe! They provided us with the latest model car, and contactless returns were also available. I would definitely use them again next time I visit.</p>
            </div>

            <div class="box">
                <div class="rev-images">
                    <img src="images/rev3.jpg" alt="">
                </div>
                <h2>Sneha Patil, Nagpur</h2>
                <div class="stars">
                    <i class="bx bx-star"></i>
                    <i class="bx bx-star"></i>
                    <i class="bx bx-star"></i>
                   <i class="bx bx-star"></i>
                   <i class="bx bx-star-half"></i>
                </div>
 <p>Very easy to book online. The staff was friendly and helpful. The car condition was perfect for long drives. Wide variety of cars to choose from. I got the latest model at a reasonable price. Highly recommended for travelers.</p>
            </div>
           </section>
           <!-- Nws Letter -->
            <section class="newsletter">
                <h2>Subscribe To Newsletter</h2>
                <div class="box">
                    <input type="text" placeholder="Enter your email....">
                    <a href="#" class="btn">Subscribe</a>
                </div>
            </section>
            <footer class="footer">
    <div class="footer-container">
        <div class="footer-box">
            <h3>WHEELix</h3>
            <p>Best car rental service at affordable price.</p>
        </div>
        <div class="footer-box">
            <h3>Contact</h3>
            <p>📞 +91 9876543210</p>
            <p>📧 wheelix@gmail.com</p>
            <p>📍 India</p>
        </div>
    </div>
    <div class="copyright">
        <p>© 2026 WHEELix. All Rights Reserved</p>
    </div>
</footer>
                <div class="social">
                    <a href="#"><i class='bx bxl-facebook'></i></a>
<a href="#"><i class='bx bxl-twitter'></i></a>
<a href="#"><i class='bx bxl-instagram'></i></a>
                </div>
            </div>
<script>
function toggleMenu() {
    var menu = document.getElementById("nav-menu");

    if (menu.style.display === "block") {
        menu.style.display = "none";
    } else {
        menu.style.display = "block";
    }
}
</script>
            

        <!-- Link To JS -->
       <script src="main.js"></script>
        

    </body>
</html>
