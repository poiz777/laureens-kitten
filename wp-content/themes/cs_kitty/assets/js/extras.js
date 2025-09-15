(function($){
    $(document).ready(function() {
        const  searchBtn = $('.search-box .wp-block-search .wp-block-search__inside-wrapper .wp-block-search__button');
        
        const addSearchIconToSearchButton = () => {
            const btnLabel = searchBtn.text();
            searchBtn.html(`
                <span class='search-lbl-box'>
                  <i class="fa fa-search fa-2x search-lbl-box__icon"></i>
                  <span class="search-lbl-box__text">${btnLabel}</span>
                </span>
            `);
        };
        const doSomeOtherWork = ( ...args ) => {
            console.log(`Doing Some Other Work...`);
            console.log({args});
        };
        
        (function init() {
            addSearchIconToSearchButton();
            doSomeOtherWork({arg1: 'print me out', arg2: 'me too'})
        })()
    });
})(jQuery);
