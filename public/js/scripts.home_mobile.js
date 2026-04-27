/*
 * CSS3 Animate it
 * Copyright (c) 2014 Jack McCourt
 * https://github.com/kriegar/css3-animate-it
 * Version: 0.1.0
 * 
 * I utilise the jQuery.appear plugin within this javascript file so here is a link to that too
 * https://github.com/morr/jquery.appear
 *
 * I also utilise the jQuery.doTimeout plugin for the data-sequence functionality so here is a link back to them.
 * http://benalman.com/projects/jquery-dotimeout-plugin/
 */
(function($) {
  var selectors = [];

  var check_binded = false;
  var check_lock = false;
  var defaults = {
    interval: 250,
    force_process: false
  }
  var $window = $(window);

  var $prior_appeared;

  function process() {
    check_lock = false;
    for (var index = 0; index < selectors.length; index++) {
      var $appeared = $(selectors[index]).filter(function() {
        return $(this).is(':appeared');
      });

      $appeared.trigger('appear', [$appeared]);

      if ($prior_appeared) {
        
        var $disappeared = $prior_appeared.not($appeared);
        $disappeared.trigger('disappear', [$disappeared]);
      }
      $prior_appeared = $appeared;
    }
  }

  // "appeared" custom filter
  $.expr[':']['appeared'] = function(element) {
    var $element = $(element);
    if (!$element.is(':visible')) {
      return false;
    }

    var window_left = $window.scrollLeft();
    var window_top = $window.scrollTop();
    var offset = $element.offset();
    var left = offset.left;
    var top = offset.top;

    if (top + $element.height() >= window_top &&
        top - ($element.data('appear-top-offset') || 0) <= window_top + $window.height() &&
        left + $element.width() >= window_left &&
        left - ($element.data('appear-left-offset') || 0) <= window_left + $window.width()) {
      return true;
    } else {
      return false;
    }
  }

  $.fn.extend({
    // watching for element's appearance in browser viewport
    appear: function(options) {
      var opts = $.extend({}, defaults, options || {});
      var selector = this.selector || this;
      if (!check_binded) {
        var on_check = function() {
          if (check_lock) {
            return;
          }
          check_lock = true;

          setTimeout(process, opts.interval);
        };

        $(window).scroll(on_check).resize(on_check);
        check_binded = true;
      }

      if (opts.force_process) {
        setTimeout(process, opts.interval);
      }
      selectors.push(selector);
      return $(selector);
    }
  });

  $.extend({
    // force elements's appearance check
    force_appear: function() {
      if (check_binded) {
        process();
        return true;
      };
      return false;
    }
  });
})(jQuery);



/*!
 * jQuery doTimeout: Like setTimeout, but better! - v1.0 - 3/3/2010
 * http://benalman.com/projects/jquery-dotimeout-plugin/
 * 
 * Copyright (c) 2010 "Cowboy" Ben Alman
 * Dual licensed under the MIT and GPL licenses.
 * http://benalman.com/about/license/
 */

// Script: jQuery doTimeout: Like setTimeout, but better!
//
// *Version: 1.0, Last updated: 3/3/2010*
// 
// Project Home - http://benalman.com/projects/jquery-dotimeout-plugin/
// GitHub       - http://github.com/cowboy/jquery-dotimeout/
// Source       - http://github.com/cowboy/jquery-dotimeout/raw/master/jquery.ba-dotimeout.js
// (Minified)   - http://github.com/cowboy/jquery-dotimeout/raw/master/jquery.ba-dotimeout.min.js (1.0kb)
// 
// About: License
// 
// Copyright (c) 2010 "Cowboy" Ben Alman,
// Dual licensed under the MIT and GPL licenses.
// http://benalman.com/about/license/
// 
// About: Examples
// 
// These working examples, complete with fully commented code, illustrate a few
// ways in which this plugin can be used.
// 
// Debouncing      - http://benalman.com/code/projects/jquery-dotimeout/examples/debouncing/
// Delays, Polling - http://benalman.com/code/projects/jquery-dotimeout/examples/delay-poll/
// Hover Intent    - http://benalman.com/code/projects/jquery-dotimeout/examples/hoverintent/
// 
// About: Support and Testing
// 
// Information about what version or versions of jQuery this plugin has been
// tested with, what browsers it has been tested in, and where the unit tests
// reside (so you can test it yourself).
// 
// jQuery Versions - 1.3.2, 1.4.2
// Browsers Tested - Internet Explorer 6-8, Firefox 2-3.6, Safari 3-4, Chrome 4-5, Opera 9.6-10.1.
// Unit Tests      - http://benalman.com/code/projects/jquery-dotimeout/unit/
// 
// About: Release History
// 
// 1.0 - (3/3/2010) Callback can now be a string, in which case it will call
//       the appropriate $.method or $.fn.method, depending on where .doTimeout
//       was called. Callback must now return `true` (not just a truthy value)
//       to poll.
// 0.4 - (7/15/2009) Made the "id" argument optional, some other minor tweaks
// 0.3 - (6/25/2009) Initial release

