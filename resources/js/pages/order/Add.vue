<template>
    <div>
        <div v-if="!hideInModal">
            <h5 class="mx-2 my-1 custom-view-heading"> {{ formFields.id ? 'Edit' : 'Add'}} Order</h5>
            <div class="bg-toolbar my-2 p-1">
                <Toolbar :id="formFields.id" :saveDisabled="saveDisabled"></Toolbar>
            </div>
        </div>

        <div>

            <form class="div-shadow bg-white rounded mx-2 mb-2">

                <div class="custom-row">
                    <div>
                        <label>Invoice No.</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-md " name="invoice_number"
                                      size="sm" v-model="invoice.invoice_number" readonly></b-form-input>
                    </div>
                    <div>
                        <label>Order Date</label>
                        <b-form-datepicker :disabled="hideInModal || hideinAuth"
                                           :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                                           class="my-auto input-date" size="sm" name="date" placeholder="Choose a date"
                                           v-model="formFields.date"
                                           @input="formFields.date = checkDate(formFields.date)"
                                           today-button
                                           reset-button
                                           close-button
                                           locale="en">
                        </b-form-datepicker>
                    </div>
                    <div>
                        <label>PO.</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="po" class="input-lg " size="sm"
                                      v-model="formFields.po"></b-form-input>
                    </div>
                    <div>
                        <label>Email</label>
                        <b-form-input type="text" name="email" size="sm" class="input-xl" :value="company.data.email"
                                      readonly></b-form-input>
                    </div>

                    <div v-if="!hideInModal  && formFields.id" class="d-block ml-auto">

                        <div class="bg-primary text-white p-1 rounded mb-1">
                            <label class="">Order Form</label>
                            <router-link class="btn btn-sm btn-info order-form-btn py-1 px-1 mx-1 order-form"
                                         :to="'/order-form/' + formFields.id">Order Form
                            </router-link>
                            <router-link class="btn btn-sm btn-info order-form-btn py-1 px-1 order-form"
                                         :to="'/order-installation/' + formFields.id">Install
                            </router-link>
                            <router-link class="btn btn-sm btn-info order-form-btn py-1 px-1 mx-1 order-form"
                                         :to="'/monument-agreement/' + formFields.id">Agreement
                            </router-link>
                            <router-link class="btn btn-sm btn-info order-form-btn py-1 px-1 order-form"
                                         :to="'/approval-monument/' + formFields.id">Approval
                            </router-link>
                            <router-link
                                    class="btn btn-sm btn-info order-form-btn py-1 px-1 mx-1 order-form text-nowrap"
                                    :to="'/monument-work-order/' + formFields.id">Work Order
                            </router-link>
                            <router-link class="btn btn-sm btn-info order-form-btn py-1 px-1 order-form text-nowrap"
                                         :to="'/final-date/' + formFields.id">Final Date
                            </router-link>
                        </div>

                        <div class="m-0">
                            <div class="bg-primary text-white p-1 rounded">
                                <label>Other Forms</label>
                                <b-dropdown no-caret class="border rounded input-md " toggle-class="p-0" size="sm"
                                            variant="none" :disabled="hideInModal || hideinAuth">

                                    <template #button-content>
                                        <div class="d-flex text-white">
                                            <small>Select the form</small>
                                            <i class="fa fa-caret-down ml-auto" aria-hidden="true"></i>
                                        </div>
                                    </template>

                                    <b-dropdown-group class="overflow-auto scroll px-1" style="height: 36vh;">
                                        <template v-for="(obj, key) of formsList">
                                            <b-dropdown-group>
                                                <b-dropdown-item-button :key="key">
                                                    <router-link class="btn btn-sm m-0 my-n2"
                                                                 :to="'/'+obj.link+'/'+formFields.id">{{obj.text}}
                                                    </router-link>
                                                </b-dropdown-item-button>
                                            </b-dropdown-group>
                                        </template>
                                    </b-dropdown-group>

                                </b-dropdown>
                            </div>
                            <div>
                                <button type="button" class="btn btn-sm btn-danger my-auto mx-1 order-form-btn">Order
                                    Check List
                                </button>
                                <button type="button" class="btn btn-sm btn-danger my-auto order-form-btn">Upload
                                    Proof
                                </button>
                            </div>
                        </div>

                    </div>


                </div>

                <hr class="border">

                <div class="custom-row">

                    <div class="d-block custom-border-right py-2 my-n1 pr-3" style="width:40%">
                        <div>
                            <h6 class="m-0 custom-form-heading">Company Information</h6>
                        </div>

                        <b-dropdown no-caret class="border rounded my-1 w-50 dropdown-width" toggle-class="" size="sm" variant="none"
                                    :disabled="hideInModal || hideinAuth">

                            <template #button-content>
                                <div class="d-flex product-color">
                                    <small >{{company.selectedOpt}}</small>
                                    <!--                                    <small class="w-25 ml-auto custom-caret-form"></small>-->
                                    <i class="fa fa-caret-down ml-auto" aria-hidden="true"></i>
                                </div>
                            </template>

                            <b-dropdown-group class="overflow-auto scroll px-1">
                                <b-form-input
                                        size="sm"
                                        placeholder="Search..."
                                        class="mt-1"
                                        :disabled="hideInModal || hideinAuth"
                                        v-model="searchCompany"
                                ></b-form-input>

                                <b-dropdown-divider class="my-1"></b-dropdown-divider>

                                <template v-if="companies.length > 0">
                                    <template v-for="(obj, key) of companies">
                                        <b-dropdown-group>
                                            <b-dropdown-item-button :key="key"
                                                                    @click="formFields.company_id = obj.value">
                                                <label class="btn btn-sm m-0">{{obj.text}}</label>
                                            </b-dropdown-item-button>
                                        </b-dropdown-group>
                                    </template>
                                </template>

                                <template v-else>
                                    <b-dropdown-text class="text-center small">No record found</b-dropdown-text>
                                    <button type="button" class="d-flex m-auto px-3 btn-sm btn-info custom-btn"
                                            v-b-modal.add-modal>Add Company
                                    </button>
                                </template>
                            </b-dropdown-group>

                        </b-dropdown>

                        <div class="mt-2 ml-0">
                            <label class="family-col">Name</label>
                            <div>
                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-xxl mr-0 bg-order"
                                              size="sm" :value="company.data.name" readonly></b-form-input>
                            </div>
                        </div>
                        <div class="mt-2 ml-0">
                            <label class="family-col">Address</label>
                            <div>
                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-xxl mr-0 bg-order"
                                              size="sm" v-model="company.data.address" readonly></b-form-input>
                            </div>
                        </div>

                        <div class="mt-2 ml-0">

                            <label>City</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-md ml-3 bg-order" size="sm"
                                          :value="company.data.city" readonly></b-form-input>

                            <label>State</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-sm bg-order" size="sm"
                                          :value="company.data.state" readonly></b-form-input>

                            <label>Zip</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-sm bg-order" size="sm"
                                          :value="company.data.zip" readonly></b-form-input>

                        </div>

                        <div class="mt-2 ml-0">

                            <label>Contact </label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="ml-1 bg-order" size="sm"
                                          :value="company.data.contact" readonly></b-form-input>

                            <label>Phone</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="mr-0 bg-order" size="sm"
                                          :value="company.data.phone" readonly></b-form-input>
                        </div>

                    </div>

                    <div class="d-block custom-border-right py-2 my-n1 pr-3" style="width:40%">

                        <div>
                            <h6 class="m-0 custom-form-heading">Family Information</h6>
                        </div>

                        <div class="mt-2 ml-0">
                            <label class="family-col">Name on Stone</label>
                            <div>
                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-xxl mr-0 "
                                              name="name_on_stone" size="sm"
                                              v-model="family.name_on_stone"></b-form-input>
                            </div>
                        </div>

                        <div class="mt-2 ml-0">
                            <label class="family-col">Address</label>
                            <div>
                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-xxl mr-0 "
                                              name="family_address" size="sm" v-model="family.address"></b-form-input>
                            </div>
                        </div>

                        <div class="mt-2 ml-0">
                            <label class="family-col">Email</label>
                            <div>
                                <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-xxl mr-0 "
                                              name="family_address" size="sm" v-model="family.email"></b-form-input>
                            </div>
                        </div>

                        <div class="mt-2 ml-0">
                            <label>City</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-md ml-3 " name="family_city"
                                          size="sm" v-model="family.city"></b-form-input>

                            <label>State</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-sm " name="family_state"
                                          size="sm" v-model="family.state"></b-form-input>

                            <label>Zip</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-sm " name="family_zip"
                                          size="sm" v-model="family.zip"></b-form-input>

                        </div>

                        <div class="mt-2 ml-0">

                            <label>Contact</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="ml-1 " name="family_contact"
                                          size="sm" v-model="family.contact"></b-form-input>


                            <label>Phone</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="mr-0 " name="family_phone"
                                          size="sm" v-model="family.phone"></b-form-input>

                        </div>

                    </div>

                    <div class="d-block py-2" style="width:30%">
                        <div>
                            <h6 class="m-0 custom-form-heading">Invoice Info</h6>
                        </div>

                        <div class="mt-2 ml-0">
                            <label>Type of Order</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-xl mr-0 " name="order_type"
                                          size="sm" v-model="formFields.order_type"></b-form-input>
                        </div>

                        <div class="mt-2 ml-0">
                            <label>Inv. Closed Date</label>
                            <b-form-datepicker
                                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                                    class="input-xl ml-auto mr-0 input-date"
                                    size="sm"
                                    placeholder="Choose a date"
                                    :disabled="hideInModal || hideinAuth"
                                    v-model="invoice.closed_date"
                                    @input="invoice.closed_date = checkDate(invoice.closed_date)"
                                    today-button
                                    reset-button
                                    close-button
                                    locale="en">
                            </b-form-datepicker>
                        </div>

                        <div class="mt-2 ml-0">
                            <label>Org. Inv. No.</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-xl mr-0 "
                                          name="invoice_original_number" size="sm"
                                          v-model="invoice.original_invoice_number"></b-form-input>
                        </div>

                        <div class="mt-2 ml-0">
                            <label>Ship/Invoice Date</label>
                            <b-form-datepicker
                                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                                    class="input-xl ml-auto mr-0 input-date"
                                    size="sm"
                                    placeholder="Choose a date"
                                    :disabled="hideInModal || hideinAuth"
                                    v-model="invoice.ship_date"
                                    @input="invoice.ship_date = checkDate(invoice.ship_date)"
                                    today-button
                                    reset-button
                                    close-button
                                    locale="en">

                            </b-form-datepicker>
                        </div>

                        <div class="mt-2 ml-0">
                            <label>Sales Person</label>
                            <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-xl mr-0 " name="sales_person" size="sm" v-model="formFields.sales_person"></b-form-input>
                        </div>

                        <div class="mt-2 ml-0">
                            <label>Date Promised</label>
                            <b-form-datepicker
                                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                                    class="input-xl ml-auto mr-0 input-date"
                                    size="sm"
                                    placeholder="Choose a date"
                                    :disabled="hideInModal || hideinAuth"
                                    v-model="invoice.date_promised"
                                    @input="invoice.date_promised = checkDate(invoice.date_promised)"
                                    today-button
                                    reset-button
                                    close-button
                                    locale="en">

                            </b-form-datepicker>
                        </div>

                    </div>
                </div>

                <hr class="border">

                <div class="custom-row mt-1">
                    <div class="d-block m-0 product-table-width">

                        <b-table striped hover responsive bordered small class="ml-2"
                                 :items="formFields.products"
                                 :fields="productTableFields">

                            <template #head()="data">
                                <span class="custom-form-heading ml-2">{{ data.label }}</span>
                            </template>

                            <!-- For non-stocking products show product_number and product_name fields as input fields
                                Otherwise just print them -->

                            <template v-slot:cell(product_number)="row">

                                <template v-if="row.item.non_stock_product && row.item.non_stock_product.length > 0">
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-md"
                                                  name="product_number" size="sm"
                                                  v-model="row.item.non_stock_product[0].product_number"></b-form-input>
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
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-md" name="item_name"
                                                  size="sm"
                                                  v-model="row.item.non_stock_product[0].item_name"></b-form-input>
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

                            <template v-slot:cell(price)="row">
                                <template v-if="row.item.non_stock_product && row.item.non_stock_product.length > 0">
                                   <!-- <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-md" name="price"
                                                  size="sm" v-model="row.item.price"></b-form-input>-->
                                    <Price :disable="hideInModal || hideinAuth" :classes="'input-md'"
                                           v-model="row.item.price"></Price>
                                </template>

                                <template v-if="row.item.monument && row.item.monument.length > 0">
                                    <label class="d-flex justify-content-center product-table">$ {{row.item.price}}</label>
                                </template>

                                <template v-if="row.item.service && row.item.service.length > 0">
                                    <label class="d-flex justify-content-center product-table">$
                                        {{row.item.price}}</label>
                                </template>

                                <template v-if="row.item.simple && row.item.simple.length > 0">
                                    <label class="d-flex justify-content-center product-table">$
                                        {{row.item.price}}</label>
                                </template>

                                <template v-if="row.item.composite && row.item.composite.length > 0">
                                    <label class="d-flex justify-content-center product-table">$
                                        {{row.item.price}}</label>
                                </template>

                            </template>

                            <template v-slot:cell(quantity)="row">
                                <b-form-input type="number" :disabled="hideInModal || hideinAuth" min="0" class="input-md"
                                              name="quantity" size="sm" v-model="row.item.quantity"></b-form-input>
                            </template>

                            <template v-slot:cell(client_price)="row">
                                <template v-if="row.item.non_stock_product && row.item.non_stock_product.length > 0">
                                    <label class="d-none">{{row.item.client_price > row.item.price ? row.item.client_price : row.item.client_price = row.item.price}}</label>
                                    <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" v-model="row.item.client_price"></Price>
                                </template>
                                <template v-else>
                                    <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" v-model="row.item.client_price"></Price>
                                </template>

                            </template>
                            <template v-slot:cell(amount)="row">
                                <label>$ {{ row.item.amount =
                                    Math.abs((row.item.quantity*row.item.client_price)).toFixed(2) }}</label>
                                <input type="hidden" :disabled="hideInModal || hideinAuth" name="amount" :value="row.item.amount">
                            </template>
                            <template v-slot:cell(installation_price)="row">
                                <Price :disable="hideInModal || hideinAuth" :classes="'input-md'"
                                       v-model="row.item.installation_price"></Price>
                                <!--<b-form-input type="number" :disabled="hideInModal" min="0" class="input-md" name="installation_price" size="sm" v-model="row.item.installation_price"></b-form-input>
                            --></template>
                            <template v-slot:cell(total)="row">
                                <label>$ {{ row.item.total = Math.abs(+row.item.amount +
                                    parseFloat(row.item.installation_price == '' ? 0 :
                                    row.item.installation_price)).toFixed(2) }}</label>
                                <input type="hidden" :disabled="hideInModal || hideinAuth" name="total" :value="row.item.total">
                            </template>

                            <template #cell(action)="data">
                                <a class="btn btn-sm btn-danger mx-1 py-1" href="javascript:void(0)"
                                   @click="removeProduct(data.index, data.item.id)">
                                    <i class="fa fa-trash-o" aria-hidden="true"></i>
                                </a>
                            </template>
                            <template v-slot:cell(showProducts)="row">
                                <b-button
                                        :disabled="hideInModal || hideinAuth"
                                        size="sm"
                                        @click="row.toggleDetails"
                                        class="btn btn-sm btn-info order-form-btn py-1 mx-1 "
                                        v-if="row.item.iscompositeDetails">
                                    {{ row.detailsShowing ? 'Hide' : 'Show'}}
                                </b-button>
                            </template>

                            <template v-slot:row-details="row">
                                <!--<h6 class="custom-form-heading"> Composite Products:</h6>
                                {{row.item.composite[0].composite_products}}-->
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
                                <!--<template v-for="(obj, key) of row.item.products">
                                    <b-col>{{obj}}</b-col>
                                </template>-->
                            </template>
                        </b-table>

                        <div class="custom-row ml-0" v-if="!hideInModal">
                            <div>
                                <h6 class="my-auto custom-form-heading">Products</h6>
                            </div>
                            <div>
                                <b-dropdown no-caret class="border rounded input-product dropdown-width" toggle-class="p-0" size="sm"
                                            variant="none">

                                    <template #button-content>
                                        <div class="d-flex product-color">
                                            <small>Select Product by Number</small>
                                            <!--                                            <small class="w-25 ml-auto custom-caret-form "></small>-->
                                            <i class="fa fa-caret-down ml-auto" aria-hidden="true"></i>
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
                                            <b-dropdown-group class="text-left" :header="customizeLabel(key)">
                                                <template v-if="typeof objects === 'object'">
                                                    <b-dropdown-item-button class="small"
                                                                            v-for="(obj, index) of objects"
                                                                            :key="key + index"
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

                                <b-dropdown no-caret class="border rounded input-product dropdown-width" toggle-class="p-0" size="sm"
                                            variant="none">

                                    <template #button-content>
                                        <div class="d-flex product-color">
                                            <small>Select Product by Title</small>
                                            <!--                                        <small class="w-25 ml-auto custom-caret-form "></small>-->
                                            <i class="fa fa-caret-down ml-auto" aria-hidden="true"></i>
                                        </div>
                                    </template>

                                    <b-dropdown-group class="overflow-auto scroll px-1">

                                        <b-form-input
                                                size="sm"
                                                placeholder="Search..."
                                                class="mt-1"
                                                :disabled="hideInModal || hideinAuth"
                                                v-model="searchByTitle"
                                                @keyup="findProducts('byTitle')"
                                        ></b-form-input>

                                        <b-dropdown-divider class="my-1"></b-dropdown-divider>

                                        <template v-for="(objects, key) of productsByTitle">
                                            <b-dropdown-group class="text-left" :header="customizeLabel(key)">
                                                <template v-if="typeof objects === 'object'">
                                                    <b-dropdown-item-button class="small"
                                                                            v-for="(obj, index) of objects"
                                                                            :key="key + index"
                                                                            @click="addProduct(obj,key)"
                                                                            style="word-break: break-all;">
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
                                <button type="button" class="btn btn-sm btn-info px-3 mt-1 custom-btn"
                                        @click="addNonStockingProduct">Add New
                                </button>
                            </div>
                        </div>
                        <div class="custom-row justify-content-end custom-margin-total">
                            <div class="flex-column">
                                <label class="label-total">Sub Total</label>
                                <Price :disable="hideInModal || hideinAuth" :classes="'input-total'" :readonly="true"
                                       v-model="formFields.sub_total= getTotal[0]"></Price>
                                <!-- <b-form-input type="text" :disabled="hideInModal"  class=" input-md" name="sub_total" size="sm" v-model="formFields.sub_total = getTotal[0]" readonly></b-form-input>
                                    --></div>
                            <div class="flex-column">
                                <label class="label-total">Tax Rate</label>
                                <b-form-input type="number" :disabled="hideInModal || hideinAuth" min="0" class="input-md "
                                              name="tax_rate" size="sm" v-model="formFields.tax_rate" v-on:change="taxRate"></b-form-input>
                            </div>
                            <div class="flex-column">
                                <label class="label-total">Tax Amount</label>
                                <Price :disable="hideInModal || hideinAuth" :classes="'input-total'" :readonly="true"
                                       v-model="formFields.tax_amount = getTax"></Price>
                                <!--<b-form-input type="text" :disabled="hideInModal"  class="input-md" name="tax_amount" size="sm" v-model="formFields.tax_amount = getTax" readonly></b-form-input>
                                    --></div>
                            <div class="flex-column">
                                <label class="label-total">Invoice Total</label>
                                <Price :disable="hideInModal || hideinAuth" :classes="'input-total'" :readonly="true"
                                       v-model="invoice.invoice_total = getTotal[1]"></Price>
                                <!--<b-form-input type="text" :disabled="hideInModal"  class="input-md" name="total_selling_price" size="sm" v-model="invoice.invoice_total = getTotal[1]" readonly></b-form-input>
                                    --></div>
                        </div>
                    </div>

                    <div class="d-block custom-border-left ml-3 mt-n2 payment-table-width">
                        <div>
                            <h6 class="custom-form-heading ml-1">Payments</h6>
                        </div>

                        <div class="custom-row m-0 flex-column">
                            <div class="justify-content-center">

                                <table class="table table-sm table-striped table-bordered small mx-5">
                                    <thead>
                                    <th>Pay Date</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    </thead>
                                    <tbody>
                                    <template v-if="invoice.payments.length > 0">
                                        <template v-for="row of invoice.payments">
                                            <tr>
                                                <td>{{row.date}}</td>
                                                <td>{{row.amount}}</td>
                                                <td>{{row.type}}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="5">{{row.details}}</td>
                                            </tr>
                                        </template>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="5">No Record</td>
                                        </tr>
                                    </template>

                                    </tbody>
                                </table>

                            </div>
                            <div class="m-auto">
                                <div>
                                    <label><b>Total</b> : $ {{invoicePayment.total}}</label>
                                    <label><b>Paid</b> : $ {{invoicePayment.paid}}</label>
                                    <label><b>Remaining</b> : $ {{invoicePayment.remaining}}</label>
                                </div>
                            </div>

                            <div class="flex-column pt-2" v-if="formFields.id">

                                <div class="mt-1">
                                    <label class="col-3 ml-n2 mr-2">Amount</label>
                                    <!--<b-form-input type="number" :disabled="hideInModal || hideinAuth" class="col-8 mr-2"
                                                  name="payment_amount" size="sm"
                                                  v-model="payment.amount"></b-form-input>-->
                                    <Price :disable="hideInModal || hideinAuth" :divClasses="'col-9'" :classes="'mr-1'"
                                           v-model="payment.amount"></Price>
                                </div>

                                <div class="mt-1 ">
                                    <label>Type</label>
                                    <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="col-8 mr-3"
                                                  name="payment_type" size="sm" v-model="payment.type"></b-form-input>
                                </div>

                                <div class="mt-1 ">
                                    <label>Date</label>
                                    <b-form-datepicker
                                            :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                                            class="col-8 ml-auto mr-3 input-date"
                                            size="sm"
                                            placeholder="Choose a date"
                                            :disabled="hideInModal || hideinAuth"
                                            v-model="payment.date"
                                            @input="payment.date = checkDate(payment.date)"
                                            today-button
                                            reset-button
                                            close-button
                                            locale="en">

                                    </b-form-datepicker>
                                </div>

                                <div class="mt-1 ">
                                    <label>Details</label>
                                    <b-form-textarea
                                            class="col-8 ml-auto mr-3 textarea-focus"
                                            size="sm"
                                            name="details"
                                            :disabled="hideInModal || hideinAuth"
                                            v-model="payment.details"
                                            placeholder=""
                                            no-resize
                                    ></b-form-textarea>
                                </div>

                                <div v-if="!hideInModal" class="m-auto">
                                    <button type="button" class="btn btn-sm btn-info px-3 mt-2 custom-btn w-auto"
                                            @click="addPayment">Add Payment Rec
                                    </button>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>

                <hr class="border">

                <div class="custom-row">
                    <div class="my-4">
                        <label>Cemetery</label>
                        <b-dropdown no-caret class="border rounded input-xl" toggle-class="" size="sm" variant="none"
                                    :disabled="hideInModal || hideinAuth">

                            <template #button-content>
                                <div class="d-flex product-color">
                                    <small>{{cemetery}}</small>
                                    <!--                                    <small class="w-25 ml-auto custom-caret-form"></small>-->
                                    <i class="fa fa-caret-down ml-auto" aria-hidden="true"></i>
                                </div>
                            </template>

                            <b-dropdown-group class="overflow-auto scroll px-1 input-xl">
                                <b-form-input
                                        size="sm"
                                        placeholder="Search..."
                                        class="mt-1"
                                        :disabled="hideInModal || hideinAuth"
                                        v-model="searchCemetery"
                                ></b-form-input>

                                <b-dropdown-divider class="my-1"></b-dropdown-divider>

                                <template v-if="cemeteries.length > 0">
                                    <template v-for="(obj, key) of cemeteries">
                                        <b-dropdown-group>
                                            <b-dropdown-item-button class="small m-0 p-0" :key="key"
                                                                    @click="formFields.cemetery_id = obj.value, $set(formFields, 'cemetery', {company:obj.text}) ">
                                                {{obj.text}}
                                            </b-dropdown-item-button>
                                        </b-dropdown-group>
                                    </template>
                                </template>

                                <template v-else>
                                    <b-dropdown-text class="text-center small">No record found</b-dropdown-text>
                                    <button type="button" class="d-flex m-auto px-3 btn-sm btn-info custom-btn"
                                            @click="addCemetery(searchCemetery)">Add Cemetery
                                    </button>
                                </template>

                            </b-dropdown-group>

                        </b-dropdown>
                    </div>
                    <div class="my-4">
                        <label>Installation</label>
                        <b-form-group class="m-0 my-auto custom-radio-and-checkbox">
                            <b-form-radio-group name="installation" :disabled="hideInModal || hideinAuth"
                                                v-model="formFields.is_installation">
                                <b-form-radio name="installation-radio" value="1" size="sm">Yes</b-form-radio>
                                <b-form-radio name="installation-radio" value="0" size="sm">No</b-form-radio>
                            </b-form-radio-group>
                        </b-form-group>
                    </div>
                </div>
                <div class="custom-row">
                    <div class="flex-grow-1 justify-content-start">
                        <button type="button" v-if="!hideInModal" class="btn-info mx-2 my-1  custom-infobtn-toolbar custom-infobtn-text" @click="storeOrder" :disabled="saveDisabled">
                            {{ formFields.id ? 'Update' : 'Save' }}<span v-if="saveDisabled" class="spinner-grow spinner-grow-sm ml-1"></span>
                        </button>
                    </div>
                </div>

            </form>

        </div>

        <PDF :title="'printOrderInvoice'">

            <div slot="header" class="mb-5 pdf row">

                <div class="align-self-center pdf-title ml-2">
                    <img src="/images/invoice_image.png" class="w-100">
                    <h5 class="text-right">816-833-5111</h5>
                </div>

                <div class="ml-5">
                    <h3 class="font-italic pdf-title-invoice">Invoice</h3>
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
                        <label>Invoice No.</label>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-4">
                        <!--                        <input type="text" class="input-md" :value="formFields.company.account_number" />-->
                        <div class="border p-1 first-row">
                            <label>{{company.data.account_number}}</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border p-1 first-row">
                            <label>{{formFields.date}}</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border p-1 first-row">
                            <label>{{invoice.invoice_number}}</label>
                        </div>
                    </div>

                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label>Company Information</label>
                    </div>

                    <div class="col-md-1"></div>

                    <div class="col-md-5 p-0">
                        <label class="ml-n3">Family Information</label>
                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-6 border p-2 ml-3 d-flex flex-column">
                        <label><b>Name:</b> {{company.data.name}}</label>
                        <label style="word-break: break-all;"><b>Address:</b> {{company.data.address}}</label>
                        <label><b>City:</b> {{company.data.city}}</label>
                        <label><b>State:</b> {{company.data.state}}</label>
                    </div>

                    <div class="col-md-1 mx-n3"></div>

                    <div class="col-md-5 border p-2 d-flex flex-column">
                        <label><b>Name on Stone:</b> {{family.name_on_stone}}</label>
                        <label><b>Contact:</b> {{family.contact}} </label>
                        <label style="word-break: break-all;"><b>Address:</b> {{family.address}}</label>
                        <label><b>City:</b> {{family.city}}</label>
                        <label><b>Phone:</b> {{family.phone}}</label>
                    </div>

                </div>

                <div class="row my-1">
                    <div class="col-md-4 offset-md-7">
                        <label class="ml-n4"><b>Email:</b> {{company.data.email}}</label>
                    </div>
                </div>
                <div class="row my-3 mx-0">
                    <div class="col-md-12 border p-2">

                        <b-table responsive bordered small
                                 :items="formFields.products"
                                 :fields="pdfTableFields">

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

                        </b-table>

                        <div class="d-flex mb-5 bottom-section">
                            <div class="">
                               <!-- <label>816-533-5111</label>
                                <label>Frisbie Monuments</label>
                                <label>230 S. Cursler Ave</label>
                                <label>Phone: + 1 848 389 9289</label>-->
                            </div>

                            <div class="col-md-5 ml-auto">
                                <div class="d-flex justify-content-end">
                                    <div class=" text-right pr-0"><label>Sub Total</label></div>
                                    <div class="col-md-3 text-right"><label>${{formFields.sub_total}}</label></div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <div class=" text-right pr-0"><label>Tax</label></div>
                                    <div class="col-md-3 text-right"><label>{{formFields.tax_rate}}</label></div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <div class=" text-right pr-0"><label>Tax Amount</label></div>
                                    <div class="col-md-3 text-right"><label>${{formFields.tax_amount}}</label></div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <div class=" text-right pr-0"><label>Total</label></div>
                                    <div class="col-md-3 text-right"><label>${{invoice.invoice_total}}</label></div>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>

                <div class="row bottom-section">
                    <div class="col-md-5">
                        <label><b>Cemetery:</b> {{formFields.cemetery.company}}</label>
                    </div>
                </div>

                <div class="d-flex flex-column" style="margin-top: 7rem !important;">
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
        searchOrderProducts,
        deleteProduct,
        nextRecord,
        previousRecord,
        firstRecord,
        lastRecord,
        savePayment
    } from "../../helpers/axios";

    export default {
        name: "Add",
        props: {
            id: {
                type: Number
            },
            quote_to_order_id: {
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
                    cemetery: {},
                    cemetery_id: null,
                    company_id: 0,
                    collaboration: {id: 0},
                    correspondence: {id: 0},
                    date: null,
                    family: null,
                    id: 0,
                    is_installation: 0,
                    installation: {id: 0},
                    invoice: {invoice_number: 0, payments: [],invoice_total:0},
                    order_type: null,
                    po: null,
                    production: {id: 0},
                    products: [],
                    sales_person: null,
                    store_address: null,
                    store_location: null,
                    sub_total: 0,
                    tax_rate: 0,
                    tax_amount: 0,
                },
                productTableFields: [
                    {key: 'product_number', label: "Product #"},
                    {key: 'item_name', label: "Product Name"},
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
                productList: [],
                productsByNumber: {},
                productsByTitle: {},
                searchByNumber: "",
                searchByTitle: "",

                pdfTableFields: [
                    {key: 'product_number', label: "Item#", class: 'text-center small'},
                    {key: 'item_name', label: "Item Name", class: 'text-center small'},
                    {key: 'quantity', label: "QTY", class: 'text-center small'},
                    {key: 'client_price', label: "Price", class: 'text-center small'},
                    {key: 'installation_price', label: "Installation",class: 'text-center small'},
                    {key: 'total', label: "Amount", class: 'text-center small'}
                ],

                searchCompany: "",
                searchCemetery: "",
                payment: {id: 0,amount:0},
                formsList: [{value: 1, text: 'Porcelain Form', link: 'porcelain'},
                    {value: 2, text: 'Monument Order Notes', link: 'monument-order-notes'},
                    {value: 3, text: 'Brick Form', link: 'brick-form'},
                    {value: 4, text: 'Delivery - Work Order Form', link: 'delivery-work-order'},
                    {value: 5, text: 'Memorial Production Form', link: 'memorial-production'},
                    {value: 6, text: 'Granit Bronz Memorial Order Form', link: 'granit-bronz-memorial-form'},
                    {value: 7, text: 'Granit Bronz Precious Order Form', link: 'granit-bronz-precious-form'},
                ],
                axiosParams: {module: 'order'},
                axiosUserFamilyParams : {module : 'user'},

                saveDisabled: false,
                hideinAuth:false,
            }
        },
        metaInfo() {
            return {
                title: `${this.formFields.id ? 'Edit' : 'Add'} Order`,
            }
        },
        created() {
            eventBus.$on(event.SAVE_ORDER, this.storeOrder);
            eventBus.$on(event.FIRST_ORDER_RECORD, this.first);
            eventBus.$on(event.LAST_ORDER_RECORD, this.last);
            eventBus.$on(event.NEXT_ORDER_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_ORDER_RECORD, this.prev);
            eventBus.$on(event.GET_ORDER, this.getOrder);
            eventBus.$on(event.ADD_ORDER, this.clearForm);
            eventBus.$on(event.DELETE_ORDER, this.deleteRecord);
        },
        destroyed() {
            eventBus.$off(event.SAVE_ORDER);
            eventBus.$off(event.FIRST_ORDER_RECORD);
            eventBus.$off(event.LAST_ORDER_RECORD);
            eventBus.$off(event.NEXT_ORDER_RECORD);
            eventBus.$off(event.PREVIOUS_ORDER_RECORD);
            eventBus.$off(event.GET_ORDER);
            eventBus.$off(event.ADD_ORDER);
            eventBus.$off(event.DELETE_ORDER);
        },
        components: {
            Toolbar,
            Price,
            PDF,
            Modal
        },
        computed: {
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
            invoice() {
                if (this.formFields.invoice == null) {
                    this.formFields.invoice = {invoice_number: 0, payments: [],invoice_total:0};
                }
                return this.formFields.invoice;
            },
            invoicePayment() {
                let data = {total: 0, paid: 0, remaining: 0};
                data.total = this.invoice.invoice_total;
               // console.log(this.invoice.invoice_total);
                for (let payment of this.invoice.payments) {
                    data.paid += +payment.amount;
                }
                data.remaining = data.total - data.paid;
                data.remaining = data.remaining < 0 ? 0 : data.remaining;

                return {total: data.total, paid: data.paid, remaining: data.remaining};
            },
            family() {
                if (this.formFields.family == null) {
                    this.formFields.family = {id: 0};
                }
                return this.formFields.family;
            },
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
                let obj = {};

                if (this.$store.state.company.recordList.length > 0 && this.formFields.company_id != 0 && this.formFields.company_id != null) {
                    obj = this.$store.state.company.recordList.filter(obj => obj.id == this.formFields.company_id);
                    obj = obj[0];
                    opt = Object.keys(obj).length > 0 ? obj.name : opt;// Return object instead of array of object
                }
                return {selectedOpt: opt, data: obj}
            },
            cemeteries: function () {
                let options = [];
                for (let opt of this.$store.state.cemetery.recordList) {
                    let obj = {value: opt.id, text: opt.company};
                    options.push(obj);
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
        },
        beforeCreate(){
            if(!this.$store.getters.isPermitted({resource:'Orders',action:'read'}))
                this.$router.push( '/access-denied');
        },
        mounted() {
            this.formFields.id = this.$props.id ? this.$props.id : 0;
            this.formFields.from_quote = this.$props.quote_to_order_id ? this.$props.quote_to_order_id : null;
            //console.log('id: ',this.$props.id,'Quote_id: ',this.$props.quote_to_order_id);
            if(!this.$store.getters.isPermitted({resource:'Orders',action:'create'}) && !this.$store.getters.isPermitted({resource:'Orders',action:'update'}))
                this.$props.hideInModal = true;
            if(this.formFields.id > 0 && !this.$store.getters.isPermitted({resource:'Orders',action:'update'}))
                this.hideinAuth = true;
            this.getOrder(this.formFields.id);
            this.getColumns();
            this.getRecords();
        },
        methods: {
            /** CRUD */
            getQuote: function (id) {

                if (id) {
                    let record = Object.values(this.$store.state['quote'].recordList).find(obj => obj.id == id);
                    if (record != undefined) {
                        let quoteData = {...record};
                        //console.log(this.formFields,quoteData)
                        this.family.name_on_stone = quoteData.name_on_stone;
                        this.family.address = quoteData.family_address;
                        this.family.email = quoteData.customer_email;
                        this.family.city = quoteData.family_city;
                        this.family.state = quoteData.family_state;
                        this.family.zip = quoteData.family_zip;
                        this.family.contact = quoteData.family_contact;
                        this.family.phone = quoteData.family_phone;
                        //this.formFields.invoice = null;
                        this.formFields.sales_person = quoteData.sales_person;
                        this.formFields.products = quoteData.products;
                        this.formFields.sub_total = quoteData.sub_total;
                        this.formFields.tax_rate = quoteData.tax_rate;
                        this.formFields.tax_amount = quoteData.tax_amount;
                        this.formFields.company_id = quoteData.company_id;
                        this.formFields.cemetery_id = quoteData.cemetery_id;
                        this.formFields.is_installation = quoteData.installation;
                        this.setCurrentRecord();
                        this.showCompositeProductDetails();
                    }
                }

            },

            getOrder: function (id) {

                if (id) {
                    // Get data from store if exists
                    let record = Object.values(this.$store.state[this.axiosParams.module].recordList).find(obj => obj.id == id);
                    if (record != undefined) {
                        this.formFields = {...record};
                        this.setCurrentRecord();
                        this.showCompositeProductDetails();
                    } else {
                        this.axiosParams.id = id;
                        fetchRecord(this.axiosParams, (response) => {
                            this.formFields = response.data;
                            this.showCompositeProductDetails();
                        })
                    }
                }
                //get Quote to Order data if comes from quote
                if(this.formFields.from_quote)
                    this.getQuote(this.formFields.from_quote);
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

            },
            storeOrder: function () {
                this.saveDisabled = true; //Disabling save button
                let data = this.formFields;
                let formData = new FormData();
                formData.append('data', JSON.stringify(data));

                saveRecord(this.axiosParams, formData, (response) => {
                    if (response.data.errorInfo) {
                        let message = (response.data.errorInfo[response.data.errorInfo.length - 1]);
                        this.makeToast({title: 'Error', message: message, variant: 'danger'});
                    }
                    else {
                        let message = `Record Successfully ${this.formFields.id ? 'Updated' : 'Added'}`;
                        this.makeToast({title: 'Success', message: message, variant: 'success'});

                        this.formFields = response.data;
                        this.axiosParams.data = response.data;
                        this.$store.commit('appendOrUpdateInRecordList', this.axiosParams);

                        if (this.$store.state[this.axiosUserFamilyParams.module].userFamilies.length == 0){
                            this.$store.dispatch('getUserFamiliesInfo', this.axiosUserFamilyParams);
                        }else{
                            this.axiosUserFamilyParams.data = response.data.family;
                            this.$store.commit('appendOrUpdateInUserFamilyList',this.axiosUserFamilyParams);
                        }



                        let productionData = {...response.data.production, order: {...response.data}};
                        let productionParams = {module: 'production', data: productionData}
                        this.$store.commit('appendOrUpdateInRecordList', productionParams)

                        let collaborationData = {...response.data.collaboration, order: {...response.data}};
                        let collaborationParams = {module: 'collaboration', data: collaborationData}
                        this.$store.commit('appendOrUpdateInRecordList', collaborationParams);

                        let installationData = {...response.data.installation, order: {...response.data}};
                        let installationParams = {module: 'installation', data: installationData}
                        this.$store.commit('appendOrUpdateInRecordList', installationParams);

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
                            let params = {module: 'order', details: ['production','collaboration','installation'], id: this.axiosParams.id}
                            this.$store.dispatch('removeOrderDetailFromList', params);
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
                searchOrderProducts(formData, (response) => {
                    type == 'byNumber' ? this.productsByNumber = response.data : this.productsByTitle = response.data;
                });

            },
            addProduct: function (obj, type) {
                // type : is the modal type i.e(Monument, composite etc)
                let exists = this.formFields.products.includes(obj)
                let price = 0, compositeObj = [], iscompositeDetails = false;
                /*if (type == 'monument' || type == 'simple' || type == 'service')
                    price = obj.product_cost;
                else
                    price = obj.price;*/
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

                console.log(obj, iscompositeDetails);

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

            /**
             * Invoice
             * */
            addPayment() {
                let data = this.payment;
                data.order = this.formFields.id;
                let formData = new FormData();
                formData.append('data', JSON.stringify(data));

                savePayment(formData, (response) => {
                    this.formFields.invoice.payments.splice(this.formFields.invoice.payments.length + 1, 0, response.data);
                    this.payment = {id: 0};
                });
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
            taxRate (){
                if(this.formFields.tax_rate == '')
                    this.formFields.tax_rate = 0;
                return this.formFields.tax_rate;
            },
            clearForm: function () {
                this.formFields = {
                    id: 0,
                    sub_total: 0,
                    tax_rate: 0,
                    tax_amount: 0,
                    company_id: 0,
                    cemetery_id: null,
                    family: null,
                    invoice: null,
                    production: null,
                    installation: null,
                    collaboration: null,
                    correspondence: null,
                    cemetery: {id: 0, company: "", gps: "", city: {}, county: {}, state: {}},
                    products: []
                };
                this.searchCompany = ""
                this.searchCemetery = ""
            },
            customizeLabel: function (str) {
                // Remove underscore and capitalize first letter of each word
                let i, labels = str.split('_');
                for (i = 0; i < labels.length; i++) {
                    labels[i] = labels[i].charAt(0).toUpperCase() + labels[i].slice(1);
                }
                return labels.join(' ');
            },
            setCurrentRecord() {
                // Set current Record in store for PDF generation
                this.$store.state[this.axiosParams.module].currentRecord = this.formFields;
            },
            showCompositeProductDetails() {
                for (let item of this.formFields.products) {
                    item.iscompositeDetails = false;
                    //item['_showDetails'] = false;
                    if (item.composite && item.composite.length > 0)
                        if (item.composite[0].composite_products && item.composite[0].composite_products.length > 0) {
                            item.iscompositeDetails = true;
                            //item['_showDetails'] = true;
                        }
                }
            },
            checkDate: function(date){
                return searchForEmptyDate(date);
            },
        },
    }
</script>

<style scoped>

    .printing {
        font-family: Roboto;
        padding: 3em;
        margin: 2em auto;
        font-size: 1.5em;
    }

    .custom-row {
        display: flex;
        padding: 0.3rem;
    }

    .custom-row div {
        display: flex;
        margin: 0 0.2rem;
    }

    .custom-row div label {
        margin: auto 0.3rem;
        white-space: nowrap !important;
        font-size: 0.7rem;
    }

    .custom-row div input,textarea, .input-date {
        border: 1px solid #c4c4c4 !important;
        margin: auto;
        font-size: 0.75rem;
    }
    .input-date{
        width: 9vw;
    }

    .family-col {
        width: 4.5rem;
    }

    hr {
        margin: 0;
    }

    header {
        padding: 0 3rem;
    }

    .input-product {
        width: 250px;
    }

    .product-table {
        font-size: 0.8rem;
    }

    .product-color {
        color: #6C757D;
    }

    .dropdown-header {
        font-weight: bold;
    }

    .input-xxl {
        width: 18rem;
    }

    .input-xl {
        width: 13rem;
    }

    .input-lg {
        width: 10rem;
    }

    .input-md {
        width: 7rem;
    }

    .input-sm {
        width: 6.3rem;
    }

    .vertical-line {
        border-right: 1px solid #cccccc;
        padding-right: 2%;
    }

    .product-table-width {
        min-width: 71.1% !important;
        max-width: 71.1% !important;
    }

    .payment-table-width {
        min-width: 29.1% !important;
        max-width: 29.1% !important;
    }

    .custom-btn {
        box-shadow: 1px 1px 4px rgba(0, 0, 0, 0.25);
        border-radius: 5px;
        width: 111px;
        height: 26px;
        font-size: 12px;
        letter-spacing: 0.02em;
    }

    .order-form-btn {
        font-size: 0.5rem;
    }

    .border {
        border: 1px solid #c4c4c4 !important;
    }

    .custom-margin-total {
        margin-right: -15px !important;
    }

    .label-total {
        margin-left: 0.0rem !important;
    }


</style>
