<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MataKuliah extends Model
{
    use HasFactory;

    protected $table = 'mata_kuliah';

    // Kolom yang bisa diisi massal
    protected $fillable = ['kode', 'nama_mk', 'sks'];

    // Primary key berupa UUID
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * Event boot untuk generate UUID dan kode otomatis.
     */
    // app/Models/MataKuliah.php
protected static function boot()
{
    parent::boot();

    static::creating(function ($model) {
        // UUID untuk kolom id
        if (empty($model->{$model->getKeyName()})) {
            $model->{$model->getKeyName()} = (string) Str::uuid();
        }

        // Generate kode otomatis
        $last = MataKuliah::orderBy('kode', 'desc')->first();
        $nextNumber = $last ? ((int) substr($last->kode, 2)) + 1 : 1;
        $model->kode = 'MK' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    });
}


    /**
     * Helper method (opsional) untuk ambil semua data MK
     */
    public function getAllMK()
    {
        return $this->all();
    }
}
