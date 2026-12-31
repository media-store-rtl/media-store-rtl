<script setup>
import Header from './Header2.vue';
import Footer from './Footer2.vue';
import Seo from '@/Components/Seo.vue';

const props = defineProps({
    menus: Object,
    menu: Object,
    alert: Object,
    users: Object,
    companies: Object,
    cart: Object,
    namads: Object,
    socials: Object,
    path: String,
});

const titleSeo = 'حسابداری تحت وب و هوشمند | راهکار مالی آنلاین کسب‌وکارها';
const descriptionSeo = 'راهکار حسابداری تحت وب مدیا استور برای مدیریت آنلاین امور مالی و فرایندهای کسب‌وکار؛ همراه با امکان توسعه و اتصال قابلیت‌های هوش مصنوعی متناسب با نیاز شما.';
const keywordsSeo = 'حسابداری تحت وب، نرم افزار حسابداری آنلاین، حسابداری ابری، مدیریت مالی کسب و کار، هوش مصنوعی در حسابداری، سیستم مالی آنلاین';
</script>

<template>
    <Seo
        :title="titleSeo"
        :description="descriptionSeo"
        :keywords="keywordsSeo"
        :noIndex="false"
        type="service"
        :schema="{
            '@context': 'https://schema.org',
            '@type': 'Service',
            name: 'راهکار حسابداری تحت وب و هوشمند',
            serviceType: 'نرم‌افزار حسابداری و مدیریت مالی تحت وب',
            description: descriptionSeo,
            areaServed: 'IR',
            provider: { '@type': 'Organization', name: 'مدیا استور', url: $page.props.ziggy.url }
        }"
    />

    <Header
        :cart="props.cart"
        :alert="props.alert"
        :users="props.users"
        :companies="props.companies"
        :menus="props.menus"
        :menu="props.menu"
    />

    <main class="main accounting-sales" dir="rtl">
        <section class="accounting-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <span class="accounting-eyebrow">راهکار مالی آنلاین برای کسب‌وکارها</span>
                        <h1>حسابداری تحت وب؛ مدیریت مالی، ساده‌تر و هوشمندتر</h1>
                        <p class="accounting-lead">
                            امور مالی کسب‌وکارتان را در یک محیط آنلاین و یکپارچه مدیریت کنید.
                            راهکاری قابل توسعه که می‌تواند متناسب با فرایندهای کاری شما سفارشی‌سازی شود
                            و در صورت نیاز به ابزارهای هوش مصنوعی متصل شود.
                        </p>
                        <div class="accounting-actions">
                            <a class="btn accounting-btn-primary" href="https://accounting.web2022.ir" target="_blank" rel="noopener noreferrer">
                                مشاهده دمو
                            </a>
                            <a class="btn accounting-btn-outline" href="/accounting-plan">
                                مشاهده پلن‌های اشتراک
                            </a>
                        </div>
                        <p class="accounting-note">برای آشنایی با محیط سامانه، نسخه نمایشی را مشاهده کنید.</p>
                    </div>
                    <div class="col-lg-5">
                        <div class="accounting-hero-card">
                            <div class="accounting-card-top">
                                <span>سامانه حسابداری آنلاین</span>
                                <span class="accounting-status-dot"></span>
                            </div>
                            <div class="accounting-mock-title">مدیریت یکپارچه کسب‌وکار</div>
                            <div class="accounting-mock-grid">
                                <div><span>دسترسی</span><strong>آنلاین</strong></div>
                                <div><span>ساختار</span><strong>قابل توسعه</strong></div>
                                <div><span>راه‌اندازی</span><strong>متناسب با نیاز</strong></div>
                                <div><span>هوشمندسازی</span><strong>قابل بررسی</strong></div>
                            </div>
                            <div class="accounting-mock-line"></div>
                            <div class="accounting-mock-line short"></div>
                            <div class="accounting-mock-footer">دسترسی از طریق مرورگر وب</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container accounting-section">
            <div class="text-center accounting-section-heading">
                <span>یک راهکار متناسب با کار شما</span>
                <h2>حسابداری آنلاین برای مدیریت بهتر امور مالی</h2>
                <p>سامانه تحت وب، امکان دسترسی به اطلاعات و فرایندهای مالی را از طریق مرورگر فراهم می‌کند؛ بدون وابستگی به نصب برنامه روی یک رایانه مشخص.</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <article class="accounting-feature">
                        <div class="accounting-feature-icon">۱</div>
                        <h3>دسترسی تحت وب</h3>
                        <p>از طریق مرورگر و با اتصال اینترنت به محیط سامانه دسترسی داشته باشید.</p>
                    </article>
                </div>
                <div class="col-md-4 mb-4">
                    <article class="accounting-feature">
                        <div class="accounting-feature-icon">۲</div>
                        <h3>قابلیت توسعه</h3>
                        <p>ساختار سامانه بر اساس نیازهای کسب‌وکار قابل بررسی و سفارشی‌سازی است.</p>
                    </article>
                </div>
                <div class="col-md-4 mb-4">
                    <article class="accounting-feature">
                        <div class="accounting-feature-icon">۳</div>
                        <h3>آمادگی برای هوشمندسازی</h3>
                        <p>امکان بررسی و طراحی اتصال ابزارهای هوش مصنوعی بر اساس نیاز و فرایندهای مورد توافق وجود دارد.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="accounting-ai-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <span class="accounting-eyebrow">هوش مصنوعی، متناسب با نیاز شما</span>
                        <h2>هوشمندسازی؛ بر اساس نیاز واقعی کسب‌وکار</h2>
                        <p>
                            قابلیت‌های هوش مصنوعی به‌صورت یکسان و پیش‌فرض برای همه کسب‌وکارها در نظر گرفته نمی‌شوند.
                            ابتدا نیاز شما بررسی می‌شود و سپس امکان‌پذیری اتصال ابزارهای هوشمند،
                            تحلیل داده یا خودکارسازی فرایندها مشخص خواهد شد.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="accounting-ai-card">
                            <strong>فرایند پیشنهادی</strong>
                            <ul>
                                <li>شناخت نیاز و فرایندهای مالی</li>
                                <li>بررسی امکان فنی و امنیتی</li>
                                <li>تعیین دامنه و هزینه اجرا</li>
                                <li>پیاده‌سازی پس از تأیید شما</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container accounting-section">
            <div class="text-center accounting-section-heading">
                <span>شروع همکاری</span>
                <h2>شرایط نصب و استفاده</h2>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-3">
                    <div class="accounting-condition">
                        <h3>هزینه نصب و راه‌اندازی</h3>
                        <p>هزینه نصب، پیکربندی اولیه و راه‌اندازی سامانه جداگانه محاسبه می‌شود.</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="accounting-condition">
                        <h3>هاست و سرور</h3>
                        <p>هزینه تهیه و تمدید هاست یا سرور بر عهده مشتری است و متناسب با منابع مورد نیاز انتخاب می‌شود.</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="accounting-condition">
                        <h3>سفارشی‌سازی</h3>
                        <p>تغییرات اختصاصی، توسعه امکانات و اتصال سرویس‌های جانبی پس از بررسی، برآورد و توافق جداگانه انجام می‌شود.</p>
                    </div>
                </div>
            </div>
            <div class="accounting-final-cta text-center">
                <h2>پیش از تصمیم‌گیری، سامانه را بررسی کنید</h2>
                <p>برای مشاهده محیط نمایشی و آشنایی اولیه با راهکار حسابداری آنلاین وارد دمو شوید.</p>
                <a class="btn accounting-btn-primary" href="https://accounting.web2022.ir" target="_blank" rel="noopener noreferrer">ورود به دمو</a>
            </div>
        </section>
    </main>

    <Footer
        :companies="props.companies"
        :socials="props.socials"
        :namads="props.namads"
        :menus="props.menus"
        :path="props.path"
    />
