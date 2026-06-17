$(document).ready(function(){
	//ONDE TIVER ESSE ID NO HTML, VAI EXISTIR UM 'QUANDO FOR CLICADO'
	$('#mobile').on('click', function(){
		//PEGUE O ELEMENTO COM ID, E ADD OU REMOVA A CLASS
		$('#menu_lateral_mobile').toggleClass('active');
		$('#corpo_multavel').toggleClass('menu-fechado');
		
		// let icon = $(this).find('span');
		// if (icon.text() === 'menu'){
		// 	icon.text('close'); 
		// } else {icon.text('menu')}
	});
});
