<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\TruckType */

$this->title = 'Create Truck Type';
$this->params['breadcrumbs'][] = ['label' => 'Truck Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="truck-type-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
