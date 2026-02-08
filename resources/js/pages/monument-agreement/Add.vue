<template>
    <div class="bg-white mt-n1 pt-1">
        <div v-if="!hideInModal">
            <h3 class="mx-2 my-1 custom-form-heading"> Monument (Headstone) Agreement </h3>
            <div class="bg-toolbar my-2 p-1">
                <Toolbar :id="formFields.id" :saveDisabled="saveDisabled"></Toolbar>
            </div>
        </div>

        <div id="monument-agreement" class="col-md-10 offset-md-1 py-3" >
            <form id="agreement-form" >
                <div v-bind:class="[alertClasses, 'd-flex justify-content-center m-auto p-0 w-50']">{{alertMessage}}</div>
                <div class=" agreement-row flex-column mx-auto">
                    <div>
                        <p>
                            <b-form-select
                                :disabled="hideInModal"
                                v-model="formFields.option_1"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <option :value=null>Select</option>
                            <option :value=1>Yes</option>
                            <option :value=0>NA</option>

                            </b-form-select>

                            <span class="label-form"> 1/2 of the monument must be paid for when the order is placed. If you have a bronze order it must be paid in full up front. Any invoice total under $250.00 must be paid in advance.</span>
                        </p>
                    </div>
                    <div>
                        <p>
                            <b-form-select
                                :disabled="hideInModal"
                                v-model="formFields.option_2"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <option :value=null>Select</option>
                            <option :value=1>Yes</option>
                            <option :value=0>NA</option>

                            </b-form-select>

                            <span class="label-form">If monument is not paid for in full within 45 days of completion or picked up you will lose your deposit and Frisbie’s is not responsible for any damages if the monument is left. If we are waiting for you to complete the order and you do not provided us with the information or payment to proceed within 6 months of order date or you forfeit all moneys put towards the order.</span>
                        </p>
                    </div>
                    <div>
                        <p>
                            <b-form-select
                                :disabled="hideInModal"
                                v-model="formFields.option_3"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <option :value=null>Select</option>
                            <option :value=1>Yes</option>
                            <option :value=0>NA</option>

                            </b-form-select>

                            <span class="label-form">Your monument must be paid in full before it will be installed at the cemetery.</span>
                        </p>
                    </div>
                    <div>
                        <p>
                            <b-form-select
                                :disabled="hideInModal"
                                v-model="formFields.option_4"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <option :value=null>Select</option>
                            <option :value=1>Yes</option>
                            <option :value=0>NA</option>

                            </b-form-select>

                            <span class="label-form">You are responsible for any additional fees or price increase that the cemetery has such as perpetual care fees, fees for opening and closing of the grave, ext... </span>
                        </p>
                    </div>
                    <div>
                        <p>
                            <b-form-select
                                :disabled="hideInModal"
                                v-model="formFields.option_5"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <option :value=null>Select</option>
                            <option :value=1>Yes</option>
                            <option :value=0>NA</option>

                            </b-form-select>

                            <span class="label-form"> Once you have signed the final rough draft of what your monument will look like you are responsible for any additional fees to correct the monument if something is misspelled, misplaced or punctuatuion is incorrect. Frisbie Monuments is only held responsible if the monument looks different than the final approval signed by you. <b>(Initials</b></span><span class="label-form label-initial"><b>)</b></span><b-form-input type="text" :disabled="hideInModal" class="form-control form-control-sm input-md input-initial" size="sm" v-model="formFields.initials"></b-form-input>
                        </p>
                    </div>
                    <div>
                        <p>
                            <b-form-select
                                :disabled="hideInModal"
                                v-model="formFields.option_6"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <option :value=null>Select</option>
                            <option :value=1>Yes</option>
                            <option :value=0>NA</option>

                            </b-form-select>

                            <span class="label-form">Once the order is written if you wish to have anything changed with your order the price may increase or decrease.</span>
                        </p>
                    </div>
                    <div>
                        <p>
                            <b-form-select
                                :disabled="hideInModal"
                                v-model="formFields.option_7"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <option :value=null>Select</option>
                            <option :value=1>Yes</option>
                            <option :value=0>NA</option>

                            </b-form-select>
                            <span class="label-form">If you decide to cancel your order it must be within 25 days of placing the order. On all cancelled orders there will be a charge of 15% ($85 minimum).</span>
                        </p>
                    </div>
                    <div>
                        <p>
                            <b-form-select
                                :disabled="hideInModal"
                                v-model="formFields.option_8"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <option :value=null>Select</option>
                            <option :value=1>Yes</option>
                            <option :value=0>NA</option>

                            </b-form-select>
                            <span class="label-form">Frisbie Monuments guarantees the monument to be free of defects that naturally occur.</span>
                        </p>
                    </div>
                    <div>
                        <p>
                            <b-form-select
                                :disabled="hideInModal"
                                v-model="formFields.option_9"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <option :value=null>Select</option>
                            <option :value=1>Yes</option>
                            <option :value=0>NA</option>

                            </b-form-select>

                            <span class="label-form">Frisbie Monuments guarantees the foundation work to be free of defects.</span>
                        </p>
                    </div>
                    <div>
                        <p>
                            <b-form-select
                                :disabled="hideInModal"
                                v-model="formFields.option_10"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <option :value=null>Select</option>
                            <option :value=1>Yes</option>
                            <option :value=0>NA</option>

                            </b-form-select>

                            <span class="label-form">Our guarantee is that if you are not 100% satisfied with the outcome of your order (once the monument is installed), we will have the opportunity to fix the issue to your satisfaction and if we can not fix the issue to your satisfaction then we will replace your monument with a new one. (Problems must be reported within 30 days of installation)</span>
                        </p>
                    </div>
                    <div>

                            <b-form-select
                                    :disabled="hideInModal"
                                    v-model="formFields.option_11"
                                    class="custom-caret-agreement input-select"
                                    size="sm">
                                <option :value=null>Select</option>
                                <option :value=1>Yes</option>
                                <option :value=0>NA</option>

                            </b-form-select>

                        <label class="label-form">Date Promised:</label>
                        <b-form-select
                                :disabled="hideInModal"
                                v-model="formFields.date_promised"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <option :value=null>Select</option>
                            <option :value=1>Date</option>
                            <option :value=0>Weeks</option>
                        </b-form-select>
                        <b-form-input type="text" :disabled="hideInModal" class="form-control form-control-sm mx-5" size="sm" v-model="formFields.approval"></b-form-input>
                        <label class="label-form">(After Signed Approval & weather pending)</label>
                    </div>
                    <div class="px-5">
                        <b-form-input type="text" :disabled="hideInModal" class="form-control form-control-sm" size="sm" v-model="formFields.customer_name"></b-form-input>
                        <label class="label-form custom-label-width">(Customer Name Printed)</label>
                    </div>
                    <div class="px-5">
                        <b-form-input type="text" :disabled="hideInModal" class="form-control form-control-sm" size="sm" v-model="formFields.customer_signature"></b-form-input>
                        <label class="label-form">(Customer Signature)</label>
                    </div>
                    <div>
                        <p class="label-form"> I certify that I am the plot owner of the next in Kin. I understand that I am not to be present at the time the monument is installed. I give Frisbie Monuments my permission to install the monument.</p>
                    </div>
                    <div>
                        <div class="flex-column custom-div-size1">
                            <label class="label-form text-center ml-0">Date</label>
                            <b-form-datepicker :disabled="hideInModal" class="my-auto  input-date" size="sm" name="date" placeholder="Choose a date" v-model="formFields.date"
                                               today-button
                                               reset-button
                                               close-button
                                               locale="en">

                            </b-form-datepicker>
                        </div>
                        <div class="flex-column custom-invoice-margin custom-div-size1">
                            <label class="label-form text-center ml-0">Invoice No</label>
                            <b-form-input type="text" :disabled="hideInModal" class="form-control form-control-sm" size="sm" v-model="formFields.invoice_no"></b-form-input>
                        </div>
                        <div class="flex-column custom-div-size2">
                            <label class="label-form text-center ml-0">Last Name on Stone</label>
                            <b-form-input type="text" :disabled="hideInModal" class="form-control form-control-sm" size="sm" v-model="formFields.name_on_stone"></b-form-input>
                        </div>
                    </div>


                </div>
                <div>
                    <div >
                        <button type="button" class="btn btn-sm btn-info custom-print-button  px-2">Print Preview</button>
                    </div>
                </div>
            </form>
        </div>


    </div>
