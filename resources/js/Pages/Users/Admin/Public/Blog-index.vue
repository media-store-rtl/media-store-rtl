<script setup>
import { computed,ref} from 'vue';
import Header from '@/Pages/Users/Buyer/header.vue';
import Footer from '@/Pages/Users/Buyer/footer.vue';
import { Link, usePage, useForm } from '@inertiajs/vue3';
import moment from "moment-jalaali";
import fa from "moment/src/locale/fa";


const errors = computed(() => usePage().props.errors);

const props = defineProps({
    users:Object,blogs:Object,ids:Object,statuses:Object,subjects:Object,wallet:Number,
    cartNumber:Number,cartPrice:Number,cartCount:Number,cartDiscount:Number,cartCoupon:Number,
    cartTotal:Number,notifications:Object,companies:Object,descriptions:Object,alert:Object
    ,cart:Object
});

const getPageUrl = (baseUrl, page) => {
    if (typeof window !== 'undefined') {
        let queryString = window.location.search;

        // حذف پارامتر page از URL قبلی
        queryString = queryString.replace(/(\?|&)page=\d+/, '');

        // ساخت URL جدید با پارامتر page جدید
        let newUrl = `${baseUrl}?page=${page}${queryString ? '&' + queryString.substring(1) : ''}`;
        return newUrl;
    }
    return `${baseUrl}?page=${page}`; // در محیط سرور فقط این URL بدون query string
};
const openMenu = ref(null);
const publishTarget = ref(null);
const showPublishModal = ref(false);
const publishForm = useForm({ channels: [], caption: '' });

const openPublishModal = (blog) => {
    publishTarget.value = blog;
    publishForm.reset();
    publishForm.caption = [blog.title, blog.text].filter(Boolean).join('\\n\\n').replace(/<[^>]*>/g, '').slice(0, 4096);
    showPublishModal.value = true;
    openMenu.value = null;
};

const submitPublish = () => {
    if (!publishTarget.value || publishForm.channels.length === 0) return;
    publishForm.post(route('blogAdmin.social-publish', publishTarget.value.id), {
        preserveScroll: true,
        onSuccess: () => { showPublishModal.value = false; },
    });
};

const toggleMenu = (id) => {
    openMenu.value = openMenu.value === id ? null : id;
};
</script>
<template>
    <Header :cart="props.cart" :cartCount="props.cartCount" :cartDiscount="props.cartDiscount" :wallet="props.wallet"
            :cartCoupon="props.cartCoupon" :cartTotal="props.cartTotal" :alert="props.alert" :users="props.users"
            :orders="props.orders" :notifications="props.notifications" :dark="props.dark" :companies="props.companies" />
        <div class="screen-overlay"></div>
        <main class="main-wrap rtl" >
            <section class="content-main">
                <div class="row content-header">
                    <div class="d-flex col-sm-12 align-items-center">
                        <div class="content-title card-title" v-if="props.descriptions" v-html="props.descriptions.subject"></div>
                        <div style="margin-right:auto; text-align:left;">
                            <Link :href="route('blogAdmin.create')" class="btn btn-primary btn-sm rounded font-sm">ایجاد</Link>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div v-if="props.descriptions" v-html="props.descriptions.text"></div>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-body" >
                        <div class="row gx-5">
                            <div class="col-lg-12">
                                <section class="content-body p-xl-4">
                                    <div class="table-responsive" v-if="props.blogs.total > 0">
                                        <div v-if="props.blogs.total > 0" class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th scope="col">شناسه</th>
                                                    <th scope="col">ایجاد کننده</th>
                                                    <th scope="col">عنوان</th>
                                                    <th scope="col">تاریخ</th>
                                                    <th scope="col">وضعیت</th>
                                                    <th scope="col">عملیات</th>
                                                </tr>
                                            </thead>
                                            <tbody >
                                                <tr v-for="menu in props.blogs.data" :key="menu.id">
                                                    <td>{{(menu.id).toLocaleString("fa-IR")}}</td>
                                                    <td v-if="menu.user">{{menu.user.user_name}}</td>
                                                    <td>{{menu.title}}</td>
                                                    <td>
                                                        {{ moment(menu.created_at).locale("fa", fa).format('jYYYY/jM/jD HH:mm') }}
                                                    </td>
                                                    <td>
                                                        <span v-if="menu.status == 0"  class="badge badge-pill badge-soft-info"> ثبت</span>
                                                        <span v-if="menu.status == 1" class="badge badge-pill badge-soft-warning">ایجاد</span>
                                                        <span v-if="menu.status == 2"  class="badge badge-pill badge-soft-secondary">  بررسی</span>
                                                        <span v-if="menu.status == 3" class="badge badge-pill badge-soft-danger"> منقضی</span>
                                                        <span v-if="menu.status == 4" class="badge badge-pill badge-soft-success">منتشر</span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="#" @click.prevent.stop="toggleMenu(menu.id)" class="btn btn-light rounded btn-sm font-sm"> <i class="material-icons md-more_horiz"></i> </a>
                                                            <div v-if="openMenu === menu.id" class="dropdown-menu show" @click.stop>
                                                                <Link :href="route('blog.show',[menu.slug])" class="dropdown-item">نمایش</Link>
                                                                <Link :href="route('blogAdmin.show',[menu.id])" class="dropdown-item">نمایش جزئیات</Link>
                                                                <button type="button" class="dropdown-item" @click="openPublishModal(menu)">ارسال به شبکه‌های اجتماعی</button>
                                                                <Link class="dropdown-item text-danger" :href="route('blogAdmin.destroy',[menu.id])" method="delete" as="button" @finish="submitTime()">حذف</Link>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>                                                 
                                                    <div class="pagination-area mb-20 mt-20" v-if="props.blogs && props.blogs.total > 9">
                                                        <nav aria-label="Page navigation example">
                                                            <ul class="pagination justify-content-start">
                                                                <li class="page-item" :class="{ disabled: !props.blogs.prev_page_url || props.blogs.current_page === 1 }" >
                                                                    <Link class="page-link" :href=" props.blogs.prev_page_url && props.blogs.current_page > 1 ? props.blogs.prev_page_url : ''" preserve-scroll preserve-state :aria-disabled="props.blogs.current_page === 1">
                                                                        <i class="material-icons md-chevron_right"></i>
                                                                    </Link>
                                                                </li>
                                                                <li class="page-item" :class="{ active: props.blogs.current_page === 1 }">
                                                                    <Link class="page-link" :href="getPageUrl(props.blogs.first_page_url, 1)" preserve-scroll preserve-state >1</Link>
                                                                </li>
                                                                <li class="page-item" v-if="props.blogs.current_page > 4">
                                                                    <span class="page-link dot">...</span>
                                                                </li>
                                                                <template v-for="i in 5" :key="i">
                                                                    <li class="page-item" v-if=" props.blogs.current_page - 3 + i > 1 && props.blogs.current_page - 3 + i < props.blogs.last_page" :class="{ active: props.blogs.current_page === props.blogs.current_page - 3 + i }">
                                                                        <Link class="page-link" :href="getPageUrl(props.blogs.path, props.blogs.current_page - 3 + i)" preserve-scroll preserve-state >
                                                                            {{ props.blogs.current_page - 3 + i }}
                                                                        </Link>
                                                                    </li>
                                                                <style scoped>
