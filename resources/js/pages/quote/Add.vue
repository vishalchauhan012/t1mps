<template>
    <div class="quote-body" id="quote" :class="hideInModal?' p-3':''">
        <div v-if="!hideInModal">
            <h5 class="mx-2 my-1 custom-view-heading"> {{ formFields.id ? 'Edit' : 'Add'}} Quote</h5>
            <div class="bg-toolbar my-2 p-1">
                <Toolbar :id="formFields.id" :saveDisabled="saveDisabled"></Toolbar>
            </div>
        </div>
        <div class="col-md-12 mb-2">
            <form class="quote-form mx-n2 py-2">
                <div v-if="hideInModal" class="d-flex justify-content-end">
                    <button type="button" class="btn-warning custom-infobtn-toolbar custom-dangerbtn-text m-1 mx-3" @click="printPdf">Print Quote</button>
                </div>
                <div class="custom-row mt-n2">
                    <div>
                        <label>Acct #</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-md" name="account_number"
                                      size="sm" :value="formFields.company.account_number" readonly></b-form-input>
                    </div>
                    <div>
                        <label>Quote #</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-md" name="quote_number" size="sm" :value="formFields.id"
                                      readonly></b-form-input>
                    </div>
                    <div>
                        <label>Date</label>
                        <b-form-datepicker :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                                           :disabled="hideInModal || hideinAuth"
                                           class="input-date"
                                           size="sm"
                                           placeholder="Choose a date"
                                           v-model="formFields.date"
                                           @input="formFields.date = checkDate(formFields.date)"
                                           today-button
                                           reset-button
                                           close-button
                                           locale="en">
                        </b-form-datepicker>
                    </div>
                    <div>
                        <label>Sales Person</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="sales_person" class="input-lg" size="sm"
                                      v-model="formFields.sales_person"></b-form-input>
                    </div>
                    <div class="flex-grow-1">
                        <label>Company Information</label>

                        <b-dropdown no-caret class="border rounded input-email dropdown-width" toggle-class="p-0"
                                    size="sm" variant="none" :disabled="hideInModal || hideinAuth">

                            <template #button-content>
                                <div class="d-flex product-color">
                                    <small>{{company}}</small>
                                    <small class="w-25 ml-auto custom-caret-form"></small>
                                </div>
                            </template>

                            <b-dropdown-group class="overflow-auto scroll px-1">
                                <b-form-input
                                        size="sm"
                                        placeholder="Search..."
                                        class="mt-1"
                                        v-model="searchCompany"
                                ></b-form-input>

                                <template v-if="companies.length > 0">
                                    <template v-for="(obj, key) of companies">
                                        <b-dropdown-group>
                                            <b-dropdown-item-button :key="key" @click="setCompany(obj)">
                                                <label class="btn btn-sm m-0 ml-n3">{{obj.text}}</label>
                                            </b-dropdown-item-button>
                                        </b-dropdown-group>
                                    </template>
                                </template>

                                <template v-else>
                                    <b-dropdown-text class="text-center small">No record found</b-dropdown-text>
                                    <button type="button" class="d-flex m-auto px-3 btn-sm btn-info custom-add-btn"
                                            v-b-modal.add-modal>Add Company
                                    </button>
                                </template>
                            </b-dropdown-group>

                        </b-dropdown>

                    </div>

                </div>

                <hr class="border my-2">

                <div class="family-row">
                    <div>
                        <h6 class="my-auto ml-2 custom-form-heading">Family Information</h6>
                    </div>
                </div>

                <div class="family-row pt-0">
                    <label class="family-col-1 my-auto">Last Name on Stone</label>

                    <div class="w-50 m-0">
                        <div class="w-50">
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-lg m-0" name="name_on_stone"
                                          size="sm" v-model="formFields.name_on_stone"></b-form-input>
                        </div>

                        <div class="w-50">
                            <label>Customer Name</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-lg" name="customer_name"
                                          size="sm" v-model="formFields.customer_name"></b-form-input>
                        </div>
                    </div>

                </div>

                <div class="family-row pt-0">
                    <label class="family-col-1 my-auto">Address</label>
                    <div class="w-50">

                        <b-form-input type="text" autocomplete="off" :disabled="hideInModal || hideinAuth" class=""
                                      name="address" size="sm" v-model="formFields.family_address"></b-form-input>
                    </div>
                </div>

                <div class="family-row pt-0">
                    <label class="family-col-1 my-auto">City</label>
                    <div class="w-50 m-0">
                        <div class="w-50">
                            <b-form-input type="text" autocomplete="off" :disabled="hideInModal || hideinAuth" class="input-lg m-0"
                                          name="city" size="sm" v-model="formFields.family_city"></b-form-input>
                        </div>

                        <div class="w-50">
                            <div>
                                <label class="family-col-2">State</label>
                                <b-form-input type="text" autocomplete="off" :disabled="hideInModal || hideinAuth" class=""
                                              name="state" size="sm" v-model="formFields.family_state"></b-form-input>
                            </div>
                            <div>
                                <label class="family-col-3">Zip</label>
                                <b-form-input type="text" autocomplete="off" :disabled="hideInModal || hideinAuth" class="" name="zip"
                                              size="sm" v-model="formFields.family_zip"></b-form-input>
                            </div>
                        </div>

                    </div>

                </div>
                <div class="family-row pt-0">
                    <label class="family-col-1 my-auto">Phone</label>
                    <div>

                        <b-form-input type="text" autocomplete="off" :disabled="hideInModal || hideinAuth" class="input-lg m-0"
                                      name="phone" size="sm" v-model="formFields.family_phone"></b-form-input>
                    </div>
                    <div>
                        <label class="family-col-2">Email</label>
                        <b-form-input type="text" autocomplete="off" :disabled="hideInModal || hideinAuth" class="input-email"
                                      name="email" size="sm" v-model="formFields.customer_email"></b-form-input>
                    </div>
                </div>

                <hr class="border my-2">

                <div class="custom-row">
                    <b-table id="data-table" striped hover responsive bordered small class="col-md-11 ml-n2"
                             :items="formFields.products"
                             :fields="productTableFields">

                        <template #head()="data">
                            <span class="custom-form-heading ml-2">{{ data.label }}</span>
                        </template>

                        <!-- For non-stocking products show product_number and product_name fields as input fields
                            Otherwise just print them -->

                        <template v-slot:cell(product_number)="row">

                            <template v-if="row.item.non_stock_product && row.item.non_stock_product.length > 0">
                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="qoutesproductnumber" name="product_number"
                                             @change="row.item.non_stock_product[0].product_number = checkNegativeValue(row.item.non_stock_product[0].product_number)"
                                              v-model="row.item.non_stock_product[0].product_number"></b-form-input>
                            </template>

                            <template v-if="row.item.monument && row.item.monument.length > 0">
                                <label class="d-flex mt-2 qoutesproductnumber product-table"><span class="proNumbermarginLeft">{{row.item.monument[0].product_number}}</span></label>
                            </template>

                            <template v-if="row.item.service && row.item.service.length > 0">
                                <label class="d-flex mt-2 qoutesproductnumber product-table"><span class="proNumbermarginLeft">{{row.item.service[0].product_number}}</span></label>
                            </template>

                            <template v-if="row.item.simple && row.item.simple.length > 0">
                                <label class="d-flex mt-2 qoutesproductnumber product-table"><span class="proNumbermarginLeft">{{row.item.simple[0].product_number}}</span></label>
                            </template>

                            <template v-if="row.item.composite && row.item.composite.length > 0">
                                <label class="d-flex mt-2 qoutesproductnumber product-table"><span class="proNumbermarginLeft">{{row.item.composite[0].product_number}}</span></label>
                            </template>

                        </template>

                        <template v-slot:cell(item_name)="row">
                            <template v-if="row.item.non_stock_product && row.item.non_stock_product.length > 0">
                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-md mt-1 w-100" name="item_name"
                                              size="sm"
                                              v-model="row.item.non_stock_product[0].item_name"></b-form-input>
                            </template>

                            <template v-if="row.item.monument && row.item.monument.length > 0">
                                <label class="d-flex mt-2 product-table">{{row.item.monument[0].item_name}}</label>
                            </template>

                            <template v-if="row.item.service && row.item.service.length > 0">
                                <label class="d-flex mt-2 product-table">{{row.item.service[0].item_name}}</label>
                            </template>

                            <template v-if="row.item.simple && row.item.simple.length > 0">
                                <label class="d-flex product-table">{{row.item.simple[0].item_name}}</label>
                            </template>

                            <template v-if="row.item.composite && row.item.composite.length > 0">
                                <label class="d-flex mt-2 product-table">{{row.item.composite[0].item_name}}</label>
                            </template>

                        </template>

                        <template v-slot:cell(price)="row">
                            <template v-if="row.item.non_stock_product && row.item.non_stock_product.length > 0">
                                <Price :disable="hideInModal || hideinAuth" :classes="'input-md mt-1'" v-model="row.item.price"></Price>
                            </template>

                            <template v-if="row.item.monument && row.item.monument.length > 0">
