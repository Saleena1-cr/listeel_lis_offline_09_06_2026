<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Itemuom */

$this->title = 'Create Itemuom';
$this->params['breadcrumbs'][] = ['label' => 'Itemuoms', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="itemuom-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
