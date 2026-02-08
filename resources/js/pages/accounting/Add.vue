<template>
    <div>
        <div v-if="!hideInModal">
            <h5 class="mx-2 my-1 custom-view-heading"> {{ formFields.id ? 'Edit' : 'Add'}} Accounting</h5>
            <div class="bg-toolbar my-2 p-1">
                <Toolbar :id="formFields.id" :saveDisabled="saveDisabled"></Toolbar>
            </div>
        </div>
        <div id="accounting">
            <div class="col-md-12">

                    <div v-bind:class="[alertClasses, 'd-flex justify-content-center m-auto p-1 w-50']">{{alertMessage}}</div>
                    <form id="accounting-form" >

                        <div class="div-shadow bg-white rounded p-2 mb-2">

                            <div>
                                <h5 class="mx-1 custom-form-heading">Accounting</h5>
                            </div>
                            <div class="accounting-row">
                                <div>
                                    <label>Material</label>
                                    <b-form-input type="text" name="material" size="sm" :disabled="hideInModal || hideinAuth" v-model="formFields.material"></b-form-input>
                                </div>
                                <div>
                                    <label>Material Installation <br> Labour Cemt.</label>
                                    <b-form-input type="text" name="material_installation_labour_cemt" size="sm" :disabled="hideInModal || hideinAuth" v-model="formFields.material_installation_labour_cemt"></b-form-input>
                                </div>
                                <div>
                                    <label>Dealer/Comm.</label>
                                    <b-form-input type="text" name="dealer" size="sm" :disabled="hideInModal || hideinAuth" v-model="formFields.dealer"></b-form-input>
                                </div>
                                <div>
                                    <label>Material Shipping</label>
                                    <b-form-input type="text" name="material_shipping" size="sm" :disabled="hideInModal || hideinAuth" v-model="formFields.material_shipping"></b-form-input>
                                </div>
                                <div>
                                    <label>Total Material</label>
                                    <b-form-input type="text" name="total_material" size="sm" :disabled="hideInModal || hideinAuth" v-model="formFields.total_material"></b-form-input>
                                </div>
                            </div>
                            <div class="accounting-row">
                                <div>
                                    <label class="mr-4">O&E</label>
                                    <b-form-input type="text" name="o_e" size="sm" class="ml-1" :disabled="hideInModal || hideinAuth" v-model="formFields.o_e"></b-form-input>
                                </div>
                                <div>
                                    <label class="mr-4">O&E Labour Shop <br> & Install</label>
                                    <b-form-input type="text" name="o_e_labour_shop_install" size="sm" :disabled="hideInModal || hideinAuth" v-model="formFields.o_e_labour_shop_install"></b-form-input>
                                </div>
                                <div>
                                    <label class="mr-4">Total O&E</label>
                                    <b-form-input class="ml-2" type="text" name="total_o_e" size="sm" :disabled="hideInModal || hideinAuth" v-model="formFields.total_o_e"></b-form-input>
                                </div>
                            </div>
                            <div class="col-md-12 border w-100"></div>
                            <div class="form-group col-md-12 row no-gutters">
                                <div class="col-md-5">
                                    <table class="table table-sm table-striped table-bordered mt-3 ">
                                        <thead class="custom-table-header">
                                        <tr>
                                            <th>Date</th>
                                            <th>Material Exp.</th>
                                            <th>O&E Exp.</th>
                                            <th>Eq. Maintainence</th>
                                            <th>Tax</th>
                                        </tr>
                                        </thead>
                                        <tbody class="custom-table-body">
                                        <tr>
                                            <td>10/17/2019</td>
                                            <td>$792.00</td>
                                            <td>$1331.00</td>
                                            <td>$1267.88</td>
                                            <td>$37.30</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>

                    </form>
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
                    id:null,
                    material: null,
                    material_installation_labour_cemt: null,
                    dealer: null,
                    material_shipping: null,
                    total_material: null,
                    o_e: null,
                    o_e_labour_shop_install: null,
                    total_o_e: null
                },
                axiosParams: {module: 'accounting'},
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
                title: `${this.formFields.id ? 'Edit' : 'Add'} Accounting`,
            }
        },
        created() {
            eventBus.$on(event.SAVE_ACCOUNTING, this.storeAccount);
            eventBus.$on(event.FIRST_ACCOUNTING_RECORD, this.first);
            eventBus.$on(event.LAST_ACCOUNTING_RECORD, this.last);
            eventBus.$on(event.NEXT_ACCOUNTING_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_ACCOUNTING_RECORD, this.prev);
            eventBus.$on(event.GET_ACCOUNTING, this.getAccount);
            eventBus.$on(event.ADD_ACCOUNTING, this.clearForm);
            eventBus.$on(event.DELETE_ACCOUNTING, this.deleteRecord);
        },
        destroyed() {
            eventBus.$off(event.SAVE_ACCOUNTING, this.storeAccount);
            eventBus.$off(event.FIRST_ACCOUNTING_RECORD, this.first);
            eventBus.$off(event.LAST_ACCOUNTING_RECORD, this.last);
            eventBus.$off(event.NEXT_ACCOUNTING_RECORD, this.next);
            eventBus.$off(event.PREVIOUS_ACCOUNTING_RECORD, this.prev);
            eventBus.$off(event.GET_ACCOUNTING, this.getAccount);
            eventBus.$off(event.ADD_ACCOUNTING, this.clearForm);
            eventBus.$off(event.DELETE_ACCOUNTING, this.deleteRecord);
        },
        computed:{
          alertClasses: function () {
              return {
                  alert: true,
                  'alert-success': this.successResponse,
                  'alert-danger': this.errorResponse,
                  'd-none': this.hideAlert
              }
          }
        },
        components:{
            Toolbar
        },
        beforeCreate(){
            if(!this.$store.getters.isPermitted({resource:'Accounting',action:'read'}))
                this.$router.push( '/access-denied');
        },
        mounted() {
            this.formFields.id = this.$props.id ? this.$props.id : 0;
            if(!this.$store.getters.isPermitted({resource:'Accounting',action:'create'}) && !this.$store.getters.isPermitted({resource:'Accounting',action:'update'}))
                this.$props.hideInModal = true;
            if(this.formFields.id > 0 && !this.$store.getters.isPermitted({resource:'Accounting',action:'update'}))
                this.hideinAuth = true;
            this.getAccount(this.formFields.id);
            this.getColumns();
            this.getRecords();
        },
        methods: {
            /** CRUD */
            getAccount: function(id){
                if (id){
                    // Get data from store if exists
                    let record = Object.values(this.$store.state.accounting.recordList).find(obj => obj.id == id);
                    if (record != undefined){
                        this.formFields = record;
                    }
                    else{
                        this.axiosParams.id = id;
                        fetchRecord(this.axiosParams, (response) => {
                            this.formFields = response.data;
                        })
                    }
                }
            },
            storeAccount: function(){
                this.saveDisabled = true; //Disabling save button
                let data = this.formFields;
                let formData = new FormData();
                formData.append('data',JSON.stringify(data));

                saveRecord(this.axiosParams, formData, (response) =>  {
                    if (response.data.errorInfo){
                        this.alertMessage = (response.data.errorInfo[response.data.errorInfo.length - 1]);
                        this.makeToast({title : 'Error', message: this.alertMessage, variant : 'danger', duration : 5000});
                        this.alertMessage = '';
                    }
                    else{
                        let status = this.formFields.id ? 'Updated': 'Added';
                        this.alertMessage = `Record Successfully ${status}`;
                        this.makeToast({title : 'Accounting '+status, message : this.alertMessage, variant : 'success'});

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
                            this.$store.dispatch('removeRecordFromList', this.axiosParams);
                            this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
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
                this.formFields = {
                    id:0,
                    products:[],
                };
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
    .accounting-row
    {
        display: flex;
        margin: 0.5rem 0;
    }
    .accounting-row div
    {
        display: flex;
        margin: 0 20px;
    }
    .accounting-row div label{
        margin: auto 0.5rem;
        white-space: nowrap !important;
    }
    .accounting-row div input{
        width: 80px;
        border: 1px solid #c4c4c4 !important;
    }
</style>
