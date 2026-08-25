<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    // Added 'is_printable'
    protected $fillable = ['title', 'file_path', 'uploaded_by', 'is_printable'];

    protected $casts = [
        'is_printable' => 'boolean',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'document_group');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'document_user');
    }

    public function views()
    {
        return $this->hasMany(DocumentView::class)->latest('viewed_at');
    }
}
