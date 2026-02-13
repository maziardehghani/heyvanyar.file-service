<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class File extends Model
{
    use HasFactory;

    protected $table = 'files';


    const ID = 'id',
        USER_ID='user_id',
        FILE = 'file',
        ORIGINAL_NAME = 'original_name',
        SIZE = 'size',
        TYPE = 'type',
        CREATED_AT = 'created_at',
        UPDATED_AT = 'updated_at';


    const IMAGE = 'image',
        VIDEO = 'video';

    public static array $types=[
        self::IMAGE,
        self::VIDEO
    ];

    protected $fillable = [
        self::ID,
        self::USER_ID,
        self::FILE,
        self::ORIGINAL_NAME,
        self::SIZE,
        self::TYPE,
        self::CREATED_AT,
        self::UPDATED_AT,
    ];

    public function contracts()
    {
        return $this->morphedByMany(Contract::class, 'fileable','model_has_files');
    }

    public function ads()
    {
        return $this->morphedByMany(Ads::class, 'fileable','model_has_files');
    }

    public function transport()
    {
        return $this->morphedByMany(Transport::class, 'fileable','model_has_files');

    }

    public function contract_problem()
    {
        return $this->morphedByMany(Contract_problem::class, 'fileable','model_has_files');

    }

    public function user():BelongsTo
    {
        return $this->belongsTo(User::class, self::USER_ID);
    }

}
