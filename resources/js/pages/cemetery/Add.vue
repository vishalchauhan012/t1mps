<template>
    <div :class="hideInModal?' custom-modal-margin':''">
        <div v-if="!hideInModal">
            <h5 class="mx-2 my-1 custom-view-heading"> {{ formFields.id ? 'Edit' : 'Add'}} Cemetery</h5>
            <div class="bg-toolbar my-2 p-1">
                <Toolbar :id="formFields.id" :saveDisabled="saveDisabled"></Toolbar>
            </div>
        </div>

        <div id="cemetery">
            <div class="row m-0">

                <div class="col-md-12">

                    <div v-bind:class="[alertClasses, 'd-flex justify-content-center m-auto p-1 w-50']">{{alertMessage}}</div>

                    <div class=" border-0 bg-white rounded mx-n2 mb-2">
                       <form role="form" method="post" id="cemetery-form"
                                  enctype="multipart/form-data" ref="form">
                                <div class="card-body cemetery-form">
                                    <div class="row custom-border-bottom">
                                        <div class="col-md-4">
                                            <div class="row form-group p-1">
                                                <b-form-input hidden type="text" name="cemetery[id]"  v-model="formFields.id"></b-form-input>
                                                <label class="col-md-4 my-1">Company</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[company]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.company"></b-form-input>
                                            </div>
                                            <div class="row form-group p-1">
                                                <label  class="col-md-4  my-1">Contact First Name</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[contact_first_name]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.contact_first_name"></b-form-input>
                                            </div>
                                            <div class="row form-group p-1">
                                                <label class="col-md-4  my-1">Contact Last Name</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[contact_last_name]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.contact_last_name"></b-form-input>
                                            </div>
                                            <div class="row form-group p-1">
                                                <label class="col-md-4  my-1">Job Title </label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[job_title]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.job_title"></b-form-input>
                                            </div>
                                            <div class="row form-group p-1">
                                                <label class="col-md-4  my-1">Additional Contact</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[additional_contact]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.additional_contact"></b-form-input>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="row form-group p-1 ml-0">
                                                <label class="col-md-1  my-1">Category</label>
                                                <b-form-select
                                                        size="sm"
                                                        class="form-control form-control-sm col-md-11 custom-caret-form"
                                                        name="category_id"
                                                        :options="categories"
                                                        :disabled="hideInModal || hideinAuth"
                                                        v-model="formFields.category_id">
                                                    <!-- This slot appears above the options from 'options' prop -->
                                                    <template #first>
                                                        <b-form-select-option :value="null" disabled>Select a category</b-form-select-option>
                                                    </template>
                                                </b-form-select>
                                            </div>
                                            <div class="row form-group p-1 ml-0">
                                                <label class="col-md-1  my-1">Email</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[email]" class="form-control form-control-sm col-md-11" size="sm" v-model="formFields.email"></b-form-input>
                                            </div>
                                            <div class="row form-group p-1 ml-0">
                                                <label class="col-md-1  my-1">Web Page</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[web_page]" class="form-control form-control-sm col-md-11" size="sm" v-model="formFields.web_page"></b-form-input>
                                            </div>
                                            <div class="row form-group p-1 ml-0">
                                                <label class="col-md-1  my-1">GPS</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[gps]" class="form-control form-control-sm col-md-11" size="sm" v-model="formFields.gps"></b-form-input>
                                            </div>
                                            <div class="row form-group p-1 ml-0">
                                                <label class="col-md-1  my-1">Image</label>
                                                <b-form-file
                                                        class="col-md-11 border rounded custom-file-upload"
                                                        ref="inputFile"
                                                        placeholder="No Chosen File"
                                                        drop-placeholder="Drop file here..."
                                                        browse-text="Choose File"
                                                        :disabled="hideInModal || hideinAuth"
                                                        v-on:change="previewImage"
                                                        plain
                                                ></b-form-file>
                                            </div>
                                            <div class="row form-group p-1 ml-0">
                                                <img class="col-md-3 offset-md-1 border p-1 rounded" height=150 :src="`${imageData}`"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row custom-border-bottom">
                                        <div class="col-md-4">
                                            <div class="row form-group p-1 mr-2">
                                                <h6 class="col-md-12 my-2 custom-form-heading">Phone Numbers</h6><br><br>
                                                <label class="col-md-4  my-1">Business Phone</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[business_phone]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.business_phone"></b-form-input>
                                            </div>
                                            <div class="row form-group p-1 mr-2">
                                                <label class="col-md-4  my-1">Fax Number</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[fax_number]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.fax_number"></b-form-input>
                                            </div>
                                            <div class="row form-group p-1 mr-2">
                                                <label class="col-md-4  my-1">Home Phone</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[home_phone]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.home_phone"></b-form-input>
                                            </div>
                                            <div class="row form-group p-1 mr-2">
                                                <label class="col-md-4  my-1">Mobile Phone</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[mobile_phone]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.mobile_phone"></b-form-input>
                                            </div>
                                        </div>
                                        <div class="col-md-8 custom-border-left">
                                            <div class="row">
                                                <h6 class="col-md-12 my-2 custom-form-heading">Cemetery Regulation Info</h6><br><br>
                                                <div class="col-sm-6">
                                                    <div class="row form-group p-1">
                                                        <label class="col-md-5  my-1">Authorization for Install</label>
                                                        <b-form-select
                                                            :disabled="hideInModal || hideinAuth"
                                                            v-model="formFields.regulation.auth_for_install"
                                                            name="regulation[auth_for_install]"
                                                            class="form-control form-control-sm col-md-6 custom-caret-form ml-0"
                                                            size="sm">
                                                                <option :value=1>Yes</option>
                                                                <option :value=0>No</option>
                                                        </b-form-select>
                                                    </div>
                                                    <div class="row form-group p-1">
                                                        <label class="col-md-5  my-1">Perpetual Care Fee</label>
                                                        <Price :disable="hideInModal || hideinAuth"  :classes="hideInModal?'input-cemetery-modal':'input-cemetery'" v-model="formFields.regulation.perpetual_care_fee = regulation.perpetual_care_fee"></Price>
                                                        <!--<b-form-input type="number" :disabled="hideInModal" name="regulation[perpetual_care_fee]" class="form-control form-control-sm col-md-7" size="sm" v-model="formFields.regulation.perpetual_care_fee"></b-form-input>
                                                    --></div>
                                                    <div class="row form-group p-1">
                                                        <label class="col-md-5  my-1">Flagging Fee</label>
                                                        <Price :disable="hideInModal || hideinAuth"  :classes="hideInModal?'input-cemetery-modal':'input-cemetery'" v-model="formFields.regulation.flagging_fee = regulation.flagging_fee"></Price>
                                                        <!--<b-form-input type="number" :disabled="hideInModal" name="regulation[flagging_fee]" class="form-control form-control-sm col-md-7" size="sm" v-model="formFields.regulation.flagging_fee"></b-form-input>
                                                    --></div>
                                                    <div class="row form-group p-1">
                                                        <label class="col-md-5  my-1">Setting Fee</label>
                                                        <Price :disable="hideInModal || hideinAuth"  :classes="hideInModal?'input-cemetery-modal':'input-cemetery'" v-model="formFields.regulation.setting_fee = regulation.setting_fee"></Price>
                                                        <!--<b-form-input type="number" :disabled="hideInModal" name="regulation[setting_fee]" class="form-control form-control-sm col-md-7" size="sm" v-model="formFields.regulation.setting_fee"></b-form-input>
                                                   --> </div>
                                                    <div class="row form-group p-1">
                                                        <label class="col-md-5  my-1">Miscellaneous Fee</label>
                                                        <Price :disable="hideInModal || hideinAuth"  :classes="hideInModal?'input-cemetery-modal':'input-cemetery'" v-model="formFields.regulation.mis_fee = regulation.mis_fee"></Price>
                                                       <!-- <b-form-input type="number" :disabled="hideInModal" name="regulation[mis_fee]" class="form-control form-control-sm col-md-7" size="sm" v-model="formFields.regulation.mis_fee"></b-form-input>
                                                    --></div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="row form-group p-1">
                                                        <label class="col-md-6  my-1">Authorization for Install Customer</label>
                                                        <b-form-select
                                                                :disabled="hideInModal || hideinAuth"
                                                                v-model="formFields.regulation.auth_for_install_customer = regulation.auth_for_install_customer"
                                                                name="regulation[auth_for_install_customer]"
                                                                class="form-control form-control-sm col-md-6 custom-caret-form"
                                                                size="sm">
                                                            <option :value=1>Yes</option>
                                                            <option :value=0>No</option>
                                                        </b-form-select>
                                                    </div>
                                                    <div class="row form-group p-1">
                                                        <label class="col-md-4  my-1">Cemeteries Style</label>
                                                        <b-form-input :disabled="hideInModal || hideinAuth" type="text" name="regulation[cemeteries_style]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.regulation.cemeteries_style = regulation.cemeteries_style"></b-form-input>
                                                    </div>
                                                    <div class="row form-group p-1">
                                                        <label class="col-md-4  my-1">Apron Size</label>
                                                        <b-form-input :disabled="hideInModal || hideinAuth" type="text" name="regulation[apron_size]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.regulation.apron_size = regulation.apron_size"></b-form-input>
                                                    </div>
                                                    <div class="row form-group p-1">
                                                        <label class="col-md-4  my-1">Mont Single Size</label>
                                                        <b-form-input :disabled="hideInModal|| hideinAuth" type="text" name="regulation[mont_single_size]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.regulation.mont_single_size = regulation.mont_single_size"></b-form-input>
                                                    </div>
                                                    <div class="row form-group p-1">
                                                        <label class="col-md-4  my-1">Mont Double Size</label>
                                                        <b-form-input :disabled="hideInModal || hideinAuth" type="text" name="regulation[mont_double_size]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.regulation.mont_double_size = regulation.mont_double_size"></b-form-input>
                                                    </div>
                                                    <div class="row form-group p-1">
                                                        <label class="col-md-4  my-1">Grave Size</label>
                                                        <b-form-input :disabled=" hideInModal || hideinAuth" type="text" name="regulation[grave_size]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.regulation.grave_size = regulation.grave_size"></b-form-input>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="row form-group p-1 mr-2">
                                                <h6 class="col-md-4 mt-3 custom-form-heading">Address</h6><br><br>
                                                <button :disabled="hideInModal || hideinAuth" type="button" class="col-md-8 view-larger-map btn btn-link text-left"
                                                        id="mps-map-link" @click="openMap">
                                                    <img src="/images/maps.png" width="50" height="auto">
                                                    Click to Map
                                                </button>
                                            </div>
                                            <div class="row form-group p-1 mr-2">
                                                <label class="col-md-4  my-1">Street</label>
                                                <b-form-textarea
                                                        rows="2"
                                                        class="form-control form-control-sm col-md-8"
                                                        size="sm"
                                                        name="cemetery[street]"
                                                        :disabled="hideInModal || hideinAuth"
                                                        v-model="formFields.street"
                                                        no-resize
                                                ></b-form-textarea>
                                            </div>
                                            <div class="row form-group p-1 mr-2">
                                                <label class="col-md-4  my-1">City</label>
                                                <b-form-select
                                                        size="sm"
                                                        class="form-control form-control-sm col-md-8 custom-caret-form"
                                                        name="cemetery[city_id]"
                                                        :options="cities"
                                                        :disabled="hideInModal || hideinAuth"
                                                        v-model="formFields.city_id">
                                                    <!-- This slot appears above the options from 'options' prop -->
                                                    <template #first>
                                                        <b-form-select-option :value="null" disabled>Select a city</b-form-select-option>
                                                    </template>
                                                </b-form-select>
                                            </div>
                                            <div class="row form-group p-1 mr-2">
                                                <label class="col-md-4  my-1">State / Province</label>
                                                <b-form-select
                                                        size="sm"
                                                        class="form-control form-control-sm col-md-8 custom-caret-form"
                                                        name="cemetery[state_id]"
                                                        :options="states"
                                                        :disabled="hideInModal || hideinAuth"
                                                        v-model="formFields.state_id">
                                                    <!-- This slot appears above the options from 'options' prop -->
                                                    <template #first>
                                                        <b-form-select-option :value="null" disabled>Select a state</b-form-select-option>
                                                    </template>
                                                </b-form-select>
                                            </div>
                                            <div class="row form-group p-1 mr-2">
                                                <label class="col-md-4  my-1">Zip/Postal Code</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[zip_code]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.zip_code"></b-form-input>
                                            </div>
                                            <div class="row form-group p-1 mr-2">
                                                <label class="col-md-4  my-1">County</label>
                                                <b-form-select
                                                        size="sm"
                                                        class="form-control form-control-sm col-md-8 custom-caret-form"
                                                        name="cemetery[county_id]"
                                                        :options="counties"
                                                        :disabled="hideInModal || hideinAuth"
                                                        v-model="formFields.county_id">
                                                    <!-- This slot appears above the options from 'options' prop -->
                                                    <template #first>
                                                        <b-form-select-option :value="null" disabled>Select a county</b-form-select-option>
                                                    </template>
                                                </b-form-select>
                                            </div>
                                            <hr class="row border my-0">
                                            <div class="row form-group p-1 mr-2">
                                                <h6 class="col-md-12 my-2 custom-form-heading">Billing Info</h6><br>
                                                <label class="col-md-4  my-1">Check Payable to</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[check_payable_to]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.check_payable_to"></b-form-input>
                                            </div>
                                            <div class="row form-group p-1 mr-2">
                                                <label class="col-md-4  my-1">W9 Required</label>
                                                <b-form-select
                                                        :disabled="hideInModal || hideinAuth"
                                                        v-model="formFields.w9_required"
                                                        name="cemetery[w9_required]"
                                                        class="form-control form-control-sm col-md-8 custom-caret-form"
                                                        size="sm">
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </b-form-select>
                                            </div>
                                            <div class="row form-group p-1 mr-2">
                                                <label class="col-md-4  my-1">Mailing Address</label>
                                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[mailing_address]" class="form-control form-control-sm col-md-8" size="sm" v-model="formFields.mailing_address"></b-form-input>
                                            </div>
                                        </div>
                                        <div class="col-md-8 custom-border-left">
                                            <div class="form-group">
                                                <h6 class="col-md-12 mt-4 custom-form-heading">Notes</h6><br>
                                                <b-form-textarea
                                                        rows="21"
                                                        size="sm"
                                                        name="cemetery[notes]"
                                                        :disabled="hideInModal || hideinAuth"
                                                        v-model="formFields.notes"
                                                        class="form-control form-control-sm col-md-12"
                                                        no-resize
                                                ></b-form-textarea>
                                            </div>
                                            <div class="dbupdate-row">
                                                <div class="flex-row ml-n3">
                                                    <label>Database Updated Date</label>
                                                </div>
                                                <div class="flex-row mx-1">
                                                    <b-form-datepicker :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                                                                       :disabled="hideInModal || hideinAuth"
                                                                       class="input-date"
                                                                       size="sm"
                                                                       placeholder="Choose a date"
                                                                       v-model="formFields.db_updated_date"
                                                                       today-button
                                                                       reset-button
                                                                       close-button
                                                                       locale="en">
                                                    </b-form-datepicker>