<!--                                <label class="d-flex justify-content-center product-table">$ {{+row.item.monument[0].total_cost_with_freight * +row.item.monument[0].selling_formula }}</label>-->
                                <label class="d-flex mt-2 product-table">$ {{ row.item.price }}</label>
                            </template>

                            <template v-if="row.item.service && row.item.service.length > 0">
                                <label class="d-flex mt-2 product-table">$ {{row.item.price}}</label>
                            </template>

                            <template v-if="row.item.simple && row.item.simple.length > 0">
                                <label class="d-flex mt-2 product-table">$ {{row.item.price}}</label>
                            </template>

                            <template v-if="row.item.composite && row.item.composite.length > 0">
                                <label class="d-flex mt-2 product-table">$ {{row.item.price}}</label>
                            </template>

                        </template>


                        <template v-slot:cell(quantity)="row">
                            <b-form-input type="number" :disabled="hideInModal || hideinAuth" min="0" class="qoutesQuantity mt-1" name="quantity"
                                          size="sm" v-model="row.item.quantity"></b-form-input>
                        </template>


                        <template v-slot:cell(client_price)="row">
                            <template v-if="row.item.non_stock_product && row.item.non_stock_product.length > 0">
                                <label class="d-none">{{row.item.client_price > row.item.price ? row.item.client_price : row.item.client_price = row.item.price}}</label>
                                <Price :disable="hideInModal || hideinAuth" :classes="'input-md mt-1 qoutesClientPrice'" v-model="row.item.client_price"></Price>
                            </template>
                            <template v-else>
                                <Price :disable="hideInModal || hideinAuth" :classes="'input-md mt-1'" v-model="row.item.client_price"></Price>
                            </template>

                        </template>
                        <template v-slot:cell(amount)="row">
                            <label class="mt-2">$ {{ row.item.amount = Math.abs((row.item.quantity*row.item.client_price)).toFixed(2)
                                }}
                            </label>
                            <input type="hidden" :disabled="hideInModal || hideinAuth" name="amount" :value="row.item.amount">
                        </template>
                        <template v-slot:cell(installation_price)="row">
                            <Price :disable="hideInModal || hideinAuth" :classes="'input-md mt-1 inputinstallation'"
                                   v-model="row.item.installation_price"></Price>
                        </template>
                        <template v-slot:cell(total)="row">
                            <label class="mt-2">$ {{ row.item.total = Math.abs(+row.item.amount +
                                parseFloat(row.item.installation_price == '' ? 0 :
                                row.item.installation_price)).toFixed(2) }}</label>
                            <input type="hidden" :disabled="hideInModal || hideinAuth" name="total" :value="row.item.total">
                        </template>

                        <template #cell(action)="data">
                            <a class="btn btn-danger mx-1 py-1" href="javascript:void(0)"
                               @click="removeProduct(data.index, data.item.id)">
                                <i class="fa fa-trash-o" aria-hidden="true"></i>
                            </a>
                        </template>
                        <template v-slot:cell(showProducts)="row">
                            <b-button
                                    :disabled="hideInModal || hideinAuth"
                                    size="sm"
                                    @click="row.toggleDetails"
                                    class="btn btn-sm btn-info quote-form-btn py-1 mx-1 "
                                    v-if="row.item.iscompositeDetails">
                                {{ row.detailsShowing ? 'Hide' : 'Show'}}
                            </b-button>
                        </template>
                        <template v-slot:row-details="row">
                            <!--<h6 class="custom-form-heading"> Composite Products:</h6>-->
                            <b-card>
                                <table class="table table-sm table-striped table-bordered my-2 ">
                                    <thead class="custom-table-header">
                                    <tr>
                                        <th>Number</th>
                                        <th>Name</th>
                                        <th>Quantity</th>
                                        <th>Cost</th>
                                        <th>Price Override</th>
                                        <th>Computer Selling Price</th>
                                        <th>Installation Price</th>
                                    </tr>
                                    </thead>
                                    <tbody class="custom-table-body">
                                    <tr v-for="(obj, key) of row.item.composite[0].composite_products">
                                        <td>
                                            <template v-if="obj.monument && obj.monument.length > 0">
                                                <label class="d-flex justify-content-center product-table">{{obj.monument[0].product_number}}</label>
                                            </template>

                                            <template v-if="obj.service && obj.service.length > 0">
                                                <label class="d-flex justify-content-center product-table">{{obj.service[0].product_number}}</label>
                                            </template>

                                            <template v-if="obj.simple && obj.simple.length > 0">
                                                <label class="d-flex justify-content-center product-table">{{obj.simple[0].product_number}}</label>
                                            </template>
                                        </td>
                                        <td>
                                            <template v-if="obj.monument && obj.monument.length > 0">
                                                <label class="d-flex justify-content-center product-table">{{obj.monument[0].item_name}}</label>
                                            </template>

                                            <template v-if="obj.service && obj.service.length > 0">
                                                <label class="d-flex justify-content-center product-table">{{obj.service[0].item_name}}</label>
                                            </template>

                                            <template v-if="obj.simple && obj.simple.length > 0">
                                                <label class="d-flex justify-content-center product-table">{{obj.simple[0].item_name}}</label>
                                            </template>
                                        </td>
                                        <td>
                                            <label class="d-flex justify-content-center product-table">{{row.item.quantity
                                                * obj.quantity}}</label>
                                        </td>
                                        <td>
                                            <template v-if="obj.monument && obj.monument.length > 0">
                                                <label class="d-flex justify-content-center product-table">${{obj.monument[0].product_cost}}</label>
                                            </template>

                                            <template v-if="obj.service && obj.service.length > 0">
                                                <label class="d-flex justify-content-center product-table">${{obj.service[0].product_cost}}</label>
                                            </template>

                                            <template v-if="obj.simple && obj.simple.length > 0">
                                                <label class="d-flex justify-content-center product-table">${{obj.simple[0].product_cost}}</label>
                                            </template>
                                        </td>
                                        <td>
                                            <label class="d-flex justify-content-center product-table">${{(row.item.quantity
                                                * obj.price_override).toFixed(2)}}</label>
                                        </td>
                                        <td>
                                            <label class="d-flex justify-content-center product-table">${{obj.computer_selling_price}}</label>
                                        </td>
                                        <td>
                                            <label class="d-flex justify-content-center product-table">${{obj.installation_price}}</label>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </b-card>

                        </template>
                    </b-table>
                </div>
                <div class="custom-row" v-if="!hideInModal">
                    <div>
                        <h6 class="my-auto ml-2 custom-form-heading">Products</h6>
                    </div>
                    <div>

                        <b-dropdown no-caret class="border rounded input-product dropdown-width" toggle-class="p-0"
                                    size="sm" variant="none">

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

                                <template v-for="(objects, key) of productsByNumber">
                                    <b-dropdown-group class="text-left" :header="customizeLabel(key)">
                                        <template v-if="typeof objects === 'object'">
                                            <b-dropdown-item-button class="small text-wrap"
                                                                    v-for="(obj, index) of objects" :key="key + index"
                                                                    @click="addProduct(obj,key)">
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

                        <b-dropdown no-caret class="border rounded input-product dropdown-width" toggle-class="p-0"
                                    size="sm" variant="none">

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

                                <template v-for="(objects, key) of productsByTitle">
                                    <b-dropdown-group class="text-left" :header="customizeLabel(key)">
                                        <template v-if="typeof objects === 'object'">
                                            <b-dropdown-item-button class="small text-wrap"
                                                                    v-for="(obj, index) of objects" :key="key + index"
                                                                    @click="addProduct(obj,key)">
                                                {{obj.item_name}}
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
                        <button type="button" class="btn btn-sm btn-info px-3 mt-1 custom-add-btn custom-add-text"
                                @click="addNonStockingProduct">Add New
                        </button>
                    </div>

                </div>
                <div class="custom-row justify-content-end col-md-10 ml-n3">
                    <div class="flex-column">
                        <label class="label-total">Sub Total</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-total'" :readonly="true"
                               v-model="formFields.sub_total= getTotal[0]"></Price>
                    </div>
                    <div class="flex-column">
                        <label  class="label-total">Tax Rate</label>
                        <!--<b-form-input type="number" :disabled="hideInModal || hideinAuth" min="0" class="input-total" name="tax_rate"
                                      size="sm" v-model="formFields.tax_rate"></b-form-input>-->
                        <div>
                            <b-input-group v-b-tooltip.hover title="Enter Tax in Percentage"  size="sm" prepend="%" class="input-tax-group ml-n2">
                                <b-form-input type="number" :disabled="hideInModal || hideinAuth" min="0" class="margin-top-2 ml-n2" name="tax_rate"
                                          size="sm" v-model="formFields.tax_rate" v-on:change="taxRate" ></b-form-input>
                            </b-input-group>
                        </div>
                    </div>
                    <div class="flex-column">
                        <label class="label-total">Tax Amount</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-total'" :readonly="true"
                               v-model="formFields.tax_amount = getTax"></Price>
                    </div>
                    <div class="flex-column">
                        <label class="label-total">Total Selling Price</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-total'" :readonly="true"
                               v-model="formFields.total_selling_price = getTotal[1]"></Price>
                    </div>
                </div>

                <hr class="border my-2">

                <div class="custom-row">
                    <div>
                        <label>Call Back Date</label>
                        <b-form-datepicker :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                                           :disabled="hideInModal || hideinAuth" class="px-1 ml-2 input-date" size="sm"
                                           placeholder="Choose a date" v-model="formFields.callback_date"
                                           @input="formFields.callback_date = checkDate(formFields.callback_date)"
                                           today-button
                                           reset-button
                                           close-button
                                           locale="en">

                        </b-form-datepicker>

                    </div>
                    <div class="col-3 m-0">
                        <label>Cemetery</label>

                        <b-dropdown no-caret class="border rounded input-email dropdown-width" toggle-class="p-0"
                                    size="sm" variant="none" :disabled="hideInModal || hideinAuth">

                            <template #button-content>
                                <div class="d-flex product-color">
                                    <small>{{cemetery}}</small>
                                    <small class="w-25 ml-auto custom-caret-form"></small>
                                </div>
                            </template>

                            <b-dropdown-group class="overflow-auto scroll px-1">
                                <b-form-input
                                        size="sm"
                                        placeholder="Search..."
                                        class="mt-1"
                                        :disabled="hideInModal || hideinAuth"
                                        v-model="searchCemetery"
                                ></b-form-input>

                                <template v-if="cemeteries.length > 0">
                                    <template v-for="(obj, key) of cemeteries">
                                        <b-dropdown-group>
                                            <b-dropdown-item-button class="small" :key="key"
                                                                    @click="formFields.cemetery_id = obj.value, $set(formFields, 'cemetery', {company:obj.text}) ">
                                                {{obj.text}}
                                            </b-dropdown-item-button>
                                        </b-dropdown-group>
                                    </template>
                                </template>

                                <template v-else>
                                    <b-dropdown-text class="text-center small">No record found</b-dropdown-text>
                                    <button type="button" class="d-flex m-auto px-3 btn-sm btn-info custom-add-btn"
                                            @click="addCemetery(searchCemetery)">Add Cemetery
                                    </button>
                                </template>

                            </b-dropdown-group>

                        </b-dropdown>

                    </div>
                    <div>
                        <label>Installation</label>
                        <b-form-group class="m-0 my-auto custom-radio-and-checkbox">
                            <b-form-radio-group name="installation" :disabled="hideInModal || hideinAuth"
                                                v-model="formFields.installation">
                                <b-form-radio name="installation-radio" value="1" size="sm">Yes</b-form-radio>
                                <b-form-radio name="installation-radio" value="0" size="sm">No</b-form-radio>
                            </b-form-radio-group>
                        </b-form-group>
                    </div>
                </div>
                <div class="custom-row">
                    <div>
                        <label>Referred By</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-lg ml-4" name="referred_by"
                                      size="sm" v-model="formFields.referred_by"></b-form-input>
                    </div>

                    <div>
                        <label>Call Customer</label>
                        <b-form-group class="m-0 my-auto custom-radio-and-checkbox">
                            <b-form-radio-group name="call_customer" :disabled="hideInModal || hideinAuth"
                                                v-model="formFields.call_customer">
                                <b-form-radio name="call-customer-radio" value="1">Yes</b-form-radio>
                                <b-form-radio name="call-customer-radio" value="0">No</b-form-radio>
                            </b-form-radio-group>
                        </b-form-group>
                    </div>
                </div>
                <div class="custom-row">
                    <div class="flex-grow-1">
                        <label>Comments</label>
                        <b-form-textarea
                                class="ml-4"
                                size="sm"
                                name="comments"
                                :disabled="hideInModal || hideinAuth"
                                v-model="formFields.comments"
                                placeholder="Comment here..."
                                no-resize
                        ></b-form-textarea>
                    </div>

                </div>
                <div class="custom-row">
                    <div class="flex-grow-1">
                        <label>Who Follow Up</label>

                        <b-form-textarea
                                class="ml-1"
                                size="sm"
                                name="who_follow_up"
                                :disabled="hideInModal || hideinAuth"
                                v-model="formFields.who_follow_up"
                                placeholder="Type..."
                                no-resize
                        ></b-form-textarea>
                    </div>

                </div>



                <div class="custom-row">
                    <div  v-if="!hideInModal"  class="flex-grow-1 justify-content-start">
                        <button type="button" v-if="formFields.id ? isUpdatePermitted : isCreatePermitted" class="btn-info mx-2  custom-infobtn-toolbar custom-infobtn-text" @click="storeQuote" :disabled="saveDisabled">
                            {{ formFields.id ? 'Update' : 'Save' }}<span v-if="saveDisabled" class="spinner-grow spinner-grow-sm ml-1"></span>
                        </button>
                    </div>
                </div>

            </form>

        </div>

        <PDF :title="'printQuote'" class="px-0">

            <div slot="header" class="mb-3 margin-print pdf row">

                <div class="align-self-center">
                    <img src="/images/monument-logo.png" class=" ml-2 w-100 height-150">
                    <h6 class="text-center">816-833-5111</h6>
                </div>

                <div class="ml-5">
                    <img src="/images/monument-text-logo.png" class="w-100 mt-n4">
                </div>

            </div>

            <div slot="body" class="pdf">
                <div class="row">

                    <div class="col-md-4">
                        <label>Account No</label>
                    </div>

                    <div class="col-md-4">
                        <label>Date</label>
                    </div>

                    <div class="col-md-4">
                        <label>Quote #</label>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-4">
                        <div class="border p-1 first-row">
                            <label class="margin-fields">{{formFields.company.account_number}}</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border p-1 first-row">
                            <label class="margin-fields">{{formFields.date}}</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border p-1 first-row">
                            <label class="margin-fields">{{formFields.id}}</label>
                        </div>
                    </div>

                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label>Company Information</label>
                    </div>

                    <div class="col-md-1"></div>

                    <div class="col-md-5 p-0">
                        <label>Family Information</label>
                    </div>

                </div>

                <div class="row m-0">

                    <div class="col-md-6 border p-2">
                        <label><b>Name:</b> {{formFields.company.name}}</label>
                        <label style="word-break: break-all;"><b>Address:</b> {{formFields.company.address}}</label>
                        <label><b>City:</b> {{formFields.company.city}}</label>
                        <label><b>State:</b> {{formFields.company.state}}</label>
                    </div>

                    <div class="col-md-1"></div>

                    <div class="col-md-5 border p-2">
                        <label><b>Name on Stone:</b> {{formFields.name_on_stone}}</label>
                        <label><b>Contact:</b> {{formFields.customer_name}} </label>
                        <label style="word-break: break-all;"><b>Address:</b> {{formFields.family_address}}</label>
                        <label><b>City:</b> {{formFields.family_city}}</label>
                        <label><b>Phone:</b> {{formFields.family_phone}}</label>
                    </div>

                </div>

                <div class="row my-4 mx-0">
                    <div class="col-md-12 border p-3">

                        <b-table responsive bordered small
                                 :items="formFields.products"
                                 :fields="pdfTableFields"
                                 class="printing-table">

                            <template v-slot:cell(product_number)="row">

                                <template v-if="row.item.non_stock_product && row.item.non_stock_product.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.non_stock_product[0].product_number}}</label>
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

                            <template v-slot:cell(item_name)="row">
                                <template v-if="row.item.non_stock_product && row.item.non_stock_product.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.non_stock_product[0].item_name}}</label>
                                </template>

                                <template v-if="row.item.monument && row.item.monument.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.monument[0].item_name}}</label>
                                </template>

                                <template v-if="row.item.service && row.item.service.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.service[0].item_name}}</label>
                                </template>

                                <template v-if="row.item.simple && row.item.simple.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.simple[0].item_name}}</label>
                                </template>

                                <template v-if="row.item.composite && row.item.composite.length > 0">
                                    <label class="d-flex justify-content-center product-table">{{row.item.composite[0].item_name}}</label>
                                </template>

                            </template>
                            <template v-slot:cell(quantity)="row">
                                <label class="d-flex justify-content-center product-table">{{row.item.quantity}}</label>
                            </template>
                            <template v-slot:cell(client_price)="row">
                                <label class="d-flex justify-content-center product-table">{{row.item.client_price}}</label>
                            </template>
                            <template v-slot:cell(installation_price)="row">
                                <label class="d-flex justify-content-center product-table">{{row.item.installation_price}}</label>
                            </template>
                            <template v-slot:cell(total)="row">
                                <label class="d-flex justify-content-center product-table">{{row.item.total}}</label>
                            </template>

                        </b-table>

                        <div class="d-flex mb-5 bottom-section">
                            <!--<div class="">
                                <label>816-533-5111</label>
                                <label>Frisbie Monuments</label>
                                <label>230 S. Cursler Ave</label>
                                <label>Phone: + 1 848 389 9289</label>
                            </div>-->

                            <div class="col-md-5 ml-auto">
                                <div class="d-flex justify-content-end">
                                    <div class="text-right pr-0"><label>Sub Total</label></div>
                                    <div class="col-md-3 text-right"><label>${{formFields.sub_total}}</label></div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <div class=" text-right pr-0"><label>Tax %</label></div>
                                    <div class="col-md-3 text-right"><label>{{formFields.tax_rate}} </label></div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <div class=" text-right pr-0"><label>Tax Amount</label></div>
                                    <div class="col-md-3 text-right"><label>${{formFields.tax_amount}}</label></div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <div class=" text-right pr-0"><label>Total</label></div>
                                    <div class="col-md-3 text-right"><label>${{formFields.total_selling_price}}</label>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>

                <div class="row bottom-section">
                    <div class="col-md-5">
                        <label><b>Cemetery:</b> {{formFields.cemetery.company}}</label>
                        <label><b>Comments:</b> {{formFields.comments}}</label>
                        <label><b>Referred by:</b> {{formFields.referred_by}}</label>
                    </div>
                </div>
                <div style="margin-top: 20rem !important;">
                    <label>816-833-5111</label>
                    <label>Frisbie Monuments</label>
                    <label>2330 S. Crvsler Ave</label>
                    <label>Independence, Mo 64052</label>
                </div>
            </div>

        </PDF>
        <Modal :title="'Company'"></Modal>

    </div>
