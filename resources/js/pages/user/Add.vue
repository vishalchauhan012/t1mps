<template>
    <div>
        <div v-if="!hideInModal">
            <h5 class="mx-2 my-1 custom-view-heading"> {{ formFields.id ? 'Edit' : 'Add'}} User Information</h5>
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
                            <hr>

                            <div class="company-row">
                                <div>
                                    <h6 class="my-auto ml-2 custom-form-heading">User Information</h6>
                                </div>
                            </div>

                            <div class="company-row">
                                <div>
                                    <label class="font-weight-bold">Name:</label>
                                    <b-form-input type="text" :disabled="hideInModal" class="input-xl" name="name" size="sm" v-model="formFields.name"></b-form-input>
                                </div>
                            </div>
                            <div class="company-row">
                                <div>
                                    <label class="font-weight-bold">Email Address:</label>
                                    <b-form-input type="text" :disabled="hideInModal" class="input-xl" name="address" size="sm" v-model="formFields.email"></b-form-input>
                                </div>
                            </div>

                            <div class="company-row">
                                <div>
                                    <label class="font-weight-bold">Phone:</label>
                                    <b-form-input type="text" :disabled="hideInModal" class="input-xl" name="contact" size="sm" v-model="formFields.phone_number"></b-form-input>
                                </div>
                            </div>
                            <div class="company-row">
                                <div>
                                    <label class="font-weight-bold">User Role</label>
                                    <b-dropdown no-caret class="border rounded input-lg m-0 py-1 dropdown-width" toggle-class="p-0 py-1 my-n1" size="sm" variant="none" :disabled="hideInModal">

                                        <template #button-content>
                                            <div class="d-flex">
                                                <small>{{userType}}</small>
                                                <small class="w-25 ml-auto custom-caret-agreement"></small>
                                            </div>
                                        </template>

                                        <b-dropdown-group class="overflow-auto scroll px-1" >
                                            <b-form-input
                                                size="sm"
                                                placeholder="Search..."
                                                class="d-none"
                                                :disabled="hideInModal"
                                            ></b-form-input>

                                            <template v-if="roles.length > 0">
                                                <template v-for="(obj, key) of roles">
                                                    <b-dropdown-group>
                                                        <b-dropdown-item-button :key="key" @click="formFields.role_id = obj.value">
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

                                <div>
                                    <label class="font-weight-bold">User Status</label>
                                    <b-dropdown no-caret class="border rounded input-lg m-0 py-1 dropdown-width" toggle-class="p-0 py-1 my-n1" size="sm" variant="none" :disabled="hideInModal">

                                        <template #button-content>
                                            <div class="d-flex">
                                                <small>{{loginStatus}}</small>
                                                <small class="w-25 ml-auto custom-caret-agreement"></small>
                                            </div>
                                        </template>

                                        <b-dropdown-group class="overflow-auto scroll px-1" >
                                            <b-form-input
                                                size="sm"
                                                placeholder="Search..."
                                                class="d-none"
                                                :disabled="hideInModal"
                                            ></b-form-input>

                                            <template v-if="userStatus.length > 0">
                                                <template v-for="(obj, key) of userStatus">
                                                    <b-dropdown-group>
                                                        <b-dropdown-item-button :key="key" @click="formFields.status = obj.val">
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

                                    <div>
                                        <br>
                                        <hr>
                                       <!-- <div class="company-row">
                                            <div>
                                                <h5 class="mx-2 my-1 custom-view-heading">Family Information</h5>
                                            </div>
                                        </div>-->
                                        <div class="company-row" v-if="!hideInModal">
                                            <div>
                                                <h6 class="my-auto ml-2 custom-form-heading">Family Information</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="company-row" v-if="!hideInModal">
                                        <div >
