// Asks before a visit is counted. Nothing is fetched from Google and no cookie is set until the
// reader says yes, and a no is remembered exactly as long as a yes.
const STORAGE_KEY = 'erdetspam.consent';
// The authorities' guidance suggests asking again about once a year, whatever the answer was.
const REMEMBER_MS = 365 * 24 * 60 * 60 * 1000;

const SAID = {
    yes: 'Du har sagt ja til, at vi tæller dit besøg.',
    no: 'Du har sagt nej til, at vi tæller dit besøg.',
};

const banner = document.querySelector('[data-consent]');

if (banner) {
    const id = banner.dataset.analyticsId;
    const title = banner.querySelector('[data-consent-title]');
    const current = banner.querySelector('[data-consent-current]');
    const footer = document.querySelector('[data-consent-footer]');
    const state = document.querySelector('[data-consent-state]');
    const opener = document.querySelector('[data-consent-open]');
    let loaded = false;
    let returnTo = null;

    const savedAnswer = () => {
        try {
            const saved = JSON.parse(localStorage.getItem(STORAGE_KEY));

            return saved && SAID[saved.answer] && Date.now() - saved.at < REMEMBER_MS ? saved.answer : null;
        } catch {
            return null;
        }
    };

    const remember = (answer) => {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify({ answer, at: Date.now() }));
        } catch {
            // A browser that refuses to store the answer is simply asked again on the next page.
        }
    };

    // Analytics puts its cookies on the widest domain it can, so they are removed there as well.
    const forgetCookies = () => {
        const labels = location.hostname.split('.');
        const domains = ['', ...labels.map((_, index) => labels.slice(index).join('.'))];

        document.cookie.split(';').map((cookie) => cookie.split('=')[0].trim()).filter((name) => name.startsWith('_ga')).forEach((name) => {
            domains.forEach((domain) => {
                document.cookie = `${name}=; Max-Age=0; path=/${domain ? `; domain=${domain}` : ''}`;
            });
        });
    };

    const startCounting = () => {
        window[`ga-disable-${id}`] = false;

        if (loaded) {
            window.gtag('consent', 'update', { analytics_storage: 'granted' });

            return;
        }

        loaded = true;
        window.dataLayer = window.dataLayer || [];
        // Google's tag reads the arguments object itself, so this cannot be an arrow function.
        window.gtag = function gtag() {
            window.dataLayer.push(arguments);
        };

        // The yes is for counting visits. It is never a yes to advertising.
        window.gtag('consent', 'default', {
            ad_storage: 'denied',
            ad_user_data: 'denied',
            ad_personalization: 'denied',
            analytics_storage: 'granted',
        });
        window.gtag('set', 'allow_google_signals', false);
        window.gtag('set', 'allow_ad_personalization_signals', false);
        window.gtag('js', new Date());
        window.gtag('config', id);

        const script = document.createElement('script');
        script.async = true;
        script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(id)}`;
        document.head.append(script);
    };

    const stopCounting = () => {
        window[`ga-disable-${id}`] = true;

        if (loaded) {
            window.gtag('consent', 'update', { analytics_storage: 'denied' });
        }

        forgetCookies();
    };

    const tell = (answer) => {
        state.textContent = answer ? SAID[answer] : '';
    };

    // The question lies over the foot of the window. The page gets that much room below its
    // last line, so the foot of the page can still be read by someone who has not answered.
    const fit = () => {
        document.body.style.paddingBottom = banner.hidden ? '' : `${banner.offsetHeight}px`;
    };

    const show = (visible) => {
        banner.hidden = !visible;
        fit();
    };

    // The text wraps differently when the window changes, and so the height changes with it.
    new ResizeObserver(fit).observe(banner);

    banner.querySelectorAll('[data-consent-answer]').forEach((button) => {
        button.addEventListener('click', () => {
            const answer = button.dataset.consentAnswer;

            remember(answer);
            tell(answer);
            show(false);

            if (answer === 'yes') {
                startCounting();
            } else {
                stopCounting();
            }

            returnTo?.focus();
            returnTo = null;
        });
    });

    // Taking the answer back must be as easy as giving it: one press at the foot of every page.
    opener.addEventListener('click', () => {
        const answer = savedAnswer();

        current.textContent = answer ? `${SAID[answer]} Du kan vælge igen her.` : '';
        current.hidden = !answer;
        show(true);
        returnTo = opener;
        title.focus();
    });

    const answer = savedAnswer();

    footer.hidden = false;
    tell(answer);

    if (answer === 'yes') {
        startCounting();
    } else {
        // No yes that still holds means no cookies, also when a yes has run out after a year.
        forgetCookies();
        show(answer === null);
    }
}
