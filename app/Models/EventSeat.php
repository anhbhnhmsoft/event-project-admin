<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Utils\Helper;

/**
 * Bảng event_seats không có cột deleted_at (xem migration init_database), nên không dùng SoftDeletes:
 * ghế được xoá hẳn và sinh lại theo khu vực; unique(event_area_id, seat_code) cũng không cho phép giữ bản ghi đã xoá.
 * Vé trỏ tới ghế (event_user_histories.event_seat_id) tự về null nhờ nullOnDelete.
 */
class EventSeat extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_area_id',
        'seat_code',
        'status',
        'user_id'
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Helper::getTimestampAsId();
            }
        });
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(EventArea::class, 'event_area_id');
    }

    public function eventUserHistories(): HasMany
    {
        return $this->hasMany(EventUserHistory::class, 'event_seat_id');
    }

    public function user () : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
