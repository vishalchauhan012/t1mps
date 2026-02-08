<template>
    <div :class="hideInModal?' custom-modal-margin':''">
        <div v-if="!hideInModal">
            <h5 class="mx-2 my-1 custom-view-heading"> {{ formFields.id ? 'Edit' : 'Add'}} Simple Product</h5>
            <div class="bg-toolbar my-2 p-1">
                <Toolbar :id="formFields.id" :saveDisabled="saveDisabled"></Toolbar>
            </div>
        </div>
        <div id="simple" class="col-md-12 custom-margin pr-1 my-2" >
            <form id="monument-form" class="div-shadow bg-white rounded">
               <!-- <div v-bind:class="[alertClasses, 'd-flex justify-content-center mx-auto p-1 w-50']">{{alertMessage}}</div>
                <div class="pt-1">
                    <b-form-input hidden name="simple[id]" type="text"  size="sm" v-model="formFields.id"></b-form-input>
                </div>-->
                <div class="product-row-1 pt-1">
                    <div>
                        <label class="mr-2">Product #</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="product_number" class="w-100 my-auto" size="sm" v-model="formFields.product_number"></b-form-input>
                    </div>

                    <div class="flex-grow-1 mx-2">
                        <label>Item Name</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="item_name" class="w-100 my-auto" size="sm" v-model="formFields.item_name"></b-form-input>
                    </div>

                    <div class="flex-grow-1 mx-2">
                        <label>Item Description</label>
                        <b-form-textarea
                                size="sm"
                                rows="3"
                                name="description"
                                :disabled="hideInModal || hideinAuth"
                                v-model="formFields.description"
                                no-resize
                                class="w-100"
                        ></b-form-textarea>
                    </div>

                </div>
                <div class="product-row-2">
                    <div>
                        <label class="mr-2">Category</label>
                        <b-form-select
                                size="sm"
                                class="ml-1 input-xl my-auto custom-caret-form"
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

                    <div>
                        <label class="col-2 tex-center">Cost</label>
                        <Price :disable="hideInModal || hideinAuth"  :classes="hideInModal?'input-price-modal my-auto ml-3':'input-price my-auto'" v-model="formFields.product_cost"></Price>
                    </div>

                    <div>
                        <label :class="hideInModal?'label-modal-price ml-0':'label-price ml-3'">Selling Price</label>
                        <Price :disable="hideInModal || hideinAuth"  :classes="hideInModal?'input-price-modal my-auto ml-3':'input-price my-auto'" v-model="formFields.price"></Price>
                    </div>

                </div>
                <div class="product-row-3">

                    <div>
                        <label class="mr-4">Image</label>
                        <!--<input type="file" id="input_file" ref="inputFile" name="service[image]" class="rounded custom-file-upload"
                        v-on:change="previewImage" accept="image/*">-->
                        <b-form-file
                                class="ml-1 product-image  border rounded custom-file-upload"
                                ref="inputFile"
                                :disabled="hideInModal"
                                placeholder="No Chosen File"
                                drop-placeholder="Drop file here..."
                                browse-text="Choose File"
                                v-on:change="previewImage"
                                plain
                        ></b-form-file>
                    </div>
                </div>
                <div class="product-row-4 pb-3">

                    <div>
                        <label class="col-2"></label>
                        <img class="ml-2 border p-1 rounded product-image" height=150 :src="`${imageData}`"/>
                    </div>

                </div>
            </form>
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
                formFields:{
                    id:0,
                    item_name:null,
                    product_number:null,
                    product_cost:0,
                    price:0,
                    description: null,
                    category_id:null
                },
                image:null,
                imagePath:'/images/simple/',
                imageDefault: '/images/default-image.jpg',
                imageData:'/images/default-image.jpg',
                axiosParams: {module: 'simple'},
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
                title: `${this.formFields.id ? 'Edit' : 'Add'} Simple Product`,
            }
        },
        created() {
            eventBus.$on(event.SAVE_SIMPLE, this.storeSimple);
            eventBus.$on(event.FIRST_SIMPLE_RECORD, this.first);
            eventBus.$on(event.LAST_SIMPLE_RECORD, this.last);
            eventBus.$on(event.NEXT_SIMPLE_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_SIMPLE_RECORD, this.prev);
            eventBus.$on(event.GET_SIMPLE, this.getSimple);
            eventBus.$on(event.ADD_SIMPLE, this.clearForm);
            eventBus.$on(event.DELETE_SIMPLE, this.deleteRecord);
        },
        destroyed() {
            eventBus.$off(event.SAVE_SIMPLE, this.storeSimple);
            eventBus.$off(event.FIRST_SIMPLE_RECORD, this.first);
            eventBus.$off(event.LAST_SIMPLE_RECORD, this.last);
            eventBus.$off(event.NEXT_SIMPLE_RECORD, this.next);
            eventBus.$off(event.PREVIOUS_SIMPLE_RECORD, this.prev);
            eventBus.$off(event.GET_SIMPLE, this.getSimple);
            eventBus.$off(event.ADD_SIMPLE, this.clearForm);
            eventBus.$off(event.DELETE_SIMPLE, this.deleteRecord);
        },
        components:{
            Toolbar,
            Price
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
            categories: function () {
                let options = [];
                for (let opt of this.$store.state.simpleCategory.recordList){
                    let obj = {value: opt.id, text: opt.title};
                    options.push(obj);
                }
                return options;
            }
        },
        beforeCreate(){
            if(!this.$store.getters.isPermitted({resource:'Products',action:'read'}))
                this.$router.push( '/access-denied');
        },
        mounted() {
            this.formFields.id = this.$props.id ? this.$props.id : 0;
            if(!this.$store.getters.isPermitted({resource:'Products',action:'create'}) && !this.$store.getters.isPermitted({resource:'Products',action:'update'}))
                this.$props.hideInModal = true;
            if(this.formFields.id > 0 && !this.$store.getters.isPermitted({resource:'Products',action:'update'}))
                this.hideinAuth = true;
            this.getSimple(this.formFields.id);
            this.getColumns();
            this.getRecords();
        },
        methods:{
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
            getSimple: function(id){

                if (id){
                    let record = Object.values(this.$store.state[this.axiosParams.module].recordList).find(obj => obj.id == id);
                    if (record != undefined){
                        this.formFields = {...record};
                        this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
                        this.setCurrentRecord();
                    }
                    else{
                        this.axiosParams.id = id;
                        fetchRecord(this.axiosParams, (response) => {
                            console.log(id,response.data);
                            this.formFields = response.data;
                            this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
                        })
                    }
                }

                // Get simple Info List
                if(this.$store.state.simple.simpleInfo.length == 0){
                    this.$store.dispatch('getSimpleInfo');
                }
            },

            storeSimple: function(){
                this.saveDisabled = true; //Disabling save button
                let data = this.formFields;
                let formData = new FormData();

                formData.append('image_file', this.image);
                formData.append('data',JSON.stringify(data));

                saveRecord(this.axiosParams, formData, (response) => {
                    if (response.data.errorInfo){
                        this.alertMessage = (response.data.errorInfo[response.data.errorInfo.length - 1]);
                        this.makeToast({title : 'Error', message: this.alertMessage, variant : 'danger', duration : 5000});
                        this.alertMessage = '';
                    }
                    else{
                        let status = this.formFields.id ? 'Updated': 'Added';
                        this.alertMessage = `Record Successfully ${status}`;
                        this.makeToast({title : 'Simple Product '+status, message : this.alertMessage, variant : 'success'});

                        this.image=null;
                        this.$refs['inputFile'].reset();
                        this.formFields = response.data;
                        this.imageData =  this.formFields.image ? this.imagePath+this.formFields.image : this.imageDefault;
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
                                if (this.$store.state[this.axiosParams.module].recordList.length == 0)
                                    this.clearForm();
                                //after deletion of product get update quote and order products
                                this.$store.dispatch('getModuleInfo', {module:'composite'});
                                this.$store.dispatch('getModuleInfo', {module:'order'});
                                this.$store.dispatch('getModuleInfo', {module:'quote'});
                                this.image = null;
                                this.$refs['inputFile'].reset();
                                if (this.$store.state[this.axiosParams.module].recordList.length != 0)
                                    this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                                this.imageData = this.formFields.image ? this.imagePath + this.formFields.image : this.imageDefault;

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
                this.formFields = {id:0,price:0,product_cost:0};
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
            makeToast(params) {
                this.$bvToast.toast(params.message, {
                    title: params.title,
                    variant: params.variant,
                    toaster: 'b-toaster-top-center',
                    autoHideDelay: 3000,
                    noCloseButton: true,
                })
                this.saveDisabled = false;//enabling save button
            },
        },
    }
</script>

<style scoped>
    .custom-margin{
        margin-top:-1.5rem;
        margin-left: -0.4rem;
        margin-bottom: -0.9rem;
    }
    .heading-of-row{
        padding-left: 1rem;
    }
    .product-row-1, .product-row-2, .product-row-3, .product-row-4{
        display: flex;
        margin: 0.5rem 0;
        padding-left: 1rem;
    }
    .product-row-1 div, .product-row-2 div, .product-row-3 div, .product-row-4 div{
        display: flex;
    }
    .product-row-1 div label, .product-row-2 div label,.product-row-3 div label, .product-row-4 div label{
        margin: auto 0.5rem;
        white-space: nowrap !important;
    }
    input,textarea,select{
        border: 1px solid #c4c4c4 !important;
        margin: auto;
        font-size: 0.75rem;
    }
    .label-price{
        width:5.5rem;
    }
    .label-modal-price{
        width:4.5rem;
    }
    .input-xl{
        width: 26rem;
    }
    .input-lg{
        width: 12rem;
    }
    .input-price{
        width: 10.2rem;
    }
    .input-price-modal{
        width: 2.5rem;
    }
    .input-md{
        width: 6rem;
    }
    .input-sm{
        width: 4rem;
    }
    .product-image{
        min-width: 13.5rem;
        max-width: 13.5rem;
    }
    .description-width{
        min-width: 30rem;
    }
    .border {
        border: 1px solid #c4c4c4 !important;
    }
    .custom-modal-margin{
        padding-top: 0.5rem;
        margin-right: -.9rem;
        padding-left: 0rem;
        padding-bottom: .2rem;
        background-color: #e9ecef;
    }
</style>
