<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string      $name
 * @property string      $display_name
 * @property string|null $description
 * @property bool        $is_system
 */
class Role extends Model
{
    protected $fillable = ['name', 'display_name', 'description', 'is_system'];
    protected $casts = ['is_system' => 'boolean'];

    public function permissions() { return $this->belongsToMany(Permission::class, 'permission_role'); }
    public function users() { return $this->belongsToMany(User::class); }

    public function hasPermission(string $name): bool
    {
        return $this->permissions->contains('name', $name);
    }
}
