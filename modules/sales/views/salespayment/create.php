<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salespayment */

$this->title = 'Create Salespayment';
$this->params['breadcrumbs'][] = ['label' => 'Salespayments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salespayment-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
