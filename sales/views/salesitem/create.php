<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesitem */

$this->title = 'Create Salesitem';
$this->params['breadcrumbs'][] = ['label' => 'Salesitems', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesitem-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