<!--                                            class="col-6 m-0"-->
                                            <label class="font-weight-bold">Family</label>

                                            <b-dropdown no-caret class="dropdown b-dropdown border rounded input-lg m-0 dropdown-width btn-group" toggle-class="p-0"
                                                        size="sm" variant="none" style="width: 12rem; height: 27px;">

                                                <template #button-content>
                                                    <div class="d-flex">
                                                        <small>{{userFamily}}</small>
                                                        <small class="w-25 ml-auto custom-caret-form"></small>
                                                    </div>
                                                </template>

                                                <b-dropdown-group class="overflow-auto scroll px-1">
                                                    <b-form-input
                                                        size="sm"
                                                        placeholder="Search..."
                                                        class="mt-1"
                                                        v-model="searchUserFamily"
                                                    ></b-form-input>

                                                    <template v-if="userFamilies.length > 0">
                                                        <template v-for="(obj, key) of userFamilies">
                                                            <b-dropdown-group>
                                                                <b-dropdown-item-button class="small" :key="key"
                                                                                        @click="setUserFamily(userFamilyStatus.familyId = obj.value)">
                                                                    {{obj.text}}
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
    import {
        saveRecord,
        fetchRecord,
        deleteRecord,
        nextRecord,
        previousRecord,
        firstRecord,
        lastRecord,
    } from "../../helpers/axios";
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
                    email: null,
                    phone_number: null,
                    role_id: null,
                    status: null,
                    family: null,
                },
                userFamilyStatus:{
                    familyId: null,
                },
                userStatus:[
                    {val:1, text:'Active'},
                    {val:0, text:'Inactive'},
                ],
                axiosParams: {module: 'user'},
                alertMessage:'',
                searchUserFamily: "",
                hideAlert:true,
                successResponse: false,
                errorResponse: false,
                saveDisabled:false,
            }
        },
        metaInfo() {
            return {
                title: `${this.formFields.id ? 'Edit' : 'Add'} User`,
            }
        },
        created() {
            eventBus.$on(event.SAVE_USER, this.storeUser);
            eventBus.$on(event.FIRST_USER_RECORD, this.first);
            eventBus.$on(event.LAST_USER_RECORD, this.last);
            eventBus.$on(event.NEXT_USER_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_USER_RECORD, this.prev);
            eventBus.$on(event.GET_USER, this.getUser);
            eventBus.$on(event.ADD_USER, this.clearForm);
            eventBus.$on(event.DELETE_USER, this.deleteRecord);
        },
        destroyed() {
            eventBus.$off(event.SAVE_USER, this.storeUser);
            eventBus.$off(event.FIRST_USER_RECORD, this.first);
            eventBus.$off(event.LAST_USER_RECORD, this.last);
            eventBus.$off(event.NEXT_USER_RECORD, this.next);
            eventBus.$off(event.PREVIOUS_USER_RECORD, this.prev);
            eventBus.$off(event.GET_USER, this.getUser);
            eventBus.$off(event.ADD_USER, this.clearForm);
            eventBus.$off(event.DELETE_USER, this.deleteRecord);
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
            for (let opt of this.$store.state.userRole.recordList){
                let obj = {value: opt.id, text: opt.title};
                options.push(obj);
            }
            return options;
        },
            userType(){
                let opt = "Select";
                if (this.formFields.role_id != null){
                    opt = this.$store.state.userRole.recordList.filter(obj => obj.id == this.formFields.role_id);
                    opt = opt.length > 0 ? opt[0].title : opt;// Return object instead of array of object
                }
                return opt
            },
            userFamily(){
              let opt = "Select";
              if (this.userFamilyStatus.familyId != null){
                  opt = this.$store.state.user.userFamilies.filter(obj => obj.id == this.userFamilyStatus.familyId );
                  if (opt[0].email)
                  opt = opt.length > 0 ? opt[0].email : opt;
              }
              return opt
            },
            userFamilies(){
                let options = [];
                for (let opt of this.$store.state.user.userFamilies){
                    let obj = {value: opt.id, text: opt.email};
                    if (obj.text)
                    options.push(obj);
                }
                if (this.searchUserFamily != '') {
                    options = options.filter(obj => obj.text.toUpperCase().indexOf(this.searchUserFamily.toUpperCase()) > -1)
                }
                return options;
            },
            loginStatus(){
                let opt = "Select";
                if (this.formFields.status != null){
                    opt = this.userStatus.filter(obj => obj.val == this.formFields.status );
                    opt = opt.length > 0 ? opt[0].text : opt;
                }
                return opt
            },
        },
        components:{
            Toolbar
        },
        beforeCreate(){
            if(!this.$store.getters.isAdmin)
                this.$router.push( '/access-denied');
        },
        mounted() {
            this.formFields.id = this.$props.id ? this.$props.id : 0;
            this.getUser(this.formFields.id);
        },
        methods: {

            /** CRUD */
            getUser: function(id){
                if (id){
                    // Get data from store if exists
                    let record = Object.values(this.$store.state.user.recordList).find(obj => obj.id == id);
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
                // Get user Info List
                if(this.$store.state.userRole.recordList.length == 0)
                    this.$store.dispatch('getModuleInfo', {module:'userRole'});

                if (this.$store.state[this.axiosParams.module].columnList.length == 0)
                    this.$store.dispatch('getColumnList', this.axiosParams);

                if (this.$store.state[this.axiosParams.module].recordList.length == 0)
                    this.$store.dispatch('getModuleInfo', this.axiosParams)

                if (this.$store.state[this.axiosParams.module].userFamilies.length == 0)
                    this.$store.dispatch('getUserFamiliesInfo', this.axiosParams);
            },
            setUserFamily : function(id){
                // let records = Object.values(this.$store.state.user.userFamilies).find(obj => obj.id == id);
                if (id){
                  let record = Object.values(this.$store.state.user.userFamilies).find(obj => obj.id == id );
                this.formFields.family = 1;
                    this.formFields.email = record.email;
                    this.formFields.phone_number = record.phone;
                    this.formFields.name = record.name_on_stone;
                    record = '';
                }

            },
            storeUser: function(){
                this.saveDisabled = true; //Disabling save button
                let data = this.formFields;
                let formData = new FormData();
                formData.append('data',JSON.stringify(data));

                saveRecord(this.axiosParams, formData, (response) =>  {
                    if (response.data[0]){
                        this.alertMessage = (response.data[response.data.length - 1]);
                        this.makeToast({title: "Error", message:this.alertMessage, variant: "danger", duration: 5000});
                        this.alertMessage = '';
                    }
                    else{
                        let status = this.formFields.id ? 'Updated': 'Added';
                        this.alertMessage = `Record Successfully ${status}`;
                        let emailMessage = " And Email has been set to user!!";
                        this.makeToast({title: "User "+status, message: status == "Added" ?  this.alertMessage+emailMessage : this.alertMessage, variant: "success"});
                        this.successResponse = false;
                        //this.handleAlert();
                        this.alertMessage = '';
                        this.formFields = response.data;

                        this.axiosParams.data = response.data;
                        this.$store.commit('appendOrUpdateInRecordList',this.axiosParams);
                    }
                })
            },
            deleteRecord: function (id) {
                if (confirm("Do you really want to delete this record?")){
                    this.axiosParams.id = id;
                    this.$store.dispatch('removeRecordFromList', this.axiosParams);
                    deleteRecord(this.axiosParams, (response) => {
                        if (response.data){
                            if (this.$store.state[this.axiosParams.module].recordList.length == 0) {
                                this.clearForm();
                            }
                            else {
                                //this.$store.dispatch('removeRecordFromList', this.axiosParams);
                                this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                                let params = {module:'quote',detail:'company',id:this.axiosParams.id}
                                this.$store.dispatch('removeDetailFromList', params);
                            }
                        }
                        else{
                            console.log(response.data);
                        }
                    })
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
                    role_id: null,
                    status: null,
                    email: null,
                    family: null,
                    name: null,
                    phone_number: null,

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
                    id: 'collaboration-toast',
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
    .input-email {
        width: 15.4rem;
    }
    .product-color {
        color: #6C757D;
    }
</style>
