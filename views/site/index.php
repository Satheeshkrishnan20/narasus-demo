<?php
use yii\helpers\Html;
?>

<div class="category-section ">
    <div class="container-lg">


        <div class=" p-4  row justify-content-center gap-4">
            <?= Html::a('Coffee', ['site/Coffee'], ['class' => 'btn col']) ?>
            <?= Html::a("Tea", ['site/Coffee'], ['class' => 'btn col']) ?>
            <?= Html::a("Food", ['site/Coffee'], ['class' => 'btn col']) ?>
            <?= Html::a('Rudram', ['site/Coffee'], ['class' => 'btn col']) ?>
        </div>
    </div>
</div>


<div class="home-product-section mt-5">
    <div class="title text-center">
        <h1>Best Seller</h1>
    </div>
    <div class="home-product-category d-flex justify-content-center gap-5">
        <button class="btn">Coffee Products</button>
        <button class="btn">Food Products</button>
        <button class="btn">Tea Products</button>
    </div>


    <div class="curosele-container">
        <div class="container-lg product-curosele mt-5 px-3 px-lg-0 ">
                    <div class="owl-carousel owl-theme">
        <!-- <div class="item"></div>
        <div class="item"><h4>2</h4></div>
        <div class="item"><h4>3</h4></div>
        <div class="item"><h4>4</h4></div>
        <div class="item"><h4>5</h4></div>
        <div class="item"><h4>6</h4></div>
        <div class="item"><h4>7</h4></div>
        <div class="item"><h4>8</h4></div>
        <div class="item"><h4>9</h4></div>
        <div class="item"><h4>10</h4></div>
        <div class="item"><h4>11</h4></div>
        <div class="item"><h4>12</h4></div> -->
        <div class="  ">
            <div class="product-card">
                <div class="best-seller-top">
                    <p>Best Seller</p>
                </div>
                <div class="product-img">
                    <?= Html::img('@web/web/images/product/product-image.png', ['class' => 'w-100']) ?>
                </div>
                <div class="product-details-container bg-white">

                    <div class="product-content">
                        <div class="px-3">
                        <div class="container-1 d-flex justify-content-between pt-2">
                            <div><h2>Udhayam</h2></div>
                            <div><i class="fa-regular fa-heart fa-1xl wishlist-icon"></i></div>
                        </div>
                        <div class='mb-3 container-1-category'><p>Filter Coffee</p></div>
                        <div class="container-2 d-flex justify-content-between ">
                            <div class="d-flex align-items-center">
                                <h3 class="me-2">₹ 300</h3>
                                <p class="mrp ">M.R.P ₹399</p>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-less-than"></i>
                                <p class="mx-2">50 g</p>
                                <i class="fa-solid fa-greater-than"></i>
                            </div>
                        </div>
                        </div>
                        <div class="add-to-cart-btn">
                            <button class='add-to-cart-btn-1 w-100 btn-custom py-2'>Add to Cart <span>₹ 300</span></button>
                        </div>
                    </div>
                    <div class="product-cart">
                        <div class="px-3 py-3">
                        <div class="d-flex justify-content-between mb-2">
                            <div class='add-to-cart-btn-back' >
                                <i class="fa-solid fa-less-than"></i>
                            </div>
                            <div>
                                <a href="">See Full Details</a>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <label><input type="radio"> One Time Purchase</label>
                            <label><input type="radio"> Subscribe and Save</label>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-less-than"></i>
                                <p class="mx-2">50 g</p>
                                <i class="fa-solid fa-greater-than"></i>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-minus"></i>
                                <p class="mx-2">1</p>
                                <i class="fa-solid fa-plus"></i>
                            </div>
                        </div>
                        </div>
                        <div class="final-button">
                            <button class='add-to-cart-btn-2 btn-custom w-100 py-2'>Add to Cart <span>₹ 300</span></button>
                        </div>
                    </div>
                </div>
                </div>
        </div>
        <div class="  ">
            <div class="product-card">
                <div class="best-seller-top">
                    <p>Best Seller</p>
                </div>
                <div class="product-img">
                    <?= Html::img('@web/web/images/product/product-image.png', ['class' => 'w-100']) ?>
                </div>
                <div class="product-details-container bg-white">

                    <div class="product-content">
                        <div class="px-3">
                        <div class="container-1 d-flex justify-content-between pt-2">
                            <div><h2>Udhayam</h2></div>
                            <div><i class="fa-regular fa-heart fa-1xl wishlist-icon"></i></div>
                        </div>
                        <div class='mb-3 container-1-category'><p>Filter Coffee</p></div>
                        <div class="container-2 d-flex justify-content-between ">
                            <div class="d-flex align-items-center">
                                <h3 class="me-2">₹ 300</h3>
                                <p class="mrp ">M.R.P ₹399</p>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-less-than"></i>
                                <p class="mx-2">50 g</p>
                                <i class="fa-solid fa-greater-than"></i>
                            </div>
                        </div>
                        </div>
                        <div class="add-to-cart-btn">
                            <button class='add-to-cart-btn-1 w-100 btn-custom py-2'>Add to Cart <span>₹ 300</span></button>
                        </div>
                    </div>
                    <div class="product-cart">
                        <div class="px-3 py-2">
                        <div class="d-flex justify-content-between mb-2">
                            <div class='add-to-cart-btn-back' >
                                <i class="fa-solid fa-less-than"></i>
                            </div>
                            <div>
                                <a href="">See Full Details</a>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <label><input type="radio"> One Time Purchase</label>
                            <label><input type="radio"> Subscribe and Save</label>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-less-than"></i>
                                <p class="mx-2">50 g</p>
                                <i class="fa-solid fa-greater-than"></i>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-minus"></i>
                                <p class="mx-2">1</p>
                                <i class="fa-solid fa-plus"></i>
                            </div>
                        </div>
                        </div>
                        <div class="final-button">
                            <button class='add-to-cart-btn-2 btn-custom w-100 py-2'>Add to Cart <span>₹ 300</span></button>
                        </div>
                    </div>
                </div>
                </div>
        </div>
        <div class="  ">
            <div class="product-card">
                <div class="best-seller-top">
                    <p>Best Seller</p>
                </div>
                <div class="product-img">
                    <?= Html::img('@web/web/images/product/product-image.png', ['class' => 'w-100']) ?>
                </div>
                <div class="product-details-container bg-white">

                    <div class="product-content">
                        <div class="px-3">
                        <div class="container-1 d-flex justify-content-between pt-2">
                            <div><h2>Udhayam</h2></div>
                            <div><i class="fa-regular fa-heart fa-1xl wishlist-icon"></i></div>
                        </div>
                        <div class='mb-3 container-1-category'><p>Filter Coffee</p></div>
                        <div class="container-2 d-flex justify-content-between ">
                            <div class="d-flex align-items-center">
                                <h3 class="me-2">₹ 300</h3>
                                <p class="mrp ">M.R.P ₹399</p>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-less-than"></i>
                                <p class="mx-2">50 g</p>
                                <i class="fa-solid fa-greater-than"></i>
                            </div>
                        </div>
                        </div>
                        <div class="add-to-cart-btn">
                            <button class='add-to-cart-btn-1 w-100 btn-custom py-2'>Add to Cart <span>₹ 300</span></button>
                        </div>
                    </div>
                    <div class="product-cart">
                        <div class="px-3 py-2">
                        <div class="d-flex justify-content-between mb-2">
                            <div class='add-to-cart-btn-back' >
                                <i class="fa-solid fa-less-than"></i>
                            </div>
                            <div>
                                <a href="">See Full Details</a>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <label><input type="radio"> One Time Purchase</label>
                            <label><input type="radio"> Subscribe and Save</label>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-less-than"></i>
                                <p class="mx-2">50 g</p>
                                <i class="fa-solid fa-greater-than"></i>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-minus"></i>
                                <p class="mx-2">1</p>
                                <i class="fa-solid fa-plus"></i>
                            </div>
                        </div>
                        </div>
                        <div class="final-button">
                            <button class='add-to-cart-btn-2 btn-custom w-100 py-2'>Add to Cart <span>₹ 300</span></button>
                        </div>
                    </div>
                </div>
                </div>
        </div>
        </div>

           
        </div>
    </div>

    <div class="container-lg">
        <div class="subscription-banner mt-5 position-relative">
            <?= Html::img('@web/web/images/banner/subscription.png', ['class' => 'w-100']) ?>
            <div class="d-flex flex-wrap banner-buttons position-absolute">
                <?= Html::a('Try Subscription', '', ['class' => 'btn btn-primary me-3']) ?>
                <?= Html::a('Learn More', '', ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">

        <h1 class="shop-by-category-title">Shop by category</h1>
    </div>
    <div class="shop-by-category container-lg mt-5 d-flex gap-5 flex-wrap justify-content-center">
        <div class="category-card d-flex">
            <div class="category-card-name">
                <h1>coffee <br> Product</h1>
            </div>
            <div class="category-card-img">
                <?= Html::img('@web/web/images/category/coffee.png', ['class' => 'w-100']) ?>
            </div>
        </div>
        <div class="category-card d-flex">
            <div class="category-card-name">
                <h1>Tea <br> Product</h1>
            </div>
            <div class="category-card-img">
                <?= Html::img('@web/web/images/category/tea.png', ['class' => 'w-100']) ?>
            </div>
        </div>
        <div class="category-card d-flex">
            <div class="category-card-name">
                <h1>Food <br> Product</h1>
            </div>
            <div class="category-card-img">
                <?= Html::img('@web/web/images/category/food.png', ['class' => 'w-100']) ?>
            </div>
        </div>
        <div class="category-card d-flex">
            <div class="category-card-name">
                <h1>Rudhram <br> Product</h1>
            </div>
            <div class="category-card-img">
                <?= Html::img('@web/web/images/category/rudhram.png', ['class' => 'w-100']) ?>
            </div>
        </div>
    </div>

    <div class="container-lg">
        <div class="first-order-banner row mt-5">
            <div class='col'>
                <?= Html::img('@web/web/images/banner/subscription-2.png', ['class' => 'w-100']) ?>
            </div>
        </div>
    </div>

    <!-- Perfecr Gift -->
    <div class="container-lg">
        <div class="perfect-gift mt-5">


            <div class="text-center mb-5 perfect-gift-titile">
                <h1>Perfect gift For All</h1>
            </div>

            
   <div class="container-lg mt-5">
    <div class="row g-4">

       
        <!-- Card 1 -->
        <div class="col-12 col-md-6 col-lg-4 ">
            <div class="product-card">
                <div class="best-seller-top">
                    <p>Best Seller</p>
                </div>
                <div class="product-img">
                    <?= Html::img('@web/web/images/product/product-image.png', ['class' => 'w-100']) ?>
                </div>
                <div class="product-details-container bg-white">

                    <div class="product-content">
                        <div class="px-3">
                        <div class="container-1 d-flex justify-content-between pt-2">
                            <div><h2>Udhayam</h2></div>
                            <div><i class="fa-regular fa-heart fa-1xl wishlist-icon"></i></div>
                        </div>
                        <div class='mb-3 container-1-category'><p>Filter Coffee</p></div>
                        <div class="container-2 d-flex justify-content-between ">
                            <div class="d-flex align-items-center">
                                <h3 class="me-2">₹ 300</h3>
                                <p class="mrp ">M.R.P ₹399</p>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-less-than"></i>
                                <p class="mx-2">50 g</p>
                                <i class="fa-solid fa-greater-than"></i>
                            </div>
                        </div>
                        </div>
                        <div class="add-to-cart-btn">
                            <button class='add-to-cart-btn-1 w-100 btn-custom py-2'>Add to Cart <span>₹ 300</span></button>
                        </div>
                    </div>
                    <div class="product-cart">
                        <div class="px-3 py-2">
                        <div class="d-flex justify-content-between mb-2">
                            <div class='add-to-cart-btn-back' >
                                <i class="fa-solid fa-less-than"></i>
                            </div>
                            <div>
                                <a href="">See Full Details</a>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <label><input type="radio"> One Time Purchase</label>
                            <label><input type="radio"> Subscribe and Save</label>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-less-than"></i>
                                <p class="mx-2">50 g</p>
                                <i class="fa-solid fa-greater-than"></i>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-minus"></i>
                                <p class="mx-2">1</p>
                                <i class="fa-solid fa-plus"></i>
                            </div>
                        </div>
                        </div>
                        <div class="final-button">
                            <button class='add-to-cart-btn-2 btn-custom w-100 py-2'>Add to Cart <span>₹ 300</span></button>
                        </div>
                    </div>
                </div>
                </div>
        </div>
        <!-- card 1 end -->
        <!-- Card 1 -->
        <div class="col-12 col-md-6 col-lg-4 ">
            <div class="product-card">
                <div class="best-seller-top">
                    <p>Best Seller</p>
                </div>
                <div class="product-img">
                    <?= Html::img('@web/web/images/product/product-image.png', ['class' => 'w-100']) ?>
                </div>
                <div class="product-details-container bg-white">

                    <div class="product-content">
                        <div class="px-3">
                        <div class="container-1 d-flex justify-content-between pt-2">
                            <div><h2>Udhayam</h2></div>
                            <div><i class="fa-regular fa-heart fa-1xl wishlist-icon"></i></div>
                        </div>
                        <div class='mb-3 container-1-category'><p>Filter Coffee</p></div>
                        <div class="container-2 d-flex justify-content-between ">
                            <div class="d-flex align-items-center">
                                <h3 class="me-2">₹ 300</h3>
                                <p class="mrp ">M.R.P ₹399</p>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-less-than"></i>
                                <p class="mx-2">50 g</p>
                                <i class="fa-solid fa-greater-than"></i>
                            </div>
                        </div>
                        </div>
                        <div class="add-to-cart-btn">
                            <button class='add-to-cart-btn-1 w-100 btn-custom py-2'>Add to Cart <span>₹ 300</span></button>
                        </div>
                    </div>
                    <div class="product-cart">
                        <div class="px-3 py-2">
                        <div class="d-flex justify-content-between mb-2">
                            <div class='add-to-cart-btn-back' >
                                <i class="fa-solid fa-less-than"></i>
                            </div>
                            <div>
                                <a href="">See Full Details</a>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <label><input type="radio"> One Time Purchase</label>
                            <label><input type="radio"> Subscribe and Save</label>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-less-than"></i>
                                <p class="mx-2">50 g</p>
                                <i class="fa-solid fa-greater-than"></i>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-minus"></i>
                                <p class="mx-2">1</p>
                                <i class="fa-solid fa-plus"></i>
                            </div>
                        </div>
                        </div>
                        <div class="final-button">
                            <button class='add-to-cart-btn-2 btn-custom w-100 py-2'>Add to Cart <span>₹ 300</span></button>
                        </div>
                    </div>
                </div>
                </div>
        </div>
        <!-- card 1 end -->
        <!-- Card 1 -->
        <div class="col-12 col-md-6 col-lg-4 ">
            <div class="product-card">
                <div class="best-seller-top">
                    <p>Best Seller</p>
                </div>
                <div class="product-img">
                    <?= Html::img('@web/web/images/product/product-image.png', ['class' => 'w-100']) ?>
                </div>
                <div class="product-details-container bg-white">

                    <div class="product-content">
                        <div class="px-3">
                        <div class="container-1 d-flex justify-content-between pt-2">
                            <div><h2>Udhayam</h2></div>
                            <div><i class="fa-regular fa-heart fa-1xl wishlist-icon"></i></div>
                        </div>
                        <div class='mb-3 container-1-category'><p>Filter Coffee</p></div>
                        <div class="container-2 d-flex justify-content-between ">
                            <div class="d-flex align-items-center">
                                <h3 class="me-2">₹ 300</h3>
                                <p class="mrp ">M.R.P ₹399</p>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-less-than"></i>
                                <p class="mx-2">50 g</p>
                                <i class="fa-solid fa-greater-than"></i>
                            </div>
                        </div>
                        </div>
                        <div class="add-to-cart-btn">
                            <button class='add-to-cart-btn-1 w-100 btn-custom py-2'>Add to Cart <span>₹ 300</span></button>
                        </div>
                    </div>
                    <div class="product-cart">
                        <div class="px-3 py-2">
                        <div class="d-flex justify-content-between mb-2">
                            <div class='add-to-cart-btn-back' >
                                <i class="fa-solid fa-less-than"></i>
                            </div>
                            <div>
                                <a href="">See Full Details</a>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <label><input type="radio"> One Time Purchase</label>
                            <label><input type="radio"> Subscribe and Save</label>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-less-than"></i>
                                <p class="mx-2">50 g</p>
                                <i class="fa-solid fa-greater-than"></i>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-minus"></i>
                                <p class="mx-2">1</p>
                                <i class="fa-solid fa-plus"></i>
                            </div>
                        </div>
                        </div>
                        <div class="final-button">
                            <button class='add-to-cart-btn-2 btn-custom w-100 py-2'>Add to Cart <span>₹ 300</span></button>
                        </div>
                    </div>
                </div>
                </div>
        </div>
        <!-- card 1 end -->

   

    </div>
</div>

        <!-- Repeat same block for other products -->
       

    </div>
</div>


    <div class="container-lg">
        <div class="bottom-banner mt-5 row justify-content-center">

            <div class="app-download-banner col-12 col-md-12 col-lg-6">
                <div>
                    <?= Html::img('@web/web/images/banner/app-banner.png', ['class' => 'w-100']) ?>
                </div>
                <div class='app-download-banner-btn '>
                    <a href="" class="btn btn-dark mb-2">
                        <?= Html::img('@web/web/images/banner/googleplay.png', ['class' => 'w-100']) ?>
                    </a> <br>
                    <a href="" class="btn btn-dark">
                        <?= Html::img('@web/web/images/banner/apple.png', ['class' => 'w-100']) ?>
                    </a>
                </div>
            </div>

            <div class="bottom-gift-card col-12 col-md-12 col-lg-6">
                <div>
                    <?= Html::img('@web/web/images/banner/bottom-gift-banner.png', ['class' => 'w-100']) ?>
                </div>
            </div>

        </div>
    </div>
<!-- valuable partner -->
    <div class="partner text-center my-5">
        <h1>Valuable Partner</h1>
    </div>

    <div class="valuable-partner-container">
        
<div class="container-lg">
    <div class="d-flex flex-nowrap justify-content-evenly align-items-center">
        <div class="p-2">
            <?= Html::img('@web/web/images/partner/partner1.png', ['class' => 'img-fluid']) ?>
        </div>
        <div class="p-2">
            <?= Html::img('@web/web/images/partner/partner2.png', ['class' => 'img-fluid']) ?>
        </div>
        <div class="p-2">
            <?= Html::img('@web/web/images/partner/partner3.png', ['class' => 'img-fluid']) ?>
        </div>
        <div class="p-2">
            <?= Html::img('@web/web/images/partner/partner4.png', ['class' => 'img-fluid']) ?>
        </div>
        <div class="p-2">
            <?= Html::img('@web/web/images/partner/partner5.png', ['class' => 'img-fluid']) ?>
        </div>
    </div>
</div>
 
    </div>


<script>
 $(document).ready(function(){
    $(".product-cart").hide();

    $(".add-to-cart-btn").on("click", function(){
        let card = $(this).closest(".product-card");
        card.find(".product-content").slideUp(300);   // smooth hide
        card.find(".product-cart").slideDown(300);    // smooth show
    });

    $('.add-to-cart-btn-back').on('click',function(){
        let card = $(this).closest(".product-card");
        card.find(".product-cart").slideUp(300);
        card.find(".product-content").slideDown(300);
    });

    // owl curosele

    $('.owl-carousel').owlCarousel({
    loop:true,
    margin:10,
    nav:true,
    responsive:{
        0:{
            items:1,
             
        },
        600:{
            items:2,
            
        },
        1000:{
            items:3,
            
        }
    }
})


});

</script>




  















