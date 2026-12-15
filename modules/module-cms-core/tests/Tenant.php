<?php

namespace Liberu\Cms\Core\Tests;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    #[\Override]
    protected $table = 'teams';

    #[\Override]
    protected $guarded = [];

    #[\Override]
    public $timestamps = false;
}
