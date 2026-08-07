<style>
    .legacy-about {
        background:
            radial-gradient(1000px 520px at 100% -10%, rgba(91, 124, 250, .10), transparent 60%),
            radial-gradient(900px 460px at 0% 100%, rgba(142, 45, 226, .08), transparent 55%),
            linear-gradient(180deg, var(--surface) 0%, var(--surface-soft) 100%);
    }

    .legacy-about .display-3,
    .legacy-about .display-4,
    .legacy-about .heading-4 {
        font-family: var(--font-display);
        color: var(--ink);
    }

    .legacy-about .text-bodyText,
    .legacy-about p,
    .legacy-about a {
        color: var(--ink-soft);
    }

    .legacy-about .bg-softBg1 {
        background: linear-gradient(180deg, var(--surface-soft) 0%, rgba(255, 255, 255, .92) 100%);
    }

    .legacy-about .bg-p1 {
        background: linear-gradient(135deg, var(--brand-blue-start), var(--brand-blue-end)) !important;
    }

    .legacy-about .bg-s1,
    .legacy-about .bg-mainTextColor {
        background: var(--panel-navy) !important;
    }

    .legacy-about .bg-s2 {
        background: linear-gradient(135deg, var(--brand-teal-start), var(--brand-teal-end)) !important;
    }

    .legacy-about .border,
    .legacy-about .border-b,
    .legacy-about .border-mainTextColor,
    .legacy-about .border-strokeColor {
        border-color: var(--border-strong) !important;
    }

    .legacy-about .container .bg-white,
    .legacy-about .swiper-slide > div,
    .legacy-about .group.hover\:bg-s2,
    .legacy-about .grid.grid-cols-12.gap-6.stp-15 > div {
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-sm);
    }
    </style>

<div class="legacy-page legacy-about">

<!-- About Us Video Section Start -->
<section class="pt-24 lg:stp-30 sbp-30 bg-softBg1 relative">
    <img
        src="<?= base_url('assets/images/circleIcon.png') ?>"
        alt="image"
        class="absolute top-60 -left-20 max-lg:h-[400px] max-sm:hidden"
    />
    <img
        src="<?= base_url('assets/images/about_vector.png') ?>"
        alt="image"
        class="absolute top-36 right-0 xl:right-28 max-lg:hidden"
    />
    <div class="container pb-10">
        <ul class="flex justify-start items-center gap-1">
            <li>
                <a href="<?= site_url('home') ?>" class="flex justify-start items-center gap-1">
                    <i class="ph ph-house"></i>
                    <span class="hover:text-s2 duration-300">Home</span>
                </a>
            </li>
            <li class="flex justify-start items-center gap-1">
                <i class="ph ph-caret-right"></i> About Us
            </li>
        </ul>
    </div>
    <div class="flex justify-center items-center flex-col">
        <div class="flex justify-center items-center pb-10 lg:pb-16 xl:pb-24">
            <div class="max-w-[600px] text-center flex justify-center items-center flex-col">
                <p class="bg-p1 py-3 px-5 rounded-full text-white">About</p>
                <h1 class="display-4 pt-4 pb-6">Work with AccuPay</h1>
                <p class="text-bodyText">
                    Welcome to AccuPay, where financial excellence meets personalized
                    service. At AccuPay, we understand the intricacies of accounting
                    and payroll processing.
                </p>
            </div>
        </div>
        <div
            class="bg-[url('<?= base_url('assets/images/aboutVideoImg.png') ?>')] stp-30 sbp-30 w-[80%] h-[300px] bg-cover md:h-[400px] lg:h-[500px] xl:h-[600px] xxl:h-[800px] flex justify-center items-center z-10 relative after:absolute after:inset-0 after:bg-black/20"
        >
            <button
                class="bg-softBg1 text-s1 p-6 lg:p-6 rounded-full text-3xl lg:text-5xl hover:bg-s2 hover:text-white duration-500 relative flex justify-center items-center z-20 leading-[0] videoModalButtonOpen"
            >
                <i class="ph-fill ph-play"></i>
            </button>
        </div>
    </div>
</section>
<!-- About Us Video Section End -->

