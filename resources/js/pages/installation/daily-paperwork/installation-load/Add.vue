<template>
    <div>

        <div v-if="!hideInModal" class="non-print-elm">
            <h5 class="mx-2 my-1 custom-view-heading">Daily Installation Load Check List - {{ formFields.id ? 'Edit' : 'Add'}}</h5>
            <div class="bg-toolbar">
                <Toolbar :id="formFields.id" :saveDisabled="saveDisabled"></Toolbar>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <Content :formFields="formData" :hide-in-modal="hideInModal"></Content>
            </div>
        </div>

        <PDF :title="'printDailyInstallationLoadCheckList'" style="margin-left: -2.5rem !important;">
y
            <div slot="header">
                <div class="d-flex justify-content-center">
                    <h3>DAILY INSTALLATION LOAD CHECK LIST </h3>
                </div>
            </div>

            <div slot="body">
                <Content :formFields="formData" :inPDF="true"></Content>
            </div>

            <div slot="footer"></div>
        </PDF>

    </div>

</template>

<script>

    import Toolbar from "./Toolbar";
    import PDF from "../../../../Modules/PDF-Modal";
    import {event, eventBus} from "../../../../event-bus/event-bus";
    import Content from "./Content";
    import {saveRecord, fetchRecord, deleteRecord} from "../../../../helpers/axios";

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
            return {
                formFields: {
                    id: 0,
                    daily_load_list:[]
                },
                axiosParams: {module: 'installer'},
                saveDisabled: false,
            }
        },
        components: {
            PDF,
            Content,
            Toolbar
        },
        computed: {
            formData(){
                if (this.formFields.id == 0){
                    this.formFields.date = this.getCurrentWeek().date;
                }
                return this.formFields;
            }
        },
        created() {
            eventBus.$on(event.SAVE_INSTALLER, this.save);
            eventBus.$on(event.DELETE_INSTALLER, this.deleteRecord);
            eventBus.$on(event.FIRST_INSTALLER_RECORD, this.first);
            eventBus.$on(event.LAST_INSTALLER_RECORD, this.last);
            eventBus.$on(event.NEXT_INSTALLER_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_INSTALLER_RECORD, this.prev);
            eventBus.$on(event.GET_INSTALLER, this.getRecord);
            eventBus.$on(event.ADD_INSTALLER, this.clearForm);
        },
        destroyed() {
            eventBus.$off(event.SAVE_INSTALLER);
            eventBus.$off(event.DELETE_INSTALLER);
            eventBus.$off(event.FIRST_INSTALLER_RECORD,);
            eventBus.$off(event.LAST_INSTALLER_RECORD);
            eventBus.$off(event.NEXT_INSTALLER_RECORD);
            eventBus.$off(event.PREVIOUS_INSTALLER_RECORD);
            eventBus.$off(event.GET_INSTALLER);
            eventBus.$off(event.ADD_INSTALLER);
        },
        beforeCreate(){
            if(!this.$store.getters.isPermitted({resource:'Installation',action:'read'}))
                this.$router.push( '/access-denied');
        },
        mounted() {
            this.formFields.id = this.$props.id ? this.$props.id : 0;
            if(!this.$store.getters.isPermitted({resource:'Installation',action:'create'}) && !this.$store.getters.isPermitted({resource:'Installation',action:'update'}))
                this.$props.hideInModal = true;
            if(this.formFields.id > 0 && !this.$store.getters.isPermitted({resource:'Installation',action:'update'}))
                this.hideinAuth = true;
            // Add new Week if id is 0 and week does not exists already
            this.getColumns();
            this.getRecords();
            if(this.formFields.id > 0)
                this.getRecord(this.formFields.id);
        },
        methods: {
            /** CRUD */
            getRecord: function(id){

                if (id){
                    let record = Object.values(this.$store.state[this.axiosParams.module].recordList).find(obj => obj.id == id);
                    if (record != undefined){
                        this.formFields = {...record};
                    }
                    else{
                        this.axiosParams.id = id;
                        fetchRecord(this.axiosParams, (response) => {
                            this.formFields = response.data;
                            this.axiosParams.data = this.formFields;
                            this.$store.commit('appendOrUpdateInRecordList', this.axiosParams);
                        })
                    }
                }
            },
            getRecords(){
                if (this.$store.state[this.axiosParams.module].recordList.length == 0){
                    this.$store.dispatch('getModuleInfo', this.axiosParams);
                }

                // Only for this module (Get all orders)
                if (this.$store.state.order.recordList.length == 0){
                    this.$store.dispatch('getModuleInfo', {module:'order'});
                }
            },
            getColumns(){
                if (this.$store.state[this.axiosParams.module].columnList.length == 0){
                    this.$store.dispatch('getColumnList', this.axiosParams);
                }
            },
            save() {

                this.saveDisabled = true; //Disabling save button
                let data = this.formFields
                let formData = new FormData();
                formData.append('data', JSON.stringify(data));

                saveRecord(this.axiosParams, formData, (response) => {
                    if (response.data.errorInfo) {
                        let message = (response.data.errorInfo[response.data.errorInfo.length - 1]);
                        this.makeToast({title:'Error', message:message, variant:'danger'});
                    } else {
                        let message = `Record Successfully ${this.formFields.id ? 'Updated' : 'Added'}`;
                        this.makeToast({title:'Success', message:message, variant:'success'});
                        this.formFields = response.data;
                        this.axiosParams.data = response.data;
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
                            if(this.$store.state[this.axiosParams.module].firstRecord)
                                this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                            else
                                this.formFields = {id:0, sandblast_list:[]};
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

            /** Generic */
            getCurrentWeek(){
                let currentdate = new Date();
                let oneJan = new Date(currentdate.getFullYear(),0,1);
                let numberOfDays = Math.floor((currentdate - oneJan) / (24 * 60 * 60 * 1000));
                let currentWeek = Math.floor(( currentdate.getDay() + 1 + numberOfDays) / 7);

                const month = currentdate.getMonth() + 1
                const day = String(currentdate.getDate()).padStart(2, '0');
                const year = currentdate.getFullYear();
                // const date = month  + '/'+ day  + '/' + year;
                const date = year  + '-' + month + "-" + day;

                return {week:currentWeek, date:date};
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
            clearForm: function(){
                this.formFields = {id:0,daily_load_list:[]};
            },
        },
        metaInfo() {
            return {
                title: 'Daily Installation Load Check List'
            }
        },
    }
</script>

<style scoped>
</style>
