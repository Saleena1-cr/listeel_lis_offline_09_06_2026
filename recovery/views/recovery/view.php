 <?php

use yii\helpers\Html;
use yii\widgets\DetailView;
/* @var $this yii\web\View */
/* @var $model app\modules\recovery\models\Recovery */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Recoveries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="recovery-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Back', ['index'], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Print', ['print', 'id' => $model->id], ['class' => 'btn btn-info']) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'receipt_no',
            'customer.customer_name',
            'paymentOption.payment_option',
            'selected_sales_order',
            'remark:ntext',
        ],
    ]) ?>

</div>