(function($){
  '$:nomunge'; // Used by YUI compressor.
  
  var cache = {},
    
    // Reused internal string.
    doTimeout = 'doTimeout',
    
    // A convenient shortcut.
    aps = Array.prototype.slice;
  
  // Method: jQuery.doTimeout
  // 
  // Initialize, cancel, or force execution of a callback after a delay.
  // 
  // If delay and callback are specified, a doTimeout is initialized. The
  // callback will execute, asynchronously, after the delay. If an id is
  // specified, this doTimeout will override and cancel any existing doTimeout
  // with the same id. Any additional arguments will be passed into callback
  // when it is executed.
  // 
  // If the callback returns true, the doTimeout loop will execute again, after
  // the delay, creating a polling loop until the callback returns a non-true
  // value.
  // 
  // Note that if an id is not passed as the first argument, this doTimeout will
  // NOT be able to be manually canceled or forced. (for debouncing, be sure to
  // specify an id).
  // 
  // If id is specified, but delay and callback are not, the doTimeout will be
  // canceled without executing the callback. If force_mode is specified, the
  // callback will be executed, synchronously, but will only be allowed to
  // continue a polling loop if force_mode is true (provided the callback
  // returns true, of course). If force_mode is false, no polling loop will
  // continue, even if the callback returns true.
  // 
  // Usage:
  // 
  // > jQuery.doTimeout( [ id, ] delay, callback [, arg ... ] );
  // > jQuery.doTimeout( id [, force_mode ] );
  // 
  // Arguments:
  // 
  //  id - (String) An optional unique identifier for this doTimeout. If id is
  //    not specified, the doTimeout will NOT be able to be manually canceled or
  //    forced.
  //  delay - (Number) A zero-or-greater delay in milliseconds after which
  //    callback will be executed. 
  //  callback - (Function) A function to be executed after delay milliseconds.
  //  callback - (String) A jQuery method to be executed after delay
  //    milliseconds. This method will only poll if it explicitly returns
  //    true.
  //  force_mode - (Boolean) If true, execute that id's doTimeout callback
  //    immediately and synchronously, continuing any callback return-true
  //    polling loop. If false, execute the callback immediately and
  //    synchronously but do NOT continue a callback return-true polling loop.
  //    If omitted, cancel that id's doTimeout.
  // 
  // Returns:
  // 
  //  If force_mode is true, false or undefined and there is a
  //  yet-to-be-executed callback to cancel, true is returned, but if no
  //  callback remains to be executed, undefined is returned.
  
  $[doTimeout] = function() {
    return p_doTimeout.apply( window, [ 0 ].concat( aps.call( arguments ) ) );
  };
  
  // Method: jQuery.fn.doTimeout
  // 
  // Initialize, cancel, or force execution of a callback after a delay.
  // Operates like <jQuery.doTimeout>, but the passed callback executes in the
  // context of the jQuery collection of elements, and the id is stored as data
  // on the first element in that collection.
  // 
  // If delay and callback are specified, a doTimeout is initialized. The
  // callback will execute, asynchronously, after the delay. If an id is
  // specified, this doTimeout will override and cancel any existing doTimeout
  // with the same id. Any additional arguments will be passed into callback
  // when it is executed.
  // 
  // If the callback returns true, the doTimeout loop will execute again, after
  // the delay, creating a polling loop until the callback returns a non-true
  // value.
  // 
  // Note that if an id is not passed as the first argument, this doTimeout will
  // NOT be able to be manually canceled or forced (for debouncing, be sure to
  // specify an id).
  // 
  // If id is specified, but delay and callback are not, the doTimeout will be
  // canceled without executing the callback. If force_mode is specified, the
  // callback will be executed, synchronously, but will only be allowed to
  // continue a polling loop if force_mode is true (provided the callback
  // returns true, of course). If force_mode is false, no polling loop will
  // continue, even if the callback returns true.
  // 
  // Usage:
  // 
  // > jQuery('selector').doTimeout( [ id, ] delay, callback [, arg ... ] );
  // > jQuery('selector').doTimeout( id [, force_mode ] );
  // 
  // Arguments:
  // 
  //  id - (String) An optional unique identifier for this doTimeout, stored as
  //    jQuery data on the element. If id is not specified, the doTimeout will
  //    NOT be able to be manually canceled or forced.
  //  delay - (Number) A zero-or-greater delay in milliseconds after which
  //    callback will be executed. 
  //  callback - (Function) A function to be executed after delay milliseconds.
  //  callback - (String) A jQuery.fn method to be executed after delay
  //    milliseconds. This method will only poll if it explicitly returns
  //    true (most jQuery.fn methods return a jQuery object, and not `true`,
  //    which allows them to be chained and prevents polling).
  //  force_mode - (Boolean) If true, execute that id's doTimeout callback
  //    immediately and synchronously, continuing any callback return-true
  //    polling loop. If false, execute the callback immediately and
  //    synchronously but do NOT continue a callback return-true polling loop.
  //    If omitted, cancel that id's doTimeout.
  // 
  // Returns:
  // 
  //  When creating a <jQuery.fn.doTimeout>, the initial jQuery collection of
  //  elements is returned. Otherwise, if force_mode is true, false or undefined
  //  and there is a yet-to-be-executed callback to cancel, true is returned,
  //  but if no callback remains to be executed, undefined is returned.
  
  $.fn[doTimeout] = function() {
    var args = aps.call( arguments ),
      result = p_doTimeout.apply( this, [ doTimeout + args[0] ].concat( args ) );
    
    return typeof args[0] === 'number' || typeof args[1] === 'number'
      ? this
      : result;
  };
  
  function p_doTimeout( jquery_data_key ) {
    var that = this,
      elem,
      data = {},
      
      // Allows the plugin to call a string callback method.
      method_base = jquery_data_key ? $.fn : $,
      
      // Any additional arguments will be passed to the callback.
      args = arguments,
      slice_args = 4,
      
      id        = args[1],
      delay     = args[2],
      callback  = args[3];
    
    if ( typeof id !== 'string' ) {
      slice_args--;
      
      id        = jquery_data_key = 0;
      delay     = args[1];
      callback  = args[2];
    }
    
    // If id is passed, store a data reference either as .data on the first
    // element in a jQuery collection, or in the internal cache.
    if ( jquery_data_key ) { // Note: key is 'doTimeout' + id
      
      // Get id-object from the first element's data, otherwise initialize it to {}.
      elem = that.eq(0);
      elem.data( jquery_data_key, data = elem.data( jquery_data_key ) || {} );
      
    } else if ( id ) {
      // Get id-object from the cache, otherwise initialize it to {}.
      data = cache[ id ] || ( cache[ id ] = {} );
    }
    
    // Clear any existing timeout for this id.
    data.id && clearTimeout( data.id );
    delete data.id;
    
    // Clean up when necessary.
    function cleanup() {
      if ( jquery_data_key ) {
        elem.removeData( jquery_data_key );
      } else if ( id ) {
        delete cache[ id ];
      }
    };
    
    // Yes, there actually is a setTimeout call in here!
    function actually_setTimeout() {
      data.id = setTimeout( function(){ data.fn(); }, delay );
    };
    
    if ( callback ) {
      // A callback (and delay) were specified. Store the callback reference for
      // possible later use, and then setTimeout.
      data.fn = function( no_polling_loop ) {
        
        // If the callback value is a string, it is assumed to be the name of a
        // method on $ or $.fn depending on where doTimeout was executed.
        if ( typeof callback === 'string' ) {
          callback = method_base[ callback ];
        }
        
        callback.apply( that, aps.call( args, slice_args ) ) === true && !no_polling_loop
          
          // Since the callback returned true, and we're not specifically
          // canceling a polling loop, do it again!
          ? actually_setTimeout()
          
          // Otherwise, clean up and quit.
          : cleanup();
      };
      
      // Set that timeout!
      actually_setTimeout();
      
    } else if ( data.fn ) {
      // No callback passed. If force_mode (delay) is true, execute the data.fn
      // callback immediately, continuing any callback return-true polling loop.
      // If force_mode is false, execute the data.fn callback immediately but do
      // NOT continue a callback return-true polling loop. If force_mode is
      // undefined, simply clean up. Since data.fn was still defined, whatever
      // was supposed to happen hadn't yet, so return true.
      delay === undefined ? cleanup() : data.fn( delay === false );
      return true;
      
    } else {
      // Since no callback was passed, and data.fn isn't defined, it looks like
      // whatever was supposed to happen already did. Clean up and quit!
      cleanup();
    }
    
  };
  
})(jQuery);




