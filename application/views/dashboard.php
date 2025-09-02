<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Selfie with pookkalam</title>

	<style type="text/css">

	::selection { background-color: #E13300; color: white; }
	::-moz-selection { background-color: #E13300; color: white; }

	body {
		background-color: #fff;
		margin: 40px;
		font: 13px/20px normal Helvetica, Arial, sans-serif;
		color: #4F5155;
	}

	a {
		color: #003399;
		background-color: transparent;
		font-weight: normal;
		text-decoration: none;
	}

	a:hover {
		color: #97310e;
	}

	h1 {
		color: #444;
		background-color: transparent;
		border-bottom: 1px solid #D0D0D0;
		font-size: 19px;
		font-weight: normal;
		margin: 0 0 14px 0;
		padding: 14px 15px 10px 15px;
	}

	code {
		font-family: Consolas, Monaco, Courier New, Courier, monospace;
		font-size: 12px;
		background-color: #f9f9f9;
		border: 1px solid #D0D0D0;
		color: #002166;
		display: block;
		margin: 14px 0 14px 0;
		padding: 12px 10px 12px 10px;
	}

	#body {
		margin: 0 15px 0 15px;
		min-height: 96px;
	}

	p {
		margin: 0 0 10px;
		padding:0;
	}

	p.footer {
		text-align: right;
		font-size: 11px;
		border-top: 1px solid #D0D0D0;
		line-height: 32px;
		padding: 0 10px 0 10px;
		margin: 20px 0 0 0;
	}

	#container {
		margin: 10px;
		border: 1px solid #D0D0D0;
		box-shadow: 0 0 8px #D0D0D0;
	}
	</style>
</head>
<body>

<div id="container">
	<h1>Selfie with pookkalam</h1>

	 <div id="body">
       <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

        <!-- Show current photo if exists -->
        <?php if ($photo): ?>
            <img src="<?= base_url('uploads/'.$photo->file_name) ?>" width="300" />
        <?php else: ?>
            <p>No photo uploaded yet.</p>
        <?php endif; ?>
		<br>
        <!-- File input -->
        <input type="file" id="fileInput" accept="image/*">
        <br>

        <!-- Cropping preview -->
        <div style="max-width:auto;">
            <img id="preview" style="max-width:100%; display:none;" />
        </div>

        <button id="cropBtn" style="display:none;">Crop & Upload</button>
        <div id="uploadStatus"></div>
      
    </div>
		

	<p class="footer">Developed By <strong>Megatrend</strong> systems</p>
</div>

</body>
</html>

<script>
let cropper;

// When file selected
$('#fileInput').on('change', function(e){
    const file = e.target.files[0];
    if(!file) return;

    const url = URL.createObjectURL(file);
    $('#preview').attr('src', url).show();

    if(cropper) cropper.destroy(); // reset if already used
    cropper = new Cropper(document.getElementById('preview'), {
        aspectRatio: 1, // square crop
        viewMode: 1,
        responsive: true
    });

    $('#cropBtn').show();
});

// Crop & upload
$('#cropBtn').on('click', function(){
    if(!cropper) return;

    const canvas = cropper.getCroppedCanvas({
        width: 1200, // output size
        height: 1200
    });

    canvas.toBlob(function(blob){
        const formData = new FormData();
        formData.append('file', blob, 'cropped.jpg');

        $.ajax({
            url: "<?= site_url('photo/upload') ?>",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                const data = JSON.parse(res);
                if(data.status === 'success'){
                    $('#uploadStatus').html('<p style="color:green">Uploaded: ' + data.file + '</p>');
                    location.reload(); // reload to see updated photo
                } else {
                    $('#uploadStatus').html('<p style="color:red">' + data.msg + '</p>');
                }
            }
        });
    }, 'image/jpeg', 0.9);
});
</script>