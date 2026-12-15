<?php

namespace Liberu\Cms\SiteFactoryApi\Tests;

use Illuminate\Foundation\Auth\User;
use Laravel\Sanctum\HasApiTokens;

class Tenant extends User
{
    use HasApiTokens;

    #[\Override]
    protected $table = 'teams';

    #[\Override]
    protected $guarded = [];

    #[\Override]
    public $timestamps = false;
}
