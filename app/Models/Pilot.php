<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Pilot extends Model
{
    /**
     * PILOT ATTRIBUTES
     * $this->attributes['id'] - int - contains the pilot primary key (id)
     * $this->attributes['name'] - string - contains the pilot name
     * $this->attributes['origin'] - string - contains the pilot origin
     * $this->attributes['nitro'] - int - contains the pilot nitro
     * $this->attributes['created_at'] - string - contains the timestamp of creation
     * $this->attributes['updated_at'] - string - contains the timestamp of updates
     */
    protected $fillable = ['name', 'origin', 'nitro'];

    public static function validate(Request $request): void
    {
        $request->validate([
            'name' => 'required|max:255',
            'origin' => 'required|max:255',
            'nitro' => 'required|integer',
        ]);
    }

    public function getId(): int
    {
        return $this->attributes['id'];
    }

    public function getName(): string
    {
        return $this->attributes['name'];
    }

    public function setName(string $name): void
    {
        $this->attributes['name'] = $name;
    }

    public function getOrigin(): string
    {
        return $this->attributes['origin'];
    }

    public function setOrigin(string $origin): void
    {
        $this->attributes['origin'] = $origin;
    }

    public function getNitro(): int
    {
        return $this->attributes['nitro'];
    }

    public function setNitro(int $nitro): void
    {
        $this->attributes['nitro'] = $nitro;
    }

    public function getCreatedAt(): string
    {
        return $this->attributes['created_at'];
    }

    public function getUpdatedAt(): string
    {
        return $this->attributes['updated_at'];
    }
}
