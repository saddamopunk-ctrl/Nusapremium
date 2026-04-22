<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['name', 'email', 'message', 'is_read'];

    public function getMaskedNameAttribute()
    {
        $parts = explode(' ', $this->name);
        $maskedParts = array_map(function($part) {
            $len = strlen($part);
            if ($len <= 2) return $part;
            return substr($part, 0, 1) . str_repeat('*', $len - 2) . substr($part, -1);
        }, $parts);
        return implode(' ', $maskedParts);
    }

    public function getMaskedEmailAttribute()
    {
        $parts = explode('@', $this->email);
        if (count($parts) < 2) return $this->email;
        $name = $parts[0];
        $domain = $parts[1];
        $len = strlen($name);
        if ($len <= 2) return $this->email;
        return substr($name, 0, 1) . str_repeat('*', $len - 2) . substr($name, -1) . '@' . $domain;
    }
}
