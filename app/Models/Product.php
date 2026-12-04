<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model{

    protected $table = 'products';
    protected $fillable = ['code', 'name', 'description', 'stock', '_category', '_status', '_unit', '_provider', 'pieces', 'dimensions', 'weight', 'cost', 'large', 'label'];
    /* public $timestamps = false; */

    /*****************
     * Relationships *
     *****************/
    public function prices(){
        return $this->belongsToMany('App\PriceList', 'product_prices', '_product', '_type')
                    ->withPivot(['price']);
    }
}
