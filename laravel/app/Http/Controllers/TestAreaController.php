<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Ixudra\Curl\Facades\Curl;
use PDF;
use Excel;
use App\Imports\Testing;

class TestAreaController extends Controller
{
	public function esign_get_access_token()
	{
		$response = Curl::to('https://esign-dev.bssn.go.id/oauth/token?client_id=16314426&client_secret=39j1-sifb-del9-3cg6&grant_type=client_credentials')
        	->post();
        dd($response);
	}

	public function esign_send_sign_request($token)
	{
        $curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://esign-dev.bssn.go.id/api/v2/entity/sign/request?penandatangan=112233455667788&tampilan=visible&image=false&linkQR=http://siktln.kemensetneg.go.id/doc&halaman=pertama&yAxis=28.71&xAxis=43.63&width=550.78&height=130.88",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => "------WebKitFormBoundary7MA4YWxkTrZu0gW\r\nContent-Disposition: form-data; name=\"file\"; filename=\"D:\\Project\\Smartdata\\bprd\\documents\\invoice.pdf\"\r\nContent-Type: application/pdf\r\n\r\n\r\n------WebKitFormBoundary7MA4YWxkTrZu0gW--",
			CURLOPT_HTTPHEADER => array(
			"Authorization: Bearer ".$token,
			"cache-control: no-cache",
			"content-type: multipart/form-data; boundary=----WebKitFormBoundary7MA4YWxkTrZu0gW"
			),
			CURLOPT_SSL_VERIFYHOST => 0,
			CURLOPT_SSL_VERIFYPEER => 0,
		));

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
		  echo "cURL Error #:" . $err;
		} else {
		  echo $response;
		}
	}

	public function esign_sign_document($token, $id_signed)
	{
        $curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://esign-dev.bssn.go.id/api/v2/entity/sign/".$id_signed."?passphrase=123456&approved_info=ok",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => "",
			CURLOPT_HTTPHEADER => array(
				"Authorization: Bearer ".$token,
				"cache-control: no-cache"
			),
			CURLOPT_SSL_VERIFYHOST => 0,
			CURLOPT_SSL_VERIFYPEER => 0,
		));

		$response = curl_exec($curl);
		dd($response);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
		  echo "cURL Error #:" . $err;
		} else {
		  echo $response;
		}
	}

	public function esign_download_document($token, $id_signed)
	{
		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://esign-dev.bssn.go.id/api/v2/entity/sign/download/".$id_signed,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "GET",
			CURLOPT_POSTFIELDS => "",
			CURLOPT_HTTPHEADER => array(
				"Authorization: Bearer ".$token,
				"Postman-Token: 1acce49b-a29f-4176-b726-5f474aea92be",
				"cache-control: no-cache"
			),
		));

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
		  echo "cURL Error #:" . $err;
		} else {
		  echo $response;
		}
	}

	public function bukti_pembayaran() {
		$pdf = PDF::loadView('pdf.bukti_pembayaran');
		return $pdf->stream('bukti_pembayaran.pdf');
	}

	public function testingImport(Request $request)
	{
		// dd($request->file('dataLaporan'));
		$data=Excel::import(new Testing, $request->dataLaporan);
	}

	public function esign_api_baru_() {
        $curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_USERPWD => "bsre:securetransactions!!!",
			CURLOPT_URL => "https://esign.jakarta.go.id/api/sign/pdf?nik=316666&passphrase=inforda123&tampilan=visible&halaman=pertama&image=false&linkQR=http://siktln.kemensetneg.go.id/doc&xAxis=17&width=70&height=70&yAxis=30",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => "------WebKitFormBoundary7MA4YWxkTrZu0gW\r\nContent-Disposition: form-data; name=\"file\"; filename=\"D:\\tes.pdf\"\r\nContent-Type: application/pdf\r\n\r\n\r\n------WebKitFormBoundary7MA4YWxkTrZu0gW--",
			CURLOPT_HTTPHEADER => array(
				"cache-control: no-cache"
			),
			CURLOPT_SSL_VERIFYHOST => 0,
			CURLOPT_SSL_VERIFYPEER => 0,
		));

		$response = curl_exec($curl);
		// dd($response);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
		  echo "cURL Error #:" . $err;
		} else {
		  echo $response;
		}
	}

	public function esign_api_baru__() {
		$curl = curl_init();

		curl_setopt_array($curl, array(
			// CURLOPT_USERPWD => "bsre:securetransactions!!!",
			CURLOPT_PROXY => "10.15.3.20:80",
			CURLOPT_URL => "https://esign.jakarta.go.id/api/sign/pdf?nik=316666&passphrase=inforda123&tampilan=visible&halaman=pertama&image=false&linkQR=http://siktln.kemensetneg.go.id/doc&xAxis=17&width=70&height=70&yAxis=30",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => "------WebKitFormBoundary7MA4YWxkTrZu0gW\r\nContent-Disposition: form-data; name=\"file\"; filename=\"D:\\tes.pdf\"\r\nContent-Type: application/pdf\r\n\r\n\r\n------WebKitFormBoundary7MA4YWxkTrZu0gW--",
			CURLOPT_HTTPHEADER => array(
			"Accept: */*",
			"Authorization: Basic YnNyZTpzZWN1cmV0cmFuc2FjdGlvbnMhISE=",
			"Cache-Control: no-cache",
			"Connection: keep-alive",
			"Host: esign.jakarta.go.id",
			"Postman-Token: 060915d4-9592-470e-bde8-a886d83c75bd,510860da-dd8a-4ef4-802d-3e00709b0406",
			"User-Agent: PostmanRuntime/7.15.0",
			"accept-encoding: gzip, deflate",
			"cache-control: no-cache",
			"content-length: 86222",
			"content-type: multipart/form-data; boundary=----WebKitFormBoundary7MA4YWxkTrZu0gW",
			"cookie: JSESSIONID=j5cU0f3pgrqvl8-796_yFKiRuXap5kHD_khXKyiM.localhost; TS0145b740=011bde22cda791802f81db0d1a322065439eb16fe8e53bb901cfeaa2ecae52d17d0496859e02431a800458388fd989226707f2e93ffdd71a8ec54bc85a6b4d12e3510a70c5"
			),
		));

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
		  echo "cURL Error #:" . $err;
		} else {
		  echo $response;
		}
	}

	public function esign_api_baru()
	{
		$fields = array('file' => "");
	    $curl = curl_init();
	    // $file1 = "D:\Project\Smartdata\bprd\pajakonline/pajakonlinefiles/Data-Wajib-Pajak/3175011010780005depepe/buktibayar_POBPHTB110919724_.pdf";
	    $file1 = public_path('tes.pdf');
	    $filenames = array($file1);

        foreach ($filenames as $f){
            $files[$f] = file_get_contents($f);
        }

	    $url_data = http_build_query($fields);
	    $boundary = uniqid();
        $delimiter = '-------------' . $boundary;
        $post_data = $this->build_data_files($boundary, $fields, $files);

	    curl_setopt_array($curl, array(
			CURLOPT_USERPWD => "bsre:securetransactions!!!",
			CURLOPT_PROXY => "10.15.3.20:80",
			CURLOPT_URL => "https://esign.jakarta.go.id/api/sign/pdf?nik=316666&passphrase=inforda123&tampilan=visible&halaman=pertama&image=false&linkQR=http://siktln.kemensetneg.go.id/doc&xAxis=17&width=70&height=70&yAxis=30",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_SSL_VERIFYPEER => false,
			  CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => $post_data,
			CURLOPT_HTTPHEADER => array(
				// "Authorization:Basic YnNyZTpzZWN1cmV0cmFuc2FjdGlvbnMhISE=",
				"cache-control:no-cache",
				"Content-Type: multipart/form-data; boundary=" . $delimiter,
				"Content-Length: " . strlen($post_data)
			),
	    ));

	    $response = curl_exec($curl);
	    $err = curl_error($curl);
	    dd($curl);
	    curl_close($curl);

	    if ($err) {
	    	echo "cURL Error #:" . $err;
	    } else {
            $status = json_decode($response);
            if (isset($status->error)) {
	    		dd($status->error);
            } else {
	            header('Cache-Control: public'); 
	            header('Content-type: application/pdf');
	            header('Content-Disposition: attachment; filename="new.pdf"');
	            header('Content-Length: '.strlen($response));
	            echo $response;
            }
	    }
	}

    function build_data_files($boundary, $fields, $files){
        $data = '';
        $eol = "\r\n";

        $delimiter = '-------------' . $boundary;

        foreach ($files as $name => $content) {
            $data .= "--" . $delimiter . $eol
                . 'Content-Disposition: form-data; name="file"; filename="' . $name . '"' . $eol
                . 'Content-Type: application/pdf'.$eol
            ;

            $data .= $eol;
            $data .= $content . $eol;
        }
        $data .= "--" . $delimiter . "--".$eol;

        return $data;
    }
}
