<template>
    <div :class="hideInModal?' custom-modal-margin':''">
        <div v-if="!hideInModal">
            <h5 class="mx-2 my-1 custom-view-heading"> {{ formFields.id ? 'Edit' : 'Add'}} Composite</h5>
            <div class="bg-toolbar my-2 p-1">
                <Toolbar :id="formFields.id" :saveDisabled="saveDisabled"></Toolbar>
            </div>
        </div>

        <div id="composite" class="col-md-12 custom-margin pr-1 my-2" >
            <form id="composite-form" class="div-shadow bg-white rounded">
               <!-- <div v-bind:class="[alertClasses, 'd-flex justify-content-center mx-auto p-0 w-50']">{{alertMessage}}</div>-->
                <h6 class="heading-of-row pt-1 custom-form-heading">General Information</h6>
                <b-form-input hidden name="composite[id]" type="text"  size="sm" v-model="formFields.id"></b-form-input>

                <div class="general-information-row-1 ml-n2">
                        <div>
                            <label class="mr-4">Product #</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="product_number" class="input-lg my-auto ml-1" size="sm" v-model="formFields.product_number"></b-form-input>
                        </div>

                        <div class="mx-4 flex-grow-1">
                            <label>Item Name</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="item_name" class="w-100 my-auto" size="sm" v-model="formFields.item_name"></b-form-input>
                        </div>

                        <div class="mx-4 flex-grow-1">
                            <label>Item Description</label>
                            <b-form-textarea
                                    rows="3"
                                    size="sm"
                                    name="description"
                                    :disabled="hideInModal || hideinAuth"
                                    v-model="formFields.description"
                                    no-resize
                                    class="w-100"
                            ></b-form-textarea>
                        </div>

                    </div>
                <div class="general-information-row-2 pb-2">
                        <label class="mr-4">Category</label>
                        <b-form-select
                                size="sm"
                                class="input-category ml-2 custom-caret-form"
                                name="composite[category_id]"
                                :options="categories"
                                :disabled="hideInModal || hideinAuth"
                                v-model="formFields.category_id">
                            <!-- This slot appears above the options from 'options' prop -->
                            <template #first>
                                <b-form-select-option :value="null" disabled>Select a category</b-form-select-option>
                            </template>
                        </b-form-select>

                    </div>
                <div class="general-information-row-3 ml-n2 ">
                        <div>
                            <label>Total on Hand</label>
                            <b-form-input type="number" :min=0 :disabled="hideInModal || hideinAuth" name="total_on_hand" class="input-sm" size="sm" v-model="formFields.on_hand" oninput="validity.valid||(value=0);"></b-form-input>
                        </div>

                        <div>
                            <label>Total Sold</label>
                            <b-form-input type="number" :min=0 :disabled="hideInModal || hideinAuth" name="total_sold" class="input-sm" size="sm" v-model="formFields.sold" oninput="validity.valid||(value=0);"></b-form-input>
                        </div>

                        <div>
                            <label>Quantity Stocked</label>
                            <b-form-input type="number" :min=0 :disabled="hideInModal || hideinAuth" name="quantity_stocked" class="input-sm" size="sm" v-model="formFields.stocked" oninput="validity.valid||(value=0);"></b-form-input>
                        </div>

                        <div>
                            <label>Total Added</label>
                            <b-form-input type="number" :min=0 :disabled="hideInModal || hideinAuth" name="total_added" class="input-sm" size="sm" v-model="formFields.added" oninput="validity.valid||(value=0);"></b-form-input>
                        </div>

                    </div>

                <hr class="border my-3">

                <div class="product-row">
                    <b-table id="data-table" striped hover responsive bordered small foot-clone  class="col-md-10 ml-0"
                             :items="formFields.composite_products"
                             :fields="productTableFields" >

                        <template #head()="data">
                            <span class="custom-form-heading" >{{ data.label }}</span>
                        </template>

                        <!-- For non-stocking products show product_number and product_name fields as input fields
                            Otherwise just print them -->

                        <template v-slot:cell(product_number)="row">
                            <template v-if="row.item.monument && row.item.monument.length > 0">
                                <label class="d-flex justify-content-center product-table">{{row.item.monument[0].product_number}}</label>
                            </template>

                            <template v-if="row.item.service && row.item.service.length > 0">
                                <label class="d-flex justify-content-center product-table">{{row.item.service[0].product_number}}</label>
                            </template>

                            <template v-if="row.item.simple && row.item.simple.length > 0">
                                <label class="d-flex justify-content-center product-table">{{row.item.simple[0].product_number}}</label>
                            </template>

                        </template>

                        <template v-slot:cell(item_name)="row">
                            <template v-if="row.item.monument && row.item.monument.length > 0">
                                <label class="d-flex justify-content-center product-table">{{row.item.monument[0].item_name}}</label>
                            </template>

                            <template v-if="row.item.service && row.item.service.length > 0">
                                <label class="d-flex justify-content-center product-table">{{row.item.service[0].item_name}}</label>
                            </template>

                            <template v-if="row.item.simple && row.item.simple.length > 0">
                                <label class="d-flex justify-content-center product-table">{{row.item.simple[0].item_name}}</label>
                            </template>

                        </template>

                        <template v-slot:cell(price)="row">
                            <template v-if="row.item.monument && row.item.monument.length > 0">
                                <label class="d-flex justify-content-center product-table">$ {{row.item.price}}</label>
                            </template>

                            <template v-if="row.item.service && row.item.service.length > 0">
                                <label class="d-flex justify-content-center product-table">$ {{row.item.price}}</label>
                            </template>

                            <template v-if="row.item.simple && row.item.simple.length > 0">
                                <label class="d-flex justify-content-center product-table">$ {{row.item.price}}</label>
                            </template>

                        </template>


                        <template v-slot:cell(quantity)="row">
                            <b-form-input type="number" :disabled="hideInModal || hideinAuth" min="0" class="input-product-sm" name="quantity" size="sm" v-model="row.item.quantity" oninput="validity.valid||(value=0);"></b-form-input>
                        </template>

                        <template v-slot:cell(price_override)="row">
                             <Price :disable="hideInModal || hideinAuth"  :classes="'input-md'" v-model="row.item.price_override"></Price>
                        </template>
                        <template v-slot:cell(computer_selling_price)="row">
                            <label>$ {{row.item.computer_selling_price }}</label>
                        </template>
                        <template v-slot:cell(installation_price)="row">
                            <label>$ {{row.item.installation_price}}</label>
                        </template>
                        <template v-slot:cell(installation)="row">
                            <b-form-row class="m-0 my-auto" >
                                <b-form-radio  :value=1  :disabled="hideInModal || hideinAuth" v-model="row.item.installation" class="mr-1 custom-radio-and-checkbox">Yes</b-form-radio>
                                <b-form-radio  :value=0  :disabled="hideInModal || hideinAuth" v-model="row.item.installation" class="ml-1 custom-radio-and-checkbox">No</b-form-radio>
                            </b-form-row>
                        </template>

                        <template #cell(action)="data">
                            <a class="btn btn-danger mx-1 py-1" href="javascript:void(0)" @click="removeProduct(data.index, data.item.id)">
                                <i class="fa fa-trash-o" aria-hidden="true"></i>
                            </a>
                        </template>

                        <template #foot()="data">
                            <span class="custom-table-heading"></span>
                        </template>
                        <template #foot(price)="data">
                            <label>Total : {{formFields.price}}</label>
                        </template>
                        <template #foot(price_override)="data">
                            <label>Total : {{formFields.retail_price}}</label>
                        </template>
                        <template #foot(installation_price)="data">
                            <label>Total : {{formFields.install_price}}</label>
                        </template>

                    </b-table>
                </div>

                <div class="selling-price-row ml-1 ">
                    <div>
                        <label class="m-1" v-b-tooltip.hover title="Sum of Costs">Total Cost</label>
                        <Price :disable="hideInModal || hideinAuth"  :classes="'input-total'" :readonly="true" v-model="formFields.price = getTotal.cost"></Price>
                    </div>
                    <div>
                        <label v-b-tooltip.hover title="Sum of Price Overrides">Total Retail Price</label>
                        <Price :disable="hideInModal || hideinAuth"  :classes="'input-total'" :readonly="true" v-model="formFields.retail_price = getTotal.subtotal"></Price>
                    </div>

                    <div>
                        <label>Total Install Price</label>
                        <Price :disable="hideInModal || hideinAuth"  :classes="'input-total'" :readonly="true" v-model="formFields.install_price = getTotal.installation"></Price>
                    </div>

                    <div>
                        <label v-b-tooltip.hover title="Total Retail Price + Total Install Price">Total Final Price</label>
                        <Price :disable="hideInModal || hideinAuth"  :classes="'input-total'" :readonly="true" v-model="formFields.final_price = getTotal.total"></Price>
                    </div>
                </div>
                <div class="product-row" v-if="!hideInModal || hideinAuth">
                    <div>

                        <b-dropdown no-caret class="border rounded input-product dropdown-width"  size="sm" variant="none">

                            <template #button-content>
                                <div class="d-flex product-color">
                                    <small>Select Product by Number</small>
                                    <small class="w-25 ml-auto custom-caret-form"></small>
                                </div>
                            </template>

                            <b-dropdown-group class="overflow-auto scroll px-1">
                                <b-form-input
                                        size="sm"
                                        placeholder="Search..."
                                        class="mt-1"
                                        v-model="searchByNumber"
                                        @keyup="findProducts('byNumber')"
                                ></b-form-input>

                                <b-dropdown-divider class="my-1"></b-dropdown-divider>

                                <template v-for="(objects, key) of productsByNumber">
                                    <b-dropdown-group :header="customizeLabel(key)">
                                        <template v-if="typeof objects === 'object'">
                                            <b-dropdown-item-button class="small" v-for="(obj, index) of objects" :key="key + index" @click="addProduct(obj,key)">
                                                {{obj.product_number}}
                                            </b-dropdown-item-button>
                                        </template>
                                        <template v-else>
                                            <b-dropdown-text class="small">{{objects}}</b-dropdown-text>
                                        </template>

                                    </b-dropdown-group>
                                </template>

                            </b-dropdown-group>

                        </b-dropdown>

                    </div>
                    <div>

                        <b-dropdown no-caret class="border rounded input-product dropdown-width"  size="sm" variant="none">

                            <template #button-content>
                                <div class="d-flex product-color">
                                    <small>Select Product by Title</small>
                                    <small class="w-25 ml-auto custom-caret-form"></small>
                                </div>
                            </template>

                            <b-dropdown-group class="overflow-auto scroll px-1">

                                <b-form-input
                                        size="sm"
                                        placeholder="Search..."
                                        class="mt-1"
                                        v-model="searchByTitle"
                                        @keyup="findProducts('byTitle')"
                                ></b-form-input>

                                <b-dropdown-divider class="my-1"></b-dropdown-divider>

                                <template v-for="(objects, key) of productsByTitle">
                                    <b-dropdown-group :header="customizeLabel(key)">
                                        <template v-if="typeof objects === 'object'">
                                            <b-dropdown-item-button class="small" v-for="(obj, index) of objects" :key="key + index" @click="addProduct(obj,key)">
                                                {{obj.item_name}}
                                            </b-dropdown-item-button>
                                        </template>
                                        <template  v-else>
                                            <b-dropdown-text class="small">{{objects}}</b-dropdown-text>
                                        </template>
                                    </b-dropdown-group>
                                </template>

                            </b-dropdown-group>

                        </b-dropdown>

                    </div>

                </div>

                <hr class="border my-3">

                <h6 class="heading-of-row pt-3 custom-form-heading">Design and Upload</h6>
                <div class="row col-md-12 row">
                    <div v-if="!hideInModal || hideinAuth" class="col-md-4 row my-1 no-gutters">
                        <!--                                                col-md-3-->
                        <label class="m-1">Design Image:</label>
                        <!--<input type="file"ref="inputFile" name="composite[image]" v-on:change="previewImage" class="form-control form-control-sm col-md-8 ml-2 custom-file-upload"
                               accept="image/*">-->
                        <b-form-file
                                class="col-md-8 ml-2 border rounded custom-file-upload mt-0"
                                ref="inputFile"
                                :disabled="hideInModal || hideinAuth"
                                placeholder="No Chosen File"
                                drop-placeholder="Drop file here..."
                                browse-text="Choose File"
                                v-on:change="previewImage"
                                plain
                        ></b-form-file>

                    </div>
                    <div :class="hideInModal || hideinAuth?' flex-column border ml-3':'flex-column border ml-n5 mt-n3'" v-if="formFields.image">
                        <img :src="formFields.image ? storagePath+formFields.image : imageDefault" class=" p-1 product-image"  alt="product-image">
                        <!--                            <label class="">{{formFields.image.length > 10 ? formFields.image.substr(0,10)+'...' : formFields.image}}</label> v-b-modal.image-modal @click="setImageModalData(storagePath + formFields.image, formFields.image)"-->
                    </div>
                   <!-- <div class=" my-1">
                        <img class="border p-1 rounded mt-xl-n4 ml-lg-n4" height=100 width="150" :src="formFields.image ? imagePath+formFields.image : imageDefault"/>
                    </div>-->
                    <div v-if="!hideInModal || hideinAuth" class="col-md-4 row my-1 no-gutters">
                        <!--                                                col-md-2-->
                        <label class="m-1">Files:</label>
                        <b-form-file
                                class="col-md-8 ml-2 border rounded custom-file-upload mt-0"
                                multiple
                                ref="inputFile1"
                                v-on:change="checkFile"
                                :disabled="hideInModal || hideinAuth"
                                v-model="documents.files"
                                placeholder="No Chosen File"
                                drop-placeholder="Drop file here..."
                                browse-text="Choose File"
                                plain
                        ></b-form-file>
                        <label class="ml-5 mt-1">You can also upload multiple files.<br> <span class="small text-danger">Docxs *, excel *, and PDFs formats are allowed</span></label>
                    </div>
                </div>
                <div class="documents-row ml-n2">

                    <div class="flex-wrap m-1 " >
                        <template v-if="this.formFields.files">
                            <template v-for="(file,index) of this.formFields.files">

                                <div class="flex-column border mx-1  pl-0 py-1 justify-content-center file-container">
                                    <!-- <img :src="storagePath + '../default-file-image.png'"
                                          class="btn img-thumbnail product-image " alt="product-file">-->
                                    <i class="fa fa-file fa-2x m-auto"></i>
                                    <label class="">{{file.file.length > 10 ? file.file.substr(0,10)+'...' :
                                        file.path}}</label>

                                    <div v-if="!hideInModal || hideinAuth" class="btn m-auto">
                                        <i class="fa fa-trash-o mx-2" aria-hidden="true"
                                           @click="deleteFile(file.id,index)"></i>
                                        <a :href="`/${storagePath+file.file}`" :download="file.file" style="margin-top: -2px !important;color: #000 !important;">
                                            <i class="fa fa-download mx-2" aria-hidden="true"></i></a>
                                        <!--<i class="fa fa-download mx-2" aria-hidden="true"
                                           @click="downloadDocument(storagePath+file.file,file.file)"></i>-->
                                    </div>
                                </div>

                            </template>
                        </template>

                        <!--<template v-if="this.formFields.files">
                            <template v-for="file of this.formFields.files">

                                <div class="flex-column justify-content-center input-md">
                                    <img :src="storagePath + '../default-file-image.png'" class="btn img-thumbnail product-image " alt="product-file" @click="downloadFile(storagePath+file.path)">
                                    <label class="">{{file.path.length > 10 ? file.path.substr(0,10)+'...' : file.path}}</label>
                                </div>

                            </template>
                        </template>-->

                    </div>
                </div>
                <div v-if="!hideInModal || hideinAuth" class="col-md-5 my-1">
                    <button  disabled type="button" class="btn btn-sm rounded-0 bg-light m-1 border">Design Composite</button>
                </div>
            </form>
        </div>
        <b-modal id="image-modal"
                 size="lg"
                 scrollable
                 ok-only
                 ok-title="Cancel"
                 ok-variant="secondary"
                 :title="modalData.title">
            <div class="d-flex">
                <img :src="modalData.src" class="w-100">
            </div>

        </b-modal>
    </div>
