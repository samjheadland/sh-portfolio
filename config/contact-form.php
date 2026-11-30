<?php
/**
 * Contact Form plugin settings
 *
 * @see https://github.com/craftcms/contact-form
 */

use craft\helpers\App;

return [
    // Where submissions are sent. Set CONTACT_EMAIL in each environment's .env
    'toEmail' => App::env('CONTACT_EMAIL'),
];
