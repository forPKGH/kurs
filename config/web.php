<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'language' => 'ru-RU',
    'container' => [
        'singletons' => [
            \yii\mail\MailerInterface::class => [
                'class' => \yii\symfonymailer\Mailer::class,
                // send all mails to a file by default.
                'useFileTransport' => true,
                'viewPath' => '@app/mail',
            ],
        ],
    ],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'aesh47hei,waw45,679%w%Ku$',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],
        'user' => [
            'identityClass' => \app\models\User::class,
            'enableSession' => false,
            'loginUrl' => null,
        ],
        'response' => [
            'class' => 'yii\web\Response',
            'on beforeSend' => function ($event) {
                $response = $event->sender;
                if ($response->data !== null && !$response->isSuccessful) {
                    $response->format = \yii\web\Response::FORMAT_JSON;
                    $statusCode = $response->statusCode;
                    $message = $response->data['message'] ?? 'Error';

                    if ($statusCode === 401) {
                        $message = 'Неверный пароль или профиль не подтвержден';
                    } elseif ($statusCode === 403) {
                        $message = 'Недостаточно прав для доступа';
                    } elseif ($statusCode === 404) {
                        $message = 'Ресурс не найден';
                    } elseif ($statusCode === 422) {
                        $message = 'Validation error';
                    }

                    $errorBody = [
                        'code' => $statusCode,
                        'message' => $message,
                    ];

                    if ($statusCode === 422 && isset($response->data['errors'])) {
                        $errorBody['errors'] = $response->data['errors'];
                    }

                    $response->data = ['error' => $errorBody];
                }
            }
        ],
        'mailer' => \yii\mail\MailerInterface::class,
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'OPTIONS <path:.*>' => 'v1/auth/options',
                'POST api/register' => 'v1/auth/register',
                'POST api/login' => 'v1/auth/login',
                'POST api/logout' => 'v1/auth/logout',
                'GET api/doctors' => 'v1/auth/doctors',
                'GET api/me' => 'v1/auth/me',

                'GET api/users' => 'v1/user/index',
                'PATCH api/users/<id:\d+>/approve' => 'v1/user/approve',
                'POST api/users/<id:\d+>/update' => 'v1/user/update',
                'DELETE api/users/<id:\d+>' => 'v1/user/delete',

                'GET api/categories' => 'v1/category/index',
                'POST api/categories' => 'v1/category/create',
                'PATCH api/categories/<id:\d+>' => 'v1/category/update',
                'DELETE api/categories/<id:\d+>' => 'v1/category/delete',

                'GET api/medicines' => 'v1/medicine/index',
                'GET api/medicines/<id:\d+>' => 'v1/medicine/view',
                'POST api/medicines' => 'v1/medicine/create',
                'POST api/medicines/<id:\d+>/update' => 'v1/medicine/update',
                'DELETE api/medicines/<id:\d+>' => 'v1/medicine/delete',

                'GET api/batches' => 'v1/batch/index',
                'POST api/batches' => 'v1/batch/create',
                'POST api/batches/<id:\d+>/write-off' => 'v1/batch/write-off',

                'POST api/operations/take' => 'v1/operation/take',
                'GET api/operations' => 'v1/operation/index',

                'GET api/boxes' => 'v1/box/index',
                'POST api/boxes' => 'v1/box/create',
                'PATCH api/boxes/<id:\d+>' => 'v1/box/update',
                'DELETE api/boxes/<id:\d+>' => 'v1/box/delete',
            ],
        ],
    ],
    'params' => $params,
    'modules' => [
        'v1' => [
            'class' => 'app\modules\api\v1\Module',
        ],
    ],
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => \yii\debug\Module::class,
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => \yii\gii\Module::class,
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
