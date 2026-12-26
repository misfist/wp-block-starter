# Block Starter

A starter block theme. It sets up the palette, `theme.json`, SCSS build, templates, patterns and an Interactivity API example, so a new site starts from a working base.

## Requirements

- WordPress 6.5 or later
- PHP 8.0 or later
- Node and yarn

## Getting Started

Install the dependencies. This includes [`wp-block-sass-utilities`](#sass-utilities), which the SCSS uses. It's installed from its git repository, pinned to a tagged version, so the machine needs SSH access to GitHub:

```sh
yarn install
```

Then build:

```sh
yarn build   # Production build into build/
yarn start   # Watch and rebuild while developing
```

## Sass Utilities

The SCSS reads colors, spacing and fonts from `theme.json` through the functions in [`wp-block-sass-utilities`](https://github.com/misfist/wp-block-sass-utilities):

```scss
@use 'config' as *;

.site-footer {
	background-color: color('contrast');
	padding-top: spacing(60);
}
```

Nothing in `src/scss/` has a hardcoded color, size or font. To change one, change it in `theme.json`.

The package is pinned to a tag in `package.json`. To update it, change the tag after the `#`, then run `yarn install`.

### Loading the Utilities

Every partial loads the utilities from `src/scss/_config.scss`, which forwards the package with one line:

```scss
@forward 'wp-block-sass-utilities/config';
```

Partials in the `scss/` folder use `@use 'config' as *;`, and partials in subfolders use `@use '../config' as *;`. The entry files, `index.scss` and `editor.scss`, load `scss/config` first. Configuration goes on the `@forward` in `_config.scss`, for example:

```scss
@forward 'wp-block-sass-utilities/config' with (
	$breakpoints: ( sm: 600px, md: 782px, lg: 1200px )
);
```

Sass allows configuring a module only the first time it loads, which is why the entry files load it before anything else.

There are other ways to load the utilities. This theme uses the first one, without a namespace.

| Way | In a partial | Notes |
|---|---|---|
| A local file that forwards the package (used here) | `@use 'config' as *;` gives `color('base')`. Without `as *`, `@use 'config';` gives `config.color('base')`. | Configuration lives in one place, and the import is short. |
| The package directly | `@use 'wp-block-sass-utilities/config' as *;` | No local file, but every partial repeats the long path, and configuration has to be on the first load. |
| Injected by the build | Nothing, because the build adds the `@use` | The Sass loader's `additionalData` option can prepend it to every file. Partials no longer show where `color()` comes from, so they can't be read on their own. |

Without a namespace, names like `color`, `font` and `custom` are plain function names. A function called `color()` takes priority over the CSS `color()` function. This theme never uses the CSS one, but a theme that does would need the namespaced form.

## Folder Structure

```
functions.php          Loads every file in inc/. Nothing else goes here.
style.css              Theme header only.
theme.json             Palette, typography, spacing, layout and element styles.
inc/                   PHP, one file per concern.
parts/                 Header and footer template parts.
patterns/              Block patterns.
templates/             Block templates.
src/
├── index.js, index.scss, editor.scss   Entry points.
├── js/                                 Scripts. interactivity/ holds the Interactivity API stores.
├── scss/                               Partials. _config.scss forwards the Sass utilities. blocks/ for block styles, site/ for areas of the site.
├── fonts/                              Copied to build/fonts. Reference them in theme.json as file:./build/fonts/...
└── images/                             Copied to build/images.
.github.example/       Deploy workflows. See Deploying.
build/                 Compiled output, created by yarn build.
```

## Palette

| Slug | Default | Role |
|---|---|---|
| `black`, `white` | `#000000`, `#ffffff` | Fixed colors |
| `base` | `#ffffff` | Page background |
| `contrast` | `#000000` | Text, and the main color for buttons and UI |
| `accent-1` | `#c8102e` | Red highlight |
| `accent-2` through `accent-6` | `#2b2b2b` to `#e5e5e5` | Grays, from dark to light |

`base` and `contrast` start out the same as white and black. A site that wants other colors changes those two values.

The text color on each background comes from the pairs in `wp-block-sass-utilities`, which assume the order above. The default pairs also give `black` white text and `white` black text. A site whose accents run in another order sets `$color-pairs` itself. See the [utilities' README](https://github.com/misfist/wp-block-sass-utilities#readme).

## Creating a New Theme

Copy this theme, then replace the name everywhere it appears. The names used here are:

| Form | Value |
|---|---|
| Folder and text domain | `block-starter` |
| PHP namespace | `Block_Starter` |
| Display name | `Block Starter` |

| Where | What to replace |
|---|---|
| Theme folder | `block-starter` |
| `style.css` | `Theme Name`, `Text Domain`, `Description` |
| `package.json` | `name`, `description` |
| `functions.php` | `namespace Block_Starter;`, `@package Block_Starter`, and `Block Starter` in the file docblock |
| `inc/setup.php`, `inc/enqueue.php`, `inc/helpers.php`, `inc/hooks.php`, `inc/blocks.php`, `inc/interactivity.php` | `namespace Block_Starter;` and `@package Block_Starter` |
| `inc/setup.php`, `inc/blocks.php` | The text domain `block-starter`, in `load_theme_textdomain()` and in `__()` calls |
| `inc/enqueue.php` | The handles `block-starter-style`, `block-starter-scripts` and `block-starter-interactivity` |
| `inc/blocks.php` | The `PATTERN_CATEGORY` value `block-starter`, and the label `Block Starter` |
| `inc/interactivity.php` and `src/js/interactivity/example/index.js` | The store namespace `block-starter/example`. The PHP and JavaScript values must match. |
| `patterns/*.php` | `Slug: block-starter/...`, `Categories: block-starter`, the text domain, and `patternName` in `footer-credit.php` |
| `templates/*.html` and `parts/footer.html` | The pattern slugs `block-starter/...` |

To check that nothing was missed, search for all three forms. The search should find nothing once the rename is done:

```sh
grep -rn "Block_Starter\|block-starter\|Block Starter" . --exclude-dir=node_modules --exclude-dir=.git
```

Then run `yarn build` again, so `build/` matches the new names.

## Interactivity

The theme includes a small working example of the Interactivity API:

- **PHP:** `inc/interactivity.php` adds the directives to a Group block whose anchor is `interactivity-example`.
- **JavaScript:** `src/js/interactivity/example/index.js` defines the store, with a `toggle` action.
- **Build:** the second entry in `webpack.config.js` builds `build/interactivity.js` as an ES module, and `inc/enqueue.php` loads it with `wp_enqueue_script_module()`.

Give a Group block the anchor `interactivity-example` to try it. Clicking it toggles the class `is-open`.

### Using It

1. Add a folder under `src/js/interactivity/`, such as `src/js/interactivity/tabs/index.js`, with a `store()` call.
2. Import it in `src/js/interactivity/index.js`.
3. Add its directives, either by hand in the block markup or with a `render_block_*` filter in `inc/interactivity.php`.

### Disabling It

1. Delete `inc/interactivity.php`.
2. Delete `src/js/interactivity/`.
3. Remove the `wp_enqueue_script_module()` call and `$interactivity_dependencies` from `inc/enqueue.php`, and the `INTERACTIVITY_HANDLE` constant.
4. Remove the second object in the array exported by `webpack.config.js`.

## Deploying

The deploy workflows are in `.github.example/` so that a new site doesn't deploy by accident. To enable them:

1. Copy `.github.example` to `.github` and commit it.
2. In the GitHub repository, create these secrets:

| Secret | Purpose |
|---|---|
| `SSH_KEY` | Private key used to connect to the server |
| `SSH_PORT` | SSH port |
| `SSH_HOST` | Server host name |
| `SSH_USER` | SSH user name |
| `STAGING_DEPLOY_PATH` | Absolute path of the theme folder on the staging server |
| `PRODUCTION_DEPLOY_PATH` | Absolute path of the theme folder on the production server |

A push to `staging` deploys to staging, and a push to `main` deploys to production.

The workflows copy the repository with rsync and do not run a build. `build/` is committed, so run `yarn build` before committing.
