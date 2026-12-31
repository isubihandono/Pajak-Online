@if (count($errors) > 0)
	<div class="alert bg-red alert-dismissible" role="alert">
	    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
		<strong>Terdapat kesalahan !</strong>
		<br><br>
		<ul>
			@foreach ($errors->all() as $error)
				@if( $error == "Kolom g-recaptcha-response harus diisi.")
				<li>Captcha harus di centang -- pastikan anda bukan robot.</li>
				@elseif( $error == "The nik must be 16 characters." || $error == "The nik pengunduh must be 16 characters.")
				<li>Nomer Induk Kependudukan (NIK) hanya terdiri dari 16 digit</li>
				@else
				<li>{{ $error }}</li>
				@endif
			@endforeach
		</ul>
	</div>
@endif