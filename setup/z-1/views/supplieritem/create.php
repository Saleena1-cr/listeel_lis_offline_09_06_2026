<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Supplieritem */

$this->title = 'Create Supplieritem';
$this->params['breadcrumbs'][] = ['label' => 'Supplieritems', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="supplieritem-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
