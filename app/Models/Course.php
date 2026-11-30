<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Course extends Model
{
        use HasFactory;
    // Asignación masiva permitida
    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'capacity',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    // Un determinado curso pertenece únicamente a una academia
    public function academy(): BelongsTo
    {
        return $this->belongsTo(Academy::class);
    }

    // Un curso puede pertenecer a muchos estudiantes
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class)
            ->withPivot('enrolled_at')
            ->withTimestamps();
    }
}