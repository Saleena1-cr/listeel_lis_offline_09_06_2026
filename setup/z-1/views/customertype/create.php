<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Customertype */

$this->title = 'Create Customertype';
$this->params['breadcrumbs'][] = ['label' => 'Customertypes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="customertype-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
