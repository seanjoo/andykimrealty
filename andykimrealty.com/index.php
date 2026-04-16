<?php
$pageTitle = 'Andy Kim - Home';
require_once __DIR__ . '/includes/header.php';

$featuredProperties = $property->getFeatured(4);
$recentBlogs = $blog->getRecent(6);
?>

<!-- Hero Section -->
<section class="home" id="home">
    <div class="banner-text">
        <h1>Find Your Dream Home & Get Expert Real Estate Guidance</h1>
        <div class="custom-contact-btn-container">
            <a href="#contact_section" style="color: white; text-decoration: none;">
                <div class="custom-contact-btn-primary">Contact Us</div>
            </a>
            <div class="custom-contact-btn-shadow"></div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="custom-about-section" id="about_section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="custom-about-image-container animate-on-scroll">
                    <img src="/images/about_me.jpg" alt="About Me" class="custom-about-image">
                    <div class="custom-about-overlay"></div>
                    <div class="custom-about-image-frame"></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="custom-about-content animate-on-scroll">
                    <h2 class="custom-about-heading">About Me</h2>
                    <p class="custom-about-text">
                        Hi, I'm Andy Kim, a real estate advisor serving Northern Virginia, Washington, D.C., and Maryland. I specialize in residential sales, commercial real estate, and property management.

Buying or selling a home is a major financial decision. Leasing or purchasing a commercial property can shape your business for years. My role is to help you move forward with confidence through clear communication, smart strategy, and steady guidance from start to finish.

With more than 20 years of real estate experience, I bring deep market knowledge and a straightforward approach. I take time to understand your goals, protect your interests, and negotiate with precision. Clients value my responsiveness, attention to detail, and ability to explain complex steps in a simple, practical way.
                    </p>
                    <p class="custom-about-text">
                        Whether you are a homebuyer trying to win in a competitive market, a seller aiming to maximize value with minimal stress, or a business owner or investor evaluating a lease, acquisition, or investment opportunity, I will help you make decisions based on facts, not guesswork.

My professional promise is simple: Loyalty, Discretion, and Dedication. If you want an experienced agent who treats your purchase, sale, or lease like it truly matters, I would be honored to help.
                    </p>
                    <div class="custom-about-social">
                        <a href="https://www.facebook.com/soldbyandy" class="custom-about-social-icon" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.realtor.com/realestateagents/56cdd10a89a68901006f9fb9" class="custom-about-social-icon" title="Realtor.com"><i class="fas fa-home"></i></a>
                        <a href="https://www.zillow.com/profile/AndyKim%20Top%20Realtor" class="custom-about-social-icon" title="Zillow"><span style="font-weight:900;font-size:16px;font-family:Arial">Z</span></a>
                        <a href="https://www.linkedin.com/in/andy-kim-27632118/" class="custom-about-social-icon" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="http://dmvshortsale.com" class="custom-about-social-icon" title="Short Sale"><i class="fas fa-house-damage"></i></a>
                    </div>
                    <div class="mt-4">
                        <a href="#contact_section" class="custom-about-button">Contact Me</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<br>
<!-- Status Overlay Styles -->
<style>
.property-status-overlay {
    position: absolute;
    top: 0; right: 0;
    overflow: hidden;
    width: 200px; height: 200px;
    z-index: 5;
    pointer-events: none;
}
.property-status-overlay span {
    position: absolute;
    display: block;
    width: 300px;
    padding: 14px 0;
    background: #e74c3c;
    color: #fff;
    font-size: 18px;
    font-weight: 800;
    text-transform: uppercase;
    text-align: center;
    letter-spacing: 2px;
    right: -65px;
    top: 40px;
    transform: rotate(45deg);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    text-shadow: 0 1px 3px rgba(0,0,0,0.3);
}
.property-status-overlay.under-contract span {
    background: #f39c12;
    font-size: 14px;
    letter-spacing: 1px;
}
.property-card {
    position: relative;
}
</style>

