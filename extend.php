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

use Flarum\Extend;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__ . '/js/dist/forum.js'),

    (new Extend\Frontend('admin'))
        ->js(__DIR__ . '/js/dist/admin.js'),

    new Extend\Locales(__DIR__ . '/locale'),

    (new Extend\Routes('forum'))
        ->get('/auth/passport', 'auth.passport', Controllers\PassportController::class)
        ->remove('login')
        ->post('/login', 'login.disabled', Api\ApiRouteDisabledController::class)

        // Disable password reset
        ->remove('savePassword')
        ->post('/reset', 'savePassword.disabled', Controllers\RouteDisabledController::class)

        // Disable password reset token validation
        ->remove('resetPassword')
        ->get('/reset/{token}', 'resetPassword.disabled', Api\ApiRouteDisabledController::class),

    (new Extend\Settings())
        ->default('fof-passport.button_title', 'Login')->serializeToForum('fof-passport.button_titlee', 'fof-passport.loginTitle')
        ->default('fof-passport.button_icon', 'far fa-id-card')->serializeToForum('fof-passport.button_icon', 'fof-passport.loginIcon')
        ->default('v17development-third-party-login-only.forgotPasswordLink', 'http://example.com/forgot')->serializeToForum('forgotPasswordLink', 'v17development-third-party-login-only.forgotPasswordLink', null)
        ->default('v17development-third-party-login-only.replaceLoginWithFoFPassport', false)->serializeToForum('replaceLoginWithFoFPassport', 'v17development-third-party-login-only.replaceLoginWithFoFPassport', 'boolVal')
        ->default('v17development-third-party-login-only.changePasswordLink', 'http://example.com/account')->serializeToForum('changePasswordLink', 'v17development-third-party-login-only.changePasswordLink', null)
        ->default('v17development-third-party-login-only.allowChangeMail', false)->serializeToForum('allowChangeMail', 'v17development-third-party-login-only.allowChangeMail', 'boolVal')
        ->default('v17development-third-party-login-only.signUpWelcomeText', '')->serializeToForum('signUpWelcomeText', 'v17development-third-party-login-only.signUpWelcomeText', null)
];
