<?php

namespace App\Models\Admin\Settings;

use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    protected $connection = "mysql-settings";
    protected $table = 'footers';

    protected $fillable = [
        'upLabel',
        'phoneLabel',
        'supportLabel',
        'widgetLabel1',
        'widgetLabel2',
        'widgetLabel3',
        'socialLabel',
        'rssLabel',
        'aboutHeadLabel',
        'aboutBodyLabel',
        'copyright',

        'phone',
        'socialIcon1',
        'socialLink1',
        'socialIcon2',
        'socialLink2',
        'socialIcon3',
        'socialIcon4',
        'socialLink4',
        'socialIcon5',
        'socialLink5',
        'socialIcon6',
        'socialLink6',
    ];
}
