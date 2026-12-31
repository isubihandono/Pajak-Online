<?php

return [
	'pajakonlinefiles' => env('PAJAKONLINEFILES', dirname(base_path(), 1).'/pajakonlinefiles'),
	'bapenda_digital_url' => env('BAPENDA_DIGITAL_URL', 'https://bapenda.jakarta.go.id/pkb-ng-dev'),
	'bprd_url' => env('BPRD_URL', 'https://bprd.jakarta.go.id'),
	//'pajakonlinefiles' => env('PAJAKONLINEFILES', dirname(base_path(), 1).'/pajak-online-web'.'/pajakonlinefiles'),
	'site_url' => env('PAJAKONLINEURL', 'http://127.0.0.1:8000'),
	'hcp_upload' => env('HCP_UPLOAD', false),
	'hcp' => [
		'esppt' => [
			'api_url' => env('API_ESPPT_HCP_URL', 'https://esppt.pusdatin.objstore01.pajakdki.id/rest'),
			'api_username' => env('API_ESPPT_HCP_USERNAME', ''),
			'api_password' => env('API_ESPPT_HCP_PASSWORD', ''),
		],
		'pajakonline' => [
			'api_url' => env('API_PAJAKONLINE_HCP_URL', 'https://pajakonline.pusdatin.objstore01.pajakdki.id/rest'),
			'api_username' => env('API_PAJAKONLINE_HCP_USERNAME', 'pusdatin'),
			'api_password' => env('API_PAJAKONLINE_HCP_PASSWORD', ''),
			'api_path' => env('API_PAJAKONLINE_HCP_PATH', 'development/pajakonline'),
		],
        'jakrewards' => [
            'api_url' => env('API_JAKREWARDS_HCP_URL', 'https://jakrewardsdev.pusdatin.objstore01.pajakdki.id/rest'),
            'api_username' => env('API_JAKREWARDS_HCP_USERNAME', ''),
            'api_password' => env('API_JAKREWARDS_HCP_PASSWORD', ''),
            'api_path' => env('API_JAKREWARDS_HCP_PATH', 'development/fileresi'),
        ],
        'coretax' => [
			'api_url' => env('API_CORETAX_HCP_URL', 'https://coretaxdev.pusdatin.objstore01.pajakdki.id'),
			'api_username' => env('API_CORETAX_HCP_AUTH_USERNAME', ''),
			'api_password' => env('API_CORETAX_HCP_AUTH_PASSWORD', ''),
			'api_path' => env('API_CORETAX_HCP_PATH', ''),
			'api_auth' => env('API_CORETAX_HCP_AUTHORIZATION', ''),
		]
	],
	"kode_bayar_expiry_after" => 14, //in days
    "virtual_account_expiry_after" => 14, //in days
    "bayar" => [
        "qris" => [
            "limit" => 10000000,
            "adminfee" => 5000,
            "petunjukbayar" => [
                'Wajib Pajak melakukan scan dengan aplikasi uang elektronik.',
                'Maksimal pembayaran yang dapat dilakukan melalui QRIS paling Banyak Rp. 2.000.000,- (dua juta rupiah).',
                'Pembayaran melalui QRIS dapat dilakukan sebelum tanggal jatuh tempo.',
                'Setelah melewati jatuh tempo pembayaran dapat dilakukan melalui channel ATM/e-Banking/Teller.',
                'Status dan bukti pembayaran dapat dicetak melalui portal https://pajakonline.jakarta.go.id/esppt pada bagian informasi SPPT',
                'jika gagal maka hubungi operator dari aplikasi keuangan yang digunakan.',
                '*Pembayaran dikenakan biaya admin sebesar Rp. 5,000'
            ]
        ],
        "va" => [
            "adminfee" => 2000,
        ],
    ],
    'retribusi' => [
        'penetapan' => [
            'url' => env('API_RETRIBUSI_URL','https://retribusi-dev.jakarta.go.id'),
            'token' => env('API_CEK_RETRIBUSI_TOKEN'),
        ],
        'ssrd_skrd' => [
            'url' => env('API_RETRIBUSI_URL','https://retribusi-dev.jakarta.go.id'),
            'token' => env('API_RETRIBUSI_TOKEN', ''),
        ]
    ],
    "default_limit" => 10,
    'coretax' => [
        'url_jakrewards' => env('CORETAX_JAKREWARDS_URL', 'http://127.0.0.1:8001/api/jakrewards'),
        'token' => env('CORETAX_TOKEN', ''),
				'max_top_rank' => 10,
    ],
    "jakrewards_keywords_ocr" => env('JAKREWARDS_KEYWORDS_OCR', 'no,resi,receipt,rcpt,inv,invoice,order,bill,check,faktur,kwitansi,nota,ref'),
];
