<?php
$pageTitle = 'DMV Short Sale - Andy Kim & Associates | Short Sale Specialists';
require_once __DIR__ . '/includes/header.php';
require_once SHARED_PATH . '/ApprovalLetter.php';

// Get recent blog posts
$recentPosts = $blog->getAll(1, 2);
$blogPosts = $recentPosts['posts'] ?? [];

// Get active approval letters
$approvalLetterModel = new ApprovalLetter($db);
$approvalLetters = $approvalLetterModel->getActive();
?>

<!-- Hero Section -->
<section id="hero" class="ak-hero">
    <div class="ak-video-wrap">
        <video autoplay playsinline loop muted id="ak-video-bg">
            <source src="video/andy_video.mp4" type="video/mp4">
        </video>
    </div>
    <div class="ak-hero-fallback" style="display:none;" id="heroFallback"></div>
    <div class="position-absolute w-100 ak-gradient-overlay" style="position:absolute;"></div>
    <div style="position:relative; text-align:center; z-index:2; margin-bottom:40px;">
        <h1 class="ak-hero-title" style="color:#fff;">
            Short Sale Solutions
            <br>
            That Protect Your Future
        </h1>
    </div>
</section>

<script>
document.getElementById('ak-video-bg').addEventListener('error', function() {
    this.parentElement.style.display = 'none';
    document.getElementById('heroFallback').style.display = 'block';
});
</script>

<!-- Section Two: Benefits -->
<section class="short-sale-hero">
    <h1 class="hero-title">Your Trusted Short Sale Specialists</h1>
</section>

<section class="content-section">
    <div class="container">
        <p class="intro-text" data-aos="fade-up">
            We specialize exclusively in short sales, with a commitment to achieving favorable, win-win outcomes for everyone involved. Our priority is guiding homeowners through this challenging process with confidence and care.
        </p>

        <h2 class="section-title" data-aos="fade-up">Why Choose Us?</h2>

        <div class="benefits-container">
            <div class="benefit-card" data-aos="fade-up" data-aos-delay="100">
                <div class="benefit-icon-wrapper">
                    <div class="benefit-icon">
                        <i class="fas fa-hand-holding-dollar"></i>
                    </div>
                </div>
                <h3 class="benefit-title">No Fees for Homeowners</h3>
                <p class="benefit-text">Our short sale services are completely free to homeowners.</p>
                <div class="benefit-card-shine"></div>
            </div>

            <div class="benefit-card" data-aos="fade-up" data-aos-delay="200">
                <div class="benefit-icon-wrapper">
                    <div class="benefit-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                </div>
                <h3 class="benefit-title">Mortgage Company Pays Closing Costs</h3>
                <p class="benefit-text">Homeowner closing costs are typically covered by your lender.</p>
                <div class="benefit-card-shine"></div>
            </div>

            <div class="benefit-card" data-aos="fade-up" data-aos-delay="300">
                <div class="benefit-icon-wrapper">
                    <div class="benefit-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <h3 class="benefit-title">High Approval Success Rate</h3>
                <p class="benefit-text">Proven track record of lender approvals.</p>
                <div class="benefit-card-shine"></div>
            </div>

            <div class="benefit-card" data-aos="fade-up" data-aos-delay="400">
                <div class="benefit-icon-wrapper">
                    <div class="benefit-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>
                <h3 class="benefit-title">Protect Your Realtor Commission</h3>
                <p class="benefit-text">Dedicated to maximizing commissions for real estate professionals.</p>
                <div class="benefit-card-shine"></div>
            </div>
        </div>

        <div class="closing-section" data-aos="fade-up">
            <p>
                You don't have to face this alone&mdash;<span class="highlighted-text">We're Here to Help</span>. We understand that falling behind on your mortgage payments can feel overwhelming, stressful, and isolating. You're not alone in this journey. Our team is here to support and guide you compassionately through every step, helping you find the relief and fresh start you deserve.
            </p>
            <a href="#contact" class="cta-button">
                <i class="fas fa-phone-alt me-2"></i> Call Us Today
            </a>
        </div>
    </div>
</section>

