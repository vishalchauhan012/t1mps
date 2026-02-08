<template>
    <div class="bg-white mt-n1 pt-1">
        <div v-if="!hideInModal">
            <h3 class="mx-2 my-1 custom-form-heading">Porcelain Order Form</h3>
            <div class="d-flex non-print-elm justify-content-center bg-toolbar my-2 p-1">
                <button type="button" class="btn-info mx-1  custom-infobtn-toolbar custom-infobtn-text" @click="save" :disabled="saveDisabled">
                    Save<span v-if="saveDisabled" class="spinner-grow spinner-grow-sm ml-1"></span>
                </button>
                <router-link v-if="production_id > 0"class="btn btn-sm btn-warning mx-1 px-3 custom-dangerbtn-toolbar custom-dangerbtn-text" :to="'/productions/' +production_id">Cancel</router-link>
                <router-link v-else class="btn btn-sm btn-warning mx-1 px-3 custom-dangerbtn-toolbar custom-dangerbtn-text" :to="'/orders/' +id">Cancel</router-link>

            </div>
        </div>

        <PDF :title="'printPorcelain'">
            <div slot="header" class="pdf-custom-margin-form">
                <h2 class="pdf-title col-md-12">PORCELAIN ORDER FORM</h2>
                <form>
                    <div class=" porcelain-row border rounded">
                        <div class="d-block border-right px-1 pt-1 my-0">
                            <label class="font-weight-bold">Date:</label><br>
                            <label>{{order_date}}</label>
                        </div>
                        <div class="d-block border-right px-1 pt-1 my-0">
                            <label class="font-weight-bold">Day:</label><br>
                            <label>{{getDayOfWeek(order_date)}}</label>
                        </div>
                        <div class="d-block border-right px-1 pt-1 my-0">
                            <label class="font-weight-bold">Invoice. No:</label>
                            <label class="d-block">{{invoice_no}}</label>
                        </div>
                        <div class="d-block px-1">
                            <label class="font-weight-bold">Family Name:</label>
                            <label class="d-block">{{name_on_stone.toUpperCase()}}</label>
                        </div>
                    </div>
                    <div class="porcelain-row">
                        <div class="">
                            <label class="font-weight-bold pdf-labels">Part #:</label>

                            <b-form-select
                                    v-model="formFields.part_id"
                                    :options="parts"
                                    class="custom-caret-agreement pdf-input-select"
                                    size="sm">
                                <template #first>
                                    <b-form-select-option :value="null" disabled>Select</b-form-select-option>
                                </template>

                            </b-form-select>
                        </div>
                        <div class="">
                            <label class="font-weight-bold pdf-labels">Orientation:</label>

                            <b-form-select
                                    :options="orientations"
                                    v-model="formFields.orientation_id"
                                    class="custom-caret-agreement pdf-input-select"
                                    size="sm">
                                <template #first>
                                    <b-form-select-option :value="null" disabled>Select</b-form-select-option>
                                </template>

                            </b-form-select>
                        </div>
                        <div class="">
                            <label class="font-weight-bold pdf-labels">Shape:</label>

                            <b-form-select
                                    :options="shapes"
                                    v-model="formFields.shape_id"
                                    class="custom-caret-agreement pdf-input-select"
                                    size="sm">
                                <template #first>
                                    <b-form-select-option :value="null" disabled>Select</b-form-select-option>
                                </template>

                            </b-form-select>
                        </div>

                    </div>
                    <div class="porcelain-row">
                        <div class="">
                            <label class="font-weight-bold pdf-labels">Size:</label>

                            <b-form-select
                                    :options="sizes"
                                    v-model="formFields.size_id"
                                    class="custom-caret-agreement pdf-input-select input-size ml-2"
                                    size="sm">
                                <template #first>
                                    <b-form-select-option :value="null" disabled>Select</b-form-select-option>
                                </template>

                            </b-form-select>
                        </div>

                    </div>
                    <div class="porcelain-row flex-grow-1">
                        <div class="">
                            <label class="font-weight-bold pdf-labels">Format:</label>

                            <b-form-select
                                    :options="formats"
                                    v-model="formFields.format_id"
                                    class="custom-caret-agreement pdf-input-select input-format"
                                    size="sm">
                                <template #first>
                                    <b-form-select-option :value="null" disabled>Select</b-form-select-option>
                                </template>

                            </b-form-select>
                        </div>
                    </div>
                    <div class="porcelain-row">
                        <div>
                            <label class="font-weight-bold pdf-labels">Photograph:</label>
                            <label class="pdf-labels">{{printPhotograph(formFields.photograph)}}:</label>
                        </div>

                    </div>
                    <div class="porcelain-row my-2">
                        <div>
                            <label class="font-weight-bold pdf-labels">Border:</label>
                            <label class="pdf-labels">{{printBorder(formFields.border)}}:</label>
                        </div>

                    </div>
                    <div class="porcelain-row my-2">
                        <div >
                            <label class="font-weight-bold pdf-labels">Background:</label>
                            <label class="pdf-labels">{{printBackground(formFields.background)}}:</label>
                        </div>

                    </div>
                    <div class="porcelain-row">
                        <div class=" flex-column flex-grow-1">
                            <label class="font-weight-bold pdf-labels">Special Instructions:</label>

                            <b-form-textarea
                                    class="ml-1 mt-1 pdf-fields"
                                    rows="6"
                                    size="sm"
                                    v-model="formFields.special_instructions"
                                    no-resize
                            ></b-form-textarea>
                        </div>

                    </div>
                </form>
            </div>



        </PDF>

        <div id="porcelain" class="d-flex justify-content-center py-3" >
            <form id="porcelain-form" class="form-width">
                <div v-bind:class="[alertClasses, 'd-flex justify-content-center m-auto p-0 w-50']">{{alertMessage}}</div>
                <div class=" porcelain-row border rounded">
                    <!--<div class="ml-1">
                        <table class="table table-sm table-bordered mt-3 ">
                            <thead class="custom-table-header">
                            <tr>
                                <th>Date:</th>
                                <th>Day:</th>
                                <th>Invoice No.:</th>
                                <th>Family Name:</th>
                            </tr>
                            </thead>
                            <tbody class="custom-table-body">
                            <tr>
                                <td>{{order_date}}</td>
                                <td>{{order_day}}</td>
                                <td>{{invoice_no}}</td>
                                <td>{{name_on_stone.toUpperCase()}}</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>-->
                    <div class="d-block border-right px-1 pt-1 my-0">
                        <label class="font-weight-bold">Date:</label><br>
                        <label>{{order_date}}</label>
                    </div>
                    <div class="d-block border-right px-1 pt-1 my-0">
                        <label class="font-weight-bold">Day:</label><br>
                        <label>{{getDayOfWeek(order_date)}}</label>
                    </div>
                    <div class="d-block border-right px-1 pt-1 my-0">
                        <label class="font-weight-bold">Invoice. No:</label>
                        <label class="d-block">{{invoice_no}}</label>
                    </div>
                    <div class="d-block px-1">
                        <label class="font-weight-bold">Family Name:</label>
                        <label class="d-block">{{name_on_stone.toUpperCase()}}</label>
                    </div>
                </div>
                <div class="porcelain-row">
                    <div class="">
                        <label class="font-weight-bold">Part #:</label>

                        <b-form-select
                                v-model="formFields.part_id"
                                :options="parts"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <template #first>
                                <b-form-select-option :value="null" disabled>Select</b-form-select-option>
                            </template>

                        </b-form-select>
                    </div>
                    <div class="">
                        <label class="font-weight-bold">Orientation:</label>

                        <b-form-select
                                :options="orientations"
                                v-model="formFields.orientation_id"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <template #first>
                                <b-form-select-option :value="null" disabled>Select</b-form-select-option>
                            </template>

                        </b-form-select>
                    </div>
                    <div class="">
                        <label class="font-weight-bold">Shape:</label>

                        <b-form-select
                                :options="shapes"
                                v-model="formFields.shape_id"
                                class="custom-caret-agreement input-select"
                                size="sm">
                            <template #first>
                                <b-form-select-option :value="null" disabled>Select</b-form-select-option>
                            </template>

                        </b-form-select>
                    </div>

                </div>
                <div class="porcelain-row">
                    <div class="">
                        <label class="font-weight-bold">Size:</label>

                        <b-form-select
                                :options="sizes"
                                v-model="formFields.size_id"
                                class="custom-caret-agreement input-select input-size"
                                size="sm">
                            <template #first>
                                <b-form-select-option :value="null" disabled>Select</b-form-select-option>
                            </template>

                        </b-form-select>
                    </div>

                </div>
                <div class="porcelain-row flex-grow-1">
                    <div class="">
                        <label class="font-weight-bold">Format:</label>

                        <b-form-select
                                :options="formats"
                                v-model="formFields.format_id"
                                class="custom-caret-agreement input-select input-format"
                                size="sm">
                            <template #first>
                                <b-form-select-option :value="null" disabled>Select</b-form-select-option>
                            </template>

                        </b-form-select>
                    </div>
                </div>
                <div class="porcelain-row">
                    <div>
                        <label class="font-weight-bold">Photograph:</label>

                        <b-form-group class="m-0 my-auto custom-radio-and-checkbox ml-1">
                            <b-form-radio-group  v-model="formFields.photograph">
                                <b-form-radio class="input-sm"  :value=0>Color</b-form-radio>
                                <b-form-radio class="mx-4 input-lg"  :value=1>Black & White</b-form-radio>
                                <b-form-radio class=""  :value=2>Sepia Brown</b-form-radio>
                            </b-form-radio-group>
                        </b-form-group>

                    </div>

                </div>
                <div class="porcelain-row my-n2">
                    <div>
                        <label class="font-weight-bold">Border:</label>

                        <b-form-group class="m-0 my-auto custom-radio-and-checkbox ml-1">
                            <b-form-radio-group  v-model="formFields.border">
                                <b-form-radio class="input-border"  :value=0>Black Line Order</b-form-radio>
                                <b-form-radio class="mx-4 input-md"  :value=1>No Border</b-form-radio>
                                <b-form-radio class=""  :value=2>White Border</b-form-radio>
                            </b-form-radio-group>
                        </b-form-group>

                    </div>

                </div>
                <div class="porcelain-row my-n2">
                    <div >
                        <label class="font-weight-bold">Background:</label>

                        <b-form-group class="m-0 my-auto custom-radio-and-checkbox ml-1">
                            <b-form-radio-group  v-model="formFields.background">
                                <b-form-radio class="input-background"  :value=0>Other (see instructions)</b-form-radio>
                                <b-form-radio class=""  :value=1>Keep the same background as on photo</b-form-radio>
                            </b-form-radio-group>
                        </b-form-group>

                    </div>

                </div>
                <div class="porcelain-row">
                    <div class=" flex-column flex-grow-1">
                        <label class="font-weight-bold">Special Instructions:</label>

                        <b-form-textarea
                                class="ml-1 mt-1"
                                rows="3"
                                size="sm"
                                v-model="formFields.special_instructions"
                                no-resize
                        ></b-form-textarea>
                    </div>

                </div>

                <div>
                    <div class="my-2 ml-1" >
                        <button type="button" class="btn btn-sm btn-info custom-print-button  px-2" @click="printPdf">Print Preview</button>
                        <!--<button type="button" class="btn-info mx-1  custom-infobtn-toolbar custom-infobtn-text" @click="storePorcelain" :disabled="saveDisabled">
                            {{ id ? 'Update' : 'Save' }}<span v-if="saveDisabled" class="spinner-grow spinner-grow-sm ml-1"></span>
                        </button>
                        <router-link class="btn btn-sm btn-warning mx-1 px-3 custom-dangerbtn-toolbar custom-dangerbtn-text" to="/order-list">Cancel</router-link>
                   --> </div>
                </div>
            </form>
        </div>


    </div>
