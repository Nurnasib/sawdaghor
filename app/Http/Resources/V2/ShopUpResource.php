<?php

namespace App\Http\Resources\V2;

use App\Models\Product;
use Illuminate\Http\Resources\Json\JsonResource;

class ShopUpResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
                        'id' => $this->id,
                        'name' => $this->name,
                        'type' => "shop",
                        'logo' => uploaded_asset($this->logo),
                        // 'products' => new ProductMinibyCategoryCollection(Product::where('user_id', $this->user_id)->where('published',1)->orderBy('num_of_sale','DESC')->get()),
        ];
    }
}