<!--                                                   <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="cemetery[db_updated_date]" class="input-cemetery" size="sm" v-model="formFields.db_updated_date"></b-form-input>-->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="custom-border-top">
                                        <button type="button" v-if="isUpdatePermitted || isCreatePermitted" class=" mt-3 btn-info mx-1 custom-infobtn-toolbar custom-infobtn-text" @click="storeCemetery" :disabled="saveDisabled">
                                            {{ formFields.id ? 'Update' : 'Save' }}<span v-if="saveDisabled" class="spinner-grow spinner-grow-sm ml-1"></span>
                                        </button>
                                    </div>
                                    <!-- /.card-body -->
                                </div>
                            </form>
                   </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import Toolbar from "./Toolbar";
    import Price from "../../Modules/Price";
    import {event, eventBus} from "../../event-bus/event-bus";
    import {saveRecord, fetchRecord, deleteRecord,nextRecord, previousRecord, firstRecord, lastRecord} from "../../helpers/axios";
    export default {
        name: "Add",
        props: {
            id: {
                type: Number
            },
            hideInModal: {
                type: Boolean,
                default: false
            }
        },
        data() {
            return  {
                formFields: {
                    id: 0,
                    company: null,
                    contact_first_name: null,
                    contact_last_name: null,
                    job_title: null,
                    additional_contact: null,
                    email: null,
                    web_page: null,
                    gps: null,
                    notes: null,
                    business_phone: null,
                    fax_number: null,
                    home_phone: null,
                    mobile_phone: null,
                    notes: null,
                    zip_code: null,
                    street: null,
                    db_updated_date:null,
                    check_payable_to: null,
                    w9_required: null,
                    mailing_address: null,
                    category_id: null,
                    city_id: null,
                    state_id: null,
                    county_id: null,
                    regulation: {
                        id:0,
                        auth_for_install: null,
                        auth_for_install_customer:null,
                        perpetual_care_fee: 0,
                        cemeteries_style: null,
                        flagging_fee: 0,
                        apron_size: null,
                        setting_fee: 0,
                        mont_single_size: null,
                        mont_double_size: null,
                        mis_fee: 0,
                        grave_size: null
                    }
                },
                image:null,
                imageData: '/images/default-image.jpg',
                imagePath:'/images/cemetery/',
                imageDefault: '/images/default-image.jpg',
                axiosParams: {module: 'cemetery'},
                alertMessage:'',
                hideAlert:true,
                successResponse: false,
                errorResponse: false,
                saveDisabled:false,
                hideinAuth:false,
            }
        },
        metaInfo() {
            return {
                title: `${this.formFields.id ? 'Edit' : 'Add'} Cemetery`,
            }
        },
        created() {
            eventBus.$on(event.SAVE_CEMETERY, this.storeCemetery);
            eventBus.$on(event.FIRST_CEMETERY_RECORD, this.first);
            eventBus.$on(event.LAST_CEMETERY_RECORD, this.last);
            eventBus.$on(event.NEXT_CEMETERY_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_CEMETERY_RECORD, this.prev);
            eventBus.$on(event.GET_CEMETERY, this.getCemetery);
            eventBus.$on(event.ADD_CEMETERY, this.clearForm);
            eventBus.$on(event.DELETE_CEMETERY, this.deleteRecord);
        },
        destroyed() {
            eventBus.$off(event.SAVE_CEMETERY, this.storeCemetery);
            eventBus.$off(event.FIRST_CEMETERY_RECORD, this.first);
            eventBus.$off(event.LAST_CEMETERY_RECORD, this.last);
            eventBus.$off(event.NEXT_CEMETERY_RECORD, this.next);
            eventBus.$off(event.PREVIOUS_CEMETERY_RECORD, this.prev);
            eventBus.$off(event.GET_CEMETERY, this.getCemetery);
            eventBus.$off(event.ADD_CEMETERY, this.clearForm);
            eventBus.$off(event.DELETE_CEMETERY, this.deleteRecord);
        },
        components:{
            Toolbar,
            Price
        },
        computed:{
            isCreatePermitted(){
                return this.$store.getters.isPermitted({resource:'Cemetery',action:'create'});
            },
            isUpdatePermitted(){
                return this.$store.getters.isPermitted({resource:'Cemetery',action:'update'});
            },
            alertClasses: function () {
                return {
                    alert: true,
                    'alert-success': this.successResponse,
                    'alert-danger': this.errorResponse,
                    'd-none': this.hideAlert
                }
            },
            regulation:function(){
                if (this.formFields.regulation == null){
                    this.formFields.regulation = {
                        d:0,
                        auth_for_install: null,
                        auth_for_install_customer:null,
                        perpetual_care_fee: 0,
                        cemeteries_style: null,
                        flagging_fee: 0,
                        apron_size: null,
                        setting_fee: 0,
                        mont_single_size: null,
                        mont_double_size: null,
                        mis_fee: 0,
                        grave_size: null
                    }
                }
                this.formFields.regulation = {...this.formFields.regulation}
                return this.formFields.regulation;
            },
            categories: function () {
                let options = [];
                if(this.$store.state.cemetery.cemeteryInfo.categories)
                    for (let opt of this.$store.state.cemetery.cemeteryInfo.categories){
                        let obj = {value: opt.id, text: opt.title};
                        options.push(obj);
                    }
                return options;
            },
            cities: function () {
                let options = [];
                if(this.$store.state.cemetery.cemeteryInfo.cities)
                    for (let opt of this.$store.state.cemetery.cemeteryInfo.cities){
                        let obj = {value: opt.id, text: opt.city_title};
                        options.push(obj);
                    }
                return options;
            },
            counties: function () {
                let options = [];
                if(this.$store.state.cemetery.cemeteryInfo.counties)
                    for (let opt of this.$store.state.cemetery.cemeteryInfo.counties){
                        let obj = {value: opt.id, text: opt.county_title};
                        options.push(obj);
                    }
                return options;
            },
            states: function () {
                let options = [];
                if(this.$store.state.cemetery.cemeteryInfo.states)
                    for (let opt of this.$store.state.cemetery.cemeteryInfo.states){
                        let obj = {value: opt.id, text: opt.state_title};
                        options.push(obj);
                    }
                return options;
            }
        },
        beforeCreate(){
            if(!this.$store.getters.isPermitted({resource:'Cemetery',action:'read'}))
                this.$router.push( '/access-denied');
        },
        mounted() {
            this.formFields.id = this.$props.id ? this.$props.id : 0;
            if(!this.$store.getters.isPermitted({resource:'Cemetery',action:'create'}) && !this.$store.getters.isPermitted({resource:'Cemetery',action:'update'}))
                this.$props.hideInModal = true;
            if(this.formFields.id > 0 && !this.$store.getters.isPermitted({resource:'Cemetery',action:'update'}))
                this.hideinAuth = true;
            this.getCemetery(this.formFields.id);
            this.getColumns();
            this.getRecords();
        },
        methods:{
            /** Map*/
            openMap: function(){
                let Street = this.formFields.street;
                let City = this.formFields.city_id?this.cities.find(option => option.value === this.formFields.city_id).text:"";
                let State = this.formFields.state_id?this.states.find(option => option.value === this.formFields.state_id).text:"";
                let County = this.formFields.county_id?this.counties.find(option => option.value === this.formFields.county_id).text:"United States";
                let ZipCode = this.formFields.zip_code;
                let map_href = "https://maps.google.com/?q='" + Street + "','" + City + "' + '" + State + "' +  '" + County + "' + '" + ZipCode + "' +";
                window.open(map_href, '_blank');
            },

            previewImage: function(event) {
                let input = event.target;
                let  FileSize = input.files[0].size / 1024 / 1024; // in MiB
                if (FileSize > 2 ||input.files[0].type.indexOf("image") == -1) {
                    // alert('Invalid image type or File size exceeds 2 MB');
                    this.makeToast({title: 'Error', message: 'Invalid image type or File size exceeds 2 MB' , variant: 'danger', duration: 3000});
                    this.$refs['inputFile'].reset();
                    this.imageData = this.imageDefault;
                    return false;
                }
                else {
                    if (input.files && input.files[0]) {
                        let reader = new FileReader();
                        reader.onload = (e) => {
                            this.imageData = e.target.result;
                            this.image = event.target.files[0];
                        }
                        reader.readAsDataURL(input.files[0]);
                    }

                }
            },
            /** CRUD */
            getCemetery: function(id){

                if (id){
                    let record = Object.values(this.$store.state[this.axiosParams.module].recordList).find(obj => obj.id == id);
                    if (record != undefined){
                        this.formFields = {...record};
                        this.setCurrentRecord();
                        this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
                    }
                    else{
                        this.axiosParams.id = id;
                        fetchRecord(this.axiosParams, (response) => {
                            //console.log(id,response.data);
                            this.formFields = response.data;
                            this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
                        })
                    }
                }

                // Get cemetery Info List
                if(this.$store.state.cemetery.cemeteryInfo.length == 0){
                    this.$store.dispatch('getCemeteryInfo');
                }
            },

            storeCemetery: function(){
                this.saveDisabled = true; //Disabling save button
                let data = this.formFields;
                let formData = new FormData();

                formData.append('image_file', this.image);
                formData.append('data',JSON.stringify(data));


                saveRecord(this.axiosParams, formData, (response) => {
                    if (response.data.errorInfo){
                        this.alertMessage = (response.data.errorInfo[response.data.errorInfo.length - 1]);
                        this.makeToast({title : 'Error', message : this.alertMessage, variant : 'danger', duration : '5000'});
                        this.alertMessage = '';
                    }
                    else{
                        let status = this.formFields.id ? 'Updated': 'Added';
                        this.alertMessage = `Record Successfully ${status}`;
                        this.makeToast({title : 'Cemetery '+status, message : this.alertMessage, variant : 'success'});
                        this.image=null;
                        this.$refs['inputFile'].reset();
                        this.formFields = response.data;
                        this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
                        this.axiosParams.data = response.data;
                        this.alertMessage = '';
                        this.$store.commit('appendOrUpdateInRecordList', this.axiosParams);
                    }
                }
                ,(error) => {
                    if (error.response.status == 403){
                        this.makeToast({title: 'Error', message: error.response.data.message , variant: 'danger', duration: 3000});
                    }
                })
            },

            deleteRecord: function (id) {

                if (confirm("Do you really want to delete this record?")){
                    this.axiosParams.id = id;
                    this.$store.dispatch('removeRecordFromList', this.axiosParams);
                    deleteRecord(this.axiosParams, (response) => {
                        if (response.data){
                                //this.$store.dispatch('removeRecordFromList', this.axiosParams);
                                this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                                let params = {module:'quote',detail:'cemetery',id:this.axiosParams.id}
                                this.$store.dispatch('removeDetailFromList', params);
                                if (this.$store.state[this.axiosParams.module].recordList.length == 0)
                                    this.clearForm();
                        }
                        else{
                            console.log(response.data);
                        }
                    },(error) => {
                        if (error.response.status == 403){
                            this.makeToast({title: 'Error', message: error.response.data.message , variant: 'danger', duration: 3000});
                        }
                    })
                }
            },

            getColumns(){
                if (this.$store.state[this.axiosParams.module].columnList.length == 0){
                    this.$store.dispatch('getColumnList', this.axiosParams);
                }
            },

            getRecords(){
                if (this.$store.state[this.axiosParams.module].recordList.length == 0){
                    this.$store.dispatch('getModuleInfo', this.axiosParams);
                }
            },

            /** Pagination*/
            first:function(){
                if (Object.keys(this.$store.state[this.axiosParams.module].firstRecord).length > 0){
                    this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                    this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
                }
                else{
                    firstRecord(this.axiosParams,(response) => {
                        if (Object.keys(response.data).length > 0){
                            this.formFields = response.data;
                            this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;

                        }
                    })
                }
            },
            last:function(){
                if (Object.keys(this.$store.state[this.axiosParams.module].lastRecord).length > 0) {
                    this.formFields = this.$store.state[this.axiosParams.module].lastRecord;
                    this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
                }
                else{
                    lastRecord(this.axiosParams,(response) => {
                        if (Object.keys(response.data).length > 0){
                            this.formFields = response.data;
                            this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
                        }
                    })
                }
            },
            next: function(id){

                if(Object.keys(this.$store.state[this.axiosParams.module].recordList).length > 0){
                    let list = this.$store.state[this.axiosParams.module].recordList;
                    let record = list.find(obj => obj.id == id)
                    let nextIndex = list.indexOf(record) + 1;
                    let totalRecords = list.length - 1;
                    if (nextIndex <= totalRecords){
                        this.formFields = list[nextIndex];
                        this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
                    }
                }
                else{
                    this.axiosParams.id = id;
                    nextRecord(this.axiosParams,(response) => {
                        if (Object.keys(response.data).length > 0){
                            this.formFields = response.data;
                            this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
                        }
                    })
                }
            },
            prev: function(id){
                if (Object.keys(this.$store.state[this.axiosParams.module].recordList).length > 0){
                    let list = this.$store.state[this.axiosParams.module].recordList;
                    let record = list.find(obj => obj.id == id);
                    let prevIndex = list.indexOf(record) - 1;
                    if (prevIndex > -1){
                        this.formFields = list[prevIndex];
                        this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
                    }
                }
                else{
                    this.axiosParams.id = id;
                    previousRecord(this.axiosParams,(response) => {
                        if (Object.keys(response.data).length > 0){
                            this.formFields = response.data;
                            this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
                        }
                    })
                }
            },

            /** Generic*/
            clearForm: function(){
                this.$refs['inputFile'].reset();
                this.imageData = this.imageDefault;
                this.formFields = {
                    id:0,
                    w9_required: null,
                    regulation:{
                        id:0,
                        auth_for_install: null,
                        auth_for_install_customer: null,
                        perpetual_care_fee: 0,
                        flagging_fee: 0,
                        setting_fee: 0,
                        mis_fee: 0,
                    }
                };
                this.image = null;
            },
            handleAlert: function(){
                this.saveDisabled = false;//enabling save button
                this.hideAlert = false;
                setTimeout(() => {
                    this.alertMessage = "";
                    this.successResponse = false;
                    this.errorResponse = false;
                    this.hideAlert = true;
                }, 3000)
            },
            customizeLabel: function (str) {
                // Remove underscore and capitalize first letter of each word
                let i, labels = str.split('_');
                for (i=0; i < labels.length; i++) {
                    labels[i] = labels[i].charAt(0).toUpperCase() + labels[i].slice(1);
                }
                return labels.join(' ');
            },
            setCurrentRecord(){
                // Set current Record in store for PDF generation
                this.$store.state[this.axiosParams.module].currentRecord = this.formFields;
            },
            makeToast: function (params) {
                this.$bvToast.toast(params.message, {
                    id: 'cemetery-toast',
                    title: params.title,
                    variant: params.variant,
                    toaster: 'b-toaster-top-center',
                    autoHideDelay: params.duration ? params.duration : 2000,
                    noAutoHide: this.toastHider,
                    noCloseButton: true,
                })
                this.saveDisabled = false;//enabling save button

            },
        },
    }
</script>

<style scoped>
    .border {
        border: 1px solid #c4c4c4 !important;
    }
    .cemetery-form div input,select,textarea, .input-date{
        border: 1px solid #c4c4c4 !important;
        margin: auto;
        font-size: 0.75rem;
    }
    .dbupdate-row{
        display: flex;
        margin: 0.5rem 0;
        padding-left: 1rem;
    }
    .input-cemetery{
        width: 18rem !important;
    }
    .custom-modal-margin{
        padding-top: 0rem;
        margin-right: -.9rem;
        padding-left: 0rem;
        padding-bottom: -0.9rem;
        background-color: #e9ecef;
    }


</style>
