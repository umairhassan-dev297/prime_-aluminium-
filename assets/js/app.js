$(function() {

	"use strict";



  // Tooltops



    $(function () {

        $('[data-bs-toggle="tooltip"]').tooltip();

    })

	



	



    $(".nav-toggle-icon").on("click", function() {

		$(".wrapper").toggleClass("toggled")

	})



    $(".mobile-toggle-icon").on("click", function() {

		$(".wrapper").addClass("toggled")

	})



	$(function() {

		for (var e = window.location, o = $(".metismenu li a").filter(function() {

				return this.href == e

			}).addClass("").parent().addClass("mm-active"); o.is("li");) o = o.parent("").addClass("mm-show").parent("").addClass("mm-active")

	})



	$(function() {

		$("#menu").metisMenu();

	})



	// Show the first tab by default

	$('.tabs-stage div.tab-data').hide();

	$('.tabs-stage div.tab-data:first').show();

	// $('.tabs-stage div:first').show();

	$('.tabs-nav li:first').addClass('tab-active');



	// Change tab class and display content

	$('.tabs-nav a').on('click', function(event){

	event.preventDefault();

	$('.tabs-nav li').removeClass('tab-active');

	$(this).parent().addClass('tab-active');

	$('.tabs-stage div.tab-data').hide();

	$($(this).attr('href')).show();

	});



	

	$(".toggle-icon").click(function() {

		$(".wrapper").hasClass("toggled") ? ($(".wrapper").removeClass("toggled"), $(".sidebar-wrapper").unbind("hover")) : ($(".wrapper").addClass("toggled"), $(".sidebar-wrapper").hover(function() {

			$(".wrapper").addClass("sidebar-hovered")

		}, function() {

			$(".wrapper").removeClass("sidebar-hovered")

		}))

	})





	$(document).ready(function() {

		$("#pname").focus();

		$(window).on("scroll", function() {

			$(this).scrollTop() > 300 ? $(".back-to-top").fadeIn() : $(".back-to-top").fadeOut()

		}), $(".back-to-top").on("click", function() {

			return $("html, body").animate({

				scrollTop: 0

			}, 600), !1

		})



		$(".modal,#exampleExtraLargeModal").modal({

			show:false,

			backdrop:'static'

			});



			$("#sidebar .list-group-item").click(function() {

	

				$("#sidebar .list-group-item").removeClass("active")

				$(this).addClass("active")



			})



				$("#menu-open-close").on("click", function() {



				$(".site-main-design").toggleClass("full-show")

				$(".site-footer-main").toggleClass("full-show")



				})

			



				$('#enable_color').change(function(){

				if($(this).is(":checked")) {

				$('div.color-enable').addClass("enab-color");

				} else {

				$('div.color-enable').removeClass("enab-color");

				}

				});



				$("#search_certi").click(function(){

					$(".search-certificate-result").show();

				  });



				  $("#search_certi").click(function(){

					$(".search-certificate-result").show();

				  });



				  $("#srch_certi").click(function(){

					$(".srch_certi-result").slideDown(500);

				  });

				  



				  $(".payment-md-select button").click(function(){

					$(".payment-md-select button").removeClass('active');

					$(this).addClass('active');

					$(".remain-amount").hide();

					$(".selected-payment").show();

					$(".comple-sale").show();

				  });





				  

				  $(".prd-totl button").click(function(){

					

					$(".item-add-her .no-select").hide();

					$(".pay-now").show();

					$(".result-item-add").show();

				});



				$("#search-reslt").click(function(){

					



					$(".prd-result-mach").show();

					

				});

				

				

				$(".clients-list-box-result ul li a").click(function(){

					

					event.preventDefault();

	                $(".modal").hide();

                    $(".modal-backdrop").hide();

                    $("body").removeClass("modal-open");

                    $("body").css("overflow", "auto");

					$(".reslt-data").show();

					

				});





				$(".more-opthead").click(function(){

					$(".more-opthead").toggleClass('opened');

					$(".more-opt").slideToggle();



				});







				  $(".prd-result-mach td:first-child a").click(function(){



					$("#product-dtl-in").show();

					$(".prd-result-mach").hide();

					

				  });



				  $(".saved-search-cl").click(function(){



					$(".saved-search").slideToggle();

					$(this).toggleClass('rotate-arrow');

					

				  });



				  $(".filter-search-cl").click(function(){



					$(".filter-search").slideToggle();

					$(this).toggleClass('rotate-arrow');



				  });





				  $("#selct-ser").change(function(){

					$("#service-dtl-in").show();

				  });



				  $("#auto-ser").change(function(){

					$("#auto-dtl-in").show();

				  });



				  $("#selct-payment").change(function(){

					$("#payments-dtl-in").show();

				  });





				  $('.generate_report').click(function(){

					$('.generate_report').removeClass('active');

					$(this).addClass('active');

					$('.multi-button').addClass('active');

			  });

			  



			  $('.you_want').click(function(){

				$(this).toggleClass('active');

				$('.multi-button').addClass('active');

		    });







			  $('.add-stf').click(function(){

				$('.add-div-cl').show();

				

		  	});





			  





			  $('.add-in-sch input[type="radio"]').click(function(){

				var inputValue = $(this).attr("value");

				var targetBox = $("." + inputValue);

				$(".box").not(targetBox).hide();

				$(targetBox).show();

			});



			$('.onl-sch input[type="radio"]').click(function(){

				var inputValue = $(this).attr("value");

				var targetBox = $("." + inputValue);

				$(".box-onl").not(targetBox).hide();

				$(targetBox).show();

			});





			$(".dated-sel").change(function(){

				$(this).find("option:selected").each(function(){

					var optionValue = $(this).attr("value");

					if(optionValue){

						$(".custom-box").not("." + optionValue).hide();

						$("." + optionValue).show();

					} else{

						$(".custom-box").hide();

					}

				});

			}).change();





			$('.mng-prd input[type="checkbox"]').click(function(){

				var inputValue = $(this).attr("value");

				var targetBox = $("." + inputValue);

				

				$(targetBox).toggle();

			});



			$('.srch-prd').click(function(){

				$('.mtch-prd').show();	

			});



			$('#flush-collapseOne .add-sbcat').click(function(){

				$(this).parent().hide();	

				$('.div-sbcat').show();	

			});



			$('.settings-btn').click(function(){

				$('.setting-box').show();	

			});



			$('.go-btn').click(function(){

				$('.rsl-div').show();	

			});





			$('.srch-bt-clnt').click(function(){

				$('.srch-rzl').show();	

			});





			





			$('#bootcamp').click(function(){

				event.preventDefault();

				$(this).parent().hide();

				$("#rename-bootcamp").show();

				$("#rename-bootcamp").focus();

				

			});







			$('#category_id').click(function(){

				event.preventDefault();

				$(this).parent().hide();

				$("#rename-category").show();

				$("#rename-category").focus();

				

			});



			$('.acord-head').click(function(){

				$(this).parent().toggleClass("open");



			});



			$(document).mouseup(function (e) {

				var container = $("#rename-bootcamp");

				

				if(!container.is(e.target) && 

				container.has(e.target).length === 0) {

					container.hide();

					$("#cat-name1").html($('#rename-bootcamp').val());

					$('#bootcamp').parent().show();

				}



				var container2 = $("#rename-category");

				if(!container2.is(e.target) && 

				container2.has(e.target).length === 0) {

					container2.hide();

					$("#cat-name2").html($('#rename-category').val());

					$('#category_id').parent().show();

				}





			});

			

			



			$('.restrict_p input[type="radio"]').click(function(){

				var inputValue = $(this).attr("value");

				var targetBox = $("." + inputValue);

				$(".box").not(targetBox).hide();

				$(targetBox).show();

			});



			$('.discount_c input[type="radio"]').click(function(){

				var inputValue = $(this).attr("value");

				var targetBox = $("." + inputValue);

				$(".box1").not(targetBox).hide();

				$(targetBox).show();

			});





			$('.commission_std input[type="radio"]').click(function(){

				var inputValue = $(this).attr("value");

				var targetBox = $("." + inputValue);

				$(".box").not(targetBox).hide();

				$(targetBox).show();

			});



			$(".yes_commission select").change(function(){

				$(this).find("option:selected").each(function(){

					var optionValue = $(this).attr("value");

					if(optionValue){

						$(".custom-box").not("." + optionValue).hide();

						$(".yes_commission ." + optionValue).show();

					} else{

						$(".custom-box").hide();

					}

				});

			}).change();





			$('.promotional_std input[type="radio"]').click(function(){

				var inputValue = $(this).attr("value");

				var targetBox = $("." + inputValue);

				$(".box12").not(targetBox).hide();

				$(targetBox).show();

			});



			$(".yes_promotional select").change(function(){

				$(this).find("option:selected").each(function(){

					var optionValue = $(this).attr("value");

					if(optionValue){

						$(".custom-box22").not("." + optionValue).hide();

						$(".yes_promotional ." + optionValue).show();

					} else{

						$(".custom-box22").hide();

					}

				});

			}).change();





			

			$('.product_fav input[type="radio"]').click(function(){

				var inputValue = $(this).attr("value");

				var targetBox = $("." + inputValue);

				$(".box123").not(targetBox).hide();

				$(targetBox).show();

			});



				  

	})





	// switcher 



	$("#LightTheme").on("click", function() {

		$("html").attr("class", "light-theme")

	}),



	$("#DarkTheme").on("click", function() {

		$("html").attr("class", "dark-theme")

	})

	





		window.onload = function () {

		$('#preloader').fadeOut(500, function(){ $('#preloader').remove(); } );

		}

		

	

	  

})











