<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_SKU extends Model
{
    protected $table = 'm__skus';
    protected $primaryKey = 'Item_AdminCode';

    public $timestamps = false;

    protected $fillable = [
        'Item_Code',
        'Size_Name',
        'Color_Name',
        'Size_Code',
        'Color_Code',
        'JanCode',
        'Quantity',
        'CreatedDate',
        'UpdatedDate',
        'Createdby',
        'Updatedby'
    ];
    public function item()
    {
        return $this->belongsTo(M_Item::class, 'Item_Code');
    }
}
