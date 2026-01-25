// Get the Sidenav
var mySidenav = document.getElementById("mySidenav");

// Get the DIV with overlay effect
var overlayBg = document.getElementById("myOverlay");

// Toggle between showing and hiding the sidenav, and add overlay effect
function w3_open() {
    if (mySidenav.style.display === 'block') {
        mySidenav.style.display = 'none';
        overlayBg.style.display = "none";
    } else {
        mySidenav.style.display = 'block';
        overlayBg.style.display = "block";
    }
}

// Close the sidenav with the close button
function w3_close() {
    mySidenav.style.display = "none";
    overlayBg.style.display = "none";
}

function openTab(tabName) {
  var i;
  var x = document.getElementsByClassName("Tabbed");
  for (i = 0; i < x.length; i++) {
    x[i].style.display = "none"; 
  }
  document.getElementById(tabName).style.display = "block";
}

function getActualWidth() {
    var actualWidth = window.innerWidth ||
                      document.documentElement.clientWidth ||
                      document.body.clientWidth ||
                      document.body.offsetWidth;

    return actualWidth;
}

carrusel=[];
function Wrapper(cStr, cForm) {
  var opts = {
      lines: 13, length: 44, width: 16, radius: 42, scale: 1
    , corners: 0.4, color: '#fff', opacity: 0.15, rotate: 10
    , direction: 1, speed: 0.7, trail: 50, fps: 20
    , zIndex: 2e9, className: 'spinner', top: '50%', left: '51%'
    , shadow: false, hwaccel: false, position: 'absolute'
  };

  var goBack = (cStr == "*");

  if (!goBack) {
		// Only when there's no data the link is saved
		if (typeof(cForm) === "undefined") {
			// if a pager save only one
			//if (cStr.indexOf("pager") != -1) {
			//	carrusel.pop();
			//}
			carrusel.push(cStr);
		}
	} else {
		carrusel.pop();
		cStr = carrusel[carrusel.length-1];
  }

  var target = document.getElementById('article');
  var spinner = new Spinner(opts);
  if (cForm) {
  	var formData = $("#"+cForm).serialize();
    //var formData = new FormData(document.getElementById(cForm));
  	var cType = "POST";
  } else {
  	var formData = "";
  	var cType = "GET";
  }

  $.ajax({
    url: cStr,
    type: cType,
    cache: false,
    data: formData,
    beforeSend: function(xhr) {
      spinner.spin(target);
    },
    success: function(result){
      spinner.stop();
      //$('.grid').masonry({fitWidth: true});
      $('#wrapper').css({display: 'block'});
      $('#article').html(result);
    },
    error: function(xhr,status,error) {
      spinner.stop();
      $('#wrapper').css({display: 'block'});
      $('#article').html(xhr.responseText);
      //$('#wrapper').html('<div class="col-sm-9 col-md-9"><div class="panel panel-warning"><div class="panel-heading"><h3 class="text-center">Se ha producido un error en la carga de la página</h3><br></div></div></div>');
    }
  });
}

function loadModal(cStr) {
    if (cStr == "") {
      $('#modalContent').html("");
      $('#idModal').modal({show: 'false'});
      return;
     }

  var target = document.getElementById('article');

  $.ajax({
    url: cStr,
    type: "POST",
    cache: false,
    data: "ajax=true",

    success: function(result){
      $('#modalContent').html(result);
      $('#idModal').modal({show: 'true'});
      },

      error: function(xhr,status,error) {
      $('#wrapper').html(xhr.responseText);
      //$('#wrapper').html('<div class="col-sm-9 col-md-9"><div class="panel panel-warning"><div class="panel-heading"><h3 class="text-center">Se ha producido un error en la carga de la página</h3><br></div></div></div>');
    }
  });
}

function Upload(str, data) {
    if (window.XMLHttpRequest) {
        // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
        // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }

	xmlhttp.upload.onloadstart = function(e) {
		if (e.lengthComputable) {
			document.getElementById('progress').style.width = "0%";
			document.getElementById('progress').innerHTML = "0%";
			document.getElementById('idUpload').style.display='block';
		}
	};

	xmlhttp.upload.onloadend = function(e) {
		if (e.lengthComputable) {
			document.getElementById('idUpload').style.display='none';
		}
	};

	xmlhttp.upload.onerror = function(e) {
		if (e.lengthComputable) {
			document.getElementById('progress').className = "w3-text-white w3-red";
			document.getElementById('progress').innerHTML = "Error enviando los archivos";
			document.getElementById('idUpload').style.display='none';
		}
	};

	xmlhttp.upload.onprogress = function(e) {
		if (e.lengthComputable) {
			document.getElementById('idUpload').style.display='block';
			width = parseInt((e.loaded / e.total) * 100);
			document.getElementById('progress').style.width = width + '%';
			document.getElementById('progress').innerHTML = width * 1  + '%';
		}
	};

    xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4) { // && this.status == 200) {
            document.getElementById('article').innerHTML = this.responseText;
			document.getElementById('wrapper').style.display='block';
			width = getActualWidth();
			// On small screens go to article
			if (width < 601) {location.href='#article';} else {window.scrollTo(0,0);}
        }
    };

	if (typeof(data) === "undefined") {data=false;}

	if (!data) {
		xmlhttp.open("GET",str,true);
		xmlhttp.send();
	} else {
		var formData = new FormData(document.getElementById(data));

		xmlhttp.open("POST",str,true);
		//if (upload)
			//xmlhttp.setRequestHeader("Content-Type", "multipart/form-data");
		xmlhttp.send(formData);
	}
}