<!-- About Me Section -->
<div id="about_section"></div>
<section class="about-section">
    <div class="about-container">
        <div class="about-left">
            <h2 class="about-heading" data-aos="fade-up">About Me</h2>
            <p class="about-subheading" data-aos="fade-up" data-aos-delay="100">Licensed Associate Broker | Short Sale Specialist</p>
            <p class="about-description" data-aos="fade-up" data-aos-delay="200">
                Andy Kim is an experienced, licensed associate broker proudly serving homeowners across Virginia, D.C., and Maryland since 2002. With a degree in Decision Science/Management Information Systems and roots firmly planted in Northern Virginia since 1990, Andy has established a trusted reputation within his community and beyond.
            </p>
            <p class="about-description" data-aos="fade-up" data-aos-delay="300">
                When the real estate bubble burst in 2007, Andy immediately recognized the distress homeowners faced and devoted himself to becoming an expert in short sales. With extensive training, in-depth knowledge, and hands-on experience negotiating with banks and mortgage lenders, Andy has successfully completed numerous short sales, helping countless families avoid foreclosure and achieve financial relief. Unlike others who simply claim expertise, Andy's proven track record of navigating complex short sale transactions underscores his true mastery in this specialized area.
            </p>

            <div class="social-icons-container" data-aos="fade-up" data-aos-delay="400">
                <a href="https://www.linkedin.com/in/andy-kim-27632118/" class="social-icon" target="_blank" title="LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="https://www.facebook.com/soldbyandy" class="social-icon" target="_blank" title="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://www.zillow.com/profile/AndyKim%20Top%20Realtor" class="social-icon" target="_blank" title="Zillow">
                    <i class="fas fa-home"></i>
                </a>
                <a href="https://www.realtor.com/realestateagents/56cdd10a89a68901006f9fb9" class="social-icon" target="_blank" title="Realtor.com">
                    <i class="fas fa-building"></i>
                </a>
                <a href="mailto:soldbyandy@gmail.com" class="social-icon" title="Email">
                    <i class="fas fa-envelope"></i>
                </a>
                <a href="https://andykimrealty.com/" class="social-icon" target="_blank" title="Website">
                    <i class="fas fa-link"></i>
                </a>
            </div>
        </div>

        <div class="about-right" data-aos="fade-left">
            <div class="image-container">
                <img src="images/about_me.jpg" alt="Andy Kim - Real Estate Broker" class="about-image">
                <div class="image-overlay">Licensed Associate Broker since 2002</div>
            </div>
        </div>
    </div>
</section>

