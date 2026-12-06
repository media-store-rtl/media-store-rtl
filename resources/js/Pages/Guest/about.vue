<script setup>

import { computed, ref,watch,onMounted } from 'vue';
import Footer from './Footer2.vue';
import Header from './Header2.vue';
import Seo from '@/Components/Seo.vue';
import { useForm, usePage,Link } from '@inertiajs/vue3';
import swal from 'sweetalert2';

const errors = computed(() => usePage().props.errors);

const props = defineProps({
    menus: Object,socials: Object,path: String,
    time:String,companies:Object,menu: Object
    ,cart:Object,namads:Object
});




watch(() => props.alert, (val) => {
  if (val) {
    if (val.title) {
      swal.fire(val.title, val.text, val.icon);
    } else {
      swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
          toast.addEventListener('mouseenter', swal.stopTimer);
          toast.addEventListener('mouseleave', swal.resumeTimer);
        }
      }).fire({
        title: val.text,
        icon: val.icon,
      });
    }
  }
});

watch(() => errors.value, (val) => {
  if (val && Object.keys(val).length > 0) {
    Object.values(val).forEach((errMsg) => {
      swal
        .mixin({
          toast: true,
          position: "top-end",
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
          didOpen: (toast) => {
            toast.addEventListener("mouseenter", swal.stopTimer);
            toast.addEventListener("mouseleave", swal.resumeTimer);
          },
        })
        .fire({
          title: errMsg,
          icon: "error",
        });
    });
  }
});





const menus = ref([]);

if (props.menus && props.menus.length > 0) {
    props.menus.forEach((element) => {
        if (element.sections.length > 0 && element.routes.length > 0) {
            element.routes.forEach((route) => {
                if (route.name == props.path) {
                    element.sections.forEach((section) => {
                        if (section.name == 'supports') {
                            menus.value.push(element);
                        }
                    });
                }
            });
        }
    });
}



const Quickview = ref(null);
const submitQuickview = (result) =>{
    Quickview.value = result

}


// const titleSeo = ''; // عنوانی که در تب مرورگر و نتایج گوگل نمایش داده می شود


// const descriptionSeo = ''; // توضیح کوتاهی که زیر عنوان در نتایج جستجو دیده میشود


//  const keywordsSeo = ''; // کلمات کلیدی مرتبط با صفحه (موتورهای جستجوی جدید کمتر استفاده میکنند)

// const noIndexSeo = true; // دستور به موتور جستجو برای ایندکس شدن یا نشدن صفحه (مثلاً "index, follow" یا "noindex, nofollow")


