<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\sales\models\OnlineSalesComplete */

$this->title = 'Create Online Sales Complete';
$this->params['breadcrumbs'][] = ['label' => 'Online Sales Completes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="online-sales-complete-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
