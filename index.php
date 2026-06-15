<?php
include 'connect.php';
session_start();
error_reporting(0);
include "connect.php";
if(!$_SESSION['user'])
{
 echo "";
}
else{

    $user=$_SESSION['user'];
}

?>
<?php
if(isset($_GET['buy']))
{
header('location:login.php');
}

?>
<style>
    .home {
        /* margin-top: 100px; */
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 30px;
    }

    .slider {
        margin-top: 80px;

        width: 100%;
    }

    .hi {
        width: 100%;
        padding: 10px;

        /* background-color: red; */
    }

    * {
        box-sizing: border-box
    }

    /* Slideshow container */
    .slideshow-container {


        position: relative;
        margin: auto;
    }

    /* Hide the images by default */
    .mySlides {
        display: none;
    }

    /* Next & previous buttons */
    .prev,
    .next {
        cursor: pointer;
        position: absolute;
        top: 50%;
        width: auto;
        margin-top: -22px;
        padding: 16px;
        color: white;
        font-weight: bold;
        font-size: 18px;
        transition: 0.6s ease;
        border-radius: 0 3px 3px 0;
        user-select: none;
    }

    /* Position the "next button" to the right */
    .next {
        right: 0;
        border-radius: 3px 0 0 3px;
    }

    /* On hover, add a black background color with a little bit see-through */
    .prev:hover,
    .next:hover {
        background-color: rgba(0, 0, 0, 0.8);
    }

    /* Caption text */
    .text {
        color: #f2f2f2;
        font-size: 15px;
        padding: 8px 12px;
        position: absolute;
        bottom: 8px;
        width: 100%;
        text-align: center;
    }

    /* Number text (1/3 etc) */
    .numbertext {
        color: #f2f2f2;
        font-size: 12px;
        padding: 8px 12px;
        position: absolute;
        top: 0;
    }

    /* The dots/bullets/indicators */
    .dot {
        cursor: pointer;
        height: 15px;
        width: 15px;
        margin: 0 2px;
        background-color: #bbb;
        border-radius: 50%;
        display: inline-block;
        transition: background-color 0.6s ease;
    }

    .active,
    .dot:hover {
        background-color: #717171;
    }

    /* Fading animation */
    .fade {
        animation-name: fade;
        animation-duration: 1.5s;
    }

    @keyframes fade {
        from {
            opacity: .4
        }

        to {
            opacity: 1
        }
    }

    .cm {
        display: flex;
    }



    .card {
        width: 280px;
        height: 450px;
        border-radius: 30px;
        background: #e0e0e0;
        box-shadow: 15px 15px 30px #bebebe,
            -15px -15px 30px #ffffff;
        display: flex;
        align-items: center;
        flex-direction: column;
        justify-content: center;
        gap: 5px;
    }

    .mt {
        margin-top: 20px;
    }

    .hi {
        display: flex;
        align-items: flex-start;
        justify-content: center;
    }

    .home_card {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }

    .sub_home {
        width: 800px;
    }
</style>
<?php
include 'nav.php';
?>
<section class="slider">
    <!-- Slideshow container -->
    <div class="slideshow-container">

        <!-- Full-width images with number and caption text -->
        <div class="mySlides fade">
            <div class="numbertext">1 / 3</div>
            <img src="image/slide1.webp" style="width:100%" height="600px">
            <div class="text" style="color: #000;">OPPO F27 Pro+ 5G</div>
        </div>

        <div class="mySlides fade">
            <div class="numbertext">2 / 3</div>
            <img src="image/slide2.webp" style="width:100%" height="600px">
            <div class="text" style="color: #000;">Google Pixel 8a 5G (8GB RAM, 128GB, Lunaar white)
            </div>
        </div>

        <div class="mySlides fade">
            <div class="numbertext">3 / 3</div>
            <img src="image/slide3.webp" style="width:100%" height="600px">
            <div class="text" style="color: #000;">Redmi Note 14 5G (Titan Black, 8GB RAM 128GB Storage)</div>
        </div>

        <!-- Next and previous buttons -->
        <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
        <a class="next" onclick="plusSlides(1)">&#10095;</a>
    </div>
    <br>

    <!-- The dots/circles -->
    <div style="text-align:center">
        <span class="dot" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
        <span class="dot" onclick="currentSlide(3)"></span>
    </div>
</section>
<script>
    // <script>
    let slideIndex = 0;