<!-- Accupay Story Section Start -->
<section class="stp-30 sbp-30">
    <div class="container grid grid-cols-12 max-lg:gap-6">
        <div class="col-span-12 md:col-span-6 lg:col-span-5 flex flex-col justify-center items-start">
            <p class="bg-p1 py-3 px-5 rounded-full text-white">Accupay Story</p>
            <h1 class="display-4 pt-4 pb-6">
                In 2012, an exciting journey began with a daring vision.
            </h1>
            <p class="uppercase text-bodyText font-medium text-base lg:text-xl">
                message from our ceo.
            </p>
            <p class="heading-4 xl:text-[32px] pt-4 pb-6">
                "A successful team requires members with complementary skill sets."
            </p>
            <div class="flex justify-start items-center gap-3">
                <img
                    src="<?= base_url('assets/images/accupay_developer.png') ?>"
                    alt="image"
                    class="rounded-full"
                />
                <div class="">
                    <p>Sa Kibb</p>
                    <p class="text-bodyText text-sm">CEO Accupay</p>
                </div>
            </div>
        </div>

        <div class="lg:col-start-7 col-span-12 md:col-span-6 flex flex-col gap-6 lg:gap-10 max-md:pt-6">
            <div class="border-b pb-6 lg:pb-10">
                <h4 class="heading-4 pb-6">Who We Are</h4>
                <p class="text-bodyText">
                    AccuPay has been at the forefront of delivering innovative
                    financial solutions. Our journey began with a vision to simplify
                    financial processes for businesses of all sizes. Today, we stand
                    proud as a trusted partner,
                </p>
            </div>
            <div class="border-b pb-6 lg:pb-10">
                <h4 class="heading-4 pb-6">Our Mission</h4>
                <p class="text-bodyText">
                    AccuPay is on a mission to empower businesses by providing
                    reliable, efficient, and innovative financial services. We strive
                    to be your go-to partner for all your accounting and payroll
                    needs, enabling you to focus on what you do best.
                </p>
            </div>
            <div class="border-b pb-6 lg:pb-10">
                <h4 class="heading-4 pb-6">Expert Team</h4>
                <p class="text-bodyText">
                    Our team of experienced professionals brings a wealth of knowledge
                    to every client interaction. From payroll processing to financial
                    advisory, we have the expertise to guide your business.
                </p>
            </div>
        </div>
    </div>
</section>
<!-- Accupay Story Section End -->

<!-- Our Core value Section Start -->
<section class="stp-30 sbp-30 bg-softBg1">
    <div class="container">
        <div class="flex justify-center items-center">
            <div class="flex justify-center items-center max-xxl:overflow-hidden">
                <div class="max-w-[700px] text-center flex justify-center items-center flex-col">
                    <p class="bg-p1 py-2 sm:py-3 px-5 rounded-full text-white">
                        Our Values
                    </p>
                    <h1 class="display-4 pt-4 pb-4 lg:pb-6">Our Values</h1>
                    <p class="text-bodyText">
                        At AccuPay, our values are the foundation of everything we do.
                        They reflect our commitment to excellence, integrity, and client
                        success.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6 stp-15">
            <div class="col-span-12 min-[450px]:col-span-6 md:col-span-3 flex justify-center items-center flex-col">
                <div class="text-6xl text-s1">
                    <i class="ph-fill ph-handshake"></i>
                </div>
                <h4 class="heading-4 pb-4 pt-3">Integrity</h4>
                <p class="pb-5 text-center">
                    We are transparent and do the right thing for the right reason
                </p>
            </div>

            <div class="col-span-12 min-[450px]:col-span-6 md:col-span-3 flex justify-center items-center flex-col">
                <div class="text-6xl text-s1">
                    <i class="ph-fill ph-check-circle"></i>
                </div>
                <h4 class="heading-4 pb-4 pt-3">Accountability</h4>
                <p class="pb-5 text-center">
                    We take ownership of outcomes and deliver on our commitments
                </p>
            </div>
            <div class="col-span-12 min-[450px]:col-span-6 md:col-span-3 flex justify-center items-center flex-col">
                <div class="text-6xl text-s1">
                    <i class="ph-fill ph-users-three"></i>
                </div>
                <h4 class="heading-4 pb-4 pt-3">Diversity</h4>
                <p class="pb-5 text-center">
                    We seek and leverage differences and unique perspectives
                </p>
            </div>
            <div class="col-span-12 min-[450px]:col-span-6 md:col-span-3 flex justify-center items-center flex-col">
                <div class="text-6xl text-s1">
                    <i class="ph-fill ph-user"></i>
                </div>
                <h4 class="heading-4 pb-4 pt-3">Customer Centricity</h4>
                <p class="pb-5 text-center">
                    We start with the customer in everything we do
                </p>
            </div>
        </div>
    </div>