</template>

<script>
    import Toolbar from "./Toolbar";
    import Price from "../../Modules/Price";
    import {event, eventBus} from "../../event-bus/event-bus";
    import {saveRecord, fetchRecord, deleteRecord,nextRecord, previousRecord, firstRecord, lastRecord, downloadFile,deleteProductFile, searchCompositeProducts, deleteCompositeProduct} from "../../helpers/axios";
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
                    composite_price:0,
                    description: null,
                    price:0,
                    retail_price:0,
                    install_price:0,
                    final_price:0,
                    stocked:null,
                    added:null,
                    sold:null,
                    on_hand:null,
                    category_id:null,
                    documents:{image: null , files: []},
                    composite_products:[],
                },
                productTableFields:[
                    {key: 'product_number', label: "Product #"},
                    {key: 'item_name', label: "Product Name"},
                    {key: 'quantity', label: "Quantity"},
                    {key: 'price', label: "Cost"},
                    {key: 'price_override', label: "Price Override"},
                    {key: 'computer_selling_price', label: "Computer Selling Price"},
                    {key: 'installation_price', label: "Order Installation Price"},
                    {key: 'installation', label: "Order Installation"},
                    {key: 'action', label: "Action", thClass: this.$props.hideInModal ? 'd-none' : '', tdClass: this.$props.hideInModal ? 'd-none' : ''},
                ],
                productList:[],
                productsByNumber:{},
                productsByTitle:{},
                searchByNumber:"",
                searchByTitle:"",
                imagePath:'/images/composite/',
                imageDefault: '/images/default-image.jpg',
                storagePath: '/images/composite/',
                modalData: {src:'', title:''},
                axiosParams: {module: 'composite'},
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
                title: `${this.formFields.id ? 'Edit' : 'Add'} Composite`,
            }
        },
        created() {
            eventBus.$on(event.SAVE_COMPOSITE, this.storeComposite);
            eventBus.$on(event.FIRST_COMPOSITE_RECORD, this.first);
            eventBus.$on(event.LAST_COMPOSITE_RECORD, this.last);
            eventBus.$on(event.NEXT_COMPOSITE_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_COMPOSITE_RECORD, this.prev);
            eventBus.$on(event.GET_COMPOSITE, this.getComposite);
            eventBus.$on(event.ADD_COMPOSITE, this.clearForm);
            eventBus.$on(event.DELETE_COMPOSITE, this.deleteRecord);
        },
        destroyed() {
            eventBus.$off(event.SAVE_COMPOSITE, this.storeComposite);
            eventBus.$off(event.FIRST_COMPOSITE_RECORD, this.first);
            eventBus.$off(event.LAST_COMPOSITE_RECORD, this.last);
            eventBus.$off(event.NEXT_COMPOSITE_RECORD, this.next);
            eventBus.$off(event.PREVIOUS_COMPOSITE_RECORD, this.prev);
            eventBus.$off(event.GET_COMPOSITE, this.getComposite);
            eventBus.$off(event.ADD_COMPOSITE, this.clearForm);
            eventBus.$off(event.DELETE_COMPOSITE, this.deleteRecord);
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
                for (let opt of this.$store.state.compositeCategory.recordList){
                    let obj = {value: opt.id, text: opt.title};
                    options.push(obj);
                }
                return options;
            },
            getTotal(){
                let subTotal = 0;
                let cost = 0;
                let total = 0;
                let installation = 0;
                for (let prod of this.formFields.composite_products){
                    cost += parseFloat(prod.price * prod.quantity);
                    subTotal += parseFloat(prod.price_override * prod.quantity);
                    if(prod.installation)
                        installation += parseFloat(prod.installation_price);
                }
                total = subTotal + installation;

                cost = parseFloat(cost.toFixed(2));
                subTotal = parseFloat(subTotal.toFixed(2));
                installation = parseFloat(installation.toFixed(2));
                total = parseFloat(total.toFixed(2));

                return  {cost:cost,subtotal:subTotal,installation:installation,total:total}

            },
            documents(){

                if (this.formFields.documents == undefined || Object.keys(this.formFields.documents).length == 0){
                    this.formFields.documents = {image:null, files:[]};
                }
                return this.formFields.documents;
            },
            products(){
                let prods = {productsByNumber:[], productsByTitle:[]};

                if (Object.keys(this.$store.state[this.axiosParams.module].productList).length > 0){
                    this.productsByNumber = this.$store.state[this.axiosParams.module].productList;
                    this.productsByTitle = this.$store.state[this.axiosParams.module].productList;
                }
                return prods;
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
            this.getComposite(this.formFields.id);
            this.getColumns();
            this.getRecords();
        },
        methods:{

            /** CRUD */
            getComposite: function(id){

                if (id){
                    let record = Object.values(this.$store.state[this.axiosParams.module].recordList).find(obj => obj.id == id);
                    if (record != undefined){
                        this.formFields = {...record};
                        this.setCurrentRecord();
                    }
                    else{
                        this.axiosParams.id = id;
                        fetchRecord(this.axiosParams, (response) => {
                            console.log(id,response.data);
                            this.formFields = response.data;
                        })
                    }
                }

                // Get composite Info List
                if(this.$store.state.composite.compositeInfo.length == 0){
                    this.$store.dispatch('getCompositeInfo');
                }

                this.findProducts('byNumber')
                this.findProducts('byTitle')
            },
            storeComposite: function(){
                this.saveDisabled = true; //Disabling save button

                let data = this.formFields;
                let formData = new FormData();
                formData.append('image_file', this.documents.image);
                formData.append('data',JSON.stringify(data));

                if (data.documents.files.length > 0){
                    for (let file of data.documents.files){
                        formData.append('doc_files[]', file);
                    }
                }

                saveRecord(this.axiosParams, formData, (response) => {
                    if (response.data.errorInfo){
                        this.alertMessage = (response.data.errorInfo[response.data.errorInfo.length - 1]);
                        this.makeToast({title : 'Error', message: this.alertMessage, variant : 'danger', duration : 5000});
                        this.alertMessage = '';
                    }
                    else{
                        let status = this.formFields.id ? 'Updated': 'Added';
                        this.alertMessage = `Record Successfully ${status}`;
                        this.makeToast({title : 'Composite '+status, message : this.alertMessage, variant : 'success'});

                        this.$refs['inputFile'].reset();

                        this.formFields = response.data;
                        this.axiosParams.data = response.data;
                        this.alertMessage = '';
                        this.$store.commit('appendOrUpdateInRecordList', this.axiosParams);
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
                                this.$store.dispatch('getModuleInfo', {module:'order'});
                                this.$store.dispatch('getModuleInfo', {module:'quote'});
                                if (this.$store.state[this.axiosParams.module].recordList.length != 0)
                                    this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                                this.image = null;
                                this.$refs['inputFile'].reset();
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

            /** Products*/
            findProducts: function(type='byNumber'){
                let keywords = type == 'byNumber' ? this.searchByNumber : this.searchByTitle;
                let formData = new FormData();
                formData.append('keywords', keywords);
                formData.append('type', type);
                searchCompositeProducts(formData, (response) => {
                    type == 'byNumber' ? this.productsByNumber = response.data : this.productsByTitle = response.data;
                });

            },
            addProduct: function(obj, type){
                // type : is the modal type i.e(Monument, composite etc)
                let exists = this.formFields.composite_products.includes(obj);
                let price = obj.product_cost ? obj.product_cost: obj.price;
                if (type == 'monument'){
                    price = price > obj.override_selling_price ? price : obj.override_selling_price;
                }
                let computer_selling_price = obj.override_selling_price ? obj.override_selling_price : obj.selling_price ? obj.selling_price : obj.product_cost
                let installationAmount = obj.installation ? obj.installation.installation_amount : 0;

                if (!exists){
                    let customObj = {
                        [type]: [{id: obj.id, product_number: obj.product_number, item_name: obj.item_name}],
                        id: 0, quantity:1, price: price, price_override: price, computer_selling_price:computer_selling_price, installation_price: installationAmount, installation:0
                    };
                    this.formFields.composite_products.push(customObj)
                }
            },
            removeProduct: function(index, id){
                this.formFields.composite_products.splice(index,1); // for instantly removing product from list
                console.log(id)
                if (id){
                    console.log("Inside")
                    deleteCompositeProduct(id, (response) =>{
                        console.log("Product Deleted " + response)
                    })
                }
            },

            /** Pagination*/
            first:function(){
                if (Object.keys(this.$store.state[this.axiosParams.module].firstRecord).length > 0){
                    this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                    if(this.formFields.image)
                        this.imageData = this.imagePath+this.formFields.image;
                    else
                        this.imageData = this.imageDefault;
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
                this.$refs['inputFile','inputFile1'].reset();
                this.imageData = this.imageDefault;
                this.formFields = {
                    id:0,
                    composite_products:[],
                    documents: {image: null, files: []}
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
            downloadFile:function(src){
                let formData = new FormData();
                formData.append('module', this.axiosParams.module);
                formData.append('file', src);
                downloadFile(formData, (response)=>{
                    console.log(response)
                });
            },
            setCurrentRecord(){
                // Set current Record in store for PDF generation
                this.$store.state[this.axiosParams.module].currentRecord = this.formFields;
            },
            setImageModalData(src, title){
                this.modalData.src = src;
                this.modalData.title = title;
            },
            deleteFile(id,index) {
                if (confirm("Do you really want to delete this file?")) {
                    this.axiosParams.id = id;
                    deleteProductFile(this.axiosParams, (response) => {
                        if (response.data) {
                            this.formFields.files.splice(index, 1);

                        } else {
                            console.log(response.data);
                        }
                    })
                }
            },
            downloadDocument(src,name) {
                let formData = new FormData();
                formData.append('module', this.axiosParams.module);
                formData.append('file', src);
                formData.append('name', name);
                downloadFile(formData, (response) => {
                    console.log(response)
                });
            },
            previewImage: function(event) {
                let input = event.target;
                let  FileSize = input.files[0].size / 1024 / 1024; // in MiB
                if (FileSize > 2 ||input.files[0].type.indexOf("image") == -1) {
                    // alert('Invalid image type or File size exceeds 2 MB');
                    this.makeToast({title : 'Error', message: 'Invalid image type or File size exceeds 2 MB', variant : 'danger', duration : 5000});

                    this.$refs['inputFile'].reset();
                    this.imageData = this.imageDefault;
                    return false;
                }
                else {
                    if (input.files && input.files[0]) {
                        let reader = new FileReader();
                        reader.onload = (e) => {
                            this.imageData = e.target.result;
                            this.formFields.documents.image = event.target.files[0];
                        }
                        reader.readAsDataURL(input.files[0]);
                    }

                }
            },
            checkFile: function(event) {
                let input = event.target;
                console.log(input.files);
                for (let i = 0; i < input.files.length; i++) {
                    let FileSize = input.files[i].size / 1024 / 1024; // in MiB
                    console.log(input.files[i]);
                    if (FileSize > 2 ||(input.files[i].type != "application/vnd.ms-excel" && input.files[i].type != "text/plain" && input.files[i].type != "application/pdf" && input.files[i].type != "application/doc" && input.files[i].type != "application/vnd.openxmlformats-officedocument.wordprocessingml.document" && input.files[i].type != "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet")) {

                        this.makeToast({title : 'Error', message: 'Invalid file type or file size exceeds 2 MB', variant : 'danger', duration : 5000});
                        this.$refs['inputFile1'].reset();
                        return false;
                    }
                }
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
    .custom-margin{
        margin-top:-1.5rem;
        margin-left: -0.4rem;
        margin-bottom: -0.9rem;
    }
    .heading-of-row{
        padding-left: 1rem;
    }
    .general-information-row-1, .general-information-row-2, .general-information-row-3,
    .selling-price-row,.documents-row div{
        display: flex;
        margin: 0.5rem 0;
        padding-left: 1rem;
    }
    .general-information-row-1 div, .general-information-row-2 div,.general-information-row-3 div,
    .selling-price-row div,.documents-row div{
        display: flex;
    }
    .general-information-row-1 div label, .general-information-row-2 div label, .general-information-row-3 div label,
    .selling-price-row div label, .documents-row div label{
        margin: auto 0.5rem;
        white-space: nowrap !important;
    }
    .product-row
    {
        display: flex;
        /*margin: 0.5rem 0;*/
        padding: 0.5rem;
    }
    .product-row div
    {
        display: flex;
        margin: 0 10px;
    }
    .product-row div label{
        margin: auto 0.5rem;
        white-space: nowrap !important;
    }
    .product-row div input{
        border: 1px solid #dee2e6 !important;
        margin: auto;
    }

    input,textarea,select{
        border: 1px solid #c4c4c4 !important;
        margin: auto;
        font-size: 0.75rem;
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
    .input-price{
        width: 10rem;
    }
    .input-category{
        width: 32.2rem;
    }
    .input-product{
        width:320px;
    }
    .product-image{
        width: 8rem;
        height: 8rem;
    }
    .description-width{
        min-width: 28rem;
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

    .input-product-xl{
        width: 30rem;
    }
    .input-product-lg{
        width: 10rem;
    }
    .input-product-md{
        width: 6rem;
    }
    .input-product-sm{
        width: 4rem;
    }
    .product-image {
        width: 10rem;
        height: 8rem;
    }
    .product-color{
        color:#6C757D;
    }
    .dropdown-header{
       font-weight:bold;
    }
    .file-container > div {
        opacity: 0;
        transition: 1s;
    }

    .file-container:hover > div {
        opacity: 1;
    }
</style>
