<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

<title>Home</title>

<!-- Fav Icon -->
<link rel="icon" href="media/logos/7xtrade-logo-1.png" type="image/x-icon">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;0,1000;1,300;1,400;1,500;1,600;1,700;1,800;1,900;1,1000&amp;display=swap" rel="stylesheet">

<!-- Stylesheets -->
<link href="assets/css/font-awesome-all.css" rel="stylesheet">
<link href="assets/css/flaticon.css" rel="stylesheet">
<link href="assets/css/owl.css" rel="stylesheet">
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/jquery.fancybox.min.css" rel="stylesheet">
<link href="assets/css/animate.css" rel="stylesheet">
<link href="assets/css/nice-select.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<link href="assets/css/custom.css" rel="stylesheet">

</head>


<!-- page wrapper -->
<body class="overflow-x-hidden">

    <div class="boxed_wrapper">


        <!-- preloader -->
        <div class="loader-wrap">
            <div class="preloader">
                <div id="handle-preloader" class="handle-preloader">
                        <div class="loader-logo" style="width: 30px; position: absolute;">
                            <img src="media/logos/7xtrade-logo-1.png" width="100%">
                        </div>
                    <div class="animation-preloader">
                        <div class="loader"></div>
                    </div>  
                </div>
            </div>
        </div>
        <!-- preloader end -->




        <!-- main header -->
            <?php include 'include/header.php';?>
        <!-- End Mobile Menu -->


        <!-- banner-section -->
        <section class="banner-section">
            <div class="video-background-container">

                <video autoplay muted loop playsinline class="video-background">
                    <source src="media/videos/index-banner-bg.mp4" type="video/mp4">
                </video>

                <div class="content py-lg-5 py-md-5 py-0 bg-gradiant-BW">
                    <div class="container py-lg-5 py-md-5 pt-0 pb-4">
                        <div class="col-lg-7 py-4">
                            <h1 class="text-white banner-heading" style="font-weight: 600;">Welcome To <span class="text-theme-color">7xTrade</span></h1>
                            <p class="text-white banner-para mt-3 mb-4">Step into the world of trading with 7xTrade, where opportunities are available 24/7.</p>
                            <form class="">
                                <input type="email" class="home-banner-input-custom me-lg-2 me-md-2 me-1" placeholder="Enter Your Email" required>
                                <a href="register.php"><button class="theme-btn btn-one home-banner-button-custom fw-normal text-uppercase">Sign Up Now</button></a>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!-- banner-section end -->
        <section class="news-section py-4">
          <div class="slider-wrapper">
            <!-- Navigation buttons -->
            <div class="swiper-button-prev custom-nav"></div>

            <!-- Swiper container inside Bootstrap container -->
            <div class="container">
              <div class="swiper news-swiper">
                <div class="swiper-wrapper swiper-wrapper-news">
                  <div class="swiper-slide news-swiper-slide slide-1">
                    <a href="#">
                      <div class="content-box card-equal-height p-3">
                        <div class="row">
                            <div class="col-lg-7 col-md-7 d-block d-lg-none d-md-none">
                                <img src="media/images/home/news-img-1.webp" width="100%">
                            </div>
                            <div class="col-lg-5 col-md-5 order-lg-1 order-md-1">
                                <p class="news-tag mt-2 mt-lg-0 mt-md-0">News</p>
                                <h6 class="fs-15 mt-2 heading">Latest on Trump's Tariffs</h6>
                                <p class="mt-1 mb-4 d-block d-lg-none d-md-none fs-14">Get the latest updates on Trump’s tariff announcements and their impact on markets.</p>
                            </div>
                        </div>
                      </div>
                    </a>
                  </div>
                  <div class="swiper-slide news-swiper-slide">
                    <a href="#">
                      <div class="content-box card-equal-height p-3">
                        <div class="row">
                            <div class="col-lg-7 col-md-7 order-lg-2 order-md-2">
                                <img src="media/images/home/news-img-2.webp" width="100%">
                            </div>
                            <div class="col-lg-5 col-md-5 order-lg-1 order-md-1">
                                <p class="news-tag mt-2 mt-lg-0 mt-md-0">Promotion</p>
                                <h6 class="fs-15 mt-2">Deposit Bonus</h6>
                                <p class="mt-1 mb-4 d-block d-lg-none d-md-none fs-14">Boost your trades – Double your deposit with our 50% bonus offered for new deposits!</p>
                            </div>
                        </div>
                      </div>
                    </a>
                  </div>
                  <div class="swiper-slide news-swiper-slide">
                    <a href="#">
                      <div class="content-box card-equal-height p-3">
                        <div class="row">
                            <div class="col-lg-7 col-md-7 order-lg-2 order-md-2">
                                <img src="media/images/home/news-img-3.webp" width="100%">
                            </div>
                            <div class="col-lg-5 col-md-5 order-lg-1 order-md-1">
                                <p class="news-tag mt-2 mt-lg-0 mt-md-0">Promotion</p>
                                <h6 class="fs-15 mt-2">7xTrade Rewards</h6>
                                <p class="mt-1 mb-4 d-block d-lg-none d-md-none fs-14">Earn V-Points as you trade and redeem them for exciting rewards of your choice.</p>
                            </div>
                        </div>
                      </div>
                    </a>
                  </div>


                  <div class="swiper-slide news-swiper-slide slide-1">
                    <a href="#">
                      <div class="content-box card-equal-height p-3">
                        <div class="row">
                            <div class="col-lg-7 col-md-7 d-block d-lg-none d-md-none">
                                <img src="media/images/home/news-img-1.webp" width="100%">
                            </div>
                            <div class="col-lg-5 col-md-5 order-lg-1 order-md-1">
                                <p class="news-tag mt-2 mt-lg-0 mt-md-0">News</p>
                                <h6 class="fs-15 mt-2 heading">Latest on Trump's Tariffs</h6>
                                <p class="mt-1 mb-4 d-block d-lg-none d-md-none fs-14">Get the latest updates on Trump’s tariff announcements and their impact on markets.</p>
                            </div>
                        </div>
                      </div>
                    </a>
                  </div>
                  <div class="swiper-slide news-swiper-slide">
                    <a href="#">
                      <div class="content-box card-equal-height p-3">
                        <div class="row">
                            <div class="col-lg-7 col-md-7 order-lg-2 order-md-2">
                                <img src="media/images/home/news-img-2.webp" width="100%">
                            </div>
                            <div class="col-lg-5 col-md-5 order-lg-1 order-md-1">
                                <p class="news-tag mt-2 mt-lg-0 mt-md-0">Promotion</p>
                                <h6 class="fs-15 mt-2">Deposit Bonus</h6>
                                <p class="mt-1 mb-4 d-block d-lg-none d-md-none fs-14">Boost your trades – Double your deposit with our 50% bonus offered for new deposits!</p>
                            </div>
                        </div>
                      </div>
                    </a>
                  </div> 
                  <div class="swiper-slide news-swiper-slide">
                    <a href="#">
                      <div class="content-box card-equal-height p-3">
                        <div class="row">
                            <div class="col-lg-7 col-md-7 order-lg-2 order-md-2">
                                <img src="media/images/home/news-img-3.webp" width="100%">
                            </div>
                            <div class="col-lg-5 col-md-5 order-lg-1 order-md-1">
                                <p class="news-tag mt-2 mt-lg-0 mt-md-0">Promotion</p>
                                <h6 class="fs-15 mt-2">7xTrade Rewards</h6>
                                <p class="mt-1 mb-4 d-block d-lg-none d-md-none fs-14">Earn V-Points as you trade and redeem them for exciting rewards of your choice.</p>
                            </div>
                        </div>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-button-next custom-nav"></div>
          </div>
        </section>

        <section id="blocks" class="index-blocks bg-blur-imgs-2">
          <div class="index-bg-blocks">
            <div class="container index-container py-5">
                <div class="row index-row py-lg-5 py-md-4 py-3">
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="glassblock">
                            <img height="40" src="media/images/home/blocks-img-1.svg" alt="" class="icon">
                            <h2>Trade CFDs</h2>
                            <p>Speculate or hedge your portfolio, on thousands of global markets.</p>
                            <a href="aboutus.php" class="buttons">More</a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="glassblock">
                            <img height="40" src="media/images/home/blocks-img-2.svg" alt="" class="icon">
                        <h2>Learn to Trade</h2>
                        <p>Enhance your skills with educational courses and guides.</p>
                        <a href="aboutus.php" class="buttons">More</a>
                    </div>
                    </div>
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="glassblock">
                            <img height="40" src="media/images/home/blocks-img-3.svg" alt="" class="icon">
                        <h2>Low spreads and fees</h2>
                        <p>Find out about our competitive, transparent charges.</p>
                        <a href="aboutus.php" class="buttons">More</a>
                    </div>
                    </div>
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="glassblock">
                            <img height="40" src="media/images/home/blocks-img-4.svg" alt="" class="icon">
                            <h2>Regulated broker</h2>
                            <p>We are a regulated investment firm by the FSCA, licence number 50640.</p>
                            <a href="aboutus.php" class="buttons">More</a>
                        </div>
                    </div>
                </div>
            </div>
          </div>
        </section>
        <section id="whyus" class="index-why-us py-5">
          <div class="container">
            <div class="effects">
              <div class="blureffect left"></div>
              
              <div class="row">
                <div class="col-md-12">
                  <div class="candle"></div>
                  <div class="headlines">
                    <h2 class="h2-why-us">Why <span class="text-theme-color">Us</span></h2>
                    <p class="why-us-sub-index">
                      Welcome to 7xtrade.com, your premier destination for cutting-edge online CFD trading. 
                      At 7xtrade.com, we believe in empowering individuals to navigate the dynamic world of 
                      financial markets with confidence and success. Explore the world of commodity trading. 
                      Trade forex, stocks, and CFDs on a user-friendly platform with low spreads and expert support. 
                      Learn more &amp; start trading today!
                    </p>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="glasswhy">
                    <div class="row">
                      <div class="col-xs-12 col-lg-5 col-xl-6 col-xxl-6">
                        <h1>Why traders choose <span class="text-theme-color-2">7x</span><span class="text-theme-color">Trade<em class="fw-light">.com</em></span></h1>
                        <p class="mb-3">Join over 300K worldwide who have already chosen <strong>7xtrade.com</strong></p>
                      </div>

                      <div class="col-xs-12 col-lg-7 col-xl-6 col-xxl-6">
                        <div class="row modileft">
                          <div class="col-xs-12 col-lg-6">
                            <div class="glassblock">
                              <img height="64" src="media/images/home/whyus-img-1.svg" alt="" class="icon">
                              <h2>Security</h2>
                              <p>
                                Segregated bank accounts keep your money safe &amp; separated from ours
                              </p>
                            </div>
                          </div>

                          <div class="col-xs-12 col-lg-6">
                            <div class="glassblock">
                              <img height="64" src="media/images/home/whyus-img-2.png" alt="" class="icon">
                              <h2>Support</h2>
                              <p>
                                Get around-the-clock dedicated customer service in multiple languages.
                              </p>
                            </div>
                          </div>
                        </div>

                        <div class="row nomargin">
                          <div class="col-xs-12 col-lg-6">
                            <div class="glassblock">
                              <img height="64" src="media/images/home/whyus-img-3.webp" alt="" class="icon">
                              <h2>Low spreads</h2>
                              <p>Reduce your trading costs with our low spreads</p>
                            </div>
                          </div>

                          <div class="col-xs-12 col-lg-6">
                            <div class="glassblock">
                              <img height="64" src="media/images/home/whyus-img-4.webp" alt="" class="icon">
                              <h2>Lightning-fast execution</h2>
                              <p>Get the price you want and reduce slippage</p>
                            </div>
                          </div>
                        </div>

                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="blureffect right"></div>
            </div>

          </div>
        </section>

        <section class="tabs-section bg-blur-imgs pb-5">
            <div class="container py-5">
              <div class="content pb-5">
                <div class="mt-4">
                    <h2 class="heading centred">Trade <span class="text-theme-color">Anytime, Anywhere</span></h2>
                    <div class="tabs-container-custom wrapperfavorite index-wrapperfavorite mx-lg-4 mx-md-4 mx-2">
                      <div class="tabs-container-card mt-4 pt-4">
                        <ul class="nav nav-pills custom-tab gap-2 justify-content-center" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                              <button class="nav-link active" id="stocks-tab" data-bs-toggle="pill" data-bs-target="#stocks" type="button" role="tab">Stocks</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="indices-tab" data-bs-toggle="pill" data-bs-target="#indices" type="button" role="tab">Indices</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" data-bs-toggle="pill" data-bs-target="#commodities" type="button" role="tab">Commodities</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" data-bs-toggle="pill" data-bs-target="#forex" type="button" role="tab">Forex</button>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" data-bs-toggle="pill" data-bs-target="#crypto" type="button" role="tab">Crypto</button>
                            </li>
                            </li>
                        </ul>

                        <div class="tab-content mt-4" id="myTabContent">
                            <div class="tab-pane fade show active" id="stocks" role="tabpanel">
                                <div class="row my-4 pb-2 d-flex align-items-center">
                                    <div class="col-lg-6 col-md-7">
                                        <h2 class="heading">Stocks</h2>

                                        <p class="mt-3 fs-13 para">Stock CFDs mirror the rise and fall of the underlying company share on the stock market. You can trade on whether that company will attract investment or see their share price plummet. Buy or sell on the rise or fall of the biggest companies in the world.</p>

                                        <p class="mt-3 fs-13 para">We give you the most popular stocks selected from all existing global financial markets from the Asian, European and US exchanges. In this way, you have the option to trade at any time of the day or night when these markets are open for business.</p>

                                        <a href="register.php"><button class="theme-btn btn-one home-banner-button-custom fw-normal text-uppercase fs-15 mt-4" style="padding: 8px 35px;">Sign Up Now</button></a>
                                    </div>
                                    <div class="col-xs-12 col-lg-6 col-md-5">
                                        <img src="media/images/home/tabs-stocks-img.webp" alt="" class="tabs-img">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="indices" role="tabpanel">
                                <div class="row my-4 pb-2 d-flex align-items-center">
                                    <div class="col-lg-6 col-md-7">
                                        <h2 class="heading">Indices CFDs</h2>

                                        <p class="mt-3 fs-13 para">Indices trading on platforms like 7xtrade.com involves dynamic buying and selling of financial instruments representing groups of stocks or securities such as S&P 500, Dow Jones Industrial Average, and NASDAQ Composite. It allows investors to speculate on market performance without owning individual assets.</p>

                                        <p class="mt-3 fs-13 para">7xtrade.com provides an intuitive platform with real-time market data, empowering traders with essential tools and resources for informed decisions. With a user-friendly interface and comprehensive market information, it facilitates exploration of indices trading for both beginners and experienced professionals.</p>

                                        <a href="register.php"><button class="theme-btn btn-one home-banner-button-custom fw-normal text-uppercase fs-15 mt-4" style="padding: 8px 35px;">Sign Up Now</button></a>
                                    </div>
                                    <div class="col-xs-12 col-lg-6 col-md-5">
                                        <img src="media/images/home/tabs-indices-img.webp" alt="" class="tabs-img">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="commodities" role="tabpanel">
                                <div class="row my-4 pb-2 d-flex align-items-center">
                                    <div class="col-lg-6 col-md-7">
                                        <h2 class="heading">Commodities</h2>

                                        <p class="mt-3 fs-13 para">Commodities trading involves buying and selling physical goods in financial markets to profit from price fluctuations. Participants use commodity exchanges or electronic platforms, contributing to liquidity and price discovery.</p>

                                        <p class="mt-3 fs-13 para">Commodities like gold, crude oil, and soybeans play a vital role in economic health and serve as risk management tools. Diversifying portfolios with commodities captures returns tied to global supply and demand dynamics, making it a key aspect of financial markets.</p>

                                        <a href="register.php"><button class="theme-btn btn-one home-banner-button-custom fw-normal text-uppercase fs-15 mt-4" style="padding: 8px 35px;">Sign Up Now</button></a>
                                    </div>
                                    <div class="col-xs-12 col-lg-6 col-md-5">
                                        <img src="media/images/home/tabs-commodities-img.webp" alt="" class="tabs-img">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="forex" role="tabpanel">
                                <div class="row my-4 pb-2 d-flex align-items-center">
                                    <div class="col-lg-6 col-md-7">
                                        <h2 class="heading">Forex</h2>

                                        <p class="mt-3 fs-13 para">Forex is a global market for trading currencies, where investors buy and sell currency pairs to profit from exchange rate fluctuations. It's the largest financial market, open 24/6, offering ample trading opportunities.</p>

                                        <p class="mt-3 fs-13 para">Currencies are quoted in pairs like EUR/USD or GBP/JPY, with the first currency being the base and the second the quote. The exchange rate shows how much of the quote currency is needed to buy one unit of the base currency.</p>

                                        <a href="register.php"><button class="theme-btn btn-one home-banner-button-custom fw-normal text-uppercase fs-15 mt-4" style="padding: 8px 35px;">Sign Up Now</button></a>
                                    </div>
                                    <div class="col-xs-12 col-lg-6 col-md-5">
                                        <img src="media/images/home/tabs-forex-img.webp" alt="" class="tabs-img">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="crypto" role="tabpanel">
                                <div class="row my-4 pb-2 d-flex align-items-center">
                                    <div class="col-lg-6 col-md-7">
                                        <h2 class="heading">Cryptocurrency</h2>

                                        <p class="mt-3 fs-13 para">Cryptocurrency trading on platforms like 7xtrade.com is popular for its dynamic buying and selling of digital currencies such as Bitcoin and Ethereum.</p>

                                        <p class="mt-3 fs-13 para">The platform offers a user-friendly interface, real-time market data, and essential tools for both beginners and experienced traders to capitalize on price fluctuations, aiming for profits while managing risks.</p>

                                        <a href="register.php"><button class="theme-btn btn-one home-banner-button-custom fw-normal text-uppercase fs-15 mt-4" style="padding: 8px 35px;">Sign Up Now</button></a>
                                    </div>
                                    <div class="col-xs-12 col-lg-6 col-md-5">
                                        <img src="media/images/home/tabs-crypto-img.webp" alt="" class="tabs-img">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="slider-wrapper">

                          <div class="swiper tabs-bottom-swiper">
                            <div class="swiper-wrapper swiper-wrapper-tabs">
                              <div class="swiper-slide">
                                    <div class="itemstock">
                                        <div class=""></div>
                                        <div class="glassblock">
                                            <img src="media/images/home/tabs-amazon-stock.png" alt="" width="50">
                                            <h2>AMZN<span class="amazon-span"><br>Amazon</span></h2>
                                            <a href="register.php" class="">Trade</a>
                                            <hr>
                                            <span class="price">$154</span>
                                            <span class="gainlose">+0.43%</span>
                                        </div>
                                    </div>
                              </div>
                              <div class="swiper-slide">
                                    <div class="itemstock">
                                        <div class=""></div>
                                        <div class="glassblock">
                                            <img src="media/images/home/tabs-spotify-stock.webp" alt="" width="50">
                                            <h2>TSLA<span><br>Tesla</span></h2>
                                            <a href="register.php" class="">Trade</a>
                                            <hr>
                                            <span class="price">$232.7</span>
                                            <span class="gainlose">-0.37%</span>
                                        </div>
                                    </div>
                              </div>
                              <div class="swiper-slide">
                                    <div class="itemstock">
                                        <div class=""></div>
                                        <div class="glassblock">
                                            <img src="media/images/home/tabs-meta-stock.webp" alt="" width="50">
                                            <h2>SPOT<span><br>Spotify</span></h2>
                                            <a href="register.php" class="">Trade</a>
                                            <hr>
                                            <span class="price">$154</span>
                                            <span class="gainlose">+0.43%</span>
                                        </div>
                                    </div>
                              </div>
                              <div class="swiper-slide">
                                    <div class="itemstock">
                                        <div class=""></div>
                                        <div class="glassblock">
                                            <img src="media/images/home/tabs-tesla-stock.webp" alt="" width="50">
                                            <h2>META<span><br>Meta</span></h2>
                                            <a href="register.php" class="">Trade</a>
                                            <hr>
                                            <span class="price">$154</span>
                                            <span class="gainlose">+0.43%</span>
                                        </div>
                                    </div>
                              </div>
                              </div>
                            </div>
                          </div>

                        </div>
                      </div>
                    </div>
                </div>
              </div>
            </div>
        </section>
        
        <section class="support-section pb-5">
            <div class="container pb-4">
                <div class="content">
                    <div class="row g-4">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="card-support-custom support-card-1 p-4">
                                        <div class="px-2">
                                            <h2 class="text-white">Committed to <span class="text-theme-color">Growth</span></h2>
                                            <p class="text-white pe-lg-5 pe-md-5 pe-sm-5 me-lg-5 me-md-5 me-sm-5 mt-2 fs-17" style="word-spacing: 1px; letter-spacing: 0.5px;">Beyond trading, we believe in contributing to the communities we serve, fostering positive change wherever we go.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 d-none d-lg-none d-md-block">
                                    <div class="card-support-custom support-card-3 p-4">
                                        <div class="px-lg-0 px-2">
                                            <h2 class="text-white">Educate <span class="text-theme-color">Yourself</span></h2>
                                            <p class="text-white pe-5 me-lg-0 me-md-0 me-5 mt-2 fs-17" style="word-spacing: 1px; letter-spacing: 0.5px;">Unlock free, premium educational resources to sharpen your strategies.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="card-support-custom support-card-2 p-4">
                                        <div class="px-2">
                                            <h2 class="text-white">Client-First <span class="text-theme-color">Support</span></h2>
                                            <p class="text-white pe-5 me-5 mt-2 fs-17" style="word-spacing: 1px; letter-spacing: 0.5px;">Beyond trading, we believe in contributing to the communities we serve, fostering positive change wherever we go.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12 d-block d-lg-block d-md-none">
                                    <div class="card-support-custom support-card-3 p-4">
                                        <div class="px-lg-0 px-2">
                                            <h2 class="text-white">Educate <span class="text-theme-color">Yourself</span></h2>
                                            <p class="text-white pe-5 me-lg-0 me-md-0 me-5 mt-2 fs-17" style="word-spacing: 1px; letter-spacing: 0.5px;">Unlock free, premium educational resources to sharpen your strategies.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-12">
                                    <div class="card-support-custom support-card-4 p-4">
                                        <div class="px-lg-0 px-2">
                                            <h2 class="text-white">Trade <span class="text-theme-color">Like a PRO</span></h2>
                                            <img src="media\images\home/img-1.png" class="mt-3" width="100%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="signup-section bg-gray-custom">
            <div class="container">
              <div class="content py-5 px-lg-5 px-md-5 px-sm-3">
                <div class="col-lg-7 py-lg-5 py-md-5 py-3 my-lg-4">
                    <h2 class="heading">Trade <span class="text-theme-color">Anytime, Anywhere</span></h2>

                    <p class="mt-3 fs-16 para">One of the world’s leading CFD brokers with over 15 years of market experience, 7xTrade provides traders with access to 1,000+ CFD products, including forex, indices, commodities, shares, ETFs, and even bonds.</p>

                    <p class="mt-3 fs-16 para">Trade CFDs online with ease on desktop or mobile using our variety of advanced trading tools and features.</p>

                    <a href="register.php"><button class="theme-btn btn-one home-banner-button-custom fw-normal text-uppercase mt-4">Sign Up Now</button></a>
                </div>
              </div>
            </div>
        </section>
        <section class="trust-earned-section centred py-5">
            <div class="container">
                <h2 class="centred mt-4 mb-5"><span class="text-theme-color">Trust</span> We Have Earned</h2>
                <div class="px-lg-4">
                  <div class="row px-lg-5 px-2">
                    <div class="col-lg-3 col-md-3 col-sm-4 col-6 g-2">
                        <img src="media/images/home/trust-google.webp" class="w-100 trust-img-shadow-custom">
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-4 col-6 g-2">
                        <img src="media/images/home/trust-google-play.webp" class="w-100 trust-img-shadow-custom">
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-4 col-6 g-2">
                        <img src="media/images/home/trust-app-store.webp" class="w-100 trust-img-shadow-custom">
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-4 col-6 g-2">
                        <img src="media/images/home/trust-reviews.webp" class="w-100 trust-img-shadow-custom">
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-4 col-6 g-2">
                        <img src="media/images/home/trust-forex-brokers.webp" class="w-100 trust-img-shadow-custom">
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-4 col-6 g-2">
                        <img src="media/images/home/trust-wiki-fx.webp" class="w-100 trust-img-shadow-custom">
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-4 col-6 g-2">
                        <img src="media/images/home/trust-day-trading.webp" class="w-100 trust-img-shadow-custom">
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-4 col-6 g-2">
                        <img src="media/images/home/trust-fr.webp" class="w-100 trust-img-shadow-custom">
                    </div>
                  </div>
                </div>
            </div>
            <article class="wrapper mt-5 mb-3 pt-5">
              <div class="marquee">
                <div class="marquee__group">
                  <img src="media/images/home/marquee-img-1.webp" class="img-1">
                  <img src="media/images/home/marquee-img-2.webp" class="img-2">
                  <img src="media/images/home/marquee-img-3.webp" class="img-3">
                  <img src="media/images/home/marquee-img-4.webp" class="img-4">
                  <img src="media/images/home/marquee-img-5.webp" class="img-5">
                  <img src="media/images/home/marquee-img-6.webp" class="img-6">
                  <img src="media/images/home/marquee-img-7.webp" class="img-7">
                  <img src="media/images/home/marquee-img-8.webp" class="img-8">
                </div>

                <div aria-hidden="true" class="marquee__group">
                  <img src="media/images/home/marquee-img-1.webp" class="img-1">
                  <img src="media/images/home/marquee-img-2.webp" class="img-2">
                  <img src="media/images/home/marquee-img-3.webp" class="img-3">
                  <img src="media/images/home/marquee-img-4.webp" class="img-4">
                  <img src="media/images/home/marquee-img-5.webp" class="img-5">
                  <img src="media/images/home/marquee-img-6.webp" class="img-6">
                  <img src="media/images/home/marquee-img-7.webp" class="img-7">
                  <img src="media/images/home/marquee-img-8.webp" class="img-8">
                </div>
              </div>
            </article>
        </section>
        <section class="services-count-section custom-container-sm-only">
            <div class="bg py-lg-5 py-md-5">
              <div class="container text-lg-center text-md-center">
                <center><div class="w-50 d-lg-none d-md-none mb-2">
                    <img src="media/images/home/count-sm-logo-7x.png" width="100%">
                </div></center>
                <h2 class="text-white mt-lg-3 mt-md-3 mb-lg-5 mb-md-5 mb-4 text-center">Start Your Trading Now</h2>
                <div class="row g-3 py-2">
                    <div class="col-lg-1 d-none d-lg-block"></div>
                    <div class="col-lg-2 col-md-3 col-12 count-container border-end">
                        <h2 class="text-white fw-normal"><span class="count-up" data-target="1600">0</span></h2>
                        <p class="mt-2 text-white">Assets</p>
                    </div>
                    <div class="col-lg-2 col-md-3 col-12 count-container border-end">
                        <h2 class="text-white fw-normal"><span class="count-up" data-target="120">0</span>+</h2>
                        <p class="mt-2 text-white">Countries</p>
                    </div>
                    <div class="col-lg-2 col-md-3 col-12 count-container border-end">
                        <h2 class="text-white fw-normal"><span class="count-up" data-target="20000">0</span></h2>
                        <p class="mt-2 text-white">Daily Trades</p>
                    </div>
                    <div class="col-lg-2 col-md-3 col-12 count-container border-end border-end-md-none">
                        <h2 class="text-white fw-normal"><span class="count-up" data-target="200">0</span>:<span class="count-up" data-target="1">0</span></h2>
                        <p class="mt-2 text-white">Leverage</p>
                    </div>
                    <div class="d-none d-lg-none d-md-block col-md-4"></div>
                    <div class="col-lg-2 col-md-4 col-12 count-container mt-md-4">
                        <h2 class="text-white fw-normal"><span class="count-up" data-target="0">0</span>%</h2>
                        <p class="mt-2 text-white">Commission</p>
                    </div>
                    <div class="col-lg-1 col-md-4 d-none d-lg-block d-md-block"></div>
                </div>
                <div class="text-center">
                    <a href="register.php"><button class="theme-btn btn-one home-banner-button-custom fw-normal text-uppercase mt-ld-5 mt-md-5 mt-4 mb-lg-3 mb-lg-3 mb-2">Start Now</button></a>
                </div>
              </div>
            </div>
        </section>
        <section id="callto" class="py-5">
          <div class="container py-5">
            <div class="row">
              <div class="col-md-12">
                <h2>
                  Join <span class="text-theme-color-2">7x</span><span class="text-theme-color">Trade.<em class="fw-light">com</em></span><br>
                  Your Trusted Trading Partner!
                </h2>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="effect">
                  <div class="blureffect"></div>
                  <div class="blureffect rmore"></div>
                  <div class="blureffect right"></div>

                  <div class="calltoblock">
                    <p>
                      Join the global community of traders at 7xtrade.com for a dynamic and innovative trading experience. Access
                      cutting-edge tools, resources, and a supportive environment to trade confidently.
                    </p>

                    <div class="row">
                      <div class="col-md-4 mb-5 mb-md-0 mb-lg-0">
                        <div class="glassblock after-arrow">
                          <img src="media/images/callto-card-icon-1.svg" height="75" class="stepico">
                          <p class="desci">Register &amp; Verify your account</p>
                        </div>
                      </div>

                      <div class="col-md-4 mb-5 mb-md-0 mb-lg-0">
                        <div class="glassblock after-arrow">
                          <img src="media/images/callto-card-icon-2.svg" height="75" class="stepico">
                          <p class="desci">Make your first deposit</p>
                        </div>
                      </div>

                      <div class="col-md-4 mb-2 mb-md-0 mb-lg-0">
                        <div class="noarrow glassblock">
                          <img src="media/images/callto-card-icon-3.svg" height="75" class="stepico">
                          <p class="desci">You’re ready to start trading!</p>
                        </div>
                      </div>
                    </div>

                    <a href="register.php" class="buttons">Start Trading</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>


        <!-- main-footer -->
        <?php include 'include/footer.php';?>
        <!-- main-footer end -->
        


        
        
    </div>


    <!-- jequery plugins -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/owl.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/validation.js"></script>
    <script src="assets/js/jquery.fancybox.js"></script>
    <script src="assets/js/appear.js"></script>
    <script src="assets/js/scrollbar.js"></script>
    <script src="assets/js/isotope.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- main-js -->
    <script src="assets/js/script.js"></script>
    <script src="assets/js/count-up.js"></script>
    <script>
      const newswiper = new Swiper(".news-swiper", {
        slidesPerView: 3,
        spaceBetween: 20,
        slidesPerGroup: 1,
        loop: true,
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev"
        },
        breakpoints: {
          0: { slidesPerView: 1 },
          576: { slidesPerView: 2 },
          768: { slidesPerView: 2 },
          992: { slidesPerView: 3 }
        }
      });


      const tabsSwiper = new Swiper(".tabs-bottom-swiper", {
        slidesPerView: 4,
        spaceBetween: 10,
        slidesPerGroup: 1,
        loop: true,
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev"
        },
        breakpoints: {
          0: { slidesPerView: 1 },
          576: { slidesPerView: 2 },
          768: { slidesPerView: 2 },
          992: { slidesPerView: 3 },
          1400: { slidesPerView: 4 }
        }
      });
    </script>
    <script type="text/javascript">
        function equalizeHeights(selector) {
          const elements = document.querySelectorAll(selector);
          let maxHeight = 0;

          // Reset height
          elements.forEach(el => el.style.height = 'auto');

          // Find the tallest height
          elements.forEach(el => {
            const height = el.offsetHeight;
            if (height > maxHeight) maxHeight = height;
          });

          // Set all to the tallest height
          elements.forEach(el => el.style.height = `${maxHeight}px`);
        }

        window.addEventListener('load', () => {
          equalizeHeights('.card-equal-height');
        });

        window.addEventListener('resize', () => {
          equalizeHeights('.card-equal-height');
        });
    </script>


    


</body>
</html>
