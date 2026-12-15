<?php

use App\Providers\NativeAppServiceProvider;

return [
    /**
     * The version of your app.
     * It is used to determine if the app needs to be updated.
     * Increment this value every time you release a new version of your app.
     */
    'version' => env('NATIVEPHP_APP_VERSION', json_decode(file_get_contents(base_path('composer.json')), true)['version']),

    /**
     * The ID of your application. This should be a unique identifier
     * usually in the form of a reverse domain name.
     * For example: com.nativephp.app
     */
    'app_id' => env('NATIVEPHP_APP_ID', 'com.imetoffline.app'),

    /**
     * If your application allows deep linking, you can specify the scheme
     * to use here. This is the scheme that will be used to open your
     * application from within other applications.
     * For example: "nativephp"
     *
     * This would allow you to open your application using a URL like:
     * nativephp://some/path
     */
    'deeplink_scheme' => env('NATIVEPHP_DEEPLINK_SCHEME'),

    /**
     * The author of your application.
     */
    'author' => env('NATIVEPHP_APP_AUTHOR', 'Marelli Andrea, Politopoulos Panagiotis'),

    /**
     * The copyright notice for your application.
     */
    'copyright' => env('NATIVEPHP_APP_COPYRIGHT', 'Copyright (C) 2026 European Union'),

    /**
     * The description of your application.
     */
    'description' => env('NATIVEPHP_APP_DESCRIPTION', 'Integrated Management Effectiveness Tool'),

    /**
     * The Website of your application.
     */
    'website' => env('NATIVEPHP_APP_WEBSITE', 'https://github.com/imettool'),

    /**
     * The repository information used by electron-builder when publishing.
     * Only needed when electron-builder cannot detect it from .git/config.
     */
    'repository' => [
        'type' => env('NATIVEPHP_REPOSITORY_TYPE', 'git'),
        'url' => env('NATIVEPHP_REPOSITORY_URL'),
    ],

    /**
     * The default service provider for your application. This provider
     * takes care of bootstrapping your application and configuring
     * any global hotkeys, menus, windows, etc.
     */
    'provider' => NativeAppServiceProvider::class,

    /**
     * A list of environment keys that should be removed from the
     * .env file when the application is bundled for production.
     * You may use wildcards to match multiple keys.
     */
    'cleanup_env_keys' => [
        'AWS_*',
        'AZURE_*',
        'GITHUB_*',
        'COMPOSER_*',
        'VITE_APP_*',
        'DO_SPACES_*',
        '*_SECRET',
        'BIFROST_*',
        'NATIVEPHP_UPDATER_PATH',
        'NATIVEPHP_APPLE_ID',
        'NATIVEPHP_APPLE_ID_PASS',
        'NATIVEPHP_APPLE_TEAM_ID',
        'NATIVEPHP_AZURE_PUBLISHER_NAME',
        'NATIVEPHP_AZURE_ENDPOINT',
        'NATIVEPHP_AZURE_CERTIFICATE_PROFILE_NAME',
        'NATIVEPHP_AZURE_CODE_SIGNING_ACCOUNT_NAME',
    ],

    /**
     * A list of files and folders that should be removed from the
     * final app before it is bundled for production.
     * You may use glob / wildcard patterns here.
     */
    'cleanup_exclude_files' => [
        'build',
        'temp',
        'content',
        'node_modules',
        '_ide_helper.php',
        '.phpstorm.meta.php',

        // Dev-only sample data: production users upload the WDPA dataset themselves
        'database/WDPA_*.csv',

        // Dev-only commands: ResetDevEnv wipes the database and the app data, so it must never be shipped
        'app/Console/Commands/Build.php',
        'app/Console/Commands/Publish.php',
        'app/Console/Commands/ResetDevEnv.php',

        // VCS metadata of packages installed from source
        'vendor/*/*/.git',

        // Vendor files never read at runtime. The installer pays per file (antivirus
        // scan + copy), so every file shipped slows down install and updates.
        // Note: fnmatch's "*" also matches "/", so these apply at any depth.
        // Do not add "*.stub": Laravel reads some at runtime (e.g. routes.stub in route:cache).
        'vendor/*.md',
        'vendor/*/docs',
        'vendor/*/doc',
        // Test folders
        // Keep Laravel's "Testing" folders: its service providers reference them.
        '*/tests',
        'tests',
        'vendor/*/Tests',
        'vendor/*/Test',
        // Dotfiles and dot-folders (.github, .gitignore, .dockerignore, .env.default, ...)
        'vendor/*/.*',
        // Docker
        'vendor/*/docker',
        'vendor/*/docker-compose*',
        // PHP test and code quality tools
        'vendor/*/phpunit.xml*',
        'vendor/*/testbench.yaml',
        'vendor/*.neon',
        'vendor/*.neon.dist',
        'vendor/*/pint.json',
        'vendor/*/rector.php',
        'vendor/*/phpmd.yml',
        // JS tooling (vite, vitest, tailwind, postcss, eslint, ...)
        'vendor/*/package.json',
        'vendor/*/package-lock.json',
        'vendor/*/jsconfig.json',
        'vendor/*/webpack.mix.js',
        'vendor/*.config.[jt]s',
        'vendor/*.config.[cm][jt]s',
        // JS/CSS sources: only needed at build time (the compiled files are in public/build
        // and in log-viewer's own public folder)
        'vendor/akp/modular-forms/src/resources/assets',
        'vendor/imettool/imet-core/src/resources/assets',
        'vendor/opcodesio/log-viewer/resources/css',
        'vendor/opcodesio/log-viewer/resources/js',
        // Carbon locales: keep only en, es, fr, pt (the app's languages)
        'vendor/nesbot/carbon/src/Carbon/Lang/[!efp]*',
        'vendor/nesbot/carbon/src/Carbon/Lang/e[!ns]*',
        'vendor/nesbot/carbon/src/Carbon/Lang/f[!r]*',
        'vendor/nesbot/carbon/src/Carbon/Lang/p[!t]*',
    ],

    /**
     * Files to keep in the bundle even if matched by the exclusions above.
     */
    'cleanup_include_files' => [
        // License texts of the bundled packages
        'vendor/*/*/LICENSE.md',
        'vendor/*/*/NOTICE.md',
    ],

    /**
     * The NativePHP updater configuration.
     */
    'updater' => [
        /**
         * Whether or not the updater is enabled. Please note that the
         * updater will only work when your application is bundled
         * for production.
         */
        'enabled' => env('NATIVEPHP_UPDATER_ENABLED', true),

        /**
         * Whether an available update is downloaded automatically. Set this
         * to false to only check for updates on startup, then call
         * AutoUpdater::downloadUpdate() once the user agrees.
         */
        'auto_download' => env('NATIVEPHP_UPDATER_AUTO_DOWNLOAD', true),

        /**
         * Whether a downloaded update should be installed automatically
         * when the application quits.
         */
        'auto_install_on_app_quit' => env('NATIVEPHP_AUTO_INSTALL_ON_APP_QUIT', true),

        /**
         * The update channel to follow, e.g. "beta". Null keeps electron-updater's
         * default: "latest", or the channel of the running version when it is a
         * pre-release.
         */
        'channel' => env('NATIVEPHP_UPDATER_CHANNEL'),

        /**
         * The updater provider to use.
         * Supported: "github", "s3", "spaces"
         * Note: The "s3" provider is compatible with S3-compatible services like Cloudflare R2.
         */
        'default' => env('NATIVEPHP_UPDATER_PROVIDER', 'github'),

        'providers' => [
            'github' => [
                'driver' => 'github',
                'repo' => env('GITHUB_REPO'),
                'owner' => env('GITHUB_OWNER'),
                'token' => env('GITHUB_TOKEN'),
                'vPrefixedTagName' => env('GITHUB_V_PREFIXED_TAG_NAME', true),
                'private' => env('GITHUB_PRIVATE', false),
                'autoupdate_token' => env('GITHUB_AUTOUPDATE_TOKEN'), // Read-only token used by the updater for private repos
                'channel' => env('GITHUB_CHANNEL', 'latest'),
                'releaseType' => env('GITHUB_RELEASE_TYPE', 'draft'),
            ],

            's3' => [
                'driver' => 's3',
                'key' => env('AWS_ACCESS_KEY_ID'),
                'secret' => env('AWS_SECRET_ACCESS_KEY'),
                'region' => env('AWS_DEFAULT_REGION'),
                'bucket' => env('AWS_BUCKET'),
                'endpoint' => env('AWS_ENDPOINT'),
                'path' => env('NATIVEPHP_UPDATER_PATH'),
                /**
                 * Optional public URL for serving updates (e.g., CDN or custom domain).
                 * When set, updates will be downloaded from this URL instead of the S3 endpoint.
                 * Useful for S3 with CloudFront or Cloudflare R2 with public access
                 * Example: 'https://updates.yourdomain.com'
                 */
                'public_url' => env('AWS_PUBLIC_URL'),
            ],

            'spaces' => [
                'driver' => 'spaces',
                'key' => env('DO_SPACES_KEY_ID'),
                'secret' => env('DO_SPACES_SECRET_ACCESS_KEY'),
                'name' => env('DO_SPACES_NAME'),
                'region' => env('DO_SPACES_REGION'),
                'path' => env('NATIVEPHP_UPDATER_PATH'),
            ],
        ],
    ],

    /**
     * Electron can health-check the PHP server and restart it when it stops answering.
     * Keep it disabled: the server handles one request at a time, so during the setup imports
     * (species and protected areas, which take minutes) it cannot answer the health checks:
     * it would be considered hung and killed in the middle of the import.
     * Times are in seconds.
     */
    'watchdog' => [
        'enabled' => env('NATIVEPHP_WATCHDOG_ENABLED', false),
        'interval' => 30,
        'timeout' => 10,
        'misses' => 3,
    ],

    /**
     * The queue workers that get auto-started on your application start.
     */
    'queue_workers' => [
        'default' => [
            'queues' => ['default'],
            'memory_limit' => 128,
            'timeout' => 60,
            'sleep' => 3,
        ],
    ],

    /**
     * Define your own scripts to run before and after the build process.
     */
    'prebuild' => [
        'npm run build',
    ],

    'postbuild' => [
        // 'rm -rf public/build',
    ],

    /**
     * The NSIS installer configuration for Windows builds.
     *
     * @see https://www.electron.build/generated/nsisoptions
     */
    'nsis' => [
        'delete_app_data_on_uninstall' => env('NATIVEPHP_NSIS_DELETE_APP_DATA', true),
    ],

    /**
     * Custom PHP binary path.
     */
    'binary_path' => env('NATIVEPHP_PHP_BINARY_PATH'),
];
