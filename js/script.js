$(document).ready(function(){
	//event ketika keyword ditulis
	$('#keyword').on('keyup', function(){
		$('#storage').load('ajax/barang.php?keyword=' + ('#keyword').val());
	});
});