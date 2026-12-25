# YSE Sageboy

## Introduction

This module is for sites where people log in with CAS, but some accounts, such
as an administrator's, still use a Drupal password.

- The normal login page, `/user/login`, sends visitors to the CAS server.
- Drupal's own login form moves to `/sageboy/accessform`.
- Core's JSON login address (`POST /user/login?_format=json`) is removed.

This does not make the site more secure. It only makes the password form harder
for bots to find.

It differs from the *Forced login* setting of the CAS module, which sends
visitors to CAS from the pages you choose. With this module, visitors only go to
CAS when they open the login page. You can use both together.


## Requirements

- Drupal 11.5 or later
- PHP 8.3 or later
- [CAS](https://www.drupal.org/project/cas) 3


## Installation

Install as you would normally install a contributed Drupal module. For further
information, see
[Installing Drupal Modules](https://www.drupal.org/docs/extending-drupal/installing-drupal-modules).

Before you install it, make sure that you have an account that can log in with
CAS or with a Drupal password.


## Configuration

The module has no settings of its own. Set up the CAS server at Administration »
Configuration » People » CAS settings (`/admin/config/people/cas`).

### Login failure page

If a CAS login fails, for example because the person has no account on the site,
the CAS module shows the reason on its *Login failure page*. By default that is
`/user/login`, which this module sends back to CAS, so visitors would never see
the reason.

The module therefore changes this setting to the front page (`/`) when it is
installed, and in a database update on existing sites. It does not change any
other value. Export the configuration afterwards.

Choose another page if the front page requires logging in, or is itself the
login page. Uninstalling the module does not change the setting back.

### Sample settings

`etc/config/optional` has sample settings for CAS (with Yale's CAS server), CAS
Attributes and User. Drupal does not install them. Compare them with your site's
settings before you copy anything.


## Logging in with a Drupal password

Log out, and go to `/sageboy/accessform`. No menu links to this address. It also
works in maintenance mode.

Accounts that are linked to CAS can't use the form while *Prevent normal login*
is on in the CAS settings.

The form has a wrapper (`div.grid-container`) and a fixed heading. These are
also added to the *User login* block. That block is a password form too, so
remove it if you want to keep the form out of sight.


## Ideas for later

- A setting, and a Drush command, to turn the form off
- A page that emails a one-time login link to the administrator
- Settings for the heading and its classes


## Maintainers

- [slattery](https://github.com/slattery)