<!-- Homeowners Section -->
<section class="ak-homeowners">
    <div class="ak-container">
        <div class="ak-section-title" data-aos="fade-up">
            <h2>Homeowners</h2>
            <p>Understanding short sales and how they can help homeowners facing financial hardship.</p>
        </div>

        <div class="ak-card" data-aos="fade-up">
            <h3 class="ak-card-title">What Is a Short Sale?</h3>
            <p class="ak-card-text">A short sale occurs when a mortgage lender agrees to accept a payoff amount less than what the homeowner owes on their loan. This arrangement allows a homeowner experiencing financial hardship to sell their home even when the property's market value has fallen below the outstanding mortgage balance.</p>

            <h4 class="ak-card-title">Conditions Necessary for a Short Sale</h4>
            <p class="ak-card-text">Two primary conditions typically must be met for a short sale to occur:</p>

            <ul class="ak-checklist">
                <li><strong>Financial Hardship:</strong> The homeowner must be significantly behind on mortgage payments with no reasonable means of catching up.</li>
                <li><strong>Negative Equity:</strong> The current market value of the home must have dropped below the remaining mortgage balance, meaning the homeowner cannot sell the home for an amount sufficient to pay off their loan.</li>
            </ul>

            <p class="ak-card-text">Short sales are generally pursued by homeowners and lenders as an alternative to foreclosure.</p>

            <h4 class="ak-card-title">Common Misconceptions</h4>
            <p class="ak-card-text">A frequent misunderstanding is that lenders are eager to quickly approve short sales to rid themselves of problematic properties. In reality, lenders carefully assess short sale proposals and often take considerable time to ensure minimal financial loss.</p>
            <p class="ak-card-text">Even if a property is marketed as a short sale, the lender has no obligation to accept any particular offer, regardless of the homeowner's willingness to sell.</p>
        </div>

        <div class="ak-card" data-aos="fade-up">
            <h3 class="ak-card-title">Short Sale vs. Foreclosure</h3>
            <p class="ak-card-text">Neither a short sale nor foreclosure provides an easy path for homeowners facing financial difficulties, but there are important distinctions:</p>

            <table class="ak-comparison-table">
                <tr>
                    <th>Feature</th>
                    <th>Short Sale</th>
                    <th>Foreclosure</th>
                </tr>
                <tr>
                    <td><strong>Initiated By</strong></td>
                    <td>Homeowner (voluntary)</td>
                    <td>Lender (involuntary)</td>
                </tr>
                <tr>
                    <td><strong>Process</strong></td>
                    <td>Selling property at a price lower than mortgage balance</td>
                    <td>Repossessing and reselling the home</td>
                </tr>
                <tr>
                    <td><strong>Timeframe</strong></td>
                    <td>Can be lengthy and complex</td>
                    <td>Generally quicker</td>
                </tr>
                <tr>
                    <td><strong>Credit Impact</strong></td>
                    <td>Less severe</td>
                    <td>More severe, long-lasting negative effect</td>
                </tr>
                <tr>
                    <td><strong>Waiting Period for New Mortgage</strong></td>
                    <td>Typically around 2 years</td>
                    <td>Up to 7 years</td>
                </tr>
            </table>

            <h4 class="ak-card-title">Which Option Is Preferable?</h4>
            <p class="ak-card-text">For homeowners, a short sale usually offers a better outcome compared to foreclosure for two main reasons:</p>

            <ul class="ak-checklist">
                <li>A short sale is a voluntary arrangement, whereas foreclosure is involuntary.</li>
                <li>Homeowners who complete a short sale typically face a shorter waiting period (often about two years) before becoming eligible for a new mortgage, compared to up to seven years after foreclosure.</li>
            </ul>

            <p class="ak-card-text">Lenders also often prefer short sales as they can recover a larger portion of the loan balance without incurring the higher costs and extended legal processes associated with foreclosure.</p>
        </div>

        <div class="ak-card" data-aos="fade-up">
            <h3 class="ak-card-title">How Does the Short Sale Process Work?</h3>
            <p class="ak-card-text">Here's a general outline of the typical short sale process:</p>

            <div class="ak-timeline">
                <div class="ak-timeline-item ak-timeline-left">
                    <div class="ak-timeline-content">
                        <h4 class="ak-timeline-title">Step 1: Initiation</h4>
                        <p>The homeowner contacts their lender and a qualified real estate agent to discuss their eligibility for a short sale and submit necessary documentation demonstrating financial hardship.</p>
                    </div>
                </div>

                <div class="ak-timeline-item ak-timeline-right">
                    <div class="ak-timeline-content">
                        <h4 class="ak-timeline-title">Step 2: Listing and Offers</h4>
                        <p>With preliminary approval from the lender, the homeowner lists the property at current market value. Offers received are submitted to the lender for consideration.</p>
                    </div>
                </div>

                <div class="ak-timeline-item ak-timeline-left">
                    <div class="ak-timeline-content">
                        <h4 class="ak-timeline-title">Step 3: Lender Review</h4>
                        <p>The lender evaluates the offer, financial details, and terms, and may approve, reject, or counter the offer. This stage can be lengthy due to detailed review processes.</p>
                    </div>
                </div>

                <div class="ak-timeline-item ak-timeline-right">
                    <div class="ak-timeline-content">
                        <h4 class="ak-timeline-title">Step 4: Negotiation</h4>
                        <p>The potential buyer reviews the lender's response and decides to accept, negotiate further, or walk away. The final terms depend on mutual agreement between the lender and buyer.</p>
                    </div>
                </div>

                <div class="ak-timeline-item ak-timeline-left">
                    <div class="ak-timeline-content">
                        <h4 class="ak-timeline-title">Step 5: Closing</h4>
                        <p>Once the offer is approved, the sale proceeds to closing, where ownership transfers to the buyer. The lender receives proceeds from the sale and typically releases the homeowner from any remaining mortgage debt.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="ak-card" data-aos="fade-up">
            <div class="ak-two-column">
                <div class="ak-column">
                    <h3 class="ak-card-title">Why Do Lenders Agree to Short Sales?</h3>
                    <p class="ak-card-text">Lenders approve short sales primarily because this approach usually enables them to recoup a greater portion of their loan compared to foreclosure, which is often lengthy and expensive.</p>
                    <p class="ak-card-text">However, lenders typically do not consider short sales unless the homeowner has already defaulted or is at significant risk of defaulting.</p>
                </div>

                <div class="ak-column">
                    <h3 class="ak-card-title">Why Do Homeowners Choose Short Sales?</h3>
                    <p class="ak-card-text">Homeowners facing significant financial hardship opt for short sales primarily to avoid foreclosure. Despite the emotional difficulty of selling their home without profit, a short sale helps homeowners protect their credit rating to some extent and regain eligibility for future homeownership more quickly.</p>

                    <p class="ak-card-text">To qualify for a short sale, homeowners typically must:</p>
                    <ul class="ak-checklist">
                        <li>Demonstrate that they cannot bring their mortgage current</li>
                        <li>Prove their financial hardship with documentation</li>
                        <li>Show evidence that the home's market value has declined significantly</li>
                        <li>Provide a purchase agreement from an interested buyer</li>
                        <li>Negotiate with the lender regarding the remaining debt</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="ak-cta" data-aos="fade-up">
            <h3 class="ak-cta-title">Why Choose Andy Kim & Associates for Your Short Sale?</h3>
            <p class="ak-cta-text">Since 2007, Andy Kim has successfully handled numerous short sale cases, helping homeowners avoid foreclosure. Our deep understanding of lender requirements and our proven negotiation skills allow us to guide clients effectively through this difficult process.</p>
            <p class="ak-cta-text">We recognize the stress and emotional hardship involved for homeowners, and we approach every situation with sensitivity, professionalism, and integrity. We collaborate closely with reputable local attorneys to ensure all aspects of the process are transparent, ethical, and effective.</p>
            <a href="#contact" class="ak-cta-btn">Contact Us Today</a>
        </div>
    </div>
