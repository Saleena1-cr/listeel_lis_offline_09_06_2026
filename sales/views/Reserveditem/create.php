<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\Reserveditem */

$this->title = 'Create Reserveditem';
$this->params['breadcrumbs'][] = ['label' => 'Reserveditems', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="reserveditem-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
