<?php

/*
 * This file is part of fof/passport.
 *
 * Copyright (c) FriendsOfFlarum.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace FoF\Passport;

use Flarum\Api\Serializer\ForumSerializer;
use Flarum\Api\Resource;
use Flarum\Api\Schema;
use Flarum\Api\Settings;
use Flarum\Extend;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__ . '/js/dist/forum.js'),

    (new Extend\Frontend('admin'))
        ->js(__DIR__ . '/js/dist/admin.js'),

    new Extend\Locales(__DIR__ . '/locale'),

    (new Extend\Routes('forum'))
        ->get('/auth/passport', 'auth.passport', Controllers\PassportController::class),

    (new Extend\Settings())
        ->default('fof-passport.loginTitle', 'Login')->serializeToForum('fof-passport.loginTitle', 'fof-passport.loginTitle')
        ->default('fof-passport.loginIcon', 'far fa-id-card')->serializeToForum('fof-passport.loginIcon', 'fof-passport.loginIcon')

    //(new Extend\ApiSerializer(ForumSerializer::class))
    //    ->attributes(Extenders\ForumAttributes::class),
];
