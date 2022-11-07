<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\modules\mistry\models\Mistry;
use app\modules\lottery\models\MistryLotteryEnrollment;

$lottery_phase = MistryLotteryEnrollment::find()->select('max(phase) as phase')->asArray()->where(['mistry_lottery_id' => $model_lottery->id,'status' => 1])->one();

$subquery = MistryLotteryEnrollment::find()->asArray()->select('mistry_id')->where(['mistry_lottery_id' => $model_lottery->id,'status' => 1, 'win' => 0]);

$lottery_members = ArrayHelper::map(Mistry::find()->where(['status' => 1])->andWhere(['in', 'id', $subquery])->all(), 'id', 'name');
// var_dump($lottery_members); die;

$model->reward_amount = $model_lottery->amount;
?>

<div class="mistry-lottery-enrollment-form">
    <h3 class="text-danger">LOTTERY PHASE - <?= is_null($lottery_phase['phase']) ? 1 : $lottery_phase['phase'] + 1 ?></h3>
    <div class="row">
        <div class="col-md-3">
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'spin_member_count')->textInput() ?>

            <?= $form->field($model, 'reward_amount')->textInput() ?>

            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Submit' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
        <div class="col-md-9">
            <div class="row">
                <div class="panel panel-default" style="background-color:#a5d0b4;">
                  <div class="panel-body">
                        <?php foreach ($lottery_members as $id => $name) { ?>
                            <div class="col-md-3">
                                <div id="<?= $id ?>" class="text-center" style="background-color:white;border:1px solid #a5d0b4;margin: 0px;">
                                    <div class="text-dark" style="font-weight:bold;padding:5px;">
                                        <?= $name ?>
                                        </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                
            </div>

        </div>
    </div>
</div>   

<?php $this->registerJs(
<<<JS






JS
);