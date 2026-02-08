<template>
    <div>

        <div v-if="!hideInModal" class="non-print-elm">
            <h5 class="mx-2 my-1 custom-view-heading">Maintainence Work Order Form</h5>
            <div class="bg-toolbar">
                <Toolbar :id="formFields.id" :saveDisabled="saveDisabled"></Toolbar>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">

                <Content :formFields="formData" :hide-in-modal="hideInModal" :saveDisabled="saveDisabled"></Content>

            </div>
        </div>


        <PDF :title="'printMaintainenceWorkOrder'">

            <div slot="header" class="pdf-custom-margin-form">
                <div class="d-flex justify-content-center">
                    <h3>MAINTAINENCE WORK ORDER FORM</h3>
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

    import PDF from "../../../Modules/PDF-Modal";
    import Toolbar from "./Toolbar";
    import {event, eventBus} from "../../../event-bus/event-bus";
    import Content from './Content';
    import {filterRecords, saveRecord, fetchRecord, deleteRecord} from "../../../helpers/axios";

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
                    actual_man_hours: null,
                    department: null,
                    description_of_problem: null,
                    equipment: null,
                    estimated_man_hours: null,
                    location: null,
                    perform_work_order: null,
                    person_assigned: null,
                    type_of_repair: null,
                    urgency: null,
                    work_order_completed: null,
                    date: null,
                    person_requesting: null,
                    dayName: null,
                },

                axiosParams: {module: 'maintenanceWorkOrder'},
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
                return this.formFields;
            }
        },
        created() {
            eventBus.$on(event.SAVE_WORK_ORDER, this.save);
            eventBus.$on(event.FIRST_WORK_ORDER_RECORD, this.first);
            eventBus.$on(event.LAST_WORK_ORDER_RECORD, this.last);
            eventBus.$on(event.NEXT_WORK_ORDER_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_WORK_ORDER_RECORD, this.prev);
            eventBus.$on(event.GET_WORK_ORDER, this.getRecord);
            eventBus.$on(event.DELETE_WORK_ORDER, this.deleteRecord);
            eventBus.$on(event.ADD_WORK_ORDER, this.clearForm);
        },
        destroyed() {
            eventBus.$off(event.SAVE_WORK_ORDER);
            eventBus.$off(event.FIRST_WORK_ORDER_RECORD,);
            eventBus.$off(event.LAST_WORK_ORDER_RECORD);
            eventBus.$off(event.NEXT_WORK_ORDER_RECORD);
            eventBus.$off(event.PREVIOUS_WORK_ORDER_RECORD);
            eventBus.$off(event.GET_WORK_ORDER);
            eventBus.$off(event.DELETE_WORK_ORDER);
            eventBus.$off(event.ADD_WORK_ORDER);
        },
        beforeCreate(){
            if(!this.$store.getters.isPermitted({resource:'Maintenance',action:'read'}))
                this.$router.push( '/access-denied');
        },
        mounted() {
            this.formFields.id = this.$props.id ? this.$props.id : 0;
            // Add new Week if id is 0 and week does not exists already
            this.getColumns();
            this.getRecords();

            if(this.formFields.id > 0){
                this.getRecord(this.formFields.id);
            }
        },
        methods: {
            /** CRUD */
            getRecord: function(id){

                if (id){
                    let record = Object.values(this.$store.state[this.axiosParams.module].recordList).find(obj => obj.id == id);
                    if (record != undefined){
                        this.formFields = {...record};

                        const dayOfWeek = new Date(this.formFields.date).getDay();
                        this.formFields.dayName = isNaN(dayOfWeek) ? null :
                            ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'][dayOfWeek];
                    }
                    else{
                        this.axiosParams.id = id;
                        fetchRecord(this.axiosParams, (response) => {
                            this.formFields = response.data;
                            this.axiosParams.data = this.formFields;

                            const dayOfWeek = new Date(this.formFields.date).getDay();
                            this.formFields.dayName = isNaN(dayOfWeek) ? null :
                                ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'][dayOfWeek];
                            this.$store.commit('appendOrUpdateInRecordList', this.axiosParams);
                        })
                    }
                }
            },
            getRecords(){
                if (this.$store.state[this.axiosParams.module].recordList.length == 0){
                    this.$store.dispatch('getModuleInfo', this.axiosParams);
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
                    }
                    else {
                        let message = `Record Successfully ${this.formFields.id ? 'Updated' : 'Added'}`;
                        this.makeToast({title:'Success', message:message, variant:'success'});
                        this.formFields = response.data;
                        this.axiosParams.data = response.data;

                        const dayOfWeek = new Date(this.formFields.date).getDay();
                        this.formFields.dayName = isNaN(dayOfWeek) ? null :
                            ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'][dayOfWeek];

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
                            if (this.$store.state[this.axiosParams.module].firstRecord)
                                this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                            else
                                this.formFields = {id:0, workOrder_list:[]};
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
                this.formFields = {id:0,
                    };
            },
        },
        metaInfo() {
            return {
                title: 'Maintainence Work Order Form'
            }
        },
    }
</script>

<style scoped>
    table.table-bordered, table.table-bordered > thead > tr > th, table.table-bordered > tbody > tr > td,
    table.table-bordered > tfoot > tr > td {
        border: 1px solid #000 !important;
    }
/*    pdf generating*/
    .pdf-custom-margin-form{
        margin-top:1rem !important;
        margin-left: 1rem !important;
        margin-right: 1rem !important;
    }
</style>