</section>
<!-- Our Core value Section End -->

<!-- Award Section Start -->
<section class="stp-30 sbp-30">
    <div class="container grid grid-cols-12 gap-6">
        <div class="flex flex-col justify-star items-start col-span-12 min-[500px]:col-span-6 lg:col-span-5 max-[500px]:pb-15">
            <p class="bg-p1 py-3 px-5 rounded-full text-white">Our Awards</p>
            <h2 class="display-4 pt-3">Award & Achievement</h2>
            <div class="flex flex-col justify-end items-start lg:items-end relative w-full">
                <img
                    src="<?= base_url('assets/images/award_element.png') ?>"
                    alt="image"
                    class="absolute min-[500px]:-bottom-14 lg:bottom-0 min-[500px]:right-0 xl:right-20 bottom-0 right-4"
                />
                <p class="text-[60px] md:text-[100px] xl:text-[150px] font-bold !leading-none text-outline -rotate-12 min-[500px]:-rotate-45 min-[500px]:pt-28 pt-8 lg:pt-40">
                    Award
                </p>
                <p class="text-s1 text-[60px] md:text-[100px] xl:text-[150px] font-bold leading-none -rotate-12 min-[500px]:-rotate-45 min-[500px]:max-lg:pt-6 lg:pr-0 xl:pr-11">
                    Award
                </p>
            </div>
        </div>
        <div class="col-span-12 min-[500px]:col-span-6 lg:col-start-7 flex flex-col justify-start items-start gap-6 lg:gap-10 relative">
            <div class="flex justify-between items-center border-b pb-6 lg:pb-10 w-full group relative">
                <div class="">
                    <p class="heading-4 group-hover:text-s2 duration-500">
                        Awwwards SOTD
                    </p>
                    <p>FOR DISPLAY 2022</p>
                </div>
                <a
                    href="#"
                    class="p-3 rounded-full bg-s1 text-2xl text-white group-hover:bg-s2 duration-500 !leading-[0]"
                >
                    <i class="ph ph-arrow-up-right"></i>
                </a>
                <div class="absolute top-4 lg:top-0 left-10 xl:left-1/2 w-[150px] lg:w-[250px] bg-s2 py-10 flex flex-col justify-center items-center border border-mainTextColor group-hover:visible group-hover:opacity-100 group-hover:z-10 group-hover:translate-y-4 invisible opacity-0 -translate-y-4 duration-500">
                    <img src="<?= base_url('assets/images/award_icon.png') ?>" alt="image" />
                    <h4 class="heading-4 max-w-[100px] text-center pt-8">
                        Awwwards SOTD
                    </h4>
                </div>
            </div>
            <!-- More award items with similar structure -->
        </div>
    </div>
</section>
<!-- Award Section End -->

<!-- Counter Section Start -->
<section style="background-image: url('<?= base_url('assets/images/counter_bg.png') ?>')" class="bg-cover stp-30 sbp-30 relative">
    <div class="container text-white flex justify-between items-center gap-8 sm:gap-4 md:gap-8 lg:gap-16 max-sm:flex-col">
        <div class="text-center max-w-[280px]">
            <p class="display-4 pb-3 flex justify-center items-center">
                <span class="odometer" data-odometer-final="63">0</span>
                <span>hrs</span>
            </p>
            <p>
                Average time saved per month running payroll and HR after switching
                to Accupay.
            </p>
        </div>
        <div class="h-[120px] w-[2px] bg-white/70 mt-8 max-sm:hidden"></div>
        <div class="text-center max-w-[280px]">
            <p class="display-4 pb-3 counters flex justify-center items-center">
                <span>$</span><span class="odometer" data-odometer-final="264589">0</span>
            </p>
            <p>
                Average savings made per year running payroll and HR after switching
                to Accupay.
            </p>
        </div>
        <div class="h-[120px] w-[2px] bg-white/70 mt-8 max-sm:hidden"></div>
        <div class="text-center max-w-[280px]">
            <p class="display-4 pb-3 counters flex justify-center items-center">
                <span class="odometer" data-odometer-final="8">0</span><span>Weeks</span>
            </p>
            <p>average time it takes to switch to Accupay - and often less</p>
        </div>
    </div>
