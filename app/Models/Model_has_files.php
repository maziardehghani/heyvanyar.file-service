<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Model_has_files extends Model
{
    use HasFactory;

    protected $table = 'model_has_files';

    const ID = 'id',
        FILE_ID = 'file_id',
        FILEABLE_ID = 'fileable_id',
        FILEABLE_TYPE = 'fileable_type';


    protected $fillable = [
        self::ID,
        self::FILE_ID,
        self::FILEABLE_ID,
        self::FILEABLE_TYPE
    ];

    public function file():BelongsTo
    {
        return $this->belongsTo(File::class,self::FILE_ID);
    }
}
