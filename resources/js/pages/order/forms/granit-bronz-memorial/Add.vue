<template>

    <div>

        <Content :formFields="formFieldsData"></Content>

        <PDF :title="'printGranitBronzMemorialForm'">

            <div slot="header">
                <div class="d-flex justify-content-center">
                    <h3>Granit Bronz Memorial Order Form</h3>
                </div>
            </div>

            <div slot="body">
                <Content :formFields="formFieldsData"></Content>
            </div>

        </PDF>

    </div>

</template>

<script>
import PDF from "../../../../Modules/PDF-Modal";
import Content from "./Content";
import {fetchRecord} from "../../../../helpers/axios";

export default {
    name: "GranitBronzMemorialForm",
    props: {
        id:{
            type: Number,
            default: null
        },
    },
    components:{
        PDF,
        Content
    },
    metaInfo() {
        return {
            title: 'Granit Bronz Memorial Form'
        }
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
        formFieldsData (){
            if (this.formFields.granit_bronz_memorial == null){
                this.formFields.granit_bronz_memorial = {};
            }
            if (this.formFields.company == null){
                this.formFields.company = {};
            }
            if (this.formFields.invoice == null){
                this.formFields.invoice = {payments:[]};
            }

            if (this.formFields.granit_bronz_memorial.order_types == undefined)
                this.formFields.granit_bronz_memorial.order_types = [];
            else if (typeof this.formFields.granit_bronz_memorial.order_types == 'string')
                this.formFields.granit_bronz_memorial.order_types = this.formFields.granit_bronz_memorial.order_types.split(',');

            if (this.formFields.granit_bronz_memorial.vases == undefined)
                this.formFields.granit_bronz_memorial.vases = [];
            else if (typeof this.formFields.granit_bronz_memorial.vases == 'string')
                this.formFields.granit_bronz_memorial.vases = this.formFields.granit_bronz_memorial.vases.split(',');

            if (this.formFields.granit_bronz_memorial.oxidation_colors == undefined)
                this.formFields.granit_bronz_memorial.oxidation_colors = [];
            else if (typeof this.formFields.granit_bronz_memorial.oxidation_colors == 'string')
                this.formFields.granit_bronz_memorial.oxidation_colors = this.formFields.granit_bronz_memorial.oxidation_colors.split(',');

            if (this.formFields.granit_bronz_memorial.letter_styles == undefined)
                this.formFields.granit_bronz_memorial.letter_styles = [];
            else if (typeof this.formFields.granit_bronz_memorial.letter_styles == 'string')
                this.formFields.granit_bronz_memorial.letter_styles = this.formFields.granit_bronz_memorial.letter_styles.split(',');

            if (this.formFields.granit_bronz_memorial.scroll_types == undefined)
                this.formFields.granit_bronz_memorial.scroll_types = [];
            else if (typeof this.formFields.granit_bronz_memorial.scroll_types == 'string')
                this.formFields.granit_bronz_memorial.scroll_types = this.formFields.granit_bronz_memorial.scroll_types.split(',');

            if (this.formFields.granit_bronz_memorial.custom_colors == undefined)
                this.formFields.granit_bronz_memorial.custom_colors = [];
            else if (typeof this.formFields.granit_bronz_memorial.custom_colors == 'string')
                this.formFields.granit_bronz_memorial.custom_colors = this.formFields.granit_bronz_memorial.custom_colors.split(',');

            if (this.formFields.granit_bronz_memorial.layouts == undefined)
                this.formFields.granit_bronz_memorial.layouts = [];
            else if (typeof this.formFields.granit_bronz_memorial.layouts == 'string')
                this.formFields.granit_bronz_memorial.layouts = this.formFields.granit_bronz_memorial.layouts.split(',');

            return this.formFields;
        }
    },
    data(){
        return {
            formFields:{
                id:0
            },
            axiosParams: {module: 'order/granit_bronz_memorial'},
        }
    },
    mounted() {
        this.formFields.id = this.$props.id ? this.$props.id : 0;
        this.getRecord();
    },
    methods:{
        getRecord(){
            this.axiosParams.id = this.formFields.id;
            fetchRecord(this.axiosParams, (response) => {
                this.formFields = response.data;
            })
        },
    },
    metaInfo() {
        return {
            title: 'Granit Bronz Memorial Form'
        }
    },

}
</script>

<style scoped>
</style>