<!-- Featured Properties Section -->
<div id="properties_section"></div>
<section class="featured-properties">
    <div class="featured-properties-section">
        <h2 class="section-title">
            <span class="featured">FEATURED</span>
            <span class="properties">PROPERTIES</span>
        </h2>
        <br><br><br>
        <div class="container-fluid">
            <div class="row g-4">
                <?php if (!empty($featuredProperties)): ?>
                    <?php foreach ($featuredProperties as $prop): ?>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="property-card">
                                <?php if (!empty($prop['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($prop['image']); ?>" alt="<?php echo htmlspecialchars($prop['title']); ?>">
                                <?php else: ?>
                                    <img src="/images/property1.jpg" alt="Property Image">
                                <?php endif; ?>
                                <?php if (isset($prop['status']) && $prop['status'] === 'sold'): ?>
                                    <div class="property-status-overlay"><span>SOLD</span></div>
                                <?php elseif (isset($prop['status']) && $prop['status'] === 'under_contract'): ?>
                                    <div class="property-status-overlay under-contract"><span>Under Contract</span></div>
                                <?php endif; ?>
                                <div class="property-info">
                                    <h3 class="property-title"><?php echo htmlspecialchars($prop['title']); ?></h3>
                                    <p class="property-price">$<?php echo number_format((float)$prop['price']); ?></p>
                                    <p class="property-hover-text">
                                        <?php echo (int)$prop['beds']; ?> Beds &bull;
                                        <?php echo number_format((float)$prop['baths'], 1); ?> Baths
                                        <?php if (!empty($prop['sqft'])): ?>
                                            &bull; <?php echo number_format((int)$prop['sqft']); ?> sqft
                                        <?php endif; ?>
                                    </p>
                                    <a href="property-details.php?id=<?php echo (int)$prop['id']; ?>" class="view-more-btn">View More Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="property-card">
                            <img src="/images/property1.jpg" alt="Property 1">
                            <div class="property-info">
                                <h3 class="property-title">Luxury Villa</h3>
                                <p class="property-price">$1,200,000</p>
                                <p class="property-hover-text">5 Beds &bull; 4 Baths &bull; 3,500 sqft</p>
                                <a href="#" class="view-more-btn">View More Details</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="property-card">
                            <img src="/images/property1.jpg" alt="Property 2">
                            <div class="property-info">
                                <h3 class="property-title">Modern Apartment</h3>
                                <p class="property-price">$850,000</p>
                                <p class="property-hover-text">3 Beds &bull; 2 Baths &bull; City View</p>
                                <a href="#" class="view-more-btn">View More Details</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="property-card">
                            <img src="/images/property1.jpg" alt="Property 3">
                            <div class="property-info">
                                <h3 class="property-title">Beach House</h3>
                                <p class="property-price">$1,500,000</p>
                                <p class="property-hover-text">4 Beds &bull; 3 Baths &bull; Oceanfront</p>
                                <a href="#" class="view-more-btn">View More Details</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Why Work With Me Section -->
<div id="buy_a_home"></div>
<div class="expertise-section">
    <div class="container">
        <div class="title-container">
            <h2 class="title-top">WHY WORK</h2>
            <h1 class="title-main">WITH ME ?</h1>
            <div class="title-underline"></div>
        </div>
        <br><br>
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="expertise-card">
                    <div class="expertise-icon">&#127942;</div>
                    <h2>Proven Results</h2>
                    <p>With over 20 years of real estate experience and more than $190 million in successful transactions, I bring unparalleled market insight and negotiation expertise to help you achieve your real estate goals quickly and smoothly.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="expertise-card">
                    <div class="expertise-icon">&#127919;</div>
                    <h2>Personalized Attention</h2>
                    <p>Your needs are unique--and so is my approach. I offer tailored strategies, clear communication, and dedicated support every step of the way, ensuring a seamless and satisfying real estate experience.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="expertise-card">
                    <div class="expertise-icon">&#129309;</div>
                    <h2>Trusted Advisor</h2>
                    <p>Real estate decisions are major milestones. I pride myself on offering honest, discreet, and informed guidance so you can confidently make the best possible choices for your future.</p>
                </div>
            </div>
        </div>
        <br><br>
        <div class="row second-row">
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="expertise-card">
                    <div class="expertise-icon">&#11088;</div>
                    <h2>Five-Star Client Experiences</h2>
                    <p>My commitment to exceptional client service has earned me consistent five-star ratings. My clients appreciate my responsiveness, professionalism, and genuine care--qualities you'll experience firsthand.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="expertise-card">
                    <div class="expertise-icon">&#127757;</div>
                    <h2>Local Market Expert</h2>
                    <p>Having lived and worked in Northern Virginia since 1990, I understand this market inside and out. From first-time home buyers to seasoned investors, my deep local knowledge will give you an advantage in today's competitive landscape.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="cta-section">
    <div class="container">
        <h2 class="mb-4" style="font-size: 35px;">Let's Make Your Real Estate Dreams a Reality</h2>
        <p class="lead mb-4" style="font-size: 20px;">Whether you're buying, selling, or simply exploring your options, I'm here to help. Let's work together to achieve your goals.</p>
        <a href="#contact_section" class="btn cta-button">Get Started Now</a>
    </div>
</div>

<br><br>

<!-- Agent Recruitment Section -->
<div id="agent-recruitment"></div>
<section class="agent-section">
    <div class="agent-header">
        <h2>Exclusive Training Opportunity for Aspiring Top Producers</h2>
        <p>Join our elite program designed to transform committed agents into industry leaders</p>
    </div>
    <div class="agent-content">
        <div class="agent-info">
            <h3>About This Exclusive Opportunity</h3>
            <p>I take pride in mentoring and training only <span class="highlight">five agents at a time</span> to ensure personalized attention and professional growth.</p>
            <p>If your <span class="highlight">gross commission earnings have plateaued at $100,000 per year</span>, this specialized training can help you break through to the next level.</p>
            <p>This exclusive training is designed for <span class="highlight">driven, committed professionals</span> who are ready to elevate their real estate careers.</p>
            <a href="#contact_section" class="apply-btn">Apply Today</a>
        </div>
        <div class="requirements-list">
            <h3>Not the Right Fit If You:</h3>
            <ul id="requirements-items">
                <li>Lack motivation or a strong work ethic.</li>
                <li>Struggle with basic common sense in decision-making.</li>
                <li>Fail to return client calls within one hour.</li>
                <li>Prioritize leisure, such as playing golf more than twice a month, over business growth while earning less than $100,000 annually.</li>
                <li>Are treating real estate as a part-time job instead of a full-time career.</li>
            </ul>
            <p>We're looking for serious professionals who understand that exceptional results require exceptional commitment.</p>
        </div>
    </div>
    <div class="conclusion">
        <p>Ready to take your real estate career to new heights? Our specialized training has helped agents double and even triple their annual commissions.</p>
        <a href="#contact_section" class="apply-btn">Start Your Journey Today</a>
    </div>
</section>

<!-- Download Guides Section -->
<section class="download-guides" id="guide_section">
    <div class="container">
        <div class="section-header">
            <h2>Free Real Estate Guides</h2>
            <p>Download our comprehensive guides to help you navigate your real estate journey with confidence</p>
        </div>
        <div class="guides-grid">
            <div class="guide-card">
                <div class="guide-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </div>
                <h3>Buyer's Guide</h3>
                <p>Everything you need to know about purchasing your dream home, from financing to closing.</p>
                <ul class="guide-features">
                    <li>First-time buyer tips</li>
                    <li>Mortgage pre-approval process</li>
                    <li>Home inspection checklist</li>
                    <li>Closing cost breakdown</li>
                </ul>
                <a href="buyers_guide.pdf" class="download-btn" download>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    Download Buyer's Guide
                </a>
            </div>
            <div class="guide-card">
                <div class="guide-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="3" y1="9" x2="21" y2="9"></line>
                        <line x1="9" y1="21" x2="9" y2="9"></line>
                    </svg>
                </div>
                <h3>Seller's Guide</h3>
                <p>Maximize your home's value and sell faster with our proven strategies and expert insights.</p>
                <ul class="guide-features">
                    <li>Home staging secrets</li>
                    <li>Pricing strategy guide</li>
                    <li>Marketing checklist</li>
                    <li>Negotiation tactics</li>
                </ul>
                <a href="sellers_guide.pdf" class="download-btn" download>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    Download Seller's Guide
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Sellers Section -->
<div id="buyers_section"></div>
<br><br>
<div id="sellers_section"></div>
<br><br>

<section class="ak_sellers_section">
    <div class="ak_sellers_header">
        <h1>Sell Your Home Stress-Free with Expert Guidance!</h1>
        <p style="color: #000000;">Thinking about selling your home but feeling overwhelmed? I'm here to make the process easy, seamless, and stress-free, so you can focus on your next move with confidence.</p>
    </div>
    <div class="ak_sellers_benefits">
        <div class="ak_seller_benefit">
            <div class="ak_benefit_icon"><i class="fas fa-chart-line"></i></div>
            <h3>Accurate Pricing</h3>
            <p>Get a <strong>free home valuation</strong> and a tailored pricing strategy to maximize your sale price.</p>
        </div>
        <div class="ak_seller_benefit">
            <div class="ak_benefit_icon"><i class="fas fa-bullhorn"></i></div>
            <h3>Expert Marketing</h3>
            <p>Professional photography, virtual tours, and strategic online exposure to attract serious buyers.</p>
        </div>
        <div class="ak_seller_benefit">
            <div class="ak_benefit_icon"><i class="fas fa-handshake"></i></div>
            <h3>Negotiation Power</h3>
            <p>I'll handle all offers and negotiations to get you <strong>the best price and terms</strong>.</p>
        </div>
        <div class="ak_seller_benefit">
            <div class="ak_benefit_icon"><i class="fas fa-tasks"></i></div>
            <h3>Hassle-Free Process</h3>
            <p>From listing to closing, I'll guide you every step of the way.</p>
        </div>
    </div>
    <div class="ak_selling_process">
        <div class="ak_process_header">
            <h2>Selling a Home Doesn't Have to Be Complicated</h2>
            <p>Selling on your own can feel overwhelming--coordinating advertising, showings, offers, and legal paperwork is time-consuming. <strong>Let me take the stress off your shoulders.</strong></p>
        </div>
        <div class="ak_process_timeline">
            <div class="ak_process_step">
                <h3><i class="fas fa-search-dollar"></i> Market Analysis & Pricing</h3>
                <p>I'll conduct a <strong>comprehensive market analysis</strong> to determine the best price for your home.</p>
            </div>
            <div class="ak_process_step">
                <h3><i class="fas fa-home"></i> Staging & Curb Appeal</h3>
                <p>Get expert recommendations on home staging and landscaping to <strong>make your home stand out</strong>.</p>
            </div>
            <div class="ak_process_step">
                <h3><i class="fas fa-ad"></i> Targeted Marketing</h3>
                <p>Your listing will be showcased through <strong>MLS, digital marketing, and local publications</strong> to attract qualified buyers.</p>
            </div>
        </div>
    </div>
    <div class="ak_sellers_cta">
        <h2>Ready to Sell? Let's Get Started!</h2>
        <p>Request your <strong>free home valuation today</strong>, and let's create a strategy to sell your home <strong>quickly and for top dollar--without the stress!</strong></p>
        <a href="#contact_section" class="ak_sellers_btn">
            Get Your Free Home Valuation <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>

<!-- Commercial Real Estate Section -->
<section class="ak-commercial-section" id="commercial_section">
    <div class="ak-commercial-container">
        <div class="ak-commercial-header" data-aos="fade-up">
            <h2 class="ak-commercial-title">AndyKimRealty.com</h2>
            <h3 class="ak-commercial-subtitle">Commercial</h3>
        </div>
        <div class="ak-commercial-intro" data-aos="fade-up" data-aos-delay="200">
            <p>
                As a <span class="ak-highlight">licensed real estate agent serving Virginia, D.C., and Maryland since 2002</span>, I bring over two decades of <span class="ak-highlight">dedicated expertise and proven success</span> to every transaction. With extensive experience in <span class="ak-highlight">commercial real estate</span>, I specialize in <span class="ak-highlight">tenant representation and investment opportunities</span>, delivering <span class="ak-highlight">tailored solutions</span> that maximize returns and meet the unique needs of my clients.
            </p>
        </div>
        <div class="ak-commercial-callout" data-aos="fade-up" data-aos-delay="300">
            <h4>Looking for the Perfect Commercial Space or Investment?</h4>
            <p>
                Whether you're a <span class="ak-highlight">business owner, investor, or landlord</span>, I provide expert guidance to ensure a <span class="ak-highlight">smooth, strategic, and successful transaction</span>--from leasing and purchasing to selling commercial properties.
            </p>
        </div>
        <div class="ak-commercial-services" data-aos="fade-up" data-aos-delay="400">
            <h4>How I Can Help You:</h4>
            <div class="ak-services-grid">
                <div class="ak-service-card" data-aos="zoom-in" data-aos-delay="500">
                    <div class="ak-service-icon"><i class="fas fa-key"></i></div>
                    <h5>Leasing Space</h5>
                    <p>Secure the ideal location for your business, negotiate <span class="ak-highlight">favorable lease terms</span>, and simplify the process.</p>
                </div>
                <div class="ak-service-card" data-aos="zoom-in" data-aos-delay="600">
                    <div class="ak-service-icon"><i class="fas fa-building"></i></div>
                    <h5>Buying Commercial Property</h5>
                    <p>Gain access to <span class="ak-highlight">top on-market and off-market opportunities</span> and make well-informed investment decisions.</p>
                </div>
                <div class="ak-service-card" data-aos="zoom-in" data-aos-delay="700">
                    <div class="ak-service-icon"><i class="fas fa-chart-line"></i></div>
                    <h5>Selling Your Commercial Property</h5>
                    <p><span class="ak-highlight">Maximize value</span> with professional marketing, targeted exposure, and expert negotiation.</p>
                </div>
            </div>
        </div>
        <br><br>
        <div class="ak-commercial-expertise" data-aos="fade-up" data-aos-delay="800">
            <p>
                With <span class="ak-highlight">deep market knowledge and a results-driven approach</span>, I specialize in <span class="ak-highlight">office spaces, retail locations, industrial properties, and investment assets</span>, providing clients with the <span class="ak-highlight">market insights, financial analysis, and negotiation expertise</span> needed to achieve their commercial real estate goals.
            </p>
        </div>
        <div class="ak-commercial-cta" data-aos="fade-up" data-aos-delay="900">
            <h4>Let's Discuss Your Needs!</h4>
            <p>
                <i class="fas fa-map-marker-alt"></i> Whether you're searching for a <span class="ak-highlight">prime business location</span>, an <span class="ak-highlight">income-generating property</span>, or planning to <span class="ak-highlight">sell at the best price</span>, I'm here to help.
            </p>
            <a href="tel:7036252393" class="ak-cta-button" data-aos="flip-up" data-aos-delay="1000">
                <i class="fas fa-phone"></i> Contact Andy
            </a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section" id="testimonials_section">
    <div class="container">
        <div class="title-container">
            <h2 class="title-top">CLIENT</h2>
            <h1 class="title-main">TESTIMONIALS</h1>
            <div class="title-underline"></div>
        </div>
        <div class="testimonial-carousel">
            <div class="carousel-control prev" onclick="moveCarousel(-1)">
                <i class="fas fa-chevron-left"></i>
            </div>
            <div class="carousel-container">
                <div class="carousel-inner">
                    <div class="carousel-track" id="carouselTrack">
                        <div class="testimonial-card">
                            <i class="fas fa-quote-right quote-icon"></i>
                            <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="testimonial-text">"We completed two transactions with Andy - the sale of our long-time home and the purchase of our dream home. From start to finish, our experience with Andy was nothing short of exceptional. He was incredibly responsive, always available to answer our questions and kept us well informed throughout every step of the process."</p>
                            <div class="client-info">
                                <img src="/images/vectormen.jpg" alt="Client" class="client-image">
                                <div><p class="client-name">Joe</p><p class="client-role">Chantilly, VA 2023</p></div>
                            </div>
                        </div>
                        <div class="testimonial-card">
                            <i class="fas fa-quote-right quote-icon"></i>
                            <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="testimonial-text">"I highly recommend Andy Kim as a realtor to anyone looking to buy a home. Having worked with a few other realtors in the past, I can confidently say that Andy stands out as exceptional. He is professional, patient, and truly cares about his clients' needs."</p>
                            <div class="client-info">
                                <img src="/images/vectormen.jpg" alt="Client" class="client-image">
                                <div><p class="client-name">Sunny</p><p class="client-role">Brambleton, VA 2024</p></div>
                            </div>
                        </div>
                        <div class="testimonial-card">
                            <i class="fas fa-quote-right quote-icon"></i>
                            <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="testimonial-text">"Andy is an excellent, hard working, trustworthy realtor and I would highly recommend him without any hesitation. Not only he is competent and experienced but also he is very responsive and goes out of his way to take care of your needs."</p>
                            <div class="client-info">
                                <img src="/images/vectormen.jpg" alt="Client" class="client-image">
                                <div><p class="client-name">Bruce</p><p class="client-role">Annandale, VA 2024</p></div>
                            </div>
                        </div>
                        <div class="testimonial-card">
                            <i class="fas fa-quote-right quote-icon"></i>
                            <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="testimonial-text">"Andy made my first home buying experience a pleasure. I needed a lot of direction and he was always able to provide it with his knowledge from over 20 years of experience in this industry. When it came to closing he was in constant contact and worked well with title company and mortgage broker, seamless."</p>
                            <div class="client-info">
                                <img src="/images/vectormen.jpg" alt="Client" class="client-image">
                                <div><p class="client-name">Jong</p><p class="client-role">Centreville, VA 2024</p></div>
                            </div>
                        </div>
                        <div class="testimonial-card">
                            <i class="fas fa-quote-right quote-icon"></i>
                            <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="testimonial-text">"As a first-time homebuyer, I had a lot to learn. Andy took the time to thoroughly educate me on what to look for in a home. He taught me how to compare similar houses, emphasizing both strengths and weaknesses. His attention to detail was remarkable."</p>
                            <div class="client-info">
                                <img src="/images/vectormen.jpg" alt="Client" class="client-image">
                                <div><p class="client-name">Brandon</p><p class="client-role">Sterling, VA 2024</p></div>
                            </div>
                        </div>
                        <div class="testimonial-card">
                            <i class="fas fa-quote-right quote-icon"></i>
                            <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="testimonial-text">"I recently had the pleasure of working with Andy Kim for the selling of my house, and the experience was nothing short of exceptional. Andy's professionalism, deep understanding of the market, and unwavering dedication to his clients truly set him apart."</p>
                            <div class="client-info">
                                <img src="/images/vectormen.jpg" alt="Client" class="client-image">
                                <div><p class="client-name">HWANGGYU LIM</p><p class="client-role">Chantilly, VA 2024</p></div>
                            </div>
                        </div>
                        <div class="testimonial-card">
                            <i class="fas fa-quote-right quote-icon"></i>
                            <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="testimonial-text">"It was a pleasure working with Andy. He is extremely knowledgeable about the entire homebuying process which helped us tremendously as first time homebuyers. He gave genuine suggestions on the quality of the house rather than just trying to sell any home."</p>
                            <div class="client-info">
                                <img src="/images/vectormen.jpg" alt="Client" class="client-image">
                                <div><p class="client-name">James</p><p class="client-role">Centreville, VA 2023</p></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-control next" onclick="moveCarousel(1)">
                <i class="fas fa-chevron-right"></i>
            </div>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section class="blog-section" id="blog_section">
    <div class="container">
        <div class="title-container">
            <h2 class="title-top">OUR INSIGHTS</h2>
            <h1 class="title-main">LATEST BLOG POSTS</h1>
            <div class="title-underline"></div>
            <p class="section-description">Stay informed with the latest trends, tips, and insights in real estate</p>
        </div>

        <?php if (!empty($recentBlogs)): ?>
            <div class="blog-grid">
                <?php $featuredBlog = $recentBlogs[0]; ?>
                <div class="blog-card featured">
                    <div class="blog-image-container">
                        <div class="blog-category">Real Estate</div>
                        <?php
                        $featuredHasImage = !empty($featuredBlog['image']);
                        if ($featuredHasImage): ?>
                            <img src="<?php echo htmlspecialchars($featuredBlog['image']); ?>" alt="<?php echo htmlspecialchars($featuredBlog['title']); ?>" class="blog-image">
                        <?php else: ?>
                            <div class="blog-card-placeholder" style="width:100%;height:100%;min-height:220px;background:linear-gradient(135deg,#1a2b3c,#2d4a5c);display:flex;align-items:center;justify-content:center;color:#fff;font-size:3rem;">
                                <i class="fas fa-newspaper"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="blog-date"><i class="far fa-calendar-alt"></i> <?php echo date('F j, Y', strtotime($featuredBlog['created_at'])); ?></span>
                            <span class="blog-author"><i class="far fa-user"></i> Andy Kim</span>
                        </div>
                        <h3 class="blog-title"><?php echo htmlspecialchars($featuredBlog['title']); ?></h3>
                        <p class="blog-excerpt"><?php echo htmlspecialchars(substr(strip_tags($featuredBlog['content']), 0, 200)) . '...'; ?></p>
                        <a href="blog_detail.php?id=<?php echo (int)$featuredBlog['id']; ?>" class="read-more-btn">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <?php for ($i = 1; $i < count($recentBlogs) && $i < 6; $i++):
                    $b = $recentBlogs[$i]; ?>
                    <div class="blog-card">
                        <div class="blog-image-container">
                            <div class="blog-category">Real Estate</div>
                            <?php
                            $bHasImage = !empty($b['image']);
                            if ($bHasImage): ?>
                                <img src="<?php echo htmlspecialchars($b['image']); ?>" alt="<?php echo htmlspecialchars($b['title']); ?>" class="blog-image">
                            <?php else: ?>
                                <div class="blog-card-placeholder" style="width:100%;height:220px;background:linear-gradient(135deg,#1a2b3c,#2d4a5c);display:flex;align-items:center;justify-content:center;color:#fff;font-size:3rem;">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span class="blog-date"><i class="far fa-calendar-alt"></i> <?php echo date('F j, Y', strtotime($b['created_at'])); ?></span>
                                <span class="blog-author"><i class="far fa-user"></i> Andy Kim</span>
                            </div>
                            <h3 class="blog-title"><?php echo htmlspecialchars($b['title']); ?></h3>
                            <p class="blog-excerpt"><?php echo htmlspecialchars(substr(strip_tags($b['content']), 0, 100)) . '...'; ?></p>
                            <a href="blog_detail.php?id=<?php echo (int)$b['id']; ?>" class="read-more-btn">Read More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
            <div class="blog-view-all">
                <a href="blogs.php" class="view-all-btn">View All Posts <i class="fas fa-long-arrow-alt-right"></i></a>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 50px 0;">
                <p>Blog posts coming soon. Check back later for updates!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Contact Section -->
<div id="contact_section"></div>
<section class="contact-section">
    <div class="contact-bg-elements">
        <div class="bg-circle circle-1"></div>
        <div class="bg-circle circle-2"></div>
        <div class="bg-circle circle-3"></div>
        <div class="bg-blob"></div>
    </div>
    <div class="container">
        <div class="contact-wrapper">
            <div class="contact-info-panel">
                <div class="contact-header">
                    <h2 class="contact-subtitle">REACH OUT</h2>
                    <h1 class="contact-title">Let's Connect</h1>
                    <div class="title-accent"></div>
                </div>
                <p class="contact-description">We're here to answer any questions you have about buying, selling, or investing in Northern Virginia real estate.</p>
                <div class="contact-methods">
                    <div class="contact-method" data-aos="fade-up" data-aos-delay="200">
                        <a href="tel:7036252393" class="method-icon"><i class="fas fa-phone-alt"></i></a>
                        <div class="method-details">
                            <h3>Call Us</h3>
                            <p><a href="tel:7036252393" style="color: inherit; text-decoration: none;">(703) 625-2393</a></p>
                        </div>
                    </div>
                    <div class="contact-method" data-aos="fade-up" data-aos-delay="300">
                        <a href="mailto:soldbyandy@gmail.com" class="method-icon"><i class="fas fa-envelope"></i></a>
                        <div class="method-details">
                            <h3>Email Us</h3>
                            <p><a href="mailto:soldbyandy@gmail.com" style="color: inherit; text-decoration: none;">soldbyandy@gmail.com</a></p>
                        </div>
                    </div>
                </div>
                <div class="social-media">
                    <h3>Follow Us</h3>
                    <div class="social-icons">
                        <a href="https://www.facebook.com/soldbyandy" class="social-icon" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.realtor.com/realestateagents/56cdd10a89a68901006f9fb9" class="social-icon" title="Realtor.com"><i class="fas fa-home"></i></a>
                        <a href="https://www.zillow.com/profile/AndyKim%20Top%20Realtor" class="social-icon" title="Zillow"><span style="font-weight:900;font-size:16px;font-family:Arial">Z</span></a>
                        <a href="https://www.linkedin.com/in/andy-kim-27632118/" class="social-icon" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="http://dmvshortsale.com" class="social-icon" title="Short Sale"><i class="fas fa-house-damage"></i></a>
                    </div>
                </div>
            </div>
            <div class="contact-form-panel">
                <div class="form-floating-elements">
                    <div class="floating-element fe-1"></div>
                    <div class="floating-element fe-2"></div>
                    <div class="floating-element fe-3"></div>
                </div>
                <form id="contactForm" class="contact-form" method="POST" action="main_form_handler.php">
                    <?php echo CSRF::getField(); ?>
                    <h2 class="form-title">Send us a message</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <div class="input-wrapper">
                                <label for="name">Your Name</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                                <div class="input-line"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-wrapper">
                                <label for="email">Your Email</label>
                                <input type="email" id="email" name="email" class="form-control" required>
                                <div class="input-line"></div>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <div class="input-wrapper">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="form-control">
                                <div class="input-line"></div>
                            </div>
                        </div>
                        <div class="form-group dropdown-container">
                            <span class="dropdown-label">Inquiry Type</span>
                            <div class="styled-select">
                                <select name="inquiryType" id="inquiryType" required>
                                    <option value="" disabled selected></option>
                                    <option value="buy">I want to buy a home</option>
                                    <option value="sell">I want to sell my home</option>
                                    <option value="invest">I'm interested in investing</option>
                                    <option value="other">Other inquiry</option>
                                </select>
                                <div class="select-arrow"><i class="fas fa-chevron-down"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="textarea-wrapper">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" class="form-control" rows="5" required></textarea>
                            <div class="input-line"></div>
                        </div>
                    </div>
                    <div class="h-captcha" data-sitekey="8c1c5a9c-dff8-43de-847c-b2ca4160997c"></div>
                    <button type="submit" class="submit-btn">
                        <span class="btn-text">Send Message</span>
                        <span class="btn-icon"><i class="fas fa-paper-plane"></i></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Carousel Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const track = document.getElementById('carouselTrack');
    if (!track) return;
    const cards = track.querySelectorAll('.testimonial-card');
    cards.forEach(card => { track.appendChild(card.cloneNode(true)); });

    let position = 0, cardWidth = 0, totalOriginalCards = cards.length, isTransitioning = false, autoScrollInterval, isHovering = false;

    function calculateCardWidth() {
        const card = track.querySelector('.testimonial-card');
        const style = window.getComputedStyle(card);
        return card.offsetWidth + parseInt(style.marginLeft) + parseInt(style.marginRight);
    }

    function initializeDimensions() { cardWidth = calculateCardWidth(); }

    window.moveCarousel = function(direction) {
        if (isTransitioning) return;
        position += direction * cardWidth;
        isTransitioning = true;
        track.style.transition = 'transform 0.5s ease-in-out';
        track.style.transform = 'translateX(' + (-position) + 'px)';
        if (position >= cardWidth * totalOriginalCards) {
            setTimeout(function() {
                track.style.transition = 'none';
                position = 0;
                track.style.transform = 'translateX(0px)';
                setTimeout(() => { track.style.transition = 'transform 0.5s ease-in-out'; isTransitioning = false; }, 50);
            }, 500);
        } else {
            setTimeout(() => { isTransitioning = false; }, 500);
        }
        clearInterval(autoScrollInterval);
        startAutoScroll();
    };

    function startAutoScroll() {
        autoScrollInterval = setInterval(function() { if (!isHovering) window.moveCarousel(1); }, 4000);
    }

    const carousel = document.querySelector('.testimonial-carousel');
    if (carousel) {
        carousel.addEventListener('mouseenter', () => { isHovering = true; });
        carousel.addEventListener('mouseleave', () => { isHovering = false; });
    }

    window.addEventListener('resize', function() {
        clearInterval(autoScrollInterval);
        track.style.transition = 'none';
        initializeDimensions();
        track.style.transform = 'translateX(' + (-position) + 'px)';
        setTimeout(() => { track.style.transition = 'transform 0.5s ease-in-out'; startAutoScroll(); }, 100);
    });

    initializeDimensions();
    startAutoScroll();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
