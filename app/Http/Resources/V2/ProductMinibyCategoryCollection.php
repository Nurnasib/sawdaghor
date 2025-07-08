<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ProductMinibyCategoryCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => $this->collection->map(function($data) {
                $precision = 2;
                $calculable_price = home_discounted_base_price($data, false);
                $calculable_price = number_format($calculable_price, $precision, '.', '');
                return [
                    'id' => $data->id,
                    'name' => $data->getTranslation('name'),
                    'description' => $data->getTranslation('description') ? $data->getTranslation('description') : '',
                    'thumbnail_image' => uploaded_asset($data->thumbnail_img),
                    'has_discount' => false,//home_base_price($data, false) != home_discounted_base_price($data, false), // remove it later
                    'discount'=>"",//"-".discount_in_percentage($data)."%", // remove it later
                    'stroked_price' => home_base_price($data),
                    'category' => [
                        "id"=> strval($data->category_id),
                        "name"=> $data->category->name ?? ""
                    ],
                    'main_price' => home_discounted_base_price($data),
                    'calculable_price' => floatval($calculable_price),
                    'currency_symbol' => currency_symbol(),
                    'unit' => $data->unit ?? "",
                    'weight' => intval($data->weight)?? "",
                    'new_weight' => $data->weight ?? "",
                    'rating' => 0, //(double) $data->rating, // remove it later
                    'sales' =>0, // (integer) $data->num_of_sale,// remove it later
                    'links' => [ // remove it later
                        'details' => route('products.show', $data->id),
                    ]
                ];
            })
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
            'status' => 200
        ];
    }
}
