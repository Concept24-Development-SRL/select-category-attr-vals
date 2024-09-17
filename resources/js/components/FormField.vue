<template>
    <DefaultField :field="field" :errors="errors" :show-help-text="showHelpText">
        <template #field>
            <div class="row justify-content-center">
                <div class="col-12">

                    <div class="subcaracteristics-title">
                        1. {{ __('Alege o categorie') }}
                    </div>
                    <div class="subcaracteristics-dial mb-2">
                        <div class="form-group">
                            <el-select v-model="formFields.category" @change="() => changeCategory()" autocomplete style="width:100%;" size="small" clearable
                                filterable>
                                <el-option v-for="cat in categories" :key="cat.id" :label="cat.name" :value="cat.id">
                                </el-option>
                            </el-select>
                        </div>
                    </div>

                    <div class="subcaracteristics-title">
                        2. {{ __('Configureaza filtre') }}
                    </div>
                    <div class="caracteristics-dial">
                        <div class="mb-2 rounded p-2">
                            <div class="row" v-if="this.attributes != null">
                                <div class="col-12 col-lg-12 col-xl-12" v-for="(attr, index) in this.attributes"
                                    :key="index">

                                    <div class="form-group mb-3">
                                        <label :for="attr.field"
                                            class="inline-block font-bold cursor-pointer mr-2 animate-text-color select-none border-primary text-primary mb-1">{{
                                                attr.name
                                            }} </label>

                                        <div v-if="attr.type == 1">

                                            <el-select v-model="form_attr[attr.field]" @change="() => changeValue(attr.field)" filterable clearable multiple
                                                size="small" :id="attr.field" class="w-full">
                                                <el-option v-for="val in attr.values" :key="attr.field + '_' + val.value"
                                                    :label="val.title" :value="val.value" >
                                                </el-option>
                                            </el-select>
                                            <div v-show="index + 1 < attributes.length">
                                                <el-divider>{{ __('impreuna cu') }}</el-divider>
                                            </div>
                                        </div>


                                        <div class="spec_min_max" v-else-if="attr.type == 0 && attr.field_type !== 'text'">

                                            <el-input style="width:40%!important" @change="() => changeValue(attr.field + '[min]')" size="small" :id="attr.field"
                                                placeholder="Min." v-model="form_attr[attr.field + '[min]']" clearable>
                                                <template slot="prepend">min</template>
                                            </el-input>
                                            <i class="el-icon-minus"></i>
                                            <el-input style="width:40%!important" @change="() => changeValue(attr.field + '[max]')" size="small" placeholder="Max."
                                                v-model="form_attr[attr.field + '[max]']" clearable>
                                                <template slot="append">max</template>
                                            </el-input>
                                            <div v-show="index + 1 < attributes.length">
                                                <el-divider>{{ __('impreuna cu') }}</el-divider>
                                            </div>
                                        </div>

                                        <div v-else-if="attr.type == 0 && attr.field_type == 'text'">

                                            <el-select v-model="form_attr[attr.field]" @change="() => changeValue(attr.field)" filterable clearable multiple
                                                size="small" :id="attr.field" class="w-full">
                                                <el-option v-for="val in attr.values" size="small"
                                                    :key="attr.field + '_' + val.value" :label="val.title"
                                                    :value="val.value">
                                                </el-option>
                                            </el-select>
                                            <div v-show="index + 1 < attributes.length">
                                                <el-divider>{{ __('impreuna cu') }}</el-divider>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div v-else>
                                <span class="uppercase">{{ __('Alege o categorie') }}</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </template>
    </DefaultField>
</template>

<script>
import { FormField, HandlesValidationErrors } from 'laravel-nova'