function readURL(input) {

    if (input.files && input.files[0]) {

        var reader = new FileReader();

        reader.onload = function(e) {

            $('#imagePreview').css('background-image', 'url('+e.target.result +')');

            $('#imagePreview').hide();

            $('#imagePreview').fadeIn(650);

        }

        reader.readAsDataURL(input.files[0]);

    }

}

$("#imageUpload").change(function() {

    readURL(this);

});





// web toast functions

"use strict";



const webToast= (function($) {



// variable defining

 let i,htmlData,cssPrepend=false; 

 let align='';



  // set stylesheet as constants

const cssContent= "";

 

  /* function for adding stylesheet to body*/

	 let AddStylehtmlData= function(){

				$('body').prepend( cssContent );

     	$('body').append('<div id="webtoast"></div>')

         cssPrepend=true;

		}

   

   /* function for hiding toast Message*/

	 let hideToast= function(selector){

				$(selector).fadeOut(500, function() { selector.remove(); });

		}

    

    

      /* function for auto hiding toast Message*/

	 let autoHide= function(selector,delay){



    let delayTime=(delay?delay:3000);    

       

		 setTimeout(function(){ hideToast(selector); }, delayTime);       

  

     

		}



 

const successToast=function(options){



  align=(options.align? (options.align).toLowerCase():'topright' );



  htmlData= $('<div class="toastContainer toast'+align+'" onclick="webToast.ToastRemove(this)"><div  class="webToast toastSuccess"><div class="toastIcon"> &#10003; </div><div class="toastContent"><p class="toastStatus">'+ options.status +'</p><p class="toastMessage">'+options.message+'</p></div><div class="toast__close"> &#10799; </div></div></div>');

    

	 if(!cssPrepend){ 

    	AddStylehtmlData();

   }

   

$("#webtoast").append(htmlData);

   

  autoHide(htmlData, options.delay);

  

  

}





const dangerToast=function(options){



  align=(options.align? (options.align).toLowerCase():'topright' );



  htmlData= $('<div class="toastContainer  toast'+align+'"  onclick="webToast.ToastRemove(this)"><div  class="webToast toastDanger"><div class="toastIcon"><i class="bi bi-x"></i> </div><div class="toastContent"><p class="toastStatus">'+ options.status +'</p><p class="toastMessage">'+options.message+'</p></div><div class="toast__close"> &#10799; </div></div></div>');

  

 

   if(!cssPrepend){ 

    	AddStylehtmlData();

   }

  



$("#webtoast").append(htmlData);

    

    	autoHide(htmlData, options.delay );

   

  

}





const infoToast=function(options){



  align=(options.align? (options.align).toLowerCase():'topright' );



  htmlData= $('<div class="toastContainer  toast'+align+'" onclick="webToast.ToastRemove(this)"><div  class="webToast toastInfo"><div class="toastIcon"> <i class="bi bi-info"></i> </div><div class="toastContent"><p class="toastStatus">'+ options.status +'</p><p class="toastMessage">'+options.message+'</p></div><div class="toast__close"> &#10799; </div></div></div>');

  

    if(!cssPrepend){ 

    	AddStylehtmlData();

   }

  

$("#webtoast").append(htmlData);

   

    	autoHide(htmlData, options.delay );

  

}













  return {

      Success: function(options){       

        

        successToast(options); 

      

      } ,

	  Danger:function(options){  



			dangerToast(options);   

	 

	  },

	  Info:function(options){  



			infoToast(options);   

		  

	  },

     ToastRemove:function(selector){

      	hideToast(selector);	  

    }

  };





})(jQuery);