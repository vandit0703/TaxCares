
<style>
  .legacy-contact {
    background:
      radial-gradient(1000px 520px at 100% -10%, rgba(91, 124, 250, .10), transparent 60%),
      radial-gradient(900px 480px at 0% 100%, rgba(247, 151, 30, .08), transparent 55%),
      linear-gradient(180deg, var(--surface) 0%, var(--surface-soft) 100%);
  }

  .legacy-contact .display-3,
  .legacy-contact .display-4,
  .legacy-contact .heading-4 {
    font-family: var(--font-display);
    color: var(--ink);
  }

  .legacy-contact .text-bodyText,
  .legacy-contact p,
  .legacy-contact a {
    color: var(--ink-soft);
  }

  .legacy-contact .bg-softBg1 {
    background: linear-gradient(180deg, var(--surface-soft) 0%, rgba(255, 255, 255, .92) 100%);
  }

  .legacy-contact .bg-p1,
  .legacy-contact .bg-mainTextColor {
    background: var(--panel-navy) !important;
  }

  .legacy-contact .bg-s2 {
    background: linear-gradient(135deg, var(--brand-teal-start), var(--brand-teal-end)) !important;
  }

  .legacy-contact .border,
  .legacy-contact .border-p1,
  .legacy-contact .border-mainTextColor {
    border-color: var(--border-strong) !important;
  }

  .legacy-contact .col-span-12.lg\:col-span-8.lg\:col-start-3.border,
  .legacy-contact .col-span-12.lg\:col-span-8.lg\:col-start-3.grid > div,
  .legacy-contact .container.grid.grid-cols-12.gap-6.sbp-30 > div:first-child li {
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-sm);
  }

  .legacy-contact input,
  .legacy-contact textarea {
    border-radius: var(--radius-sm);
    border-color: var(--border-strong) !important;
    color: var(--ink);
  }

  .legacy-contact button {
    border-radius: var(--radius-sm);
  }
  </style>

