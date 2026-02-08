<template>
    <div class="wrapper">
        <b-navbar toggleable="md" type="dark" variant="secondary">
            <router-link class="custom-navbar-brand mr-2" to="/" exact>Monument</router-link>

            <b-navbar-toggle target="nav_collapse"></b-navbar-toggle>

            <b-collapse is-nav id="nav_collapse">
                <b-navbar-nav>
                    <router-link class="nav-link" v-if="isDashboardPermitted" active-link="active" to="/dashboard">Home</router-link>
                    <li class="nav-item dropdown" v-if="isUserPermitted">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true"> <span class="nav-label ">Users</span> <span
                        ></span></a>
                        <ul class="dropdown-menu">
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/company-list" exact>Company Info.</router-link>
                            </li>
                            <li class="dropdown-submenu" v-if="isAdmin">
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/roles-list" exact>Role Management</router-link>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item custom-navbar-dropdown" @click.native.capture.stop to="#" exact>Customer Portal</router-link>
                            </li>
                            <li class="dropdown-submenu" v-if="isAdmin">
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/user-list" exact>Users Info</router-link>
                            </li>
                        </ul>
                    </li>
                    <router-link class="nav-link" v-if="isQuotesPermitted" to="/quote-list">Quotes</router-link>
                    <li class="nav-item dropdown" v-if="isOrdersPermitted">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true"> <span class="nav-label">Orders</span> <span
                        ></span></a>
                        <ul class="dropdown-menu">
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/order-list" exact>Order List</router-link>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item dropdown-toggle custom-navbar-dropdown" @click.native.capture.stop to="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Printable Forms</router-link>
                                <ul class="dropdown-menu">
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-monument-agreement" exact>Monument Agreement</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/installation-printable-form" exact>Installation Form</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-final-date" exact>Final Date Request Form</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-monument-work-order" exact>Work Order Form</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-porcelain" exact>Porcelain Form</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-monument-order-notes" exact>Monument Order Notes</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/brick-printable-form" exact>Brick Form</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-delivery-work-order" exact>Delivery-Work Order Form</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-memorial-production" exact>Memorial Production Form</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/granit-bronz-memorial-printable-form" exact>Granit Bronze Memorial Order Form</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/granit-bronz-precious-printable-form" exact>Granit Bronze Porcelain Order Form</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-order-form" exact>Order Form</router-link>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <router-link v-if="isCemeteryPermitted" class="nav-link" to="/cemetery-list" exact>Cemetery</router-link>
                    <li class="nav-item dropdown" v-if="isProductPermitted">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true"> <span class="nav-label ">Product</span> <span
                        ></span></a>
                        <ul class="dropdown-menu">
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item dropdown-toggle custom-navbar-dropdown" @click.native.capture.stop to="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" exact>Monument</router-link>
                                <ul class="dropdown-menu">
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/monuments-list" exact>Monument</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/monument-type-list" exact>Type</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/monument-color-list" exact>Color</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/monument-shape-list" exact>Shape</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/monument-side-list" exact>Side</router-link>
                                </ul>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item dropdown-toggle custom-navbar-dropdown" @click.native.capture.stop to="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" exact>Service</router-link>
                                <ul class="dropdown-menu">
                                    <router-link class="dropdown-item  custom-navbar-dropdown" to="/service-list" exact>Service</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/service-category-list" exact>Category</router-link>
                                </ul>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item dropdown-toggle custom-navbar-dropdown" @click.native.capture.stop to="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" exact>Simple Product</router-link>
                                <ul class="dropdown-menu">
                                    <router-link class="dropdown-item  custom-navbar-dropdown" to="/simple-list" exact>Simple Product</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/simple-category-list" exact>Category</router-link>
                                </ul>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item dropdown-toggle custom-navbar-dropdown" @click.native.capture.stop to="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" exact>Composite</router-link>
                                <ul class="dropdown-menu">
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/composite-list" exact>Composite</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/composite-category-list" exact>Category</router-link>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <router-link class="nav-link" to="/collaboration-list" v-if="isCollaborationPermitted">Collaboration</router-link>
                    <li class="nav-item dropdown" v-if="isProductionPermitted">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true"> <span class="nav-label ">Production</span> <span
                        ></span></a>
                        <ul class="dropdown-menu">
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/production-list" exact>Production List</router-link>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item dropdown-toggle custom-navbar-dropdown" @click.native.capture.stop to="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Daily Production</router-link>
                                <ul class="dropdown-menu">
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/picture-production-list" exact>OC Picture (Porcelain) Form</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/sandblasting-production-list" exact>Sandblasting</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/laser-production-list" exact>Laser</router-link>
                                </ul>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item dropdown-toggle custom-navbar-dropdown" @click.native.capture.stop to="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Printable Forms</router-link>
                                <ul class="dropdown-menu">
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-picture-production" exact>Porcelain Form</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-sandblasting-production" exact>Sandblasting</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-laser-production" exact>Laser</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-approval-monument" exact>Approval Monument</router-link>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown" v-if="isInstallationPermitted">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true"> <span class="nav-label">Installation</span> <span
                        ></span></a>
                        <ul class="dropdown-menu">
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/installation-list" exact>Installation List</router-link>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/weekly-schedule-list" exact>Weekly Schedule</router-link>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item dropdown-toggle custom-navbar-dropdown" @click.native.capture.stop to="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" >Daily Paperwork</router-link>
                                <ul class="dropdown-menu">
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/installation-load-list" exact>Installation Load List</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/installation-check-list" exact>Installation Check List</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/truck-load-list" exact>Truck Load List</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/installation-production-list" exact>Install Production Form</router-link>
                                </ul>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item dropdown-toggle custom-navbar-dropdown" @click.native.capture.stop to="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Printable Forms</router-link>
                                <ul class="dropdown-menu">
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-installation-load" exact>Installation Load List</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-installation-checklist" exact>Installation Check List</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-truck-load" exact>Truck Load List</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-installation-production" exact>Install Production Form</router-link>
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/printable-weekly-schedule" exact>Weekly-Schedule</router-link>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown" v-if="isPOPermitted">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true"> <span class="nav-label ">Purchasing</span> <span
                        ></span></a>
                        <ul class="dropdown-menu">
                            <li class="dropdown-submenu">
                            <!--    @click.native.capture.stop-->
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/purchase-order-list" exact>PO List</router-link>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/supplier-list" exact>Supplier Information</router-link>
                            </li>
                        </ul>
                    </li>
                    <router-link class="nav-link" v-if="isAccountingPermitted" to="/accounting-list" exact>Accounting</router-link>
                   <!-- <router-link class="nav-link" to="/company-list">Company</router-link>-->
                    <li class="nav-item dropdown" v-if="isMaintenancePermitted">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true"> <span class="nav-label ">Eq. Maintenance</span> <span
                        ></span></a>
                        <ul class="dropdown-menu">
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/equipment-list" exact>Equipment List</router-link>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/maintenance-work-order-list" exact>Work Orders</router-link>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item dropdown-toggle custom-navbar-dropdown" @click.native.capture.stop to="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Printables</router-link>
                                <ul class="dropdown-menu">
                                    <router-link class="dropdown-item custom-navbar-dropdown"  to="/printable-maintenance-work-order" exact>Work Order</router-link>
                                </ul>
                            </li>

                          <!--  <li class="dropdown-submenu">
                                <router-link class="dropdown-item dropdown-toggle custom-navbar-dropdown" to="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Work Orders</router-link>
                                <ul class="dropdown-menu">
                                    <router-link class="dropdown-item custom-navbar-dropdown" to="/truck-load-list">Truck Load List</router-link>
                                </ul>
                            </li>-->
                        </ul>
                    </li>
                    <!--<router-link class="nav-link" v-if="isDepartmentPermitted" to="/department-list">Department</router-link>
                    <b-nav-item href="#" v-if="isSettingPermitted">Setting</b-nav-item>-->

                    <li class="nav-item dropdown" v-if="isSettingPermitted">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true"> <span class="nav-label ">Setting</span> <span
                        ></span></a>
                        <ul class="dropdown-menu">
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/department-list">Department</router-link>
                            </li>
                            <li class="dropdown-submenu">
                                <router-link class="dropdown-item custom-navbar-dropdown" to="/paper-location-list">Paper Location</router-link>
                            </li>
                            <li class="dropdown-submenu">
                            <router-link class="dropdown-item custom-navbar-dropdown" to="/resource-list">Resource</router-link>
                            </li>
                        </ul>
                    </li>
                </b-navbar-nav>
            </b-collapse>
            <b-navbar-nav>
                <!--<b-nav-item @click.prevent="logoutUser" right>Logout <i class="fa fa-sign-out" aria-hidden="true"></i></b-nav-item>
                -->
                <b-nav-item-dropdown right>
                    <!-- Using 'button-content' slot -->
                    <template #button-content>
                        <i class="fa fa-user fa-lg"></i>
                        {{userInfo.name}}
                    </template>
                    <template>
                        <div class="mx-1">
                            <div class="text-center">
                            <i class="fa fa-user fa-5x"></i>
                            </div>
                        </div>
                        <div class="mx-2 text-center">
                            <div class="mx-1">
                                <label style="font-size: 14px">{{userInfo.role ? userInfo.role.title : 'Inactive'}}</label>
                            </div>
                            <div class=" mx-1">
                                <label style="font-size: 14px">{{userInfo.email? userInfo.email : ''}}</label>
                            </div>
                        </div>
                    </template>
                    <hr>
                    <div class="d-flex pt-2">
                        <div class="mx-1 w-50 pr-2 border-right">
                            <button class="dropdown-item custom-navbar-dropdown" @click.prevent="setUserProfile" v-b-modal.profile-update-modal >Profile</button>
                        </div>
                        <div class="mx-1 w-50">
                            <button class="dropdown-item custom-navbar-dropdown" @click.prevent="logoutUser">Logout</button>
                        </div>
                    </div>
                </b-nav-item-dropdown>
            </b-navbar-nav>
        </b-navbar>

        <b-modal id="profile-update-modal" title="User Profile">

            <template #modal-footer="{ ok, cancel, hide }">
                <b-button size="sm" variant="primary" @click="updateUserProfile">Update Profile</b-button>
            </template>
            <Error :errors="validationErrors" v-if="validationErrors"></Error>
            <Success :message="successMessage" v-if="successMessage"></Success>
            <div class="custom-row d-block">
                <b-form-input type="text" class="my-2" size="sm" placeholder="Name" v-model="formFields.name"></b-form-input>
                <b-form-input type="email" class="my-2" readonly size="sm" placeholder="Email" v-model="formFields.email"></b-form-input>
                <b-form-input type="password" class="my-2" size="sm" placeholder="New Password" v-model="formFields.password"></b-form-input>
                <b-form-input type="password" class="my-2" size="sm" placeholder="Confirm New Password" v-model="formFields.password_confirmation"></b-form-input>

            </div>

        </b-modal>

    </div>