</script>
<template>
    <Seo :title="'درباره مدیا استور | فناوری، حسابداری و بازارهای مالی'" :description="'آشنایی با مدیا استور؛ مجموعه‌ای فعال در حوزه فناوری اطلاعات، کسب‌وکارهای دیجیتال، حسابداری و بازارهای مالی.'" :noIndex="false" />

    <Header :companies="props.companies"  :Quickview="Quickview" :menus="props.menus" :cart="props.cart" :menu="props.menu"
        @event-submit-quickview="submitQuickview" 
     />
    <!-- <p v-if="typeof window === 'undefined'">✅ SSR رندر شد (سمت سرور)</p>
    <p v-else>👀 این فقط در مرورگر دیده میشه</p> -->
    <!--End header-->
    <main class="main pages">

        <div class="page-content pt-50">
            <div class="container">
                <div class="row">
                    <div class="col-xl-10 col-lg-12 m-auto">
                        <section class="row align-items-center mb-50">
                            <div class="col-lg-6">
                                <img  v-if="props.companies" :src="$page.props.ziggy.url+'/storage/'+props.companies.image.url" alt="" class="border-radius-15 mb-md-3 mb-lg-0 mb-sm-4" />
                            </div>
                            <div class="col-lg-6">
                                <div class="pr-25">
                                    <h2 class="mb-30" v-if="props.companies"> به {{ props.companies.name_show }} خوش آمدید </h2>
                                    <p class="mb-25" v-if="props.companies"> {{ props.companies.name_show }} مجموعه‌ای چندحوزه‌ای در زمینه فناوری، کسب‌وکارهای دیجیتال، حسابداری و بازارهای مالی است که با هدف ارائه خدمات تخصصی و راهکارهای نوآورانه شکل گرفته است.</p>
                                    <p class="mb-25" v-if="props.companies"> در {{ props.companies.name_show }} تلاش می‌کنیم با ترکیب دانش، تجربه و فناوری، پاسخ‌گوی نیازهای متنوع افراد و کسب‌وکارها باشیم. فعالیت ما از طراحی و توسعه راهکارهای دیجیتال و اجرای پروژه‌های تخصصی تا ارائه خدمات حسابداری و فعالیت‌های مرتبط با تحلیل و فناوری بازارهای مالی را در بر می‌گیرد.</p>
                                    <h3 class="mb-25">حوزه‌های فعالیت ما:</h3>
                                    <div class="mb-25">
                                        <h5>فناوری اطلاعات و کسب‌وکار دیجیتال</h5>
                                        <li>طراحی و توسعه وب‌سایت‌ها و سامانه‌های اختصاصی</li>
                                        <li>تولید نرم‌افزار و ارائه محصولات دیجیتال</li>
                                        <li>اجرای پروژه‌های تخصصی و ارتباط کارفرمایان با مجریان</li>
                                        <li>فروش قالب‌های آماده و ابزارهای دیجیتال</li>
                                        <h5 class="mt-20">حسابداری و مدیریت مالی</h5>
                                        <li>ارائه خدمات حسابداری و راهکارهای مدیریت مالی</li>
                                        <li>تهیه و تحلیل گزارش‌های مالی و توسعه ابزارهای نرم‌افزاری مالی</li>
                                        <h5 class="mt-20">بازارهای مالی و فناوری معاملاتی</h5>
                                        <li>تحلیل تکنیکال و بررسی بازارهایی مانند طلا و ارز</li>
                                        <li>توسعه ابزارهای تحلیل و معامله‌گری</li>
                                        <li>به‌کارگیری هوش مصنوعی در تحلیل داده‌های بازار</li>
                                    </div>
                                    <h3 class="mb-25">چرا ما؟</h3>
                                    <p class="mb-25" v-if="props.companies">
                                        ما باور داریم تخصص، کیفیت، شفافیت و توسعه مستمر پایه‌های اعتماد و همکاری موفق هستند. به همین دلیل در تمام حوزه‌های فعالیت، تلاش می‌کنیم راهکارهایی کاربردی، متناسب با نیاز مخاطبان و مبتنی بر فناوری‌های روز ارائه دهیم.
                                    </p>
                                    <p class="mb-25" v-if="props.companies">{{ props.companies.name_show }}
                                     مجموعه‌ای پویا برای توسعه فناوری، ارائه خدمات مالی و خلق راهکارهای هوشمند برای نیازهای امروز و فرصت‌های فرداست.
                                    </p>
                                    <div class="carausel-3-columns-cover position-relative">
                                        <div id="carausel-3-columns-arrows"></div>
                                        <div class="carausel-3-columns" id="carausel-3-columns">
                                            <!-- <img src="assets/imgs/page/about-2.png" alt="" />
                                            <img src="assets/imgs/page/about-3.png" alt="" />
                                            <img src="assets/imgs/page/about-4.png" alt="" />
                                            <img src="assets/imgs/page/about-2.png" alt="" /> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="text-center mb-50">
                            <h2 class="title style-3 mb-40">ارزش‌ها و رویکرد ما</h2>
                            <div class="row">
                                <div class="col-lg-4 col-md-6 mb-24">
                                    <div class="featured-card">
                                        <img src="assets/imgs/theme/icons/icon-1.svg" alt="" />
                                        <h4>بهترین قیمت و شرایط همکاری</h4>
                                        <p>ما تلاش می‌کنیم محصولات و خدمات را با قیمت منصفانه، کیفیت بالا و شرایط شفاف ارائه دهیم.</p>
                                        <!-- <a href="#">Read more</a> -->
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-24">
                                    <div class="featured-card">
                                        <img src="assets/imgs/theme/icons/icon-2.svg" alt="" />
                                        <h4>راهکارهای متنوع و تخصصی</h4>
                                        <p>از خدمات فناوری و توسعه نرم‌افزار تا راهکارهای حسابداری و ابزارهای مرتبط با بازارهای مالی.</p>
                                        <!-- <a href="#">Read more</a> -->
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-24">
                                    <div class="featured-card">
                                        <img src="assets/imgs/theme/icons/icon-3.svg" alt="" />
                                        <h4>نوآوری و هوشمندسازی</h4>
                                        <p>با بهره‌گیری از فناوری‌های نوین و هوش مصنوعی، به دنبال بهبود فرایندها و توسعه ابزارهای کاربردی هستیم.</p>
                                        <!-- <a href="#">بیشتر بدانید</a> -->

                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-24">
                                    <div class="featured-card">
                                        <img src="assets/imgs/theme/icons/icon-4.svg" alt="" />
                                        <h4>کیفیت و پاسخ‌گویی</h4>
                                        <p v-if="props.companies">در {{ props.companies.name_show }} کیفیت خدمات، شفافیت در همکاری و پاسخ‌گویی به نیاز مخاطبان را در اولویت قرار می‌دهیم.</p>
                                        <!-- <a href="#">بیشتر بدانید</a> -->

                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-24">
                                    <div class="featured-card">
                                        <img src="assets/imgs/theme/icons/icon-5.svg" alt="" />
                                        <h4>تخصص و اعتماد</h4>
                                        <p v-if="props.companies">هدف {{ props.companies.name_show }} ایجاد اعتماد از طریق دانش تخصصی، کیفیت خدمات و تعهد به توافق‌هاست.</p>
                                        <!-- <a href="#">بیشتر بدانید</a> -->
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-24">
                                    <div class="featured-card">
                                        <img src="assets/imgs/theme/icons/icon-6.svg" alt="" />
                                        <h4>توسعه مستمر</h4>
                                        <p v-if="props.companies">{{ props.companies.name_show }} با رصد نیازهای روز و فرصت‌های تازه، همواره در مسیر گسترش خدمات و بهبود راهکارها حرکت می‌کند.</p>
                                        <!-- <a href="#">مشاهده پیشنهادها</a> -->
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="row align-items-center mb-50">
                            <div class="row mb-50 align-items-center">
                                <div class="col-lg-7 pr-30">
                                    <img src="assets/imgs/page/about-5.png" alt="" class="mb-md-3 mb-lg-0 mb-sm-4" />
                                </div>
                                <div class="col-lg-5">
                                    <h4 class="mb-20 text-muted">عملکرد و تجربه ما</h4>
                                    <h1 class="heading-1 mb-40">همراه شما در مسیر فناوری، خدمات مالی و نوآوری</h1>
                                    <p class="mb-30" v-if="props.companies">
                                    {{ props.companies.name_show }} مجموعه‌ای چندحوزه‌ای است که در زمینه فناوری اطلاعات، کسب‌وکارهای دیجیتال، حسابداری و بازارهای مالی فعالیت می‌کند و راهکارهای تخصصی و ابزارهای نوآورانه ارائه می‌دهد.
                                    </p>
                                    <p>
                                    از توسعه سامانه‌ها و محصولات دیجیتال تا ارائه راهکارهای مالی و ابزارهای تحلیل بازار، {{ props.companies.name_show }} به دنبال ایجاد ارزش و کمک به رشد و هوشمندسازی فعالیت‌هاست.
                                    </p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 pr-30 mb-md-5 mb-lg-0 mb-sm-5">
                                    <h3 class="mb-30">ما که هستیم</h3>
                                    <p v-if="props.companies">
                                    {{ props.companies.name_show }} مجموعه‌ای فعال در حوزه فناوری اطلاعات، کسب‌وکارهای دیجیتال، حسابداری و بازارهای مالی است. ما با تکیه بر تخصص و فناوری، خدمات و راهکارهایی برای توسعه کسب‌وکارها و پاسخ‌گویی به نیازهای متنوع ارائه می‌کنیم.
                                    </p>
                                </div>
                                <div class="col-lg-4 pr-30 mb-md-5 mb-lg-0 mb-sm-5">
                                    <h3 class="mb-30">تاریخچه ما</h3>
                                    <p v-if="props.companies">
                                    مدیا استور با تمرکز بر فناوری و خدمات دیجیتال شکل گرفت و در مسیر توسعه، حوزه‌های حسابداری و بازارهای مالی و فناوری‌های مرتبط با آن‌ها را نیز به دامنه فعالیت خود افزوده است. این مسیر با نگاه توسعه‌محور و پاسخ‌گویی به نیازهای در حال تغییر ادامه دارد.
                                    </p>
                                </div>
                                <div class="col-lg-4">
                                    <h3 class="mb-30">ماموریت ما</h3>
                                    <p v-if="props.companies">
                                    ماموریت {{ props.companies.name_show }} توسعه راهکارهای تخصصی و هوشمند در حوزه فناوری، حسابداری و بازارهای مالی و فراهم‌کردن تجربه‌ای باکیفیت، شفاف و قابل اتکا برای مخاطبان است.
                                    </p>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
            <!-- <section class="container mb-50 d-none d-md-block">
                <div class="row about-count">
                     <div class="col-lg-1-5 col-md-6 text-center mb-lg-0 mb-md-5">
                        <h1 class="heading-1"><span class="count">12</span>+</h1>
                        <h4>Glorious years</h4>
                    </div>
                    <div class="col-lg-1-5 col-md-6 text-center">
                        <h1 class="heading-1"><span class="count">36</span>+</h1>
                        <h4>Happy clients</h4>
                    </div>
                    <div class="col-lg-1-5 col-md-6 text-center">
                        <h1 class="heading-1"><span class="count">58</span>+</h1>
                        <h4>Projects complete</h4>
                    </div>
                    <div class="col-lg-1-5 col-md-6 text-center">
                        <h1 class="heading-1"><span class="count">24</span>+</h1>
                        <h4>Team advisor</h4>
                    </div>
                    <div class="col-lg-1-5 text-center d-none d-lg-block">
                        <h1 class="heading-1"><span class="count">26</span>+</h1>
                        <h4>Products Sale</h4>
                    </div> 
                </div>
            </section> -->
            <!-- <div class="container">
                <div class="row">
                    <div class="col-xl-10 col-lg-12 m-auto">
                        <section class="mb-50">
                            <h2 class="title style-3 mb-40 text-center">تیم ما</h2>
                            <div class="row">
                                <div class="col-lg-4 mb-lg-0 mb-md-5 mb-sm-5">
                                    <h6 class="mb-5 text-brand">تیم ما</h6>
                                    <h1 class="mb-30">با تیم متخصص ما آشنا شوید</h1>
                                    <p class="mb-30" v-if="props.companies">
                                    تیم {{ props.companies.name_show }} متشکل از طراحان، توسعه‌دهندگان و مجریان حرفه‌ای است که با تجربه و تخصص خود، پروژه‌های دیجیتال و طراحی سایت را با بالاترین کیفیت اجرا می‌کنند.
                                    </p>
                                    <p class="mb-30">
                                    ما به کارفرمایان کمک می‌کنیم تا ایده‌های خود را به واقعیت تبدیل کنند و با ارائه پشتیبانی حرفه‌ای، تجربه‌ای مطمئن و شفاف در همکاری با مجریان فراهم می‌کنیم.
                                    </p>
                                    <a href="#" class="btn">مشاهده تمام اعضا</a>

                                </div>
                                <div class="col-lg-8">
                                     <div class="row">
                                        <div class="col-lg-6 col-md-6">
                                            <div class="team-card">
                                                <img src="assets/imgs/page/about-6.png" alt="" />
                                                <div class="content text-center">
                                                    <h4 class="mb-5">H. Merinda</h4>
                                                    <span>CEO & Co-Founder</span>
                                                    <div class="social-network mt-20">
                                                        <a href="#"><img src="assets/imgs/theme/icons/icon-facebook-brand.svg" alt="" /></a>
                                                        <a href="#"><img src="assets/imgs/theme/icons/icon-twitter-brand.svg" alt="" /></a>
                                                        <a href="#"><img src="assets/imgs/theme/icons/icon-instagram-brand.svg" alt="" /></a>
                                                        <a href="#"><img src="assets/imgs/theme/icons/icon-youtube-brand.svg" alt="" /></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="team-card">
                                                <img src="assets/imgs/page/about-8.png" alt="" />
                                                <div class="content text-center">
                                                    <h4 class="mb-5">Dilan Specter</h4>
                                                    <span>Head Engineer</span>
                                                    <div class="social-network mt-20">
                                                        <a href="#"><img src="assets/imgs/theme/icons/icon-facebook-brand.svg" alt="" /></a>
                                                        <a href="#"><img src="assets/imgs/theme/icons/icon-twitter-brand.svg" alt="" /></a>
                                                        <a href="#"><img src="assets/imgs/theme/icons/icon-instagram-brand.svg" alt="" /></a>
                                                        <a href="#"><img src="assets/imgs/theme/icons/icon-youtube-brand.svg" alt="" /></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div> -->
        </div>
    </main>
    <Footer :companies="props.companies" :socials="props.socials" :time="props.time" :menus="props.menus" :path="props.path" :namads="props.namads" />
</template>
