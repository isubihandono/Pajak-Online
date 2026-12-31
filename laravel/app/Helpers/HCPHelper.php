<?php

namespace App\Helpers;

use Exception;
// use Ixudra\Curl\Facades\Curl;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class HCPHelper
{

    function __construct($config)
    {
        $this->_config = $config;
    }


    public function getHCPFile($filename)
    {
        $ret_file = "";
        $client = new Client();
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to download ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->request('GET', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'timeout' => 30,
                ],
                'verify' => false,
            ]);

            $ret_file = $response->getBody()->getContents();
            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-getFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-Exception'));
        }

        return response($ret_file)
            ->header('Cache-Control', 'no-cache private')
            ->header('Content-Description', 'File Transfer')
            ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
            ->header('Content-disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Transfer-Encoding', 'binary');
    }


    function getHCPFileUrl($URL, $filename)
    {
        $ret_file = "";
        $client = new Client();
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to download ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->request('GET', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'timeout' => 30,
                ],
                'verify' => false,
            ]);

            $responseBody = $response->getBody()->getContents();
            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-getFile-success'));
                $ret_file =  base64_encode($responseBody);
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-Exception'));
        }

        return $ret_file;
    }


    function uploadHCPFile($dokumen, $filename)
    {
        $message = null;
        $client = new Client();
        $contentType = $dokumen->getMimeType();
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to upload ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->put($URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => ''
                ],
                'body' => file_get_contents($dokumen->getPathName()),
                'timeout' => 30,
                'verify' => false,
            ]);

            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-putFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-Exception'));
        }

        return $message;
    }


    function getHCPFileNew($filename, $nik_npwp_kehakiman, $jenis_pajak_id)
    {
        $ret_file = "";
        $client = new Client();
        $URL = $this->_config['base_url'] . "/Data-Wajib-Pajak" . "/$nik_npwp_kehakiman" . "depepe" . "/$jenis_pajak_id" . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to download ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->request('GET', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'timeout' => 30,
                ],
                'verify' => false,
            ]);

            $ret_file = $response->getBody()->getContents();
            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-getFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-Exception'));
        }

        return response($ret_file)
            ->header('Cache-Control', 'no-cache private')
            ->header('Content-Description', 'File Transfer')
            ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
            ->header('Content-disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Transfer-Encoding', 'binary');
    }



    function uploadHCPFileNew($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id)
    {
        $response = [
            'error' => true,
            'response' => "File is not found",
            'code' => 500
        ];
        $contentType = $dokumen->getMimeType();
        $message = null;
        $client = new Client();
        $URL = $this->_config['base_url'] . "/Data-Wajib-Pajak" . "/$nik_npwp_kehakiman" . "depepe" . "/$jenis_pajak_id" . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        // try {
        //     Log::channel("hcp")->info('ready to upload '.$URL);
        //     Log::channel("hcp")->info('content type '.$contentType);

        //     $response = Http::withoutVerifying()->withBody(
        //         file_get_contents($dokumen->getPathName()),
        //         $contentType
        //     )->withHeaders([
        //         'Authorization' => $auth_key,
        //         'Content-Type' => $contentType,
        //         'Expect' => ''
        //     ])->timeout(30)->put($URL);

        //     if ($response->successful()) {
        //         $message = array(
        //             'error' => false,
        //             'response' => $response,
        //             'code' => $response->status()
        //         );
        //         Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-putFile'));
        //     } else {
        //         $message = array(
        //             'error' => true,
        //             'response' => $response->status(),
        //         );
        //         Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile'));
        //     }
        // } catch (\Exception $e) {
        //     $message = array(
        //         'error' => true,
        //         'response' => $e->getMessage(),
        //     );
        //     Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-Exception'));
        // }

        try {
            Log::channel("hcp")->info('ready to upload ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->put($URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => ''
                ],
                'body' => file_get_contents($dokumen->getPathName()),
                'timeout' => 30,
                'verify' => false,
            ]);

            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-putFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-Exception'));
        }

        return $message;
    }



    function deleteHCPFileNew($filename)
    {
        $client = new Client();
        $URL = $this->_config['base_url'] . "$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to delete ' . $URL);
            $response = $client->request('DELETE', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Expect' => '',
                ],
                'verify' => false,
                'timeout' => 30,
            ]);

            if (in_array($response->getStatusCode(), [200, 201])) {
                $message = [
                    'error' => false,
                    'response' => "File successfully deleted",
                    'code' => $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-deleteFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => "File failed to delete",
                    'code' =>  $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-Exception'));
        }

        return $message;
    }


    function uploadFileNew($file, $folderPath, $filename = null)
    {
        $message = null;
        $client = new Client();
        $contentType = $file->getMimeType();
        if ($filename == null) $filename = $file->getClientOriginalName();
        $URL = $this->_config['base_url'] . $folderPath . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to upload ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->put($URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => ''
                ],
                'body' => file_get_contents($file->getPathName()),
                'timeout' => 30,
                'verify' => false,
            ]);

            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-putFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-Exception'));
        }

        return $message;
    }


    function uploadFile($file, $folderPath, $filename = null)
    {
        $message = null;
        $client = new Client();
        $contentType = $file->getMimeType();
        if ($filename == null) $filename = $file->getClientOriginalName();
        $URL = $this->_config['base_url'] . $folderPath . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to upload ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->put($URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => ''
                ],
                'body' => file_get_contents($file->getPathName()),
                'timeout' => 30,
                'verify' => false,
            ]);

            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-putFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-Exception'));
        }

        return $message;
    }



    function getBuffer($filepath)
    {
        $client = new Client();
        $URL = $this->_config['base_url'] . "/$filepath";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filepath);
        $explodedUrl = explode('/', $URL);
        $filename = end($explodedUrl);
        $start_time = microtime(true);

        $ret_response = [
            'response' => "",
            'type' => str_replace("Content-Type: ", "", $contentType),
            'filename' => $filename,
            'Content-Disposition' => $this->getContentDisposition($filename)
        ];

        try {
            Log::channel("hcp")->info('ready to download ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->request('GET', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'timeout' => 30,
                ],
                'verify' => false,
            ]);

            $responseBody = $response->getBody()->getContents();
            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-getFile-success'));
                $ret_response['response'] =  $responseBody;
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-Exception'));
        }

        return  $ret_response;
    }



    function deleteHCPFile($filename)
    {
        $client = new Client();
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to delete ' . $URL);
            $response = $client->request('DELETE', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Expect' => '',
                ],
                'verify' => false,
                'timeout' => 30,
            ]);
            if (in_array($response->getStatusCode(), [200, 201])) {
                $message = [
                    'error' => false,
                    'response' => "File successfully deleted",
                    'code' => $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-deleteFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => "File failed to delete",
                    'code' =>  $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-Exception'));
        }
    }



    private function getContenType($filename)
    {
        switch ($filename) {
            case stripos(strtolower($filename), '.jpg') !== false:
            case stripos(strtolower($filename), '.jpeg') !== false:
                return "Content-Type: image/jpeg";
            case stripos(strtolower($filename), '.png') !== false:
                return "Content-Type: image/png";
            case stripos(strtolower($filename), '.xls') !== false:
                return "Content-Type: application/vnd.ms-excel";
            case stripos(strtolower($filename), '.xlsx') !== false:
                return "Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet";
            case stripos(strtolower($filename), '.rar') !== false:
                return "Content-Type: application/vnd.rar";
            case stripos(strtolower($filename), '.zip') !== false:
                return "Content-Type: application/zip";
            default:
                return "Content-Type: application/pdf";
        }
    }

    private function getContentDisposition($filename)
    {
        $explodedName = explode('.', $filename);
        $ext = end($explodedName);
        $displayedDocument = ['jpg', 'jpeg', 'png', 'pdf'];

        return in_array($ext, $displayedDocument) ? 'inline' : 'download';
    }


    function uploadHCPSalinanEsppt($dokumen, $filename, $nopel)
    {
        $message = null;
        $client = new Client();

        $URL = "https://esppt.pusdatin.objstore01.pajakdki.id/rest/salinan_esppt/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to upload ' . $URL);
            Log::channel("hcp")->info('content type application/pdf');
            $response = $client->put($URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => 'application/pdf',
                    'Expect' => ''
                ],
                'body' => $dokumen,
                'timeout' => 30,
                'verify' => false,
            ]);

            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-putFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-Exception'));
        }

        return $message;
    }


    function uploadHCPFileNewSKP($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id)
    {
        $message = null;
        $client = new Client();
        $contentType = $dokumen->getMimeType();
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] . "/$nik_npwp_kehakiman" . "depepe" . "/$jenis_pajak_id" . '/' . preg_replace('/\s+|[,\/]/', '_', $filename);
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to upload ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->put($URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => ''
                ],
                'body' => file_get_contents($dokumen->getPathName()),
                'timeout' => 30,
                'verify' => false,
            ]);

            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-putFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-Exception'));
        }

        return $message;
    }



    function getHCPFileNewSKP($niknpwp_wp, $filelampiran)
    {
        $ret_file = "";
        $client = new Client();
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] . "/$niknpwp_wp" . "/1" . "/$filelampiran";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filelampiran);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to download ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->request('GET', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'timeout' => 30,
                ],
                'verify' => false,
            ]);

            $ret_file = $response->getBody()->getContents();
            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-getFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-Exception'));
        }

        return response($ret_file)
            ->header('Cache-Control', 'no-cache private')
            ->header('Content-Description', 'File Transfer')
            ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
            ->header('Content-disposition', 'attachment; filename="' . $filelampiran . '"')
            ->header('Content-Transfer-Encoding', 'binary');
    }



    function deleteHCPFileSKP($nik_npwp_kehakiman, $filename)
    {
        $client = new Client();
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] . "/$nik_npwp_kehakiman" . "/1" . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to delete ' . $URL);
            $response = $client->request('DELETE', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Expect' => '',
                ],
                'verify' => false,
                'timeout' => 30,
            ]);
            if (in_array($response->getStatusCode(), [200, 201])) {
                $message = [
                    'error' => false,
                    'response' => "File successfully deleted",
                    'code' => $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-deleteFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => "File failed to delete",
                    'code' =>  $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-Exception'));
        }
    }



    function hcp_file_get($file_name)
    {
        $client = new Client();
        $URL = $this->_config['base_url'] . "/$file_name";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($file_name);
        $resp = [];
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to download ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->request('GET', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'timeout' => 30,
                ],
                'verify' => false,
            ]);

            $responseBody = $response->getBody()->getContents();
            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() == 200) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];

                $typ = str_replace("Content-Type: ", "", $contentType);
                $ext = explode('.', $URL);
                $resp = array(
                    'content_type' => $typ,
                    'extention' => end($ext),
                    'is_image' => (strpos($contentType, 'image') !== false) ? true : false,
                    'data' => "data:$typ;base64," . base64_encode($responseBody)
                );
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-getFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-Exception'));
        }

        return  $resp;
    }




    function getHCPFileNewPPAT($filename, $nik_npwp_kehakiman, $jenis_pajak_id)
    {
        $ret_file = "";
        $client = new Client();
        $URL = $this->_config['base_url'] . "/development/pajakonline" . "/$nik_npwp_kehakiman" . "depepe" . "/$jenis_pajak_id" . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to download ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->request('GET', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'timeout' => 30,
                ],
                'verify' => false,
            ]);

            $ret_file = $response->getBody()->getContents();
            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-getFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-Exception'));
        }

        return response($ret_file)
            ->header('Cache-Control', 'no-cache private')
            ->header('Content-Description', 'File Transfer')
            ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
            ->header('Content-disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Transfer-Encoding', 'binary');
    }



    function uploadHCPFileNewPPAT($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id)
    {
        $message = null;
        $client = new Client();
        $contentType = $dokumen->getMimeType();
        $URL = $this->_config['base_url'] . "/development/pajakonline" . "/$nik_npwp_kehakiman" . "depepe" . "/$jenis_pajak_id" . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to upload ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->put($URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => ''
                ],
                'body' => file_get_contents($dokumen->getPathName()),
                'timeout' => 30,
                'verify' => false,
            ]);

            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-putFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-Exception'));
        }

        return $message;
    }



    function uploadHCPFileGlobal($dokumen, $filename, $path, $jenis_pajak_id, $contents = null)
    {
        $message = null;
        $client = new Client();
        $contentType = empty($contents) ? $dokumen->getMimeType() : 'application/pdf';
        $doc_content = ($contents == true) ? $dokumen : file_get_contents($dokumen->getPathName());
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] . "/$path" . "/$jenis_pajak_id" . '/' . preg_replace('/\s+|[,\/]/', '_', $filename);
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to upload ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->put($URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => ''
                ],
                'body' => $doc_content,
                'timeout' => 30,
                'verify' => false,
            ]);

            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-putFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-Exception'));
        }

        return $message;
    }



    function getHCPFileGlobal($filename)
    {
        $ret_file = "";
        $client = new Client();
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to download ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->request('GET', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'timeout' => 30,
                ],
                'verify' => false,
            ]);

            $ret_file = $response->getBody()->getContents();
            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-getFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-Exception'));
        }

        return response($ret_file)
            ->header('Cache-Control', 'no-cache private')
            ->header('Content-Description', 'File Transfer')
            ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
            ->header('Content-disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Transfer-Encoding', 'binary');
    }



    function deleteHCPFileGlobal($filename)
    {
        $client = new Client();
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to delete ' . $URL);
            $response = $client->request('DELETE', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Expect' => '',
                ],
                'verify' => false,
                'timeout' => 30,
            ]);
            $httpcode = [
                'url' => $URL,
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ];

            if (in_array($response->getStatusCode(), [200, 201])) {
                $message = [
                    'error' => false,
                    'response' => "File successfully deleted",
                    'code' => $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-deleteFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => "File failed to delete",
                    'code' =>  $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-error'));
            }
        } catch (RequestException $e) {
            $httpcode = [
                'url' => $URL,
                'http_code' => $e->getResponse() ? $e->getResponse()->getStatusCode() : 0,
                'response' => $e->getMessage(),
            ];
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-Exception'));
        }
        return $httpcode;
    }




    function showFile($filename, $filepath) //VIEW FILE DARI HCP
    {
        $ret_file = "";
        $client = new Client();
        $URL = $this->_config['base_url'] . "/rest" . "$filepath";
        $auth_key = $this->_config['auth'];
        $contentType = $this->getContenType($filename);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to download ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->request('GET', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'timeout' => 30,
                ],
                'verify' => false,
            ]);

            $ret_file = $response->getBody()->getContents();
            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-getFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-Exception'));
        }

        return response($ret_file)
            ->header('Cache-Control', 'no-cache private')
            ->header('Content-Description', 'File Transfer')
            ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
            ->header('Content-disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Transfer-Encoding', 'binary');
    }



    function putFile($file, $folderPath, $filename = null)
    {
        $message = null;
        $client = new Client();
        $contentType = $file->getMimeType();
        if ($filename == null) $filename = $file->getClientOriginalName();
        $URL = $this->_config['base_url'] . '/rest' . $folderPath . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to upload ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->put($URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => ''
                ],
                'body' => file_get_contents($file->getPathName()),
                'timeout' => 30,
                'verify' => false,
            ]);

            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-putFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-Exception'));
        }

        return $message;
    }



    function deleteHCPFileBPHTB($nik_npwp_kehakiman, $filename)
    {
        $client = new Client();
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] . "/$nik_npwp_kehakiman" . "/11" . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to delete ' . $URL);
            $response = $client->request('DELETE', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Expect' => '',
                ],
                'verify' => false,
                'timeout' => 30,
            ]);

            if (in_array($response->getStatusCode(), [200, 201])) {
                $message = [
                    'error' => false,
                    'response' => "File successfully deleted",
                    'code' => $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-deleteFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => "File failed to delete",
                    'code' =>  $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-Exception'));
        }
    }


    function deleteFile($filepath)
    {
        $client = new Client();
        $URL = $this->_config['base_url'] . '/rest' . $filepath;
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to delete ' . $URL);
            $response = $client->request('DELETE', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Expect' => '',
                ],
                'verify' => false,
                'timeout' => 30,
            ]);

            if (in_array($response->getStatusCode(), [200, 201])) {
                $message = [
                    'error' => false,
                    'response' => "File successfully deleted",
                    'code' => $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-deleteFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => "File failed to delete",
                    'code' =>  $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-Exception'));
        }
        return $message;
    }


    function deleteHCPFileSP2D($nik_npwp_kehakiman, $filename)
    {
        $client = new Client();
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] . "/$nik_npwp_kehakiman" . "/11" . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to delete ' . $URL);
            $response = $client->request('DELETE', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Expect' => '',
                ],
                'verify' => false,
                'timeout' => 30,
            ]);

            if (in_array($response->getStatusCode(), [200, 201])) {
                $message = [
                    'error' => false,
                    'response' => "File successfully deleted",
                    'code' => $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-deleteFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => "File failed to delete",
                    'code' =>  $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-Exception'));
        }
    }



    function uploadHCPFileNewBPHTBV2($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id, $pajakonlinefiles, $nopd)
    {
        $message = null;
        $client = new Client();
        $contentType = $dokumen->getMimeType();
        $URL = $this->_config['base_url'] . "/$pajakonlinefiles" . "/$nopd" . "/$nik_npwp_kehakiman" . "depepe" . "/$jenis_pajak_id" . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to upload ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->put($URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => ''
                ],
                'body' => file_get_contents($dokumen->getPathName()),
                'timeout' => 30,
                'verify' => false,
            ]);

            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-putFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-Exception'));
        }

        return $message;
    }



    function getHCPFileNewBPHTBV2($filename, $nik_npwp_kehakiman, $jenis_pajak_id, $pajakonlinefiles, $nopd)
    {
        $ret_file = "";
        $client = new Client();
        $URL = $this->_config['base_url'] . "/$pajakonlinefiles" . "/$nopd" . "/$nik_npwp_kehakiman" . "depepe" . "/$jenis_pajak_id" . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to download ' . $URL);
            Log::channel("hcp")->info('content type ' . $contentType);
            $response = $client->request('GET', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'timeout' => 30,
                ],
                'verify' => false,
            ]);

            $ret_file = $response->getBody()->getContents();
            $statusCode = $response->getStatusCode();

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                $message = [
                    'error' => false,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-getFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-getFile-Exception'));
        }

        return response($ret_file)
            ->header('Cache-Control', 'no-cache private')
            ->header('Content-Description', 'File Transfer')
            ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
            ->header('Content-disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Transfer-Encoding', 'binary');
    }



    function deleteHCPFileBPHTBV2($pajakonlinefiles, $nopd, $nik_npwp_kehakiman, $filename)
    {
        $client = new Client();
        $URL = $this->_config['base_url'] . "/" . $pajakonlinefiles . "/" . $nopd . "/$nik_npwp_kehakiman" . "/11" . "/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $start_time = microtime(true);

        try {
            Log::channel("hcp")->info('ready to delete ' . $URL);
            $response = $client->request('DELETE', $URL, [
                'headers' => [
                    'Authorization' => $auth_key,
                    'Expect' => '',
                ],
                'verify' => false,
                'timeout' => 30,
            ]);

            if (in_array($response->getStatusCode(), [200, 201])) {
                $message = [
                    'error' => false,
                    'response' => "File successfully deleted",
                    'code' => $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-deleteFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => "File failed to delete",
                    'code' =>  $response->getStatusCode(),
                    'exec_time' => microtime(true) - $start_time
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
                'exec_time' => microtime(true) - $start_time
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-deleteFile-Exception'));
        }
    }
}
