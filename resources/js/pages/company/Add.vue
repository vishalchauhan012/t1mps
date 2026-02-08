<template>
    <div>
        <div v-if="!hideInModal">
            <h5 class="mx-2 my-1 custom-view-heading"> {{ formFields.id ? 'Edit' : 'Add'}} Company Information</h5>
            <div class="bg-toolbar my-2 p-1">
                <Toolbar :id="formFields.id" :saveDisabled="saveDisabled"></Toolbar>
            </div>
        </div>
        <div>
            <div class="row m-0">

                <div class="col-md-12">

                    <form >

                        <div class="div-shadow bg-white rounded p-2 mb-2">
                            <div v-bind:class="[alertClasses, 'd-flex justify-content-center m-auto p-1 w-50']">{{alertMessage}}</div>
                            <div class="company-row">
                                <div>
                                    <label class="w-auto font-weight-bold">Account #</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="account_number" class="input-md" size="sm" v-model="formFields.account_number"></b-form-input>
                                </div>
                            </div>

                            <hr>

                            <div class="company-row">
                                <div>
                                    <h6 class="my-auto ml-2 custom-form-heading">Company Information</h6>
                                </div>
                            </div>

                            <div class="company-row">
                                <div>
                                    <label class="font-weight-bold">Name:</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-xl" name="name" size="sm" v-model="formFields.name"></b-form-input>
                                </div>
                            </div>
                            <div class="company-row">
                                <div>
                                    <label class="font-weight-bold">Address:</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-xl" name="address" size="sm" v-model="formFields.address"></b-form-input>
                                </div>
                            </div>

                            <div class="company-row">
                                <div>
                                    <label class="font-weight-bold">City:</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-md" name="city" size="sm" v-model="formFields.city"></b-form-input>
                                </div>
                                <div>
                                    <label class="w-auto font-weight-bold">State:</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-sm" name="state" size="sm" v-model="formFields.state"></b-form-input>
                                </div>
                                <div>
                                    <label class="w-auto font-weight-bold">Zip:</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-xs" name="zip" size="sm" v-model="formFields.zip"></b-form-input>
                                </div>
                            </div>

                            <div class="company-row">
                                <div>
                                    <label class="font-weight-bold">Contact:</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-lg" name="contact" size="sm" v-model="formFields.contact"></b-form-input>
                                </div>
                                <div>
                                    <label class="font-weight-bold">Contact #2:</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-lg" name="contact-2" size="sm" v-model="formFields.contact_2"></b-form-input>
                                </div>
                            </div>
                            <div class="company-row">
                                <div>
                                    <label class="font-weight-bold">Phone:</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-lg" name="phone" size="sm" v-model="formFields.phone"></b-form-input>
                                </div>
                                <div>
                                    <label class="font-weight-bold">Phone #2:</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-lg" name="phone-2" size="sm" v-model="formFields.phone_2"></b-form-input>
                                </div>
                            </div>
                            <div class="company-row">
                                <div>
                                    <label class="font-weight-bold">Email:</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-lg" name="email" size="sm" v-model="formFields.email"></b-form-input>
                                </div>
                                <div>
                                    <label class="font-weight-bold">Email #2:</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-lg" name="email-2" size="sm" v-model="formFields.email_2"></b-form-input>
                                </div>
                            </div>

                            <div class="company-row">
                                <div>
                                    <label class="font-weight-bold">Type</label>
                                    <b-dropdown no-caret class="border rounded input-md m-0 py-1 dropdown-width" toggle-class="p-0 py-1 my-n1" size="sm" variant="none" :disabled="hideInModal || hideinAuth">

                                        <template #button-content>
                                            <div class="d-flex">
                                                <small>{{customerType}}</small>
                                                <small class="w-25 ml-auto custom-caret-agreement"></small>
                                            </div>
                                        </template>

                                        <b-dropdown-group class="overflow-auto scroll px-1" >
                                            <b-form-input
                                                size="sm"
                                                placeholder="Search..."
                                                class="d-none"
                                                :disabled="hideInModal || hideinAuth"
                                            ></b-form-input>

                                            <template v-if="customerTypes.length > 0">
                                                <template v-for="(obj, key) of customerTypes">
                                                    <b-dropdown-group>
                                                        <b-dropdown-item-button :key="key" @click="formFields.type = obj.text">
                                                            <label class="btn btn-sm m-0 type-list mr-5" >{{obj.text}}</label>
                                                        </b-dropdown-item-button>
                                                    </b-dropdown-group>
                                                </template>
                                            </template>

                                            <template v-else>
                                                <b-dropdown-text class="text-center small">No record found</b-dropdown-text>
                                            </template>
                                        </b-dropdown-group>

                                    </b-dropdown>

                                </div>
                            </div>

                            <div class="company-row">
                                <div>
                                    <label class="font-weight-bold">Acct Payable:</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-lg" name="acct_payable" size="sm" v-model="formFields.acct_payable"></b-form-input>
                                </div>
                            </div>

                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import { event , eventBus } from '../../event-bus/event-bus';
    import Toolbar from "./Toolbar";
    import {saveRecord, fetchRecord, deleteRecord,nextRecord, previousRecord, firstRecord, lastRecord} from "../../helpers/axios";
    export default {
        name: "Add",
        props: {
            id: {
                type: Number,
                default: null
            },
            hideInModal: {
                type: Boolean,
                default: false
            }
        },
        data() {
            return {
                formFields:{
                    id:0,
                    name: null,
                    account_number: null,
                    address: null,
                    contact: null,
                    contact_2: null,
                    city: null,
                    state: null,
                    zip: null,
                    phone: null,
                    phone_2: null,
                    type: null,
                    company_role_id: null,
                },
                customerTypes:[
                    {val:1, text:'Cemetery'},
                    {val:2, text:'Funeral Home'},
                    {val:3, text:'Municipality'},
                    {val:4, text:'Reseller'},
                    {val:5, text:'Monument Company'},
                    {val:6, text:'Store Location'},
                ],
                axiosParams: {module: 'company'},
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
                title: `${this.formFields.id ? 'Edit' : 'Add'} Company`,
            }
        },
        created() {
            eventBus.$on(event.SAVE_COMPANY, this.storeCompany);
            eventBus.$on(event.FIRST_CUSTOMER_RECORD, this.first);
            eventBus.$on(event.LAST_CUSTOMER_RECORD, this.last);
            eventBus.$on(event.NEXT_CUSTOMER_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_CUSTOMER_RECORD, this.prev);
            eventBus.$on(event.GET_CUSTOMER, this.getCompany);
            eventBus.$on(event.ADD_CUSTOMER, this.clearForm);
            eventBus.$on(event.DELETE_CUSTOMER, this.deleteRecord);
        },
        destroyed() {
            eventBus.$off(event.SAVE_COMPANY, this.storeCompany);
            eventBus.$off(event.FIRST_CUSTOMER_RECORD, this.first);
            eventBus.$off(event.LAST_CUSTOMER_RECORD, this.last);
            eventBus.$off(event.NEXT_CUSTOMER_RECORD, this.next);
            eventBus.$off(event.PREVIOUS_CUSTOMER_RECORD, this.prev);
            eventBus.$off(event.GET_CUSTOMER, this.getCompany);
            eventBus.$off(event.ADD_CUSTOMER, this.clearForm);
            eventBus.$off(event.DELETE_CUSTOMER, this.deleteRecord);
        },
        computed:{
            alertClasses: function () {
              return {
                  alert: true,
                  'alert-success': this.successResponse,
                  'alert-danger': this.errorResponse,
                  'd-none': this.hideAlert
              }
          },
            roles: function () {
            let options = [];
            for (let opt of this.$store.state.company.companyInfo){
                let obj = {value: opt.id, text: opt.name};
                options.push(obj);
            }
            return options;
        },
            customerType(){
                let opt = "Select";
                if (this.formFields.type != null){
                    opt = this.customerTypes.filter(obj => obj.text == this.formFields.type);
                    opt = opt.length > 0 ? opt[0].text : opt;// Return object instead of array of object
                }
                return opt
            },
        },
        components:{
            Toolbar
        },
        beforeCreate(){
            if(!this.$store.getters.isPermitted({resource:'User',action:'read'}))
                this.$router.push( '/access-denied');
        },
        mounted() {
            this.formFields.id = this.$props.id ? this.$props.id : 0;
            if(!this.$store.getters.isPermitted({resource:'User',action:'create'}) && !this.$store.getters.isPermitted({resource:'User',action:'update'}))
                this.$props.hideInModal = true;
            if(this.formFields.id > 0 && !this.$store.getters.isPermitted({resource:'User',action:'update'}))
                this.hideinAuth = true;
            this.getCompany(this.formFields.id);
            this.getColumns();
            this.getRecords();
        },
        methods: {

            /** CRUD */
            getCompany: function(id){
                if (id){
                    // Get data from store if exists
                    let record = Object.values(this.$store.state.company.recordList).find(obj => obj.id == id);
                    if (record != undefined){
                        this.formFields = {...record};
                    }
                    else{
                        this.axiosParams.id = id;
                        fetchRecord(this.axiosParams, (response) => {
                            this.formFields = response.data;
                        })
                    }
                }
                // Get company Info List
                if(this.$store.state.company.companyInfo.length == 0){
                    this.$store.dispatch('getCompanyInfo');
                }
            },
            storeCompany: function(){
                this.saveDisabled = true; //Disabling save button
                let data = this.formFields;
                let formData = new FormData();
                formData.append('data',JSON.stringify(data));
                saveRecord(this.axiosParams, formData, (response) =>  {
                    if (response.data.errorInfo){
                        this.alertMessage = (response.data.errorInfo[response.data.errorInfo.length - 1]);
                        let message = (response.data.errorInfo[response.data.errorInfo.length - 1]);
                        this.makeToast({title:'Error', message:message, variant:'danger'});
                    }
                    else{
                        let status = this.formFields.id ? 'Updated': 'Added';
                        this.alertMessage = `Record Successfully ${status}`;
                        this.makeToast({title:'Success', message:this.alertMessage, variant:'success'});

                        this.formFields = response.data;

                        this.axiosParams.data = response.data;
                        this.alertMessage = '';
                        this.$store.commit('appendOrUpdateInRecordList',this.axiosParams);
                    }
                },(error) => {
                    if (error.response.status == 403){
                        this.makeToast({title: 'Error', message: error.response.data.message , variant: 'danger', duration: 3000});
                    }
                })
            },
            deleteRecord: function (id) {
                if (confirm("Do you really want to delete this record?")){
                    this.axiosParams.id = id;
                    deleteRecord(this.axiosParams, (response) => {
                        if (response.data){
                                console.log(response.data);
                                this.$store.dispatch('removeRecordFromList', this.axiosParams);
                                this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                                let params = {module:'quote',detail:'company',id:this.axiosParams.id}
                                this.$store.dispatch('removeDetailFromList', params);
                                if (this.$store.state[this.axiosParams.module].recordList.length == 0)
                                    this.clearForm();
                        }
                        else{
                            console.log(response.data);
                        }
                    },(error) => {
                        console.log(error);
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
                }
                else{
                    firstRecord(this.axiosParams,(response) => {
                        if (Object.keys(response.data).length > 0){
                            this.formFields = response.data;
                        }
                    })
                }
            },
            last:function(){
                if (Object.keys(this.$store.state[this.axiosParams.module].lastRecord).length > 0) {
                    this.formFields = this.$store.state[this.axiosParams.module].lastRecord;
                }
                else{
                    lastRecord(this.axiosParams,(response) => {
                        if (Object.keys(response.data).length > 0){
                            this.formFields = response.data;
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
                    }
                }
                else{
                    this.axiosParams.id = id;
                    nextRecord(this.axiosParams,(response) => {
                        if (Object.keys(response.data).length > 0){
                            this.formFields = response.data;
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
                    }
                }
                else{
                    this.axiosParams.id = id;
                    previousRecord(this.axiosParams,(response) => {
                        if (Object.keys(response.data).length > 0){
                            this.formFields = response.data;
                        }
                    })
                }
            },

            /** Generic*/
            clearForm: function(){
                this.formFields = {id:0};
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
        }
    }

</script>

<style scoped>
    .company-row
    {
        display: flex;
        margin: 0.5rem 0;
    }
    .company-row div
    {
        display: flex;
        margin: 0 10px;
    }
    .company-row div label{
        margin: auto 0.5rem;
        white-space: nowrap !important;
        width: 5rem;
    }
    .company-row div input,select,textarea{
        border: 1px solid #c4c4c4 !important;
        margin: auto;
        font-size: 0.7rem;
    }
    .input-xl{
        width: 43.2rem;
    }
    .input-lg{
        width: 18rem;
    }
    .input-md{
        width: 13rem;
    }
    .input-sm{
        width: 10rem;
    }
    .input-xs{
        width: 8rem;
    }
    .type-list{
        font-size: 0.8rem;
        text-align: left;
    }
    .border{
        border: 1px solid #c4c4c4 !important;
    }
</style>
