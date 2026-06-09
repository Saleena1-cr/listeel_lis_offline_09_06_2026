<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Suppliertype */

$this->title = 'Create Suppliertype';
$this->params['breadcrumbs'][] = ['label' => 'Suppliertypes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="suppliertype-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