</section>
<!-- Counter Section End -->

<!-- Why Accupay Section Start -->
<section class="bg-softBg1 stp-30 sbp-30 overflow-hidden">
    <div class="container">
        <div class="flex justify-between items-end gap-6 max-lg:flex-col max-lg:items-start">
            <div class="max-w-[600px] flex justify-center items-start flex-col">
                <p class="bg-p1 py-3 px-5 rounded-full text-white">Why Accupay</p>
                <h1 class="display-4 pt-4">A platform for your global team</h1>
            </div>
            <p class="text-bodyText max-w-[500px]">
                Your dependable guide to achieving freedom from manual HR work and
                building that perfect workplace you have always aspired to build. Your
                dependable guide to achieving freedom.
            </p>
        </div>
        <div class="grid grid-cols-12 gap-6 stp-15">
            <div class="col-span-12 sm:col-span-6 lg:col-span-4 bg-white p-6 xl:py-10 xl:px-15 flex flex-col items-center border border-white group hover:border-mainTextColor duration-700 hover:bg-s2 wow animate__animated animate__fadeInUp">
                <div class="">
                    <img src="<?= base_url('assets/images/whyAccoupayCard_1.png') ?>" alt="image" />
                </div>
                <h4 class="pt-8 heading-4">
                    Hire or relocate team member with in house visa support
                </h4>
            </div>
            <!-- More why Accupay cards with similar structure -->
        </div>
    </div>
</section>
<!-- Why Accupay Section End -->

<!-- Testimonial Section Start -->
<section class="stp-30 sbp-30 relative sponsors">
    <div class="overflow-hidden">
        <img
            src="<?= base_url('assets/images/sliceIcon.png') ?>"
            alt="image"
            class="absolute top-0 right-2 -rotate-90 max-md:h-[80px]"
        />
    </div>
    <div class="container">
        <div class="flex justify-between items-end gap-6 max-lg:flex-col max-lg:items-start">
            <div class="max-w-[600px] flex justify-center items-start flex-col">
                <p class="bg-p1 py-3 px-5 rounded-full text-white">Testimonial</p>
                <h1 class="display-4 pt-4">Accupay Customer Stories</h1>
            </div>
            <p class="text-bodyText max-w-[500px]">
                Startups thrive with AccuPay. Their flexible payroll solutions have been
                instrumental in our journey, providing the support
            </p>
        </div>
    </div>
    <div class="stp-15">
        <div class="swiper testimonial-carousel">
            <div class="swiper-wrapper !flex !justify-center !items-center">
                <div class="swiper-slide">
                    <div class="border border-strokeColor p-12 flex flex-col justify-center items-center hover:bg-s2 hover:border-mainTextColor duration-700">
                        <p class="text-bodyText text-center">
                            "AccuPay's payroll solutions have transformed HR processes at
                            Retail Innovations Ltd. The user-friendly platform"
                        </p>
                        <div class="flex gap-3 pt-3">
                            <div class="">
                                <img
                                    src="<?= base_url('assets/images/testimonial10.png') ?>"
                                    alt="image"
                                    class="rounded-full"
                                />
                            </div>
                            <div class="">
                                <p class="text-lg font-medium">Isabelle McKinney</p>
                                <p>Product Manager</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- More testimonials with similar structure -->
            </div>
        </div>
    </div>
</section>
<!-- Testimonial Section End -->

