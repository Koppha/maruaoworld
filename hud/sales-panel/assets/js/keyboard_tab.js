	function getKey(e){
	
		var pressedKeyCode = e.keyCode;
	    //window.alert("The key code is: " + e.keyCode);
	    
	    if(pressedKeyCode == 39){
	    	//moving cursor to the cash capturing input text
	    	document.getElementById("enter_cash").focus();
	    	document.getElementById("enter_cash").select();
	    }else if(pressedKeyCode == 37){
	    	//moving cursor to the read barcode input text
			document.getElementById("read_barcode").focus();		    
		}else if(pressedKeyCode == 38){
			//moving cursor to the up-wards on shopping card
			var currentElement = document.activeElement.id;
	
			if(currentElement == "read_barcode" || currentElement == "enter_cash"){
				var barcode_string = document.search_items.read_barcode.value;
				
				if(barcode_string == "" || barcode_string == null){
					document.getElementById("qty_id1").focus();
					document.getElementById("qty_id1").select();
				}
	
			}else if(currentElement == "qty_id1"){
				document.getElementById("myInput").focus();
			}else if(currentElement == "myInput"){
				document.getElementById("read_barcode").focus();
			}else{
				
				//extracting the qty element id count
				var re = /qty_id/gi;
				var str = currentElement;
				var newstr = str.replace(re, "");
				newstr = parseInt(newstr);
				
				//extracting the string element name
				var re_1 = newstr;
				var str_1 = currentElement;
				var newstr_1 = str_1.replace(re_1, "");
				
				if( newstr_1 == "qty_id"){
					
					//alert("Total number is " + (newstr - 1));
					
					var total_active_id_count = (newstr - 1);
					
					//alert("Total number is " + total_active_id_count);
					
					document.getElementById("qty_id" + total_active_id_count).focus();
					document.getElementById("qty_id" + total_active_id_count).select()
				}
			}
		}else if(pressedKeyCode == 40){
			//moving cursor to the down-wards on shopping card
			var currentElement = document.activeElement.id;
			
			//alert(" active element is " + currentElement);
			
			if(currentElement == "read_barcode" || currentElement == "enter_cash" || currentElement == "myInput"){
				
				var barcode_string = document.search_items.read_barcode.value;
				//alert(" active element value is " + barcode_string);

				if(barcode_string == "" || barcode_string == null){
					document.getElementById("qty_id1").focus();
					document.getElementById("qty_id1").select();
				}
				
			}else{
				
				//extracting the qty element id count
				var re = /qty_id/gi;
				var str = currentElement;
				var newstr = str.replace(re, "");
				newstr = parseInt(newstr);
				
				//extracting the string element name
				var re_1 = newstr;
				var str_1 = currentElement;
				var newstr_1 = str_1.replace(re_1, "");
				
				if( newstr_1 == "qty_id"){
					
					//alert("Total number is " + (newstr + 1));
					
					var total_active_id_count = (newstr + 1);
					
					//alert("Total number is " + total_active_id_count);
					
					document.getElementById("qty_id" + total_active_id_count).focus();
					document.getElementById("qty_id" + total_active_id_count).select();
				}
			}
	
		}	    
	}
	
	document.onkeyup = getKey;
