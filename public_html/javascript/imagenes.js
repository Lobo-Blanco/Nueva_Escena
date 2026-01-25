var rightHeight;

function imagenes() {
    getImageList();
    getRandomImage();
    //resizeDiv();
};

var l3 = false;

jQuery("#image1").load(function(){
//  if (!l3) {
    jQuery(this).fadeIn(3000);
    jQuery("#image2").fadeOut(3000);
    myImages();
    resizeDiv();
//  };
});

jQuery("#image2").load(function(){
//  if (!l3) {
    jQuery(this).fadeIn(3000);
    jQuery("#image1").fadeOut(3000);
    myImages();
    resizeDiv();
//  };
});

//window.oncontextmenu = function() {
//  return false;
//}

//jQuery("#image3").load(function(){
//  if (l3) {
//    resizeDiv();
//    jQuery("#image3").delay(2000).fadeIn(2000).delay(2000).fadeOut(2000);
//    setTimeout(alertFunc, 8000);
//  };
//});
var oTime;

function myImages() {
    oTime = setTimeout(alertFunc, 6000);
}

function alertFunc() {
  //var myElem = document.getElementById('image1');
  //if (myElem !== null) {
    getRandomImage();
  //}
  clearTimeout(oTime);
}

function resizeDiv() {
  //vpw = getSize().width;
  //vph = getSize().height;

  vpw = jQuery(window).width();
  //vpw = jQuery('#hero-container').width();
  vph = jQuery(window).height();

  vh = 0; //document.getElementById("viewport").offsetTop;
  vph -= jQuery('#header').height();

  jQuery('#viewport').css({'height': vph + 'px'})
  jQuery('#viewport').css({'width': vpw + 'px'})
  //jQuery('#imageport').css({'line-height': vph + 'px'})
  //jQuery('#viewport').css({'padding': '0px'})

  if (jQuery('#image1').attr("src") != undefined) {
    setImageParams(jQuery('#image1'), vh, vpw, vph, 0.1, 0.1);
  }
  if (jQuery('#image2').attr("src") != undefined) {
    setImageParams(jQuery('#image2'), vh, vpw, vph, 0.1, 0.1);
  }
}

function setImageParams(imagen, vh, vpw, vph, apw, aph) {
  // Elimino los atributos de la imagen
  //imagen.removeAttr("width"); // quitamos el atributo width
  //imagen.removeAttr("height"); // quitamos el atributo height

  // Cargo los atributos originales
  ih = imagen[0].naturalHeight;
  iw = imagen[0].naturalWidth;

  if (ih > 0 && iw > 0) {
    // Y calculo su relación ancho/alto
    relacion = iw / ih;

    // ¿NO Cabe también en alto?
    if (vpw / relacion > vph) {
      iw = vph * relacion; ih = vph;
    } else {
      iw = vpw; ih = vpw / relacion;
    }

    iw *= 1-apw; ih *= 1-aph;

    imagen.width(iw); imagen.height(ih);
    imagen.css({"margin-top": vh+(vph-ih)/2 + "px",
                "margin-left": (vpw-iw)/2 + "px",
                "offsetTop": 0});
    //imagen.css({"margin-top": -(ih)/2 + "px",
    //            "margin-left": (vpw-iw)/2 + "px",
    //            "top": "50%",
    //            "text-align:": "center"});
    //jQuery(imagen).css({'width': iw + 'px'})
    //jQuery(imagen).css({'height': ih + 'px'})
  }
}

var imagesActual = new Array();
var imagesVistas = new Array();
var arriba = 1;
var contador = 0;

var getSize = function () {
    var winW = 0, winH = 0;
    if (document.body && document.body.offsetWidth) {
        winW = document.body.offsetWidth;
        winH = document.body.offsetHeight;
    }
    if (document.compatMode=='CSS1Compat' && document.documentElement && document.documentElement.offsetWidth ) {
        winW = document.documentElement.offsetWidth;
        winH = document.documentElement.offsetHeight;
    }
    if (window.innerWidth && window.innerHeight) {
        winW = window.innerWidth;
        winH = window.innerHeight;
    }
    return { width: winW, height: winH };
};

function getRandomImage() {
  if (imagesActual.length == 0 && imagesVistas.length > 0) {
    imagesActual = imagesActual.concat(imagesVistas);
    imagesVistas = new Array();
  }

  if (contador > 3) {
    result = 'img/NuevaEscena.png';
    contador = 0;
  } else {
//  if (contador > 3) {
//    contador = 0;
//    l3 = true;
//    if (arriba == 0) {
//      jQuery("#image1").fadeOut(2000);
//      jQuery("#image2").attr("src", "undefined");
//    } else {
//      jQuery("#image2").fadeOut(2000);
//      jQuery("#image1").attr("src", "undefined");
//    }
//    jQuery("#image3").css("display", "none");
//    jQuery("#image3").attr("src", "img/coming_soon.jpg");
//  } else {
//    contador +=1;
//    l3 = false;
    contador += 1;
    position = Math.floor(Math.random() * imagesActual.length);
    result = imagesActual[position]; clearPosition(position);
    imagesVistas.push(result);
  }
    // Caso inicial
  if ($('#image1').attr("src") == undefined) {
    $("#image1").css("display", "none");
    $("#image1").css("text-align", "none");
    $("#image1").attr("src", result);
    arriba=0;
  // Resto de casos
  } else {
    // Si es arriba...
      if (arriba == 1) {
        jQuery("#image1").css("display", "none");
        jQuery("#image1").attr("src", result);
        arriba = 0;
      } else {
        // si es abajo...
        jQuery("#image2").css("display", "none");
        jQuery("#image2").attr("src", result);
        arriba = 1;
      }
    }
//  }
}

function getImageList() {
  $.ajax(
    {url: "photo/imageList",
      type: "GET",
      async: false,
      cache: false,
      success: function(result){
        imagesActual = result.split("|");
      }
  });
}

function clearPosition(position) {
  for (i=position; i < imagesActual.length; i++) {
    imagesActual[i] = imagesActual[i+1];
  }
  imagesActual.pop();
}