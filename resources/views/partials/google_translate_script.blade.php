<style>
    /* AGGRESSIVELY HIDE THE GOOGLE TOP BAR */
    .goog-te-banner-frame,
    .goog-te-banner-frame.skiptranslate,
    iframe.goog-te-banner-frame,
    iframe[name="goog-te-banner-frame"],
    #goog-gt-tt {
        display: none !important;
        visibility: hidden !important;
        height: 0 !important;
        width: 0 !important;
        opacity: 0 !important;
        pointer-events: none !important;
        z-index: -1000 !important;
    } 
    
    body {
        top: 0px !important; 
        position: static !important;
    }
    
    /* HIDE the Google Select Element */
    #google_translate_element {
        display: none;
    }

    /* HIDE Tooltips & Popups */
    .goog-tooltip, 
    .goog-tooltip:hover {
        display: none !important;
    }
    
    .goog-text-highlight {
        background-color: transparent !important;
        border: none !important; 
        box-shadow: none !important;
    }

    /* Cleanup generic Google classes */
    .goog-te-gadget-icon, 
    .goog-te-gadget-simple { 
        display: none !important; 
    }
</style>

<div id="google_translate_element"></div>

<script>
// FORCE HIDDEN: Keep trying to hide the banner and reset body top
// This is necessary because Google sometimes re-injects styles
(function() {
    var intervalId = setInterval(function() {
        var banner = document.querySelector('.goog-te-banner-frame');
        var bannerIframe = document.querySelector('iframe[name="goog-te-banner-frame"]');
        
        if (banner) {
            banner.style.display = 'none';
            banner.style.visibility = 'hidden';
            banner.style.height = '0';
        }
        
        if (bannerIframe) {
            bannerIframe.style.display = 'none';
            bannerIframe.style.visibility = 'hidden';
            bannerIframe.style.height = '0';
        }

        if (document.body.style.top !== '0px') {
            document.body.style.top = '0px';
            document.body.style.position = 'static';
        }
    }, 100); 

    // Stop checking after 10 seconds to save resources (usually loads by then)
    setTimeout(function() {
        clearInterval(intervalId);
    }, 10000);
})();
</script>

<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: 'id', 
    includedLanguages: 'id,en,ja', 
    autoDisplay: false
  }, 'google_translate_element');
}

// Function to set the Google Cookie and Reload
function changeLanguage(lang) {
    var cookieValue = '/auto/' + lang;
    document.cookie = 'googtrans=' + cookieValue + '; path=/; domain=' + window.location.hostname;
    document.cookie = 'googtrans=' + cookieValue + '; path=/';
    
    // Also set our local session cookie via route
    fetch("{{ route('lang.switch', ':locale') }}".replace(':locale', lang))
        .then(() => {
             window.location.reload(); 
        });
}

document.addEventListener('DOMContentLoaded', function() {
    // 1. Check what the Server thinks the language is (from IP or Session)
    var serverLocale = "{{ app()->getLocale() }}"; // e.g., 'ja', 'id', 'en'
    
    // 2. Check what Google thinks the language is (from Cookie)
    var cookies = document.cookie.split(';');
    var googleCookie = '';
    
    for(var i=0; i < cookies.length; i++) {
        var c = cookies[i].trim();
        if (c.indexOf('googtrans=') == 0) {
            googleCookie = c.substring('googtrans='.length, c.length);
        }
    }
    
    // 3. Logic: If Server Locale != Google Cookie, Force Sync
    // Google Cookie format is usually '/auto/en' or '/id/en'
    
    var expectedCookie = '/auto/' + serverLocale;
    
    // Match logic: Check if the cookie ENDS with the server locale
    // e.g. cookie '/auto/ja' should match server 'ja'
    var googleLangCode = '';
    if(googleCookie) {
        var parts = googleCookie.split('/');
        if(parts.length > 0) googleLangCode = parts[parts.length - 1]; // get 'ja' from '/auto/ja'
    }

    // IF mismatch, Auto-Set and Reload
    // Only do this if we are NOT already on the correct language
    if (googleLangCode !== serverLocale) {
        // Prevent infinite loops: if cookie is empty, or different.
        // But we must be careful. If user manually switched, session should be updated.
        // Since SetLocale Middleware runs first, 'serverLocale' IS the source of truth for the user's preference/IP.
        
        console.log('Syncing Google Translate to Server Locale: ' + serverLocale);
        
        var cookieValue = '/auto/' + serverLocale;
        document.cookie = 'googtrans=' + cookieValue + '; path=/; domain=' + window.location.hostname;
        document.cookie = 'googtrans=' + cookieValue + '; path=/';
        
        // Reload to apply translation
        window.location.reload();
    }
});
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
