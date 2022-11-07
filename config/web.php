<?php

$params = require(__DIR__ . '/params.php');

$config = [
	'timezone' => 'Asia/Kolkata',
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'components' => [
        'dumper' => [
            'class' => 'fadeevms\dump\dumpDB',
        ],
	    'authManager' => [
            'class' => 'yii\rbac\DbManager',
			//'defaultRoles' => ['user','admin'],
        ],
		'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'qOb2m7EsAk_aPWdtPcx3yn975Oqg-raE',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],

        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => false,
        ],

        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        /*'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            // send all mails to a file by default. You have to set
            // 'useFileTransport' to false and configure a transport
            // for the mailer to send real emails.
            'useFileTransport' => true,
        ],*/
		'mailer' => [
        'class' => 'yii\swiftmailer\Mailer',
        //'viewPath' => '@app/mail',
        'useFileTransport' => true,
        //'transport' => [
            //'class' => 'Swift_SmtpTransport',
            //'host' => 'your-host-domain e.g. smtp.gmail.com',
            //'username' => 'your-email-or-username',
            //'password' => 'your-password',
            //'port' => '587',
            //'encryption' => 'tls',
                       // ],
           ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => require(__DIR__ . '/db.php'),
		'db2' => require(__DIR__ . '/db2.php'),
        'db3' => require(__DIR__ . '/db3.php'),
   // ],

	'as access' => [
            'class' => 'mdm\admin\components\AccessControl',
			'allowActions' => [
			// add or remove allowed actions to this list
            // 'admin/*',
		      'admin',
			 // '@',
			    'site/index',
			    'site/login',
				'site/admin_login',
                'site/error',
				'site/signup',
				'site/logout',
         ]
    ],



	    ],
		'params' => $params,

	// restricting access to views to only authenticated users
        'as beforeRequest' => [
	    'class' => 'yii\filters\AccessControl',
	    'rules' => [
	        [
	            'actions' => ['login', 'admin_login', 'error','registration'],
	            'allow' => true,
	        ],
	        [

	            'allow' => true,
	            'roles' => ['@'],
	        ],
	      ],
	      'denyCallback' => function () {
		     return Yii::$app->response->redirect(['site/login']);
			},
	    ],



    'modules' => [

		     'gridview' =>  [
				'class' => '\kartik\grid\Module'
				// enter optional module parameters below - only if you need to
				// use your own export download action or custom translation
				// message source
				// 'downloadAction' => 'gridview/export/download',
				// 'i18n' => []
			  ],

			'expenditure' => [
					'class' => 'app\modules\expenditure\ExpenditureModule',
				],
			'rbac' => [
					'class' => 'dektrium\rbac\Module',
				],
			'recovery' => [
					'class' => 'app\modules\recovery\recoveryModule',
				],
				
			'stockadjust' => [
					'class' => 'app\modules\stockadjust\adjustModule',
			],
            'gii' => [
                'class' => 'yii\gii\Module',
                'allowedIPs' => ['*']
            ],


			/*'audit' => [
            'class' => 'bedezign\yii2\audit\Audit',
            // the layout that should be applied for views within this module
            'layout' => 'main',
            // Name of the component to use for database access
            'db' => 'db',
            // List of actions to track. '*' is allowed as the last character to use as wildcard
            'trackActions' => ['*'],
            // Actions to ignore. '*' is allowed as the last character to use as wildcard (eg 'debug/*')
            'ignoreActions' => ['audit/*', 'debug/*'],
            // Maximum age (in days) of the audit entries before they are truncated
            'maxAge' => 'debug',
            // IP address or list of IP addresses with access to the viewer, null for everyone (if the IP matches)
            'accessIps' => ['127.0.0.1', '192.168.0.177','192.168.0.171'],
            // Role or list of roles with access to the viewer, null for everyone (if the user matches)
            'accessRoles' => ['admin'],
            // User ID or list of user IDs with access to the viewer, null for everyone (if the role matches)
            'accessUsers' => [1, 2],
            // Compress extra data generated or just keep in text? For people who don't like binary data in the DB
            'compressData' => true,
            // The callback to use to convert a user id into an identifier (username, email, ...). Can also be html.
            'userIdentifierCallback' => ['app\models\User', 'userIdentifierCallback'],
            // If the value is a simple string, it is the identifier of an internal to activate (with default settings)
            // If the entry is a '<key>' => '<string>|<array>' it is a new panel. It can optionally override a core panel or add a new one.
            'panels' => [
                'audit/request',
                'audit/error',
                'audit/trail',
                'app/views' => [
                    'class' => 'app\panels\ViewsPanel',
                    // ...
                ],
            ],
            //'panelsMerge' => [
               // ... merge data (see below)
            //]
        ],*/

	/*
		'user' => [
        'class' => 'dektrium\user\Module',
        'enableUnconfirmedLogin' => false,
        'confirmWithin' => 21600,
        'cost' => 12,
        'admins' => ['admin']
        ],

	*/
	    'rbac' => [
        'class' => 'githubjeka\rbac\Module',
        'as access' => [ // if you need to set access
        'class' => 'yii\filters\AccessControl',
        'rules' => [
          [
              'allow' => true,
              'roles' => ['@'] // all auth users
          ],
        ]
       ]
      ],

	    'admin' => [
            'class' => 'mdm\admin\Module',
 			'layout' => 'left-menu', // default to null. other avaliable value 'right-menu' and 'top-menu'
			'controllerMap' => [
			'assignment' => [
			'class' => 'mdm\admin\controllers\AssignmentController',
			'userClassName' => 'app\models\User',
			'idField' => 'id'
					]
			],
			'menus' => [
				//'assignment' => [
				//'label' => 'Grand Access' // change label
							//	],
				//'route' => null, // disable menu
						],
				],


        'purchase' => [
            'class' => 'app\modules\purchase\PurchaseModule',
        ],
        'mistry' => [
            'class' => 'app\modules\mistry\MistryModule',
        ],
        'project' => [
            'class' => 'app\modules\project\ProjectModule',
        ],
        'sales' => [
            'class' => 'app\modules\sales\sales',
        ],
        'stock' => [
            'class' => 'app\modules\stock\StockModule',
        ],
        'scheme' => [
            'class' => 'app\modules\scheme\Scheme',
        ],
        'lottery' => [
            'class' => 'app\modules\lottery\Lottery',
        ],
		'stockManual' => [
            'class' => 'app\modules\stockManual\StockManualModule',
        ],
		'stockDelivery' => [
            'class' => 'app\modules\stockDelivery\StockDeliveryModule',
        ],
		'manualDelivery' => [
            'class' => 'app\modules\manualDelivery\ManualDeliveryModule',
        ],
		'setup' => [
            'class' => 'app\modules\setup\Setup',
        ],
        'reporting' => [
            'class' => 'app\modules\reporting\Module',
        ],
		'auth' => [
            'class' => 'app\modules\auth\AuthModule',
        ],
		 'adminauth' => [
            'class' => 'app\modules\adminauth\Module',
        ],
		'distribution' => [
            'class' => 'app\modules\distribution\DistributionModule',
        ],
		'openingStock' => [
            'class' => 'app\modules\openingStock\OpeningStockMoudule',
        ],
		'lowstock' => [
            'class' => 'app\modules\lowstock\LowstockModule',
        ],
		'deposit' => [
            'class' => 'app\modules\deposit\depositModule',
        ],
//app\modules\adminauth\models\Authassignment




   ],  //module
];    //config

/*if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
		'allowedIPs' => ['*'],
    ];
}*/

return $config;