</template>

<script>
    import Toolbar from "./Toolbar";
    import {event, eventBus} from "../event-bus/event-bus";
    import {saveRecord, fetchRecord, deleteRecord, searchProducts, deleteQuoteProduct,nextRecord, previousRecord, firstRecord, lastRecord} from "../../helpers/axios";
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
                formFields:{
                    id:0,
                    option_1:null,
                    option_2:null,
                    option_3:null,
                    option_4:null,
                    option_5:null,
                    initials:'',
                    option_6:null,
                    option_7:null,
                    option_8:null,
                    option_9:null,
                    option_10:null,
                    option_11:null,
                    date_promised:null,
                    approval:'',
                    customer_name:'',
                    customer_signature:'',
                    date:'',
                    invoice_no:'',
                    last_name_on_stone:'',
                    order_id:null
                },
                component: 1,
                axiosParams: {module: 'monumentAgreement'},
                alertMessage:'',
                hideAlert:true,
                successResponse: false,
                errorResponse: false,
                saveDisabled:false,
            }
        },
        metaInfo() {
            return {
                title: `${this.formFields.id ? 'Edit' : 'Add'} Monument Agreement`,
            }
        },
        created() {
            eventBus.$on(event.SAVE_MONUMENT_AGREEMENT, this.storeMonumentAgreement);
            eventBus.$on(event.FIRST_MONUMENT_AGREEMENT_RECORD, this.first);
            eventBus.$on(event.LAST_MONUMENT_AGREEMENT_RECORD, this.last);
            eventBus.$on(event.NEXT_MONUMENT_AGREEMENT_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_MONUMENT_AGREEMENT_RECORD, this.prev);
            eventBus.$on(event.GET_MONUMENT_AGREEMENT, this.getMonumentAgreement);
            eventBus.$on(event.ADD_MONUMENT_AGREEMENT, this.clearForm);
            eventBus.$on(event.DELETE_MONUMENT_AGREEMENT, this.deleteRecord);
        },
        destroyed() {
            eventBus.$off(event.SAVE_MONUMENT_AGREEMENT, this.storeMonumentAgreement);
            eventBus.$off(event.FIRST_MONUMENT_AGREEMENT_RECORD, this.first);
            eventBus.$off(event.LAST_MONUMENT_AGREEMENT_RECORD, this.last);
            eventBus.$off(event.NEXT_MONUMENT_AGREEMENT_RECORD, this.next);
            eventBus.$off(event.PREVIOUS_MONUMENT_AGREEMENT_RECORD, this.prev);
            eventBus.$off(event.GET_MONUMENT_AGREEMENT, this.getMonumentAgreement);
            eventBus.$off(event.ADD_MONUMENT_AGREEMENT, this.clearForm);
            eventBus.$off(event.DELETE_MONUMENT_AGREEMENT, this.deleteRecord);
        },
        components:{
            Toolbar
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
        },
        mounted() {
            //this.formFields.id = this.$props.id ? this.$props.id : 0;
            //this.getMonumentAgreement(this.formFields.id);
            this.getOrder();
            this.getColumns();
            this.getRecords();
        },
        methods:{
            /** CRUD */
            getMonumentAgreement: function(id){

                if (id){
                    let record = Object.values(this.$store.state[this.axiosParams.module].recordList).find(obj => obj.id == id);
                    if (record != undefined){
                        this.formFields = {...record};
                        this.setCurrentRecord();
                    }
                    else{
                        this.axiosParams.id = id;
                        fetchRecord(this.axiosParams, (response) => {
                            this.formFields = response.data;
                        })
                    }
                }

            },
            storeMonumentAgreement: function(){
                this.saveDisabled = true; //Disabling save button
                let data = this.formFields;
                let formData = new FormData();

                formData.append('data',JSON.stringify(data));

                saveRecord(this.axiosParams, formData, (response) => {
                    if (response.data.errorInfo){
                        this.alertMessage = (response.data.errorInfo[response.data.errorInfo.length - 1]);
                        this.errorResponse = true;
                        this.handleAlert();
                    }
                    else{
                        let status = this.formFields.id ? 'Updated': 'Added';
                        this.alertMessage = `Record Successfully ${status}`;
                        this.successResponse = true;
                        this.handleAlert();
                        this.formFields = response.data;
                        this.axiosParams.data = response.data;
                        this.$store.commit('appendOrUpdateInRecordList', this.axiosParams);
                    }
                })
            },
            deleteRecord: function (id) {

                if (confirm("Do you really want to delete this record?")){
                    this.axiosParams.id = id;
                    this.$store.dispatch('removeRecordFromList', this.axiosParams);
                    deleteRecord(this.axiosParams, (response) => {
                        if (response.data){
                            // this.$store.dispatch('removeRecordFromList', this.axiosParams);
                            this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                        }
                        else{
                            console.log(response.data);
                        }
                    })
                }
            },
            getOrder: function(){
                let id =this.$props.id > 0 ? this.$props.id : null;
                this.formFields.order_id = id;

                if (id){
                    // Get data from store if exists
                    let record = Object.values(this.$store.state['order'].recordList).find(obj => obj.id == id);
                    if (record != undefined){

                        if(record.invoice!= undefined)
                            this.formFields.invoice_no = record.invoice.invoice_number;
                        if(record.family != undefined)
                            this.formFields.name_on_stone  = record.family.name_on_stone;
                    }
                    else{
                        let params={id : id,module:'order'};
                        fetchRecord(params, (response) => {
                            if(response.data.invoice != undefined)
                                this.formFields.invoice_no  = response.data.invoice.invoice_number;
                            if(response.data.family != undefined)
                                this.formFields.name_on_stone  = response.data.family.name_on_stone;
                        })
                    }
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
            setCurrentRecord(){
                // Set current Record in store for PDF generation
                this.$store.state[this.axiosParams.module].currentRecord = this.formFields;
            },
        },
    }
</script>

<style scoped>

    .label-form{
        font-size:14px !important;
        font-family:'Times New Roman' !important;
        line-height: 14px;
    }
    .agreement-row
    {
        display: flex;
        padding: 0;
    }
    .agreement-row div
    {
        display: flex;
        margin: 0.3rem 0;
        width: 100%;
    }
    .agreement-row div  label{
        margin: auto 0.5rem;
        white-space: nowrap !important;
    }
    .agreement-row div input,.input-date{
        border: 1px solid #dee2e6 !important;
        margin: auto;
        margin-right: 0;
        font-size: 12px;
    }
    header{
        padding: 0 3rem;
    }
    .custom-label-width{
        width:7.55rem;
    }
    .label-initial{
        margin-left: 6.5rem !important;
    }
    .input-initial{
       margin-top:-1.5rem !important;
       margin-left: 57.5rem !important;
    }
    .input-select{
        width:70px;
        height:25px;
        font-size:11px;
        color:#6C757D;
        border: 1px solid #C4C4C4;
        box-sizing: border-box;
        border-radius: 3px;
    }
    .input-xl{
        width: 20rem;
    }
    .input-lg{
        width: 12rem;
    }
    .input-md{
        width: 6rem;
    }
    .input-sm{
        width: 4rem;
    }

    .buttons-row{
        display: flex;
        margin: 0.5rem auto;
        width: 40rem;
    }

    .custom-print-button{
        background: #007BFF;
        box-shadow: 1px 1px 4px rgba(0, 0, 0, 0.25);
        border-radius: 5px
    }

    .custom-div-size1{
        width:16rem !important;
    }
    .custom-div-size2{
        width:25rem !important;
    }
    .custom-invoice-margin{
        margin-left: 12rem !important;
        margin-right: 12rem !important;
    }
    .custom-caret-agreement{
        background: #FFF url(http:storage/agreement-icon.png) right 0.75rem center no-repeat;

    }
</style>
