<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class PriceListVA extends Model{

    protected $connection = 'gviz';
    protected $table = 'price_list';
    protected $fillable = ['name', 'short_name'];
    public $timestamps = false;


    public function products(){
        return $this->belongsToMany('App\ProductVA', 'product_prices', '_type', '_product')
                    ->withPivot(['price']);
    }
}
