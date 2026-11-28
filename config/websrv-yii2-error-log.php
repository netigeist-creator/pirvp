<?php
return [
    'components' => [
        'log' => [
            'targets' => [
                'websrvError' => [
                    'class' => 'yii\log\FileTarget',
                    'logFile' => '/workspace/error.log',
                    'levels' => ['error', 'warning'],
                    'exportInterval' => 1,
                ],
            ],
        ],
    ],
];