.social-publish-backdrop{position:fixed;inset:0;z-index:2000;background:rgba(15,23,42,.55);display:flex;align-items:center;justify-content:center;padding:1rem}
.social-publish-dialog{width:min(560px,100%);background:#fff;border-radius:16px;padding:1.5rem;box-shadow:0 20px 60px rgba(0,0,0,.2);direction:rtl}
.social-publish-dialog textarea{resize:vertical}
</style>
</template>

                                                                <li class="page-item" v-if="props.blogs.current_page < props.blogs.last_page - 3">
                                                                    <span class="page-link dot">...</span>
                                                                </li>
                                                                <li class="page-item" v-if="props.blogs.last_page !== 1" :class="{ active: props.blogs.current_page === props.blogs.last_page }">
                                                                    <Link class="page-link" :href="getPageUrl(props.blogs.path, props.blogs.last_page)" preserve-scroll preserve-state>
                                                                        {{ props.blogs.last_page }}
                                                                    </Link>
                                                                </li>
                                                                <li class="page-item" :class="{ disabled:!props.blogs.next_page_url || props.blogs.current_page === props.blogs.last_page,}">
                                                                    <Link class="page-link" :href="props.blogs.next_page_url && props.blogs.current_page < props.blogs.last_page
                                                                                ? props.blogs.next_page_url: ''"preserve-scroll preserve-state :aria-disabled="props.blogs.current_page === props.blogs.last_page">
                                                                        <i class="material-icons md-chevron_left"></i>
                                                                    </Link>
                                                                </li>
                                                            </ul>
                                                        </nav>
                                                    </div>
                                            </tbody>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <p>گزینه ای یافت نشد.</p>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <div v-if="showPublishModal" class="social-publish-backdrop" @click.self="showPublishModal = false">
            <div class="social-publish-dialog" role="dialog" aria-modal="true" aria-labelledby="blog-publish-title">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 id="blog-publish-title" class="mb-0">انتشار مقاله در شبکه‌های اجتماعی</h5>
                    <button type="button" class="btn-close" aria-label="بستن" @click="showPublishModal = false"></button>
                </div>
                <p class="text-muted small mb-3">{{ publishTarget?.title }}</p>
                <label class="form-label fw-bold">شبکه‌های مقصد</label>
                <div class="d-flex flex-wrap gap-3 mb-3">
                    <label class="form-check"><input class="form-check-input" type="checkbox" value="telegram" v-model="publishForm.channels"> تلگرام</label>
                    <label class="form-check"><input class="form-check-input" type="checkbox" value="instagram" v-model="publishForm.channels"> اینستاگرام</label>
                </div>
                <label class="form-label fw-bold" for="blog-social-caption">متن انتشار</label>
                <textarea id="blog-social-caption" v-model="publishForm.caption" class="form-control" rows="6" maxlength="4096"></textarea>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">تصویر اصلی مقاله در صورت وجود همراه پست ارسال می‌شود.</small>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light" @click="showPublishModal = false">انصراف</button>
                        <button type="button" class="btn btn-primary" :disabled="publishForm.processing || !publishForm.channels.length || !publishForm.caption.trim()" @click="submitPublish">
                            {{ publishForm.processing ? 'در حال ارسال...' : 'انتشار' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <Footer :companies="props.companies" />
</main>
</template>

