<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\purchase\models\PaymentOption */

$this->title = 'Create Payment Option';
$this->params['breadcrumbs'][] = ['label' => 'Payment Options', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="payment-option-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
