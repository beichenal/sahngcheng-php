<?php
use think\facade\Env;
return [
    // 管理员相关
    'manager'=>[
        // token配置
        'token'=>[
            // 存储引擎 redis,file
            'store'=>'file'
        ]
    ],
    // 用户相关
    'user'=>[
        // token配置
        'token'=>[
            // 存储引擎 redis,file
            'store'=>'file'
        ]
    ],
    // 订单相关
    'order'=>[
        // 订单超时1800秒（半小时）后自动关闭
        'delay'=>1800,
        // 自动收货（7天）
        'received_delay'=>604800,
    ],
    // 物流相关
    'ship'=>[
    	'appkey'=>'',
    ],
    
    "oss"=>[
        "Bucket" => "",
        "http" => "",
        "ACCESS_KEY" => "",
        "SECRET_KEY" => ""
    ],
    
    // 支付相关
    'payment'=>[
        'alipay' => [
            'notify_url' => (Env::get('app.host', ''))."/api/payment/alipay/notify",

            'app_id'         => '',
            'ali_public_key' => "",
            'private_key'    => "",
	            'log'            => [
	                'file' => './payment/alipay.log',
	                'level' => 'debug',
	                'type' => 'single', // optional, 可选 daily.
	                'max_file' => 30, // optional, 当 type 为 daily 时有效，默认 30 天
	            ],
	            //'mode' => 'dev' // 进入沙箱模式 不需要的时候需要注释掉
        ],
    
        'wechat' => [
            'notify_url' => (Env::get('app.host', ''))."/api/payment/wxpay/notify",
            
            'app_id' => '', // 公众号 APPID
            'miniapp_id' => '', // 小程序 APPID
            
            'appid'      => '', // appid
            'mch_id'      => '', // 商户号
            'key'         => '', // API 密钥
            'cert_client' => __DIR__.'/payment/wechat2/apiclient_cert.pem',
            'cert_key'    => __DIR__.'/payment/wechat2/apiclient_key.pem',
            
            'log'         => [
                'file' => './payment/wechat_pay.log',
                'level' => 'debug', // 建议生产环境等级调整为 info，开发环境为 debug
		        'type' => 'single', // optional, 可选 daily.
		        'max_file' => 30, 
            ],
            'http' => [ // optional
                'timeout' => 5.0,
                'connect_timeout' => 5.0,
            ],
            //'mode' => 'dev',
        ],
    ],
    // 微信小程序相关
    'wx'=>[
        'appid'=>'',
        'secret'=>''
    ]
];