</template>

<style scoped>
.accounting-sales { color: #263445; line-height: 2; }
.accounting-hero { padding: 90px 0 75px; background: linear-gradient(135deg, #f1f7fc 0%, #fff 58%, #edf5f5 100%); }
.accounting-eyebrow, .accounting-section-heading > span { color: #16836f; font-weight: 700; font-size: 14px; }
.accounting-hero h1 { font-size: clamp(30px, 4vw, 46px); line-height: 1.55; font-weight: 800; margin: 15px 0 18px; color: #172b42; }
.accounting-lead { font-size: 17px; color: #59697a; max-width: 650px; }
.accounting-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
.accounting-btn-primary, .accounting-btn-outline { border-radius: 9px; padding: 12px 25px; font-weight: 700; }
.accounting-btn-primary { background: #16836f; color: #fff; border: 1px solid #16836f; }
.accounting-btn-primary:hover { background: #116b5b; color: #fff; }
.accounting-btn-outline { color: #176f65; border: 1px solid #16836f; background: transparent; }
.accounting-note { color: #82909d; font-size: 13px; margin-top: 15px; }
.accounting-hero-card { background: #fff; border: 1px solid #e1eaf0; border-radius: 18px; padding: 28px; box-shadow: 0 18px 55px rgba(27, 55, 80, .09); }
.accounting-card-top, .accounting-mock-grid { display: flex; justify-content: space-between; gap: 12px; }
.accounting-card-top { color: #647487; font-size: 13px; }
.accounting-status-dot { width: 9px; height: 9px; border-radius: 50%; background: #22a889; margin-top: 9px; }
.accounting-mock-title { font-size: 21px; font-weight: 800; margin: 28px 0; color: #20354a; }
.accounting-mock-grid { display: grid; grid-template-columns: 1fr 1fr; }
.accounting-mock-grid div { background: #f5f8fa; border-radius: 10px; padding: 13px; margin-bottom: 10px; }
.accounting-mock-grid span, .accounting-mock-grid strong { display: block; }
.accounting-mock-grid span { color: #8794a0; font-size: 12px; }
.accounting-mock-grid strong { color: #29445a; font-size: 14px; }
.accounting-mock-line { height: 8px; background: #edf2f5; border-radius: 8px; margin-top: 15px; }
.accounting-mock-line.short { width: 65%; margin-top: 9px; }
.accounting-mock-footer { margin-top: 24px; color: #16836f; font-size: 12px; }
.accounting-section { padding-top: 75px; padding-bottom: 75px; }
.accounting-section-heading { max-width: 760px; margin: 0 auto 38px; }
.accounting-section-heading h2, .accounting-ai-section h2, .accounting-final-cta h2 { color: #1d344a; font-size: 29px; font-weight: 800; margin: 12px 0; }
.accounting-section-heading p, .accounting-ai-section p, .accounting-final-cta p { color: #687889; }
.accounting-feature, .accounting-condition { height: 100%; padding: 27px; border: 1px solid #e6edf1; border-radius: 14px; background: #fff; }
.accounting-feature-icon { width: 42px; height: 42px; display: grid; place-items: center; border-radius: 12px; background: #eaf5f2; color: #16836f; font-weight: 800; margin-bottom: 17px; }
.accounting-feature h3, .accounting-condition h3 { font-size: 18px; font-weight: 800; color: #263d52; margin-bottom: 10px; }
.accounting-feature p, .accounting-condition p { color: #718091; margin: 0; }
.accounting-ai-section { background: #f3f7fa; padding: 70px 0; }
.accounting-ai-card { background: #fff; border-radius: 15px; padding: 27px; border: 1px solid #e4ebf0; }
.accounting-ai-card strong { color: #1d344a; }
.accounting-ai-card ul { margin: 15px 0 0; padding-right: 20px; color: #687889; }
.accounting-final-cta { margin-top: 65px; padding: 40px 20px; border-radius: 18px; background: #f4f8f7; }
@media (max-width: 767px) {
    .accounting-hero { padding: 55px 0; }
    .accounting-hero-card { margin-top: 35px; }
    .accounting-section { padding-top: 50px; padding-bottom: 50px; }
}
</style>
