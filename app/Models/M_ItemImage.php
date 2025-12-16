<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_ItemImage extends Model
{
    protected $table = 'm__item_images';
    public $timestamps = false;

    protected $fillable = [
        'Item_Code',
        'Image_Name',
        'Serial_no',
        'CreatedDate',
        'UpdatedDate',
        'Createdby',
        'Updatedby',
    ];

    public function item()
    {
        return $this->belongsTo(M_Item::class, 'Item_Code');
    }
}