//CSS3 Animate-it
$('.animatedParent').appear();
$('.animatedClick').click(function(){
  var target = $(this).attr('data-target');

  
  if($(this).attr('data-sequence') != undefined){
    var firstId = $("."+target+":first").attr('data-id-sequence');
    var lastId = $("."+target+":last").attr('data-id-sequence');
    var number = firstId;

    //Add or remove the class
    if($("."+target+"[data-id-sequence="+ number +"]").hasClass('go')){
      $("."+target+"[data-id-sequence="+ number +"]").addClass('goAway');
      $("."+target+"[data-id-sequence="+ number +"]").removeClass('go');
    }else{
      $("."+target+"[data-id-sequence="+ number +"]").addClass('go');
      $("."+target+"[data-id-sequence="+ number +"]").removeClass('goAway');
    }
    number ++;
    delay = Number($(this).attr('data-sequence'));
    $.doTimeout(delay, function(){
      console.log(lastId);
      
      //Add or remove the class
      if($("."+target+"[data-id-sequence="+ number +"]").hasClass('go')){
        $("."+target+"[data-id-sequence="+ number +"]").addClass('goAway');
        $("."+target+"[data-id-sequence="+ number +"]").removeClass('go');
      }else{
        $("."+target+"[data-id-sequence="+ number +"]").addClass('go');
        $("."+target+"[data-id-sequence="+ number +"]").removeClass('goAway');
      }

      //increment
      ++number;

      //continute looping till reached last ID
      if(number <= lastId){return true;}
    });
  }else{
    if($('.'+target).hasClass('go')){
      $('.'+target).addClass('goAway');
      $('.'+target).removeClass('go');
    }else{
      $('.'+target).addClass('go');
      $('.'+target).removeClass('goAway');
    }
  } 
});

