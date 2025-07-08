<?php

namespace App\Http\Resources\V2;

use App\Models\Product;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ShopWithProductCollection extends JsonResource
{

    public function toArray($request)
    {
        return [
                    'id' => $this->id,
                    'name' => $this->name,
                    'logo' => uploaded_asset($this->logo),
                    'rating' => $this->rating,
                    'products' => new ProductMinibyCategoryCollection(Product::where('user_id', $this->user_id)->where('published',1)->orderBy('num_of_sale','DESC')->paginate(15)),
        ];
    }
}
