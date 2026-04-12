<script type='systemjs-importmap'  src='/import-map-f2265b1e40.js' ></script>
<script src='/sys_24-35b03cbf6d.js'></script>
<script>
    System["import"]("/js/components/cms/index.js").then(function(module) {
        var exportName = module.default ? "default" : "process";
        var startHandler = function() {
            module[exportName].start();
        };

        // DOM content loaded event might be fired already, this is safest way
        if (document.readyState !== 'loading') {
            startHandler();
        } else {
            document.addEventListener('DOMContentLoaded', startHandler);
        }
    })["catch"](function(err) {
        console.error(err.message, err.stack);
    });
</script>
<div data-js-consent-lib='{"consentLibraryId":"7a2005f2-5cf6-4a56-a809-fff576619514"}'></div>
{{-- <script src='/cookieConsent-4e0c9ecfe8.js' defer></script> --}}
<link rel="stylesheet" media="print" href="/app-23355c731e.deferred.css" onload="this.media='all'">
<div
    data-js-analytics-wrapper='{"debugMode":"","hightouchWriteKey":"212d13ddfb9ecda71e161a574f088e8685ba3b62ebc5b91fe91ccfca20d6ad0c","hightouchApiHost":"ht-proxy.analytics.pond5.com","awGtmId":"GTM-ML7LRQS","initialData":{"user":{"id":"","isActive":"false","isImpersonated":false,"status":"guest","user_id":""},"page":{"applicationName":"pond5","currentUrl":"http:\/\/www.pond5.com\/stock-footage\/","environment":"production","originalUrl":"http:\/\/www.pond5.com\/stock-footage\/","pageLanguage":"en","pageType":"footage-landing-page","referringUrl":"","site":"pond5"},"visit":{"geoLocationCountryCode":"KE","parameters":{"r":"stock-footage\/"},"site":"www.pond5.com","userIp":"154.159.252.179"},"title":"Royalty-Free Stock Videos, 4K & HD Stock Footage | Pond5"},"events":{"58efc2e547cd8d797bbdaae838d9cb04":{"eventName":"experimentViewed","eventData":{"experiment_id":"p5mk-362-aa-test-verification","variation_id":"1","is_bot":false}},"7bfbda63567d69921c9602758dfce235":{"eventName":"experimentViewed","eventData":{"experiment_id":"p5mk-362-aa-test-verification-uuid","variation_id":"0","is_bot":false}},"ab61d5ab49a047c217d5bb7674cb670e":{"eventName":"experimentViewed","eventData":{"experiment_id":"p5mk-1370-aa-test-verification-phase-3","variation_id":"1","is_bot":false}}},"sendPageViewedEvent":true}'>
</div>
<!-- Start of LiveAgent integration script: Invitations -->
{{-- <script type="text/javascript">
    (function(d, src, c) {
        var t = d.scripts[d.scripts.length - 1],
            s = d.createElement('script');
        s.id = 'la_x2s6df8d';
        s.defer = true;
        s.src = src;
        s.onload = s.onreadystatechange = function() {
            var rs = this.readyState;
            if (rs && (rs != 'complete') && (rs != 'loaded')) {
                return;
            }
            c(this);
        };
        t.parentElement.insertBefore(s, t.nextSibling);
    })(document,
        'https://thecircleviews.ladesk.com/scripts/track.js',
        function(e) {});
</script> --}}
<!-- End of LiveAgent integration script -->

<!-- Start of LiveAgent integration script: Chat button: Rolling circle animated button 12 -->



<!--Start of Tawk.to Script-->

<!--End of Tawk.to Script-->


<script src="{{ asset('jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('jquery.countdown.min.js') }}"></script>



{{-- <script>
    $('[data-countdown]').each(function() {
        var $this = $(this),
            finalDate = $(this).data('countdown');
        $this.countdown(finalDate, function(event) {
            $this.html(event.strftime('%H:%M:%S'));
        });
    });
</script> --}}



<script>
    navigator.serviceWorker.register("/sw.js");

    document.addEventListener('DOMContentLoaded', async () => {

    });

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding)
            .replace(/-/g, '+')
            .replace(/_/g, '/');

        const rawData = atob(base64);
        return new Uint8Array([...rawData].map(char => char.charCodeAt(0)));
    }

    async function subscribeUser() {
        const registration = await navigator.serviceWorker.ready;
        console.log('ready');

        const permission = await Notification.requestPermission();
        if (permission !== 'granted') {
            return;
        }

        const subscription = await registration.pushManager.subscribe({
            userVisibleOnly: true,
            applicationServerKey: urlBase64ToUint8Array("{{ config('vapid.public_key') }}")
        });

        console.log('Subscription:', subscription);

        axios.post('/set-web-push-token', {
            'sw': subscription
        });
    }

    window.subscribeUser = subscribeUser;
</script>