function showSlides() {
    let slides = document.getElementsByClassName("mySlides");
    let dots = document.getElementsByClassName("dot");

    for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "none"; // Hide all slides
    }
    for (let i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
    }

    slideIndex++;
    if (slideIndex > slides.length) {
        slideIndex = 1;
    }

    slides[slideIndex - 1].style.display = "block";
    dots[slideIndex - 1].className += " active";
}

// Auto change slide every 3 seconds
setInterval(showSlides, 2000);

// Initial call to show first slide
showSlides();
</script>


<section class="home">
    <div class="hi">
        <div class="sub_home">
            <div style="text-align:center;">
                <p style="font-size: 2rem;font-weight:900;">Coming Soon!!</p>
            </div>
            <div class="home_card mt">

                <?php

                $sql = "SELECT * FROM `product_master` where ctgr='comingsoon' ";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    while ($row = mysqli_fetch_array($result)) {

                ?>
                        <div class="card">
                            <div>
                                <img src="<?php echo "admin/".$row['photo']; ?>" height="200px" width="223px" style="border:2px black solid">
                            </div>
                            <div>
                                <h3><?php echo $row['p_name']; ?></h3>
                            </div>

                            <div>
                                <button class="btn" style="font-size: 1.2rem;color:#000 !important;">Notify Me</button>
                            </div>
                        </div>

                <?php }
                } ?>



            </div>
        </div>
    </div>
    <div class="cm hi">
        <div class="sub_home">
            <div style="text-align:center;">
                <p style="font-size: 2rem;font-weight:900;">Recently Released</p>
            </div>
            <div class="home_card mt">

                <?php

                $sql = "SELECT * FROM `product_master` where ctgr='latest' ";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    while ($row = mysqli_fetch_array($result)) {

                ?>
                        <form action="
            <?php
                        if (!$_SESSION['user']) {
                            echo "index.php";  
                        }
                        else{
                         echo "order_send.php";  
                        }
            ?>
                            " method=" get">
                            <div class="card">
                                <div>
                                    <img src="<?php echo "admin/".$row['photo']; ?>" height="200px" width="223px" style="border:2px black solid">
                                </div>
                                <div>
                                    <h3><?php echo $row['p_name']; ?></h3>
                                </div>
                                <div>
                                    <h3>Price:<?php echo "&#8377;"." ".$row['price']; ?></h3>
                                    <input  class="btn_buy h mt" name="qty" type="number" min="1" max="10" name="qty" value="1" hidden>
                                </div>
                                <div>

                                <input type="text" hidden name="user" value="<?php echo $user; ?>">
                                <input type="text" hidden name="id" value="<?php echo $row['pid']; ?>">
                                    <button class="btn" name="buy" style="font-size: 1.2rem;color:#000 !important;">Buy now</button>
                                </div>
                            </div>
                        </form>
                <?php }
                } ?>



            </div>



        </div>
        <div class="sub_home">
            <div style="text-align:center;">
                <p style="font-size: 2rem;font-weight:900;">Discounts and Offers</p>
            </div>
            <div class="home_card mt">

                <?php

                $sql = "SELECT * FROM `product_master` where ctgr='offer' ";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    while ($row = mysqli_fetch_array($result)) {

                ?>
                        <form action="
            <?php
                        if (!$_SESSION['user']) {
                            echo "index.php";  
                        }
                        else{
                         echo "order_send.php";  
                        }
            ?>
                            " method=" get">
                            <div class="card">
                                <div>
                                    <img src="<?php echo "admin/".$row['photo']; ?>" height="200px" width="223px" style="border:2px black solid">
                                </div>
                                <div>
                                    <h3><?php echo $row['p_name']; ?></h3>
                                </div>
                                <div>
                                    <h3>Price:<?php echo "&#8377;"." ".$row['price']; ?></h3>
                                    <input  class="btn_buy h mt" name="qty" type="number" min="1" max="10" name="qty" value="1" hidden>
                                </div>
                                <div>

                                <input type="text" hidden name="user" value="<?php echo $user; ?>">
                                <input type="text" hidden name="id" value="<?php echo $row['pid']; ?>">
                                    <button class="btn" name="buy" style="font-size: 1.2rem;color:#000 !important;">Buy now</button>
                                </div>
                            </div>
                        </form>

                <?php }
                } ?>





            </div>
        </div>
    </div>

</section>