<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;

// use yii\bootstrap5\Html;
use yii\helpers\Html;

AppAsset::register($this);

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">

<head>

    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>

</head>

<body class="d-flex flex-column h-100">
    <?php $this->beginBody() ?>

    <header id="header">
        <div class="container-lg ">

            <div class="top-navbar">

            </div>
            <div class="main-navbar">
                <?= Html::img('@web/web/images/layout/logo.png', ['alt' => 'Relative Logo', 'class' => 'logo-img']) ?>
            </div>
            <div>
                <?= Html::a('error','site/about') ?>
            </div>
        </div>
    </header>

        


    <div class="content">
       
            <?= $content ?>
        
    </div>

  


    <?php $this->endBody() ?>

</body>

</html>
<?php $this->endPage() ?>