$(document.body).on('appear', '.animatedParent', function(e, $affected){
  var ele = $(this).find('.animated');
  var parent = $(this);
  

  if(parent.attr('data-sequence') != undefined){
    
    var firstId = $(this).find('.animated:first').attr('data-id-sequence');
    var number = firstId;
    var lastId = $(this).find('.animated:last').attr('data-id-sequence');

    $(parent).find(".animated[data-id-sequence="+ number +"]").addClass('go');
    number ++;
    delay = Number(parent.attr('data-sequence'));

    $.doTimeout(delay, function(){
      $(parent).find(".animated[data-id-sequence="+ number +"]").addClass('go');
      ++number;
      if(number <= lastId){return true;}
    });
  }else{
    ele.addClass('go');
  }
  
});

 $(document.body).on('disappear', '.animatedParent', function(e, $affected) {
  if(!$(this).hasClass('animateOnce')){
    $(this).find('.animated').removeClass('go');
   }
 });

 $(window).on('load',function(){
  //$.force_appear();
 });

"use strict";var home=function(){var elems={start_section:$(".start"),start_spacer:$(".start__spacer"),start_content:$(".start__content"),intro_swiper:$(".intro").find(".swiper-container"),contact_comment_button:$("#home-contact-comment-button"),contact_form:$("#contact-form"),contact_form_button:$("#contact-form-button"),contact_form_success:$("#contact-form-success"),contact_form_error:$("#contact-form-error")};var SM={controller:false};var start_content_height=$(".start__content").outerHeight()+85;var start_not_has_full_height=windowHeight-85<start_content_height;var tl_start;function startHeight(){if(start_not_has_full_height||isMobile){$(".start").css("min-height",start_content_height);$("#home-start-spacer").addClass("hide");$("#home-start").addClass("pos-r")}else{$(".start").removeAttr("style");$("#home-start-spacer").removeClass("hide");$("#home-start").removeClass("pos-r")}}return{startAnimation:function startAnimation(){var scene=document.getElementById("start-scene");var parallaxInstance=new Parallax(scene);tl_start=new TimelineMax().fromTo("#start-scene-bg-image",2,{alpha:0},{alpha:1}).fromTo("#start-scene-bg-image",2.5,{y:"20%"},{y:"0%"},"-=2").fromTo(".start-scene-three-image",2.5,{alpha:0,y:"35%"},{alpha:1,y:"0%"},"-=2.5").fromTo("#start-logo",1.25,{alpha:0,scale:1.15},{alpha:1,scale:1,ease:Sine.easeOut},"-=0.75").fromTo("#start-text",1,{alpha:0,y:"-10%"},{alpha:1,y:"0%",ease:Sine.easeOut},"-=0.35").fromTo("#start-image",1,{alpha:0,scale:0.7},{alpha:1,scale:1,ease:Power2.easeOut},"-=0.5").fromTo("#sd-container",1,{alpha:0},{alpha:1},"-=0.5")},startSM:function startSM(){if(!start_not_has_full_height&&windowWidth>1024&&!isMobile){SM.controller=new ScrollMagic.Controller;new ScrollMagic.Scene({duration:"100%",triggerElement:"#home-start-spacer",triggerHook:"onLeave"}).setTween(TweenMax.to(".bg-layer__inner",1,{scale:0.9})).addTo(SM.controller);new ScrollMagic.Scene({duration:"50%",triggerElement:"#home-start-spacer",triggerHook:"onLeave"}).setTween(TweenMax.to("#home-start-content",1,{scale:0.75,opacity:0})).addTo(SM.controller);$($(".about__item")).each(function(index,element){new ScrollMagic.Scene({duration:$(window).height()*2,triggerElement:element,triggerHook:"onEnter"}).setTween(TweenMax.fromTo($(element).find(".about__item-img"),1,{y:"15%"},{y:"-15%"})).addTo(SM.controller)})}},kitchen:function kitchen(){if(!isMobile){var scene=document.getElementById("home-kitchen-scene");var parallaxInstance=new Parallax(scene)}},intro:function intro(){var swiper_top=new Swiper("#swiper-intro-top",{slidesPerView:1,grabcursor:true,loop:true,spaceBetween:0,navigation:{nextEl:"#swiper-intro-top .swiper-button-next",prevEl:"#swiper-intro-top .swiper-button-prev"}});var swiper_bottom=new Swiper("#swiper-intro-bottom",{slidesPerView:3,spaceBetween:17,loop:false,navigation:{nextEl:"#swiper-intro-bottom .swiper-button-next",prevEl:"#swiper-intro-bottom .swiper-button-prev"},breakpoints:{768:{slidesPerView:2,loop:true},400:{slidesPerView:1,loop:true}}})},rapidines:function rapidines(){new Swiper(".rapidines__swiper .swiper-container",{autoplay:true,slidesPerView:1,speed:1000,centeredSlides:true,loop:true})},granja:function granja(){if(!isMobile){var scene=document.getElementById("granja-scene");var parallaxInstance=new Parallax(scene)}},contact:function contact(){elems.contact_comment_button.click(function(){$("#name").focus()});var swiper=new Swiper("#home-contact-swiper",{effect:"fade",slidesPerView:1,speed:3000,allowTouchMove:false,autoplay:{delay:8000,disableOnInteraction:false}});
elems.contact_form.validate({rules:{name:{required:true,minlength:2},tel:{required:true,digits:true,minlength:10},mail:{email:true,required:true},location:{required:true},message:{required:true,minlength:25}},messages:{name:{required:"Campo requerido",minlength:"Nombre no v\xE1lido"},tel:{required:"Campo requerido",digits:"N\xFAmero telef\xF3nico no v\xE1lido",minlength:"Ingresa tu n\xFAmero a 10 digitos"},mail:{email:"Email no v\xE1lido",required:"Campo requerido"},location:{required:"Selecciona una ubicaci\xF3n"},message:{required:"Campo requerido",minlength:"Por favor agrega m\xE1s detalles"}},errorPlacement:function errorPlacement(error,element){error.insertAfter($(element).parent())},submitHandler:function submitHandler(form){var verify_captcha=grecaptcha.getResponse();if(verify_captcha.length==0){elems.contact_form_error.removeClass("hide")}else{data={name:form.name.value,tel:form.tel.value,mail:form.mail.value,sendto:form.sendto.value,message:form.message.value};$.ajax({type:"post",url:"/send-contact",data:data,success:function success(response){console.log(response);elems.contact_form_error.addClass("hide");elems.contact_form_button.prop("disabled",true).addClass("disabled").text("Enviado");elems.contact_form.trigger("reset");elems.contact_form_success.removeClass("hide")}})}}})},cv:function cv(){$("#button-lb-solicitud").click(function(){$("html, body").addClass("no-scroll");$("#lb-solicitud").addClass("open")});
$(".lb__close-btn").click(function(){$("html, body").removeClass("no-scroll");$("#lb-solicitud").removeClass("open")});$("#file_cv").change(function(){var file=this.files[0];if(file!=undefined){$("#file_cv-error").remove();$("#lb-file-name").text(file.name).removeClass("hide")}});$("#form-solicitud").validate({ignore:[],rules:{name:{required:true,minlength:2},mail:{required:true,email:true},tel:{required:true,minlength:10,digits:true},location:"required",file_cv:{required:true,extension:"pdf"}},messages:{name:{required:"Campo requerido",minlength:"Escribe un nombre v\xE1lido"},mail:{required:"Campo requerido",email:"Correo no v\xE1lido"},tel:{required:"Campo requerido",minlength:"Escribe tu tel\xE9fono a 10 digitos",digits:"Tel\xE9fono no v\xE1lido"},location:"Campo requerido",file_cv:{required:"Campo requerido",extension:"Formato PDF no v\xE1lido"}},errorPlacement:function errorPlacement(error,element){error.insertAfter($(element).parent())},submitHandler:function submitHandler(form){$("#lb-solicitud-submit").text("cargando").addClass("disabled");$.ajax({method:"post",data:new FormData(form),url:"send-solicitud",contentType:false,cache:false,processData:false,success:function success(response){if(response){$("#form-solicitud").find(".form__field").remove();$("#lb-solicitud-success").removeClass("hide");$("#lb-solicitud-submit").remove()}}})}});$.validator.addMethod("filesize",function(value,element,param){return this.optional(element)||element.files[0].size<=param},"El tama\xF1o del archivo debe ser menor que 3MB");jQuery.validator.addMethod("extension",function(value,element,param){param=typeof param==="string"?param.replace(/,/g,"|"):"png|jpe?g|gif";return this.optional(element)||value.match(new RegExp(".("+param+")$","i"))},"Please enter a value with a valid extension.")},initSM:function initSM(){this.startSM()},cleanSM:function cleanSM(){if(!start_not_has_full_height&&windowWidth>1024&&!isMobile)SM.controller=SM.controller.destroy(true)},$:elems,init:function init(){if(!isMobile){this.startAnimation();this.kitchen()}this.intro();this.rapidines();this.granja();this.contact();this.cv();this.initSM()},resize:function resize(){start_content_height=elems.start_content.outerHeight()+85;start_not_has_full_height=windowHeight-85<start_content_height;startHeight();this.cleanSM();this.initSM()},startHeight:startHeight,window_loaded:function window_loaded(){startHeight()}}}();$(document).ready(function(){home.init();home.window_loaded();util.adjustVideo("#player");$("#loading").fadeOut();var lazyImages=[].slice.call(document.querySelectorAll(".lazy > source"));lazyImages.forEach(function(lazyImage){lazyImage.srcset=lazyImage.dataset.srcset;lazyImage.nextElementSibling.srcset=lazyImage.dataset.srcset;lazyImage.nextElementSibling.classList.add("fade-in");lazyImage.parentElement.classList.remove("lazy")})});$(window).on("load",function(){animator.init()});$(window).resize(function(){if($("section.home").length){util.adjustVideo("#player");home.resize()}});