</section>

<!-- Short Sale Approvals Section -->
<div id="letters_section"></div>
<section class="ak-approvals-section">
    <div class="ak-approvals-container">
        <div class="ak-approvals-header" data-aos="fade-up">
            <h2>Short Sale Approvals</h2>
        </div>

        <p class="ak-approvals-intro" data-aos="fade-up">
            Below you'll find genuine short sale approval letters we've secured for our clients. These letters illustrate our proven track record in successfully negotiating favorable outcomes directly with lenders. We're proud of our consistent success and invite you to review these examples as evidence of our expertise and dedication.
        </p>

        <div class="ak-approvals-grid">
            <?php $delay = 100; foreach ($approvalLetters as $letter): ?>
            <div class="ak-approval-card" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <a href="/<?php echo htmlspecialchars($letter['file_path']); ?>" target="_blank" class="ak-approval-image">
                    <div class="ak-approval-image-title"><?php echo htmlspecialchars($letter['bank_name']); ?> Approval Letter</div>
                    <div class="ak-approval-image-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                </a>
                <div class="ak-approval-content">
                    <h3 class="ak-approval-title"><?php echo htmlspecialchars($letter['title']); ?></h3>
                    <p class="ak-approval-details"><?php echo htmlspecialchars($letter['description']); ?></p>
                    <div class="ak-approval-meta">
                        <span class="ak-approval-date"><?php echo htmlspecialchars($letter['letter_date']); ?></span>
                        <a href="/<?php echo htmlspecialchars($letter['file_path']); ?>" target="_blank" class="ak-approval-view">View Letter</a>
                    </div>
                </div>
            </div>
            <?php $delay = $delay >= 300 ? 100 : $delay + 100; endforeach; ?>
        </div>

        <div class="ak-privacy-notice">
            NOTE: All names, addresses, and loan numbers have been deleted to protect the privacy of our clients.
        </div>

        <div class="ak-approvals-cta" data-aos="fade-up">
            <h3 class="ak-approvals-cta-title">Ready to Get Started?</h3>
            <p class="ak-approvals-cta-text">Let these approvals give you confidence&mdash;Andy Kim & Associates can help you achieve similar results. Contact us today for a confidential consultation.</p>
            <a href="#contact" class="ak-approvals-cta-btn">Contact Us Today</a>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section class="blog-section" id="blog_section">
    <div class="container">
        <div class="title-container" data-aos="fade-up">
            <h2 class="title-top">OUR INSIGHTS</h2>
            <h1 class="title-main">LATEST BLOG POSTS</h1>
            <div class="title-underline"></div>
            <p class="section-description">Stay informed with the latest trends, tips, and insights in real estate</p>
        </div>

        <?php if (!empty($blogPosts)): ?>
            <div class="blog-grid">
                <?php foreach ($blogPosts as $idx => $post): ?>
                    <div class="blog-card<?php echo $idx === 0 ? ' featured' : ''; ?>" data-aos="fade-up" data-aos-delay="<?php echo ($idx + 1) * 100; ?>">
                        <div class="blog-image-container">
                            <div class="blog-category">Real Estate</div>
                            <?php if (!empty($post['image'])): ?>
                                <img src="/<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="blog-image">
                            <?php else: ?>
                                <img src="https://andykimrealty.com/images/blog_image.jpg" alt="Blog Image" class="blog-image">
                            <?php endif; ?>
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span class="blog-date"><i class="far fa-calendar-alt"></i> <?php echo date('F j, Y', strtotime($post['created_at'])); ?></span>
                                <span class="blog-author"><i class="far fa-user"></i> Andy Kim</span>
                            </div>
                            <h3 class="blog-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                            <p class="blog-excerpt"><?php echo htmlspecialchars(substr(strip_tags($post['content']), 0, 180)) . '...'; ?></p>
                            <a href="blog_detail.php?id=<?php echo (int)$post['id']; ?>" class="read-more-btn">Read More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="blog-view-all" data-aos="fade-up">
                <a href="blogs.php" class="view-all-btn">View All Posts <i class="fas fa-long-arrow-alt-right"></i></a>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding:40px; color:#6B7280;">
                <p>Blog posts coming soon. Check back for updates on short sales and real estate.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Contact Section -->