<!-- Pricing Section Start -->
<section class="bg-softBg1 stp-30 sbp-30 overflow-hidden">
    <div class="container">
        <div class="flex justify-center items-center">
            <div class="text-center flex justify-center items-center flex-col">
                <div class="flex justify-center items-center">
                    <div class="max-w-[700px] text-center flex justify-center items


                                        <div class="flex justify-center items-center flex-col">
                        <p class="bg-p1 py-2 sm:py-3 px-5 rounded-full text-white wow animate__animated animate__fadeInUp">
                            Pricing
                        </p>
                        <h1 class="display-4 pt-4 pb-4 lg:pb-6 wow animate__animated animate__fadeInDown">
                            Our Pricing
                        </h1>
                        <p class="text-bodyText wow animate__animated animate__fadeInUp">
                            At Accupay, we believe in providing clear and flexible pricing
                            options tailored to your business needs.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-mainTextColor mt-8 py-3 px-6 rounded-full relative after:absolute after:bg-s2 after:top-0 after:bottom-0 after:w-1/2 after:rounded-full after:duration-500 pricingBg pricingButtonAfterLeft">
            <div class="relative z-10 flex gap-14 text-white">
                <button class="duration-500 pricingTabLinks pricingButtonActive">
                    Monthly
                </button>
                <button class="duration-500 pricingTabLinks">Yearly</button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6 stp-15">
        <div class="col-span-12 md:col-span-6 lg:col-span-4 p-6 sm:p-10 border border-strokeColor hover:border-mainTextColor flex flex-col justify-start items-start bg-white hover:bg-s2 duration-700 group relative wow animate__animated animate__fadeInUp" data-wow-duration="1.3s">
            <div class="p-4 bg-softBg group-hover:bg-mainTextColor duration-500 border group-hover:text-white text-4xl leading-[0] border-strokeColor group-hover:border-mainTextColor rounded-full">
                <i class="ph ph-chart-donut"></i>
            </div>
            <h3 class="heading-3 pt-5 pb-4">Basic Plan</h3>
            <p class="text-bodyText pb-8">
                Hire employees in 100+ countries where you don't have entities
            </p>
            <p class="pb-6">
                <span class="display-4"> $<span class="monthlyPrice">10</span> </span>
                <span class="text-bodyText">- monthly</span>
            </p>
            <ul class="text-bodyText flex flex-col gap-5 pb-8">
                <li class="inline-flex gap-3 justify-start items-center">
                    <i class="ph-fill ph-check-circle text-p1 group-hover:text-mainTextColor duration-500 leading-[0] flex justify-center items-center text-2xl"></i>
                    Accurate and Timely
                </li>
                <li class="inline-flex gap-3">
                    <i class="ph-fill ph-check-circle text-p1 group-hover:text-mainTextColor duration-500 leading-[0] flex justify-center items-center text-2xl"></i>
                    Basic Financial Records
                </li>
                <li class="inline-flex gap-3">
                    <i class="ph-fill ph-check-circle text-p1 group-hover:text-mainTextColor duration-500 leading-[0] flex justify-center items-center text-2xl"></i>
                    Starting at $X per month
                </li>
            </ul>
            <a href="<?= site_url('contact') ?>" class="py-4 w-full text-white font-medium bg-s1 rounded-full flex justify-center items-center gap-3 group-hover:bg-mainTextColor">
                Get Started <i class="ph ph-arrow-right text-xl leading-[0]"></i>
            </a>
        </div>
        
        <div class="col-span-12 md:col-span-6 lg:col-span-4 p-6 sm:p-10 border border-strokeColor hover:border-mainTextColor flex flex-col justify-start items-start bg-white hover:bg-s2 duration-700 group relative wow animate__animated animate__fadeInUp" data-wow-duration="1.3s" data-wow-delay=".2s">
            <div class="absolute top-9 py-1 right-4 uppercase text-[13px] text-white bg-s1 rotate-90 px-4 flex justify-center items-center">
                <p class="pr-2">popular</p>
                <span class="rotate-90 text-7xl !leading-none absolute right-0 pb-16 group-hover:text-s2 duration-700">
                    <i class="ph-fill ph-caret-down"></i>
                </span>
            </div>
            <div class="p-4 bg-softBg group-hover:bg-mainTextColor duration-500 border group-hover:text-white text-4xl border-strokeColor group-hover:border-mainTextColor rounded-full leading-[0]">
                <i class="ph ph-airplane-tilt"></i>
            </div>
            <h3 class="heading-3 pt-5 pb-4">Standard Plan</h3>
            <p class="text-bodyText pb-8">
                All packages come with mention any additional benefits, features,
            </p>
            <p class="pb-6">
                <span class="display-4"> $ <span class="monthlyPrice">20</span> </span>
                <span class="text-bodyText">- monthly</span>
            </p>
            <ul class="text-bodyText flex flex-col gap-5 pb-8">
                <li class="inline-flex gap-3">
                    <i class="ph-fill ph-check-circle text-p1 group-hover:text-mainTextColor duration-500 leading-[0] flex justify-center items-center text-2xl"></i>
                    Payroll Processing
                </li>
                <li class="inline-flex gap-3">
                    <i class="ph-fill ph-check-circle text-p1 group-hover:text-mainTextColor duration-500 leading-[0] flex justify-center items-center text-2xl"></i>
                    Full Bookkeeping
                </li>
                <li class="inline-flex gap-3">
                    <i class="ph-fill ph-check-circle text-p1 group-hover:text-mainTextColor duration-500 leading-[0] flex justify-center items-center text-2xl"></i>
                    Tax Preparation
                </li>
            </ul>
            <a href="<?= site_url('contact') ?>" class="py-4 w-full text-white font-medium bg-s1 rounded-full flex justify-center items-center gap-3 group-hover:bg-mainTextColor">
                Get Started <i class="ph ph-arrow-right text-xl leading-[0]"></i>
            </a>
        </div>
        
        <div class="col-span-12 md:col-span-6 lg:col-span-4 p-6 sm:p-10 border border-strokeColor hover:border-mainTextColor flex flex-col justify-start items-start bg-white hover:bg-s2 duration-700 group relative wow animate__animated animate__fadeInUp" data-wow-duration="1.3s" data-wow-delay=".4s">
            <div class="p-4 bg-softBg group-hover:bg-mainTextColor duration-500 border group-hover:text-white text-4xl border-strokeColor group-hover:border-mainTextColor rounded-full leading-[0]">
                <i class="ph ph-rocket-launch"></i>
            </div>
            <h3 class="heading-3 pt-5 pb-4">Premium Plan</h3>
            <p class="text-bodyText pb-8">
                Explore our case studies to see how businesses like yours have benefited
            </p>
            <p class="pb-6">
                <span class="display-4"> $<span class="monthlyPrice">40</span> </span>
                <span class="text-bodyText">- monthly</span>
            </p>
            <ul class="text-bodyText flex flex-col gap-5 pb-8">
                <li class="inline-flex gap-3">
                    <i class="ph-fill ph-check-circle text-p1 group-hover:text-mainTextColor duration-500 leading-[0] flex justify-center items-center text-2xl"></i>
                    Full Bookkeeping
                </li>
                <li class="inline-flex gap-3">
                    <i class="ph-fill ph-check-circle text-p1 group-hover:text-mainTextColor duration-500 leading-[0] flex justify-center items-center text-2xl"></i>
                    Tax Preparation
                </li>
                <li class="inline-flex gap-3">
                    <i class="ph-fill ph-check-circle text-p1 group-hover:text-mainTextColor duration-500 leading-[0] flex justify-center items-center text-2xl"></i>
                    Financial Advisory
                </li>
            </ul>
            <a href="<?= site_url('contact') ?>" class="py-4 w-full text-white font-medium bg-s1 rounded-full flex justify-center items-center gap-3 group-hover:bg-mainTextColor">
                Get Started <i class="ph ph-arrow-right text-xl leading-[0]"></i>
            </a>
        </div>
    </div>
