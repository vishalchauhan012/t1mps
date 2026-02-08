<template>

    <div>
        <h5 class="mx-2 my-1 custom-view-heading non-print-elm">Memorial Production Form</h5>
        <div class="d-flex non-print-elm justify-content-center bg-toolbar my-2 p-1">
            <button type="button" class="btn-info mx-1 px-4 w-auto custom-infobtn-toolbar custom-infobtn-text" @click="save" :disabled="saveDisabled">
                Save<span v-if="saveDisabled" class="spinner-grow spinner-grow-sm ml-1"></span>
            </button>
            <router-link v-if="production_id != undefined"class="btn btn-sm btn-warning mx-1 px-3 custom-dangerbtn-toolbar custom-dangerbtn-text" :to="'/productions/' +production_id">Cancel</router-link>
            <router-link v-else class="btn btn-sm btn-warning mx-1 px-3 custom-dangerbtn-toolbar custom-dangerbtn-text" :to="'/orders/' +order_id">Cancel</router-link>

        </div>

        <div class="row">
            <div class="col-md-12">

                <form class="bg-white rounded mx-2 mb-2 p-3">

                    <div class="form-content">

                        <div class="memorial-production-row border rounded my-2">

                            <div class="d-block border-right px-1 pt-1 my-0">
                                <label class="font-weight-bold">Date:</label><br>
                                <label>{{formFields.order_date}}</label>

                            </div>
                            <div class="d-block border-right px-1 pt-1 my-0">
                                <label class="font-weight-bold">Day:</label><br>
                                <label>{{getDayOfWeek(formFields.order_date)}}</label>
                            </div>
                            <div class="d-block border-right px-1 pt-1 my-0">
                                <label class="font-weight-bold">Customer Name:</label><br>
                                <label>{{formFields.company.name}}</label>
                            </div>
                            <div class="d-block px-1 pt-1 my-0">
                                <label class="font-weight-bold">Invoice No.</label><br>
                                <label>{{formFields.invoice.invoice_number }}</label>
                            </div>
                        </div>

                        <div class="memorial-production-row">
                            <div>
                                <label class="font-weight-bold label-contact ml-0">Name:</label>
                                <b-form-input type="text"  class="form-control form-control-sm" size="sm" v-model="formFields.memorial_production.name"></b-form-input>
                            </div>
                            <div >
                                <label class="font-weight-bold">Last Name:</label>
                                <b-form-input type="text"  class="form-control form-control-sm" size="sm" v-model="formFields.memorial_production.last_name"></b-form-input>
                            </div>

                        </div>
                        <div class="memorial-production-row">
                            <div class="">
                                <label class="font-weight-bold input-label col-2 ml-n3">Address:</label>

                                <b-form-input
                                        class=""
                                        size="sm"
                                        v-model="formFields.memorial_production.address"
                                ></b-form-input>
                            </div>

                        </div>
                        <div class="memorial-production-row">
                            <div class="">
                                <label class="font-weight-bold input-label col-2 ml-n3">Ship To Address:</label>

                                <b-form-input
                                        class=""
                                        size="sm"
                                        v-model="formFields.memorial_production.ship_to_address"
                                ></b-form-input>
                            </div>

                        </div>
                        <div class="memorial-production-row custom-sales-row-div">
                            <div>
                                <label class="font-weight-bold ml-0">Trucking:</label>
                                <b-form-input type="text"  class="form-control form-control-sm" size="sm" v-model="formFields.memorial_production.trucking"></b-form-input>
                            </div>
                            <div>
                                <label class="font-weight-bold">Request Date:</label>
                                <label class="print-elm">{{formFields.memorial_production.request_date}}</label>
                                <b-form-datepicker  :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"  class="my-auto input-date non-print-elm" size="sm" name="date" placeholder="Choose a date" v-model="formFields.memorial_production.request_date"
                                                    today-button
                                                    reset-button
                                                    close-button
                                                    locale="en">

                                </b-form-datepicker>
                            </div>

                        </div>

                        <div class="memorial-production-row custom-sales-row-div">
                            <div class="">
                                <label class="font-weight-bold ml-0">Sales/Customer Care Rep:</label>
                                <b-form-input type="text" size="sm" v-model="formFields.memorial_production.sales_rep"></b-form-input>
                            </div>
                        </div>
                        <b-table  bordered small class="memorial-table-border"
                                 :items="formFields.products"
                                 :fields="productTableFields">

                            <template #head()="data">
                                <span class="custom-form-heading ml-2" >{{ data.label }}</span>
                            </template>

                            <!-- For non-stocking products show product_number and product_name fields as input fields
                                Otherwise just print them -->

                            <template #cell(product_number)="row">

                                <template v-if="row.item.non_stock_product && row.item.non_stock_product.length > 0">
                                    <b-form-input type="text" :disabled="hideInModal" class="input-md" name="product_number" size="sm" v-model="row.item.non_stock_product[0].product_number"></b-form-input>
                                </template>

                                <template v-if="row.item.monument && row.item.monument.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.monument[0].product_number}}</label>
                                </template>

                                <template v-if="row.item.service && row.item.service.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.service[0].product_number}}</label>
                                </template>

                                <template v-if="row.item.simple && row.item.simple.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.simple[0].product_number}}</label>
                                </template>

                                <template v-if="row.item.composite && row.item.composite.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.composite[0].product_number}}</label>
                                </template>

                            </template>

                            <template #cell(description)="row">
                                <template v-if="row.item.non_stock_product && row.item.non_stock_product.length > 0">
                                    <b-form-input type="text" :disabled="hideInModal" class="input-md" name="item_name" size="sm" v-model="row.item.non_stock_product[0].item_name"></b-form-input>
                                </template>

                                <template v-if="row.item.monument && row.item.monument.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.monument[0].description}}</label>
                                </template>

                                <template v-if="row.item.service && row.item.service.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.service[0].description}}</label>
                                </template>

                                <template v-if="row.item.simple && row.item.simple.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.simple[0].description}}</label>
                                </template>

                                <template v-if="row.item.composite && row.item.composite.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.composite[0].description}}</label>
                                </template>

                            </template>

                            <template #cell(type)="row">

                                <template v-if="row.item.monument && row.item.monument.length > 0">
                                    <label v-if="row.item.monument[0].type" class="d-flex justify-content-center product-table">{{row.item.monument[0].type.type_title}}</label>
                                </template>

                            </template>

                            <template #cell(color)="row">

                                <template v-if="row.item.monument && row.item.monument.length > 0">
                                    <label v-if="row.item.monument[0].color" class="d-flex justify-content-center product-table">{{row.item.monument[0].color.color_title}}</label>
                                </template>

                            </template>

                            <template #cell(action)="data">
                                <a class="btn btn-sm btn-danger mx-1 py-1" href="javascript:void(0)" @click="removeProduct(data.index)">
                                    <i class="fa fa-trash-o" aria-hidden="true"></i>
                                </a>
                            </template>
                        </b-table>

                        <div class="memorial-production-row my-0">
                            <div class="d-block custom-carving-row-div">
                                <div>
                                    <label class="font-weight-bold ml-0">Design and Carving Styles:</label>
                                </div>
                                <div>
                                    <b-form-group class="custom-checkbox">
                                        <b-form-checkbox-group
                                                class="custom-checkbox flex-column"
                                                v-model="formFields.memorial_production.design_carving_styles"
                                                :options="designStyleList"
                                                stacked
                                                plain>
                                        </b-form-checkbox-group>
                                    </b-form-group>
                                </div>
