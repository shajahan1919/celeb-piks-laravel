(function ($) {
    if (!$ || !$.fn.slick) return;
    $('[data-celeb-carousel], [data-celeb-trending], [data-celeb-article-slider]').each(function () {
        var $el = $(this);
        if ($el.hasClass('slick-initialized') || !$el.children().length) return;
        var count = $el.is('[data-celeb-article-slider]') ? 1 : 3;
        $el.slick({slidesToShow: count, slidesToScroll: 1, infinite: false, arrows: !$el.is('[data-celeb-trending]'), responsive: [{breakpoint: 991, settings:{slidesToShow: Math.min(count,2)}},{breakpoint: 767, settings:{slidesToShow:1}}]});
    });
})(window.jQuery);
(function($){if(!$ || !$.fn.slick)return; $('[data-cp-slides]').each(function(){var el=$(this), n=Number(el.attr('data-cp-slides'));if(el.hasClass('slick-initialized')||!el.children().length)return;el.slick({slidesToShow:n,slidesToScroll:1,infinite:false,arrows:true,responsive:[{breakpoint:992,settings:{slidesToShow:Math.min(n,2)}},{breakpoint:576,settings:{slidesToShow:1}}]});});})(window.jQuery);

(function($){if(!$ || !$.fn.slick)return; $(".cp-trending-nav button").on("click",function(){var el=$(this).closest(".row").find("[data-celeb-trending]");if(el.hasClass("slick-initialized"))el.slick($(this).hasClass("cp-trend-prev")?"slickPrev":"slickNext");});})(window.jQuery);
