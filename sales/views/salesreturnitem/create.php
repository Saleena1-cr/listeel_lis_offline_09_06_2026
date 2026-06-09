<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Salesreturnitem */

$this->title = 'Create Salesreturnitem';
$this->params['breadcrumbs'][] = ['label' => 'Salesreturnitems', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="salesreturnitem-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
