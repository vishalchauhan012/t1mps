<template>
    <div>
        <Content :formFields="formFieldData" :production_id="production_id" :order_id="id"></Content>

        <PDF :title="'printMemorialProduction'">

            <div slot="header" class="">
                <div class="mt-5 d-flex justify-content-center">
                    <h3>MEMORIAL PRODUCTION FORM</h3>
                </div>
            </div>

            <div slot="body">
                <Content :formFields="formFieldData" :inPdf="true"></Content>
            </div>

            <div slot="footer"></div>
        </PDF>

    </div>

</template>

<script>

    import PDF from "../../../../Modules/PDF-Modal";
    import Content from "./Content";
    import {fetchRecord} from "../../../../helpers/axios";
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
        computed:{
          formFieldData(){
             console.log(this.formFields.granit_bronz_memorial.letter_styles)
              if (this.formFields.granit_bronz_memorial.letter_styles == undefined)
                  this.formFields.granit_bronz_memorial.letter_styles = [];

              return this.formFields;
          }
        },
        data() {
            return  {
                formFields:{
                    id:0,
                    products:[],
                    company:{},
                    invoice:{},
                    memorial_production:{}
                },
                axiosParams: {module: 'order/memorialProduction'},
                saveDisabled:false,
            }
        },
        components:{
            PDF,
            Content
        },
        mounted() {
            this.formFields.id = this.$props.id ? this.$props.id : 0;
            this.formFields.production_id = this.$props.production_id ? this.$props.production_id : 0;

            this.getMemorialProduction();
        },
        methods:{
            getMemorialProduction(){
                this.axiosParams.id = this.formFields.id;
                fetchRecord(this.axiosParams, (response) => {
                    this.formFields = response.data;

                    // this.formFields = response.data.memorial_production;

                    // this.formFields.products = response.data.products;
                    // this.formFields.company = response.data.company;
                    // this.formFields.invoice = response.data.invoice;
                    // this.formFields.order_date = response.data.date;
                    //
                    this.formFields.production_id = this.$props.production_id ? this.$props.production_id : 0;

                })
            },
            getDayOfWeek:function(date) {
                if(date != null){
                    const dayOfWeek = new Date(date).getDay();

                    return isNaN(dayOfWeek) ? null :
                        ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'][dayOfWeek];
                }
            },
        },
    }
</script>

<style scoped>
</style>