</template>

<script>
    import PDF from "../../../../Modules/PDF-Modal";
    import {event, eventBus} from "../../../../event-bus/event-bus";
    import {saveRecord, fetchRecord, deleteRecord,nextRecord, previousRecord, firstRecord, lastRecord} from "../../../../helpers/axios";
    export default {
        name: "Add",
        props: {
            id: {
                type: Number
            },
            production_id: {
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
                    part_id:null,
                    format_id:null,
                    size_id:null,
                    shape_id:null,
                    orientation_id:null,
                    photograph:null,
                    border:null,
                    background:null,
                    special_instructions:null,
                    order_id:null
                },
                order_date:null,
                order_day:'',
                name_on_stone:'',
                invoice_no:null,
                axiosParams: {module: 'order/porcelain'},
                alertMessage:'',
                hideAlert:true,
                successResponse: false,
                errorResponse: false,
                saveDisabled:false,
            }
        },
        metaInfo() {
            return {
                title: 'Porcelain order',
            }
        },
        components:{
            PDF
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
            formats: function () {
                let options = [];
                if(this.$store.state.porcelain.porcelainInfo.formats)
                    for (let opt of this.$store.state.porcelain.porcelainInfo.formats){
                        let obj = {value: opt.id, text: opt.title};
                        options.push(obj);
                    }
                return options;
            },
            sizes: function () {
                let options = [];
                if(this.$store.state.porcelain.porcelainInfo.size)
                    for (let opt of this.$store.state.porcelain.porcelainInfo.size){
                        let obj = {value: opt.id, text: opt.title};
                        options.push(obj);
                    }
                return options;
            },
            parts: function () {
                let options = [];
                if(this.$store.state.porcelain.porcelainInfo.parts)
                    for (let opt of this.$store.state.porcelain.porcelainInfo.parts){
                        let obj = {value: opt.id, text: opt.title};
                        options.push(obj);
                    }
                return options;
            },
            shapes: function () {
                let options = [];
                if(this.$store.state.porcelain.porcelainInfo.shapes)
                    for (let opt of this.$store.state.porcelain.porcelainInfo.shapes){
                        let obj = {value: opt.id, text: opt.title};
                        options.push(obj);
                    }
                return options;
            },
            orientations: function () {
                let options = [];
                if(this.$store.state.porcelain.porcelainInfo.orientations)
                    for (let opt of this.$store.state.porcelain.porcelainInfo.orientations){
                        let obj = {value: opt.id, text: opt.title};
                        options.push(obj);
                    }
                return options;
            }
        },
        mounted() {
            console.log('order_id',this.$props.id,'production_id',this.$props.production_id);
            this.formFields.id = this.$props.id ? this.$props.id : 0;

            // Get porcelain Info List
            if(this.$store.state.porcelain.porcelainInfo.length == 0){
                this.$store.dispatch('getPorcelainInfo');
            }

            this.getPorcelain();
        },
        methods:{
            getPorcelain(){
                this.axiosParams.id = this.formFields.id;
                fetchRecord(this.axiosParams, (response) => {
                    this.formFields = response.data.porcelain;

                    this.order_date = response.data.date;
                    this.order_day = this.getDayOfWeek(response.data.date);

                    if(response.data.invoice != undefined)
                        this.invoice_no  = response.data.invoice.invoice_number;
                    if(response.data.family != undefined)
                        this.name_on_stone  = response.data.family.name_on_stone;
                })
            },
            save(){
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
                        // this.axiosParams.data = response.data;
                        // this.$store.commit('appendOrUpdateInRecordList', this.axiosParams);
                    }
                })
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
            printPdf() {
                eventBus.$emit(event.PRINT_PDF);
            },
            getDayOfWeek:function(date) {
                if(date != null){
                    const dayOfWeek = new Date(date).getDay();

                    return isNaN(dayOfWeek) ? null :
                        ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'][dayOfWeek];
                }
            },
            printPhotograph(val) {
                if(val == 0)
                    return 'Color'
                else if(val == 1)
                    return 'Black & White'
                else if(val == 2)
                    return 'Sepia Brown'
                else
                    return ''
            },
            printBorder(val) {
                if(val == 0)
                    return 'Black Line Border'
                else if(val == 1)
                    return 'No Border'
                else if(val == 2)
                    return 'White Border'
                else
                    return ''
            },
            printBackground(val) {
                if(val == 0)
                    return 'Other (See Instructions)'
                else if(val == 1)
                    return 'keep the same background as on Photo'
                else
                    return ''
            },
        },
    }
