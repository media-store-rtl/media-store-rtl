<script setup>

import { computed,ref} from 'vue';
import { Link, useForm,usePage } from '@inertiajs/vue3';
import Header from '@/Pages/Users/Buyer/header.vue';
import Footer from '@/Pages/Users/Buyer/footer.vue';
import moment from "moment-jalaali";
import fa from "moment/src/locale/fa";
import swal from 'sweetalert2';
import Aside from '@/Components/AsideAdmin.vue';

const errors = computed(() => usePage().props.errors);

const props = defineProps({
    auth:Object,canResetPassword: Boolean,status: String,users:Object,ostans:Object,wallet:Number,
    shahrs:Object,notifications:Object,companies:Object,descriptions:Object,socials:Object,menus:Object,
    path:String,alert:Object,cart:Object,socialSettings:Object
});

var now =  new Date();

const form =  useForm({
    id:props.users.id,
    user_name:props.users.user_name,
    name:props.users.name,
    lasst_name:props.users.lasst_name,
    name_show:props.users.name_show,
    tel:props.users.tel,
    birth:props.users.profile?props.users.profile.birth:null,
    gender:props.users.profile?props.users.profile.gender:null,
    email: props.users.email,
    image:props.users.image? props.users.image.url:null,
    biography:props.users.profile?props.users.profile.biography:null,
    password: null,
    password_confirmation: null,
    socials:[],

});

const settingsForm = useForm({
    telegram_bot_token: '',
    telegram_chat_id: '',
    instagram_user_id: '',
    instagram_access_token: '',
    instagram_graph_version: props.socialSettings?.instagram_graph_version || 'v27.0',
});

const saveSocialSettings = () => settingsForm.put(route('socialAdmin.settings'), { preserveScroll: true });
const testTelegramConnection = () => useForm({}).post(route('socialAdmin.test-connection', 'telegram'), { preserveScroll: true });
const testInstagramConnection = () => useForm({}).post(route('socialAdmin.test-connection', 'instagram'), { preserveScroll: true });

const validate = (text)=>{
    swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', swal.stopTimer)
        toast.addEventListener('mouseleave', swal.resumeTimer)
    }}).fire({
        title: text,
        icon:'error',
    })
}


const submitSocial = () =>{
    form.post(route('social.store'),
    // {
    //     onFinish:() => submitTime()
    // }
    )
};

const menus = ref([]);

if (props.menus && props.menus.length > 0) {

    props.menus.forEach(element => {
        if (element.sections.length > 0 && element.routes.length > 0) {
            element.routes.forEach(route => {
                if(route.name == props.path)
                {
                    element.sections.forEach(section => {
                        if(section.name == 'socials')
                        {
                            menus.value.push(element)
                        }
                    });
                }
            });
        }
    });
}

const menu = ref([]);

    menus.value.forEach(element => {

        if(element.children.length > 0) {
            element.children.forEach(child => {
                if(child.routes.length > 0){
                    child.routes.forEach(route => {
                        if (route.name == props.path)
                        {
                            if (child.sections.length > 0)
                            {
                                child.sections.forEach(section =>
                                {
                                    if(section.name == 'socials')
                                    {
                                        menu.value.push(child)
                                    }
                                });
                            }
                        }
                    });
                }
            });
        }
    });


