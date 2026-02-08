<template>
    <div>

        <div v-if="!hideInModal" class="non-print-elm">
            <h5 class="mx-2 my-1 custom-view-heading">Installation Production - {{ formFields.id ? 'Edit' : 'Add'}}</h5>
            <div class="bg-toolbar">
                <Toolbar :id="formFields.id" :saveDisabled="saveDisabled"></Toolbar>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <Content :formFields="formData" :hide-in-modal="hideInModal"></Content>
            </div>
        </div>

        <PDF :title="'printInstallationProduction'">

            <div slot="header">
                <div class="d-flex justify-content-center">
                    <h3>INSTALLATION PRODUCTION FORM</h3>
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
                    install_production_list:[]
                },
                axiosParams: {module: 'installationProduction'},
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
                    this.formFields.week_of = this.getCurrentWeek().week;
                }
                return this.formFields;
            }
        },
        created() {
            eventBus.$on(event.SAVE_INSTALLATION_PRODUCTION, this.save);
            eventBus.$on(event.DELETE_INSTALLATION_PRODUCTION, this.deleteRecord);
            eventBus.$on(event.FIRST_INSTALLATION_PRODUCTION_RECORD, this.first);
            eventBus.$on(event.LAST_INSTALLATION_PRODUCTION_RECORD, this.last);
            eventBus.$on(event.NEXT_INSTALLATION_PRODUCTION_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_INSTALLATION_PRODUCTION_RECORD, this.prev);
            eventBus.$on(event.GET_INSTALLATION_PRODUCTION, this.getRecord);
            eventBus.$on(event.ADD_INSTALLATION_PRODUCTION, this.clearForm);
        },
        destroyed() {
            eventBus.$off(event.SAVE_INSTALLATION_PRODUCTION);
            eventBus.$off(event.DELETE_INSTALLATION_PRODUCTION);
            eventBus.$off(event.FIRST_INSTALLATION_PRODUCTION_RECORD,);
            eventBus.$off(event.LAST_INSTALLATION_PRODUCTION_RECORD);
            eventBus.$off(event.NEXT_INSTALLATION_PRODUCTION_RECORD);
            eventBus.$off(event.PREVIOUS_INSTALLATION_PRODUCTION_RECORD);
            eventBus.$off(event.GET_INSTALLATION_PRODUCTION);
            eventBus.$off(event.ADD_INSTALLATION_PRODUCTION);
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
                let currentDate = new Date();
                let oneJan = new Date(currentDate.getFullYear(),0,1);
                let numberOfDays = Math.floor((currentDate - oneJan) / (24 * 60 * 60 * 1000));
                let currentWeek = Math.floor(( currentDate.getDay() + 1 + numberOfDays) / 7);

                const month = currentDate.getMonth() + 1
                const day = String(currentDate.getDate()).padStart(2, '0');
                const year = currentDate.getFullYear();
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
                this.formFields = {id:0,install_production_list:[]};
            },
        },
        metaInfo() {
            return {
                title: 'Installation Production'
            }
        },
    }
</script>

<style scoped>
</style>
