<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Item extends Model
{
    use HasFactory;

    protected $table = 'm__items';
    protected $primaryKey = 'Item_Code';

    // Disable default timestamps because we have custom ones
    public $timestamps = false;

    // Mass assignable fields
    protected $fillable = [
        'Item_Code',
        'Item_Name',
        'JanCD',
        'MakerName',
        'Memo',
        'ListPrice',
        'SalePrice',
        'CreatedDate',
        'UpdatedDate',
        'Createdby',
        'Updatedby',
    ];

    // Casts
    protected $casts = [
        'ListPrice' => 'decimal:4',
        'SalePrice' => 'decimal:4',
        'CreatedDate' => 'datetime',
        'UpdatedDate' => 'datetime',
    ];
    public function skus()
    {
        return $this->hasMany(M_SKU::class, 'Item_Code');
    }
    public function images()
    {
        return $this->hasMany(M_ItemImage::class, 'Item_Code')
            ->orderBy('Serial_no');
    }
}
