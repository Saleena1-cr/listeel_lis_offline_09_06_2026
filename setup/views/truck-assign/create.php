<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\TruckAssign */

$this->title = 'Create Truck Assign';
$this->params['breadcrumbs'][] = ['label' => 'Truck Assigns', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="truck-assign-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
