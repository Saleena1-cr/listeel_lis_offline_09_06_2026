<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\SalesClosingDenomination */

$this->title = 'Create Sales Closing Denomination';
$this->params['breadcrumbs'][] = ['label' => 'Sales Closing Denominations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sales-closing-denomination-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
