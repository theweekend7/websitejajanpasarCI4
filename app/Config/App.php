<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    /**
     * Base URL
     */
    public string $baseURL = 'http://localhost:8080/';

    /**
     * Allowed Hostnames
     */
    public array $allowedHostnames = [];

    /**
     * Index File
     */
    public string $indexPage = '';

    /**
     * URI Protocol
     */
    public string $uriProtocol = 'REQUEST_URI';

    /**
     * Default Locale
     */
    public string $defaultLocale = 'id';

    /**
     * Negotiate Locale
     */
    public bool $negotiateLocale = false;

    /**
     * Supported Locales
     */
    public array $supportedLocales = ['id', 'en'];

    /**
     * Application Timezone
     */
    public string $appTimezone = 'Asia/Jakarta';

    /**
     * Default Character Set
     */
    public string $charset = 'UTF-8';

    /**
     * Force Global Secure Requests
     */
    public bool $forceGlobalSecureRequests = false;

    /**
     * Session Driver
     */
    public string $sessionDriver = 'CodeIgniter\Session\Handlers\FileHandler';

    /**
     * Session Cookie Name
     */
    public string $sessionCookieName = 'ci_session';

    /**
     * Session Expiration
     */
    public int $sessionExpiration = 7200;

    /**
     * Session Save Path
     */
    public string $sessionSavePath = WRITEPATH . 'session';

    /**
     * Session Match IP
     */
    public bool $sessionMatchIP = false;

    /**
     * Session Time to Update
     */
    public int $sessionTimeToUpdate = 300;

    /**
     * Session Regenerate Destroy
     */
    public bool $sessionRegenerateDestroy = false;

    /**
     * Cookie Prefix
     */
    public string $cookiePrefix = '';

    /**
     * Cookie Domain
     */
    public string $cookieDomain = '';

    /**
     * Cookie Path
     */
    public string $cookiePath = '/';

    /**
     * Cookie Secure
     */
    public bool $cookieSecure = false;

    /**
     * Cookie HTTPOnly
     */
    public bool $cookieHTTPOnly = false;

    /**
     * Cookie SameSite
     */
    public ?string $cookieSameSite = 'Lax';

    /**
     * Reverse Proxy IPs
     */
    public array $proxyIPs = [];

    /**
     * CSRF Token Name
     */
    public string $CSRFTokenName = 'csrf_token_name';

    /**
     * CSRF Header Name
     */
    public string $CSRFHeaderName = 'X-CSRF-TOKEN';

    /**
     * CSRF Cookie Name
     */
    public string $CSRFCookieName = 'csrf_cookie_name';

    /**
     * CSRF Expire
     */
    public int $CSRFExpire = 7200;

    /**
     * CSRF Regenerate
     */
    public bool $CSRFRegenerate = true;

    /**
     * CSRF Redirect
     */
    public bool $CSRFRedirect = false;

    /**
     * CSRF SameSite
     */
    public string $CSRFSameSite = 'Lax';

    /**
     * Content Security Policy
     */
    public bool $CSPEnabled = false;
}