<div class="legacy-page legacy-contact">

      <!-- Breadcrump Section Start -->
      <section class="stp-30 bg-softBg1 relative max-xxl:overflow-hidden">
   

        <img src="<?= base_url("assets/images/breadcrump_icon.png") ?>" alt="image " class="absolute bottom-0 left-[-10%] xxl:left-0 max-lg:hidden" />



        <div
          class="container grid grid-cols-12 gap-6 max-md:stp-15 relative z-10"
        >
          <div
            class="col-span-12 md:col-span-6 flex justify-center items-start flex-col"
          >
            <ul class="flex justify-start items-center gap-1 flex-wrap">
              <li>
                <a
                  href="<?= site_url('home') ?>"
                  class="flex justify-start items-center gap-1"
                >
                  <i class="ph ph-house"></i>
                  <span class="hover:text-s2 duration-300">Home</span>
                </a>
              </li>

              <li class="flex justify-start items-center gap-1">
                <i class="ph ph-caret-right"></i>
                Contact
              </li>
            </ul>

            <h1 class="display-3 pt-4">Connect With Us</h1>

            <p class="text-bodyText pt-6">
              Connect with us for expert accounting and payroll services. Reach
              out via the form or contact information below.
            </p>
          </div>
          <div
            class="col-span-12 md:col-span-6 flex justify-center items-center"
          >
          

            <img src="<?= base_url("assets/images/breadcrumb_img_21.png") ?>" alt="image " class="object-fit max-sm:max-h-[300px]" />


          </div>
        </div>
      </section>
      <!-- Breadcrump Section End -->

      <!-- Contact Section Start -->
      <section class="container grid grid-cols-12 stp-30 sbp-30">
        <div
          class="col-span-12 lg:col-span-8 lg:col-start-3 grid grid-cols-12 gap-4 lg:gap-6"
        >
          <div
            class="flex flex-col justify-start items-start p-4 lg:p-8 bg-p1 text-white w-full col-span-12 sm:col-span-4 border border-p1 hover:bg-s2 hover:text-mainTextColor hover:border-mainTextColor duration-500 group"
          >
            <div
              class="bg-white text-p1 text-2xl rounded-full p-4 group-hover:text-white group-hover:bg-mainTextColor duration-500 !leading-[0]"
            >
              <i class="ph-fill ph-envelope"></i>
            </div>
            <h4 class="heading-4 pt-5 pb-2">Chat to Sales</h4>
            <a href="mailto:accupay@gmail.com">accupay@gmail.com</a>
          </div>
          <div
            class="flex flex-col justify-start items-start p-4 lg:p-8 bg-p1 text-white w-full col-span-12 sm:col-span-4 border border-p1 hover:bg-s2 hover:text-mainTextColor hover:border-mainTextColor duration-500 group"
          >
            <div
              class="bg-white text-p1 text-2xl rounded-full p-4 group-hover:text-white group-hover:bg-mainTextColor duration-500 !leading-[0]"
            >
              <i class="ph-fill ph-phone-call"></i>
            </div>
            <h4 class="heading-4 pt-5 pb-2">Contact Us</h4>
            <a href="tel:accupay@gmail.com">+9190-8687-3345-120</a>
          </div>
          <div
            class="flex flex-col justify-start items-start p-4 lg:p-8 bg-p1 text-white w-full col-span-12 sm:col-span-4 border border-p1 hover:bg-s2 hover:text-mainTextColor hover:border-mainTextColor duration-500 group"
          >
            <div
              class="bg-white text-p1 text-2xl rounded-full p-4 group-hover:text-white group-hover:bg-mainTextColor duration-500 !leading-[0]"
            >
              <i class="ph-fill ph-map-pin"></i>
            </div>
            <h4 class="heading-4 pt-5 pb-2">Visit Our Office</h4>
            <p>4 ft, Office No. 413, Unicorn Prime Aasopalav Society,<br>Ranjit Sagar Road, Unicorn Prime, Aasopalav Society,<br>Jamnagar, Jamnagar, Gujarat, 361005</p>
          </div>
        </div>

        <div
          class="col-span-12 lg:col-span-8 lg:col-start-3 border p-4 sm:p-6 lg:p-10"
        >
          <h4 class="heading-4 pb-6">Fill the From Below</h4>

          <form onSubmit="{handleSubmit}" class="grid grid-cols-2 gap-6">
            <div class="col-span-2 sm:col-span-1">
              <input
                type="text"
                placeholder="First Name"
                class="placeholder:text-bodyText py-4 px-8 border w-full"
                required
              />
            </div>
            <div class="col-span-2 sm:col-span-1">
              <input
                type="text"
                placeholder="Last Name"
                class="placeholder:text-bodyText py-4 px-8 border w-full"
                required
              />
            </div>
            <div
              class="col-span-2 sm:col-span-1 py-4 px-8 border flex justify-start items-center gap-2"
            >
              <span class="text-xl text-bodyText">
                <i class="ph-fill ph-envelope"></i>
              </span>
              <input
                type="text"
                placeholder="Type email address"
                class="placeholder:text-bodyText w-full outline-none"
                required
              />
            </div>
            <div
              class="col-span-2 sm:col-span-1 py-4 px-8 border flex justify-start items-center gap-2"
            >
              <span class="text-xl text-bodyText">
                <i class="ph-fill ph-pencil-simple"></i>
              </span>
              <input
                type="text"
                placeholder="Subject"
                class="placeholder:text-bodyText w-full outline-none"
                required
              />
            </div>
            <div
              class="col-span-2 py-4 px-8 border flex justify-start items-center gap-2"
            >
              <textarea
                placeholder="Type Your message..."
                class="placeholder:text-bodyText w-full outline-none h-[200px]"
                required
              ></textarea>
            </div>
            <div
              class="col-span-2 table-checkbox flex justify-between items-center max-[400px]:flex-col max-[400px]:items-start gap-5"
            >
              <label class="flex justify-start items-center gap-2">
                <input type="checkbox" class=" " />
                <p>Subscribe to our newsletter.</p>
              </label>
              <button
                class="py-2 sm:py-3 px-4 sm:px-6 bg-p1 text-white block text-center border border-p1 hover:bg-s2 hover:border-mainTextColor hover:text-mainTextColor duration-500"
              >
                Submit
              </button>
            </div>
          </form>
        </div>
        <ToastContainer position="bottom-left" />
      </section>
      <!-- Contact Section End -->

      <!-- Office Address Section Start -->
      <section class="container grid grid-cols-12 gap-6 sbp-30">
        <div
          class="col-span-12 md:col-span-5 xl:col-span-4 flex flex-col justify-center items-start"
        >
          <h2 class="display-4 pb-5">Our Office</h2>
          <p class="text-bodyText pb-8 lg:pb-15">
            If you prefer an in-person meeting, our office is open during
            business hours.
          </p>

          <ul class="flex flex-col gap-6 lg:gap-10">
            <li class="flex justify-start items-start gap-3">
              <div
                class="bg-mainTextColor text-white text-3xl p-3 rounded-full !leading-[0]"
              >
                <i class="ph-fill ph-map-pin"></i>
              </div>
              <div class="">
                <h4 class="heading-4 pb-1">Office Address:</h4>
                <p>4 ft, Office No. 413, Unicorn Prime Aasopalav Society,<br>Ranjit Sagar Road, Unicorn Prime, Aasopalav Society,<br>Jamnagar, Jamnagar, Gujarat, 361005</p>
              </div>
            </li>

            <li class="flex justify-start items-start gap-3">
              <div
                class="bg-mainTextColor text-white text-3xl p-3 rounded-full !leading-[0]"
              >
                <i class="ph-fill ph-map-pin"></i>
              </div>
              <div class="">
                <h4 class="heading-4 pb-1">Registered Office:</h4>
                <p>4 ft, Office No. 413, Unicorn Prime Aasopalav Society,<br>Ranjit Sagar Road, Unicorn Prime, Aasopalav Society,<br>Jamnagar, Jamnagar, Gujarat, 361005</p>
              </div>
            </li>

            <li class="flex justify-start items-start gap-3">
              <div
                class="bg-mainTextColor text-white text-3xl p-3 rounded-full !leading-[0]"
              >
                <i class="ph-fill ph-map-pin"></i>
              </div>
              <div class="">
                <h4 class="heading-4 pb-1">Visit Us:</h4>
                <p>4 ft, Office No. 413, Unicorn Prime Aasopalav Society,<br>Ranjit Sagar Road, Unicorn Prime, Aasopalav Society,<br>Jamnagar, Jamnagar, Gujarat, 361005</p>
              </div>
            </li>
          </ul>
        </div>

        <div class="col-span-12 md:col-span-7 xl:col-start-6 overflow-hidden">
        

          <img src="<?= base_url("assets/images/contact_page_img.png") ?>" alt="image "   class="hover:scale-110 duration-500 w-full h-full" />

        </div>
      </section>
      <!-- Office Address Section End -->

      <!-- CTA Section Start -->
      <section
  class="relative after:absolute after:bg-mainTextColor after:bottom-0 after:right-0 after:left-0 after:h-1/2 overflow-hidden"
>
  <div
    class="container bg-p1 py-12 sm:py-20 px-4 sm:px-10 md:px-20 lg:px-40 relative z-10 wow animate__animated animate__fadeInUp"
  >
    

    <img src="<?= base_url("assets/images/sliceIcon.png") ?>" alt="image "   
    class="absolute -top-4 sm:-top-6 lg:top-0 right-0 h-[60px] sm:h-[80px] lg:h-[120px] -rotate-90" />
    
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

   