</script>

<style scoped>

    .pdf-fields{
        border:none !important;
        color: black !important;
        font-size: 22px !important;
    }
    .pdf-labels{
        font-size: 22px !important;
    }
    .pdf-custom-margin-form{
        margin-top:1rem !important;
        margin-left: 2rem !important;
        margin-right: 2rem !important;
    }
    .pdf-title{
        font-family: Roboto;
        font-style: normal;
        font-weight: 600;
        font-size: 28px;
        line-height: 25px;
        text-align: center;
        letter-spacing: 0.02em;
        color: #000000;
    }
    .pdf-input-select{
        font-size:22px !important;
        color:#000;
        border: none !important;
        box-sizing: border-box;
        border-radius: 3px;
        background: none !important;
    }
    .pdf-custom-table-header,.pdf-custom-table-body{
        font-size: 22px;
        border: 2px solid #dee2e6;
    }

    .pdf label{
        display: block;
        font-size: 0.5em;
        margin-bottom: 0;
    }
    .form-width {
        width: 45rem !important;
    }

    .porcelain-row
    {
        display: flex;
        padding: 0;
    }
    .porcelain-row div
    {
        display: flex;
        margin: 0.3rem 0;
        width: 100%;
    }
    .porcelain-row div  label{
        margin: auto 0.5rem;
        white-space: nowrap !important;
        color: #000 !important;
    }
    .porcelain-row div input,textarea{
        border: 1px solid #C4C4C4 !important;
        margin: auto;
        margin-right: 0;
        font-size: 12px;
    }
    header{
        padding: 0 3rem;
    }
    .input-select{
        font-size:12px !important;
        color:#6C757D;
        border: 1px solid #C4C4C4;
        box-sizing: border-box;
        border-radius: 3px;
        height: 1.5rem !important;
        padding: 3px;
    }
    .input-size{
        width:14rem !important;;
    }
    .input-format{
        width:11rem !important;;
    }
    .input-xs{
        width:4rem !important;
    }
    .input-sm{
        width:6rem !important;
    }
    .input-md{
        width:9rem !important;
    }
    .input-lg{
        width:12rem !important;
    }
    .input-border{
        width: 13rem !important;
    }
    .input-background{
        width: 15rem !important;
    }
    .input-photograph{
        width: 25rem !important;
    }

    .custom-print-button{
        font-size: 12px;
        background: #007BFF;
        box-shadow: 1px 1px 4px rgba(0, 0, 0, 0.25);
        border-radius: 5px
    }

    .table-bordered th {
        border-bottom: none;
    }
    .table-bordered td {
        border-top: none;
    }
    .custom-dangerbtn-text{
        width: 89px;
    }
    .custom-caret-agreement{
        background: #FFF url(http:/images/agreement-icon.png) right 0.75rem center no-repeat;
    }
</style>