</section>
<!-- Pricing Section End -->

<!-- Got Questions Section Start -->
<section class="sbp-30 stp-30">
    <div class="container">
        <div class="flex justify-center items-center">
            <div class="flex justify-center items-center max-xxl:overflow-hidden">
                <div class="max-w-[700px] text-center flex justify-center items-center flex-col">
                    <p class="bg-p1 py-2 sm:py-3 px-5 rounded-full text-white">
                        Contact
                    </p>
                    <h1 class="display-4 pt-4 pb-4 lg:pb-6">
                        Questions? Meet Ansawer
                    </h1>
                    <p class="text-bodyText">
                        Startups thrive with AccuPay. Their flexible payroll solutions
                        have been instrumental in our journey, providing the support
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6 stp-15">
            <div class="col-span-12 min-[450px]:col-span-6 md:col-span-3">
                <div class="flex justify-center items-center flex-col">
                    <div class="text-7xl text-s1">
                        <i class="ph-fill ph-binoculars"></i>
                    </div>
                    <h4 class="heading-4 pb-4 pt-3">Compare Accupay</h4>
                    <p class="pb-5 text-center">
                        Explore how AccuPay stands out. Check our comparison.
                    </p>
                    <a href="#" class="text-s1 underline font-medium">
                        Compare Accupay
                    </a>
                </div>
            </div>
            <div class="col-span-12 min-[450px]:col-span-6 md:col-span-3">
                <div class="flex justify-center items-center flex-col">
                    <div class="text-7xl text-s1">
                        <i class="ph-fill ph-desktop"></i>
                    </div>
                    <h4 class="heading-4 pb-4 pt-3">Explore The Demo</h4>
                    <p class="pb-5 text-center">
                        Curious about our services? Request a demo to experience
                        firsthand
                    </p>
                    <a href="#" class="text-s1 underline font-medium">See Demo</a>
                </div>
            </div>
            <div class="col-span-12 min-[450px]:col-span-6 md:col-span-3">
                <div class="flex justify-center items-center flex-col">
                    <div class="text-7xl text-s1">
                        <i class="ph-fill ph-headphones"></i>
                    </div>
                    <h4 class="heading-4 pb-4 pt-3">Give Us a Ring</h4>
                    <p class="pb-5 text-center">
                        Monday through Friday from 6AM - 6PM MST
                    </p>
                    <a href="#" class="text-s1 underline font-medium">Contact</a>
                </div>
            </div>
            <div class="col-span-12 min-[450px]:col-span-6 md:col-span-3">
                <div class="flex justify-center items-center flex-col">
                    <div class="text-7xl text-s1">
                        <i class="ph-fill ph-chat-centered"></i>
                    </div>
                    <h4 class="heading-4 pb-4 pt-3">Help Centre</h4>
                    <p class="pb-5 text-center">
                        Looking for answers? Visit our Help Center for detailed guides
                    </p>
                    <a href="#" class="text-s1 underline font-medium">Help Center</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Got Questions Section End -->

