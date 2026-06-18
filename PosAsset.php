<?php

declare(strict_types=1);

namespace app\assets;

use yii\web\AssetBundle;
use yii\web\YiiAsset;

class PosAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/pos.css',
    ];
    public $js = [
        'js/pos.js',
    ];
    public $depends = [
        YiiAsset::class,
        AdminAsset::class,
    ];
}