</template>

<script>
    import Success from "../../Modules/Success";
    import Error from "../../Modules/Error";
    import axios from 'axios';
    import {authUser,userDetail,logoutUser,updateProfile} from "../../helpers/axios";
    export default {
        name: "NavBar",
        components: {
            Error,
            Success
        },
        data(){
            return{
                formFields:{
                    name: '',
                    email: '',
                    password:'',
                    password_confirmation:''
                },
                user: {role:{}},
                validationErrors: '',
                successMessage: '',
            }
        },
        computed:{
            userInfo:function () {
                return this.user = this.$store.state['auth'].user ? this.$store.state['auth'].user: {role:{title:''}};
            },
            isQuotesPermitted(){
                return this.$store.getters.isPermitted({resource:'Quotes',action:'read'});
            },
            isOrdersPermitted(){
                return this.$store.getters.isPermitted({resource:'Orders',action:'read'});
            },
            isCemeteryPermitted(){
                return this.$store.getters.isPermitted({resource:'Cemetery',action:'read'});
            },
            isProductPermitted(){
                return this.$store.getters.isPermitted({resource:'Products',action:'read'});
            },
            isCollaborationPermitted(){
                return this.$store.getters.isPermitted({resource:'Collaboration',action:'read'});
            },
            isProductionPermitted(){
                return this.$store.getters.isPermitted({resource:'Production',action:'read'});
            },
            isInstallationPermitted(){
                return this.$store.getters.isPermitted({resource:'Installation',action:'read'});
            },
            isAccountingPermitted(){
                return this.$store.getters.isPermitted({resource:'Accounting',action:'read'});
            },
            isPOPermitted(){
                return this.$store.getters.isPermitted({resource:'Purchasing',action:'read'});
            },
            isUserPermitted(){
                return this.$store.getters.isPermitted({resource:'User',action:'read'});
            },
            isMaintenancePermitted(){
                return this.$store.getters.isPermitted({resource:'Maintenance',action:'read'});
            },
            isDashboardPermitted(){
                return this.$store.getters.isPermitted({resource:'Dashboard',action:'read'});
            },
            isSettingPermitted(){
                return this.$store.getters.isPermitted({resource:'Setting',action:'read'});
            },
            isAdmin(){
                return this.$store.getters.isAdmin;
            },
        },
        beforeCreate(){
            if (localStorage.authUser !== undefined) {
                let payload = JSON.parse(localStorage.getItem('authUser'));
                this.$store.commit('setAuthUser', payload);
                axios.defaults.headers.common['Authorization'] = `Bearer ${ localStorage.getItem('auth_token')}`
            }
            userDetail( (response) => {
                this.user = response.data;
                let payload = {user:response.data[0],isLoggedIn:true};
                this.$store.commit('setAuthUser', payload);
                localStorage.setItem('authUser', JSON.stringify(payload));
                axios.defaults.headers.common['Authorization'] = `Bearer ${ localStorage.getItem('auth_token')}`

            },(error) => {
                console.log('Auth',error);
            });

            /*axios.get('/api/user').then((res)=>
            {
                this.user = res.data
            })*/
        },
        methods:{
            setUserProfile(){
                this.successMessage = '';
                this.validationErrors = '';
                this.formFields.id = this.user.id ? this.user.id: 0;
                this.formFields.name = this.user.name ? this.user.name: '';
                this.formFields.email = this.user.email ? this.user.email: '';
                this.formFields.password ='';
                this.formFields.password_confirmation ='';
                //console.log(image);
            },
            updateUserProfile(){
                updateProfile(this.formFields, (response) => {
                    let payload = {user:response.data,isLoggedIn:true};
                    this.$store.commit('setAuthUser', payload);
                    localStorage.setItem('authUser', JSON.stringify(payload));
                    this. validationErrors = '';
                    this.successMessage = 'Profile Successfully Updated';
                    setTimeout(()=>{this.successMessage ='';},3000);
                },(error) => {
                    if (error.response.status == 422){
                        this.successMessage = '';
                        this.validationErrors = error.response.data.errors;
                        //setTimeout(()=>{this.validationErrors ='';},3000);
                    }
                });
            },
            logoutUser(){
                logoutUser( (response) => {
                    //console.log('Auth',response);
                    let payload = {user:null,isLoggedIn:false,auth_token:null};
                    localStorage.clear();
                    this.$store.commit('setAuthUser', payload);
                    this.$router.push({ name: "Login"})
                },(error) => {
                    console.log('Auth',error);
                    let payload = {user:null,isLoggedIn:false};
                    this.$store.commit('setAuthUser', payload);
                    this.$router.push({ name: "Login"})
                });
                /*axios.post('/api/logout').then(()=>{
                    this.$router.push({ name: "Login"})
                }).catch(()=>{
                    this.$router.push({ name: "Login"})
                })*/
            }
        }
    }
</script>

<style scoped>

</style>
