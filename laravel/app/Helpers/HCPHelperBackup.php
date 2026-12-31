<?php

namespace App\Helpers;

use Exception;
use Ixudra\Curl\Facades\Curl;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
class HCPHelper {

    function __construct($config)
    {
        $this->_config = $config;
    }

    function getHCPFile($filename) {
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/$filename";

        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);

        // if (stripos(strtolower($filename), '.pdf') !== false) {
            // leave response as it is
        // } else {
        //    $response = $this->truncateResponse($response);
        // }

        return response($response)
                ->header('Cache-Control', 'no-cache private')
                ->header('Content-Description', 'File Transfer')
                ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
                ->header('Content-disposition','attachment; filename="'.$filename.'"')
                ->header('Content-Transfer-Encoding', 'binary');
    }

    function getHCPFileUrl($URL, $filename) {
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);

        return base64_encode($response);
    }


    function uploadHCPFile($dokumen, $filename) {
        $response = [
            'error' => true,
            'response' => "File is not found",
            'code' => 500
        ];

        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $dokumen->getMimeType();

        try {
            $putfile = Curl::to($URL)
                ->withHeaders([
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withData(file_get_contents($dokumen->getPathName()))
                ->withOption('SSL_VERIFYHOST', false)
                ->put();

                $response['response'] = "File failed to upload";
                $response['code'] = $putfile->status;
                if (in_array($putfile->status, [200, 201])) {
                    $response = [
                        'error' => false,
                        'response' => "File succesfully uploaded",
                        'code' => $putfile->status
                    ];
                }

        } catch (\Exception $e) {
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    function getHCPFileNew($filename, $nik_npwp_kehakiman, $jenis_pajak_id) {

        // $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/wp"."/$userid"."/$jenis_pajak_id"."/$filename";
        $URL = $this->_config['base_url'] . "/Data-Wajib-Pajak" ."/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id" ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);

        // if (stripos(strtolower($filename), '.pdf') !== false) {
            // leave response as it is
        // } else {
        //    $response = $this->truncateResponse($response);
        // }

        return response($response)
                ->header('Cache-Control', 'no-cache private')
                ->header('Content-Description', 'File Transfer')
                ->header('Content-Type', str_replace('Content-Type: ', '', $contentType))
                ->header('Content-disposition','attachment; filename="'.$filename.'"')
                ->header('Content-Transfer-Encoding', 'binary');
    }

    // function uploadHCPFileNew($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id) {
    //     $response = [
    //         'error' => true,
    //         'response' => "File is not found",
    //         'code' => 500
    //     ];

    //     // $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/wp"."/$userid"."/$jenis_pajak_id"."/$filename";
    //     $URL = $this->_config['base_url'] . "/Data-Wajib-Pajak" ."/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id" ."/$filename";
    //     $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
    //     $contentType = $dokumen->getMimeType();
    //     try {
    //         Log::info('ready to upload '.$URL);
    //         Log::info('content type '.$contentType);
    //         Log::info('get name');
    //         Log::info($dokumen->getPathName());

    //         $putfile = Curl::to($URL)
    //             ->withHeaders([
    //                 'Authorization' => $auth_key,
    //                 'Content-Type' => $contentType,
    //                 'Expect' => '',
    //             ])
    //             ->returnResponseObject()
    //             ->withData(file_get_contents($dokumen->getPathName()))
    //             ->withOption('SSL_VERIFYHOST', false)
    //             ->put();
    //             Log::error('HCP upload file error status');
    //             Log::error($putfile->status);

    //             $response['response'] = "File failed to upload";
    //             $response['code'] = $putfile->status;
    //             if (in_array($putfile->status, [200, 201])) {
    //                 $response = [
    //                     'error' => false,
    //                     'response' => "File succesfully uploaded",
    //                     'code' => $putfile->status
    //                 ];
    //             }

    //     } catch (\Exception $e) {
    //         $response['response'] = $e->getMessage();
    //     }

    //     return $response;
    // }

    function uploadHCPFileNew($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id) {
        $response = [
            'error' => true,
            'response' => "File is not found",
            'code' => 500
        ];
        $contentType = $dokumen->getMimeType();
        $message = null;
        $client = new Client();
        $URL = $this->_config['base_url'] . "/Data-Wajib-Pajak" ."/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id" ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);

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
            Log::channel("hcp")->info('ready to upload '.$URL);
            Log::channel("hcp")->info('content type '.$contentType);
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
                ];
                Log::channel("hcp")->info(json_encode($message), array('context' => 'HCP-putFile-success'));
            } else {
                $message = [
                    'error' => true,
                    'response' => $response->getBody()->getContents(),
                    'code' => $statusCode,
                ];
                Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-error'));
            }
        } catch (RequestException $e) {
            $message = [
                'error' => true,
                'response' => $e->getMessage(),
                'code' => 500,
            ];
            Log::channel("hcp")->error(json_encode($message), array('context' => 'HCP-putFile-Exception'));
        }

        return $message;
    }

    function deleteHCPFileNew($filename) {
        $response = [
            'error' => true,
            'response' => "File is not found",
            'code' => 500
        ];

        // $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/wp"."/$userid"."/$jenis_pajak_id"."/$filename";
        $URL = $this->_config['base_url'] . "$filename";
        try {
            $deletefile = Curl::to($URL)
                ->withHeaders([
                    'Authorization' => 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']),
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withOption('SSL_VERIFYHOST', false)
                ->delete();

                $response['response'] = "File failed to upload";
                $response['code'] = $deletefile->status;
                if (in_array($deletefile->status, [200, 201])) {
                    $response = [
                        'error' => false,
                        'response' => "File succesfully deleted",
                        'code' => $deletefile->status
                    ];
                }

        } catch (\Exception $e) {
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    function uploadFileNew($file, $folderPath, $filename = null) {
        $response = [
            'error' => true,
            'response' => "File failed to upload",
        ];
        if($filename == null) $filename = $file->getClientOriginalName();
            $URL = $this->_config['base_url'] . $folderPath . "/$filename";

        try {
            $putfile = Curl::to($URL)
                ->withHeaders([
                    'Authorization' => 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']),
                    'Content-Type' => $file->getMimeType(),
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withData(file_get_contents($file->getPathName()))
                ->withOption('SSL_VERIFYHOST', false)
                ->put();

                if (in_array($putfile->status, [200, 201])) {
                    $response = [
                        'code' => $putfile->status,
                        'error' => false,
                        'response' => "File succesfully uploaded",
                    ];
                }else{
                    $response['code'] = $putfile->status;
                    throw new Exception("gagal memproses dokumen ke HCP");
                }
        } catch (\Exception $e) {
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    function uploadFile($file, $folderPath, $filename = null) {
        $response = [
            'error' => true,
            'response' => "File failed to upload",
        ];
        if($filename == null) $filename = $file->getClientOriginalName();
        $URL = $this->_config['base_url'] . $folderPath . "/$filename";

        try {
            $putfile = Curl::to($URL)
                ->withHeaders([
                    'Authorization' => 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']),
                    'Content-Type' => $file->getMimeType(),
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withData($file)
                ->t
                ->withOption('SSL_VERIFYHOST', false)
                ->put();

                if (in_array($putfile->status, [200, 201])) {
                    $response = [
                        'code' => $putfile->status,
                        'error' => false,
                        'response' => "File succesfully uploaded",
                    ];
                }else{
                    $response['code'] = $putfile->status;
                    throw new Exception("gagal memproses dokumen ke HCP");
                }
        } catch (\Exception $e) {
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    function getBuffer($filepath) {
        $URL = $this->_config['base_url'] . "/$filepath";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        // curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key"));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);
        $explodedUrl = explode('/', $httpcode['url']);
        $filename = end($explodedUrl);

        return [
            'response' => $response,
            'type' => $httpcode['content_type'],
            'filename' => $filename,
            'Content-Disposition' => $this->getContentDisposition($filename)
        ];
    }

    function deleteHCPFile($filename) {
        $URL = $this->_config['base_url'] . "/$this->_config['path']" ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);
        // HTTP method
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);
    }


    private function getContenType($filename) {
        switch($filename) {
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

    private function getContentDisposition($filename) {
        $explodedName = explode('.', $filename);
        $ext = end($explodedName);
        $displayedDocument = ['jpg', 'jpeg', 'png', 'pdf'];

        return in_array($ext, $displayedDocument) ? 'inline' : 'download';
    }

    function uploadHCPSalinanEsppt($dokumen, $filename, $nopel) {
        $response = [
            'error' => true,
            'response' => "File is not found",
        ];
        $URL = "https://esppt.pusdatin.objstore01.pajakdki.id/rest/salinan_esppt/$filename";

        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        //$contentType = $dokumen->getMimeType();

        try {
            $putfile = Curl::to($URL)
                ->withHeaders([
                    'Authorization' => $auth_key,
                    'Content-Type' => 'application/pdf',
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withData($dokumen)
                ->withOption('SSL_VERIFYHOST', false)
                ->put();

                $response['response'] = "File failed to upload";
                if (in_array($putfile->status, [200, 201])) {
                    $response = [
                        'error' => false,
                        'response' => "File succesfully uploaded",
                    ];
                }

        } catch (\Exception $e) {
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    function uploadHCPFileNewSKP($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id) {

        $response = [
            'error' => true,
            'response' => "File is not found",
            'message' => $dokumen.'#'.$filename.'#'.$nik_npwp_kehakiman.'#'.$jenis_pajak_id,
        ];
        // return $response;

        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id" .'/' .preg_replace('/\s+|[,\/]/', '_',$filename);

        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $dokumen->getMimeType();
        // dd($URL);
        try {
            $putfile = Curl::to($URL)
                ->withHeaders([
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withData(file_get_contents($dokumen->getPathName()))
                ->withOption('SSL_VERIFYHOST', false)
                ->put();
                    // dd($putfile);
                $response['response'] = "File failed to upload";
                if (in_array($putfile->status, [200, 201])) {
                    $response = [
                        'code' => $putfile->status,
                        'error' => false,
                        'response' => "File succesfully uploaded",
                    ];
                }else{
                    $response['code'] = $putfile->status;
                    throw new Exception("Gagal proses HCP");

                }

        } catch (\Exception $e) {
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    function getHCPFileNewSKP($niknpwp_wp, $filelampiran) {

        // $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/wp"."/$userid"."/$jenis_pajak_id"."/$filename";
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/$niknpwp_wp"."/1" ."/$filelampiran";
        // dd($URL);
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filelampiran);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);

        // if (stripos(strtolower($filename), '.pdf') !== false) {
            // leave response as it is
        // } else {
        //    $response = $this->truncateResponse($response);
        // }

        return response($response)
                ->header('Cache-Control', 'no-cache private')
                ->header('Content-Description', 'File Transfer')
                ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
                ->header('Content-disposition','attachment; filename="'.$filelampiran.'"')
                ->header('Content-Transfer-Encoding', 'binary');
    }

    function deleteHCPFileSKP($nik_npwp_kehakiman, $filename) {
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/$nik_npwp_kehakiman"."/1" ."/$filename";
        // dd($URL);
        // $URL = $this->_config['base_url'] . "/$this->_config['path']" ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);
        // HTTP method
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);
    }



    function hcp_file_get($file_name) {
        $URL = $this->_config['base_url'] . "/$file_name";

        $auth_key = 'HCP ' . base64_encode(config('bprd.hcp.pajakonline.api_username')) . ":" . md5(config('bprd.hcp.pajakonline.api_password'));
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key"));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        curl_close($ch);

        // return $httpcode;

        $resp = [];

        if ($httpcode['http_code'] == 200) {
            $type = $httpcode['content_type'];
            $ext = explode('.', $httpcode['url']);
            $resp = array(
                'content_type' => $httpcode['content_type'],
                'extention' => end($ext),
                'is_image' => (strpos($httpcode['content_type'], 'image') !== false) ? true : false,
                'data' => "data:$type;base64,".base64_encode($response)
            );
        }
        return $resp;
    }

    function getHCPFileNewPPAT($filename, $nik_npwp_kehakiman, $jenis_pajak_id) {

        // $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/wp"."/$userid"."/$jenis_pajak_id"."/$filename";
        $URL = $this->_config['base_url'] . "/development/pajakonline" ."/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id" ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);

        // if (stripos(strtolower($filename), '.pdf') !== false) {
            // leave response as it is
        // } else {
        //    $response = $this->truncateResponse($response);
        // }

        return response($response)
                ->header('Cache-Control', 'no-cache private')
                ->header('Content-Description', 'File Transfer')
                ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
                ->header('Content-disposition','attachment; filename="'.$filename.'"')
                ->header('Content-Transfer-Encoding', 'binary');
    }

    function uploadHCPFileNewPPAT($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id) {

        $response = [
            'error' => true,
            'response' => "File is not found",
        ];

        $URL = $this->_config['base_url'] . "/development/pajakonline" ."/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id" ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $dokumen->getMimeType();

        try {
            $putfile = Curl::to($URL)
                ->withHeaders([
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withData(file_get_contents($dokumen->getPathName()))
                ->withOption('SSL_VERIFYHOST', false)
                ->put();

                $response['response'] = "File failed to upload";
                if (in_array($putfile->status, [200, 201])) {
                    $response = [
                        'error' => false,
                        'response' => "File succesfully uploaded",
                    ];
                }

        } catch (\Exception $e) {
            $response['response'] = $e->getMessage();
        }

        return $response;
    }


    function uploadHCPFileGlobal($dokumen, $filename, $path, $jenis_pajak_id, $contents = null) {

        $response = [
            'error' => true,
            'response' => "File is not found",
            'message' => $dokumen.'#'.$filename.'#'.$jenis_pajak_id,
        ];
        // return $response;

        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/$path"."/$jenis_pajak_id" .'/' .preg_replace('/\s+|[,\/]/', '_',$filename);
        Log::info('upload to '.$URL);
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = empty($contents) ? $dokumen->getMimeType() : 'application/pdf';
        // dd($URL);

        try {
            $putfile = Curl::to($URL)
                ->withHeaders([
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withData(($contents == true) ? $dokumen : file_get_contents($dokumen->getPathName()))
                ->withOption('SSL_VERIFYHOST', false)
                ->put();

                // $response['response'] = "File failed to upload";
                // if (in_array($putfile->status, [200, 201])) {
                //     $response = [
                //         'error' => false,
                //         'response' => "File succesfully uploaded",
                //     ];

                    // dd($putfile);
                $response['response'] = "File failed to upload";
                if (in_array($putfile->status, [200, 201])) {
                    $response = [
                        'code' => $putfile->status,
                        'error' => false,
                        'response' => "File succesfully uploaded",
                    ];
                }else{
                    $response['code'] = $putfile->status;
                    throw new Exception("Gagal proses HCP");

                }

        } catch (\Exception $e) {
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    function getHCPFileGlobal($filename) {

        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);

        // if (stripos(strtolower($filename), '.pdf') !== false) {
            // leave response as it is
        // } else {
        //    $response = $this->truncateResponse($response);
        // }

        return response($response)
                ->header('Cache-Control', 'no-cache private')
                ->header('Content-Description', 'File Transfer')
                ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
                ->header('Content-disposition','attachment; filename="'.$filename.'"')
                ->header('Content-Transfer-Encoding', 'binary');
    }

    function deleteHCPFileGlobal($filename) {
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/$filename";
        // dd($URL);
        // $URL = $this->_config['base_url'] . "/$this->_config['path']" ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);
        // Log::error("HCP REMOVE DOC ".$deletefile->status);
        Log::info($URL);
        Log::info($this->_config['base_url']);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);
        // HTTP method
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);

        return $httpcode;
    }

    function showFile($filename, $filepath) //VIEW FILE DARI HCP
    {
        $URL = $this->_config['base_url'] . "/rest" ."$filepath";
        $auth_key = $this->_config['auth'];
        $contentType = $this->getContenType($filename);

        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => $URL,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'Authorization: '.$auth_key,
            'Content-Type: application/pdf'
        ),
        ));

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl);
        $httpcode['response'] = $response;
        if (curl_errno($curl)) {
            $error_msg = curl_error($curl);
        }

        curl_close($curl);
        if (isset($error_msg)) {
            return ['error' => $error_msg];
        } else{
            return response($response)
                    ->header('Cache-Control', 'no-cache private')
                    ->header('Content-Description', 'File Transfer')
                    ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
                    ->header('Content-disposition','attachment; filename="'.$filename.'"')
                    ->header('Content-Transfer-Encoding', 'binary');
        }
    }

     function putFile($file, $folderPath, $filename = null) {
        $response = [
            'error' => true,
            'response' => "File failed to upload",
        ];
        if($filename == null) $filename = $file->getClientOriginalName();
        $URL = $this->_config['base_url'] .'/rest'. $folderPath . "/$filename";

        try {
            $putfile = Curl::to($URL)
                ->withHeaders([
                    'Authorization' => 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']),
                    'Content-Type' => $file->getMimeType(),
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withData(file_get_contents($file->getPathName()))
                ->withOption('SSL_VERIFYHOST', false)
                ->put();

                if (in_array($putfile->status, [200, 201])) {
                    $response = [
                        'error' => false,
                        'response' => "File succesfully uploaded",
                    ];
                }
        } catch (\Exception $e) {
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    function deleteHCPFileBPHTB($nik_npwp_kehakiman, $filename) {
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/$nik_npwp_kehakiman"."/11" ."/$filename";
        // dd($URL);
        // $URL = $this->_config['base_url'] . "/$this->_config['path']" ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);
        // HTTP method
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);
    }

    function deleteFile($filepath) {
        $response = [
            'error' => true,
            'response' => "File failed to delete",
        ];
        $URL = $this->_config['base_url'] .'/rest'. $filepath;

        try {
            $deletefile = Curl::to($URL)
                ->withHeaders([
                    'Authorization' => 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']),
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withOption('SSL_VERIFYHOST', false)
                ->delete();
                Log::error($deletefile->status);
                if (in_array($deletefile->status, [200, 201])) {
                    $response = [
                        'error' => false,
                        'response' => "File succesfully deleted",
                    ];
                }
        } catch (\Exception $e) {
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    function deleteHCPFileSP2D($nik_npwp_kehakiman, $filename) {
        $URL = $this->_config['base_url'] . "/" . $this->_config['path'] ."/$nik_npwp_kehakiman"."/11" ."/$filename";
        // dd($URL);
        // $URL = $this->_config['base_url'] . "/$this->_config['path']" ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);
        // HTTP method
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);
    }

    function uploadHCPFileNewBPHTBV2($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id, $pajakonlinefiles, $nopd) {
        $response = [
            'error' => true,
            'response' => "File is not found",
        ];

        $URL = $this->_config['base_url'] . "/$pajakonlinefiles" . "/$nopd" . "/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id" ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $dokumen->getMimeType();

        try {
            $putfile = Curl::to($URL)
                ->withHeaders([
                    'Authorization' => $auth_key,
                    'Content-Type' => $contentType,
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withData(file_get_contents($dokumen->getPathName()))
                ->withOption('SSL_VERIFYHOST', false)
                ->put();

                $response['response'] = "File failed to upload";
                if (in_array($putfile->status, [200, 201])) {
                    $response = [
                        'error' => false,
                        'response' => "File succesfully uploaded",
                    ];
                }

        } catch (\Exception $e) {
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    function getHCPFileNewBPHTBV2($filename, $nik_npwp_kehakiman, $jenis_pajak_id, $pajakonlinefiles, $nopd) {
        $URL = $this->_config['base_url'] . "/$pajakonlinefiles" . "/$nopd" . "/$nik_npwp_kehakiman"."depepe"."/$jenis_pajak_id" ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);

        return response($response)
                ->header('Cache-Control', 'no-cache private')
                ->header('Content-Description', 'File Transfer')
                ->header('Content-Type', str_replace($contentType, 'Content-Type: ', ''))
                ->header('Content-disposition','attachment; filename="'.$filename.'"')
                ->header('Content-Transfer-Encoding', 'binary');
    }

    function deleteHCPFileBPHTBV2($pajakonlinefiles, $nopd, $nik_npwp_kehakiman, $filename) {
        $URL = $this->_config['base_url'] . "/" . $pajakonlinefiles . "/" . $nopd . "/$nik_npwp_kehakiman"."/11" ."/$filename";
        $auth_key = 'HCP ' . base64_encode($this->_config['username']) . ":" . md5($this->_config['password']);
        $contentType = $this->getContenType($filename);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: $auth_key", $contentType));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);
        // HTTP method
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch);
        $httpcode['response'] = $response;
        curl_close($ch);
    }
}
