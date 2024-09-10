<?php
namespace Concept24\SelectCategoryAttrVals\Http\Controllers;

use App\Modules\Catalog\Models\Product;
use App\Facades\ProductRepository;

class CategoryAttrValsController
{
    /**
     * Get categories with attributes and values
     */
    public function get_options()
    {
        //create options empty array
        $data = []; 

        //get options using product repository facades
        $data = ProductRepository::get_categories_with_attr_vals();
        
        //return options array
        return $data;

    }
}