<section class="ak-cs-section" id="contact">
    <div class="ak-cs-vectors">
        <div class="ak-cs-vector ak-cs-circle-1"></div>
        <div class="ak-cs-vector ak-cs-circle-2"></div>
    </div>

    <div class="ak-cs-container">
        <div class="ak-cs-header" data-aos="fade-up">
            <h2 class="ak-cs-title">Contact Us</h2>
            <p class="ak-cs-subtitle">Have questions about short sales or need assistance with your financial situation? We're here to help. Fill out the form below and our team will get back to you promptly.</p>
        </div>

        <div class="ak-cs-form-wrapper" data-aos="fade-up" data-aos-delay="100">
            <form class="ak-cs-form" action="main_form_handler.php" method="post" id="contactForm">
                <input type="hidden" name="form_type" value="contact">
                <?php echo CSRF::getField(); ?>

                <div class="ak-cs-field">
                    <label class="ak-cs-label" for="name">Your Name</label>
                    <input type="text" id="name" name="name" class="ak-cs-input" placeholder="John Doe" required>
                </div>

                <div class="ak-cs-field">
                    <label class="ak-cs-label" for="email">Your Email</label>
                    <input type="email" id="email" name="email" class="ak-cs-input" placeholder="john@example.com" required>
                </div>

                <div class="ak-cs-field">
                    <label class="ak-cs-label" for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="ak-cs-input" placeholder="(123) 456-7890">
                </div>

                <div class="ak-cs-field">
                    <label class="ak-cs-label" for="inquiryType">Inquiry Type</label>
                    <select id="inquiryType" name="inquiryType" class="ak-cs-select" required>
                        <option value="" disabled selected>Select an option</option>
                        <option value="Short Sale">Short Sale</option>
                        <option value="Loan Modification">Loan Modification</option>
                        <option value="Forbearance">Forbearance</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="ak-cs-field full-width">
                    <label class="ak-cs-label" for="message">Your Message</label>
                    <textarea id="message" name="message" class="ak-cs-textarea" placeholder="Please provide details about your situation and how we can help..." required></textarea>
                </div>

                <div class="ak-cs-field full-width" style="margin: 20px 0;">
                    <div class="h-captcha" data-sitekey="65e2320c-1cfc-47f0-bc9c-63d095f82a28"></div>
                </div>

                <div class="ak-cs-submit-wrapper">
                    <button type="submit" class="ak-cs-submit">
                        Send Message
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </div>
            </form>

            <p class="ak-cs-privacy">
                Your information is secure and will never be shared with third parties.
                By submitting this form, you agree to our <a href="privacy_policy.html">Privacy Policy</a>.
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
