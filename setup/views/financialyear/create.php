<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Financialyear */

$this->title = 'Create Financialyear';
$this->params['breadcrumbs'][] = ['label' => 'Financialyears', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="financialyear-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
