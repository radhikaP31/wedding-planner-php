// 
//	jQuery Validate example script
//
//	Prepared by David Cochran
//	
//	Free for your use -- No warranties, no guarantees!
//

$(document).ready(function(){

	// Validate
	// http://bassistance.de/jquery-plugins/jquery-plugin-validation/
	// http://docs.jquery.com/Plugins/Validation/
	// http://docs.jquery.com/Plugins/Validation/validate#toptions

		$('#registration').validate({
		rules:{
			txtfname:{
				alpha:true,
				minlength:3,
				required:true
			},
			txtlname:{
				alpha:true,
				minlength:3,
				required:true
			},
			txtadd:{
				minlength:10,
				alphanum:true,
				required:true
			},
			drpstate:{
				//alpha:true,
				min:1,
				required:true
			},
			drpcity:{
				//alpha:true,
				min:1,
				required:true
			},
			txtpincode:{
				pincode:true,
				required:true
			},
			txtphn:{
				min: 10,
			    minlength:10,
			    maxlength:10,
				required:true
			},
			txtemailid:{
				required: true,
	            email: true
			},
			txtuname:{
				alpha:true,
				minlength:3,
				required:true
			},
			txtpwd:{
				password:true,
				required:true
			},
			drpsecurityque:{
				min:1,
				required:true
			},
			txtanswer:{
				alphanum:true,
				required:true
			},
			
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#login').validate({
		rules:{
			txtuname:{
				required: true,
	            alpha: true,
				minlength:4
			},
			txtpwd:{
				password:true,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#forgot_password').validate({
		rules:{
			txtuser:{
				required: true,
	            alpha: true,
				minlength:4
			},
			drpsecurity:{
				min:1,
				required: true
			},
			txtans:{
				alphanum:true,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#editpro').validate({
		rules:{
			txtfname:{
				alpha:true,
				minlength:3,
				required:true
			},
			txtlname:{
				alpha:true,
				minlength:3,
				required:true
			},
			taddress:{
				minlength:10,
				alphanum:true,
				required:true
			},
			drpstate:{
				//alpha:true,
				//min:1,
				required:true
			},
			drpcity:{
				//alpha:true,
				//min:1,
				required:true
			},
			txtpincode:{
				pincode:true,
				required:true
			},
			txtphn:{
				min: 10,
			    minlength:10,
			    maxlength:10,
				required:true
			},
			txtemail:{
				required: true,
	            email: true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#changepwd').validate({
		rules:{
			txtopwd:{
				required: true,
	            password: true
			},
			txtnpwd:{
				required: true,
	            password: true
			}

		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#enquiry').validate({
		rules:{
			txtname:{
				alpha:true,
				minlength:3,
				required:true
			},
			txtemail:{
				required: true,
	            email: true
			},
			txtcontactno:{
				required:true,
				min:10,
				minlength:10,
				maxlength:10
			},
			txtenquiry:{
				minlength:10,
				alphanum:true,
				required:true
			}

		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#food_detail').validate({
		rules:{
			drpfoodname:{
				min:1,
				required: true
			},
			drpsub:{
				min:1,
				required: true
			},
			txtperson:{
				
				min: 1,
			    minlength:1,
			    maxlength:4,
				required:true
			},
			date_dsd:{
				date:true,
				required:true
			}
			/*'chk[]':{
				required:true,
				maxlength: 2
			}*/

		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#vidhidetail').validate({
		rules:{
			drpvidhiname:{
				min:1,
				required: true
			},
			charge:{
				required:true
			},
			date_dsd:{
				date:true,
				required:true
			}
			
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#hoteldetail').validate({
		rules:{
			drpcity:{
				min:1,
				required: true
			},
			drphotel:{
				min:1,
				required:true
			},
			txtroom:{
				min:1,
				minlength:1,
			    maxlength:5,
				required: true
			},
			date_dsd:{
				date:true,
				required:true
			}

		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#halldetail').validate({
		rules:{
			drpcity:{
				min:1,
				required: true
			},
			drphall:{
				min:1,
				required:true
			},
			date_dsd:{
				date:true,
				required:true
			}

		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#mehndidetail').validate({
		rules:{
			drpmehndiname:{
				min:1,
				required: true
			},
			txtcharge:{
				required:true
			},
			txtperson:{
				min:1,
				minlength:1,
			    maxlength:3,
				required: true
			},
			date_dsd:{
				date:true,
				required:true
			}

		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#photodetail').validate({
		rules:{
			drpphotoname:{
				min:1,
				required: true
			},
			date_dsd:{
				date:true,
				required:true
			}

		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#servicedetail').validate({
		rules:{
			drpservicename:{
				min:1,
				required: true
			},
			date_dsd:{
				date:true,
				required:true
			}

		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#cancelbooking').validate({
		rules:{
			txtpaymentno:{
				min:1,
				minlength:1,
			    maxlength:3,
				required: true
			},
			txtuname:{
				required: true,
	            alpha: true,
				minlength:4
			}

		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#city').validate({
		rules:{
			drpstate:{
				min:1,
				required: true
	            
			},
			txtcname:{
				alpha:true,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#state').validate({
		rules:{
			txtsname:{
				alpha:true,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#securityque').validate({
		rules:{
			txtsecurity:{
				alphanum:true,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#food').validate({
		rules:{
			txtfoodname:{
				alpha:true,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#subfood').validate({
		rules:{
			drpfoodname:{
				min:1,
				required:true
			},
			txtsfood:{
				alpha:true,
				required:true
			},
			tades:{
				alphanum:true,
				required:true
			},
			txtprice:{
				min:1,
				minlength:1,
			    maxlength:3,
				required:true
			},
			fimg:{
				required:true
			}		
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#hall').validate({
		rules:{
			txthallname:{
				alpha:true,
				required:true
			},
			txtaddress:{
				alphanum:true,
				required:true
			},
			txtrooms:{
				min:1,
				minlength:1,
			    maxlength:3,
				required:true
			},
			txtcapacity:{
				min:1,
				minlength:1,
			    maxlength:4,
				required:true
			},
			drpac:{
				alphaac:true,
				required:true
			},
			txtcharge:{
				min:1,
				minlength:1,
				maxlength:6,
				required:true
			},
			fimg:{
				required:true
			},
			drpstate:{
				min:1,
				required:true
			},
			drpcity:{
				min:1,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#hotel').validate({
		rules:{
			txthotelname:{
				alpha:true,
				required:true
			},
			txtaddress:{
				alphanum:true,
				required:true
			},
			txtrooms:{
				min:1,
				minlength:1,
			    maxlength:3,
				required:true
			},
			txtcharge:{
				min:1,
				minlength:1,
				maxlength:6,
				required:true
			},
			fimg:{
				required:true
			},
			drpstate:{
				min:1,
				required:true
			},
			drpcity:{
				min:1,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#vidhi').validate({
		rules:{
			txtvidhiname:{
				alpha:true,
				required:true
			},
			txtcharge:{
				min:1,
				minlength:1,
				maxlength:6,
				required:true
			},
			fimg:{
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#mehndi').validate({
		rules:{
			txtmehnditype:{
				alpha:true,
				required:true
			},
			txtcharge:{
				min:1,
				minlength:1,
				maxlength:4,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#photography').validate({
		rules:{
			txtphtgname:{
				alpha:true,
				required:true
			},
			txtcharge:{
				min:1,
				minlength:1,
				maxlength:5,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#photo').validate({
		rules:{
			drpphotoname:{
				min:1,
				required:true
			},
			fimg:{
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#service').validate({
		rules:{
			txtservice:{
				alpha:true,
				required:true
			},
			txtdes:{
				alphanum:true,
				required:true
			},
			txtcharge:{
				min:1,
				minlength:1,
				maxlength:5,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#serviceimg').validate({
		rules:{
			drpservicename:{
				min:1,
				required:true
			},
			fimg:{
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updatecity').validate({
		rules:{
			drpstate:{
				min:1,
				required: true
	            
			},
			txtcityname:{
				alpha:true,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updatehotel').validate({
		rules:{
			txthotelname:{
				alpha:true,
				required:true
			},
			txthoteladd:{
				alphanum:true,
				required:true
			},
			txtrooms:{
				min:1,
				minlength:1,
			    maxlength:3,
				required:true
			},
			txtcharge:{
				min:1,
				minlength:1,
				maxlength:6,
				required:true
			},
			fimg:{
				required:true
			},
			drpstate:{
				min:1,
				required:true
			},
			drpcity:{
				min:1,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updatefood').validate({
		rules:{
			txtfoodname:{
				alpha:true,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updatehall').validate({
		rules:{
			txthallname:{
				alpha:true,
				required:true
			},
			txthalladd:{
				alphanum:true,
				required:true
			},
			txtrooms:{
				min:1,
				minlength:1,
			    maxlength:3,
				required:true
			},
			txtcapacity:{
				min:1,
				minlength:1,
			    maxlength:4,
				required:true
			},
			drpac:{
				alphaac:true,
				required:true
			},
			txtcharge:{
				min:1,
				minlength:1,
				maxlength:6,
				required:true
			},
			fimg:{
				required:true
			},
			drpstate:{
				min:1,
				required:true
			},
			drpcity:{
				min:1,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updatemehndi').validate({
		rules:{
			txtmehnditype:{
				alpha:true,
				required:true
			},
			txtcharge:{
				min:1,
				minlength:1,
				maxlength:4,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updatephoto').validate({
		rules:{
			drpphoto:{
				min:1,
				required:true
			},
			fimg:{
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updatephotography').validate({
		rules:{
			txtpname:{
				alpha:true,
				required:true
			},
			txtcharge:{
				min:1,
				minlength:1,
				maxlength:5,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updatesecurityque').validate({
		rules:{
			txtque:{
				alphanum:true,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updatestate').validate({
		rules:{
			txtstate:{
				alpha:true,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updatesubfood').validate({
		rules:{
			drpfood:{
				min:1,
				required:true
			},
			txtsfoodname:{
				alpha:true,
				required:true
			},
			tades:{
				alphanum:true,
				required:true
			},
			txtsfoodprice:{
				min:1,
				minlength:1,
			    maxlength:3,
				required:true
			},
			fimg:{
				required:true
			}		
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updatevidhi').validate({
		rules:{
			txtvidhiname:{
				alpha:true,
				required:true
			},
			txtcharge:{
				min:1,
				minlength:1,
				maxlength:6,
				required:true
			},
			fimg:{
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updateservice').validate({
		rules:{
			txtsname:{
				alpha:true,
				required:true
			},
			txtdes:{
				alpha:true,
				required:true
			},
			txtcharge:{
				min:1,
				minlength:1,
				maxlength:5,
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		$('#updateserviceimg').validate({
		rules:{
			drpservicename:{
				min:1,
				required:true
			},
			fimg:{
				required:true
			}
		},
		highlight: function(label) {
	    	$(label).closest('.control-group').removeClass('success').addClass('error');
	    },
	    success: function(label) {
	    	label
	    		.text('OK!').addClass('valid')
	    		.closest('.control-group').removeClass('error').addClass('success');
	    }
	  });
		
		
		
		
		
		
		
		
		
		
		
		
		
}); // end document.ready