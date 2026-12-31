<?php

namespace App\Http\Utils;

use Illuminate\Http\Request;
use Ixudra\Curl\Facades\Curl;

// use Illuminate\Support\Facades\Http;

/**
 * Hitachi Content Platform Helper Class
 *
 * @method mixed putFile($pathLocal, $pathHcp, $filename, $contentType)
 * @method mixed get($filepath)
 */
class HCP
{
    public static function put(Request $request, $objectname, $destination, $filename)
    {
        $response = [
            'error' => true,
            'response' => "File is not found",
        ];
        if (!$request->hasFile($objectname)) {
            return $response;
        }

        $file = $request[$objectname];
        $path = $file->getPathName();
        $contentType = $file->getMimeType();
        $fullpath = "$destination/$filename";
        // dd($fullpath, config('bprd.hcp_authorization'));
        try {
            $putfile = Curl::to($fullpath)
                ->withHeaders([
                    'Authorization' => config('bprd.hcp_authorization'),
                    'Content-Type' => $contentType,
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withFile($file->getClientOriginalName(), $path, $contentType, $filename)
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

    public static function delete($fullpath)
    {
        try {
            $putfile = Curl::to($fullpath)
                ->withHeaders([
                    'Authorization' => config('bprd.hcp_authorization'),
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withOption('SSL_VERIFYHOST', false)
                ->delete();

            $response['response'] = "File failed to delete";
            if (in_array($putfile->status, [200, 201])) {
                $response = [
                    'error' => false,
                    'response' => "File succesfully deleted",
                ];
            }

            if ($putfile->status == 404) {
                $response['error'] = true;
                $response['response'] = "File not found on HCP Server";
            }
        } catch (\Exception $e) {
            $response['error'] = true;
            $response['response'] = $e->getMessage();
        }

        return $response;
    }

    public static function get($fullpath)
    {
        $response = [
            'error' => true,
            'status' => 500,
            'response' => "File not found",
        ];
        try {
            $getfile = Curl::to($fullpath)
                ->withHeaders([
                    'Authorization' => config('bprd.hcp_authorization'),
                    'Expect' => '',
                ])
                ->returnResponseObject()
                ->withOption('SSL_VERIFYHOST', false)
                ->get();

            $response = [
                'error' => false,
                'status' => $getfile->status,
                'response' => $getfile->content,
                'contentType' => $getfile->contentType,
            ];

            if ($getfile->status != 200) {
                $response = [
                    'error' => true,
                    'status' => $getfile->status,
                    'response' => $getfile->content,
                    'contentType' => $getfile->contentType,
                ];
            }
        } catch (\Exception $e) {
            $response = [
                'error' => true,
                'status' => 500,
                'response' => $e->getMessage(),
            ];
        }

        return (object) $response;
    }
}
