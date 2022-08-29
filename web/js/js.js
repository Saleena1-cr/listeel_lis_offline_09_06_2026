        var quality = 60; //(1 to 100) (recommanded minimum 55)
        var timeout = 10; // seconds (minimum=10(recommanded), maximum=60, unlimited=0 )


        function Capture() {
            try {
                document.getElementById('imgFinger').src = "data:image/bmp;base64,";
                document.getElementById('txtQuality').value = "";
                document.getElementById('txtIsoTemplate').value = "";
                var res = CaptureFinger(quality, timeout);
                if (res.httpStaus) {
                    // document.getElementById('txtStatus').value = "ErrorCode: " + res.data.ErrorCode + " ErrorDescription: " + res.data.ErrorDescription;
                    if (res.data.ErrorCode == "0") {
                        document.getElementById('imgFinger').src = "data:image/bmp;base64," + res.data.BitmapData;
                        document.getElementById('txtQuality').value = res.data.Quality;
                        document.getElementById('txtIsoTemplate').value = res.data.IsoTemplate;
                        document.getElementById('signupform-password').value = res.data.IsoTemplate;
                        document.getElementById('signup-btn').disabled = false;                        
                    }
                }
                else {
                    alert(res.err);
                }
            }
            catch (e) {
                alert(e);
            }
            return false;
        }
        
        function Capture2() {
            try {
                document.getElementById('txtIsoTemplate').value = "";
                var res = CaptureFinger(quality, timeout);
                if (res.httpStaus) {
                    if (res.data.ErrorCode == "0") {
                        document.getElementById('txtIsoTemplate').value = res.data.IsoTemplate;
                    }
                }
                else {
                }
            }
            catch (e) {
                alert(e);
            }
            return false;
        }
        
          function Capture_pwChange() {
            try {
                document.getElementById('imgFinger').src = "data:image/bmp;base64,";
                document.getElementById('txtQuality').value = "";
                document.getElementById('changepassword-newpassword').value = "";
                document.getElementById('changepassword-newpasswordconfirm').value = "";
                var res = CaptureFinger(quality, timeout);
                if (res.httpStaus) {
                    // document.getElementById('txtStatus').value = "ErrorCode: " + res.data.ErrorCode + " ErrorDescription: " + res.data.ErrorDescription;
                    if (res.data.ErrorCode == "0") {
                        document.getElementById('imgFinger').src = "data:image/bmp;base64," + res.data.BitmapData;
                        document.getElementById('txtQuality').value = res.data.Quality;
                        document.getElementById('changepassword-newpassword').value = res.data.IsoTemplate;
                        document.getElementById('changepassword-newpasswordconfirm').value = res.data.IsoTemplate;
                        document.getElementById('changepw-form').submit();
                    }
                }
                else {
                    alert(res.err);
                }
            }
            catch (e) {
                alert(e);
            }
            return false;
        }

          function Capture_update() {
            try {
                document.getElementById('imgFinger').src = "data:image/bmp;base64,";
                document.getElementById('txtQuality').value = "";
                document.getElementById('user-password_hash').value = "";
                var res = CaptureFinger(quality, timeout);
                if (res.httpStaus) {
                    // document.getElementById('txtStatus').value = "ErrorCode: " + res.data.ErrorCode + " ErrorDescription: " + res.data.ErrorDescription;
                    if (res.data.ErrorCode == "0") {
                        document.getElementById('imgFinger').src = "data:image/bmp;base64," + res.data.BitmapData;
                        document.getElementById('txtQuality').value = res.data.Quality;
                        document.getElementById('user-password_hash').value = res.data.IsoTemplate;
                        document.getElementById('txtIsoTemplate').value = res.data.IsoTemplate;                        
                        document.getElementById('form-update').submit();
                    }
                }
                else {
                    alert(res.err);
                }
            }
            catch (e) {
                alert(e);
            }
            return false;
        }


        function Verify() {
            try {
                var isotemplate = document.getElementById('txtIsoTemplate').value;
                var res = VerifyFinger(isotemplate, isotemplate);

                if (res.httpStaus) {
                    if (res.data.Status) {
                        alert("Finger matched");
                    }
                    else {
                        if (res.data.ErrorCode != "0") {
                            alert(res.data.ErrorDescription);
                        }
                        else {
                            alert("Finger not matched");
                        }
                    }
                }
                else {
                    alert(res.err);
                }
            }
            catch (e) {
                alert(e);
            }
            return false;

        }

        function Match1() {
            try {
                var isotemplate = document.getElementById('txtIsoTemplate').value;
                var res = MatchFinger(quality, timeout, isotemplate);

                if (res.httpStaus) {
                    if (res.data.Status) {
                        alert("Finger matched");
                    }
                    else {
                        if (res.data.ErrorCode != "0") {
                            alert(res.data.ErrorDescription);
                        }
                        else {
                            alert("Finger not matched");
                        }
                    }
                }
                else {
                    alert(res.err);
                }
            }
            catch (e) {
                alert(e);
            }
            return false;

        }
		
		function Match() {
			var eid = document.getElementById('loginform-username').value;
			var data = "id="+eid;
			$.ajax({
				type: "POST",
				url: "../api/finger.php",
				data: data,
				success: function(success){
				
            try {
                var isotemplate = success;
				
                var res = MatchFinger(quality, timeout, isotemplate);

                if (res.httpStaus) {
                	
                    if (res.data.Status) {
                        document.getElementById('loginform-password').value = success;
                        document.getElementById("login-form").submit();
                    }
                    else {
                        if (res.data.ErrorCode != "0") {
                        	if(res.data.ErrorCode == "-1121")
                        		alert("Register for biometric First");
                        	else
                        		alert(res.data.ErrorDescription);
                        }
                        else {
                            alert("Username Invalid or Biometric not Matched");
                        }
                    }
                }
                else {
                    alert(res.err);
                }
            }
            catch (e) {
                alert(e);
            }
				
				
				}		
			});
            return false;

        }