export default {
    mixins: [FormField, HandlesValidationErrors],

    props: ['resourceName', 'resourceId', 'field'],

    data: function () {
        return {
            loading: false,
            processing: false,
            dialogImageUrl: '',
            dialogVisible: false,
            attributes: null,
            categories: {},
            form_attr: [],
            formFields: {
                category: null,
                attr: null,
            },
            formErrors: {},
            successStatus: false,
            successMessage: '',
            anim: null,
        }
    },

    created() {
        this.getCategoriesAttrValsOptions();
    },

    // updated: function () {
    //     this.value = JSON.stringify(this.formFields);
    // },

    methods: {
        changeValue(attribute){
            const newObj = { ...this.form_attr }
            this.formFields.attr = newObj;
            this.value = JSON.stringify(this.formFields);
        },
        changeCategory(){
            var form = this.formFields;

            //reset attributes
            this.formFields.attr = [];
            this.attributes = null;

            if (form.category == "")
                form.category = null;

            var formAttr = this.formFields.attr;
            var attr = this.categories[form.category];


            this.attributes = attr.attributes;

            var keys = Object.keys(formAttr);

            for (var i = 0; i < keys.length; i++) {
                delete formAttr[keys[i]];
            }

            (attr.attributes).forEach(function (item, index) {
                formAttr[item.field] = null;
            });

            this.value = JSON.stringify(this.formFields);
        },
        /*
        * Set the initial, internal value for the field.
        */
        setInitialValue() {

            this.value = this.field.value || '';

            if (this.value == '')
                return;

            var attr = JSON.parse(JSON.stringify(this.field.value.attr))



            this.value.attr = attr;
            this.formFields = this.value;
            this.form_attr = attr;
            this.value = JSON.stringify(this.formFields);

        },

        /**
        * Fill the given FormData object with the field's internal value.
        */
        fill(formData) {
            formData.append(this.field.attribute, this.value || '')
        },

        getCategoriesAttrValsOptions: function () {
            var self = this;

            Nova.request().get('/concept24/select-category-attr-vals/category-opt')
                .then(response => {
                    let data = response.data;
                    self.categories = data;

                })
                .catch(function (error) {
                    console.error('Category arr values - failed');
                })
                .then(function () {
                    if (self.field.value != null) {
                        self.setCategoryAttributes();
                    }
                });

        },
        setCategoryAttributes: function () {

            var form = this.formFields;
            var attr = this.categories[form.category];

            this.attributes = attr.attributes;
            this.form_attr = form.attr;

        },
    },
    watch: {
        'formFields.category': function () {


            // var form = this.formFields;
            // console.log(this.categories);
            // console.log('aici');
            // //reset attributes
            // // this.formFields.attr = [];
            // // this.attributes = null;
            // //
            // //
            // if (form.category == "")
            //     form.category = null;
            // //
            // //
            // //
            // var formAttr = form.attr;
            // var attr = this.categories[form.category];


            // this.attributes = attr.attributes;
            //
            // var keys = Object.keys(formAttr);
            //
            // for (var i = 0; i < keys.length; i++) {
            //     delete formAttr[keys[i]];
            // }
            //
            // (attr.attributes).forEach(function (item, index) {
            //     formAttr[item.field] = null;
            // });
            // this.value = JSON.stringify(this.formFields);
        },
//         'form_attr': function () {
// c
//             this.formFields.attr = this.form_attr
//             this.value = JSON.stringify(this.formFields);
//
//         },
    },
    computed: {
        fieldClasses() {
            return this.fullWidthContent ? 'w-full' : 'w-full'
        },
    }

}
</script>

<style>
.el-select-dropdown__item {

    font-size: 13px;
    font-weight: 100;
    font-family: OpenSans-Semibold, sans-serif;
}

.el-select-dropdown__item.selected {
    color: #bf2026 !important;
    font-weight: 700;
    font-size: 13px;
}

.heading-title {

    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
    border-top-left-radius: 5px;
    border-top-right-radius: 5px;

    font-size: 13px;
    color: #32375f;
    font-family: OpenSans-Semibold, sans-serif;
    padding: 10px;
    margin-top: 20px;
    text-transform: uppercase;
    width: 100% !important;
    display: block;
}

.caractersitics-title {

    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
    border-top-left-radius: 5px;
    border-top-right-radius: 5px;

    font-size: 13px;

    font-family: OpenSans-Semibold, sans-serif;
    padding: 10px;
    margin-top: 20px;
    text-transform: uppercase;
}

.caracteristics-dial {

    padding: 25px 10px;
    -webkit-border-bottom-right-radius: 5px;
    -webkit-border-bottom-left-radius: 5px;
    -moz-border-radius-bottomright: 5px;
    -moz-border-radius-bottomleft: 5px;
    border-bottom-right-radius: 5px;
    border-bottom-left-radius: 5px;
    border-top: none !important;
}

.subcaracteristics-title {

    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
    border-top-left-radius: 5px;
    border-top-right-radius: 5px;

    font-size: 13px;

    font-family: OpenSans-Semibold, sans-serif;
    padding: 10px;
    margin-top: 0px;
    text-transform: uppercase;
}

.subcaracteristics-dial {

    padding: 10px 10px 0px 10px;
    border-top: none !important;
}

.border-grey {
    /*border-color: #dee2e6 !important;*/

}


.autocomplete-list-item {
    font-size: .9em;
}

.autocomplete-list-item>a {

}

#map {
    width: 100%;
    min-height: 600px;
}

.pb-2 {
    padding-bottom: .5rem !important;
}

.spec_min_max .el-input,
.el-input-number {
    width: 49% !important;
}

.row:after {
    content: normal !important;
}
</style>