<!-- CTA Section Start -->
<section class="relative after:absolute after:bg-mainTextColor after:bottom-0 after:right-0 after:left-0 after:h-1/2 overflow-hidden">
    <div class="container bg-p1 py-12 sm:py-20 px-4 sm:px-10 md:px-20 lg:px-40 relative z-10 wow animate__animated animate__fadeInUp">
        <img
            src="<?= base_url('assets/images/sliceIcon.png') ?>"
            alt="image"
            class="absolute -top-4 sm:-top-6 lg:top-0 right-0 h-[60px] sm:h-[80px] lg:h-[120px] -rotate-90"
        />
        <p class="display-3 text-center text-white !leading-[130%]">
            Make Accupay Part Of Your Work And Get Daily Update
        </p>
        <form onSubmit="{handleSubmit}" class="pt-6 sm:pt-10 relative">
            <div class="flex justify-center items-center gap-3 max-[500px]:flex-col">
                <input
                    type="text"
                    placeholder="Enter Your Email"
                    class="border border-mainTextColor outline-none bg-white py-3 sm:py-4 px-4 md:px-8 max-[500px]:w-full lg:w-2/4"
                />
                <button
                    class="border border-mainTextColor bg-s2 py-3 sm:py-4 px-4 md:px-8 font-medium"
                >
                    Subscribe Now
                </button>
            </div>
        </form>
    </div>
</section>
<!-- CTA Section End -->

</div>