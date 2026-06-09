<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\mistry\models\MistryViewOrders */

$this->title = 'Create Mistry View Orders';
$this->params['breadcrumbs'][] = ['label' => 'Mistry View Orders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mistry-view-orders-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
