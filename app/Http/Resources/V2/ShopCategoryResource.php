<?php

namespace App\Http\Resources\V2;

use App\Models\Shop;
use Illuminate\Http\Resources\Json\JsonResource;

class ShopCategoryResource extends JsonResource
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
                    'type' => "group",
                    'logo' => uploaded_asset($this->image),
                    // 'details' =>  ShopWithProductCollection::collection($this->shops->where('branch_id', auth()->user()->userBranch->id)->whereIn('user_id', verified_sellers_id())),
        ];
    }
}
