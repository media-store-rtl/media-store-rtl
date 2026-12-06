<script setup>
import { computed } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import Header from '@/Pages/Users/Buyer/header.vue';
import Footer from '@/Pages/Users/Buyer/footer.vue';

const props = defineProps({
    orders: Object,
    users: Object,
    cartPrice: Object,
    cartCount: Object,
    cartDiscount: Object,
    cartCoupon: Object,
    cartTotal: Object,
    companies: Object,
    descriptions: Object,
    alert: Object,
    socials: Object,
    menus: Object,
    wallet: Number,
    cart: Object,
});

const menuOptions = computed(() => props.menus?.[0]?.children ?? []);
const statusOptions = [
    { value: 0, label: 'ثبت', tone: 'secondary' },
    { value: 1, label: 'در انتظار', tone: 'warning' },
    { value: 2, label: 'در حال بررسی', tone: 'info' },
    { value: 3, label: 'منقضی', tone: 'danger' },
    { value: 4, label: 'منتشر شده', tone: 'success' },
];

const form = useForm({
    id: props.socials.id,
    title: props.socials.title,
    tag: props.socials.tag ?? '',
    status: Number(props.socials.status),
});

const errors = computed(() => usePage().props.errors ?? {});

const submit = () => {
    form.post(route('socialAdmin.store'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="ویرایش لینک شبکه اجتماعی" />

    <Header
        :cart="props.cart"
        :cartCount="props.cartCount"
        :cartDiscount="props.cartDiscount"
        :wallet="props.wallet"
        :cartCoupon="props.cartCoupon"
        :cartTotal="props.cartTotal"
        :alert="props.alert"
        :users="props.users"
        :orders="props.orders"
        :notifications="props.notifications"
        :dark="props.dark"
        :companies="props.companies"
    />

    <main class="main-wrap rtl social-edit-page">
        <section class="content-main">
            <div class="social-edit-heading">
                <div>
                    <div class="social-edit-eyebrow">مدیریت شبکه‌های اجتماعی</div>
                    <h1>ویرایش اطلاعات شبکه اجتماعی</h1>
                    <p>عنوان، توضیحات و وضعیت این مورد را مدیریت کنید.</p>
                </div>
                <Link :href="route('socialAdmin.index')" class="social-back-link">
                    <span aria-hidden="true">→</span>
                    بازگشت به فهرست
                </Link>
            </div>

            <div class="social-edit-layout">
                <form class="social-edit-card" @submit.prevent="submit">
                    <div class="social-card-top">
                        <div class="social-card-icon" aria-hidden="true">↗</div>
                        <div>
                            <h2>اطلاعات پایه</h2>
                            <p>اطلاعات نمایش و وضعیت لینک را ویرایش کنید.</p>
                        </div>
                    </div>

                    <div class="social-form-field">
                        <label for="social-title">عنوان <span>*</span></label>
                        <select
                            id="social-title"
                            v-model="form.title"
                            class="form-select social-control"
                            :class="{ 'is-invalid': errors.title }"
                        >
                            <option disabled value="">انتخاب شبکه اجتماعی</option>
                            <option
                                v-for="menu in menuOptions"
                                :key="menu.id"
                                :value="menu.id"
                            >
                                {{ menu.name }}
                            </option>
                        </select>
                        <small v-if="errors.title" class="social-field-error">{{ errors.title }}</small>
                    </div>

                    <div class="social-form-field">
                        <label for="social-tag">توضیحات یا تگ <span>*</span></label>
                        <textarea
                            id="social-tag"
                            v-model="form.tag"
                            class="form-control social-control social-textarea"
                            :class="{ 'is-invalid': errors.tag }"
                            rows="5"
                            maxlength="1000"
                            placeholder="توضیحات یا نشانی مربوط به این شبکه اجتماعی را وارد کنید..."
                        />
                        <div class="social-field-meta">
                            <small v-if="errors.tag" class="social-field-error">{{ errors.tag }}</small>
                            <small v-else>حداکثر ۱۰۰۰ نویسه</small>
                            <small>{{ form.tag.length }} / ۱۰۰۰</small>
                        </div>
                    </div>

                    <div class="social-form-field">
                        <label for="social-status">وضعیت انتشار <span>*</span></label>
                        <select
                            id="social-status"
                            v-model.number="form.status"
                            class="form-select social-control"
                            :class="{ 'is-invalid': errors.status }"
                        >
                            <option
                                v-for="item in statusOptions"
                                :key="item.value"
                                :value="item.value"
                            >
                                {{ item.label }}
                            </option>
                        </select>
                        <small v-if="errors.status" class="social-field-error">{{ errors.status }}</small>
                    </div>

                    <div class="social-edit-actions">
                        <Link :href="route('socialAdmin.index')" class="social-cancel-button">انصراف</Link>
                        <button type="submit" class="social-save-button" :disabled="form.processing">
                            <span v-if="form.processing" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            {{ form.processing ? 'در حال ذخیره...' : 'ذخیره تغییرات' }}
                        </button>
                    </div>
                </form>

                <aside class="social-edit-help">
                    <div class="social-help-mark">i</div>
                    <h3>راهنمای ویرایش</h3>
                    <ul>
                        <li>عنوان را از فهرست موجود انتخاب کنید.</li>
                        <li>در بخش توضیحات، تگ یا اطلاعات لینک را وارد کنید.</li>
                        <li>برای نمایش این مورد در سایت، وضعیت مناسب را انتخاب کنید.</li>
                    </ul>
                    <div class="social-record-id">
                        <span>شناسه رکورد</span>
                        <strong>#{{ props.socials.id }}</strong>
                    </div>
                </aside>
            </div>
        </section>
    </main>

    <Footer :companies="props.companies" />
</template>

<style scoped>
.social-edit-page { padding-bottom: 48px; }
.social-edit-heading {
    display: flex; align-items: center; justify-content: space-between; gap: 20px;
    margin: 18px 0 28px; padding: 26px 30px; border-radius: 18px;
    background: linear-gradient(120deg, #f5f8ff 0%, #fff 72%);
    border: 1px solid #e8edf5;
}
.social-edit-eyebrow { color: #64748b; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
.social-edit-heading h1 { color: #172033; font-size: 23px; font-weight: 800; margin: 0 0 7px; }
.social-edit-heading p, .social-card-top p { color: #7b8495; font-size: 13px; margin: 0; }
.social-back-link {
    display: inline-flex; align-items: center; gap: 8px; white-space: nowrap;
    color: #334155; background: #fff; border: 1px solid #e2e8f0;
    border-radius: 10px; padding: 10px 14px; font-size: 13px; font-weight: 700;
}
.social-back-link:hover { color: #2563eb; border-color: #bfdbfe; }
.social-edit-layout { display: grid; grid-template-columns: minmax(0, 1fr) 280px; gap: 22px; align-items: start; }
.social-edit-card, .social-edit-help {
    background: #fff; border: 1px solid #e8edf3; border-radius: 16px;
    box-shadow: 0 8px 28px rgba(15, 23, 42, .045);
}
.social-edit-card { padding: 28px; }
.social-card-top { display: flex; align-items: center; gap: 14px; padding-bottom: 23px; margin-bottom: 24px; border-bottom: 1px solid #edf0f4; }
.social-card-icon {
    width: 46px; height: 46px; display: grid; place-items: center; border-radius: 13px;
    color: #2563eb; background: #eff6ff; font-size: 23px; font-weight: 800;
}
.social-card-top h2 { color: #1e293b; font-size: 17px; font-weight: 800; margin: 0 0 6px; }
.social-form-field { margin-bottom: 22px; }
.social-form-field label { display: block; color: #334155; font-size: 13px; font-weight: 700; margin-bottom: 9px; }
.social-form-field label span { color: #ef4444; }
.social-control { min-height: 46px; border: 1px solid #dfe5ed; border-radius: 10px; color: #263449; font-size: 13px; box-shadow: none; }
.social-control:focus { border-color: #8bb5ff; box-shadow: 0 0 0 3px rgba(37, 99, 235, .09); }
.social-textarea { min-height: 125px; resize: vertical; padding: 13px 14px; }
.social-field-meta { display: flex; justify-content: space-between; gap: 12px; color: #94a3b8; font-size: 11px; margin-top: 7px; }
.social-field-error { color: #dc2626; font-size: 12px; }
.social-edit-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 8px; border-top: 1px solid #edf0f4; }
.social-cancel-button, .social-save-button { min-width: 120px; border-radius: 10px; padding: 11px 18px; text-align: center; font-size: 13px; font-weight: 700; }
.social-cancel-button { color: #475569; background: #f8fafc; border: 1px solid #e2e8f0; }
.social-save-button { color: #fff; background: #2563eb; border: 1px solid #2563eb; display: inline-flex; justify-content: center; align-items: center; gap: 8px; }
.social-save-button:hover:not(:disabled) { background: #1d4ed8; }
.social-save-button:disabled { opacity: .65; cursor: not-allowed; }
.social-edit-help { padding: 24px; }
.social-help-mark { width: 34px; height: 34px; display: grid; place-items: center; border-radius: 50%; color: #2563eb; background: #eff6ff; font-weight: 800; margin-bottom: 15px; }
.social-edit-help h3 { color: #1e293b; font-size: 15px; font-weight: 800; margin-bottom: 14px; }
.social-edit-help ul { padding-right: 18px; margin: 0; color: #64748b; font-size: 12px; line-height: 2.2; }
.social-record-id { display: flex; justify-content: space-between; align-items: center; margin-top: 22px; padding-top: 16px; border-top: 1px solid #edf0f4; color: #94a3b8; font-size: 12px; }
.social-record-id strong { color: #334155; direction: ltr; }
@media (max-width: 767px) {
    .social-edit-heading { align-items: flex-start; flex-direction: column; padding: 20px; }
    .social-edit-heading h1 { font-size: 19px; }
    .social-edit-layout { grid-template-columns: 1fr; }
    .social-edit-card { padding: 20px; }
    .social-edit-actions { flex-direction: column-reverse; }
    .social-cancel-button, .social-save-button { width: 100%; }
}
</style>