</template>

<script>
    import Toolbar from "./Toolbar";
    import Price from "../../Modules/Price";
    import PDF from "../../Modules/PDF-Modal";
    import Modal from "./Modal";
    import {event, eventBus} from "../../event-bus/event-bus";
    import {searchForEmptyDate} from "../../helpers/common";
    import {
        saveRecord,
        fetchRecord,
        deleteRecord,
        searchProducts,
        deleteProduct,
        nextRecord,
        previousRecord,
        firstRecord,
        lastRecord
    } from "../../helpers/axios";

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
                    company: {
                        account_number: null,
                    },
                    date: null,
                    callback_date: null,
                    sales_person: null,
                    store_location: null,
                    referred_by: null,
                    comments: null,
                    call_customer: 0,
                    installation: 0,
                    who_follow_up: null,
                    sub_total: 0,
                    tax_rate: 0,
                    tax_amount: 0,
                    total_selling_price: 0,
                    company_id: 0,
                    cemetery_id: 0,
                    cemetery: {},
                    name_on_stone: null,
                    customer_name: null,
                    family_address: null,
                    family_city: null,
                    family_state: null,
                    family_zip: null,
                    family_phone: null,
                    customer_email: null,
                    products: [],
                },
                pdfTableFields: [
                    {key: 'product_number', label: "Item#", class: 'text-center small'},
                    {key: 'item_name', label: "Item Name", class: 'text-center small'},
                    {key: 'quantity', label: "QTY", class: 'text-center small'},
                    {key: 'client_price', label: "Price", class: 'text-center small'},
                    {key: 'installation_price', label: "Installation",class: 'text-center small'},
                    {key: 'total', label: "Amount", class: 'text-center small'}
                ],
                productTableFields: [
                    {key: 'product_number', label: "Product #"},
                    {key: 'item_name', label: "Product Name", tdClass: 'w-100'},
                    {key: 'quantity', label: "Quantity"},
                    {key: 'price', label: "Price"},
                    {key: 'client_price', label: "Client Price"},
                    {key: 'amount', label: "Amount"},
                    {key: 'installation_price', label: "Installation"},
                    {key: 'total', label: "Total"},
                    {key: "showProducts", label: "Details"},
                    {
                        key: 'action',
                        label: "Action",
                        thClass: this.$props.hideInModal ? 'd-none' : '',
                        tdClass: this.$props.hideInModal ? 'd-none' : ''
                    },
                ],
                productsByNumber: {},
                productsByTitle: {},
                searchByNumber: "",
                searchByTitle: "",
                searchCompany: "",
                searchCemetery: "",
                axiosParams: {module: 'quote'},
                saveDisabled: false,
                hideinAuth:false,
            }
        },
        metaInfo() {
            return {
                title: `${this.formFields.id ? 'Edit' : 'Add'} Quote`,
            }
        },
        created() {
            eventBus.$on(event.SAVE_QUOTE, this.storeQuote);
            eventBus.$on(event.FIRST_QUOTE_RECORD, this.first);
            eventBus.$on(event.LAST_QUOTE_RECORD, this.last);
            eventBus.$on(event.NEXT_QUOTE_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_QUOTE_RECORD, this.prev);
            eventBus.$on(event.GET_QUOTE, this.getQuote);
            eventBus.$on(event.ADD_QUOTE, this.clearForm);
            eventBus.$on(event.DELETE_QUOTE, this.deleteRecord);
            eventBus.$on(event.QUOTE_PRINT_PDF, this.storePrintPDF);
        },
        destroyed() {
            eventBus.$off(event.SAVE_QUOTE);
            eventBus.$off(event.FIRST_QUOTE_RECORD);
            eventBus.$off(event.LAST_QUOTE_RECORD);
            eventBus.$off(event.NEXT_QUOTE_RECORD);
            eventBus.$off(event.PREVIOUS_QUOTE_RECORD);
            eventBus.$off(event.GET_QUOTE);
            eventBus.$off(event.ADD_QUOTE);
            eventBus.$off(event.DELETE_QUOTE);
            eventBus.$off(event.QUOTE_PRINT_PDF);
        },
        components: {
            Toolbar,
            PDF,
            Modal,
            Price
        },
        computed: {
            companies: function () {
                let options = [];
                for (let opt of this.$store.state.company.recordList) {
                    let obj = {value: opt.id, text: opt.name, options: opt};
                    options.push(obj);
                }
                if (this.searchCompany != '') {
                    options = options.filter(obj => obj.text != null && obj.text.toUpperCase().indexOf(this.searchCompany.toUpperCase()) > -1)
                }
                return options;
            },
            company() {
                let opt = "Select a company";

                if (this.$store.state.company.recordList.length > 0 && this.formFields.company_id != 0 && this.formFields.company_id != null) {
                    opt = this.$store.state.company.recordList.filter(obj => obj.id == this.formFields.company_id);
                    opt = opt.length > 0 ? opt[0].name : "Select a company";// Return object instead of array of object
                }
                return opt
            },
            cemeteries: function () {
                let options = [];
                for (let opt of this.$store.state.cemetery.recordList) {
                    if(opt.company!= null || opt.company != '') {
                        let obj = {value: opt.id, text: opt.company};
                        options.push(obj);
                    }
                }
                if (this.searchCemetery != '') {
                    options = options.filter(obj => obj.text.toUpperCase().indexOf(this.searchCemetery.toUpperCase()) > -1)
                }
                return options;
            },
            cemetery() {
                let opt = "Select a cemetery";
                if (this.$store.state.cemetery.recordList.length > 0 && this.formFields.cemetery_id != 0 && this.formFields.cemetery_id != null) {
                    opt = this.$store.state.cemetery.recordList.filter(obj => obj.id == this.formFields.cemetery_id);
                    opt = opt[0].company;// Return object instead of array of object
                }
                return opt
            },
            getTotal() {
                let subTotal = 0;
                let total = 0;
                for (let prod of this.formFields.products) {
                    subTotal += parseFloat(prod.total);
                }
                total = subTotal + parseFloat(this.formFields.tax_amount);
                return [parseFloat(subTotal.toFixed(2)), parseFloat(total.toFixed(2))];
            },
            getTax: function () {
                return parseFloat((this.formFields.sub_total * (this.formFields.tax_rate / 100)).toFixed(2));
            },
            products() {
                let prods = {productsByNumber: [], productsByTitle: []};

                if (Object.keys(this.$store.state[this.axiosParams.module].productList).length > 0) {
                    this.productsByNumber = this.$store.state[this.axiosParams.module].productList;
                    this.productsByTitle = this.$store.state[this.axiosParams.module].productList;
                }
                // if (this.searchByNumber != ''){
                //     // for (let item, key of prods.productsByNumber){
                //     //
                //     // }
                // }
                // if (this.searchByNumber != ''){
                // }
                return prods;
            },
            isCreatePermitted(){
                return this.$store.getters.isPermitted({resource:'Quotes',action:'create'});
            },
            isUpdatePermitted(){
                return this.$store.getters.isPermitted({resource:'Quotes',action:'update'});
            }
        },
        beforeCreate(){
            if(!this.$store.getters.isPermitted({resource:'Quotes',action:'read'}))
                this.$router.push( '/access-denied');
        },
        mounted() {
            this.formFields.id = this.$props.id ? this.$props.id : 0;
            if(!this.$store.getters.isPermitted({resource:'Quotes',action:'create'}) && !this.$store.getters.isPermitted({resource:'Quotes',action:'update'}))
                this.$props.hideInModal = true;
            if(this.formFields.id > 0 && !this.$store.getters.isPermitted({resource:'Quotes',action:'update'}))
                this.hideinAuth = true;
            this.getQuote(this.formFields.id);
            this.getColumns();
            this.getRecords();
        },
        methods: {
            /** CRUD */
            getQuote: function (id) {

                if (id) {
                    let record = Object.values(this.$store.state[this.axiosParams.module].recordList).find(obj => obj.id == id);
                    if (record != undefined) {
                        this.formFields = {...record};
                        // this.formFields.company = {...this.formFields.companyData};// Set this custom attribute in store getter
                        this.showCompositeProductDetails();
                    } else {
                        this.axiosParams.id = id;
                        fetchRecord(this.axiosParams, (response) => {
                            this.formFields = response.data;
                            if (this.formFields.cemetery == null) {
                                this.formFields.cemetery = {};
                            }
                            this.showCompositeProductDetails();
                        })
                    }
                }
                // Get companies List
                if (this.$store.state.company.recordList.length == 0) {
                    this.$store.dispatch('getCompaniesInfo')
                }
                // Get cemeteries List
                if (this.$store.state.cemetery.recordList.length == 0) {
                    this.$store.dispatch('getCemeteriesInfo')
                }

                this.findProducts('byNumber')
                this.findProducts('byTitle')
                // Get Products List
                // if(this.$store.state[this.axiosParams.module].productList.length == 0){
                //     this.$store.dispatch('getProductList')
                //     this.products;
                // }

            },
            storePrintPDF : function (){
                let data = this.formFields;
                let formData = new FormData();
                formData.append('data', JSON.stringify(data));
                saveRecord(this.axiosParams, formData, (response) => {
                    if (!response.data.errorInfo){
                        this.formFields = response.data;
                        this.axiosParams.data = response.data;
                        this.$store.commit('appendOrUpdateInRecordList', this.axiosParams);
                        setTimeout(()=>{eventBus.$emit(event.PRINT_PDF)},1000);

                        this.showCompositeProductDetails();
                    }
                },(error) => {
                    if (error.response.status == 403){
                        this.makeToast({title: 'Error', message: error.response.data.message , variant: 'danger', duration: 3000});
                    }
                })

            },
            checkNegativeValue : function(checkVal){
                return checkVal;
               // return Math.max(0, parseInt(checkVal) || 0);
            },
            storeQuote: function () {

                this.saveDisabled = true; //Disabling save button
                let data = this.formFields;
                let formData = new FormData();
                formData.append('data', JSON.stringify(data));

                saveRecord(this.axiosParams, formData, (response) => {
                    if (response.data.errorInfo) {
                        let message = (response.data.errorInfo[response.data.errorInfo.length - 1]);
                        this.makeToast({title: 'Error', message: message, variant: 'danger'});
                    } else {
                        let message = `Record Successfully ${this.formFields.id ? 'Updated' : 'Added'}`;
                        this.makeToast({title: 'Success', message: message, variant: 'success'});

                        this.formFields = response.data;
                        this.axiosParams.data = response.data;
                        this.$store.commit('appendOrUpdateInRecordList', this.axiosParams);

                        this.showCompositeProductDetails();
                    }
                },(error) => {
                    if (error.response.status == 403){
                        this.makeToast({title: 'Error', message: error.response.data.message , variant: 'danger', duration: 3000});
                    }
                })
            },
            deleteRecord: function (id) {

                if (confirm("Do you really want to delete this record?")) {
                    this.axiosParams.id = id;
                    deleteRecord(this.axiosParams, (response) => {
                        if (response.data) {
                                this.$store.dispatch('removeRecordFromList', this.axiosParams);
                                this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                                if (this.$store.state[this.axiosParams.module].recordList.length == 0)
                                    this.clearForm();
                        } else {
                            console.log(response.data);
                        }
                    },(error) => {
                        if (error.response.status == 403){
                            this.makeToast({title: 'Error', message: error.response.data.message , variant: 'danger', duration: 3000});
                        }
                    })
                }
            },
            getColumns() {
                if (this.$store.state[this.axiosParams.module].columnList.length == 0) {
                    this.$store.dispatch('getColumnList', this.axiosParams);
                }
            },
            getRecords() {
                if (this.$store.state[this.axiosParams.module].recordList.length == 0) {
                    this.$store.dispatch('getModuleInfo', this.axiosParams);
                }
            },

            /** Products*/
            findProducts: function (type = 'byNumber') {

                let keywords = type == 'byNumber' ? this.searchByNumber : this.searchByTitle;
                let formData = new FormData();
                formData.append('keywords', keywords);
                formData.append('type', type);
                searchProducts(formData, (response) => {
                    type == 'byNumber' ? this.productsByNumber = response.data : this.productsByTitle = response.data;
                });

            },
            addProduct: function (obj, type) {
                // type : is the modal type i.e(Monument, composite etc)
                let exists = this.formFields.products.includes(obj)
                let price = 0, compositeObj = [], iscompositeDetails = false;
                if (type == 'monument')
                {
                    price = +obj.total_cost_with_freight * +obj.selling_formula;
                }
                else if (type == 'simple' || type == 'service')
                    price = obj.product_cost;
                else
                    price = obj.price;

                let installationAmount = obj.installation ? obj.installation.installation_amount : 0;

                if (type == 'composite') {
                    compositeObj.push(obj);
                }

                if (obj.composite_products && obj.composite_products.length > 0)
                    iscompositeDetails = true;

                if (!exists) {
                    let customObj = {
                        [type]: [{id: obj.id, product_number: obj.product_number, item_name: obj.item_name}],
                        id: 0,
                        quantity: 1,
                        price: price,
                        client_price: price,
                        amount: 0,
                        installation_price: installationAmount,
                        total: 0,
                        composite: compositeObj,
                        iscompositeDetails: iscompositeDetails,
                        _showDetails: iscompositeDetails
                    };

                    // In above object price value is using ternary operator because in monuments table price field is product cost while in all other tables it is price
                    this.formFields.products.push(customObj)
                }
            },
            addNonStockingProduct: function () {
                let obj = {
                    non_stock_product: [{id: 0, product_number: '', item_name: ''}],
                    id: 0,
                    quantity: 0,
                    price: 0,
                    client_price: 0,
                    amount: 0,
                    installation_price: 0,
                    total: 0
                };
                this.formFields.products.splice(this.formFields.products.length, 0, obj);
            },
            removeProduct: function (index, id) {
                this.formFields.products.splice(index, 1); // for instantly removing product from list

                if (id) {
                    let params = {module: this.axiosParams.module + '/deleteProduct/', id: id};
                    deleteProduct(params, (response) => {
                        console.log(response)
                    })
                }
            },

            /** Pagination*/
            first: function () {
                if (Object.keys(this.$store.state[this.axiosParams.module].firstRecord).length > 0) {
                    this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                    this.showCompositeProductDetails();
                } else {
                    firstRecord(this.axiosParams, (response) => {
                        if (Object.keys(response.data).length > 0) {
                            this.formFields = response.data;
                            this.showCompositeProductDetails();
                        }
                    })
                }
            },
            last: function () {
                if (Object.keys(this.$store.state[this.axiosParams.module].lastRecord).length > 0) {
                    this.formFields = this.$store.state[this.axiosParams.module].lastRecord;
                    this.showCompositeProductDetails();
                } else {
                    lastRecord(this.axiosParams, (response) => {
                        if (Object.keys(response.data).length > 0) {
                            this.formFields = response.data;
                            this.showCompositeProductDetails();
                        }
                    })
                }
            },
            next: function (id) {

                if (Object.keys(this.$store.state[this.axiosParams.module].recordList).length > 0) {
                    let list = this.$store.state[this.axiosParams.module].recordList;
                    let record = list.find(obj => obj.id == id)
                    let nextIndex = list.indexOf(record) + 1;
                    let totalRecords = list.length - 1;
                    if (nextIndex <= totalRecords) {
                        this.formFields = list[nextIndex];
                        this.showCompositeProductDetails();
                    }
                } else {
                    this.axiosParams.id = id;
                    nextRecord(this.axiosParams, (response) => {
                        if (Object.keys(response.data).length > 0) {
                            this.formFields = response.data;
                            this.showCompositeProductDetails();
                        }
                    })
                }
            },
            prev: function (id) {
                if (Object.keys(this.$store.state[this.axiosParams.module].recordList).length > 0) {
                    let list = this.$store.state[this.axiosParams.module].recordList;
                    let record = list.find(obj => obj.id == id);
                    let prevIndex = list.indexOf(record) - 1;
                    if (prevIndex > -1) {
                        this.formFields = list[prevIndex];
                        this.showCompositeProductDetails();
                    }
                } else {
                    this.axiosParams.id = id;
                    previousRecord(this.axiosParams, (response) => {
                        if (Object.keys(response.data).length > 0) {
                            this.formFields = response.data;
                            this.showCompositeProductDetails();
                        }
                    })
                }
            },

            /** Select List */
            setCompany(obj) {
                this.formFields.company_id = obj.value;
                this.formFields.company = obj.options;
            },
            addCemetery(name) {
                let data = {id: 0, company: name, regulation: []};
                let formData = new FormData();
                let params = {module: 'cemetery'};
                formData.append('data', JSON.stringify(data));
                saveRecord(params, formData, (response) => {
                    this.$store.dispatch('getCemeteriesInfo')
                })
            },
            taxRate (){
                if(this.formFields.tax_rate == '')
                    this.formFields.tax_rate = 0;
                return this.formFields.tax_rate;
            },

            /** Generic*/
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
            clearForm: function () {
                this.formFields = {
                    id: 0,
                    company_id: 0,
                    cemetery_id: 0,
                    sub_total: 0,
                    tax_rate: 0,
                    tax_amount: 0,
                    company: {},
                    cemetery: {},
                    products: []
                };
                this.searchCemetery = '';
                this.searchCompany = '';
                this.searchByNumber = '';
                this.searchByTitle = '';
            },
            customizeLabel: function (str) {
                // Remove underscore and capitalize first letter of each word
                let i, labels = str.split('_');
                for (i = 0; i < labels.length; i++) {
                    labels[i] = labels[i].charAt(0).toUpperCase() + labels[i].slice(1);
                }
                return labels.join(' ');
            },
            showCompositeProductDetails() {
                // Set current Record in store for PDF generation
                for (let item of this.formFields.products) {
                    for (let item of this.formFields.products) {
                        item.iscompositeDetails = false;
                        //item['_showDetails'] = false;
                        if (item.composite && item.composite.length > 0)
                            if (item.composite[0].composite_products && item.composite[0].composite_products.length > 0) {
                                item.iscompositeDetails = true;
                                //item['_showDetails'] = true;
                            }
                    }
                }
            },
            printPdf() {
                this.$bvModal.hide('view-modal');
                eventBus.$emit(event.PRINT_PDF);
            },
            checkDate: function(date){
                return searchForEmptyDate(date);
            },
        },
    }
