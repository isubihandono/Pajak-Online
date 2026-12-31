<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class APIController extends Controller {

    public function __construct()
    {
        $this->middleware('api.checktoken');
    }

    protected function response($data = [], $status = '200', $headers = [], $option = 0){
        return response()->json($data, $status, $headers, $option);
    }

    public function validate(Request $request, array $rules,array $messages = [], array $customAttributes = [])
    {
        $validator = $this->getValidationFactory()->make(
            $request->all(), $rules, $messages, $customAttributes
        );

        if ($validator->fails()){
            $listErrors = [];
            foreach ($validator->errors()->toArray() as $errors){
                if (count($errors)){
                    foreach ($errors as $err){
                        $listErrors[] = $err;
                    }
                }
            }

            throw new ValidationException($validator, response([
                'status' => false,
                'message' => $listErrors
            ], '422'));
        }
    }

    protected function _getUserId(){
        $user = auth('oauth')->user();
        $userid = 0;
        if ($user){
            $userid = $user->userid;
        }

        return $userid;
    }

}
