<template>
    <div :class="hideInModal?' custom-modal-margin':''">
        <div v-if="!hideInModal">
            <h5 class="mx-2 my-1 custom-view-heading"> {{ formFields.id ? 'Edit' : 'Add'}} Monument</h5>
            <div class="bg-toolbar my-2 p-1">
                <Toolbar :id="formFields.id" :saveDisabled="saveDisabled"></Toolbar>
            </div>
        </div>

        <div class="col-md-12 custom-margin pr-1 mt-2">
            <form class="div-shadow bg-white rounded">

                <h6 class="heading-of-row pt-3 custom-form-heading">General Information</h6>

                <div class="general-information-row-1 ml-n2">
                    <div>
                        <label>Product #</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="product_number" class="input-lg my-auto"
                                      size="sm" v-model="formFields.product_number"></b-form-input>
                    </div>

                    <div class="mx-4 flex-grow-1">
                        <label>Item Name</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" name="item_name" class="w-100 my-auto"
                                      size="sm" v-model="formFields.item_name"></b-form-input>
                    </div>

                    <div class="mx-4 flex-grow-1">
                        <label>Item Description</label>
                        <b-form-textarea
                                size="sm"
                                name="description"
                                :disabled="hideInModal || hideinAuth"
                                v-model="formFields.description"
                                no-resize
                                class="w-100"
                        ></b-form-textarea>
                    </div>

                </div>
                <div class="general-information-row-2 ml-n2 mb-4">

                    <div>
                        <label>Product Cost</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" v-model="formFields.product_cost"></Price>
                        <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                            <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" name="product_cost" class="" size="sm" v-model="formFields.product_cost"></b-form-input>
                        </b-input-group>-->
                    </div>

                    <div>
                        <label>Total on Hand</label>
                        <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" name="total_on_hand"
                                      class="input-md" size="sm" v-model="formFields.total_on_hand"></b-form-input>
                    </div>

                    <div>
                        <label>Total Sold</label>
                        <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" name="total_sold" class="input-md"
                                      size="sm" v-model="formFields.total_sold"></b-form-input>
                    </div>

                    <div>
                        <label>Quantity Stocked</label>
                        <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" name="quantity_stocked"
                                      class="input-md" size="sm" v-model="formFields.quantity_stocked"></b-form-input>
                    </div>

                    <div>
                        <label>Total Added</label>
                        <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" name="total_added"
                                      class="input-md ml-1" size="sm" v-model="formFields.total_added"></b-form-input>
                    </div>

                </div>
                <hr class="border my-2">
                <div class="my-4"></div>
                <h6 class="my-1 heading-of-row custom-form-heading">Specification</h6>

                <div class="specification-row-1 ml-n2">
                    <div>
                        <label>Length (in)</label>
                        <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth"
                                      class="input-sm specification-length-in-input" name="length" size="sm"
                                      v-model="specification.length"></b-form-input>
                    </div>

                    <div>
                        <label>Width (in)</label>
                        <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="input-sm" name="width"
                                      size="sm" v-model="specification.width"></b-form-input>
                    </div>

                    <div>
                        <label>Height (in)</label>
                        <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="input-sm ml-n1" name="height"
                                      size="sm" v-model="specification.height"></b-form-input>
                    </div>

                    <div>
                        <label v-b-tooltip.hover title="Square (In) * Width (In)">Cubic (in)</label>
                        <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="input-md ml-1" name="cubic"
                                      size="sm" v-model="specificationCalculatedFields.cubicIn" readonly></b-form-input>
                    </div>

                    <div>
                        <label>Select Engraving Sq.in</label>
                        <b-form-select size="sm"
                                       class="custom-caret-form"
                                       :disabled="hideInModal || hideinAuth"
                                       v-model="engrave.engrave_type"
                                       :options="engravingTypeList">
                            <!-- This slot appears above the options from 'options' prop -->
                            <template #first>
                                <b-form-select-option :value="null" disabled>Select option</b-form-select-option>
                            </template>

                        </b-form-select>
                    </div>
                </div>
                <div class="specification-row-2 flex-wrap  ml-n2 mb-4">
                    <div>
                        <label v-b-tooltip.hover title="Length/12">Length (ft)</label>&nbsp;
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-sm" name="length_ft" size="sm"
                                      v-model="specification.length_ft = specificationCalculatedFields.lengthFt"
                                      readonly></b-form-input>
                    </div>

                    <div>
                        <label v-b-tooltip.hover title="Width/12">Width (ft)</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-sm" name="width_ft" size="sm"
                                      v-model="specification.width_ft = specificationCalculatedFields.widthFt"
                                      readonly></b-form-input>
                    </div>

                    <div>
                        <label v-b-tooltip.hover title="Height/12">Height (ft)</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-sm" name="height_ft" size="sm"
                                      v-model="specification.height_ft = specificationCalculatedFields.heightFt"
                                      readonly></b-form-input>
                    </div>

                    <div>
                        <label v-b-tooltip.hover title="(Square Feet * Width)/12">Cubic (ft)</label>&nbsp;
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-md" name="cubic_ft" size="sm"
                                      v-model="specification.cubic_ft = specificationCalculatedFields.cubicFt"
                                      readonly></b-form-input>
                    </div>

                    <div>
                        <label v-b-tooltip.hover title="(Length * Height)/144">Square (ft)</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-sm" name="square_ft" size="sm"
                                      v-model="specification.square_ft = specificationCalculatedFields.squareFt"
                                      readonly></b-form-input>
                    </div>

                    <div>
                        <label>Weight Cubic (ft)</label>
                        <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="input-sm"
                                      name="weight_cubic_ft" size="sm"
                                      v-model="specification.weight_cubic_ft"></b-form-input>
                    </div>

                    <div>
                        <label>Cost p/sq.ft</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-md'"
                               v-model="specification.cost_per_square_ft"></Price>
                        <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                            <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="" name="cost_per_square_ft" size="sm" v-model="specification.cost_per_square_ft"></b-form-input>
                        </b-input-group>-->
                    </div>

                    <div>
                        <label v-b-tooltip.hover title="Square Feet * Cost Per Sq.ft">Sq.ft Cost</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" :readonly="true"
                               v-model="specification.square_ft_cost = specificationCalculatedFields.squareFtCost"></Price>
                        <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="" name="square_ft_cost" size="sm" v-model="specification.square_ft_cost = specificationCalculatedFields.squareFtCost" readonly></b-form-input>
                    </b-input-group>-->
                    </div>

                    <div class="my-2">
                        <label v-b-tooltip.hover title="Cubic Feet * Weight Cubic Feet">Weight (lb)</label>
                        <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="input-sm" name="weight_lb" size="sm"
                                      v-model="specification.weight_lb = specificationCalculatedFields.weightLB"
                                      readonly></b-form-input>
                    </div>

                </div>
                <hr class="border my-2">
                <div class="my-4"></div>
                <h6 class="heading-of-row my-1 custom-form-heading">Polish</h6>

                <div class="polish-row ml-n2 mb-4">

                    <div>
                        <label>Polish</label>
                        <b-form-group class="m-0 my-auto custom-radio-and-checkbox">
                            <b-form-radio-group name="polish" :disabled="hideInModal || hideinAuth" v-model="toggleFields.polish"
                                                @change="toggleComponent($event,'polish')">
                                <b-form-radio value="1" size="sm"><span class="mt-2">Yes</span></b-form-radio>
                                <b-form-radio value="0" size="sm">No</b-form-radio>
                            </b-form-radio-group>
                        </b-form-group>
                    </div>

                    <div v-show="parseInt(toggleComponentFields.polish)">
                        <div>
                            <label>Polish Linear Cost (ft)</label>
                            <Price :disable="hideInModal || hideinAuth" :classes="'input-md'"
                                   v-model="polish.polish_linear_cost_per_feet"></Price>
                            <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                                <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" name="polish_linear_cost_per_feet" size="sm" v-model="polish.polish_linear_cost_per_feet"></b-form-input>
                            </b-input-group>-->
                        </div>

                        <div>
                            <label>Polish Type</label>
                            <b-form-group class="m-0 my-auto custom-radio-and-checkbox">
                                <b-form-radio-group name="polish_type" :disabled="hideInModal || hideinAuth"
                                                    v-model="polish.polish_type">
                                    <b-form-radio name="polish_type_radio" value="p2">P2</b-form-radio>
                                    <b-form-radio name="polish_type_radio" value="p3">P3</b-form-radio>
                                    <b-form-radio name="polish_type_radio" value="p5">P5</b-form-radio>
                                </b-form-radio-group>
                            </b-form-group>
                        </div>

                        <div>
                            <label id="price-of-polish-tooltip">Price of Polish</label>
                            <b-tooltip target="price-of-polish-tooltip" triggers="hover">
                                P2 : Polish price,<br>
                                P3 : Length (ft) * Polish price,<br>
                                P5 : Length (ft) + Height (ft) * Polish price
                            </b-tooltip>
                            <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" :readonly="true"
                                   v-model="formFields.polish.price= polishCalculatedFields.price"></Price>
                            <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                                <b-form-input type="number" :disabled="hideInModal || hideinAuth" class="" name="polish_price" size="sm" v-model="formFields.polish.price = polishCalculatedFields.price" readonly></b-form-input>
                            </b-input-group>-->
                        </div>
                    </div>

                </div>
                <hr class="border my-2">
                <div class="my-4"></div>
                <h6 class="heading-of-row my-1 custom-form-heading">Engrave</h6>

                <div class="engrave-row-1 ml-n2">

                    <div class="flex-wrap">

                        <label>Engrave </label>
                        <b-form-group class="m-0 my-auto custom-radio-and-checkbox">
                            <b-form-radio-group name="engrave" :disabled="hideInModal || hideinAuth" v-model="toggleFields.engrave"
                                                @change="toggleComponent($event,'engrave')">
                                <b-form-radio name="engrave_radio" value="1" size="sm">Yes</b-form-radio>
                                <b-form-radio name="engrave_radio" value="0" size="sm">No</b-form-radio>
                            </b-form-radio-group>
                        </b-form-group>

                        <template v-if="parseInt(toggleComponentFields.engrave)">


                            <div>
                                <label v-b-tooltip.hover :title="engraveType">Sq.in Engraving</label>
                                <b-form-input type="number" :disabled="hideInModal || hideinAuth" class="input-md"
                                              name="square_in_engraving" size="sm"
                                              v-model="engrave.engrave_square_inches = engraveCalculatedFields.size"
                                              readonly></b-form-input>
                            </div>

                            <div>
                                <label>Engrave Front Sq.</label>
                                <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="input-md"
                                              name="engrave_front_square" size="sm"
                                              v-model="engrave.engrave_front_square"></b-form-input>
                            </div>

                            <div>
                                <label v-b-tooltip.hover title="Square Feet * Engrave Front Square">Engrave Front Total
                                    Price</label>
                                <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" :readonly="true"
                                       v-model="engrave.engrave_front_total_price = engraveCalculatedFields.frontTotalPrice"></Price>
                                <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                                        <b-form-input type="number" :disabled="hideInModal || hideinAuth" class="" name="engrave_front_total_price" size="sm" v-model="engrave.engrave_front_total_price = engraveCalculatedFields.frontTotalPrice" readonly></b-form-input>
                                    </b-input-group>-->
                            </div>

                            <div>
                                <label>Engrave Back Sq.</label>
                                <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="input-md"
                                              name="engrave_back_square" size="sm"
                                              v-model="engrave.engrave_back_square"></b-form-input>
                            </div>
                        </template>

                    </div>

                </div>
                <div v-show="parseInt(toggleComponentFields.engrave)" class="engrave-row-2 ml-n2">

                    <div>
                        <label v-b-tooltip.hover title="Square Feet * Engrave Back Square">Engrave Back Total
                            Price</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" :readonly="true"
                               v-model="engrave.engrave_back_total_price = engraveCalculatedFields.backTotalPrice"></Price>
                        <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                            <b-form-input type="number" :disabled="hideInModal || hideinAuth" class="" name="engrave_back_total_price" size="sm" v-model="engrave.engrave_back_total_price = engraveCalculatedFields.backTotalPrice" readonly></b-form-input>
                        </b-input-group>-->
                    </div>

                    <div>
                        <label>Premium Engrave Cost</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-md'"
                               v-model="engrave.engrave_premium_cost"></Price>
                        <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                            <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="" name="premium_engrave_cost" size="sm" v-model="engrave.engrave_premium_cost"></b-form-input>
                        </b-input-group>-->
                    </div>

                </div>
                <hr class="border my-2">
                <div class="my-4"></div>
                <h6 class="heading-of-row my-1 custom-form-heading">Installation Selling Price</h6>

                <div class="installation-row ml-n2 mb-4">

                    <div>
                        <label>Installation</label>
                        <b-form-group class="m-0 my-auto custom-radio-and-checkbox">
                            <b-form-radio-group name="installation" :disabled="hideInModal || hideinAuth"
                                                v-model="toggleFields.installation"
                                                @change="toggleComponent($event,'installation')">
                                <b-form-radio name="installation_radio" value="1" size="sm">Yes</b-form-radio>
                                <b-form-radio name="installation_radio" value="0" size="sm">No</b-form-radio>
                            </b-form-radio-group>
                        </b-form-group>
                    </div>

                    <div v-show="parseInt(toggleComponentFields.installation)">
                        <div>
                            <label>Product Min. Install. Price</label>
                            <Price :disable="hideInModal || hideinAuth" :classes="'input-md'"
                                   v-model="installation.product_min_install_price"></Price>
                            <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                                <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="" name="product_min_install_price" size="sm" v-model="installation.product_min_install_price"></b-form-input>
                            </b-input-group>-->
                        </div>

                        <div>
                            <label>Install. Price</label>
                            <Price :disable="hideInModal || hideinAuth" :classes="'input-md'"
                                   v-model="installation.installation_price"></Price>
                            <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                                <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="" name="installation_price" size="sm" v-model="installation.installation_price"></b-form-input>
                            </b-input-group>-->
                        </div>

                        <div>
                            <label v-b-tooltip.hover title="Installation Price * Square Inch">Install. Amount</label>
                            <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" :readonly="true"
                                   v-model="installation.installation_amount = installationCalculatedFields.installation_amount"></Price>
                            <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                                <b-form-input type="number" :disabled="hideInModal || hideinAuth" class="" name="installation_amount" size="sm" v-model="installation.installation_amount = installationCalculatedFields.installation_amount" readonly></b-form-input>
                            </b-input-group>-->
                        </div>

                        <div>
                            <label v-b-tooltip.hover title="Length * Width">Square Inch Install.</label>
                            <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" :readonly="true"
                                   v-model="installation.square_inch_installation = installationCalculatedFields.square_inch_installation"></Price>
                            <!--<b-form-input type="number" :disabled="hideInModal || hideinAuth" class="input-md" name="square_inch_installation" size="sm" v-model="installation.square_inch_installation = installationCalculatedFields.square_inch_installation" readonly></b-form-input>-->
                        </div>
                    </div>

                </div>
                <hr class="border my-2">
                <div class="my-4"></div>
                <h6 class="heading-of-row my-1 custom-form-heading">Installation Cost</h6>
                <hr class="border my-2">
                <div class="d-inline-block"></div>
                <h6 class="heading-of-row my-1 custom-form-heading">Cost</h6>

                <div class="installation-cost-row ml-n2 mb-4">

                    <div>
                        <label>Special Shape Cost</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-md'"
                               v-model="formFields.special_shape_cost"></Price>
                        <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                            <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="" name="special_shape_cost" size="sm" v-model="formFields.special_shape_cost"></b-form-input>
                        </b-input-group>-->
                    </div>

                    <div>
                        <hr class="border my-2">
                        <label id="total-cost-tooltip">Cost</label>
                        <b-tooltip target="total-cost-tooltip" triggers="hover">
                            Sq.ft. Cost + Engv. front total price + Engv. back total price + Prem. Engv. price + Price
                            Of Polish
                        </b-tooltip>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" :readonly="true"
                               v-model="formFields.cost = costCalculationFields.cost"></Price>
                        <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                            <b-form-input type="number" :disabled="hideInModal || hideinAuth" class="" name="installation_cost" size="sm" v-model="formFields.cost = costCalculationFields.cost" readonly></b-form-input>
                        </b-input-group>-->
                    </div>

                    <div>
                        <label v-b-tooltip.hover title=" Cost + Freight Cost + Freight Amount + Tariff Amount">Total
                            Cost With Freight</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" :readonly="true"
                               v-model="formFields.total_cost_with_freight = costCalculationFields.total_cost_with_freight"></Price>
                        <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                            <b-form-input type="number" :disabled="hideInModal || hideinAuth" class="" name="total_cost_wth_freight" size="sm" v-model="formFields.total_cost_with_freight = costCalculationFields.total_cost_with_freight" readonly></b-form-input>
                        </b-input-group>-->
                    </div>

                </div>
                <hr class="border my-2">
                <div class="my-4"></div>
                <h6 class="heading-of-row my-1 custom-form-heading">Freight Cost</h6>

                <div class="freight-row flex-wrap ml-n2 mb-4">

                    <div>
                        <label>Freight Cost</label>
                        <b-form-group class="m-0 my-auto custom-radio-and-checkbox">
                            <b-form-radio-group name="freight_cost" :disabled="hideInModal || hideinAuth"
                                                v-model="toggleFields.freight"
                                                @change="toggleComponent($event,'freight')">
                                <b-form-radio name="freight_radio" value="1" size="sm">Yes</b-form-radio>
                                <b-form-radio name="freight_radio" value="0" size="sm">No</b-form-radio>
                            </b-form-radio-group>
                        </b-form-group>

                        <div>
                            <label>Price per 100 LB</label>
                            <Price :disable="hideInModal || hideinAuth" :classes="'input-md'"
                                   v-model="freight.freight_cost_per_100_lb"></Price>
                            <!--<b-input-group class="d-flex form-control-sm input-md" size="sm" prepend="$">
                                <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="" name="freight_cost_per_100_lb" size="sm" v-model="freight.freight_cost_per_100_lb"></b-form-input>
                            </b-input-group>-->
                        </div>

                    </div>

                    <div class="my-2" v-show="parseInt(toggleComponentFields.freight)">

                        <div>
                            <label v-b-tooltip.hover title="(Total Weight / 100) * Cost per lb">Freight Cost</label>
                            <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" :readonly="true"
                                   v-model="freight.freight_cost = freightCalculatedFields.freightCost"></Price>
                            <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                               <b-form-input type="text" :disabled="hideInModal || hideinAuth" class="" name="freight_cost" size="sm" v-model="freight.freight_cost = freightCalculatedFields.freightCost" readonly></b-form-input>
                           </b-input-group>-->
                        </div>

                        <div>
                            <label>Where it comes from</label>

                            <b-dropdown no-caret class="border rounded input-lg dropdown-width" toggle-class="" size="sm"
                                        variant="none" :disabled="hideInModal || hideinAuth">

                                <template #button-content>
                                    <div class="d-flex product-color">
                                        <small>{{country}}</small>
                                        <small class="w-25 ml-auto custom-caret"></small>
                                    </div>
                                </template>

                                <b-dropdown-group class="overflow-auto scroll px-1 ">
                                    <b-form-input
                                            size="sm"
                                            placeholder="Search..."
                                            class="mt-1"
                                            v-model="searchCountry"
                                    ></b-form-input>

                                    <b-dropdown-divider class="my-1"></b-dropdown-divider>

                                    <template v-if="countries.length > 0">
                                        <template v-for="(obj, key) of countries">
                                            <b-dropdown-group>
                                                <b-dropdown-item-button class="w-100" :key="key"
                                                                        @click="setCountry(obj)">
                                                    <label class="btn btn-sm m-0">{{obj.text}}</label>
                                                </b-dropdown-item-button>
                                            </b-dropdown-group>
                                        </template>
                                    </template>

                                    <template v-else>
                                        <b-dropdown-text class="text-center small">No record found</b-dropdown-text>
                                        <button type="button" class="d-flex m-auto px-3 btn-sm btn-info custom-add-btn"
                                                @click="saveDetail">Add Country
                                        </button>
                                    </template>
                                </b-dropdown-group>

                            </b-dropdown>

                        </div>

                        <div>
                            <label>Where it comes from Amt</label>
                            <Price :disable="hideInModal || hideinAuth" :classes="'input-md'"
                                   v-model="freight.freight_amount"></Price>
                            <!--<b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="input-md" name="freight_comes_from_amt" size="sm" v-model="freight.freight_amount" ></b-form-input>
                        -->
                        </div>

                        <div>
                            <label>Tariff Percent</label>
                            <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="input-sm"
                                          name="tariff_percent" size="sm"
                                          v-model="freight.tariff_percent"></b-form-input>
                        </div>

                        <div>
                            <label v-b-tooltip.hover title="Cost * (Tariff Percent / 100)">Tariff Amt</label>
                            <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" :readonly="true"
                                   v-model="freight.tariff_amount = freightCalculatedFields.tariffAmount"></Price>
                            <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                                <b-form-input type="number" :disabled="hideInModal || hideinAuth" class="" name="tariff_amt" size="sm" v-model="freight.tariff_amount = freightCalculatedFields.tariffAmount" readonly></b-form-input>
                            </b-input-group>-->
                        </div>
                    </div>

                </div>
                <hr class="border my-2">
                <div class="my-4"></div>
                <h6 class="heading-of-row my-1 custom-form-heading">Selling Price</h6>

                <div class="selling-price-row ml-n2 mb-4">

                    <div>
                        <label>Selling Formula</label>
                        <b-form-input type="number" min="0" :disabled="hideInModal || hideinAuth" class="input-md"
                                      name="selling-formula" size="sm"
                                      v-model="formFields.selling_formula"></b-form-input>
                    </div>

                    <div>
                        <label v-b-tooltip.hover title="Cost with Freight * Selling Formula">Selling Price</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" :readonly="true"
                               v-model="formFields.selling_price = costCalculationFields.selling_price"></Price>
                        <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                        <b-form-input type="number" :disabled="hideInModal || hideinAuth" class="" name="selling-price" size="sm" v-model="formFields.selling_price = costCalculationFields.selling_price" readonly></b-form-input>
                    </b-input-group>-->
                    </div>

                    <div>
                        <label>Override Selling Price</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" v-model="sellingPrice"></Price>
                        <!--<b-input-group class="d-flex input-md form-control-sm" size="sm" prepend="$">
                        <b-form-input type="number" :disabled="hideInModal || hideinAuth" class="" name="override_selling-price" size="sm" :min="formFields.selling_price" v-model="sellingPrice"></b-form-input>
                    </b-input-group>-->
                    </div>

                    <div>
                        <label v-b-tooltip.hover title="Override Selling Price + Installation Selling Price">Selling
                            Price with install.</label>
                        <Price :disable="hideInModal || hideinAuth" :classes="'input-md'" :readonly="true"
                               v-model="formFields.selling_price_with_installation = costCalculationFields.selling_price_with_installation"></Price>
                    </div>

                </div>
                <hr class="border my-2">
                <div class="mt-4"></div>
                <h6 class="heading-of-row my-1 custom-form-heading">Documents and Upload Details</h6>

                <div  class="documents-row ml-n2 mb-4">

                    <div v-if="!hideInModal || hideinAuth">
                        <label class="my-2">Image:</label>
                        <div class="flex-column">
                            <b-form-file
                                    class="border rounded custom-file-upload mt-0"
                                    ref="inputFile"
                                    v-on:change="previewImage"
                                    :disabled="hideInModal || hideinAuth"
                                    v-model="uploadDocuments.image"
                                    placeholder="No Chosen File"
                                    drop-placeholder="Drop file here..."
                                    accept="image/*"
                                    browse-text="Choose File"
                                    plain
                            ></b-form-file>
                            <label></label>
                        </div>
                    </div>
                    <div :class="hideInModal || hideinAuth?' flex-column border ml-2 ':'flex-column border ml-2  mt-n4'"  v-if="formFields.image">
                        <img :src="formFields.image ? '/'+storagePath+formFields.image : '/'+imageDefault" class=" p-1 product-image"  alt="product-image">
                        <!--                            <label class="">{{formFields.image.length > 10 ? formFields.image.substr(0,10)+'...' : formFields.image}}</label> v-b-modal.image-modal @click="setImageModalData(storagePath + formFields.image, formFields.image)"-->
                    </div>

                    <div v-if="!hideInModal || hideinAuth">

                        <label class="my-2">Files: </label>
                        <div class="flex-column">
                            <b-form-file
                                    class="border rounded custom-file-upload mt-0"
                                    ref="inputFile1"
                                    v-on:change="checkFile"
                                    id="monument-files"
                                    multiple
                                    :disabled="hideInModal || hideinAuth"
                                    v-model="uploadDocuments.files"
                                    placeholder="No Chosen File"
                                    drop-placeholder="Drop file here..."
                                    browse-text="Choose File"
                                    plain
                            ></b-form-file>
                            <label class="mt-0">You can also upload multiple files.<br> <span class="small text-danger">Docxs *, excel *, and PDFs formats are allowed</span></label>
                        </div>

                    </div>

                </div>
                <div  class="documents-row ml-n2">

                    <div class="flex-wrap m-1">

                        <!--<div class="flex-column m-1 file-container" v-if="imageFile.src">

                            <img :src="imageFile.src" class="img-thumbnail product-image" v-b-modal.image-modal
                                 @click="setImageModalData(storagePath + formFields.image[0].path, formFields.image[0].path)"
                                 alt="product-image">
                            <label class="">{{imageFile.filename.length > 10 ? imageFile.filename.substr(0,10)+'...' :
                                imageFile.filename}}</label>
                            <div class="btn m-auto">
                                <i class="fa fa-trash-o mx-2" aria-hidden="true" @click="deleteFile(imageFile.id)"></i>
                                <i class="fa fa-download mx-2" aria-hidden="true"
                                   @click="downloadDocument(imageFile.src)"></i>
                            </div>
                        </div>-->

                        <template v-if="this.formFields.files">
                            <template v-for="(file,index) of this.formFields.files">

                                <div class="flex-column border mx-1  py-1 justify-content-center file-container">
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

                    </div>
                </div>

                <hr class="border my-2">
                <div class="my-4"></div>
                <h6 class="heading-of-row my-1 custom-form-heading">Additional Details</h6>
                <div class="pb-3 additional-details-row ml-n3 mb-4">

                    <div class="flex-grow-1">
                        <label>Color</label>

                        <b-dropdown no-caret class="border rounded w-50" toggle-class="" size="sm" variant="none"
                                    :disabled="hideInModal || hideinAuth">

                            <template #button-content>
                                <div class="d-flex product-color">
                                    <small>{{color}}</small>
                                    <small class="w-25 ml-auto custom-caret"></small>
                                </div>
                            </template>

                            <b-dropdown-group class="overflow-auto scroll px-1">
                                <b-form-input
                                        size="sm"
                                        placeholder="Search..."
                                        class="mt-1"
                                        v-model="searchColor"
                                ></b-form-input>

                                <b-dropdown-divider class="my-1"></b-dropdown-divider>

                                <template v-if="colors.length > 0">
                                    <template v-for="(obj, key) of colors">
                                        <b-dropdown-group>
                                            <b-dropdown-item-button class="w-100" :key="key"
                                                                    @click="setDetail(obj,'color')">
                                                <label class="btn btn-sm m-0">{{obj.text}}</label>
                                            </b-dropdown-item-button>
                                        </b-dropdown-group>
                                    </template>
                                </template>

                                <template v-else>
                                    <b-dropdown-text class="text-center small">No record found</b-dropdown-text>
                                    <button type="button" class="d-flex m-auto px-3 btn-sm btn-info custom-add-btn"
                                            @click="saveDetail('color')">Add Color
                                    </button>
                                </template>
                            </b-dropdown-group>

                        </b-dropdown>

                    </div>
                    <div class="flex-grow-1">
                        <label>Type</label>

                        <b-dropdown no-caret class="border rounded w-50" toggle-class="" size="sm" variant="none"
                                    :disabled="hideInModal || hideinAuth">

                            <template #button-content>
                                <div class="d-flex product-color">
                                    <small>{{type}}</small>
                                    <small class="w-25 ml-auto custom-caret"></small>
                                </div>
                            </template>

                            <b-dropdown-group class="overflow-auto scroll px-1">
                                <b-form-input
                                        size="sm"
                                        placeholder="Search..."
                                        class="mt-1"
                                        v-model="searchType"
                                ></b-form-input>

                                <b-dropdown-divider class="my-1"></b-dropdown-divider>

                                <template v-if="types.length > 0">
                                    <template v-for="(obj, key) of types">
                                        <b-dropdown-group>
                                            <b-dropdown-item-button class="w-100" :key="key"
                                                                    @click="setDetail(obj,'type')">
                                                <label class="btn btn-sm m-0">{{obj.text}}</label>
                                            </b-dropdown-item-button>
                                        </b-dropdown-group>
                                    </template>
                                </template>

                                <template v-else>
                                    <b-dropdown-text class="text-center small">No record found</b-dropdown-text>
                                    <button type="button" class="d-flex m-auto px-3 btn-sm btn-info custom-add-btn"
                                            @click="saveDetail('type')">Add Type
                                    </button>
                                </template>
                            </b-dropdown-group>

                        </b-dropdown>

                    </div>
                    <div class="flex-grow-1">
                        <label>Shape</label>

                        <b-dropdown no-caret class="border rounded w-50" toggle-class="" size="sm" variant="none"
                                    :disabled="hideInModal || hideinAuth">

                            <template #button-content>
                                <div class="d-flex product-color">
                                    <small>{{shape}}</small>
                                    <small class="w-25 ml-auto custom-caret"></small>
                                </div>
                            </template>

                            <b-dropdown-group class="overflow-auto scroll px-1">
                                <b-form-input
                                        size="sm"
                                        placeholder="Search..."
                                        class="mt-1"
                                        v-model="searchShape"
                                ></b-form-input>

                                <b-dropdown-divider class="my-1"></b-dropdown-divider>

                                <template v-if="shapes.length > 0">
                                    <template v-for="(obj, key) of shapes">
                                        <b-dropdown-group>
                                            <b-dropdown-item-button class="w-100" :key="key"
                                                                    @click="setDetail(obj,'shape')">
                                                <label class="btn btn-sm m-0">{{obj.text}}</label>
                                            </b-dropdown-item-button>
                                        </b-dropdown-group>
                                    </template>
                                </template>

                                <template v-else>
                                    <b-dropdown-text class="text-center small">No record found</b-dropdown-text>
                                    <button type="button" class="d-flex m-auto px-3 btn-sm btn-info custom-add-btn"
                                            @click="saveDetail('shape')">Add Shape
                                    </button>
                                </template>
                            </b-dropdown-group>

                        </b-dropdown>

                    </div>
                    <div class="flex-grow-1">
                        <label>Side</label>

                        <b-dropdown no-caret class="border rounded w-50" toggle-class="" size="sm" variant="none"
                                    :disabled="hideInModal || hideinAuth">

                            <template #button-content>
                                <div class="d-flex product-color">
                                    <small>{{side}}</small>
                                    <small class="w-25 ml-auto custom-caret"></small>
                                </div>
                            </template>

                            <b-dropdown-group class="overflow-auto scroll px-1">
                                <b-form-input
                                        size="sm"
                                        placeholder="Search..."
                                        class="mt-1"
                                        v-model="searchSide"
                                ></b-form-input>

                                <b-dropdown-divider class="my-1"></b-dropdown-divider>

                                <template v-if="sides.length > 0">
                                    <template v-for="(obj, key) of sides">
                                        <b-dropdown-group>
                                            <b-dropdown-item-button class="w-100" :key="key"
                                                                    @click="setDetail(obj,'side')">
                                                <label class="btn btn-sm m-0">{{obj.text}}</label>
                                            </b-dropdown-item-button>
                                        </b-dropdown-group>
                                    </template>
                                </template>

                                <template v-else>
                                    <b-dropdown-text class="text-center small">No record found</b-dropdown-text>
                                    <button type="button" class="d-flex m-auto px-3 btn-sm btn-info custom-add-btn"
                                            @click="saveDetail('side')">Add Side
                                    </button>
                                </template>
                            </b-dropdown-group>

                        </b-dropdown>

                    </div>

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
    import Vue from 'vue';
    import Toolbar from "./Toolbar";
    import Price from "../../Modules/Price";
    import {event, eventBus} from "../../event-bus/event-bus";
    import {
        deleteRecord, fetchRecord, firstRecord, lastRecord, nextRecord, previousRecord, saveRecord,
        downloadFile, deleteProductFile, removeMonumentComponent
    } from "../../helpers/axios";
    // import {customizeLabel} from "../../helpers/common";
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
                    product_number: null,
                    item_name: null,
                    image:null,
                    description: null,
                    product_cost: 0,
                    total_on_hand: null,
                    total_sold: null,
                    quantity_stocked: null,
                    total_added: null,
                    special_shape_cost: 0,
                    cost: 0,
                    total_cost_with_freight: 0,
                    selling_formula: 1,
                    selling_price: 0,
                    override_selling_price: 0,
                    selling_price_with_installation: 0,
                    color_id: null,
                    shape_id: null,
                    side_id: null,
                    type_id: null,

                    specification: {
                        id: 0,
                        length: 0,
                        width: 0,
                        height: 0,
                        weight_cubic_ft: 0,
                        cost_per_square_ft: 0,
                        square_ft_cost: 0,
                        length_ft: 0,
                        width_ft: 0,
                        height_ft: 0,
                        cubic_ft: 0,
                        square_ft: 0,
                        weight_lb: 0,
                    },
                    polish: {
                        id: 0,
                        polish_linear_cost_per_feet: 0,
                        polish_type: 0,
                        price: 0
                    },
                    engrave: {
                        id: 0,
                        engrave_type: null,
                        engrave_square_inches: 0,
                        engrave_front_square: 0,
                        engrave_front_total_price: 0,
                        engrave_back_square: 0,
                        engrave_back_total_price: 0,
                        engrave_premium_cost: 0,
                    },
                    installation: {
                        id: 0,
                        product_min_install_price: 0,
                        installation_price: 0,
                        square_inch_installation: 0,
                        installation_amount: 0,
                    },
                    freight: {
                        id: 0,
                        freight_cost_per_100_lb: 0,
                        freight_cost: 0,
                        freight_amount: 0,
                        tariff_percent: 0,
                        tariff_amount: 0,
                        country_id: null
                    },

                    uploadDocuments: {image: null, files: []}

                },
                engravingTypeList: [{value: 'base', text: "Base"},
                    {value: 'slants', text: "Slants"},
                    {value: 'grasser', text: "Grasser"},
                    {value: 'die', text: "Die"},
                ],
                searchCountry: "",
                searchColor: "",
                searchType: "",
                searchShape: "",
                searchSide: "",

                axiosParams: {module: 'monument'},
                imageDefault: 'images/default-image.jpg',
                storagePath: 'images/monuments/',
                modalData: {src: '', title: ''},
                saveDisabled: false,
                hideinAuth:false,
                toggleFields: {
                    polish: 0,
                    engrave: 0,
                    installation: 0,
                    freight: 0,
                },

            }
        },
        metaInfo() {
            return {
                title: `${this.formFields.id ? 'Edit' : 'Add'} Monument`,
            }
        },
        beforeCreate(){
            if(!this.$store.getters.isPermitted({resource:'Products',action:'read'}))
                this.$router.push( '/access-denied');
        },
        created() {
            eventBus.$on(event.SAVE_MONUMENT, this.storeMonument);
            eventBus.$on(event.FIRST_MONUMENT_RECORD, this.first);
            eventBus.$on(event.LAST_MONUMENT_RECORD, this.last);
            eventBus.$on(event.NEXT_MONUMENT_RECORD, this.next);
            eventBus.$on(event.PREVIOUS_MONUMENT_RECORD, this.prev);
            eventBus.$on(event.GET_MONUMENT, this.getMonument);
            eventBus.$on(event.ADD_MONUMENT, this.clearForm);
            eventBus.$on(event.DELETE_MONUMENT, this.deleteRecord);
        },
        destroyed() {
            eventBus.$off(event.SAVE_MONUMENT);
            eventBus.$off(event.FIRST_MONUMENT_RECORD);
            eventBus.$off(event.LAST_MONUMENT_RECORD);
            eventBus.$off(event.NEXT_MONUMENT_RECORD);
            eventBus.$off(event.PREVIOUS_MONUMENT_RECORD);
            eventBus.$off(event.GET_MONUMENT);
            eventBus.$off(event.ADD_MONUMENT);
            eventBus.$off(event.DELETE_MONUMENT);
        },
        components: {
            Toolbar,
            Price
        },
        computed: {
            specification() {
                if (this.formFields.specification == null) {
                    this.formFields.specification = {
                        id: 0,
                        length: 0,
                        width: 0,
                        height: 0,
                        weight_cubic_ft: 0,
                        cost_per_square_ft: 0,
                        square_ft_cost: 0
                    };
                }
                this.formFields.specification = {...this.formFields.specification}
                return this.formFields.specification
            },
            polish() {
                if (this.formFields.polish == null) {
                    this.formFields.polish = {id: 0, polish_linear_cost_per_feet: 0, price: 0};
                }
                this.formFields.polish = {...this.formFields.polish}
                return this.formFields.polish;
            },
            engrave() {
                if (this.formFields.engrave == null) {
                    this.formFields.engrave = {
                        id: 0,
                        engrave_front_square: 0,
                        engrave_back_square: 0,
                        engrave_premium_cost: 0
                    };
                }
                this.formFields.engrave = {...this.formFields.engrave}
                return this.formFields.engrave;
            },
            freight() {

                if (this.formFields.freight == null || this.formFields.freight.freight_cost == "NaN") {
                    this.formFields.freight = {
                        id: 0,
                        freight_cost_per_100_lb: 0,
                        freight_cost: 0,
                        freight_amount: 0,
                        tariff_percent: 0,
                        tariff_amount: 0
                    };
                }
                this.formFields.freight = {...this.formFields.freight}
                return this.formFields.freight;
            },
            installation() {
                if (this.formFields.installation == null) {
                    this.formFields.installation = {
                        id: 0,
                        product_min_install_price: 0,
                        installation_price: 0,
                        square_inch_installation: 0,
                        installation_amount: 0
                    };
                }
               // console.log(this.formFields.installation)
                this.formFields.installation = {...this.formFields.installation}
                return this.formFields.installation;
            },
            specificationCalculatedFields() {
                let fields = {
                    lengthFt: 0,
                    widthFt: 0,
                    heightFt: 0,
                    cubicFt: 0,
                    squareFt: 0,
                    squareInch: 0,
                    cubicIn: 0,
                    squareFtCost: 0,
                    weightLB: 0
                };
                fields.cubicIn = (this.formFields.specification.length * this.formFields.specification.height) * this.formFields.specification.width;
                fields.lengthFt = (this.formFields.specification.length / 12).toFixed(2);
                fields.widthFt = (this.formFields.specification.width / 12).toFixed(2);
                fields.heightFt = (this.formFields.specification.height / 12).toFixed(2);
                fields.squareFt = ((this.formFields.specification.length * this.formFields.specification.height) / 144).toFixed(2);
                fields.squareInch = (this.formFields.specification.length * this.formFields.specification.width).toFixed(2);
                fields.cubicFt = ((fields.squareFt * this.formFields.specification.width) / 12).toFixed(2);
                fields.squareFtCost = parseFloat((fields.squareFt * this.formFields.specification.cost_per_square_ft).toFixed(2));
                fields.weightLB = (fields.cubicFt * this.formFields.specification.weight_cubic_ft).toFixed(2);
                return fields;
            },
            polishCalculatedFields() {
                let fields = {price: 0};
                switch (this.formFields.polish.polish_type) {
                    case 'p2':
                        fields.price = this.formFields.polish.polish_linear_cost_per_feet;
                        break;
                    case 'p3':
                        fields.price = (this.formFields.polish.polish_linear_cost_per_feet * this.specificationCalculatedFields.lengthFt).toFixed(2);
                        break;
                    case 'p5':
                        fields.price = (this.formFields.polish.polish_linear_cost_per_feet * (+this.specificationCalculatedFields.lengthFt + +this.specificationCalculatedFields.heightFt)).toFixed(2);
                        break;
                }

                fields.price = parseFloat(fields.price);

                return fields;
            },
            engraveCalculatedFields() {
                let fields = {size: 0, frontTotalPrice: 0, backTotalPrice: 0};
                switch (this.formFields.engrave.engrave_type) {
                    case 'base':
                        fields.size = +this.formFields.specification.length * +this.formFields.specification.width;
                        break;
                    case 'slants':
                        fields.size = +this.formFields.specification.length * +this.formFields.specification.height;
                        break;
                    case 'grasser':
                        fields.size = +this.formFields.specification.length * +this.formFields.specification.width;
                        break;
                    case 'die':
                        fields.size = +this.formFields.specification.length * +this.formFields.specification.height;
                        break;
                }

                fields.frontTotalPrice = parseFloat((+this.formFields.engrave.engrave_front_square * +this.specificationCalculatedFields.squareFt).toFixed(2));
                fields.backTotalPrice = parseFloat((+this.formFields.engrave.engrave_back_square * +this.specificationCalculatedFields.squareFt).toFixed(2));
                return fields;
            },
            freightCalculatedFields() {
                let fields = {freightCost: 0, tariffAmount: 0};
                fields.freightCost = parseFloat(((+this.specificationCalculatedFields.weightLB / 100) * +this.freight.freight_cost_per_100_lb).toFixed(2));
                fields.tariffAmount = parseFloat((+this.costCalculationFields.cost * (+this.freight.tariff_percent / 100)).toFixed(2));
                return fields;
            },
            installationCalculatedFields() {
                let fields = {installation_amount: 0, square_inch_installation: 0};
                let installationMinPrice = +this.installation.product_min_install_price;
                let installationAmount = (+this.installation.installation_price * +this.specificationCalculatedFields.squareInch).toFixed(2)
                fields.installation_amount = parseFloat(installationAmount > installationMinPrice ? installationAmount : installationMinPrice);
                fields.square_inch_installation = +this.specificationCalculatedFields.squareInch;
                return fields;
            },
            costCalculationFields() {
                let fields = {
                    cost: 0,
                    total_cost_with_freight: 0,
                    selling_price: 0,
                    selling_price_with_installation: 0
                };
                fields.cost = parseFloat((+this.specificationCalculatedFields.squareFtCost + +this.engraveCalculatedFields.frontTotalPrice + +this.engraveCalculatedFields.backTotalPrice + +this.formFields.engrave.engrave_premium_cost + +this.polishCalculatedFields.price).toFixed(2));
                fields.total_cost_with_freight = parseFloat((+fields.cost + +this.freight.freight_cost + +this.formFields.freight.freight_amount + +this.freight.tariff_amount).toFixed(2));
                fields.selling_price = parseFloat((+fields.total_cost_with_freight * +this.formFields.selling_formula).toFixed(2));
                fields.selling_price_with_installation = parseFloat((+this.formFields.override_selling_price + +this.installationCalculatedFields.installation_amount).toFixed(2));
                return fields;
            },
            sellingPrice: {
                get() {
                    // let price = this.formFields.override_selling_price;
                    this.formFields.override_selling_price = +this.formFields.override_selling_price > +this.formFields.selling_price ? this.formFields.override_selling_price : this.formFields.selling_price;
                    return parseFloat(this.formFields.override_selling_price);
                },
                set(value) {
                    this.formFields.override_selling_price = +value > +this.formFields.selling_price ? value : this.formFields.selling_price;
                }
            },
            imageFile() {
                let image = {id: 0, src: null, filename: null};
                if (this.formFields.image && this.formFields.image[0]) {
                    image.id = this.formFields.image[0].id;
                    image.src = this.storagePath + this.formFields.image[0].path;
                    image.filename = this.formFields.image[0].path;
                }
                return image;
            },
            uploadDocuments() {

                if (this.formFields.uploadDocuments == undefined || Object.keys(this.formFields.uploadDocuments).length == 0) {
                    this.formFields.uploadDocuments = {image: null, files: []};
                }
                return this.formFields.uploadDocuments;
            },
            toggleComponentFields() {
                this.toggleFields.polish = this.polish.id ? 1 : this.toggleFields.polish;
                this.toggleFields.engrave = this.engrave.id ? 1 : this.toggleFields.engrave;
                this.toggleFields.installation = this.installation.id ? 1 : this.toggleFields.installation;
                this.toggleFields.freight = this.freight.id ? 1 : this.toggleFields.freight;
                return this.toggleFields;
            },
            colors() {
                let options = [];
                for (let opt of this.$store.state.monumentColor.recordList) {
                    let obj = {value: opt.id, text: opt.color_title, options: opt};
                    options.push(obj);
                }
                if (this.searchColor != '') {
                    options = options.filter(obj => obj.text != null && obj.text.toUpperCase().indexOf(this.searchColor.toUpperCase()) > -1)
                }
                return options;
            },
            color() {
                let opt = "Select a color";

                if (this.$store.state.monumentColor.recordList.length > 0 && this.formFields.color_id != 0 && this.formFields.color_id != null) {
                    opt = this.$store.state.monumentColor.recordList.filter(obj => obj.id == this.formFields.color_id);
                    opt = opt.length > 0 ? opt[0].color_title : "Select a color";// Return object instead of array of object
                }
                return opt
            },
            types() {
                let options = [];
                for (let opt of this.$store.state.monumentType.recordList) {
                    let obj = {value: opt.id, text: opt.type_title, options: opt};
                    options.push(obj);
                }
                if (this.searchType != '') {
                    options = options.filter(obj => obj.text != null && obj.text.toUpperCase().indexOf(this.searchType.toUpperCase()) > -1)
                }
                return options;
            },
            type() {
                let opt = "Select a type";

                if (this.$store.state.monumentType.recordList.length > 0 && this.formFields.type_id != 0 && this.formFields.type_id != null) {
                    opt = this.$store.state.monumentType.recordList.filter(obj => obj.id == this.formFields.type_id);
                    opt = opt.length > 0 ? opt[0].type_title : "Select a type";// Return object instead of array of object
                }
                return opt
            },
            shapes() {
                let options = [];
                for (let opt of this.$store.state.monumentShape.recordList) {
                    let obj = {value: opt.id, text: opt.shape_title, options: opt};
                    options.push(obj);
                }
                if (this.searchShape != '') {
                    options = options.filter(obj => obj.text != null && obj.text.toUpperCase().indexOf(this.searchShape.toUpperCase()) > -1)
                }
                return options;
            },
            shape() {
                let opt = "Select a shape";

                if (this.$store.state.monumentShape.recordList.length > 0 && this.formFields.shape_id != 0 && this.formFields.shape_id != null) {
                    opt = this.$store.state.monumentShape.recordList.filter(obj => obj.id == this.formFields.shape_id);
                    opt = opt.length > 0 ? opt[0].shape_title : "Select a shape";// Return object instead of array of object
                }
                return opt
            },
            sides() {
                let options = [];
                for (let opt of this.$store.state.monumentSide.recordList) {

                    let obj = {value: opt.id, text: opt.side_title, options: opt};
                    options.push(obj);
                }
                if (this.searchSide != '') {
                    options = options.filter(obj => obj.text != null && obj.text.toUpperCase().indexOf(this.searchSide.toUpperCase()) > -1)
                }
                return options;
            },
            side() {
                let opt = "Select a side";

                if (this.$store.state.monumentSide.recordList.length > 0 && this.formFields.side_id != 0 && this.formFields.side_id != null) {
                    opt = this.$store.state.monumentSide.recordList.filter(obj => obj.id == this.formFields.side_id);
                    opt = opt.length > 0 ? opt[0].side_title : "Select a side";// Return object instead of array of object
                }
                return opt
            },
            countries() {
                let options = [];

                for (let opt of this.$store.state.country.recordList) {
                    let obj = {value: opt.id, text: opt.country_title, options: opt};
                    options.push(obj);
                }
                if (this.searchCountry != '') {
                    options = options.filter(obj => obj.text != null && obj.text.toUpperCase().indexOf(this.searchCountry.toUpperCase()) > -1)
                }
                return options;
            },
            country() {
                let opt = "Select a country";
                if (this.$store.state.country.recordList.length > 0 && this.formFields.freight.country_id != 0 && this.formFields.freight.country_id != null) {
                    opt = this.$store.state.country.recordList.filter(obj => obj.id == this.formFields.freight.country_id);
                    opt = opt.length > 0 ? opt[0].country_title : opt;// Return object instead of array of object
                }
                return opt
            },
            engraveType() {
                let type = ''
                if (this.engrave.engrave_type == 'slants' || this.engrave.engrave_type == 'die')
                    type = 'Length * Height'
                else if (this.engrave.engrave_type == 'base' || this.engrave.engrave_type == 'grasser')
                    type = 'Length * Width'

                return type;
            }
        },
        mounted() {
            this.formFields.id = this.$props.id ? this.$props.id : 0;
            if(!this.$store.getters.isPermitted({resource:'Products',action:'create'}) && !this.$store.getters.isPermitted({resource:'Products',action:'update'}))
                this.$props.hideInModal = true;
            if(this.formFields.id > 0 && !this.$store.getters.isPermitted({resource:'Products',action:'update'}))
                this.hideinAuth = true;
            this.getMonument(this.formFields.id);
            this.getColumns();
            this.getRecords();
        },
        methods: {
            /** CRUD */
            getMonument: function (id) {

                if (id) {
                    let record = Object.values(this.$store.state[this.axiosParams.module].recordList).find(obj => obj.id == id);
                    if (record != undefined) {
                        this.formFields = {...record};
                        this.setCurrentRecord();
                    } else {
                        this.axiosParams.id = id;
                        fetchRecord(this.axiosParams, (response) => {
                            this.formFields = response.data;
                        })
                    }
                }

                // Get monument Info List
                if (this.$store.state.monument.monumentInfo.length == 0) {
                    this.$store.dispatch('getMonumentInfo');
                }
            },
            storeMonument: function () {
                this.saveDisabled = true; //Disabling save button
                let data = this.formFields;
                let formData = new FormData();
                formData.append('image_file', this.uploadDocuments.image);
                formData.append('data', JSON.stringify(data));

                if (this.uploadDocuments.files.length > 0) {
                    for (let file of data.uploadDocuments.files) {
                        formData.append('doc_files[]', file);
                    }
                }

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
                                if (this.$store.state[this.axiosParams.module].recordList.length == 0)
                                    this.clearForm();
                                //after deletion of product get update quote and order products
                                this.$store.dispatch('getModuleInfo', {module:'order'});
                                this.$store.dispatch('getModuleInfo', {module:'quote'});
                                this.$store.dispatch('getModuleInfo', {module:'composite'});
                                if (this.$store.state[this.axiosParams.module].recordList.length != 0)
                                    this.formFields = this.$store.state[this.axiosParams.module].firstRecord;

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


            /** Pagination*/
            first: function () {
                if (Object.keys(this.$store.state[this.axiosParams.module].firstRecord).length > 0)
                    this.formFields = this.$store.state[this.axiosParams.module].firstRecord;
                else {
                    firstRecord(this.axiosParams, (response) => {
                        if (Object.keys(response.data).length > 0) {
                            this.formFields = response.data;
                        }
                    })
                }
            },
            last: function () {
                if (Object.keys(this.$store.state[this.axiosParams.module].lastRecord).length > 0)
                    this.formFields = this.$store.state[this.axiosParams.module].lastRecord;
                else {
                    lastRecord(this.axiosParams, (response) => {
                        if (Object.keys(response.data).length > 0) {
                            this.formFields = response.data;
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
                    }
                } else {
                    this.axiosParams.id = id;
                    nextRecord(this.axiosParams, (response) => {
                        if (Object.keys(response.data).length > 0) {
                            this.formFields = response.data;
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
                    }
                } else {
                    this.axiosParams.id = id;
                    previousRecord(this.axiosParams, (response) => {
                        if (Object.keys(response.data).length > 0) {
                            this.formFields = response.data;
                        }
                    })
                }
            },

            /** Select List */
            //general
            setDetail(obj, detail) {
                this.formFields[detail + '_id'] = obj.value;
                this.formFields[detail] = obj.text;
            },
            setCountry(obj) {
                Vue.set(this.formFields.freight, 'country_id', obj.value);
            },


            /** Save List */
            //general
            saveDetail: function (detail) {
                let data = {id: 0};
                let params = {};

                if (detail == 'color') {
                    data['color_title'] = this.searchColor;
                    params.module = 'monumentColor';
                } else if (detail == 'type') {
                    data['type_title'] = this.searchType;
                    params.module = 'monumentType';
                } else if (detail == 'shape') {
                    data['shape_title'] = this.searchShape;
                    params.module = 'monumentShape';
                } else if (detail == 'side') {
                    data['side_title'] = this.searchSide;
                    params.module = 'monumentSide';
                } else {
                    data['country_title'] = this.searchCountry;
                    params.module = 'country';
                }
                let formData = new FormData();

                formData.append('data', JSON.stringify(data));

                saveRecord(params, formData, (response) => {
                    if (response.data.errorInfo)
                        console.log(response.data.errorInfo[response.data.errorInfo.length - 1]);
                    else {
                        params.data = response.data;
                        this.$store.commit('appendOrUpdateInRecordList', params);
                    }
                })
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
            clearForm() {
                this.formFields = {
                    id: 0,
                    color_id: null,
                    type_id: null,
                    side_id: null,
                    shape_id: null,
                    color: {},
                    type: {},
                    side: {},
                    shape: {},
                    specification: null,
                    polish: null,
                    engrave: null,
                    installation: null,
                    freight: null,
                    selling_formula: 1,
                    uploadDocuments: {image: null, files: []},
                };
                this.searchColor = '';
                this.searchType = '';
                this.searchShape = '';
                this.searchSide = '';
                this.searchCountry = '';
                // Set all object keys to 0
                Object.keys(this.toggleFields).forEach(key => this.toggleFields[key] = 0)
            },
            customizeLabel(str) {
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
            setImageModalData(src, title) {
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
            toggleComponent(status, type) {
                if (status == 0 && this.formFields.id != 0) {
                    let data = new FormData();
                    data.append('id', this.formFields.id);
                    data.append('type', type);
                    removeMonumentComponent(data, (response) => {
                        console.log(response)
                    })
                }
            },
            previewImage: function(event) {
                let input = event.target;
                let  FileSize = input.files[0].size / 1024 / 1024; // in MiB
                if (FileSize > 2 ||input.files[0].type.indexOf("image") == -1) {
                    // alert('Invalid image type or file size exceeds 2 MB');
                    this.makeToast({title : 'Error', message : 'Invalid image type or file size exceeds 2 MB', variant : 'danger'});
                    this.$refs['inputFile'].reset();
                    return false;
                }
            },
            checkFile: function(event) {
                let input = event.target;
                console.log(input.files);
                for (let i = 0; i < input.files.length; i++) {
                    let FileSize = input.files[i].size / 1024 / 1024; // in MiB
                    console.log(input.files[i]);
                    if (FileSize > 2 ||(input.files[i].type != "application/vnd.ms-excel" && input.files[i].type != "text/plain" && input.files[i].type != "application/pdf" && input.files[i].type != "application/doc" && input.files[i].type != "application/vnd.openxmlformats-officedocument.wordprocessingml.document" && input.files[i].type != "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet")) {
                        // alert('Invalid file type or file size exceeds 2 MB');
                        this.makeToast({title : 'Error', message : 'Invalid file type or file size exceeds 2 MB', variant : 'danger'});
                        this.$refs['inputFile1'].reset();
                        return false;
                    }
                }
            },
        },

    }
</script>

<style scoped>

    .custom-margin {
        margin-top: -0.5rem;
        margin-left: -0.4rem;
        margin-bottom: -0.9rem;
    }

    .heading-of-row {
        padding-left: 1rem;
    }

    .general-information-row-1, .general-information-row-2, .specification-row-1, .specification-row-2, .polish-row, .engrave-row-1, .engrave-row-2,
    .installation-row, .installation-cost-row, .freight-row, .selling-price-row, .documents-row, .additional-details-row {
        display: flex;
        margin: 0.5rem 0;
        padding-left: 1rem;
    }

    .general-information-row-1 div, .general-information-row-2 div, .specification-row-1 div, .specification-row-2 div, .polish-row div, .engrave-row-1 div,
    .engrave-row-2 div, .installation-row div, .installation-cost-row div, .freight-row div, .selling-price-row div, .documents-row div, .additional-details-row div {
        display: flex;
    }

    .general-information-row-1 div label, .general-information-row-2 div label, .specification-row-1 div label, .specification-row-2 div label,
    .polish-row div label, .engrave-row-1 div label, .engrave-row-2 div label, .installation-row div label, .installation-cost-row div label, .freight-row div label,
    .selling-price-row div label, .documents-row div label {
        margin: auto 0.5rem;
        white-space: nowrap !important;
    }

    .additional-details-row div label {
        margin: auto 1rem;
        white-space: nowrap !important;
    }

    input, textarea, select {
        border: 1px solid #c4c4c4 !important;
        margin: auto;
        font-size: 0.75rem;
    }

    .input-xl {
        width: 20rem;
    }

    .input-lg {
        width: 12rem;
    }

    .input-md {
        width: 8rem;
    }

    .input-sm {
        width: 4rem;
    }

    .input-dropdown {
        width: 12rem;
    }

    .input-tariff {
        width: 5rem;
    }

    .product-image {
        width: 10rem;
        height: 8rem;
    }

    .description-width {
        min-width: 30rem;
    }

    .custom-add-btn {
        box-shadow: 1px 1px 4px rgba(0, 0, 0, 0.25);
        border-radius: 5px;
        height: 26px;
        font-size: 12px;
        letter-spacing: 0.02em;
    }

    .specification-length-in-input {
        margin-left: 2px;
    }

    .border {
        border: 1px solid #c4c4c4 !important;
    }

    .custom-modal-margin {
        padding-top: 0.1rem;
        margin-right: -.9rem;
        padding-left: -0.2rem;
        padding-bottom: .1rem;
        background-color: #e9ecef;
    }

    .file-container > div {
        opacity: 0;
        transition: 1s;
    }

    .file-container:hover > div {
        opacity: 1;
    }
</style>