</script>

<style scoped>
    .pdf label {
        display: block;
        font-size: 0.75em;
        margin-bottom: 0;
    }

    .pdf .product-table {
        font-size: 1.2rem;
    }

    .pdf .first-row {
        width: 10rem;
        height: 2rem;
    }

    .printing {
        font-family: Roboto;
        padding: 3em;
        margin: 2em auto;
        font-size: 1.5em;
    }

    .quote-body {
        background-color: #F7F7F5;
    }

    .custom-row, .family-row {
        display: flex;
        /*margin: 0.5rem 0;*/
        padding: 0.5rem;
    }

    .custom-row div, .family-row div {
        display: flex;
        margin: 0 .2rem;
        /*width: fit-content;*/
    }

    .custom-row div label {
        margin: auto 0.5rem;
        white-space: nowrap !important;
    }

    .family-row div label {
        margin: auto 0.5rem;
        white-space: nowrap !important;
    }

    .family-col-1 {
        width: 7rem;
    }

    .family-col-2 {
        width: 2rem;
    }

    .family-col-3 {
        width: 1.5rem;
    }

    .custom-row div input, datepicker, .family-row div input, .input-date {
        border: 1px solid #c4c4c4 !important;
        margin: auto;
        font-size: 0.75rem;
    }

    /*.input-date:not(.modal-content *)*/
    /*{*/
    /*    min-width: 8rem;*/
    /*}*/
    .input-date
    {
        min-width: 8rem;
    }

    .custom-row div textarea {
        border: 1px solid #c4c4c4 !important;
        font-size: 0.75rem;
    }

    header {
        padding: 0 3rem;
    }

    .input-product {
        width: 250px;
    }

    .input-total {
        width: 130px;
    }

    .input-email {
        /*width: 15.4rem;*/
        width: 100%;
    }

    .input-state {
        width: 6.9rem;
    }

    .label-total {
        margin-left: 0.0rem !important;
    }

    .input-xl {
        width: 30.8rem;
    }

    .input-lg {
        /*width: 12rem;*/
        width: 90%;
    }

    .input-md {
        /*width: 6rem;*/
        width: 60%;
    }

    .input-sm {
        width: 5.55rem;
    }

    .product-table {
        font-size: 0.8rem;
    }

    .quote-form {
        background: #FFFFFF;
        box-shadow: 2px 2px 4px rgba(0, 0, 0, 0.15);
        border-radius: 7px;
    }

    .custom-add-btn {
        box-shadow: 1px 1px 4px rgba(0, 0, 0, 0.25);
        border-radius: 5px;
        width: 111px;
        height: 26px;
        font-size: 12px;
        letter-spacing: 0.02em;
    }

    .quote-form-btn {
        font-size: 0.7rem;
    }

    .border {
        border: 1px solid #c4c4c4 !important;
    }
    .printing label {
        font-size: 1.3rem !important;
        color:#000 !important;
    }
    .height-150{
        height: 120px;
    }
    .margin-print{
        margin-top: -5rem !important;
    }
    .margin-fields{
        margin-top: -0.25rem !important;
    }
    .printing-table .table-bordered th, .table-bordered td {
        border: 3px solid #dee2e6 !important;
    }

    .product-color {
        color: #6C757D;
    }
.qoutesproductnumber{
    width: 84px;
}
.proNumbermarginLeft
{
    margin-left: 13px;
}
    /*@media only screen and (max-width: 1000px) {*/

    /*    .input-email {*/
    /*        width: 10.4rem;*/
    /*    }*/

    /*    .input-state {*/
    /*        width: 3.9rem;*/
    /*    }*/

    /*    .input-xl {*/
    /*        width: 20.8rem;*/
    /*    }*/

    /*    .input-lg {*/
    /*        width: 6rem;*/
    /*    }*/

    /*    .input-md {*/
    /*        width: 3rem;*/
    /*    }*/

    /*    .input-sm {*/
    /*        width: 3.55rem;*/
    /*    }*/
    /*}*/

</style>
