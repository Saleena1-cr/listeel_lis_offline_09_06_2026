<?php
use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;

/* @var $this \yii\web\View */
/* @var $content string */

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
	<style type="text/css">
	.style1 {
		font-size: small;
	}
	</style>
</head>
<body>

<?php $this->beginBody() ?>
    <div class="wrap">
        <?php
            NavBar::begin([
                'brandLabel' => 'My Company',
                'brandUrl' => Yii::$app->homeUrl,
                'options' => [
                    'class' => 'navbar-inverse navbar-fixed-top',
                ],
            ]);
            $navItems=[
                    ['label' => 'Home', 'url' => ['/site/index']],
    				['label' => 'About', 'url' => ['/site/about']],
      				['label' => 'Contact', 'url' => ['/site/contact']]
                       ];
  				if (Yii::$app->user->isGuest) {
   					 array_push($navItems,['label' => 'Sign In', 'url' => ['/user/security/login']],
                         ['label' => 'Sign Up', 'url' => ['/user/registration/register']]);
  			} else {
    				array_push($navItems,['label' => 'Logout (' . Yii::$app->user->identity->username . ')',
     		   'url' => ['/user/security/logout'],
       		   'linkOptions' => ['data-method' => 'post']]
            );
        }
            echo Nav::widget([
            'options' => ['class' => 'navbar-nav navbar-right'],
            'items' => $navItems,
             ]);
            NavBar::end();
        ?>

        <div class="style1">
            <?= Breadcrumbs::widget([
                'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
            ]) ?>
            <?= $content ?>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <p class="style1">&copy; My Company <?= date('Y') ?></p>
            <p class="style1"><?= Yii::powered() ?></p>
        </div>
    </footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