menu.value.forEach(social => {

    props.socials.data.forEach(element => {

        if(social.id == element.title )
        {

            if (element.link) {

                form.socials.push({link : element.link.user_id == props.users.id ? element.link.link : null ,
                    id: element.link.linkable_id ? element.link.id :null,
                social_id:element.link.linkable_id ,name:social.name,status:element.link.status})
            }
            else
            {
                form.socials.push({link : null ,id:null,social_id:element.id ,name:social.name})
            }

        }
    });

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

const toggleMenu = (id) => {
    openMenu.value = openMenu.value === id ? null : id;
};
</script>
<template>
<Header :cart="props.cart"  :roles="props.roles" :alert="props.alert" :users="props.users" :wallet="props.wallet"
        :orders="props.orders" :notifications="props.notifications" :dark="props.dark" :companies="props.companies" />

        <main class="main-wrap rtl">
            <section class="content-main">
                <div class="row content-header">
                    <div class="d-flex col-sm-12 align-items-center">
                        <div class="content-title card-title" v-if="props.descriptions" v-html="props.descriptions.subject"></div>
                        <div style="margin-right:auto; text-align:left;"><Link :href="route('socialAdmin.create')" class="btn btn-primary btn-sm rounded font-sm">ایجاد</Link>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div v-if="props.descriptions" v-html="props.descriptions.text"></div>
                    </div>
                </div>
                <div class="">
                    <div class="card-body bg-white">
                        <div class="row gx-5">
                            <Aside class="col-lg-3 border-end" />
                            <div class="col-lg-9">
                                    <section class="content-body p-xl-4">
                            <section class="social-settings-panel mb-4">
                                <div class="social-settings-heading">
                                    <div class="social-settings-heading__icon"><i class="material-icons">hub</i></div>
                                    <div>
                                        <h5 class="mb-1">اتصال به شبکه‌های اجتماعی</h5>
                                        <p class="mb-0">اطلاعات دسترسی را یک‌بار ثبت کنید تا امکان آزمایش اتصال و انتشار محتوا فراهم شود.</p>
                                    </div>
                                </div>

                                <form @submit.prevent="saveSocialSettings">
                                    <div class="social-settings-grid">
                                        <article class="social-connection-card">
                                            <div class="social-connection-card__top">
                                                <div class="social-brand social-brand--telegram"><i class="material-icons">send</i></div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1">تلگرام</h6>
                                                    <span class="social-connection-status" :class="props.socialSettings?.telegram_configured && props.socialSettings?.telegram_chat_configured ? 'is-configured' : 'is-missing'">
                                                        <span></span>{{ props.socialSettings?.telegram_configured && props.socialSettings?.telegram_chat_configured ? 'اطلاعات اتصال ثبت شده' : 'نیازمند تکمیل اطلاعات' }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="telegram-bot-token">توکن ربات (Bot Token)</label>
                                                <input id="telegram-bot-token" v-model="settingsForm.telegram_bot_token" type="password" class="form-control" autocomplete="new-password" placeholder="توکن ربات را وارد کنید">
                                                <small class="form-text text-muted">{{ props.socialSettings?.telegram_configured ? 'توکن قبلی ذخیره است؛ برای حفظ آن این فیلد را خالی بگذارید.' : 'توکن را از BotFather دریافت کنید.' }}</small>
                                                <div v-if="settingsForm.errors.telegram_bot_token" class="text-danger small mt-1">{{ settingsForm.errors.telegram_bot_token }}</div>
                                            </div>
                                            <div class="mb-0">
                                                <label class="form-label" for="telegram-chat-id">شناسه کانال یا گروه (Chat ID)</label>
                                                <input id="telegram-chat-id" v-model="settingsForm.telegram_chat_id" type="text" class="form-control" placeholder="@channel یا شناسه عددی">
                                                <small class="form-text text-muted">{{ props.socialSettings?.telegram_chat_configured ? 'شناسه قبلی ذخیره است.' : 'ربات باید به کانال یا گروه اضافه شده باشد.' }}</small>
                                                <div v-if="settingsForm.errors.telegram_chat_id" class="text-danger small mt-1">{{ settingsForm.errors.telegram_chat_id }}</div>
                                            </div>
                                            <div class="social-connection-card__actions">
                                                <button type="button" class="btn btn-outline-primary" @click="testTelegramConnection" :disabled="settingsForm.processing">
                                                    <i class="material-icons">wifi_tethering</i> آزمایش اتصال تلگرام
                                                </button>
                                            </div>
                                        </article>

                                        <article class="social-connection-card">
                                            <div class="social-connection-card__top">
                                                <div class="social-brand social-brand--instagram"><i class="material-icons">photo_camera</i></div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1">اینستاگرام</h6>
                                                    <span class="social-connection-status" :class="props.socialSettings?.instagram_configured && props.socialSettings?.instagram_user_configured ? 'is-configured' : 'is-missing'">
                                                        <span></span>{{ props.socialSettings?.instagram_configured && props.socialSettings?.instagram_user_configured ? 'اطلاعات اتصال ثبت شده' : 'نیازمند تکمیل اطلاعات' }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="instagram-user-id">شناسه حساب (Instagram User ID)</label>
                                                <input id="instagram-user-id" v-model="settingsForm.instagram_user_id" type="text" class="form-control" placeholder="شناسه عددی حساب حرفه‌ای">
                                                <small class="form-text text-muted">{{ props.socialSettings?.instagram_user_configured ? 'شناسه قبلی ذخیره است.' : 'حساب باید Professional (Business یا Creator) باشد.' }}</small>
                                                <div v-if="settingsForm.errors.instagram_user_id" class="text-danger small mt-1">{{ settingsForm.errors.instagram_user_id }}</div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="instagram-access-token">توکن دسترسی (Access Token)</label>
                                                <input id="instagram-access-token" v-model="settingsForm.instagram_access_token" type="password" class="form-control" autocomplete="new-password" placeholder="توکن دسترسی را وارد کنید">
                                                <small class="form-text text-muted">{{ props.socialSettings?.instagram_configured ? 'توکن قبلی ذخیره است؛ برای حفظ آن این فیلد را خالی بگذارید.' : 'توکن باید مجوزهای لازم برای دسترسی به حساب را داشته باشد.' }}</small>
                                                <div v-if="settingsForm.errors.instagram_access_token" class="text-danger small mt-1">{{ settingsForm.errors.instagram_access_token }}</div>
                                            </div>
                                            <div class="mb-0">
                                                <label class="form-label" for="instagram-graph-version">نسخه Graph API</label>
                                                <input id="instagram-graph-version" v-model="settingsForm.instagram_graph_version" type="text" class="form-control" placeholder="v27.0">
                                                <div v-if="settingsForm.errors.instagram_graph_version" class="text-danger small mt-1">{{ settingsForm.errors.instagram_graph_version }}</div>
                                            </div>
                                            <div class="social-connection-card__actions">
                                                <button type="button" class="btn btn-outline-primary" @click="testInstagramConnection" :disabled="settingsForm.processing">
                                                    <i class="material-icons">wifi_tethering</i> آزمایش اتصال اینستاگرام
                                                </button>
                                            </div>
                                        </article>
                                    </div>

                                    <div class="social-settings-footer">
                                        <div class="social-security-note"><i class="material-icons">lock</i><span>توکن‌ها به‌صورت رمزنگاری‌شده ذخیره می‌شوند و مقدار ذخیره‌شده در این صفحه نمایش داده نمی‌شود.</span></div>
                                        <button type="submit" class="btn btn-primary social-save-button" :disabled="settingsForm.processing">
                                            <i class="material-icons">{{ settingsForm.processing ? 'hourglass_top' : 'save' }}</i>
                                            {{ settingsForm.processing ? 'در حال ذخیره...' : 'ذخیره تنظیمات اتصال' }}
                                        </button>
                                    </div>
                                </form>
                            </section>

                                            <div class="table-responsive" v-if="props.socials.total > 0">
                                                <div v-if="props.socials.total > 0" class="table table-hover">
                                                    <thead>
                                                        <tr class="col">
                                                            <th scope="col"> شناسه</th>
                                                            <th scope="col">نام</th>
                                                            <th scope="col">تاریخ</th>
                                                            <th scope="col">بروزرسانی</th>
                                                            <th scope="col">وضعیت</th>
                                                            <th scope="col">عملیات</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody >
                                                        <tr v-for="(social,index) in props.socials.data" :key="index">
                                                            <td >{{(social.id).toLocaleString("fa-IR")}}</td>
                                                            <td >{{social.menu.name}}</td>
                                                            <td>
                                                                {{ moment(social.created_at).locale("fa", fa).format('jYYYY/jM/jD HH:mm') }}
                                                            </td>
                                                            <td>
                                                                {{ moment(social.updated_at).locale("fa", fa).format('jYYYY/jM/jD HH:mm') }}
                                                            </td>
                                                            <td>
                                                                <span v-if="social.status == 0" class="badge badge-pill badge-soft-info">ثبت</span>
                                                                <span v-if="social.status == 1" class="badge badge-pill badge-soft-warning">انتظار</span>
                                                                <span v-if="social.status == 2"  class="badge badge-pill badge-soft-secondary"> بررسی</span>
                                                                <span v-if="social.status == 3" class="badge badge-pill badge-soft-danger"> منقضی</span>
                                                                <span v-if="social.status == 4" class="badge badge-pill badge-soft-success">منتشر</span>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="dropdown">
                                                                    <a href="#" @click.prevent.stop="toggleMenu(social.id)" class="btn btn-light rounded btn-sm font-sm"> <i class="material-icons md-more_horiz"></i> </a>
                                                                    <div v-if="openMenu === social.id" class="dropdown-menu show" @click.stop>
                                                                        <Link class="dropdown-item" :href="route('socialAdmin.edit',[social.id])">ویرایش اطلاعات</Link>
                                                                        <Link class="dropdown-item text-danger" :href="route('socialAdmin.destroy',[social.id])" method="delete" as="button" :on-finish="submitTime">حذف</Link>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </div>
                                                <!-- <div class="mt-5" v-if="props.socials.total > 9">
                                                    <nav aria-label="Page navigation example">
                                                        <ul class="pagination justify-content-start">
                                                            <li :class="['page-item',link.url == null ? 'disable' :'',link.active ? 'active' : '']"
                                                            v-for="link in props.socials.links" :key="link.id" >
                                                            <Link class="page-link" :href="link.url == null ? '#' : link.url"
                                                            v-html="link.label" ></Link>
                                                            </li>
                                                        </ul>
                                                    </nav>
                                                </div> -->
                                                <div class="pagination-area mb-20 mt-20" v-if="props.socials && props.socials.total > 9">
                                                    <nav aria-label="Page navigation example">
                                                        <ul class="pagination justify-content-start">
                                                            <li class="page-item" :class="{ disabled: !props.socials.prev_page_url || props.socials.current_page === 1 }" >
                                                                <Link class="page-link" :href=" props.socials.prev_page_url && props.socials.current_page > 1 ? props.socials.prev_page_url : ''" preserve-scroll preserve-state :aria-disabled="props.socials.current_page === 1">
                                                                    <i class="material-icons md-chevron_right"></i>
                                                                </Link>
                                                            </li>
                                                            <li class="page-item" :class="{ active: props.socials.current_page === 1 }">
                                                                <Link class="page-link" :href="getPageUrl(props.socials.first_page_url, 1)" preserve-scroll preserve-state >1</Link>
                                                            </li>
                                                            <li class="page-item" v-if="props.socials.current_page > 4">
                                                                <span class="page-link dot">...</span>
                                                            </li>
                                                            <template v-for="i in 5" :key="i">
                                                                <li class="page-item" v-if=" props.socials.current_page - 3 + i > 1 && props.socials.current_page - 3 + i < props.socials.last_page" :class="{ active: props.socials.current_page === props.socials.current_page - 3 + i }">
                                                                    <Link class="page-link" :href="getPageUrl(props.socials.path, props.socials.current_page - 3 + i)" preserve-scroll preserve-state >
                                                                        {{ props.socials.current_page - 3 + i }}
                                                                    </Link>
                                                                </li>
                                                            </template>

                                                            <li class="page-item" v-if="props.socials.current_page < props.socials.last_page - 3">
                                                                <span class="page-link dot">...</span>
                                                            </li>
                                                            <li class="page-item" v-if="props.socials.last_page !== 1" :class="{ active: props.socials.current_page === props.socials.last_page }">
                                                                <Link class="page-link" :href="getPageUrl(props.socials.path, props.socials.last_page)" preserve-scroll preserve-state>
                                                                    {{ props.socials.last_page }}
                                                                </Link>
                                                            </li>
                                                            <li class="page-item" :class="{ disabled:!props.socials.next_page_url || props.socials.current_page === props.socials.last_page,}">
                                                                <Link class="page-link" :href="props.socials.next_page_url && props.socials.current_page < props.socials.last_page
                                                                            ? props.socials.next_page_url: ''"preserve-scroll preserve-state :aria-disabled="props.socials.current_page === props.socials.last_page">
                                                                    <i class="material-icons md-chevron_left"></i>
                                                                </Link>
                                                            </li>
                                                        </ul>
                                                    </nav>
                                                </div>
                                            </div>
                                            <p v-else>گزینه ای یافت نشد.</p>
                                    </section>
                                </div>
                        </div>
                    </div>
                </div>
            </section>
            <Footer :companies="props.companies" />
        </main>
</template>
\n\n<style scoped>\n.social-settings-panel{background:#fff;border:1px solid #e8edf3;border-radius:16px;padding:24px;box-shadow:0 8px 28px rgba(31,45,61,.045)}\n.social-settings-heading{display:flex;align-items:center;gap:14px;margin-bottom:22px;padding-bottom:18px;border-bottom:1px solid #edf0f4}\n.social-settings-heading__icon{width:46px;height:46px;display:grid;place-items:center;border-radius:13px;background:#eef4ff;color:#315fba}\n.social-settings-heading h5{font-size:17px;font-weight:700;color:#253247}\n.social-settings-heading p{font-size:12px;color:#7a8798}\n.social-settings-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}\n.social-connection-card{border:1px solid #e9edf2;border-radius:13px;padding:19px;background:#fcfdff}\n.social-connection-card__top{display:flex;align-items:center;gap:12px;margin-bottom:20px}\n.social-connection-card__top h6{font-size:15px;font-weight:700;color:#253247}\n.social-brand{width:40px;height:40px;border-radius:12px;display:grid;place-items:center}\n.social-brand .material-icons{font-size:21px}\n.social-brand--telegram{background:#e8f5ff;color:#168acb}\n.social-brand--instagram{background:#fff0f5;color:#c04479}\n.social-connection-status{display:inline-flex;align-items:center;gap:6px;font-size:11px}\n.social-connection-status>span{width:7px;height:7px;border-radius:50%;background:currentColor}\n.social-connection-status.is-configured{color:#16845b}\n.social-connection-status.is-missing{color:#b7791f}\n.social-connection-card .form-label{font-size:12px;font-weight:600;color:#455267;margin-bottom:7px}\n.social-connection-card .form-control{min-height:42px;border-color:#dfe5ec;border-radius:8px;font-size:13px}\n.social-connection-card .form-control:focus{border-color:#86a8e8;box-shadow:0 0 0 3px rgba(49,95,186,.09)}\n.social-connection-card .form-text{display:block;font-size:10px;line-height:1.8;margin-top:5px}\n.social-connection-card__actions{margin-top:19px;padding-top:15px;border-top:1px solid #edf0f4}\n.social-connection-card__actions .btn,.social-save-button{display:inline-flex;align-items:center;justify-content:center;gap:7px;border-radius:8px;font-size:12px;padding:9px 13px}\n.social-connection-card__actions .material-icons,.social-save-button .material-icons{font-size:17px}\n.social-settings-footer{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-top:20px;padding-top:18px;border-top:1px solid #edf0f4}\n.social-security-note{display:flex;align-items:center;gap:8px;color:#718096;font-size:11px;line-height:1.8}\n.social-security-note .material-icons{font-size:18px;color:#29936c}\n.social-save-button{min-width:190px;padding:11px 16px}\n@media(max-width:767px){.social-settings-panel{padding:16px}.social-settings-grid{grid-template-columns:1fr}.social-settings-footer{align-items:stretch;flex-direction:column}.social-save-button{width:100%}}\n</style>\n