<!--                                <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.design_none">-->
<!--                                </b-form-checkbox>-->

                            </div>
                            <div class="d-block">
                                <label class="ml-0">Description: use name & number <span class="ml-5">Example: BARN02002</span></label>
                                <b-form-input type="text" class="my-2" size="sm" v-model="formFields.memorial_production.desc_design_none"></b-form-input>
                                <b-form-input type="text" class="my-2" size="sm" v-model="formFields.memorial_production.desc_design_curve"></b-form-input>
                                <b-form-input type="text" class="my-2" size="sm" v-model="formFields.memorial_production.desc_design_shape"></b-form-input>
                                <b-form-input type="text" class="my-2" size="sm" v-model="formFields.memorial_production.desc_design_deluxe"></b-form-input>
                                <b-form-input type="text" class="my-2" size="sm" v-model="formFields.memorial_production.desc_design_skin"></b-form-input>
                                <b-form-input type="text" class="my-2" size="sm" v-model="formFields.memorial_production.desc_design_precision"></b-form-input>
                                <b-form-input type="text" class="my-2" size="sm" v-model="formFields.memorial_production.desc_design_diamond"></b-form-input>
                                <b-form-input type="text" class="my-2" size="sm" v-model="formFields.memorial_production.desc_design_laser"></b-form-input>
                            </div>
                        </div>
                        <div class="memorial-production-row d-block my-n2">
                            <div class="my-n2">
                                <label class="font-weight-bold col-4 ml-n3">Attach Precious Portrait:</label>
                                <label class="print-elm my-1">{{printVal(formFields.memorial_production.attach_precious_portrait)}}</label>
                                <b-form-group class="m-0 my-auto custom-radio-and-checkbox input-md non-print-elm">
                                    <b-form-radio-group   v-model="formFields.memorial_production.attach_precious_portrait">
                                        <b-form-radio :value=1>Yes</b-form-radio>
                                        <b-form-radio :value=0>No</b-form-radio>
                                    </b-form-radio-group>
                                </b-form-group>
                            </div>
                            <div class="my-n2">
                                <label class="font-weight-bold col-4 ml-n3">Recess area for Precious Portrait:</label>
                                <label class="print-elm my-1">{{printVal(formFields.memorial_production.recess_precious_portrait)}}</label>
                                <b-form-group class="m-0 my-auto custom-radio-and-checkbox input-md non-print-elm">
                                    <b-form-radio-group   v-model="formFields.memorial_production.recess_precious_portrait">
                                        <b-form-radio  :value=1>Yes</b-form-radio>
                                        <b-form-radio  :value=0>No</b-form-radio>
                                    </b-form-radio-group>
                                </b-form-group>
                            </div>
                        </div>
                        <hr class="border my-3">
                        <div class="memorial-production-row my-2 d-block">
                            <div class="ml-n3">
                                <div class="col-3">
                                    <label class="font-weight-bold ml-0">Panels</label>
                                </div>
                                <div class="col-1">
                                    <label class="ml-0">FN</label>
                                </div>
                                <div class="col-1">
                                    <label class="ml-0">INS</label>
                                </div>
                                <div class="col-1">
                                    <label class="ml-0">VRS</label>
                                </div>
                            </div>
                            <div class="my-n3 ml-n3">
                                <div class="col-3">
                                    <label class="ml-0">No Panel(s)</label>
                                </div>
                                <div class="col-1">

                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_none_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-1">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_none_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-1">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_none_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3 ml-n3">
                                <div class="col-3">
                                    <label class="ml-0">Single Line</label>
                                </div>
                                <div class="col-1">

                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_single_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-1">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_single_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-1">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_single_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3 ml-n3">
                                <div class="col-3">
                                    <label class="ml-0">Double Line</label>
                                </div>
                                <div class="col-1">

                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_double_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-1">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_double_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-1">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_double_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3 ml-n3">
                                <div class="col-3">
                                    <label class="ml-0">Other:</label>
                                    <b-form-input type="text" class="input-md mr-4 ml-n1" size="sm" v-model="formFields.memorial_production.desc_panel_other_1"></b-form-input>
                                </div>
                                <div class="col-1">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_other_1_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-1">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_other_1_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-1">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_other_1_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3 ml-n3">
                                <div class="col-3">
                                    <label class="ml-0">Other:</label>
                                    <b-form-input type="text" class="input-md mr-4 ml-n1" size="sm" v-model="formFields.memorial_production.desc_panel_other_2"></b-form-input>

                                </div>
                                <div class="col-1">

                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_other_2_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-1">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_other_2_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-1">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.panel_other_2_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                        </div>
                        <hr class="border my-3">
                        <div class="memorial-production-row my-2">

                            <div class="d-block col-4 ml-n3">
                                <label class="font-weight-bold ml-0">Darkening Agent:</label>
                                <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.darkening_no_artificial">
                                    No Artificial Agent
                                </b-form-checkbox>
                                <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.darkening_transparent_gray">
                                    Transparent Gray Shadow
                                </b-form-checkbox>
                                <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.darkening_dark_gray">
                                    Dark Gray Shadow
                                </b-form-checkbox>
                                <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.darkening_black_shadow">
                                    Black Shadow
                                </b-form-checkbox>
                            </div>
                            <div class="d-block col-4">
                                <label class="font-weight-bold ml-0">Whitening Agent:</label>
                                <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.whitening_no_artificial">
                                    No Artificial Agent
                                </b-form-checkbox>
                                <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.whitening_hilite">
                                    Hilite
                                </b-form-checkbox>
                                <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.whitening_heavy_hilite">
                                    Heavy Hilite
                                </b-form-checkbox>
                            </div>
                        </div>
                        <hr class="border my-3 non-print-elm">
                        <div class="memorial-production-row my-2 d-block" style="page-break-before: always">
                            <div class="print-elm mt-5"></div>
                            <div>
                                <div class="col-3">
                                    <label class="font-weight-bold ml-n3">Lettering Fonts</label>
                                </div>
                                <div>
                                    <label class="ml-0">*See design book for Letter Font size limitations</label>
                                </div>
                            </div>
                            <div>
                                <div class="col-4">
                                    <label class="font-weight-bold ml-0"></label>
                                </div>
                                <div class="col-2">
                                    <label class="ml-n3">Fam Name</label>
                                </div>
                                <div class="col-2">
                                    <label class="ml-n2">Inscript</label>
                                </div>
                                <div class="col-2">
                                    <label class="ml-n2">Verse</label>
                                </div>
                            </div>
                            <div class="my-n3">
                                <div class="col-4">
                                    <label class="ml-n3">CQC Script</label>
                                </div>
                                <div class="col-2">

                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_cqc_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_cqc_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_cqc_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3">
                                <div class="col-4">
                                    <label class="ml-n3">GOV'T TEXT</label>
                                </div>
                                <div class="col-2">

                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_govt_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_govt_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_govt_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3">
                                <div class="col-4">
                                    <label class="ml-n3">MODIFIED ROMAN (Standard)</label>
                                </div>
                                <div class="col-2">

                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_roman_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_roman_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_roman_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3">
                                <div class="col-4">
                                    <label class="ml-n3">RUNSTONE</label>
                                    </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_runstone_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_runstone_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_runstone_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3">
                                <div class="col-4">
                                    <label class="ml-n3">Connected Script</label>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_connected_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_connected_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_connected_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3">
                                <div class="col-4">
                                    <label class="ml-n3">HELVETICA</label>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_helvetica_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_helvetica_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_helvetica_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3">
                                <div class="col-4">
                                    <label class="ml-n3">OPTI SB</label>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_opti_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_opti_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_opti_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3">
                                <div class="col-4">
                                    <label class="ml-n3">VERMARCO</label>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_vermarco_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_vermarco_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_vermarco_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3">
                                <div class="col-4">
                                    <label class="ml-n3">COMMON GOTHIC</label>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_gothic_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_gothic_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_gothic_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                            <div class="my-n3">
                                <div class="col-4">
                                    <label class="ml-n3">Other:</label>
                                    <b-form-input type="text" class="input-lg mr-4 ml-n1" size="sm" v-model="formFields.memorial_production.fonts_other_desc"></b-form-input>

                                </div>
                                <div class="col-2">

                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_other_fn">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_other_ins">
                                    </b-form-checkbox>
                                </div>
                                <div class="col-2">
                                    <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.fonts_other_vrs">
                                    </b-form-checkbox>
                                </div>
                            </div>
                        </div>
                        <hr class="border mt-3">
                        <div class="memorial-production-row my-0 custom-border-bottom">
                            <div class="d-block custom-border-right mr-2">

                                <div class="">
                                   <div class="d-block">
                                       <div>
                                           <div class="col-5">
                                               <label class="font-weight-bold ml-n3">Letter Carving Styles</label>
                                           </div>
                                           <div>
                                               <label class="ml-0">FN</label>
                                           </div>
                                           <div>
                                               <label class="ml-0">INS</label>
                                           </div>
                                           <div>
                                               <label class="ml-0">VRS</label>
                                           </div>
                                       </div>
                                       <div class="my-n3">
                                           <div class="col-5">
                                               <label class="ml-n3">V - Sunk</label>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_vsunk_fn">
                                               </b-form-checkbox>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_vsunk_ins">
                                               </b-form-checkbox>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_vsunk_vrs">
                                               </b-form-checkbox>
                                           </div>
                                       </div>
                                       <div class="my-n3">
                                           <div class="col-5">
                                               <label class="ml-n3">U - Sunk</label>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_usunk_fn">
                                               </b-form-checkbox>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_usunk_ins">
                                               </b-form-checkbox>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_usunk_vrs">
                                               </b-form-checkbox>
                                           </div>
                                       </div>
                                       <div class="my-n3">
                                           <div class="col-5">
                                               <label class="ml-n3">Shallow Sunk 1/16”</label>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_shallow_fn">
                                               </b-form-checkbox>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_shallow_ins">
                                               </b-form-checkbox>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_shallow_vrs">
                                               </b-form-checkbox>
                                           </div>
                                       </div>
                                       <div class="my-n2 custom-border-bottom">
                                           <div class="col-5">
                                               <label class="ml-n3">Skin Sunk 1/32”</label>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_skin_fn">
                                               </b-form-checkbox>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_skin_ins">
                                               </b-form-checkbox>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_skin_vrs">
                                               </b-form-checkbox>
                                           </div>
                                       </div>
                                       <div class="my-1">
                                           <div class="col-5 mt-3">
                                               <label class="ml-n3">Polish Raised<br>
                                                   (not cleaned)</label>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_polish_not_clean_fn">
                                               </b-form-checkbox>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_polish_not_clean_ins">
                                               </b-form-checkbox>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_polish_not_clean_vrs">
                                               </b-form-checkbox>
                                           </div>
                                       </div>
                                       <div class="my-1">
                                           <div class="col-5 mt-3">
                                               <label class="ml-n3">Polish Raised<br>
                                                   (cleaned) (Add’l charge)</label>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_polish_clean_fn">
                                               </b-form-checkbox>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_polish_clean_ins">
                                               </b-form-checkbox>
                                           </div>
                                           <div>
                                               <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_polish_clean_vrs">
                                               </b-form-checkbox>
                                           </div>
                                       </div>
                                       <div class="my-n2">
                                           <div class="justify-content-center">
                                               <label class="ml-0 text-center">(Use Square Raised (not listed)
                                                   <br>or Helvetica 1” min.)</label>
                                           </div>
                                       </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-block">
                                <div>
                                    <div class="col-4">
                                        <label class="font-weight-bold ml-0"></label>
                                    </div>
                                    <div>
                                        <label class="ml-0">FN</label>
                                    </div>
                                    <div>
                                        <label class="ml-0">INS</label>
                                    </div>
                                    <div>
                                        <label class="ml-0">VRS</label>
                                    </div>
                                </div>
                                <div class="my-n3">
                                    <div class="col-4">
                                        <label class="ml-0">Frosted Inlaid*</label>
                                    </div>
                                    <div>

                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_frosted_inlaid_fn">
                                        </b-form-checkbox>
                                    </div>
                                    <div>
                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_frosted_inlaid_ins">
                                        </b-form-checkbox>
                                    </div>
                                    <div>
                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_frosted_inlaid_vrs">
                                        </b-form-checkbox>
                                    </div>
                                </div>
                                <div class="my-n3">
                                    <div class="col-4">
                                        <label class="ml-0">Polish Inlaid*</label>
                                    </div>
                                    <div>

                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_polish_inlaid_fn">
                                        </b-form-checkbox>
                                    </div>
                                    <div>
                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_polish_inlaid_ins">
                                        </b-form-checkbox>
                                    </div>
                                    <div>
                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_polish_inlaid_vrs">
                                        </b-form-checkbox>
                                    </div>
                                </div>
                                <div class="my-n3">
                                    <div class="col-4">
                                        <label class="ml-0">Frosted Edge*</label>
                                    </div>
                                    <div>

                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_frosted_edge_fn">
                                        </b-form-checkbox>
                                    </div>
                                    <div>
                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_frosted_edge_ins">
                                        </b-form-checkbox>
                                    </div>
                                    <div>
                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_frosted_edge_vrs">
                                        </b-form-checkbox>
                                    </div>
                                </div>
                                <div class="my-n3">
                                    <div class="col-4">
                                        <label class="ml-0">Polish Edge*</label>
                                    </div>
                                    <div>

                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_polish_edge_fn">
                                        </b-form-checkbox>
                                    </div>
                                    <div>
                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_polish_edge_ins">
                                        </b-form-checkbox>
                                    </div>
                                    <div>
                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_polish_edge_vrs">
                                        </b-form-checkbox>
                                    </div>
                                </div>
                                <div class="my-n3">
                                    <div class="col-4">
                                        <label class="ml-0">Shadow Bar*</label>
                                    </div>
                                    <div>

                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_shadow_bar_fn">
                                        </b-form-checkbox>
                                    </div>
                                    <div>
                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_shadow_bar_ins">
                                        </b-form-checkbox>
                                    </div>
                                    <div>
                                        <b-form-checkbox  class="my-2 custom-checkbox memorial-production-print-checkbox" value=1 unchecked-value=0 v-model="formFields.memorial_production.carving_shadow_bar_vrs">
                                        </b-form-checkbox>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="justify-content-center">
                                        <label class="ml-0 text-center">*Above carving styles use a Modified Roman<br>
                                            Font; Frosted Inlaid may use Connected Script<br>
                                            or Opti SB. Use of other fonts, for these carving<br>
                                            styles, is considered custom and will incur<br>
                                            additional charges.</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="memorial-production-row non-print-elm">
                            <div>
                                <button type="button" class="btn btn-sm btn-info rounded px-2 my-3" @click="printPDF">Print Preview</button>
                            </div>

                        </div>

                    </div>

                </form>

            </div>
        </div>

    </div>

