<?php

namespace Modules\Inventory\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Inventory\Database\factories\ProductFactory;

class Product extends Model
{
    use HasFactory;
    // กำหนดชื่อ Table (เหมือน _name ใน Odoo)
    protected $table = 'inventory_products';

    // กำหนด fields ที่อนุญาตให้เขียนข้อมูลลงไปได้ (เหมือนการกำหนด fields ใน create/write)
    protected $fillable = [
        'name',
        'code',
        'description',
        'list_price',
        'qty_available',
        'active'
    ];

    /**
     * ตัวอย่าง Computed Field (เหมือน fields.Float(compute='_compute_total'))
     * ใน Laravel เรียกว่า Accessors
     */
    public function getPriceWithVatAttribute()
    {
        return $this->list_price * 1.07;
    }

    /**
     * ตัวอย่าง Domain/Filter (เหมือนการเขียน Domain ใน Odoo)
     * เรียกว่า Query Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
