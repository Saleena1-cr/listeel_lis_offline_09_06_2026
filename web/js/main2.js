$(function(){
		$('#modalButton').click(function(){ 
			$('#modal').modal('show')
			.find('#modalContent')
			.load($(this).attr('value'));
		});
});

$(function(){
	$('.openModal').click(function(){ 
		$('#modal_custom').modal('show').find('#modalContent').load($(this).attr('url'));
		$('#modal_custom').find('.modal-header > h3').text($(this).attr('header')).end();
		$('#modal_custom').children('div').addClass($(this).attr('size'));
		return false;
	});
});