</template>

<script>
import {saveRecord, fetchRecord} from "../../../../helpers/axios";
import {event, eventBus} from "../../../../event-bus/event-bus";

export default {
    name: "Content",
    props: ['formFields','production_id','order_id', 'inPdf'],
    data(){
        return {
            axiosParams:{module: 'order/memorialProduction'},
            productTableFields:[
                {key: 'product_number', label: "Product #"},
                {key: 'description', label: "Size & Description"},
                {key: 'type', label: "Type"},
                {key: 'color', label: "Color"},
                {key: 'action', label: "Action", thClass: this.$props.inPdf ? 'd-none' : '', tdClass: this.$props.inPdf ? 'd-none' : ''},
            ],
            designStyleList:[
                {value: 'none', text:'None'},
                {value: 'flat_curve', text:'Flat Curve'},
                {value: 'shape_curve', text:'Shape Curve'},
                {value: 'deluxe_curve', text:'Deluxe Curve (Add\'l Charge)'},
                {value: 'skin_sunk', text:'Skin Sunk'},
                {value: 'precision_carve', text:'Precision Carve'},
                {value: 'hand_diamond_etch', text:'Hand Diamond Etch'},
                {value: 'laser_etch', text:'Laser Etch'},
            ],
            saveDisabled:false,
        }
    },
    metaInfo() {
        return {
            title: 'Memorial Production'
        }
    },
    methods:{
        save(){
            this.saveDisabled = true; //Disabling save button
            let data = this.formFields;
            let formData = new FormData();
            formData.append('data',JSON.stringify(data));

            saveRecord(this.axiosParams, formData, (response) => {
                if (response.data.errorInfo){
                    let message = (response.data.errorInfo[response.data.errorInfo.length - 1]);
                    this.makeToast({title: 'Error', message: message, variant: 'danger'});
                }
                else{
                    let message = `Record Successfully ${this.formFields.id ? 'Updated' : 'Added'}`;
                    this.makeToast({title: 'Success', message: message, variant: 'success'});
                }
            })
        },
        getDayOfWeek:function(date) {
            if(date != null){
                const dayOfWeek = new Date(date).getDay();
                return isNaN(dayOfWeek) ? null :
                    ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'][dayOfWeek];
            }
        },
        printVal(val) {
            if(val == 0)
                return 'No'
            else if(val == 1)
                return 'Yes'
            else
                return ''
        },
        printPDF(){
            eventBus.$emit(event.PRINT_PDF)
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
        removeProduct: function(index){
            this.formFields.products.splice(index,1); // for instantly removing product from list

           /* if (id){
                let params = {module: this.axiosParams.module, id:id};
                deleteProduct(params, (response) =>{
                    console.log(response)
                })
            }*/
        },
    }

}
</script>

<style scoped>
.form-content{
    margin: 0 auto;
    width: 45rem;
}
.memorial-production-row
{
    display: flex;
    padding: 0;
}
.memorial-production-row div
{
    display: flex;
    margin: 0.3rem 0;
    width: 100%;
}
.memorial-production-row div label{
    margin: auto 0.5rem;
    white-space: nowrap !important;
}
.memorial-production-row div input,.input-date{
    custom-border: 1px solid #dee2e6;
    margin: auto;
    margin-right: 0;
    height: 1.5rem;
    font-size: 12px;
}
.custom-border{
    border: 0.5px solid #dee2e6 !important;
}
.custom-border-right{
    border-right: 0.5px solid #dee2e6 !important;
}
.custom-border-bottom{
    border-bottom: 0.5px solid #dee2e6 !important;
}
.custom-border-div{
   border: 2px solid #dee2e6 !important;
}
header{
    padding: 0 3rem;
}
.input-xl{
    width: 18rem;
}
.input-lg{
    width: 12rem;
}
.input-md{
    width: 6rem;
}
.input-sm{
    width: 2.2rem;
    height: 1.4rem;
}
.custom-checkbox{
    line-height: 1.5rem;
    custom-border-radius : 0;
}

.custom-sales-row-div{
    width:38rem !important;
}
.custom-carving-row-div{
    width:20rem !important;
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
.custom-caret-agreement{
    background: #FFF url(http:/images/agreement-icon.png) right 0.75rem center no-repeat;
}

.custom-font-cqc{
    font-family: 'cqc script';
}

.custom-font-govt{
    font-family: 'GOVT TEXT';
}

.custom-font-roman{
    font-family: 'Modifed Roman';
}

.custom-font-runstone{
    font-family: 'Modifed Roman';
}

.custom-font-runstone{
    font-family: 'Runstone';
}

.custom-font-connected{
    font-family: 'Connected Script';
}

.custom-font-helvetica{
    font-family: 'Helvetica';
}

.custom-font-opti{
    font-family: 'Opti SB';
}

.custom-font-vermarco{
    font-family: 'Vermarco';
}

.custom-font-gothic{
    font-family: 'Common Gothic';
}

.my-checkbox input[type='checkbox']{
    width: 11px !important;
    height: 11px !important;
    margin: 5px;
    -webkit-appearance: none;
    -moz-appearance: none;
    -o-appearance: none;
    appearance:none;
    outline: 1.5px solid black;
    box-shadow: none;
    font-size: 2em;
}

@font-face {
    font-family: "Bitstream Vera Serif Bold";
    src: url("https://mdn.mozillademos.org/files/2468/VeraSeBd.ttf");
}
</style>
