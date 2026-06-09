<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\UserBranch;
/* @var $this yii\web\View */
/* @var $model app\models\BranchCashTransfer */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Branch Cash Transfers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$user_branch= UserBranch::find()->where(['user_id' =>Yii::$app->user->identity->id])->one();

?>
<div class="branch-cash-transfer-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php 

        if($model->status == "REC")
        {
            echo Html::a('Go Back', ['index'], ['class' => 'btn btn-success']);
        }    
        else if($model->status == "TRF" && ($model->source_branch!= $user_branch->branch_id || Yii::$app->user->identity->username=="admin") ){
                 echo Html::a('Receive', ['receive', 'id' => $model->id], ['class' => 'btn btn-primary']);
				 echo "    ";
				 echo Html::a('Go Back', ['back'], ['class' => 'btn btn-success']);
				 echo "    ";
				 echo Html::a('Cancel', ['cancel', 'id' => $model->id], ['class' => 'btn btn-danger']);
        }
        else
        {
             echo Html::a('Go Back', ['index'], ['class' => 'btn btn-success']);
        }
        ?>
        
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            //'source_branch',
            //'target_branch',
            //'transfer_by',
            //'received_by',
            [
                'label'=>'Sourch branch',
                'value'=>$model->sourcebranch->branch_name,
            ],
            [
                'label'=>'Sourch branch',
                'value'=>$model->targetbranch->branch_name,
            ],
            [
                'label'=>'Depositer',
                'value'=>$model->depositer->username,

            ],
            [
                'label'=>'Receiver',
                'value'=>$model->receiver?$model->receiver->username:" ",
            ],
            
            'amount',
            'transfer_date',
            'received_date',
            'discription',
            'status',
        ],
    ]) ?>

</div>
