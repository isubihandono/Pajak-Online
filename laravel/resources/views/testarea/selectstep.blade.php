@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 col-white m-b-10">
        <h1 class="font-24">SELECT BOOTSTRAP ON STEP NAHA ERROR?</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>ADVANCED FORM EXAMPLE WITH VALIDATION</h2>
                <ul class="header-dropdown m-r--5">
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                            <i class="material-icons">more_vert</i>
                        </a>
                        <ul class="dropdown-menu pull-right">
                            <li><a href="javascript:void(0);">Action</a></li>
                            <li><a href="javascript:void(0);">Another action</a></li>
                            <li><a href="javascript:void(0);">Something else here</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
            <div class="body">
                <form id="wizard_with_validation" method="POST">
                    <h3>Account Information</h3>
                    <fieldset>
		                <div class="row clearfix">
		                    <div class="col-sm-6">
		                        <select class="form-control show-tick">
		                            <option value="">-- Please select --</option>
		                            <option value="10">10</option>
		                            <option value="20">20</option>
		                            <option value="30">30</option>
		                            <option value="40">40</option>
		                            <option value="50">50</option>
		                        </select>
		                    </div>
		                    <div class="col-sm-6">
		                        <select class="form-control" disabled>
		                            <option value="">Disabled</option>
		                            <option value="10">10</option>
		                            <option value="20">20</option>
		                            <option value="30">30</option>
		                            <option value="40">40</option>
		                            <option value="50">50</option>
		                        </select>
		                    </div>
		                </div>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="text" class="form-control" name="username" required>
                                <label class="form-label">Username*</label>
                            </div>
                        </div>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="password" class="form-control" name="password" id="password" required>
                                <label class="form-label">Password*</label>
                            </div>
                        </div>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="password" class="form-control" name="confirm" required>
                                <label class="form-label">Confirm Password*</label>
                            </div>
                        </div>
                    </fieldset>

                    <h3>Profile Information</h3>
                    <fieldset>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="text" name="name" class="form-control" required>
                                <label class="form-label">First Name*</label>
                            </div>
                        </div>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="text" name="surname" class="form-control" required>
                                <label class="form-label">Last Name*</label>
                            </div>
                        </div>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="email" name="email" class="form-control" required>
                                <label class="form-label">Email*</label>
                            </div>
                        </div>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <textarea name="address" cols="30" rows="3" class="form-control no-resize" required></textarea>
                                <label class="form-label">Address*</label>
                            </div>
                        </div>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input min="18" type="number" name="age" class="form-control" required>
                                <label class="form-label">Age*</label>
                            </div>
                            <div class="help-info">The warning step will show up if age is less than 18</div>
                        </div>
                    </fieldset>

                    <h3>Terms & Conditions - Finish</h3>
                    <fieldset>
                        <input id="acceptTerms-2" name="acceptTerms" type="checkbox" required>
                        <label for="acceptTerms-2">I agree with the Terms and Conditions.</label>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush

@push('script')
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- JQuery Steps Plugin Js -->
<script src="{{asset('template/adminbsb/')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{asset('template/adminbsb/')}}/plugins/jquery-steps/jquery.steps.js"></script>
<script src="{{asset('template/adminbsb/')}}/js/pages/forms/form-wizard.js"></script>
@endpush
